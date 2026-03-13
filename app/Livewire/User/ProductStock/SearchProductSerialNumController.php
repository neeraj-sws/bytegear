<?php

namespace App\Livewire\User\ProductStock;

use App\Models\Jobcard;
use App\Models\JobCardProduct;
use App\Models\JobcardSerialNumber;
use Auth;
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
 
    public function render()
    { 
   
        $this->jobcardSearch = jobcardSerialNumber::with('product')->where('serial_number', $this->query)->where('is_servicecenter',1)->first(); 
        $sars = $this->query;
        $userid = Auth::guard('web')->user()->id;
        if ($this->query) { 
            $this->jobcarSerialnumber  = JobcardSerialNumber::where('is_servicecenter',1)->where('servicecenter_id',$userid)->whereRaw("FIND_IN_SET(?, serial_number)", [$this->query])->pluck('id')->toArray();
            $jobcardsn = $this->jobcarSerialnumber;
            $this->productStocks = JobCardProduct::with('jobcard')
            ->whereHas('jobcard', function ($query) {
              $query->whereNot('reciever_type', 1);
            })
            ->where(function ($query) use ($jobcardsn) {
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
        //     $this->productStocks = JobCardProduct::with('jobcard')->get(); 
        // }   
        return view('livewire.user.product_stock.searchproductserialnum');
    }

   
}
