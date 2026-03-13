<?php

namespace App\Livewire\Erp\Distributor;

use Livewire\WithPagination;
use App\Models\Distributor;
use App\Models\State;
use App\Models\Zone;
use Livewire\Attributes\On;
use Livewire\Component;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Illuminate\Support\Facades\Response;
use Livewire\Attributes\Layout;

class DistributorController extends Component
{
    use WithPagination;
    public $isEdit = false;
    public $isAdd = false;
    protected $paginationTheme = 'bootstrap';
    protected $listeners = ['delete'];
    public $id, $editId;
    public $state_id;
    public $zone_id;
    public $states = [];
    public $zones = [];
    public $uniqueId, $name, $email, $phone, $password, $status, $type, $categories, $pin, $category_id, $admin, $firm_name, $gst_num, $dated, $pan_num, $orginization, $land, $office_address, $delivery_address, $associate_concern, $business_description, $maximum_business, $fob_amount, $credit_days, $pdc_days, $reson_for_credit, $bank_name, $branch_name, $city_name, $bank_account_num, $ifsc_code;
    
    public $year = [];
    public $bussiness_turnover = [];
    public $partner_name = [];
    public $partner_designation = [];
    public $partner_address = [];
    public $partner_residence_phone = [];
    public $partner_mobile = [];
    public $partner_pan_num = [];
    public $partner_adhar_num = [];
    public $partner_email = [];

    // public $distributors = [];
    public $distributorszone = [];
    public $zoneslist = [];
    public $statelist = [];
    public $stateFilterId;
    public $zoneFilterId;


    public $search, $typesearch;

    public $activeState = 1;
    public $activeCount;
    public $inactiveCount;
    public $perPage=10;
    
    
    public function mount()
    {
        $this->distributorszone = Distributor::with('regionalZons.states', 'regionalZons.zone')
            ->get();
        foreach ($this->distributorszone as $rg) {
            foreach ($rg->regionalZons as $regionalZone) {
                // if (!in_array($regionalZone->zone, $this->zoneslist)) {
                //     $this->zoneslist[] = $regionalZone->zone;
                // }
                if (!in_array($regionalZone->states, $this->statelist)) {
                    $this->statelist[] = $regionalZone->states;
                }
            }
        }
        // echo '<pre>';
        // print_r($this->distributorszone->toArray());
        // die;
    }

    #[Layout('components.layouts.erp')]
    public function render()
    {
        $this->states = State::where(['is_home' => 1, 'status' => 1])->get();
        // if (!$this->state_id && !$this->zone_id) {
        //     $this->distributors = Distributor::where('role', 0)->paginate(10)->toArray();
        // }
        $query = Distributor::where('status',$this->activeState)
        ->with('regionalZons.states', 'regionalZons.zone')->where('role', 0);

        $this->activeCount = Distributor::where('status',1)
        ->where('role', 0)
        ->count();
        $this->inactiveCount = Distributor::where('status',0)
        ->where('role', 0)
        ->count();

        // echo '<pre>';print_r($distributors->toArray());die;
        // $distributorsQuery = Distributor::with('regionalZons.states');

        if ($this->stateFilterId) {
            $query->whereHas('regionalZons', function ($subquery) {
                $subquery->where('state_id', $this->stateFilterId);
            });
        }

        if ($this->zoneFilterId) {
            $query->whereHas('regionalZons', function ($subquery) {
                $subquery->where('zone_id', $this->zoneFilterId);
            });
        }

        if ($this->search && $this->search != '') {
            $query->where(function ($subQuery) {
                $subQuery->where('full_name', 'LIKE', '%' . $this->search . '%')
                    ->orWhere('email', 'LIKE', '%' . $this->search . '%')
                    ->orWhere('phone', 'LIKE', '%' . $this->search . '%');
            });
        }

        if ($this->typesearch && $this->typesearch != '') {
            $query->where('type', $this->typesearch);
        }


        $distributors = $query->paginate($this->perPage);
        // echo '<pre>';print_r($distributors->toArray());die;

        return view('livewire.erp.distributor.distributor', ['distributors' => $distributors]);
    }

   

    public function updatedStateFilterId($stateId)
    {
        if ($this->stateFilterId) {
            // $this->zoneslist = Zone::where('state', $stateId)->get();
            foreach ($this->distributorszone as $rg) {
                foreach ($rg->regionalZons as $regionalZone) {
                    if (!in_array($regionalZone->zone, $this->zoneslist)) {
                        $this->zoneslist[] = $regionalZone->zone;
                    }
                }
            }
        } else {
            $this->zones = [];
        }
    }

    public function toggleStatus($id, $status)
    {
        $distributor = Distributor::find($id);

        if ($distributor) {

            $distributor->update(['status' => $status]);

            $this->dispatch('swal:toast', ['type' => 'success', 'title' => '', 'message' => 'Status updated Successfully!']);
        } else {
            $this->dispatch('swal:toast', ['type' => 'error', 'title' => '', 'message' => 'Distributor not found.']);
        }
    }

