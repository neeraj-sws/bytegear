<?php

namespace App\Livewire\User\Complaint;

use App\Models\Complaint;
use App\Models\Jobcard;
use App\Models\JobCardProduct;
use App\Models\ComplaintSerialNumber;
use App\Models\Setting;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;
use Mpdf\Mpdf;
use Illuminate\Support\Facades\View;

#[Layout("components.layouts.guest")]
class PublicComplaintDetail extends Component
{
    use WithFileUploads;

    protected $paginationTheme = 'bootstrap';
    public $complaints, $productStocks, $jobcards, $complaintSerialNumbers, $secondJobcard, $secondproductStocks = [], $thirdJobcard, $thirdproductStocks = [], $id;


    public function mount($id)
    {
        $this->id = base64_decode($id);

    }

    public function render()
    {
        $this->complaints = Complaint::with(['Customer', 'ProductDetails'])->where('id', $this->id)->first();

        $jobcard = Jobcard::where('complaint_id', $this->id)->pluck('id');
        $this->productStocks = JobCardProduct::with('Product.jobcardProductSn')->whereIn('jobcard_id', $jobcard)->get();
        // dd($this->productStocks);

        $this->complaintSerialNumbers = ComplaintSerialNumber::where('complaint_id', $this->id)->get();
        $this->secondJobcard = Jobcard::where('complaint_id', $this->id)->orderBy('id')->skip(1)->take(1)->first();

        if ($this->secondJobcard) {
            $this->secondproductStocks = JobCardProduct::with('Product.jobcardProductSn')->where('jobcard_id', $this->secondJobcard->id)->get();
        }

        $this->thirdJobcard = Jobcard::where('complaint_id', $this->id)->orderBy('id')->skip(2)->take(1)->first();

        return view('livewire.user.complaint.public-complaint-detail');
    }

    public function downloadJobsheet($code)
    {
        try {
            $complaint = Complaint::with(
                'ProductDetails',
                'serviceCenter.CsProfile',
                'serviceCenter.State',
                'serviceCenter.City'
            )
                ->where('complain_code', $code)
                ->first();

            if (!$complaint) {
                return back()->with('error', 'Complaint not found.');
            }

            $jobcard = Jobcard::where('complaint_id', $complaint->id)->pluck('id');
            $setting = Setting::where('meta_key', 'invoice_footer_content')->first();

            $complaintSerialNumbers = ComplaintSerialNumber::where('complaint_id', $complaint->id)->get();

            $secondJobcard = Jobcard::where('complaint_id', $complaint->id)
                ->orderBy('id')
                ->skip(1)
                ->take(1)
                ->first();

            $secondproductStocks = [];
            if ($secondJobcard) {
                $secondproductStocks = JobCardProduct::with('Product.jobcardProductSn')
                    ->where('jobcard_id', $secondJobcard->id)
                    ->get();
            }


            $complaintCodes = Complaint::where('service_complaint_code', $complaint->service_complaint_code)
                ->get(['id', 'complain_code', 'status'])
                ->keyBy('id');

            $jobcardnew = Jobcard::whereIn('complaint_id', $complaintCodes->keys())->pluck('id');

            $productStocks = JobCardProduct::with([
                'Product.jobcardProductSn',
                'jobcard.complaint:id,complain_code,status'
            ])
                ->whereIn('jobcard_id', $jobcardnew)
                ->get()
                ->map(function ($item) {
                    $item->complain_code = $item->jobcard->complaint->complain_code ?? null;
                    $item->status = $item->jobcard->complaint->status ?? null;
                    return $item;
                });

                //  dd($productStocks);
            $groupedProductStocks = $productStocks->groupBy('complain_code');


            $lastStocks = $groupedProductStocks->map(function ($group) {
                return $group->last();
            })->values();


            $complaint->description = mb_convert_encoding($complaint->description ?? '', 'UTF-8', 'UTF-8');

            $data = [
                'complaints' => $complaint,
                'setting' => $setting,
                'productStocks' => $lastStocks,
                'secondproductStocks' => $secondproductStocks,
                'complaintSerialNumbers' => $complaintSerialNumbers
            ];

            $html = View::make('livewire.user.complaint.complaintDocument', $data)->render();
            $mpdf = new Mpdf([
                'default_font' => 'dejavusans',
                'format' => 'A4',
            ]);
            $mpdf->WriteHTML($html);

            return response($mpdf->Output('complaint_' . $complaint->id . '.pdf', 'S'))
                ->header('Content-Type', 'application/pdf')
                ->header('Content-Disposition', 'attachment; filename="complaint_' . $complaint->id . '.pdf"');

        } catch (\Throwable $e) {
            \Log::error('Jobsheet PDF Error: ' . $e->getMessage(), [
                'code' => $code,
                'trace' => $e->getTraceAsString()
            ]);

            return back()->with('error', 'Something went wrong while generating the jobsheet.');
        }
    }


}
