<?php

namespace App\Livewire\Admin;

use App\Models\{City, Customer};
use Livewire\Component;
use Livewire\WithPagination;
use Pest\ArchPresets\Custom;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Illuminate\Support\Facades\Response;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.adminapp')]
class Customers extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search, $isEdit, $showModal, $cities, $name, $email, $mobile_number, $city_id, $status, $customer_id  = false;

    protected $listeners = ['delete'];
    public $activeState = 1;
    public $activeCount;
    public $inactiveCount,$customerType;
    public $perPage = 25;
    public $searchCustomer;

    protected $rules = [
        'name' => 'required|string',
        'email' => 'nullable|email|unique:receipt,email',
        'mobile_number' => 'required|numeric|digits:10',
        'city_id' => 'required',
        'status' => 'required',
        'customerType' => 'required',
    ];

    public function mount()
    {
        $this->cities = City::all();
    }

    public function render()
    {
        $query = Customer::where('status', $this->activeState)->where('is_complaint_user', 1)
            ->with('cityName')->orderBy('created_at', 'desc');
        if (!empty($this->searchCustomer) || $this->searchCustomer == "0" ) {
            $query = $query->where('claim_user_type', $this->searchCustomer);
        }
        if ($this->search && $this->search != '') {
            $query->where(function ($subQuery) {
                $subQuery->where('full_name', 'LIKE', '%' . $this->search . '%')
                    ->orWhere('phone', 'LIKE', '%' . $this->search . '%');
            });
        }
        $items = $query->paginate($this->perPage);

        $this->activeCount = Customer::where('status', 1)->where('is_complaint_user', 1)->count();
        $this->inactiveCount = Customer::where('status', 0)->where('is_complaint_user', 1)->count();
        return view('livewire.admin.customers', compact('items'));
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
            'is_claim_user' => 1,
            'role' => 0,
        ]);

        $this->dispatch('swal:toast', ['type' => 'success', 'title' => '', 'message' => 'Customer added successfully!']);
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
        $this->customerType = $customer->claim_user_type;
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
            'claim_user_type' =>$this->customerType
        ]);

        $this->dispatch('swal:toast', ['type' => 'success', 'title' => '', 'message' => 'Customer updated successfully!']);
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
            'action' => 'delete'
        ]);
    }


    public function delete()
    {
        Customer::destroy($this->customer_id);
        $this->dispatch('swal:toast', ['type' => 'success', 'title' => '', 'message' => 'Customer deleted successfully!']);
    }

    public function toggleStatus($id, $status)
    {

        $customer = Customer::find($id);

        if ($customer) {

            $customer->update(['status' => $status]);
            $this->dispatch('swal:toast', ['type' => 'success', 'title' => '', 'message' => 'Status updated successfully']);
        } else {
            $this->dispatch('swal:toast', ['type' => 'error', 'title' => '', 'message' => 'Customer not found.']);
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


    public function resetFilter()
    {
        $this->search = '';
        $this->searchCustomer = '';
    }

    public function export()
    {
        $items = Customer::with('cityName', 'cityZone.zone', 'cityZone.states')->where('is_complaint_user',1)->orderBy('created_at', 'desc');
        
        if (!empty($this->searchCustomer) || $this->searchCustomer == 0 ) {
            $items = $items->where('claim_user_type', $this->searchCustomer);
        }
        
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
        $sheet->setCellValue('F1', 'Status');
        $sheet->setCellValue('G1', 'Customer Type');
        $row = 2;

        foreach ($orders as $customer) {
            $sheet->setCellValue('A' . $row, $customer->full_name ?? 'NA');
            $sheet->setCellValue('B' . $row, $customer->phone ?? 'NA');
            $sheet->setCellValue('C' . $row, $customer->cityName->city_name ?? 'NA');
            $sheet->setCellValue('D' . $row, $customer?->cityZone?->zone?->title ?? 'NA');
            $sheet->setCellValue('E' . $row, $customer?->cityZone?->states?->state_title ?? 'NA');
            $sheet->setCellValue('F' . $row, $customer->status === 1 ? 'Active' : ($customer->status === 0 ? 'Inactive' : 'NA'));
            $sheet->setCellValue('G' . $row, $customer->claim_user_type === 0 ? 'Customer' : ($customer->claim_user_type === 1 ? 'Distributor' : 'Dealer'));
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
