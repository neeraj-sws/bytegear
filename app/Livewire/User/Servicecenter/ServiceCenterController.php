<?php

namespace App\Livewire\User\Servicecenter;

use App\Models\{City, RegistrationProfile,ServiceCenter, State,UploadImage};
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\WithFileUploads;

class ServiceCenterController extends Component
{
     use WithFileUploads;
     
    public $id;
    public $isEdit=false,$states,$cities,$is_Edit= false;
    public $state_id,$city_id,$name,$date,$vertical,$request_type,$request_by,$icpEmailId,$amsEmailId,$security,$mgApplicable,$requisitionNumber,$requestDate,$aspName,$proprietorName,$fatherHusbandName,$partnerName,$registrationAddress,$pinCode,$telephoneNo,$referBy,$icpEmailID,$asmEmailID,$panNo,$aadharNo,$landlordName,$landlordAddress,$password,$gstNo,$compositeGSTIN,$gstCertificate,$companyType,$yearsSinceEstablishment,$bankName,$bankAcNo,$bankAccHolderName,$ifscCode,$serviceCenters_id,$gstImg,$adharImg,$landlordAdharImg,$agreementImage,$img_id,$uploadedImageId,$uniqueId,$landlordContact,$altContactNumber;
    public $defofile;
    public $agreementName,$agreement_image,$agreementImageData;
    public $pan_card_image,$pancardName,$pancardData;
    public $gst_image,$gstName,$gstData;
    public $adhar_image,$adharName,$adharData;
    public $landloard_adhar_image,$landloardAdharName,$landloardAdharData;

    protected $rules = [
            'aspName' => 'required',
            'proprietorName' => 'required',
            'registrationAddress' => 'required',
            'pinCode' => 'required',
            'panNo' => 'required',
            'telephoneNo' => 'required|digits:10',
            'altContactNumber' => 'required|digits:10',
            'landlordContact' => 'required|digits:10',
            'aadharNo' => 'required',
            'landlordName' => 'required',
            'bankName' => 'required',
            'bankAcNo' => 'required',
            'bankAccHolderName' => 'required',
            'ifscCode' => 'required',
    ];
    
    protected function messages()
    {
        return [
            'aspName.required' => 'The ASC Name field is required.',
            'altContactNumber.required' => 'The Alt Contact Number field is required.',
            'bankAcNo.required' => 'The Bank Account Number field is required.',
            'bankAccHolderName.required' => 'The Bank Account Holder Name field is required.',
            'landlordContact.required' => 'The Landlord contact field is required.',
            
        ];
    }


    public function mount($id)
    {
        $this->id = base64_decode($id);
        $this->states = State::where('status', 1)->get();
        $this->cities = City::get();

    }
    #[Layout('components.layouts.guest')] 
    public function render()
    {
        $serviceCenters = ServiceCenter::with('demoImage')->where('id',$this->id)->first();
        $this->state_id = $serviceCenters->state;
        $this->city_id = $serviceCenters->city;
        $this->name = $serviceCenters->name;
        $this->date = $serviceCenters->date;
        $this->vertical = $serviceCenters->vertical;
        $this->request_type = $serviceCenters->request_type;
        $this->request_by = $serviceCenters->request_by;
        $this->icpEmailId = $serviceCenters->email;
        $this->amsEmailId = $serviceCenters->amsEmailId;
        $this->security = $serviceCenters->security;
        $this->mgApplicable = $serviceCenters->mgApplicable;
        $this->mgApplicable = $serviceCenters->mgApplicable;
        $this->serviceCenters_id = $serviceCenters->id;
        $uniqueNumber = date('Y').date('m').date('d').$serviceCenters->id;
        $this->requisitionNumber = $uniqueNumber;
        $this->defofile = $serviceCenters->demoImage?->file;
        // echo "<pre>"; print_r($serviceCenters->toArray()); die;
        return view('livewire.user.servicecenter.servicecenter');
    }

    public function store()
    {
        
        $this->validate();
     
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
        
        
        $registrationProfile =  RegistrationProfile::where('user_id',$this->serviceCenters_id)->first();
        $registrationProfile->update([
            'user_id' => $this->serviceCenters_id,
            'requisitionNumber' => $this->requisitionNumber,
            'requestDate' => $this->requestDate,
            'aspName' => $this->aspName,
            'proprietorName' => $this->proprietorName,
            'fatherHusbandName' => $this->fatherHusbandName,
            'partnerName' => $this->partnerName,
            'registrationAddress' => $this->registrationAddress,
            'pinCode' => $this->pinCode,
            'telephoneNo' => $this->telephoneNo,
            'altContactNumber' => $this->altContactNumber,
            'referBy' => $this->referBy,
            'gstNo' => $this->gstNo,
            'compositeGSTIN' => $this->compositeGSTIN,
            'gstCertificate' => $this->gstCertificate,
            'icpEmailID' =>  $this->icpEmailId,
            'asmEmailID' => $this->amsEmailId,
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
            'landlordAdharImg' => $this->landlordAdharImg,
            'adharImg' => $this->adharImg,
            'gstImg' => $this->gstImg,
            'agreementImage' => $this->agreementImage,
            'landlordContact' => $this->landlordContact,
        ]);

        $user = ServiceCenter::find($this->serviceCenters_id);
        $user->update([ 
            'status' => 1,
        ]);
        
            $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Service Center added successfully!']);
            $this->resetForm();
            return redirect('/login');
       
    }

    #[On('imageUploaded')]
    public function handleImageUploaded($payload)
    {
        $this->uploadedImageId = $payload['imageId'];
        $this->uniqueId = $payload['uniqueId'];
        $uniq = $payload['uniqueId'];

        $this->$uniq = $this->uploadedImageId;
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

        $this->dispatch('swal:toast', ['type' => 'success', 'title' => 'Agreement uploaded',]);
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

        $this->dispatch('swal:toast', ['type' => 'success', 'title' => 'Agreement uploaded',]);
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

        $this->dispatch('swal:toast', ['type' => 'success', 'title' => 'Agreement uploaded',]);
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

        $this->dispatch('swal:toast', ['type' => 'success', 'title' => 'Agreement uploaded',]);
    }

}
