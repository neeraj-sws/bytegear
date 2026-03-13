<?php

namespace App\Livewire\Admin\ServiceCenter;

use App\Models\City;
use App\Models\RegistrationProfile;
use App\Models\ServiceCenter;
use App\Models\State;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\UploadImage;

class ServiceCenterController extends Component
{
    use WithPagination;
    use WithFileUploads;

    protected $paginationTheme = 'bootstrap';
    
    public $states,$showModal,$isEdit,$cities = [],$date,$name,$state_id,$city_id,$request_by,$mobile_number,$ams_email,$GSTNo,$vertical,$request_type,$icp_email,$security,$mgApplicable,$serviceCenterId ,$confirmingDelete,$uploadedImageId,$uniqueId,$demo_file,$category,$password,$demo_filePrivew,$serviCeCenters;
    
    public $profile_id, $profileName, $profileImage,$profile_image;
    
    protected $listeners = ['delete'];

    
    public function mount()
    {
        $this->states = State::where('status', 1)->get();
        $this->cities = City::get();
        
        $this->profileName = '';
        $this->profileImage = '';
    }
    
    #[Layout('components.layouts.adminapp')]
    public function render()
    {
        $servicecenters = ServiceCenter::with(['State','City','CsProfile:id,unique_id,user_id'])->where('status',0)->orderBy('created_at', 'desc')->paginate(10); 
        // echo "<pre>"; print_r($servicecenters->toArray()); die;
        return view('livewire.admin.servicecenter.servicecenter',compact('servicecenters'));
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

    public function closeAddForm(){
        $this->resetForm(); 
        $this->resetErrorBag();
        $this->showModal = false;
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

    public function edit($id)
    {
        $this->isEdit = true; 
        $this->states = State::where('status', 1)->get();
        $this->cities = City::get();

        $servicecenter = ServiceCenter::with('demoImage')->findOrFail($id);

        $this->serviceCenterId  = $servicecenter->id;
        $this->state_id =  $servicecenter->state;
        $this->city_id  = $servicecenter->city;
        $this->name =  $servicecenter->name;
        $this->date= $servicecenter->date;
        $this->request_type=$servicecenter->request_type;
        $this->icp_email=$servicecenter->email;
        $this->mobile_number=$servicecenter->phone;
        $this->ams_email=  $servicecenter->amsEmailId;
        $this->security=  $servicecenter->security;
        $this->mgApplicable = $servicecenter->mgApplicable;
        $this->GSTNo = $servicecenter->GSTNo;
        $this->request_by = $servicecenter->request_by;
        $this->category = $servicecenter->category;
        $this->password = $servicecenter->show_password;
        $this->profile_image = $servicecenter->demoImage;
        $this->demo_filePrivew = $servicecenter->demoImage?->file;
        $this->serviCeCenters = $servicecenter;
        $image = UploadImage::find($servicecenter->demo_file);
        $this->profile_image = $image ? $image : null;
        $this->profileName = $image ? $image->file : null;

        $this->showModal = true;
    }

    public function update()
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
            'icp_email' => 'required|email|unique:service_centers,email,' . $this->serviceCenterId . ',id',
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

        $servicecenter = ServiceCenter::findOrFail($this->serviceCenterId);
        if (!empty($this->profile_image)) {
            $this->profile_id = $this->profile_image->id;
        }
        $servicecenter->update([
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
            'demo_file'  =>  $this->profile_id ?? 0,
        ]);


        $mydata['id'] = $servicecenter->id;
        $mydata['name'] = $servicecenter->name;
        $mydata['date'] = $servicecenter->date;
        $email = $this->icp_email;

       sendEmail('livewire.auth.registrationemail', $mydata, $email,'Registration Profile Complete','Registration Profile');
       

        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Service Center updated successfully!']);
        $this->resetForm();
        $this->showModal = false; 
    }

    public function resindEmail($id)
    {
        $servicecenter = ServiceCenter::findOrFail($id);

        $mydata['id'] = $servicecenter->id;
        $mydata['name'] = $servicecenter->name;
        $mydata['date'] = $servicecenter->date;
        $email = $servicecenter->email;

       $responce =  sendEmail('livewire.auth.registrationemail', $mydata, $email,'Registration Profile Complete','Registration Profile');
        if($responce){
            $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Email Resend Successfully!']);
        }else{
            $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Failed to send email. Please try again  later!']);
        }
    }

    #[On('imageUploaded')]
    public function handleImageUploaded($payload)
    {
        $this->uploadedImageId = $payload['imageId'];
        $this->uniqueId = $payload['uniqueId'];
        $uniq = $payload['uniqueId'];

        $this->$uniq = $this->uploadedImageId;
    }


    public function confirmDelete($id)
    {
        $this->serviceCenterId = $id; 
        $this->dispatch('swal:confirm', [
            'title' => 'Are you sure?',
            'text' => 'This action cannot be undone.',
            'icon' => 'warning',
            'showCancelButton' => true,
            'confirmButtonText' => 'Yes, delete it!',
            'cancelButtonText' => 'Cancel',
            'action' => 'delete' 
        ]);
    }
    
    public function delete()
    {
        ServiceCenter::destroy($this->serviceCenterId); 
        $this->dispatch('swal:toast', [
            'type' => 'success',
            'title' => '',
            'message' => 'Service Center deleted successfully!'
        ]);
    }
    
    public function updatedProfileImage()
    {
        if (!empty($this->profile_image)) {
            $this->profileName = $this->profile_image->store("uploads", "public_root");
            $uploadid = UploadImage::create([
                "file" => $this->profileName,
            ]);
            $this->profile_image = $uploadid;
        }

        $this->dispatch('swal:toast', ['type' => 'success', 'title' => 'Profile  uploaded',]);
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
}