    public function confirmDelete($id)
    {
        $this->id = $id;
        // $this->confirmingDelete = true;
        $this->dispatch('swal:confirm', [
            'title' => 'Are you sure?',
            'text' => 'This action cannot be undone.',
            'icon' => 'warning',
            'showCancelButton' => true,
            'confirmButtonText' => 'Yes, delete it!',
            'cancelButtonText' => 'Cancel',
            'action' => 'delete'
        ]);
    }

    public function delete()
    {

        Distributor::destroy($this->id);

        $this->dispatch('swal:toast', ['type' => 'success', 'title' => '', 'message' => 'Distributor Deleted Successfully!']);
        // $this->confirmingDelete = false; 
    }

    public function add()
    {
        $this->isAdd = true;
    }
    public function edit($id)
    {
        $this->isEdit = true;
        $this->editId = $id;
    }

    #[On('back')]
    public function back()
    {
        $this->isAdd = false;
        $this->isEdit = false;
        $this->editId = null;
    }

    #[On('store')]
    public function store()
    {
        $this->dispatch('swal:toast', ['type' => 'success', 'title' => '', 'message' => 'Distributor Added Successfully.']);
        $this->isAdd = false;
    }

    #[On('update')]
    public function update()
    {
        $this->dispatch('swal:toast', ['type' => 'success', 'title' => '', 'message' => 'Distributor Updated Successfully.']);
        $this->isEdit = false;
    }


