<?php

namespace App\Livewire\Admin\ProductStock;

use App\Models\Jobcard;
use App\Models\JobCardProduct;
use App\Models\JobcardSerialNumber;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\On;
use Request;

class SearchProductSerialNumController extends Component
{
    public $productstock,$search;
    public $showModal=false,$isEdit=false;
    public $productStocks =[];
    public $productSerailNum;
    public $jobcardSearch,$jobcarSerialnumber;
    public $query;
  
    public $products = [];
    
    public function mount()
    {
        $this->query = request()->query('query', '');   
    }
    #[Layout('components.layouts.adminapp')]
 
    public function render()
    { 
        
                $this->jobcardSearch = jobcardSerialNumber::with('product')->where('serial_number', $this->query)->where('is_admin',1)->first(); 

        $sars = $this->query;
        if ($this->query) { 
            $this->jobcarSerialnumber  = JobcardSerialNumber::where('is_admin',1)->whereRaw("FIND_IN_SET(?, serial_number)", [$this->query])->pluck('id')->toArray();
          
            $jobcardsn = $this->jobcarSerialnumber;
            $this->productStocks = JobCardProduct::with('jobcard')
                ->where(function($query) use ($jobcardsn) {
                    foreach ($jobcardsn as $id) {
                        $query->orWhereRaw("JSON_CONTAINS(jobcard_serial_numbers, '[{$id}]')");
                    }
                })
                ->get();  
            if($this->query && empty($jobcardsn)){
                $this->productStocks = null;
            }
        }
        // else{
            // $this->productStocks = JobCardProduct::with('jobcard')->get(); 
            // ->whereHas('jobcard', function ($query) {
            //     $query->where('is_admin',1)->where('is_servicecenter',0)->where('is_erp',0)->where('is_customer',0);
            // }) 
        // }   
        return view('livewire.admin.product_stock.searchproductserialnum');
    }

   
}
