<?php

namespace App\Livewire\Admin;

use App\Models\Jobcard;
use App\Models\AdminProductStock;
use App\Models\Complaint;
use App\Models\ServiceCenter;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Auth;

class Dashboard extends Component
{
    public $countin_transit=0,$count_deliver=0,$count_product_stocks=0,$count_jobcard=0,$count_complaints=0
    ,$complaintdispatch=0,$completedcomplaint=0,$count_servicecenter=0,$servicecenter_inactive=0,$servicecenter_active=0,$count_complainttd=0,$product_stock_fresh=0,$product_stocks_Damage=0;

    #[Layout('components.layouts.adminapp')]
    public function render()
    {
        $this->countin_transit=Jobcard::with('jobcardProduct.jobcardSerialNumber')->whereIn('is_admin',[1,2])->where('is_dispatch',1)->count();

        $this->count_deliver=Jobcard::with('jobcardProduct.jobcardSerialNumber')->where('is_admin',1)->whereIn('reciever_type',[1,2,5,4])->where('is_dispatch',2)->count();

        $this->count_product_stocks=AdminProductStock::sum('remaining');
        $this->product_stock_fresh=AdminProductStock::sum('fresh_product');
        $this->product_stocks_Damage=AdminProductStock::sum('damage_product');
      

        $this->count_jobcard=Jobcard::with('jobcardProduct.jobcardSerialNumber')->where('status',0)->where('is_admin',1)->whereIn('is_dispatch',[0,3])->count();
        $this->count_servicecenter=ServiceCenter::with(['State','City','CsProfile:id,unique_id,user_id'])->where('status',0)->count();
        $this->servicecenter_inactive=ServiceCenter::with(['State','City','CsProfile:id,unique_id,user_id'])->whereIN('status',[1,3])->count();
        $this->servicecenter_active= ServiceCenter::with(['State','City','ServiceJobcardProductStocks'])->where('status',2)->count();

        $this->count_complainttd=Complaint::where('condition','td')->orWhere('condition', 'doa')->count();
        $this->count_complaints=Complaint::where('status',0)->count();
        return view('livewire.admin.dashboard');
    }
}