    public function export()
    {
        $query = Distributor::with(
            'regionalZons.states',
            'regionalZons.zone',
            'categoryes',
            'distributorDetail',
            'distributorBussinessTurnovers',
            'distributorBankDetail',
            'distributorPartners'
        )->where('role', 0);
        // echo '<pre>';print_r($query->toArray());die;
        if ($this->stateFilterId) {
            $query->whereHas('regionalZons', function ($subquery) {
                $subquery->where('state_id', $this->stateFilterId);
            });
        }

        if ($this->zoneFilterId) {
            $query->whereHas('regionalZons', function ($subquery) {
                $subquery->where('zone_id', $this->zoneFilterId);
            });
        }

        if ($this->search && $this->search != '') {
            $query->where(function ($subQuery) {
                $subQuery->where('full_name', 'LIKE', '%' . $this->search . '%')
                    ->orWhere('email', 'LIKE', '%' . $this->search . '%')
                    ->orWhere('phone', 'LIKE', '%' . $this->search . '%');
            });
        }

        if ($this->typesearch && $this->typesearch != '') {
            $query->where('type', $this->typesearch);
        }

        $distributors = $query->get();

        // echo '<pre>';
        // print_r($distributors->toArray());
        // die;



        // Create a new Spreadsheet
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set headers for the Excel file


        $sheet->setCellValue('A1', 'Full Name');
        $sheet->setCellValue('B1', 'Email');
        $sheet->setCellValue('C1', 'Phone');
        $sheet->setCellValue('D1', 'Type');
        $sheet->setCellValue('E1', 'Category');
        $sheet->setCellValue('F1', 'Status');
        $sheet->setCellValue('G1', 'Admin');

        // 2nd Part 
        $sheet->setCellValue('H1', 'Firm Name');
        $sheet->setCellValue('I1', 'GST Number');
        $sheet->setCellValue('J1', 'Dated');
        $sheet->setCellValue('K1', 'Pan Number');
        $sheet->setCellValue('L1', 'Organization');
        $sheet->setCellValue('M1', 'Shop/Office Address');
        $sheet->setCellValue('N1', 'Delivery Address');
        $sheet->setCellValue('O1', 'Associate Concern');
        $sheet->setCellValue('P1', 'Business Description');
        $sheet->setCellValue('Q1', 'Maximum Business');
        $sheet->setCellValue('R1', 'Credit Days');
        $sheet->setCellValue('S1', 'PDC Days');
        $sheet->setCellValue('T1', 'Reason for credit');

        // 3rd part 
        $sheet->setCellValue('U1', 'Bank Name');
        $sheet->setCellValue('V1', 'Branch Name');
        $sheet->setCellValue('W1', 'City Name');
        $sheet->setCellValue('X1', 'Bank Account No');
        $sheet->setCellValue('Y1', 'IFSC Code');

        // 4th part 
        $sheet->setCellValue('Z1', 'Partner Name');
        $sheet->setCellValue('AA1', 'Partner Designation');
        $sheet->setCellValue('AB1', 'Residence Address');
        $sheet->setCellValue('AC1', 'Residence Phone');
        $sheet->setCellValue('AD1', 'Partner Mobile');
        $sheet->setCellValue('AE1', 'Pan No');
        $sheet->setCellValue('AF1', 'Adhar No');
        $sheet->setCellValue('AG1', 'Email');

        // A, B, C, D, E, F, G, H, I, J, K, L, M, N, O, P, Q, R, S, T, U, V, W, X, Y, Z

        $sheet->setCellValue('AH1', 'Bussiness Turnover');
        $sheet->setCellValue('AI1', 'Zone');
        $sheet->setCellValue('AJ1', 'State');




        // Add data rows
        $row = 2; // Start from the second row
        foreach ($distributors as $distributor) {
            $sheet->setCellValue('A' . $row, $distributor->full_name);
            $sheet->setCellValue('B' . $row, $distributor->email);
            $sheet->setCellValue('C' . $row, $distributor->phone);
            $sheet->setCellValue('D' . $row, $distributor->type);
            $sheet->setCellValue('E' . $row, $distributor->categoryes?->title);
            $sheet->setCellValue('F' . $row, $distributor->status == 0 ? 'Inactive' : 'Active');
            $sheet->setCellValue('G' . $row, $distributor->is_admin == 0 ? 'No' : 'Yes');

            // 2 Part 

            $sheet->setCellValue('H' . $row, $distributor->distributorDetail?->firm_name);
            $sheet->setCellValue('I' . $row, $distributor->distributorDetail?->gst_num);
            $sheet->setCellValue('J' . $row, $distributor->distributorDetail?->dated);
            $sheet->setCellValue('K' . $row, $distributor->distributorDetail?->pan_number);
            $sheet->setCellValue('L' . $row, $distributor->distributorDetail?->select_organization == 0 ? 'Inactive' : 'Active');
            $sheet->setCellValue('M' . $row, $distributor->distributorDetail?->shop_address);
            $sheet->setCellValue('N' . $row, $distributor->distributorDetail?->delivery_address);
            $sheet->setCellValue('O' . $row, $distributor->distributorDetail?->associate_concern);
            $sheet->setCellValue('P' . $row, $distributor->distributorDetail?->business_description);
            $sheet->setCellValue('Q' . $row, $distributor->distributorDetail?->maximum_business);
            $sheet->setCellValue('R' . $row, $distributor->distributorDetail?->credit_days);
            $sheet->setCellValue('S' . $row, $distributor->distributorDetail?->pdc_days);
            $sheet->setCellValue('T' . $row, $distributor->distributorDetail?->reason_creadit);



            // 3rd parent
            $sheet->setCellValue('U' . $row, $distributor->distributorBankDetail?->bank_name);
            $sheet->setCellValue('V' . $row, $distributor->distributorBankDetail?->branch_name);
            $sheet->setCellValue('W' . $row, $distributor->distributorBankDetail?->city_name);
            $sheet->setCellValue('X' . $row, $distributor->distributorBankDetail?->bank_account_num);
            $sheet->setCellValue('Y' . $row, $distributor->distributorBankDetail?->ifsc_code);

            // 4th part 
            foreach ($distributor->distributorPartners as $partner) {
                $sheet->setCellValue('Z' . $row, $partner->name . ',');
                $sheet->setCellValue('AA' . $row, $partner->designation . ',');
                $sheet->setCellValue('AB' . $row, $partner->residence_address . ',');
                $sheet->setCellValue('AC' . $row, $partner->residence_phone . ',');
                $sheet->setCellValue('AD' . $row, $partner->mobile . ',');
                $sheet->setCellValue('AE' . $row, $partner->pan_no . ',');
                $sheet->setCellValue('AF' . $row, $partner->adhar_no . ',');
                $sheet->setCellValue('AG' . $row, $partner->email . ',');
            }
            // 

            $turnover = array();
            foreach ($distributor->distributorBussinessTurnovers as $turnOver) {
                $turnover[] = $turnOver->bussiness_year . '||' . $turnOver->bussiness_turnover;
            }
            $sheet->setCellValue('AH' . $row, implode(",",$turnover));

            $zonetittyle = array();
            $stateTittle = '';
            foreach ($distributor->regionalZons as $zone) {
                $zonetittyle[] = $zone?->zone?->title;
                $stateTittle = $zone?->states->state_title;
            }
            $sheet->setCellValue('AI' . $row, implode(",",$zonetittyle));
            $sheet->setCellValue('AJ' . $row, $stateTittle ?? 'NA');

            $row++;
        }

        // Create a writer instance for Excel file (XLSX format)
        $writer = new Xlsx($spreadsheet);

        // Return Excel file as a stream
        $filename = 'distributors.xlsx';

        return Response::stream(function () use ($writer) {
            // Write to output stream (the browser)
            $writer->save('php://output');
        }, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="distributors.xlsx"',
        ]);
    }
    
     public function resetFilter()
    {
        $this->search = '';
        $this->stateFilterId = '';
        $this->zoneFilterId = '';
        $this->typesearch = '';
    }
    public function updatingStateFilterId()
    {
        $this->resetPage();
    }
}
