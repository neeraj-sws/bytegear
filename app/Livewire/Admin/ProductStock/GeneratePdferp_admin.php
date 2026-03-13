<?php

namespace App\Livewire\Admin\ProductStock;

use App\Models\JobCardProduct;
use App\Models\JobCard;
use App\Models\TransactionDetail;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Mpdf\Mpdf;
use Illuminate\Support\Number;
use Illuminate\Support\Facades\View;

#[Layout('components.layouts.erp')]

class GeneratePdf extends Component
{
    public $jobcard_id,$transactionData;

    
    public function downloadPdf()
    {
        $this->jobcard_id=4;
        $job_data=JobCard::where('id',$this->jobcard_id)->where('reciever_type',1)
        ->where('transfer_type',1)->first();
        $productStocks = JobCardProduct::with('productData','jobcard.transactionDetail')
        ->where('jobcard_id',$job_data->id)
        ->get();

        $transactionData=TransactionDetail::where('jobcard_id',$job_data->id)->first();


        try {
            $mpdf = new Mpdf();
            $html = View::make('livewire.erp.product_stock.OrderPdf.generate-pdf', [
                'productStocks' => $productStocks,
                'transactionData' => $transactionData,
                'job_data' => $job_data,
            ])->render();           
    
            $mpdf->WriteHTML($html);
    
            return response()->streamDownload(
                function () use ($mpdf) {
                    $mpdf->Output();
                },
                'JobcardOrder.pdf'
            );
        } catch (\Exception $e) {
            return response()->json(['error' => 'PDF generation failed: ' . $e->getMessage()], 500);
        }
    }
    

    public function render()
    {
        return view('livewire.erp.product_stock.generate-pdf');
    }
}
