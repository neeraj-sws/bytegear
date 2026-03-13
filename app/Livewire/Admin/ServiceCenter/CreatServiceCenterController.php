<?php

namespace App\Livewire\Admin\Servicecenter;

use App\Models\{City, RegistrationProfile, ServiceCenter, State, User,UploadImage};
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;

class CreatServiceCenterController extends Component
{
    use WithFileUploads;
    
    public $isEdit=false,$states,$cities,$is_Edit= false;
    public $state_id,$city_id,$name,$date,$vertical,$request_type,$request_by,$icpEmailId,$amsEmailId,$security,$mgApplicable,$requisitionNumber,$requestDate,$aspName,$proprietorName,$fatherHusbandName,$partnerName,$registrationAddress,$pinCode,$telephoneNo,$referBy,$icpEmailID,$asmEmailID,$panNo,$aadharNo,$landlordName,$landlordAddress,$password,$gstNo,$compositeGSTIN,$gstCertificate,$companyType,$yearsSinceEstablishment,$bankName,$bankAcNo,$bankAccHolderName,$ifscCode,$serviceCenters_id;
    public $gstImg,$adharImg,$landlordAdharImg,$agreementImage,$img_id,$uploadedImageId,$uniqueId,$agreementImagePrivew,$img_idPrivew,$gstImgPrivew,$adharImgPrivew,$landlordAdharImgPrivew,$registrationProfiles,$landlordContact,$contactNumber,$altContactNumber,$demoImage;
    
    public $agreementName,$agreement_image,$agreementImageData;
    public $pan_card_image,$pancardName,$pancardData;
    public $gst_image,$gstName,$gstData;
    public $adhar_image,$adharName,$adharData;
    public $landloard_adhar_image,$landloardAdharName,$landloardAdharData,$serviceCenters;
    
    
    protected $rules = [
        'requisitionNumber' => 'required',
        'aspName' => 'required',
        'proprietorName' => 'required',
        'registrationAddress' => 'required',
        'pinCode' => 'required',
        'icpEmailID' => 'required',
        'panNo' => 'required',
        'aadharNo' => 'required',
        'landlordName' => 'required',
        'bankName' => 'required',
        'bankAcNo' => 'required',
        'bankAccHolderName' => 'required',
        'ifscCode' => 'required',
    ];

    public function mount($type = 0, $editId = null)
    {
       
        $this->states = State::where('status', 1)->get();
        $this->cities = City::get();
        if($type == 1 && $editId != null){

            $this->is_Edit = true;
            $this->serviceCenters = $serviceCenters = ServiceCenter::with('demoImage')->where('id',$editId)->first();
            $this->state_id = $serviceCenters->state;
            $this->city_id = $serviceCenters->city;
            $this->name = $serviceCenters->name;
            $this->date = $serviceCenters->date;
            $this->vertical = $serviceCenters->vertical;
            $this->request_type = $serviceCenters->request_type;
            $this->request_by = $serviceCenters->request_by;
            $this->icpEmailId = $serviceCenters->email;
            $this->email = $serviceCenters->email;
            $this->amsEmailId = $serviceCenters->amsEmailId;
            $this->security = $serviceCenters->security;
            $this->mgApplicable = $serviceCenters->mgApplicable;
            $this->serviceCenters_id = $serviceCenters->id;
            $this->demoImage = $serviceCenters->demoImage->file ?? '';
            $registrationProfile = RegistrationProfile::with('fileImage:id,file','gstImage:id,file','adharImage:id,file','landlordAdharImage:id,file','agreementImag:id,file')->where('user_id',$serviceCenters->id)->first();
            $this->requisitionNumber = $registrationProfile->requisitionNumber;
            $this->requestDate = $registrationProfile->requestDate;
            $this->aspName = $registrationProfile->aspName;
            $this->proprietorName = $registrationProfile->proprietorName;
            $this->fatherHusbandName = $registrationProfile->fatherHusbandName;
            $this->partnerName = $registrationProfile->partnerName;
            $this->registrationAddress = $registrationProfile->registrationAddress;
            $this->pinCode = $registrationProfile->pinCode;
            $this->contactNumber = $registrationProfile->telephoneNo;
            $this->referBy = $registrationProfile->referBy;
            $this->gstNo = $registrationProfile->gstNo;
            $this->compositeGSTIN = $registrationProfile->compositeGSTIN;
            $this->gstCertificate = $registrationProfile->gstCertificate;
            // $this->icpEmailID = $registrationProfile->icpEmailID;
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
            $this->landlordContact = $registrationProfile->landlordContact;
            // $this->contactNumber = $registrationProfile->contactNumber;
            $this->altContactNumber = $registrationProfile->altContactNumber;
            $this->agreementName =$registrationProfile->agreementImag->file ?? '';
            $this->agreementImage =$registrationProfile->agreementImag->id ?? '';
            $this->pancardName =$registrationProfile->fileImage->file ?? '';
            $this->img_id =$registrationProfile->fileImage->id ?? '';
            $this->gstName =$registrationProfile->gstImage->file ?? '';
            $this->gstImg =$registrationProfile->gstImage->id ?? '';
            $this->adharName =$registrationProfile->adharImage->file ?? '';
            $this->adharImg =$registrationProfile->adharImage->id ?? '';
            $this->landloardAdharName =$registrationProfile->landlordAdharImage->file ?? '';
            $this->landlordAdharImg =$registrationProfile->landlordAdharImage->id ?? '';
            
        }
    }

