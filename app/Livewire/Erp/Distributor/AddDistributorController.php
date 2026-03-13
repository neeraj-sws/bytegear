<?php

namespace App\Livewire\Erp\Distributor;

use App\Models\{Category, DistributorDetail, RegionalZone, State, User, Zone, ZoneCity, Distributor, DistributorBankDetail, DistributorBussinessTurnover, DistributorPartner, UploadImage};
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;
use Livewire\Attributes\On;

use Livewire\Component;

class AddDistributorController extends Component
{
    public $isEdit = false;
    public $editId = 0;
    public $states = [];
    public $zones = [];

    public $uploadedImageId, $uniqueId, $name, $email, $phone, $password, $status, $type, $zone_id, $state_id, $categories, $pin, $category_id, $admin, $firm_name, $gst_num, $dated, $pan_num, $orginization, $land, $office_address, $delivery_address, $associate_concern, $business_description, $maximum_business, $fob_amount, $credit_days, $pdc_days, $reson_for_credit, $bank_name, $branch_name, $city_name, $bank_account_num, $ifsc_code;

    public $profile_id, $pan_id, $bankstatement_id, $companyregistration_id, $gstregistration_id, $passportsizephoto_id, $adaarcard_id = 0;
    public $year = [];
    public $bussiness_turnover = [];
    public $partner_name = [];
    public $partner_designation = [];
    public $partner_address = [];
    public $partner_residence_phone = [];
    public $partner_mobile = [];
    public $partner_pan_num = [];
    public $partner_adhar_num = [];
    public $partner_email = [];

    public $profileImg, $panImg, $bankstatementImg, $companyregistrationImg, $gstregistrationImg, $passportsizephotoImg, $adaarcardImg = '';

