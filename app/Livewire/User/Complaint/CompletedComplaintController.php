<?php

namespace App\Livewire\User\Complaint;

use App\Models\Complaint;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;


class CompletedComplaintController extends Component
{
    public $showModal=false;   
    public $tranjectId,$dateOfDispach,$billNoDispach,$currierName,$dispatch_img,$complaint_id; 
    public $uploadedImageId,$uniqueId,$imagePreview,$imageExtension;
    
    public function render()
    {
        $complaints = Complaint::where('service_center_id', Auth::guard('web')->user()->id)->whereIN('status',[2,1])->where('dispatch_status',1)->paginate(10);
        return view('livewire.user.complaint.complitedComplaint',compact('complaints'));
    }

    public function showModel($id)
    {
        $complaint = Complaint::with('dispatchImg')->find($id);
        $this->tranjectId =  $complaint->tranjectId;
        $this->dateOfDispach = $complaint->dateOfDispach ;
        $this->billNoDispach =$complaint->billNoDispach ;
        $this->currierName =$complaint->currierName ;
        $this->dispatch_img = $complaint->dispatchImg?->file;
        $this->imagePreview = $complaint->dispatchImg?->file;
        $this->imageExtension = $complaint->dispatchImg?->ext;
        $this->showModal = true;
    }
}
