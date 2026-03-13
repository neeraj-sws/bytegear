<?php

namespace App\Livewire\Erp\Distributor;

use App\Models\{Category, DistributorDetail, RegionalZone, State, User, Zone, Distributor, DistributorBankDetail, DistributorBussinessTurnover, DistributorPartner};
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Component;

class Step2Controller extends Component
{
    public $isEdit = false;
    public $editId = 0;
    public $states = [];
    public $zones = [];

    public $uploadedImageId, $uniqueId, $name, $email, $phone, $password, $status, $type, $zone_id, $state_id, $categories, $pin, $category_id, $admin, $firm_name, $gst_num, $dated, $pan_num, $orginization, $land, $office_address, $delivery_address, $associate_concern, $business_description, $maximum_business, $fob_amount, $credit_days, $pdc_days, $reson_for_credit, $bank_name, $branch_name, $city_name, $bank_account_num, $ifsc_code;

    public $year = [];
    public $bussiness_turnover = [];
    public $id;


    public function mount($id, $type, $editId = null)
    {

        $this->states = State::where(['is_home' => 1, 'status' => 1])->get();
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

            if (!empty($distributor->distributorDetail)) {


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
            }
            if (!empty($distributor->distributorBussinessTurnovers)) {
                foreach ($distributor->distributorBussinessTurnovers as $key => $distributorBussinessTurnoversValue) {
                    $this->year[$key] = $distributorBussinessTurnoversValue->bussiness_year;
                    $this->bussiness_turnover[$key] = $distributorBussinessTurnoversValue->bussiness_turnover;
                }
            }
        }
    }

    #[Layout('components.layouts.erp')]
    public function render()
    {
        return view('livewire.erp.distributor.step2adddistributor');
    }

    public function store()
    {
        $id = $this->id;
        $distributorDetails = [
            'destributor_id' => $this->id,
            'firm_name' => $this->firm_name,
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

        $distributorDetail = DistributorDetail::where('destributor_id', $this->id)->first();

        if ($distributorDetail) {
            $distributorDetail->update($distributorDetails);
        }

        // DistributorDetail::create($distributorDetails);

        if (count($this->bussiness_turnover) > 0) {
            foreach ($this->bussiness_turnover as $key => $distBussTurnover) {

                $ditributorbussiness = array(
                    'distributor_id' => $this->id,
                    'bussiness_year' => $this->year[$key],
                    'bussiness_turnover' => $distBussTurnover,
                );

                $data = DistributorBussinessTurnover::create($ditributorbussiness);
            }
        }

        return redirect()->route('erp.distributoraddbaankinfo', ['id' => $this->id]);
    }
    public function update()
    {

        $distributor = Distributor::find($this->editId);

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

        return redirect()->route('erp.distributoraddbaankinfo', ['type' => 1, 'id' => $this->id]);
    }

    public function back()
    {
        $this->dispatch('back');
    }
}