    public function mount($type,$editId = null)
    {
        $this->states = State::where(['is_home' => 1, 'status' => 1])->get();
        $this->categories = Category::get();

        if ($type == 1 && $editId != null) {
            $this->isEdit = true;

            $id = $editId;

            if (empty($id)) {
                $this->dispatch('swal:toast', ['type' => 'error','title'=>'', 'message' => 'Something Went Wrong! Please try again.']);
                return redirect()->to('erp/distributor');
            }
            $distributor = Distributor::with('user', 'regionalZons', 'distributorDetail', 'distributorBussinessTurnovers', 'distributorBankDetail', 'distributorPartners')->find($id);

            if (empty($distributor)) {
                $this->dispatch('swal:toast', ['type' => 'error','title'=>'', 'message' => 'Something Went Wrong! Please try again.']);
                return redirect()->to('erp/distributor');
            }
            $this->editId = $id;

            $this->name = $distributor->full_name;
            $this->email = $distributor->email;
            $this->phone = $distributor->phone;
            $this->status = $distributor->status;
            $this->type = $distributor->type;
            $this->category_id = $distributor->category;
            $this->admin = $distributor->is_admin;

            if (!empty($distributor->regionalZons)) {
                $this->state_id = $distributor->regionalZons?->first()?->state_id;

                if ($this->state_id) {
                    $this->zones = Zone::whereState($this->state_id)->get();
                }

                foreach ($distributor->regionalZons as $regionalZonValue) {
                    $this->zone_id[] = $regionalZonValue->zone_id;
                }
            }
            if (!empty($distributor->distributorDetail)) {

                $images = UploadImage::whereIn('id', [
                    $distributor->distributorDetail->profile_img,
                    $distributor->distributorDetail->pan_img,
                    $distributor->distributorDetail->bankstatement_img,
                    $distributor->distributorDetail->companyregistration_img,
                    $distributor->distributorDetail->gstregistration_img,
                    $distributor->distributorDetail->passportsizephoto_img,
                    $distributor->distributorDetail->adaarcard_img,
                ])->get();

                $this->profileImg = $images->where('id', $distributor->distributorDetail->profile_img)->first()->file ?? '';
                $this->panImg = $images->where('id', $distributor->distributorDetail->pan_img)->first()->file ?? '';
                $this->bankstatementImg = $images->where('id', $distributor->distributorDetail->bankstatement_img)->first()->file ?? '';
                $this->companyregistrationImg = $images->where('id', $distributor->distributorDetail->companyregistration_img)->first()->file ?? '';
                $this->gstregistrationImg = $images->where('id', $distributor->distributorDetail->gstregistration_img)->first()->file ?? '';
                $this->passportsizephotoImg = $images->where('id', $distributor->distributorDetail->passportsizephoto_img)->first()->file ?? '';
                $this->adaarcardImg = $images->where('id', $distributor->distributorDetail->adaarcard_img)->first()->file ?? '';

                $this->firm_name = $distributor->distributorDetail->firm_name;
                $this->pin = $distributor->distributorDetail->pin_code;
                $this->gst_num = $distributor->distributorDetail->gst_num;
                $this->dated = $distributor->distributorDetail->dated;
                $this->pan_num = $distributor->distributorDetail->pan_number;
                $this->orginization = $distributor->distributorDetail->select_organization;
                $this->land = $distributor->distributorDetail->land;
                $this->office_address = $distributor->distributorDetail->shop_address;
                $this->delivery_address = $distributor->distributorDetail->delivery_address;
                $this->associate_concern = $distributor->distributorDetail->associate_concern;
                $this->business_description = $distributor->distributorDetail->business_description;
                $this->maximum_business = $distributor->distributorDetail->maximum_business;
                $this->fob_amount = $distributor->distributorDetail->fob_amount;
                $this->credit_days = $distributor->distributorDetail->credit_days;
                $this->pdc_days = $distributor->distributorDetail->pdc_days;
                $this->reson_for_credit = $distributor->distributorDetail->reason_creadit;
                $this->profile_id = $distributor->distributorDetail->profile_img ?? 0;
                $this->pan_id = $distributor->distributorDetail->pan_img ?? 0;
                $this->bankstatement_id = $distributor->distributorDetail->bankstatement_img ?? 0;
                $this->companyregistration_id = $distributor->distributorDetail->companyregistration_img ?? 0;
                $this->gstregistration_id = $distributor->distributorDetail->gstregistration_img ?? 0;
                $this->passportsizephoto_id = $distributor->distributorDetail->passportsizephoto_img ?? 0;
                $this->adaarcard_id = $distributor->distributorDetail->adaarcard_img ?? 0;
            }
            if (!empty($distributor->distributorBussinessTurnovers)) {
                foreach ($distributor->distributorBussinessTurnovers as $key => $distributorBussinessTurnoversValue) {
                    $this->year[$key] = $distributorBussinessTurnoversValue->bussiness_year;
                    $this->bussiness_turnover[$key] = $distributorBussinessTurnoversValue->bussiness_turnover;
                }
            }
            if (!empty($distributor->distributorBankDetail)) {
                $this->bank_name = $distributor->distributorBankDetail->bank_name;
                $this->branch_name = $distributor->distributorBankDetail->branch_name;
                $this->city_name = $distributor->distributorBankDetail->city_name;
                $this->bank_account_num = $distributor->distributorBankDetail->bank_account_num;
                $this->ifsc_code = $distributor->distributorBankDetail->ifsc_code;
            }

            if (!empty($distributor->distributorPartners)) {
                foreach ($distributor->distributorPartners as $key => $distributorPartnersValue) {
                    $this->partner_name[$key] = $distributorPartnersValue->name;
                    $this->partner_designation[$key] = $distributorPartnersValue->designation;
                    $this->partner_address[$key] = $distributorPartnersValue->residence_address;
                    $this->partner_residence_phone[$key] = $distributorPartnersValue->residence_phone;
                    $this->partner_mobile[$key] = $distributorPartnersValue->mobile;
                    $this->partner_pan_num[$key] = $distributorPartnersValue->pan_no;
                    $this->partner_adhar_num[$key] = $distributorPartnersValue->adhar_no;
                    $this->partner_email[$key] = $distributorPartnersValue->email;
                }
            }
        }
    }
    #[Layout('components.layouts.erp')]
    public function render()
    {
        return view('livewire.erp.distributor.adddistributor');
    }

    public function zonesData($stateId)
    {
        if ($stateId) {
            $this->zones = Zone::where('state', operator: $stateId)->get();
        } else {
            $this->zones = [];
        }
    }

