<?php
namespace App\Livewire\Erp;

use Livewire\WithPagination;
use Livewire\Component;
use App\Models\Receipt;
use Livewire\Attributes\Layout;

class ReceiptController extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';
    
    public $receipt_email, $name, $status, $receipt_id, $isEdit = false;
    public $showModal = false; 
   
    public $activeState = 1;
    public $activeCount;
    public $inactiveCount;
    protected $listeners = ['delete'];

    
    protected $rules = [
        'receipt_email' => 'required|email|unique:receipt,email',
        'status' => 'required',
        'name' => 'required|string',
    ];

    #[Layout('components.layouts.erp')]
    public function render()
    {  
        $items = Receipt::where('status',$this->activeState)->paginate(10);
        $this->activeCount = Receipt::where('status',1)->count();
        $this->inactiveCount = Receipt::where('status',0)->count();
        return view('livewire.erp.receipt', compact('items'));
    }


    

    public function create()
    {
        $this->resetForm(); // Reset form fields
        $this->resetErrorBag();
        $this->isEdit = false; // Set it to add mode
        $this->showModal = true; // Show the modal
    }

    public function store()
    {
        
        $this->validate();

        // Create a new receipt
        Receipt::create([
            'email' => $this->receipt_email,
            'status' => $this->status,
            'name' => $this->name,
        ]);

        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Receipt added successfully!']);
        $this->resetForm();
        $this->receipts = Receipt::all();
        $this->showModal = false; // Hide the modal after saving
    }

    public function edit($id)
    {
        $this->isEdit = true; 
        $receipt = Receipt::findOrFail($id);

        // Pre-fill form fields with the existing receipt data
        $this->receipt_id = $receipt->id;
        $this->receipt_email = $receipt->email;
        $this->name = $receipt->name;
        $this->status = $receipt->status;

        $this->showModal = true; // Show the modal
    }

    public function update()
    {
        $this->validate(array_merge($this->rules, [
             'receipt_email' => 'required|email|unique:receipt,email,' . $this->receipt_id,
        ]));


        $receipt = Receipt::findOrFail($this->receipt_id);
        $receipt->update([
            'email' => $this->receipt_email,
            'status' => $this->status,
            'name' => $this->name,
        ]);

       
        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Receipt updated successfully!']);
        $this->resetForm();
        $this->showModal = false; 
    }

    public function confirmDelete($id)
    {
        $this->receipt_id = $id;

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


    public function toggleStatus($id,$status)   
    {    
       
         $receipt = Receipt::find($id);

         if ($receipt) {
            
             $receipt->update(['status' => $status]);
             $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Status updated successfully']);
         } else {
            $this->dispatch('swal:toast', ['type' => 'error','title'=>'', 'message' => 'Receipt not found.']); 
         }
    }

    public function delete()
    { 
        Receipt::destroy($this->receipt_id);
        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Receipt deleted successfully!']);
    }

    private function resetForm()
    {
        // Reset form fields
        $this->receipt_email = '';
        $this->name = '';
        $this->status = '';

        $this->resetErrorBag();
    }
}


