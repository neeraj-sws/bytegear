<?php

namespace App\Livewire\User\Stock;

use App\Models\DefectiveProduct;
use App\Models\ProductSerial;
use App\Models\SCProduct;
use App\Models\ServiceCenterStock;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;

class DefectiveProductStockController extends Component
{

    public $productstock_id,$uploadedImageId,$uniqueId,$tranjectId,$dateOfDispach,$billNoDispach,$currierName,$image_id;
    public $isEdit=false,$showModal=false;

    public function render()
    {
        $defectiveProducts = DefectiveProduct::with('ProductChallan')->orderby('id', 'DESC')->paginate(10);
        return view('livewire.user.stock.defectiveproductstock',compact('defectiveProducts'));
    }

    public function create($id)
    {
       $this->productstock_id = $id;
        $this->resetErrorBag();
        $this->isEdit = false; 
        $this->showModal = true; 
    }

    public function store()
    {
        $this->validate([
            'tranjectId' =>'required',
            'dateOfDispach'=>'required',
            'billNoDispach'=>'required',
            'currierName'=>'required',
            'image_id'=>'required',
        ]);

        $emp = DefectiveProduct::with('ProductChallan.serialNumber')->find($this->productstock_id);
        // echo "<pre>"; print_r($emp->toArray()); die;
        $emp->update([
            'tranjectId' => $this->tranjectId,
            'dateOfDispach' => $this->dateOfDispach,
            'billNoDispach' => $this->billNoDispach,
            'currierName' => $this->currierName,
            'file_id' => $this->image_id,
            'status' => 1,
        ]);

        $serial_numbers = [];
        foreach ($emp->ProductChallan as $key => $product) {
            $ProductStockQty = SCProduct::where('product_id',$product->product_id)->where('user_id', Auth::guard('web')->user()->id)->first();
 
            $serialcount = isset($product->serialNumber) ? count($product->serialNumber) : 0;
            $withoutSerialcount = $product->unknown_serial_qty ?? 0;

            if (count($product->serialNumber) > 0) {
                $serial_numbers[] = $product->serialNumber->pluck('product_serial_id')->toArray();
            }

            $ProductStockQty->update([
                'defective_qty' => $ProductStockQty->defective_qty - ($serialcount+$withoutSerialcount),
            ]);
            
            ServiceCenterStock::create([
                'product_id' => $product->product_id,
                'stock' => $serialcount,
                'without_serial_stock' => $withoutSerialcount,
                'status' => 'Fresh',
                'store_status' => 'OUT',
                'product_stock_id' => $emp->id,
                'service_senter_id' => Auth::guard('web')->user()->id,
            ]);
        }
        // if (count($serial_numbers) > 0) {
        //     $serialNumber = call_user_func_array('array_merge', $serial_numbers);
        //     ProductSerial::whereIn('id', $serialNumber)->update([
        //         'user_id' => 0,
        //         'user_type' => 0,
        //         'is_defective' => 1,
        //     ]);
        // }

        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Receipt added successfully!']);
        $this->resetForm();
        $this->showModal = false; 

    }

    #[On('imageUploaded')]
    public function handleImageUploaded($payload)
    {
        $this->uploadedImageId = $payload['imageId'];
        $this->uniqueId = $payload['uniqueId'];
        $uniq = $payload['uniqueId'];

        $this->$uniq = $this->uploadedImageId;
    }

    public function resetForm()
    {
        $this->tranjectId = '';
        $this->dateOfDispach='';
        $this->billNoDispach='';
        $this->currierName= '';
        $this->image_id= '';
        $this->resetErrorBag();
    }


}
