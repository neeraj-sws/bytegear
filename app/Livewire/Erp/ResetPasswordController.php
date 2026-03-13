<?php

namespace App\Livewire\Erp;

use App\Models\Admin;
use App\Models\Erp;
use App\Models\SiteSetting;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;

class ResetPasswordController extends Component
{
    public $old_password,$password,$confirmed;
    public $title, $system_email, $send_email, $favicon_image, $logo, $preloader_image,$sitesetting_id,$sitesetting;
    public $is_sunday,$about_us_footer, $meta_author, $meta_keyword, $meta_description,$uploadedImageId,$uniqueId,$faviconImage,$logoImage,$preloaderImage,$address,$footer_content;

    #[Layout('components.layouts.erp')]
    public function mount()
    {
        $this->sitesetting = $sitesetting = SiteSetting::with('faviconImage:id,file','logoImage:id,file','preloaderImage:id,file')->where('type',0)->first();
        $setting  = Setting::where('meta_key','invoice_footer_content')->first();
        // echo "<pre>"; print_r($sitesetting->toArray()); die;
        $this->footer_content = $setting->meta_value;
        $admin =  Auth::guard('erp')->user();
        $this->address = $admin->address;
        $this->title = $sitesetting->title;
        $this->system_email = $sitesetting->system_email;
        $this->send_email = $sitesetting->send_email;
        $this->faviconImage = $sitesetting->faviconImage?->file;
        $this->logoImage = $sitesetting->logoImage?->file;
        $this->preloaderImage = $sitesetting->preloaderImage?->file;
        $this->about_us_footer = $sitesetting->about_us_footer;
        $this->meta_author = $sitesetting->meta_author;
        $this->meta_keyword = $sitesetting->meta_keyword;
        $this->meta_description = $sitesetting->meta_description;
        $this->sitesetting_id = $sitesetting->id;
    }
    
    public function render()
    {
        
        return view('livewire.erp.reset_password');
    }

    public function resetpassword(){

        $this->validate([
            'password' => 'required',
            'old_password' => 'required',
            'confirmed' => 'required',
        ]);
        $admin =  Auth::guard('erp')->user();
            $user = Erp::find($admin->id);
            if($this->confirmed == $this->password){
                if (!Hash::check($this->old_password, $user->password)) {
                    return back()->with("message", "Old Password doesn't match");
                }else{
                    $user->password = Hash::make($this->password);
                    $user->save();
                    $this->resetForm();
                    return back()->with('message', "Password updated successfully!");
                    
                }
                return back()->with('message', 'Somthing went to wrong');
            }else{
                return back()->with('message', "confirmed Password doesn't match");
            }
            
    }

    public function storeSiteSetting()
    {
        
        $this->validate([
            'title' => 'required',
            'system_email' => 'required',
            'send_email' => 'required',
        ]);

    
        if(empty($this->logo)){
            $this->logo = $this->sitesetting->logoImage->id;
        }
       
        if(empty($this->favicon_image)){
            $this->favicon_image = $this->sitesetting->faviconImage->id;
        }
        if(empty($this->preloader_image)){
            $this->preloader_image = $this->sitesetting->preloaderImage->id;
        }
        SiteSetting::updateOrCreate(
                            ['id' =>$this->sitesetting_id,'type' => '0'], 
                            [
                                'title' =>$this->title,
                                'system_email' =>$this->system_email,
                                'send_email' =>$this->send_email,
                                'logo' =>$this->logo,
                                'favicon_image' =>$this->favicon_image,
                                'preloader_image' =>$this->preloader_image,
                                'about_us_footer' =>$this->about_us_footer,
                            
                            ]);

    }
    public function storeMetaSetting()
    {
        
        $this->validate([
            'meta_author' => 'required',
            'meta_keyword' => 'required',
            'meta_description' => 'required',
        ]);
      
        SiteSetting::updateOrCreate(
                            ['id' =>$this->sitesetting_id,'type' => '0'], 
                            [
                                'meta_author' => $this->meta_author,
                                'meta_keyword' => $this->meta_keyword,
                                'meta_description' => $this->meta_description,
                            ]);

    }

    #[On('imageUploaded')]
    public function handleImageUploaded($payload)
    {
        $this->uploadedImageId = $payload['imageId'];
        $this->uniqueId = $payload['uniqueId'];
        $uniq = $payload['uniqueId'];

        $this->$uniq = $this->uploadedImageId;
    }

     public function contentstore(){
    
       $this->validate([
            'footer_content' => 'required',
        ]);
        $setting = Setting::where('meta_key','invoice_footer_content')->first();
        $setting->meta_value = $this->footer_content;
        $setting->save();
        
        $this->dispatch('swal:toast', [
            'type' => 'success',
            'title' => '',
            'message' => 'address updated successfully!'
        ]);
     }
 
 public function addressstore(){

       $this->validate([
            'address' => 'required',
        ]);
        
        $admin =  Auth::guard('erp')->user();
        $user = Erp::find($admin->id);
        $user->address = $this->address;
        $user->save();
              
         $this->dispatch('swal:toast', [
            'type' => 'success',
            'title' => '',
            'message' => 'address updated successfully!'
        ]);
            
    }

    private function resetForm()
    {
        // Reset form fields
        $this->password = '';
        $this->old_password = '';
        $this->confirmed = '';

    }
        public function toggleStatus($status)
    {
        SiteSetting::first()
            ->update(['is_sunday_enable' => $status]);
        $this->dispatch('swal:toast', ['type' => 'success', 'title' => '', 'message' => 'Sunday Status updated successfully']);
    }
}   
