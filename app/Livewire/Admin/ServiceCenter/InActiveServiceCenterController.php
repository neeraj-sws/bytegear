<?php

namespace App\Livewire\Admin\ServiceCenter;

use App\Models\{RegistrationProfile, ServiceCenter};
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class InActiveServiceCenterController extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    public $states,$showModal=false,$isEdit =false,$cities = [],$date,$name,$state_id,$city_id,$request_by,$mobile_number,$ams_email,$GSTNo,$vertical,$request_type,$icp_email,$security,$mgApplicable,$serviceCenterId ,$confirmingDelete,$uploadedImageId,$uniqueId,$demo_file,$editId;
   
    public $requisitionNumber, $requestDate, $aspName, $proprietorName, $fatherHusbandName, $partnerName, $registrationAddress, $pinCode, $telephoneNo, $referBy, $gstNo, $compositeGSTIN, $gstCertificate,$icpEmailID, $asmEmailID, $panNo, $aadharNo, $landlordName, $landlordAddress, $companyType,$yearsSinceEstablishment, $bankName, $bankAcNo, $bankAccHolderName, $ifscCode,$amsEmailId,$agreementImage,$pancardImage,$gstImage,$adharImage,$landlordAdharImage;

    protected $listeners = ['delete'];

    #[Layout('components.layouts.adminapp')]
    public function render()
    {
        $servicecenters = ServiceCenter::with(['State','City','CsProfile:id,unique_id,user_id'])->whereIN('status',[1,3])->orderBy('created_at', 'desc')->paginate(10); 
        return view('livewire.admin.servicecenter.inactiveservicecenter',compact('servicecenters'));
    }

    public function changeStatus($id,$status)
    {
        $serviceCenter =  ServiceCenter::find($id);
        $serviceCenter->update([
            'status' => $status,
        ]);
        $email = $serviceCenter->email;

        $details = [
            'userName' => $serviceCenter->name,
            'status' => $status,
            'serviceCenter' => $serviceCenter, 
        ];
        
        sendEmail('livewire.admin.auth.serviceSernterStatus', $details, $email,'Your Account Status Confirmation','Your Account Status Confirmation');
       
        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Status change successfully!']);
    }

    public function edit($id)
    {
        $this->isEdit = true;
        $this->editId = $id;
    }

    public function resindEmail($id)
    {
        $servicecenter = ServiceCenter::findOrFail($id);
        // echo "<pre>"; print_r($servicecenter->toArray()); die;

        $email = $servicecenter->email;

        $details = [
            'userName' => $servicecenter->name,
            'status' => $servicecenter->status,
            'serviceCenter' => $servicecenter, 
        ];

       $responce =  sendEmail('livewire.admin.auth.serviceSernterStatus', $details, $email,'Your Account Status Confirmation','Your Account Status Confirmation');
        if($responce){
            $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Email Resend Successfully!']);
        }else{
            $this->dispatch('swal:toast', ['type' => 'error', 'title' => 'Error', 'message' => 'Failed to send email. Please try again  later!',]);
        }
    }

    public function showData($id)
    {
        $this->showModal = true;
        $serviceCenter = ServiceCenter::find($id);
        $this->state_id = $serviceCenter->State->state_title;
        $this->city_id = $serviceCenter->City->city_name;
         $this->name = $serviceCenter->name;
        $this->date = $serviceCenter->date;
        $this->vertical = $serviceCenter->vertical;
        $this->request_type = $serviceCenter->request_type;
        $this->icpEmailID = $serviceCenter->email;
         $this->amsEmailId = $serviceCenter->amsEmailId;
        $this->security = $serviceCenter->security;
         $this->mgApplicable = $serviceCenter->mgApplicable;
         $this->request_by = $serviceCenter->request_by;

        $registrationProfile = RegistrationProfile::with(['fileImage','gstImage','adharImage','landlordAdharImage','agreementImag'])->where('user_id',$serviceCenter->id)->first();
        // echo "<pre>"; print_r($registrationProfile->toArray()); die;
        $this->requisitionNumber = $registrationProfile->requisitionNumber;
        $this->requestDate = $registrationProfile->requestDate;
        $this->aspName = $registrationProfile->aspName;
        $this->proprietorName = $registrationProfile->proprietorName;
        $this->fatherHusbandName = $registrationProfile->fatherHusbandName;
        $this->partnerName = $registrationProfile->partnerName;
        $this->registrationAddress = $registrationProfile->registrationAddress;
        $this->pinCode = $registrationProfile->pinCode;
        $this->telephoneNo = $registrationProfile->telephoneNo;
        $this->referBy = $registrationProfile->referBy;
        $this->gstNo = $registrationProfile->gstNo;
        $this->compositeGSTIN = $registrationProfile->compositeGSTIN;
        $this->gstCertificate = $registrationProfile->gstCertificate;
        $this->icpEmailID = $registrationProfile->icpEmailID;
        $this->asmEmailID = $registrationProfile->asmEmailID;
        $this->panNo = $registrationProfile->panNo;
        $this->aadharNo = $registrationProfile->aadharNo;
        $this->landlordName = $registrationProfile->landlordName;
        $this->landlordAddress = $registrationProfile->landlordAddress;
        $this->companyType = $registrationProfile->companyType;
        $this->yearsSinceEstablishment = $registrationProfile->yearsSinceEstablishment;
        $this->bankName = $registrationProfile->bankName;
        $this->bankAcNo = $registrationProfile->bankAcNo;
        $this->bankAccHolderName = $registrationProfile->bankAccHolderName;
        $this->ifscCode = $registrationProfile->ifscCode;
        $this->agreementImage = $registrationProfile->agreementImag?->file;
        $this->pancardImage = $registrationProfile->fileImage?->file;
        $this->gstImage = $registrationProfile->gstImage?->file;
        $this->adharImage = $registrationProfile->adharImage?->file;
        $this->landlordAdharImage = $registrationProfile->landlordAdharImage?->file;
    }


}

