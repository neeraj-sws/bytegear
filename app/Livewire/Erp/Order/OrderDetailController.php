<?php

namespace App\Livewire\Erp\Order;

use App\Models\Order;
use App\Models\Distributor;
use App\Models\UploadImage;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Str;
use Livewire\WithFileUploads;


class OrderDetailController extends Component
{
    use WithPagination,WithFileUploads;

    public $id, $order, $salseCity,
        $distlist, $is_distributer = false, $showModal = false, $dist_id;
    protected $rules = [
        'dist_id' => 'required'
    ];

    public $showDispatchModal, $image, $imagePreview, $imageExtension,$shoImageModel;


 public function mount()
    {
        $this->distlist = Distributor::where('status', 1)
            ->where('role', 0)->get();
    }
    
    
    #[Layout('components.layouts.erp')]
    public function render()
    {
        $this->order = Order::where('id', $this->id)
            ->with('salesPerson.regionalzones.city', 'distributor', 
            'items','activity','city_name','file')
            ->first();
        $salesPerson = $this->order->salesPerson;
        if(isset($salesPerson->regionalzones)){
            foreach ($salesPerson->regionalzones as $zone) {
                if (isset($zone->city)) {
                    $this->salseCity[] = $zone->city->city_name;
                }
            }
        }
         $this->is_distributer = $this->order->distributor ? false : true;
        // echo '<pre>';
        // print_r($this->order->toArray());
        // die;
        return view('livewire.erp.order.detail');
    }
    
      public function store()
    {
        $this->validate();

        Order::where('id', $this->id)
            ->update(['sales_person_id' => $this->dist_id, 'is_assign_new_distributor' => 1]);
             activity($this->id, 0, '17', 0);

        $this->dispatch('swal:toast', ['type' => 'success', 'title' => '', 'message' => 'Distributor Changed successfully!']);
        $this->is_distributer = false;
        $this->showModal = false;
        $this->dist_id = '';
    }
    
    
    public function updatedImage()
    {
        $this->validate([
            'image' => 'nullable|file|mimes:jpg,jpeg,png,gif,pdf|max:2048',
        ]);

        $this->imagePreview = $this->image->temporaryUrl();
        if (in_array($this->image->getClientOriginalExtension(), ['pdf', 'xls', 'xlsx', 'csv'])) {
            $this->imageExtension = true;
        } else {
            $this->imageExtension = false;
        }
    }

    public function create()
    {
        $this->validate([
            'image' => 'required|file|mimes:jpg,jpeg,png,gif,pdf|max:2048',
        ]);

        $imageName = Str::random(10) . '.' . $this->image->getClientOriginalExtension();

        $this->image->storeAs('uploads/order/', $imageName, 'public_root');

        $uploadedImage = UploadImage::create([
            'file' => $imageName,
            'ext' => $this->image->getClientOriginalExtension(),
            'img_id' => 0,
            'delete_code' => "",
            'type' => "",
        ]);

        $order = Order::find($this->id);
        $order->update([
            'is_cancel' => 0,
            'is_hold' => 0,
            'is_dispatch' => 1,
            'is_new' => 0,
            'delivery_file' => $uploadedImage->id ?? null,
        ]);
        activity($order->id, 0, '5', $order->sales_person_id);
        $this->showDispatchModal = false;
        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Order Dispatched successfully.']);
    }
    
}
