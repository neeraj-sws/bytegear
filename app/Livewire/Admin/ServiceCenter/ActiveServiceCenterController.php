<?php

namespace App\Livewire\Admin\Servicecenter;

use App\Models\{City, RegistrationProfile, ServiceCenter, State, JobcardSerialNumber};
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Component;

class ActiveServiceCenterController extends Component
{
    public $isEdit=false,$states,$cities,$showModal=false;
    public $state_id,$city_id,$name,$date,$vertical,$request_type,$request_by,$icpEmailId,$amsEmailId,$security,$mgApplicable,$requisitionNumber,$requestDate,$aspName,$proprietorName,$fatherHusbandName,$partnerName,$registrationAddress,$pinCode,$telephoneNo,$referBy,$icpEmailID,$asmEmailID,$panNo,$aadharNo,$landlordName,$landlordAddress,$password,$gstNo,$compositeGSTIN,$gstCertificate,$companyType,$yearsSinceEstablishment,$bankName,$bankAcNo,$bankAccHolderName,$ifscCode,$serviceCenters_id,$img_id,$uploadedImageId,$uniqueId,$agreementImage,$pancardImage,$gstImage,$adharImage,$landlordAdharImage;
    
    public $login_on,$sid,$status =3,$pending,$inactive,$active,$notapprove,$editId,$mobile_number,$ams_email,$GSTNo,$icp_email,$serviceCenterId ,$confirmingDelete,$demo_file,$category,$demo_filePrivew,$serviCeCenters;

   protected $listeners = ['loginOn'];

    public function mount()
    { 
        $this->states = State::where('status', 1)->get();
        $this->cities = City::get();
    }

    #[Layout('components.layouts.adminapp')]
    public function render()
    {
         $this->pending = ServiceCenter::with(['State','City','CsProfile:id,unique_id,user_id'])->where('status',0)->count();
        $this->notapprove = ServiceCenter::with(['State','City','CsProfile:id,unique_id,user_id'])->whereIN('status',[1,3])->count();
        $this->inactive = ServiceCenter::with(['State','City','CsProfile:id,unique_id,user_id'])->where('status',2)->where('login_on',0)->count();
        $this->active = ServiceCenter::with(['State','City','ServiceJobcardProductStocks'])->where('login_on',1)->where('status',2)->count();
        $query = ServiceCenter::with(['State','City','ServiceJobcardProductStocks'])->orderBy('created_at', 'desc');
        if($this->status == 4){
            $query->where('login_on',0)->where('status',2);
        }else{
        if($this->status == 3){
            $query->where('login_on',1)->where('status',2);
        }elseif($this->status == 2){
            $query->whereIN('status',[1,3]);
        }else{
            $query->where('status',0);
        }
        }
        $servicecenters = $query->orderBy('created_at', 'desc')->paginate(10); 
        // echo "<pre>"; print_r($serviceCenters->toArray()); die;
        return view('livewire.admin.servicecenter.activeservicecenter',compact('servicecenters'));
    }
     public function closeAddForm(){
        $this->resetForm(); 
        $this->resetErrorBag();
        $this->showModal = false;
    }

    
     public function create()
    {
        $this->resetForm(); 
        $this->resetErrorBag();
        $this->states = State::where('status',1)->get();
        $this->cities = City::get();
        $this->isEdit = false;
        $this->date = date('Y-m-d'); 
        $this->showModal = "show";
    }
    
    
     public function store()
    {
        $validateRules = [
            'date' => 'required',
            'name' => 'required',
            'state_id' => 'required',
            'city_id' => 'required',
            'request_by' => 'required',
            'mobile_number' => 'required|digits:10',
            'ams_email' => 'required|email',
            'GSTNo' => 'required',
            'request_type' => 'required',
            'icp_email' => 'required|email|unique:service_centers,email',
            'category' => 'required',
            'password' => 'required',
            // 'mgApplicable' => 'required',
        ];

        $attributeNames = [
           'icp_email' => 'ICP Email',
            'ams_email' => 'AMS Email',
            'GSTNo' => 'GST',
        ];
        
        $customMessages = [
            'icp_email.required' => 'The ASC Email field is required.',
            'ams_email.required' => 'The AMS Email field is required.',
            'GSTNo.required' => 'The GST field is required.',
            'icp_email.unique' => 'The ASC Email has already been taken.',
        ];
        
        $this->validate($validateRules, $customMessages, $attributeNames);
        
            
        if (!empty($this->profile_image)) {
            $this->profile_id = $this->profile_image->id;
        }
        $serviceCenter = ServiceCenter::create([
            'state' => $this->state_id,
            'city' => $this->city_id,
            'name'  => $this->name,
            'date' => $this->date,
            'vertical' => $this->vertical,
            'request_type' => $this->request_type,
            'email' => $this->icp_email,
            'phone' => $this->mobile_number,
            'amsEmailId'  => $this->ams_email,
            'security' => $this->security,
            'mgApplicable'  => $this->mgApplicable,
            'GSTNo'  => $this->GSTNo,
            'request_by'  => $this->request_by,
            'category'  => $this->category,
            'show_password'  => $this->password,
            'password'  =>Hash::make($this->password),
            'demo_file'  => $this->profile_id ?? 0,
        ]);
        RegistrationProfile::create([
            'unique_id' =>date('Y').date('m').date('d').$serviceCenter->id,
            'user_id'=>$serviceCenter->id,
        ]);

        $mydata['id'] = $serviceCenter->id;
        $mydata['name'] = $serviceCenter->name;
        $mydata['date'] = $serviceCenter->date;
        $email = $this->icp_email;

       sendEmail('livewire.auth.registrationemail', $mydata, $email,'Registration Profile Complete','Registration Profile');
       
        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Service Center added successfully!']);
        $this->resetForm();
        $this->showModal = ""; 
    }
    
