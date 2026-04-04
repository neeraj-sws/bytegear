<?php

namespace App\Livewire\Erp\ProductStock;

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
    public $jobcardSearch;
    public $query,$jobcarSerialnumber;
  
    public $products = [];
    
    public function mount()
    {
        $this->query = request()->query('query', '');   
    }
    #[Layout('components.layouts.erp')]
 
    public function render()
    { 
        
        $this->jobcardSearch = jobcardSerialNumber::with('product')->where('serial_number', $this->query)->first(); 
       
        
        $sars = $this->query;
        if ($this->query) { 
            $this->jobcarSerialnumber  = JobcardSerialNumber::whereRaw("FIND_IN_SET(?, serial_number)", [$this->query])->pluck('id')->toArray();
           
            $jobcardsn = $this->jobcarSerialnumber;
            $this->productStocks = JobCardProduct::with('jobcard','product')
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
        //     $this->productStocks = JobCardProduct::with('jobcard','product')->get(); 
        // }   

        // echo "<pre>";print_r($this->jobcardSearch->toArray());die;
        return view('livewire.erp.product_stock.searchproductserialnum');
    }

   
}