    public function render()
    {
        // echo "<pre>"; print_r($serviceCenters->toArray()); die;
        return view('livewire.admin.servicecenter.creatservicecenter');
    }


    
    public function store()
    {

        $this->validate();

        $emp = RegistrationProfile::create([
            'user_id' => $this->serviceCenters_id,
            'requisitionNumber' => $this->requisitionNumber,
            'requestDate' => $this->requestDate,
            'aspName' => $this->aspName,
            'proprietorName' => $this->proprietorName,
            'fatherHusbandName' => $this->fatherHusbandName,
            'partnerName' => $this->partnerName,
            'registrationAddress' => $this->registrationAddress,
            'pinCode' => $this->pinCode,
            'telephoneNo' => $this->contactNumber,
            'referBy' => $this->referBy,
            'gstNo' => $this->gstNo,
            'compositeGSTIN' => $this->compositeGSTIN,
            'gstCertificate' => $this->gstCertificate,
            'icpEmailID' => $this->icpEmailID,
          
            'asmEmailID' => $this->asmEmailID,
            'panNo' => $this->panNo,
            'aadharNo' => $this->aadharNo,
            'landlordName' => $this->landlordName,
            'landlordAddress' => $this->landlordAddress,
            'companyType' => $this->companyType,
            'yearsSinceEstablishment' => $this->yearsSinceEstablishment,
            'bankName' => $this->bankName,
            'bankAcNo' => $this->bankAcNo,
            'bankAccHolderName' => $this->bankAccHolderName,
            'ifscCode' => $this->ifscCode,
            'status' => 1,
            'file' => $this->img_id,
        ]);

        $user = ServiceCenter::find($this->serviceCenters_id);
        $user->update([ 
           
            'password' => Hash::make($this->password),
            'status' => 1,
        ]);
        
            $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Service Center added successfully!']);
            $this->resetForm();
       
    }

    public function update()
    {
        $serviceCenter = ServiceCenter::find($this->serviceCenters_id);
        $serviceCenter->update([ 
            'state' => $this->state_id,
            'city' => $this->city_id,
            'name'  => $this->name,
            'date' => $this->date,
            'vertical' => $this->vertical,
            'phone' => $this->contactNumber,
            'request_type' => $this->request_type,
            'email' => $this->icpEmailId,
            'amsEmailId'  => $this->amsEmailId,
            'security' => $this->security,
            'mgApplicable'  => $this->mgApplicable,
            'request_by'  => $this->request_by,
        ]);

        $registrationProfile = RegistrationProfile::where('user_id',$serviceCenter->id)->first();
        
        if (!empty($this->agreementImageData)) {
            $this->agreementImage = $this->agreementImageData->id;
        }
        if (!empty($this->pancardData)) {
            $this->img_id = $this->pancardData->id;
        }
        if (!empty($this->gstData)) {
            $this->gstImg = $this->gstData->id;
        }
        if (!empty($this->adharData)) {
            $this->adharImg = $this->adharData->id;
        }
        if (!empty($this->landloardAdharData)) {
            $this->landlordAdharImg = $this->landloardAdharData->id;
        }

        $registrationProfile->update([ 
            'requisitionNumber' => $this->requisitionNumber,
            'requestDate' => $this->requestDate,
            'aspName' => $this->aspName,
            'proprietorName' => $this->proprietorName,
            'fatherHusbandName' => $this->fatherHusbandName,
            'partnerName' => $this->partnerName,
            'registrationAddress' => $this->registrationAddress,
            'pinCode' => $this->pinCode,
            'telephoneNo' => $this->contactNumber,
            'referBy' => $this->referBy,
            'gstNo' => $this->gstNo,
            'compositeGSTIN' => $this->compositeGSTIN,
            'gstCertificate' => $this->gstCertificate,
            'icpEmailID' => $this->icpEmailID,
            'asmEmailID' => $this->asmEmailID,
            'panNo' => $this->panNo,
            'aadharNo' => $this->aadharNo,
            'landlordName' => $this->landlordName,
            'landlordAddress' => $this->landlordAddress,
            'companyType' => $this->companyType,
            'yearsSinceEstablishment' => $this->yearsSinceEstablishment,
            'bankName' => $this->bankName,
            'bankAcNo' => $this->bankAcNo,
            'bankAccHolderName' => $this->bankAccHolderName,
            'ifscCode' => $this->ifscCode,
            'file' => !empty($this->img_id) ? $this->img_id : 0,
            'landlordAdharImg' =>!empty($this->landlordAdharImg) ? $this->landlordAdharImg : 0,
            'adharImg' => !empty($this->adharImg) ? $this->adharImg : 0,
            'gstImg' =>!empty($this->gstImg) ? $this->gstImg : 0,
            'agreementImage' =>!empty($this->agreementImage) ? $this->agreementImage : 0,
            'landlordContact' => $this->landlordContact,
            'contactNumber' => $this->contactNumber,
            'altContactNumber' => $this->altContactNumber,
        ]);

        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Service Center update successfully!']);
        $this->resetForm();
        return redirect('admin/active-service-center');
    }

