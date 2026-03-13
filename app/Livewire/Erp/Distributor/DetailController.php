<?php

namespace App\Livewire\Erp\Distributor;

use App\Http\Controllers\Controller;
use App\Models\Distributor;
use App\Models\Zone;
use Livewire\Attributes\Layout;
use Livewire\Component;

class DetailController extends  Component
{
    public $tab;

    public $state_id;
    public $zone_id;
    public $states = [];
    public $zones = [];
    public $uniqueId, $name, $email, $phone, $password, $status, $type, $categories, $pin, $category_id, $admin, $firm_name, $gst_num, $dated, $pan_num, $orginization, $land, $office_address, $delivery_address, $associate_concern, $business_description, $maximum_business, $fob_amount, $credit_days, $pdc_days, $reson_for_credit, $bank_name, $branch_name, $city_name, $bank_account_num, $ifsc_code;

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

    public function mount($id)
    {
        $this->tab = 1;

        $distributor = Distributor::with('user', 'regionalZons', 'distributorDetail', 'distributorBussinessTurnovers', 'distributorBankDetail', 'distributorPartners')->find($id);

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

    #[Layout('components.layouts.erp')]
    public function render() {

        return view('livewire.erp.distributor.detail.detail');
    }

    public function tabchange($id){
        $this->tab = $id;
    }
}
