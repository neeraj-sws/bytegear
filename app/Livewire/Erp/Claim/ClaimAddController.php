<?php

namespace App\Livewire\Erp\Claim;

use App\Models\Claim;
use App\Models\ClaimProduct;
use App\Models\Customer;
use App\Models\Distributor;
use App\Models\Product;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;
use App\Models\UploadImage;
use Illuminate\Support\Str;
use Livewire\WithFileUploads;

class ClaimAddController extends Component
{
    use WithFileUploads;
    
    protected $rules = [
        'purchase_date' => 'required',
        'distributor_id' => 'required',
        'invoice_no' => 'required',
        'freight_amount' => 'required|numeric',
        'user' => 'required',
        'status' => 'required',
        'in_id' => 'required',
        'tr_id' => 'required',
        'products.*.product_name' => 'required',
        'products.*.quantity' => 'required|integer|min:1',
        'products.*.price' => 'required|numeric',
        'products.*.sub_total' => 'required|numeric',
    ];
    protected $messages = [
        'products.*.product_name.required' => 'Each product must have a name.',
        'distributor_id.required' => 'Please Select a Distributer',
        'user.required' => 'Please Select a User',
        'products.*.quantity.required' => 'Each Product quantity is required.',
        'products.*.quantity.integer' => 'Product quantity must be a valid integer.',
        'products.*.quantity.min' => 'Product quantity must be at least 1.',
        'in_id.required' => 'Invoice Image is required',
        'tr_id.required' => 'Transport Image is required',
    ];
    public $dist_list, $user_list, $product_list;
    public $distributor_id, $purchase_date, $invoice_no, $freight_amount, $user, $status, $remark;
    public $totalAmount = 0;
    public $uploadedImageId, $uniqueId;
    public $tr_id = [], $trImg = [], $trImages;
    public $in_id = [], $inImg = [], $inImages;
    public $id, $claim;
    public $imagePreviews = [];
    public $successMSGTR, $successMSGIN;

    public function mount()
    {
        if ($this->id) {
            $this->products = [];
            $this->claim = Claim::with('items')
                ->where('id', $this->id)->first();
            $this->purchase_date = $this->claim->purchase_date;
            $this->distributor_id = $this->claim->distributor_id;
            $this->invoice_no = $this->claim->invoice_no;
            $this->freight_amount = $this->claim->freight_amount;
            $this->user = $this->claim->generated_by;
            $this->status = $this->claim->status;
            $this->remark = $this->claim->remark;
            $ids = explode(',', $this->claim->transport_receipt);
            $uploadTransportImage = UploadImage::whereIn('id', $ids)->get();
            $this->trImg = $uploadTransportImage->pluck('file', 'id')->map(fn($f) => asset($f))->toArray();

            $Ivoids = explode(',', $this->claim->invoice_image);
            $uploadInvoicetImage = UploadImage::whereIn('id', $Ivoids)->get();
            $this->inImg = $uploadInvoicetImage->pluck('file', 'id')->map(fn($f) => asset($f))->toArray();
            $this->in_id = explode(',', $this->claim->invoice_image);
            $this->tr_id = explode(',', $this->claim->transport_receipt);

            foreach ($this->claim->items as $item) {
                $this->products[] = [
                    'product_name' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->price,
                    'sub_total' => $item->quantity * $item->price,
                ];
            }
            $this->recalculateTotals();
        }
    }

    #[Layout('components.layouts.erp')]
    public function render()
    {
        $this->dist_list = Distributor::where('role', 0)->where('status', 1)->get();
        $this->user_list = Customer::orderBy('created_at', 'desc')->where(['is_profile' => 1, 'is_claim_user' => 1])->get();
        $this->product_list = Product::where('status', 1)->get();
        return view('livewire.erp.claim.claimadd');
    }

