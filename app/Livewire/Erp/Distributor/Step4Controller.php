<?php

namespace App\Livewire\Erp\Distributor;

use App\Models\{Category, DistributorDetail, RegionalZone, State, User, Zone, ZoneCity, Distributor, DistributorBankDetail, DistributorBussinessTurnover, DistributorPartner, UploadImage};
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;
use Livewire\Attributes\On;

use Livewire\Component;

class Step4Controller extends Component
{
    public $isEdit = false;
    public $editId = 0;

    public $uploadedImageId, $uniqueId, $name, $email, $phone, $password, $status, $type, $zone_id, $state_id, $categories, $pin, $category_id, $admin, $firm_name, $gst_num, $dated, $pan_num, $orginization, $land, $office_address, $delivery_address, $associate_concern, $business_description, $maximum_business, $fob_amount, $credit_days, $pdc_days, $reson_for_credit, $bank_name, $branch_name, $city_name, $bank_account_num, $ifsc_code;

    public $cheque_id, $profile_id, $pan_id, $bankstatement_id, $companyregistration_id, $gstregistration_id, $passportsizephoto_id, $adaarcard_id = 0;
    public $year = [];
    public $partner_name = [];
    public $partner_designation = [];
    public $partner_address = [];
    public $partner_residence_phone = [];
    public $partner_mobile = [];
    public $partner_pan_num = [];
    public $partner_adhar_num = [];
    public $partner_email = [];

    public $chequeImg,$profileImg, $panImg, $bankstatementImg, $companyregistrationImg, $gstregistrationImg, $passportsizephotoImg, $adaarcardImg = '';

    public $id;

    protected $rules = [
        'cheque_id' => 'required', 
    ];

    protected $messages = [
        'cheque_id.required' => 'Please upload the cheque image.',
    ];
    public function mount($id, $type, $editId = null)
    {
        $this->categories = Category::get();

        // if ($type == 1 && $editId != null) {
        if ($type == 1 && $id != null) {
            $this->isEdit = true;

            // $id = $editId;

            if (empty($id)) {
                $this->dispatch('swal:toast', ['type' => 'error', 'title' => '', 'message' => 'Something Went Wrong! Please try again.']);
                return redirect()->to('erp/distributor');
            }
            $distributor = Distributor::with('user', 'regionalZons', 'distributorDetail', 'distributorBussinessTurnovers', 'distributorBankDetail', 'distributorPartners')->find($id);

            if (empty($distributor)) {
                $this->dispatch('swal:toast', ['type' => 'error', 'title' => '', 'message' => 'Something Went Wrong! Please try again.']);
                return redirect()->to('erp/distributor');
            }
            $this->editId = $id;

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
        return view('livewire.erp.distributor.step4adddistributor');
    }

    public function store()
    {
// echo '<pre>';print_r($this->cheque_id);die;
        $this->validate();

        $distributorDetails = [
            'profile_img' => $this->profile_id ?? 0,
            'cheque_img' => $this->cheque_id ?? 0,
            'pan_img' => $this->pan_id ?? 0,
            'bankstatement_img' => $this->bankstatement_id ?? 0,
            'companyregistration_img' => $this->companyregistration_id ?? 0,
            'gstregistration_img' => $this->gstregistration_id ?? 0,
            'passportsizephoto_img' => $this->passportsizephoto_id ?? 0,
            'adaarcard_img' => $this->adaarcard_id ?? 0,
        ];

        DistributorDetail::updateOrCreate(
            ['destributor_id' => $this->id],
            $distributorDetails
        );


        foreach ($this->partner_name as $key => $partnername) {
            $parter = array(
                'distributor_id' => $this->id,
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

        return redirect()->route('erp.distributor')->with('message', 'Distributor Created Successfully!');
    }
    public function update()
    {
        DistributorPartner::where('distributor_id', $this->id)->delete();

        foreach ($this->partner_name as $key => $partnername) {
            $parter = array(
                'distributor_id' => $this->id,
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
        return redirect()->route('erp.distributor')->with('message', 'Distributor Updated Successfully!');
    }

    #[On('imageUploaded')]
    public function handleImageUploaded($payload)
    {
        $this->uploadedImageId = $payload['imageId'];
        $this->uniqueId = $payload['uniqueId'];
        $uniq = $payload['uniqueId'];

        $this->$uniq = $this->uploadedImageId;

        if ($this->isEdit) {
            $this->editImage();
        }
    }

    public function editImage()
    {
        $distributorDetail = DistributorDetail::where('destributor_id', $this->editId)->first();
        $distributorDetail->update([
            'profile_img' => $this->profile_id ?? 0,
            'cheque_img' => $this->cheque_id ?? 0,
            'pan_img' => $this->pan_id ?? 0,
            'bankstatement_img' => $this->bankstatement_id ?? 0,
            'companyregistration_img' => $this->companyregistration_id ?? 0,
            'gstregistration_img' => $this->gstregistration_id ?? 0,
            'passportsizephoto_img' => $this->passportsizephoto_id ?? 0,
            'adaarcard_img' => $this->adaarcard_id ?? 0,
        ]);
    }

    public function back()
    {
        $this->dispatch('back');
    }
}