    public function store()
    {

        $this->validate([
            'name' => 'required|string|max:255',
            // 'email' => 'required|email|max:255|unique:users,email',
            // 'phone' => 'required|digits_between:10,15|unique:users,phone',
            'password' => 'required|string|',
            'status' => 'required|in:1,0',
            'type' => 'required',
            'pin' => 'required',
            // 'state_id' => 'required|integer|exists:all_states,id',
            'zone_id' => 'required',
            'category_id' => 'required',
            'admin' => 'required',
        ]);

        $distributor = Distributor::create([
            'full_name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'role' => 0,
            'tags' => "",
            'status' => $this->status,
            'type' => $this->type,
            'category' => $this->category_id,
            'is_admin' => $this->admin,
            'password' => Hash::make($this->password),
            'file_id' => "",
            'selected_admin' => "",
        ]);


        $userdata = [
            'full_name' => $this->name,
            'email' => $this->email,
            'role' => 3,
            'phone' => $this->phone,
            'status' => $this->status,
            'password' => Hash::make($this->password),
            'file_id' => "",
            'distributor_id' => $distributor->id,
        ];

        $user = User::create($userdata);


        foreach ($this->zone_id as $zone) {
            $data = array(
                'zone_id' => $zone,
                'state_id' => $this->state_id,
                'distributor_id' => $distributor->id,
            );
            RegionalZone::create($data);
        }

        $distributorDetails = [
            'destributor_id' => $distributor->id,
            'firm_name' => $this->firm_name,
            'pin_code' => $this->pin,
            'gst_num' => $this->gst_num,
            'dated' => $this->dated,
            'pan_number' => $this->pan_num,
            'select_organization' => $this->orginization,
            'land' => $this->land,
            'shop_address' => $this->office_address,
            'delivery_address' => $this->delivery_address,
            'associate_concern' => $this->associate_concern,
            'business_description' => $this->business_description,
            'maximum_business' => $this->maximum_business,
            'fob_amount' => $this->fob_amount,
            'credit_days' => $this->credit_days,
            'pdc_days' => $this->pdc_days,
            'reason_creadit' => $this->reson_for_credit,
            'profile_img' => $this->profile_id ?? 0,
            'pan_img' => $this->pan_id ?? 0,
            'bankstatement_img' => $this->bankstatement_id ?? 0,
            'companyregistration_img' => $this->companyregistration_id ?? 0,
            'gstregistration_img' => $this->gstregistration_id ?? 0,
            'passportsizephoto_img' => $this->passportsizephoto_id ?? 0,
            'adaarcard_img' => $this->adaarcard_id ?? 0,
        ];

        DistributorDetail::create($distributorDetails);

        if (count($this->bussiness_turnover) > 0) {
            foreach ($this->bussiness_turnover as $key => $distBussTurnover) {

                $ditributorbussiness = array(
                    'distributor_id' => $distributor->id,
                    'bussiness_year' => $this->year[$key],
                    'bussiness_turnover' => $distBussTurnover,
                );

                DistributorBussinessTurnover::create($ditributorbussiness);
            }
        }

        $distributorBankDetails = array(
            'distributor_id' => $distributor->id,
            'bank_name' => $this->bank_name,
            'branch_name' => $this->branch_name,
            'city_name' => $this->city_name,
            'bank_account_num' => $this->bank_account_num,
            'ifsc_code' => $this->ifsc_code,

        );

        DistributorBankDetail::create($distributorBankDetails);

        foreach ($this->partner_name as $key => $partnername) {
            $parter = array(
                'distributor_id' => $distributor->id,
                'name' => $partnername,
                'designation' => $this->partner_designation[$key],
                'residence_address' => $this->partner_address[$key],
                'residence_phone' => $this->partner_residence_phone[$key],
                'mobile' => $this->partner_mobile[$key],
                'pan_no' => $this->partner_pan_num[$key],
                'adhar_no' => $this->partner_adhar_num[$key],
                'email' => $this->partner_email[$key],
            );

            DistributorPartner::create($parter);

        }

        $this->dispatch('store');
    }
    public function update()
    {

        $this->validate([
            'name' => 'required|string|max:255',
            // 'email' => 'required|email|max:255|unique:users,email',
            // 'phone' => 'required|digits_between:10,15|unique:users,phone',
            'status' => 'required|in:1,0',
            'type' => 'required',
            'pin' => 'required',
            // 'state_id' => 'required|integer|exists:all_states,id',
            'zone_id' => 'required',
            'category_id' => 'required',
            'admin' => 'required',
        ]);


        $distributor = Distributor::find($this->editId);

        $password = !empty($this->password) ? Hash::make($this->password) : $distributor->password;

        $distributor->update([
            'full_name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'role' => 0,
            'tags' => "",
            'status' => $this->status,
            'type' => $this->type,
            'category' => $this->category_id,
            'is_admin' => $this->admin,
            'password' => $password,
            'file_id' => "",
            'selected_admin' => "",
        ]);


        $userdata = [
            'full_name' => $this->name,
            'email' => $this->email,
            'role' => 3,
            'phone' => $this->phone,
            'status' => $this->status,
            'password' => $password,
            'file_id' => "",
        ];

        $user = User::where('distributor_id', $distributor->id)->update($userdata);

        RegionalZone::where('distributor_id', $distributor->id)->delete();

        foreach ($this->zone_id as $zone) {
            $data = array(
                'zone_id' => $zone,
                'state_id' => $this->state_id,
                'distributor_id' => $distributor->id,
            );
            RegionalZone::create($data);
        }

        $distributorDetails = [
            'firm_name' => $this->firm_name,
            'pin_code' => $this->pin,
            'gst_num' => $this->gst_num,
            'dated' => $this->dated,
            'pan_number' => $this->pan_num,
            'select_organization' => $this->orginization,
            'land' => $this->land,
            'shop_address' => $this->office_address,
            'delivery_address' => $this->delivery_address,
            'associate_concern' => $this->associate_concern,
            'business_description' => $this->business_description,
            'maximum_business' => $this->maximum_business,
            'fob_amount' => $this->fob_amount,
            'credit_days' => $this->credit_days,
            'pdc_days' => $this->pdc_days,
            'reason_creadit' => $this->reson_for_credit,
            'profile_img' => $this->profile_id ?? 0,
            'pan_img' => $this->pan_id ?? 0,
            'bankstatement_img' => $this->bankstatement_id ?? 0,
            'companyregistration_img' => $this->companyregistration_id ?? 0,
            'gstregistration_img' => $this->gstregistration_id ?? 0,
            'passportsizephoto_img' => $this->passportsizephoto_id ?? 0,
            'adaarcard_img' => $this->adaarcard_id ?? 0,
        ];

        DistributorDetail::where('destributor_id', $distributor->id)->update($distributorDetails);

        if (count($this->bussiness_turnover) > 0) {

            DistributorBussinessTurnover::where('distributor_id', $distributor->id)->delete();

            foreach ($this->bussiness_turnover as $key => $distBussTurnover) {

                $ditributorbussiness = array(
                    'distributor_id' => $distributor->id,
                    'bussiness_year' => $this->year[$key],
                    'bussiness_turnover' => $distBussTurnover,
                );

                DistributorBussinessTurnover::create($ditributorbussiness);
            }
        }

        $distributorBankDetails = array(
            'bank_name' => $this->bank_name,
            'branch_name' => $this->branch_name,
            'city_name' => $this->city_name,
            'bank_account_num' => $this->bank_account_num,
            'ifsc_code' => $this->ifsc_code,

        );

        DistributorBankDetail::where('distributor_id', $distributor->id)->update($distributorBankDetails);

        DistributorPartner::where('distributor_id', $distributor->id)->delete();

        foreach ($this->partner_name as $key => $partnername) {
            $parter = array(
                'distributor_id' => $distributor->id,
                'name' => $partnername,
                'designation' => $this->partner_designation[$key],
                'residence_address' => $this->partner_address[$key],
                'residence_phone' => $this->partner_residence_phone[$key],
                'mobile' => $this->partner_mobile[$key],
                'pan_no' => $this->partner_pan_num[$key],
                'adhar_no' => $this->partner_adhar_num[$key],
                'email' => $this->partner_email[$key],
            );

            DistributorPartner::create($parter);

        }

        $this->dispatch('update');
    }

    #[On('imageUploaded')]
    public function handleImageUploaded($payload)
    {
        $this->uploadedImageId = $payload['imageId'];
        $this->uniqueId = $payload['uniqueId'];
        $uniq = $payload['uniqueId'];

        $this->$uniq = $this->uploadedImageId;

        if($this->isEdit){
            $this->editImage();
        }
    }

    public function editImage()
    {
        $distributorDetail = DistributorDetail::where('destributor_id', $this->editId)->first();
        $distributorDetail->update([
            'profile_img' => $this->profile_id ?? 0,
            'pan_img' => $this->pan_id ?? 0,
            'bankstatement_img' => $this->bankstatement_id ?? 0,
            'companyregistration_img' => $this->companyregistration_id ?? 0,
            'gstregistration_img' => $this->gstregistration_id ?? 0,
            'passportsizephoto_img' => $this->passportsizephoto_id ?? 0,
            'adaarcard_img' => $this->adaarcard_id ?? 0,
        ]);
    }

    public function back(){
        $this->dispatch('back');
    }

}