    public function store()
    {
        $this->validate();
        
        if ($this->in_id) {
            $this->in_id = implode(',', $this->in_id);
        }

        if ($this->tr_id) {
            $this->tr_id = implode(',', $this->tr_id);
        }
        
        $code = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 5);
        if (Claim::where('code', $code)->exists()) {
            $code = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 5);
        }
        $claimData = [
            'code' => $code,
            'purchase_date' => $this->purchase_date,
            'distributor_id' => $this->distributor_id,
            'invoice_no' => $this->invoice_no,
            'freight_amount' => $this->freight_amount,
            'generated_by' => $this->user,
            'status' => $this->status,
            'invoice_image' => $this->in_id,
            'transport_receipt' => $this->tr_id,
            'total_amount' => $this->totalAmount,
            'remark' => $this->remark,
        ];
        Claim::create($claimData);

        foreach ($this->products as $product) {
            ClaimProduct::create([
                'user_id' => $this->user,
                'product_code' => $code,
                'product_id' => $product['product_name'],
                'price' => $product['price'],
                'quantity' => $product['quantity'],
            ]);
        }

        $this->resetForm();
        $this->dispatch('swal:toast', ['type' => 'success', 'title' => '', 'message' => 'Claim created successfully!']);
        return redirect()->route('erp.claim');
    }


    public function update()
    {
        $this->validate();
        
        if ($this->in_id) {
            $this->in_id = implode(',', $this->in_id);
        }

        if ($this->tr_id) {
            $this->tr_id = implode(',', $this->tr_id);
        }

        $claimData = [
            'purchase_date' => $this->purchase_date,
            'distributor_id' => $this->distributor_id,
            'invoice_no' => $this->invoice_no,
            'freight_amount' => $this->freight_amount,
            'generated_by' => $this->user,
            'status' => $this->status,
            'invoice_image' => $this->in_id,
            'transport_receipt' => $this->tr_id,
            'total_amount' => $this->totalAmount,
            'remark' => $this->remark,
        ];

        $claim = Claim::find($this->id);
        if ($claim) {
            $claim->update($claimData);
        }
        ClaimProduct::where('product_code', $this->claim->code)->delete();
        foreach ($this->products as $product) {
            $existingProduct = ClaimProduct::where('product_code', $this->claim->code)
                ->where('product_id', $product['product_name'])
                ->first();
            if ($existingProduct) {
                $existingProduct->update([
                    'user_id' => $this->user,
                    'product_id' => $product['product_name'],
                    'price' => $product['price'],
                    'quantity' => $product['quantity'],
                ]);
            } else {
                ClaimProduct::create([
                    'user_id' => $this->user,
                    'product_code' => $this->claim->code,
                    'product_id' => $product['product_name'],
                    'price' => $product['price'],
                    'quantity' => $product['quantity'],
                ]);
            }
        }

        $this->resetForm();

        $this->dispatch('swal:toast', ['type' => 'success', 'title' => '', 'message' => 'Claim updated successfully!']);

        return redirect()->route('erp.claim');
    }


    public $products = [
        ['product_name' => null, 'quantity' => null, 'price' => '0', 'sub_total' => 0]
    ];

    public function addProduct()
    {
        if (
            $this->products[count($this->products) - 1]['product_name'] !== null &&
            $this->products[count($this->products) - 1]['quantity'] !== null &&
            $this->products[count($this->products) - 1]['price'] !== 0 &&
            $this->products[count($this->products) - 1]['sub_total'] !== 0
        ) {
            $this->products[] = [
                'product_name' => null,
                'quantity' => null,
                'price' => 0,
                'sub_total' => 0,
            ];
        } else {
            $this->dispatch('swal:toast', ['type' => 'error', 'title' => '', 'message' => 'Please fill all fields in the last row before adding a new one.']);
        };
    }

    public function removeProduct($index)
    {
        if (count($this->products) == 1) {
            $this->dispatch('swal:toast', ['type' => 'error', 'title' => '', 'message' => 'Please Add atleast one Item']);
        } else {

            unset($this->products[$index]);
            $this->products = array_values($this->products);
        }
        $this->recalculateTotals();
    }

    public function updateProductDetails($index)
    {
        if ((int) $this->products[$index]['quantity'] != 0) {
            $this->products[$index]['sub_total'] = (int) $this->products[$index]['price'] * (int) $this->products[$index]['quantity'];
        }
        $this->recalculateTotals();
    }

    public function recalculateTotals()
    {
        $this->totalAmount = 0;
        foreach ($this->products as $product) {
            $product['sub_total'] = (float)($product['quantity']) * (float)($product['price']);
            $this->totalAmount += $product['sub_total'];
        }
    }

    #[On('multiimageUploaded')]
    public function handleImageUploaded($payload)
    {
        $this->uploadedImageId = $payload['imageIds'];
        $this->uniqueId = $payload['uniqueId'];
        $uniq = $payload['uniqueId'];
        if ($this->uniqueId === 'in_id') {
            $this->in_id = implode(',', $this->uploadedImageId);
        } elseif ($this->uniqueId === 'tr_id') {
            $this->tr_id = implode(',', $this->uploadedImageId);
        }
    }

    public function resetForm()
    {
        $this->purchase_date = '';
        $this->distributor_id = '';
        $this->invoice_no = '';
        $this->freight_amount = '';
        $this->user = '';
        $this->status = '';
        $this->inImg = '';
        $this->trImg = '';
        $this->totalAmount = '';
    }
    
    public function updatedInImages()
    {
        $this->validate([
            'inImages.*' => 'nullable|file|mimes:jpg,jpeg,png,gif,pdf|max:2048',
        ]);

        foreach ($this->inImages as $image) {
            $this->inImg[] = $image->temporaryUrl();
        }
    }

    public function uploadImagesIn()
    {

        if (count($this->inImages) == 0) {
            $this->dispatch('swal:toast', ['type' => 'error', 'title' => '', 'message' => 'Please Provide a Image!']);
            return;
        }
        $this->validate([
            'inImages.*' => 'required|file|mimes:jpg,jpeg,png,gif,pdf|max:2048',
        ]);

        foreach ($this->inImages as $image) {
            $imageName = Str::random(10) . '.' . $image->getClientOriginalExtension();

            $image->storeAs('uploads', $imageName, 'public_root');

            $uploadedImage = UploadImage::create([
                'file' => 'uploads/' . $imageName,
                'ext' => $image->getClientOriginalExtension(),
                'img_id' => 0,
                'delete_code' => "",
                'type' => "",
            ]);

            $uploadedImageIds[] = $uploadedImage->id;
        }
        $this->in_id = array_map('strval', array_merge($this->in_id, $uploadedImageIds));
        $this->successMSGIN = true;
    }

    public function removePreviewInImg($key)
    {

        if (isset($this->inImg[$key])) {
            unset($this->inImg[$key]);

            $key = array_search($key, $this->in_id);

            if ($key !== false) {
                unset($this->in_id[$key]);
                $this->in_id = array_values($this->in_id);
            }
        }
    }

    public function updatedTrImages()
    {
        $this->validate([
            'trImages.*' => 'nullable|file|mimes:jpg,jpeg,png,gif,pdf|max:2048',
        ]);

        foreach ($this->trImages as $image) {
            $this->trImg[] = $image->temporaryUrl();
        }
    }

    public function uploadImagesTr()
    {

        if (count($this->trImages) == 0) {
            $this->dispatch('swal:toast', ['type' => 'error', 'title' => '', 'message' => 'Please Provide a Image!']);
            return;
        }
        $this->validate([
            'trImages.*' => 'required|file|mimes:jpg,jpeg,png,gif,pdf|max:2048',
        ]);

        foreach ($this->trImages as $image) {
            $imageName = Str::random(10) . '.' . $image->getClientOriginalExtension();

            $image->storeAs('uploads', $imageName, 'public_root');

            $uploadedImage = UploadImage::create([
                'file' => 'uploads/' . $imageName,
                'ext' => $image->getClientOriginalExtension(),
                'img_id' => 0,
                'delete_code' => "",
                'type' => "",
            ]);

            $uploadedImageIds[] = $uploadedImage->id;
        }
        $this->tr_id = array_map('strval', array_merge($this->tr_id, $uploadedImageIds));
        $this->successMSGTR = true;
    }

    public function removePreviewTrImg($key)
    {

        if (isset($this->trImg[$key])) {
            unset($this->trImg[$key]);

            $key = array_search($key, $this->tr_id);

            if ($key !== false) {
                unset($this->tr_id[$key]);
                $this->tr_id = array_values($this->tr_id);
            }
        }
    }
}
