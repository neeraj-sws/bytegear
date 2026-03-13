<?php

namespace App\Livewire\Erp\Distributor;

use App\Models\{Category, DistributorDetail, RegionalZone, State, User, Zone, ZoneCity, Distributor, DistributorBankDetail, DistributorBussinessTurnover, DistributorPartner, UploadImage};
use Livewire\Attributes\Layout;
use Livewire\Component;

class Step3Controller extends Component
{
    public $isEdit = false;
    public $editId = 0;
    public $states = [];
    public $zones = [];

    public $uploadedImageId, $uniqueId, $name, $email, $phone, $password, $status, $type, $zone_id, $state_id, $categories, $pin, $category_id, $admin, $firm_name, $gst_num, $dated, $pan_num, $orginization, $land, $office_address, $delivery_address, $associate_concern, $business_description, $maximum_business, $fob_amount, $credit_days, $pdc_days, $reson_for_credit, $bank_name, $branch_name, $city_name, $bank_account_num, $ifsc_code;

    public $profile_id, $pan_id, $bankstatement_id, $companyregistration_id, $gstregistration_id, $passportsizephoto_id, $adaarcard_id = 0;

    public $id;
    public function mount($id,$type,$editId = null)
    {
        $this->categories = Category::get();

        if ($type == 1 && $id != null) {

            $this->isEdit = true;
            // $id = $editId;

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

            if (!empty($distributor->distributorBankDetail)) {
                $this->bank_name = $distributor->distributorBankDetail->bank_name;
                $this->branch_name = $distributor->distributorBankDetail->branch_name;
                $this->city_name = $distributor->distributorBankDetail->city_name;
                $this->bank_account_num = $distributor->distributorBankDetail->bank_account_num;
                $this->ifsc_code = $distributor->distributorBankDetail->ifsc_code;
            }
        }
    }

    #[Layout('components.layouts.erp')]
    public function render()
    {
        return view('livewire.erp.distributor.step3adddistributor');
    }

    public function zonesData($stateId)
    {
        if ($stateId) {
            $this->zones = Zone::where('state', $stateId)->get();
        } else {
            $this->zones = [];
        }
    }

    public function store()
    {
        $distributorBankDetails = array(
            'distributor_id' => $this->id,
            'bank_name' => $this->bank_name,
            'branch_name' => $this->branch_name,
            'city_name' => $this->city_name,
            'bank_account_num' => $this->bank_account_num,
            'ifsc_code' => $this->ifsc_code,

        );

        DistributorBankDetail::create($distributorBankDetails);
        return redirect()->route('erp.distributoraddprtnerinfo', ['id' => $this->id]);
    }
    public function update()
    {

        $distributorBankDetails = array(
            'bank_name' => $this->bank_name,
            'branch_name' => $this->branch_name,
            'city_name' => $this->city_name,
            'bank_account_num' => $this->bank_account_num,
            'ifsc_code' => $this->ifsc_code,

        );

        DistributorBankDetail::where('distributor_id', $this->id)->update($distributorBankDetails);

        return redirect()->route('erp.distributoraddprtnerinfo', ['type' => 1,'id' => $this->id]);
    }
    public function back(){
        $this->dispatch('back');
    }

}