     public function updateStatus($status)
    {
        $this->status = $status;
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

        $registrationProfile = RegistrationProfile::where('user_id',$serviceCenter->id)->first();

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
    
    public function GeneratePassword($id)
    {
        $user = ServiceCenter::find($id);
        $newPassword = $this->generateStrongPassword(10);
        $user->password = Hash::make($newPassword);
        $user->save();

        $mydata['newpassword'] = $newPassword;
        $mydata['name'] = $user->name;
        $email = $user->email;

        $responce =  sendEmail('livewire.auth.password-generated', $mydata, $email, 'Password Reset Notification', 'Password Reset Notification');
        if ($responce) {
            $this->dispatch('swal:toast', ['type' => 'success', 'title' => '', 'message' => 'Email Resend Successfully!']);
        } else {
            $this->dispatch('swal:toast', ['type' => 'success', 'title' => '', 'message' => 'Failed to send email. Please try again  later!']);
        }
    }
    function generateStrongPassword($length = 10)
    {
        $upper   = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $lower   = 'abcdefghijklmnopqrstuvwxyz';
        $numbers = '0123456789';
        $special = '!@#$%^&*()_+-={}[]|:;<>,.?/~`';

        // Ensure at least one of each type is included
        $password = $upper[random_int(0, strlen($upper) - 1)] .
            $lower[random_int(0, strlen($lower) - 1)] .
            $numbers[random_int(0, strlen($numbers) - 1)] .
            $special[random_int(0, strlen($special) - 1)];

        // Fill the rest with random mix
        $all = $upper . $lower . $numbers . $special;
        for ($i = 4; $i < $length; $i++) {
            $password .= $all[random_int(0, strlen($all) - 1)];
        }

        // Shuffle for randomness
        return str_shuffle($password);
    }
    
     public function edit($id)
    {
        $this->isEdit = true;
        $this->editId = $id;
    }
    
      public function resindEmail($id)
    {
        $serviceCenter = ServiceCenter::findOrFail($id);

        // $email = $servicecenter->email;
        // // $email = 'khushboo@yopmail.com';

        // $details = [
        //     'userName' => $servicecenter->name,
        //     'status' => $servicecenter->status,
        //     'serviceCenter' => $servicecenter, 
        // ];
        
         $mydata['id'] = $serviceCenter->id;
        $mydata['name'] = $serviceCenter->name;
        $mydata['date'] = $serviceCenter->date;
        $email = $serviceCenter->email;
       // $email = 'khushboo@yopmail.com';

       $responce = sendEmail('livewire.auth.registrationemail', $mydata, $email,'Registration Profile Complete','Registration Profile');

       //$responce =  sendEmail('livewire.admin.auth.serviceSernterStatus', $details, $email,'Your Account Status Confirmation','Your Account Status Confirmation');
        if($responce){
            $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Email Resend Successfully!']);
        }else{
            $this->dispatch('swal:toast', ['type' => 'error', 'title' => 'Error', 'message' => 'Failed to send email. Please try again  later!',]);
        }
    }


    public function toggleLogin($id, $login)
    {
        $this->sid = $id;
        $this->login_on = $login;
        
        
        $hasStock = $this->checkStock($id);
      
        if ($login == 0 && $hasStock) {
            $this->dispatch('swal:toast', [
                'type' => 'error',
                'title' => 'Stock Available',
                'message' => 'Cannot disable login because stock is still available for this service center.',
                'el' => 'checkbox-' . $id,
            ]);
            
            
            $this->login_on = 1; // keep login on in UI
        } else {
            $this->dispatch('swal:confirm', [
                'title' => 'Are you sure?',
                'text' => 'This will change the login access for this service center.',
                'icon' => 'warning',
                'showCancelButton' => true,
                'confirmButtonText' => 'Yes, update it!',
                'cancelButtonText' => 'Cancel',
                'action' => 'loginOn',
                'el' => $this->login_on
            ]);
        }

    }
    
    public function loginOn()
    {
        $servicecenter = ServiceCenter::find($this->sid);
    
        if ($servicecenter) {
    
            $servicecenter->update(['login_on' => $this->login_on]);
    
            $statusText = $this->login_on ? 'enabled' : 'disabled';
    
            $this->dispatch('swal:toast', [
                'type' => 'success',
                'title' => 'Login Status Updated',
                'message' => "Login access has been {$statusText} successfully!"
            ]);
        } else {
            $this->dispatch('swal:toast', [
                'type' => 'error',
                'title' => 'Error',
                'message' => 'Service center not found.'
            ]);
        }
    }

  public function redirectToDetail($servicecenterId)
    {
        return redirect()->route('admin.servicecenter.detail', base64_encode($servicecenterId));
    }
    

    private function resetForm()
    {
        $this->state_id = '';
        $this->city_id = '';
        $this->name = '';
        $this->date = '';
        $this->vertical = '';
        $this->request_type = '';
        $this->icp_email = '';
        $this->mobile_number = '';
        $this->ams_email = '';
        $this->security = '';
        $this->mgApplicable = '';
        $this->GSTNo = '';
        $this->request_by = '';
        $this->password = '';
        $this->resetErrorBag();
    }
  
  
  public function checkStock($serviceCenterId)
{
    return JobcardSerialNumber::with('product')
        ->where(function ($query) use ($serviceCenterId) {
            $query->where('is_servicecenter', 1)
                  ->where('servicecenter_id', $serviceCenterId)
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
        ->exists(); 
}

  
}
