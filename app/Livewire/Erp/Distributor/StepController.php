<?php

namespace App\Livewire\Erp\Distributor;

use App\Models\{Category, Customer, RegionalZone, State, User, Zone, Distributor};
use App\Models\DistributorDetail;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Component;

use function PHPSTORM_META\type;

class StepController extends Component
{
    public $isEdit = false;
    public $editId = 0;
    public $states = [];
    public $zones = [];
    public $id;
    public  $name, $email, $phone,$alphone, $password, $status, $type, $zone_id, $state_id, $categories, $pin, $category_id, $admin;

    public function mount( $id,$type, $editId = null)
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

            $this->name = $distributor->full_name;
            $this->email = $distributor->email;
            $this->phone = $distributor->phone;
            $this->status = $distributor->status;
            $this->type = $distributor->type;
            $this->category_id = $distributor->category;
            $this->admin = $distributor->is_admin;
            $this->alphone = $distributor->other_number;


            if (!empty($distributor->distributorDetail)) {
                $this->pin = $distributor->distributorDetail->pin_code;
            }

            if (!empty($distributor->regionalZons)) {
                $this->state_id = $distributor->regionalZons?->first()?->state_id;

                if ($this->state_id) {
                    $this->zones = Zone::whereState($this->state_id)->get();
                }

                foreach ($distributor->regionalZons as $regionalZonValue) {
                    $this->zone_id[] = $regionalZonValue->zone_id;
                }
            }
        }
    }

    #[Layout('components.layouts.erp')]
    public function render()
    {
        return view('livewire.erp.distributor.step1adddistributor');
    }

    public function updatedStateId($stateId)
    {
        if ($stateId) {
            $this->zones = Zone::where('state', $stateId)->get();
        } else {
            $this->zones = [];
        }
    }

    // public function zonesData($stateId)
    // {
    //     if ($this->state_id) {
    //         $this->zones = Zone::where('state', $this->state_id)->get();
    //     } else {
    //         $this->zones = [];
    //     }
    // }

    public function store()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            // 'email' => 'required|email|max:255|unique:users,email',
            'phone' => 'required|unique:distributor,phone',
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
            'other_number' => $this->alphone,
            'is_notify'=>1
        ]);

        $distributorDetails = [
            'destributor_id' => $distributor->id,
            'pin_code' => $this->pin,
        ];

        $randomCode = '#' . strtoupper(str()->random(4)) . $distributor->id;
        Distributor::where('id', $distributor->id)
            ->update(['code' => $randomCode]);

        DistributorDetail::create($distributorDetails);

        foreach ($this->zone_id as $zone) {
            $data = array(
                'zone_id' => $zone,
                'state_id' => $this->state_id,
                'distributor_id' => $distributor->id,
            );
            RegionalZone::create($data);
        }
        return redirect()->route('erp.distributoraddpersonlinfo', ['id' => $distributor->id]);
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
            'pin_code' => $this->pin,
            'role' => 0,
            'tags' => "",
            'status' => $this->status,
            'type' => $this->type,
            'category' => $this->category_id,
            'is_admin' => $this->admin,
            'password' => $password,
            'file_id' => "",
            'selected_admin' => "",
            'other_number' => $this->alphone,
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

        $user = Customer::where('distributor_id', $distributor->id)->update($userdata);

        RegionalZone::where('distributor_id', $distributor->id)->delete();

        foreach ($this->zone_id as $zone) {
            $data = array(
                'zone_id' => $zone,
                'state_id' => $this->state_id,
                'distributor_id' => $distributor->id,
            );
            RegionalZone::create($data);
        }
        return redirect()->route('erp.distributoraddpersonlinfo', ['type' => 1, 'id' => $distributor->id]);
    }


    public function back()
    {
        $this->dispatch('back');
    }
}
