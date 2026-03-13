<?php

namespace App\Livewire\Erp;

use App\Models\{City, Customer};
use Livewire\Component;
use Livewire\WithPagination;
use Pest\ArchPresets\Custom;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Illuminate\Support\Facades\Response;
use Livewire\Attributes\Layout;

class CustomerContoller extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search,$isEdit, $showModal,$cities,$name,$email,$mobile_number,$city_id,$status,$customer_id  = false;

    protected $listeners = ['delete'];
    public $activeState = 1;
    public $activeCount;
    public $inactiveCount;
    public $perPage=10;

    protected $rules = [
        'name' => 'required|string',
        'email' => 'email|unique:receipt,email',
        'mobile_number' => 'required|numeric|digits:10',
        'city_id' => 'required',
        'status' => 'required',
    ];

    public function mount(){
        $this->cities = City::all();
    }

    #[Layout('components.layouts.erp')]
    public function render()
    {
        $query = Customer::where('status',$this->activeState)
        ->with('cityName')->orderBy('created_at', 'desc');
        if ($this->search && $this->search != '') {
            $query->where(function ($subQuery) {
                $subQuery->where('full_name', 'LIKE', '%' . $this->search . '%')
                         ->orWhere('phone', 'LIKE', '%' . $this->search . '%');
            });
        }
        $items = $query->paginate($this->perPage); 

        $this->activeCount = Customer::where('status',1)->count();
        $this->inactiveCount = Customer::where('status',0)->count();
        return view('livewire.erp.customer', compact('items'));
    }


    public function create()
    {
        $this->resetForm(); 
        $this->cities = City::all();
        $this->isEdit = false; 
        $this->showModal = true;
    }

    public function store()
    {
        
        $this->validate();

        Customer::create([
            'full_name' => $this->name,
            'email' => $this->email,
            'phone' => $this->mobile_number,
            'city' => $this->city_id,
            'status' => $this->status,
            'is_claim_user' =>1,
            'role' =>0,
        ]);

        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Customer added successfully!']);
        $this->resetForm();
        $this->showModal = ""; 
    }

    public function edit($id)
    {
        $this->isEdit = true; 

        $customer = Customer::findOrFail($id);
    
        $this->customer_id = $customer->id;
        $this->name = $customer->full_name;
        $this->email = $customer->email;
        $this->mobile_number = $customer->phone;
        $this->status = $customer->status;
        $this->city_id = $customer->city;

        $this->showModal = true;
    }

    public function update()
    {
        $this->validate();

        $receipt = Customer::findOrFail($this->customer_id);
        $receipt->update([
            'full_name' => $this->name,
            'email' => $this->email,
            'phone' => $this->mobile_number,
            'city' => $this->city_id,
            'status' => $this->status,
        ]);

        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Customer updated successfully!']);    
        $this->resetForm();
        $this->showModal = false; 
    }

    public function confirmDelete($id)
    {
        $this->customer_id = $id;
        $this->dispatch('swal:confirm', [
            'title' => 'Are you sure?',
            'text' => 'This action cannot be undone.',
            'icon' => 'warning',
            'showCancelButton' => true,
            'confirmButtonText' => 'Yes, delete it!',
            'cancelButtonText' => 'Cancel',
            'action'=>'delete'
        ]);
     }

    
    public function delete()
    {
        Customer::destroy($this->customer_id);
        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Customer deleted successfully!']); 
    }

    public function toggleStatus($id,$status)   
    {    
       
         $customer = Customer::find($id);

         if ($customer) {
            
             $customer->update(['status' => $status]);
             $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Status updated successfully']);
         } else {
            $this->dispatch('swal:toast', ['type' => 'error','title'=>'', 'message' => 'Customer not found.']); 
         }
    }

    private function resetForm()
    {
        // Reset form fields
        $this->name = '';
        $this->email = '';
        $this->mobile_number = '';
        $this->city_id = '';
        $this->status = '';

    }


    public function resetFilter(){
        $this->search='';
    }

  public function export()
    {
        $items = Customer::with('cityName','cityZone.zone','cityZone.states')->where('role',0)->orderBy('created_at', 'desc'); 

        if ($this->search && $this->search != '') {
            $items->where(function ($subQuery) {
                $subQuery->where('full_name', 'LIKE', '%' . $this->search . '%')
                         ->orWhere('phone', 'LIKE', '%' . $this->search . '%');
            });
        }

        $orders = $items->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', 'Full Name');
        $sheet->setCellValue('B1', 'Phone');
        $sheet->setCellValue('C1', 'City');
        $sheet->setCellValue('D1', 'Zone');
        $sheet->setCellValue('E1', 'State');
        $row = 2;

        foreach ($orders as $customer) {
            $sheet->setCellValue('A' . $row, $customer->full_name ?? 'NA');
            $sheet->setCellValue('B' . $row, $customer->phone ?? 'NA');
            $sheet->setCellValue('C' . $row, $customer->cityName->city_name ?? 'NA');
            $sheet->setCellValue('D' . $row, $customer?->cityZone?->zone?->title ?? 'NA' );
            $sheet->setCellValue('E' . $row, $customer?->cityZone?->states?->state_title ?? 'NA' );
            $row++;
        }
        $writer = new Xlsx($spreadsheet);
        $filename = 'customer.xlsx';
        return Response::stream(function () use ($writer) {
            $writer->save('php://output');
        }, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="customer.xlsx"',
        ]);
    }


}
