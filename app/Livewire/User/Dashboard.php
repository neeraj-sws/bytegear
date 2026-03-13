<?php

namespace App\Livewire\User;
use App\Models\Jobcard;
use App\Models\ServiceCenterProductStock;
use App\Models\Complaint;
use Livewire\Component;
use Auth;

class Dashboard extends Component
{
    public $countin_transit=0,$count_deliver=0,$count_product_stocks=0,$count_jobcard=0,$count_complaints=0
    ,$complaintdispatch=0,$completedcomplaint=0;


    public function render()
    {
        $userid = Auth::guard('web')->user()->id;
        $this->countin_transit=Jobcard::with('jobcardProduct.jobcardSerialNumber')
        ->whereIn('is_admin', [1,2])
        ->where('is_dispatch', 1)
        ->where('servicecenter_id', $userid)
        ->count();

        $this->count_deliver=Jobcard::with('jobcardProduct.jobcardSerialNumber')->where('servicecenter_id',$userid)->whereIn('reciever_type', [2 ,5])->where('is_dispatch',2)->count();

        $this->count_product_stocks=ServiceCenterProductStock::where('servicecenter_id', $userid)
                                         ->sum('remaining');
        $this->count_jobcard=Jobcard::with('jobcardProduct.jobcardSerialNumber')->where('servicecenter_id',$userid)->whereIn('reciever_type', [2 ,5])->whereNot('is_servicecenter', 2)->whereIn('is_dispatch',[0,3])->count();
        $this->count_complaints=Complaint::where('service_center_id',$userid)->where('status',0)->count();
        $this->complaintdispatch=Complaint::where('service_center_id',$userid)->where('status', 1)->where('dispatch_status', 0)->count();

        $this->completedcomplaint= Complaint::where('service_center_id',$userid)->whereIN('status',[2,1])->where('dispatch_status',1)->count();

        return view('livewire.user.dashboard');
    }
}