    private function resetForm()
    {
        $this->serviceCenters_id='';
        $this->requisitionNumber='';
        $this->requestDate='';
        $this->aspName='';
        $this->proprietorName='';
        $this->fatherHusbandName='';
        $this->partnerName='';
        $this->registrationAddress='';
        $this->pinCode='';
        $this->telephoneNo='';
        $this->referBy='';
        $this->gstNo='';
        $this->compositeGSTIN='';
        $this->gstCertificate='';
        $this->icpEmailID='';
        $this->asmEmailID='';
        $this->panNo='';
        $this->aadharNo='';
        $this->landlordName='';
        $this->landlordAddress='';
        $this->companyType='';
        $this->yearsSinceEstablishment='';
        $this->bankName='';
        $this->bankAcNo='';
        $this->bankAccHolderName='';
        $this->ifscCode='';
        $this->resetErrorBag();
    }

    public function updatedAgreementImage()
    {
        if (!empty($this->agreement_image)) {
            $this->agreementName = $this->agreement_image->store("uploads", "public_root");
            $uploadid = UploadImage::create([
                "file" => $this->agreementName,
            ]);
            $this->agreementImageData = $uploadid;
        }

        $this->dispatch('swal:toast', ['type' => 'success', 'title' => 'Agreement uploaded',]);
    }
    
    public function updatedPanCardImage()
    {
        if (!empty($this->pan_card_image)) {
            $this->pancardName = $this->pan_card_image->store("uploads", "public_root");
            $uploadid = UploadImage::create([
                "file" => $this->pancardName,
            ]);
            $this->pancardData = $uploadid;
        }

        $this->dispatch('swal:toast', ['type' => 'success', 'title' => 'Pan Card uploaded',]);
    }
    
    public function updatedGstImage()
    {
        if (!empty($this->gst_image)) {
            $this->gstName = $this->gst_image->store("uploads", "public_root");
            $uploadid = UploadImage::create([
                "file" => $this->gstName,
            ]);
            $this->gstData = $uploadid;
        }

        $this->dispatch('swal:toast', ['type' => 'success', 'title' => 'Gst uploaded',]);
    }
    public function updatedAdharImage()
    {
        if (!empty($this->adhar_image)) {
            $this->adharName = $this->adhar_image->store("uploads", "public_root");
            $uploadid = UploadImage::create([
                "file" => $this->adharName,
            ]);
            $this->adharData = $uploadid;
        }

        $this->dispatch('swal:toast', ['type' => 'success', 'title' => 'Adhar uploaded',]);
    }
    public function updatedLandloardAdharImage()
    {
        if (!empty($this->landloard_adhar_image)) {
            $this->landloardAdharName = $this->landloard_adhar_image->store("uploads", "public_root");
            $uploadid = UploadImage::create([
                "file" => $this->landloardAdharName,
            ]);
            $this->landloardAdharData = $uploadid;
        }

        $this->dispatch('swal:toast', ['type' => 'success', 'title' => 'Landloard Adhar uploaded',]);
    }


}
