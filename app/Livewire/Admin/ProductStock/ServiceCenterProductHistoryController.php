<?php

namespace App\Livewire\Admin\ProductStock;

use App\Models\ServiceCenterStock;
use App\Models\Product;
use App\Models\ServiceCenterProductStock;
use App\Models\JobcardSerialNumber;
use App\Models\ServiceCenter;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class ServiceCenterProductHistoryController extends Component
{
    use WithPagination;
    public $service_id,$search;
    protected $paginationTheme = 'bootstrap';
public $activeCount,$inactiveCount,$showModal= false,$totalSerailNumbers=[],$serviceCenter;

    public function mount($id){
        $this->service_id=$id;
        $this->serviceCenter = ServiceCenter::find($this->service_id);
       
    }
    public function updatedSearch()
    {
        
        $this->resetPage();
    }

    #[Layout('components.layouts.adminapp')]
    public function render()
    {
        // $productstocks = ServiceCenterProductStock::with('productStock')   
        // ->where('servicecenter_id', $this->service_id)
        // ->whereHas('productStock', function ($query) {
        //     $query->where('product_name', 'like', '%' . $this->search . '%');
        // })
        // ->paginate(10);
        
         $productstocks = JobcardSerialNumber::with('product')
        ->where(function ($query) {
            $query->where('is_servicecenter', 1)->where('servicecenter_id',$this->service_id)
                  ->where(function ($q) {
                      $q->where('is_admin', 2)
                        ->orWhere('is_customer', 2)
                        ->orWhere(function ($subQ) {
                            $subQ->where('is_admin', 0)
                                 ->where('is_customer', 0);
                        });
                  });
        })
        ->where('is_erp', 0)
        ->when(!empty($this->search), function ($query) {
            $query->whereHas('product', function ($q) {
                $q->where('product_name', 'like', '%' . $this->search . '%');
            });
        })
        ->get()
        ->groupBy('product_id')
        ->map(function ($items, $productId) {
            $productName = optional($items->first()->product)->product_name;
            $unknown_serial_number = optional($items->first()->product)->unknown_serial_number;

            $admin = $items->where('is_servicecenter', 1)->where('is_admin', 0)->where('is_customer', 0);
            $intransacte = $items->where('is_admin', 2)->where('is_servicecenter', 1)->where('is_customer', 0);
            $intransactes = $items->where('is_customer',2)->where('is_servicecenter', 1)->where('is_admin',0);


            return [
                'product_id'         => $productId,
                'product_name'       => $productName,
                'unknown_serial_number'       => $unknown_serial_number,
                'admin_fresh'        => $admin->where('is_fresh', 1)->where('is_unknown_serailnumber',$unknown_serial_number)->count(),
                'admin_damage'       => $admin->where('is_damage', 1)->where('is_unknown_serailnumber',$unknown_serial_number)->count(),
                'intransacte_fresh'  => $intransacte->where('is_fresh', 1)->count() + $intransactes->where('is_fresh', 1)->count(),
                'intransacte_damage' => $intransacte->where('is_damage', 1)->count() + $intransactes->where('is_damage', 1)->count(),
            ];
        })
        ->values();

        $productstocksCount = JobcardSerialNumber::with('product')
        ->where(function ($query) {
            $query->where('is_servicecenter', 1)
                ->orWhere('is_admin', 2);
        })
        ->when(!empty($this->search), function ($query) {
            $query->whereHas('product', function ($q) {
                $q->where('product_name', 'like', '%' . $this->search . '%');
            });
        })
        ->get();
    
        $freshProductCount = $productstocksCount->where('is_fresh', 1)->count();
        $DamagedProductCount = $productstocksCount->where('is_damage', 1)->count();

        $this->activeCount = $freshProductCount;
        $this->inactiveCount = $DamagedProductCount;
        
        
   
        return view('livewire.admin.product_stock.servicecenterproducthistory',compact('productstocks'));
    }
    
     public function showSerialNumber($product_id){
        $this->showModal = true;
    
    
        $this->totalSerailNumbers = JobcardSerialNumber::with('product')
        ->where('product_id', $product_id)->where('is_servicecenter', 1)->where('servicecenter_id',$this->service_id)
        ->where('is_unknown_serailnumber', 0)
        ->where(function ($query) {
            $query->where('is_servicecenter', 1)
                ->Where('is_erp', 0)
                ->orWhere('is_admin', 2)
                ->orWhere('is_customer', 2);
        })
        ->Where('is_erp', 0)
        ->when(!empty($this->search), function ($query) {
            $query->whereHas('product', function ($q) {
                $q->where('product_name', 'like', '%' . $this->search . '%');
            });
        })
        ->get()
        ->groupBy('product_id')
        ->map(function ($items, $productId) {
            $productName = optional($items->first()->product)->product_name;
    
            $admin = $items->where('is_servicecenter', 1)->where('is_admin', 0)->where('is_customer', 0);
            $intransacte = $items->where('is_admin', 2)->where('is_servicecenter', 1)->where('is_customer', 0);
            $intransactes = $items->where('is_customer', 2)->where('is_servicecenter', 1)->where('is_admin', 0);
    
            return [
                'product_id'   => $productId,
                'product_name' => $productName,
                'fresh_serials' => $admin->where('is_fresh', 1)->pluck('serial_number')->values(),
                'damage_serials' => $admin->where('is_damage', 1)->pluck('serial_number')->values(),
                'intransacte_fresh_serials' => $intransacte->where('is_fresh', 1)->pluck('serial_number')
                    ->merge($intransactes->where('is_fresh', 1)->pluck('serial_number'))->values(),
                'intransacte_damage_serials' => $intransacte->where('is_damage', 1)->pluck('serial_number')
                    ->merge($intransactes->where('is_damage', 1)->pluck('serial_number'))->values(),
            ];
        })
        ->first() ?? []; 
    
    }

    public function resetFilter()
    {
        $this->search = '';
    }
}
