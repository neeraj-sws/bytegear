<?php

namespace App\Livewire\Erp\SalesTarget;

use App\Models\SalesTarget;
use App\Models\SalesTargetAdd;
use App\Models\Distributor;
use App\Models\ProductCategory;
use Livewire\WithFileUploads;
use Livewire\Component;
use Livewire\WithPagination;
use DB;
use Livewire\Attributes\Layout;

class SalesTargetCreateController extends Component
{
    
    public $title, $start_date, $end_date, $sales_man_id, $total_amount, $status, $created_at;  
    public $distributors,$showModal;
    public $productcategries, $selectedCats=[];

    public $category_id,$amount;

    public $salesTargets = []; 

    public function mount()
    {
       $this->distributors = Distributor::where('role',1)->where('status',1)->get();
       $this->productcategries = ProductCategory::where('status',1)->get();

    }

    #[Layout('components.layouts.erp')]
    public function render()
    {
        $usedCategories = array_column($this->salesTargets, 'category_id');
        $availableCategories = $this->productcategries->filter(function ($category) use ($usedCategories) {
            return !in_array($category->id, $usedCategories);
        });

        return view('livewire.erp.sales_target.create', [
            'availableCategories' => $availableCategories,
        ]);
    }

    
    // Method to add a new row
    public function addRow()
    {
        $this->salesTargets[] = ['category' => '', 'amount' => ''];  // Add a blank row
    }

    // Method to remove a row
    public function removeRow($index)
    {
        unset($this->salesTargets[$index]);  // Remove the row by index
        $this->salesTargets = array_values($this->salesTargets);  // Re-index the array
    }
   
    public function store()
    { 
        
        $this->validate([
            'title' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'sales_man_id' => 'required|exists:distributor,id,role,1',
            'total_amount' => 'required|numeric',
            'status' => 'required|boolean',
        ]);
    
        // Create the SalesTarget record
        $salesTarget = SalesTarget::create([
            'title'  => $this->title,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'sales_man_id' => $this->sales_man_id,
            'total_amount' => $this->total_amount,
            'status' => $this->status,
        ]);
    
        // // Validate and insert each sales target category into the sales_targets_categories table
        foreach ($this->salesTargets as $target) {
            if (!empty($target['category_id']) && !empty($target['amount'])) {
                SalesTargetAdd::create([
                    'sales_target_id' => $salesTarget->id,
                    'category_id' => $target['category_id'],
                    'amount' => $target['amount'],
                ]);
            }
        }
    
        // Dispatch success message
        $this->dispatch('swal:toast', ['type' => 'success', 'title' => '', 'message' => 'Sales Target and Categories created successfully!']);
        return redirect()->route('erp.sales_target');
    }



    public function create()
    {
        $this->showModal = true; 
    }

    public function storeItem()
    {
        
        $this->validate([
            'category_id' => 'required',
            'amount' => 'required',
        ]);

        
        $this->salesTargets[] = ['category_id' =>$this->category_id, 'amount' =>$this->amount];

        $this->resetItemForm();
        $this->showModal = false;
    }


    private function resetItemForm()
    {
        $this->category_id = '';
        $this->amount = '';
        $this->resetErrorBag();
    }

}
