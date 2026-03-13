<?php

namespace App\Livewire\Erp\Primary;

use App\Models\PrimaryActivity;
use App\Models\PrimaryOrder;
use App\Models\PrimaryOrderItems;
use App\Models\Distributor;
use App\Models\PrimaryOrderItem;
use App\Models\Product;
use App\Models\UploadImage;
use Carbon\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class PrimaryOrderAddController extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    public $unassign = 0, $approved = 0, $pending = 0, $deliver = 0, $cancel = 0, $total = 0;
    public  $status, $distributors = [], $sales = [];
    public $distributor_id, $sale_id, $po;
    public $selectedDistributor, $totalBasicAmount = 0, $totalGST = 0, $roundOffAmount = 0, $totalAmount = 0;
    public $add = false;
    public $credit_days;
    public $productnames;
    public $address, $phone, $email, $gstNumber;
    public $tax, $price;
    public $edit;
    public $status_id;
    public $complete, $order, $remark, $remark_data;
    public $uploadedImageId, $uniqueId;
    public $com_id, $comImg, $comImages;
    public $partial, $partialItem, $partialTotal;

    protected $rules = [
        'distributor_id' => 'required',
        'credit_days' => 'integer',
        'products.*.product_name' => 'required', // Ensure product_name exists for each product
        'products.*.quantity' => 'required|integer|min:1', // Validate quantity
        'products.*.tax' => 'required|numeric', // Validate tax
        'products.*.price' => 'required|numeric', // Validate price
        'products.*.sub_total' => 'required|numeric', // Validate subtotal
    ];
    protected $messages = [
        'products.*.product_name.required' => 'Each product must have a name.',
        'distributor_id.required' => 'Please Select a Distributer',
        'products.*.quantity.required' => 'Product quantity is required.',
        'products.*.quantity.integer' => 'Product quantity must be a valid integer.',
        'products.*.quantity.min' => 'Product quantity must be at least 1.',
    ];

    public function mount()
    {
        $this->distributors = Distributor::where('distributor.role', 0)
            ->where('distributor.status', 1)
            ->select('distributor.id', 'distributor.full_name')
            ->groupBy('distributor.id', 'distributor.full_name')
            ->get();
        $this->productnames = Product::where('status', 1)->get();

        if ($this->edit) {
            $this->order = PrimaryOrder::with('distributor', 'items.product')->find($this->edit);
            $fileIds = explode(',', $this->order->file_id);
            $this->comImages = UploadImage::whereIn('id', $fileIds)
                ->pluck('file');
            if (!$this->order) {
                $this->dispatch('swal:toast', ['type' => 'error', 'title' => '', 'message' => 'Order not found!']);
                return;
            }

            $this->distributor_id = $this->order->party_name;
            $this->credit_days = $this->order->credit_days;
            $this->po = $this->order->po_number;
            $this->remark_data = $this->order->remark;
            $this->status_id = $this->order?->status;

            $this->selectedDistributor = $this->order->distributor;
            $this->address = $this->order->distributor?->address;
            $this->phone = $this->order->distributor?->phone;
            $this->email = $this->order->distributor?->email;
            $this->gstNumber = $this->order->distributor?->distributorDetail?->gst_num;
            $this->products = [];

            foreach ($this->order->items as $item) {
                $this->products[] = [
                    'product_name' => $item->item_name,
                    'quantity' => $item->quantity,
                    'tax' => $item->product->tex,
                    'price' => $item->product->price,
                    'sub_total' => $item->total_price,
                    'is_par' => 0,
                ];
            }
            $this->products_copy = $this->products;
            // Recalculate totals
            $this->recalculateTotals();
        }
    }

    // This method will be triggered when the distributor_id changes
    public function updatedDistributorId($value)
    {
        if ($value) {
            $distributor = Distributor::where('id',$value)->with('distributorDetail')->first();
            if ($distributor) {
                $this->selectedDistributor = $distributor;
                $this->address = $distributor->address;  // Assuming `address` is a column in the Distributor model
                $this->phone = $distributor->phone;      // Assuming `phone` is a column in the Distributor model
                $this->email = $distributor->email;      // Assuming `email` is a column in the Distributor model
                $this->gstNumber = $distributor->distributorDetail->gst_num; // Assuming `gst_number` is a column in the Distributor model
            }
        } else {
            // Reset when no distributor is selected
            $this->selectedDistributor = null;
            $this->address = '';
            $this->phone = '';
            $this->email = '';
            $this->gstNumber = '';
        }
    }

    #[Layout('components.layouts.erp')]
    public function render()
    {
        if ($this->status_id == 5) {
            $this->complete = true;
            $this->remark = false;
        } elseif ($this->status_id == 2 || $this->status_id == 3) {
            $this->complete = false;
            $this->remark = true;
        }
        return view('livewire.erp.primary_order.primary_order_add');
    }

    public function updateStatus($status)
    {
        $this->status = $status;
    }

    public function resetFilter()
    {
        $this->status = $this->distributor_id = $this->po = '';
    }


    public function create()
    {
        $this->resetForm();
    }

    public function resetForm()
    {
        // Reset the main form properties
        $this->distributor_id = '';
        $this->sale_id = '';
        $this->po = '';
        $this->selectedDistributor = null;
        $this->address = '';
        $this->phone = '';
        $this->email = '';
        $this->gstNumber = '';
        $this->credit_days = '';
        $this->totalBasicAmount = 0;
        $this->totalGST = 0;
        $this->roundOffAmount = 0;
        $this->totalAmount = 0;
        $this->products = [['product_name' => '', 'quantity' => null, 'tax' => 0, 'price' => 0, 'sub_total' => 0]]; // Reset products array
    }

    public function store()
    {
        $this->validate();

        $code = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 5);
        

        $distributorOrder = PrimaryOrder::create([
            // 'distributor_id' => $this->distributor_id,
            'party_name' => $this->distributor_id,
            'credit_days' => $this->credit_days,
            'code' => $code,
            'amount' => $this->totalAmount,
            'date' => Carbon::now()->toDateTimeString(),
            'status' => 0,
        ]);
        
          PrimaryActivity::create([
            'message' => 1,
            'date' => date('d-m-y H:i:s'),
            'order_id' => $distributorOrder->id,
            'distributor_id' => $this->distributor_id,
        ]);


        $order_id = 'BG-' . Carbon::now()->format('Y/m') . '/' . str_pad($distributorOrder->id, 3, '0', STR_PAD_LEFT);
        PrimaryOrder::find($distributorOrder->id)->update([
            'po_number' => $order_id
        ]);

        foreach ($this->products as $product) {
            PrimaryOrderItem::create([
                'order_id' => $distributorOrder->id,
                'order_code' => $code,
                'item_name' => $product['product_name'],
                'quantity' => $product['quantity'],
                'price' => $product['price'],
                'total_price' => $product['sub_total'],
            ]);
        }

        $this->resetForm();
        $this->dispatch('swal:toast', ['type' => 'success', 'title' => '', 'message' => 'Primary order created successfully!']);
        return redirect()->route('erp.primary_order');
    }

    public $products = [
        ['product_name' => null, 'quantity' => null, 'tax' => '0', 'price' => '0', 'sub_total' => '0']  // Initially, add one empty row
    ];
    public $products_copy = [];

    public function removeProduct($index)
    {
        if (count($this->products) == 1) {
            $this->dispatch('swal:toast', ['type' => 'error', 'title' => '', 'message' => 'Please Add atleast one Item']);
        } else {
            unset($this->products[$index]);
            $this->products = array_values($this->products);
            $this->recalculateTotals();
        }
    }

    public function addProduct()
    {
        if (
            $this->products[count($this->products) - 1]['product_name'] !== null &&
            $this->products[count($this->products) - 1]['quantity'] !== null &&
            $this->products[count($this->products) - 1]['tax'] !== 0 &&
            $this->products[count($this->products) - 1]['price'] !== 0 &&
            $this->products[count($this->products) - 1]['sub_total'] !== 0
        ) {
            $this->products[] = [
                'product_name' => null,  // Initially null until a product is selected
                'quantity' => null,         // Default quantity set to 0
                'tax' => 0,              // Default tax as 0
                'price' => 0,            // Default price as 0
                'sub_total' => 0,        // Default subtotal as 0
                'is_par' => 0,        // Default subtotal as 0
            ];
        } else {
            $this->dispatch('swal:toast', ['type' => 'error', 'title' => '', 'message' => 'Please fill all fields in the last row before adding a new one.']);
        };
    }

    public function updateProductDetails($index)
    {

        if ($this->order?->status == 1) {
            $this->products[$index]['is_par'] = 1;
            if (isset($this->products_copy[$index]) && isset($this->products[$index])) {
                
                $quantity = $this->products[$index]['quantity'];
                $productCopyQuantity = $this->products_copy[$index]['quantity'];
                if (!($quantity <= $productCopyQuantity)) {
                    $this->products[$index]['quantity'] = $productCopyQuantity;
                }
                
                
                if (intval($this->products_copy[$index]['quantity']) != intval($this->products[$index]['quantity'])) {
                    $this->partialTotal = 0;
                    foreach ($this->products as $productIndex => $product) {
                        if (isset($product['is_par']) && $product['is_par']) {
                            $this->partialTotal += $product['sub_total'];
                            $this->partial = true;
                            $this->partialItem[$productIndex] = $product;
                        }
                    }
                } else {
                    $this->products[$index]['is_par'] = 0;
                    $this->partial = false;
                    unset($this->partialItem[$index]);
                }
            }
        }



        if (!isset($this->products[$index]['quantity'])) {
            $this->products[$index]['quantity'] = 0;
        }

        $product_id = $this->products[$index]['product_name'];

        if ($product_id) {
            $product = Product::find($product_id);
            if ($product) {
                $this->products[$index]['tax'] = $product->tex;
                $this->products[$index]['price'] = $product->price;

                if ((int) $this->products[$index]['quantity'] != 0) {
                    $this->products[$index]['sub_total'] = (int) $product->price * (int) $this->products[$index]['quantity'];
                }
            }
        }
        $this->recalculateTotals();
    }
    public function recalculateTotals()
    {
        $this->totalBasicAmount = 0;
        $this->totalGST = 0;

        // Loop through each product to calculate totals
        foreach ($this->products as $product) {
            // Ensure quantity is set, default to 0 if not
            $quantity = isset($product['quantity']) ? $product['quantity'] : 0;

            // Calculate the basic total and GST
            $this->totalBasicAmount += $product['sub_total'];
            $this->totalGST += ($product['sub_total'] * $product['tax'] / 100);  // Assuming tax is percentage
        }

        // Calculate the total amount (basic amount + GST)
        $this->totalAmount = $this->totalBasicAmount + $this->totalGST;

        // Round off the total amount to the nearest integer
        $roundedTotal = round($this->totalAmount);

        // Calculate round-off amount as the difference between the rounded total and the actual total amount
        $this->roundOffAmount = number_format($roundedTotal - $this->totalAmount,2);

        // Set the rounded total amount
        $this->totalAmount = $roundedTotal;
    }

    #[On('multiimageUploaded')]
    public function handleImageUploaded($payload)
    {
        $this->uploadedImageId = $payload['imageIds'];
        $this->uniqueId = $payload['uniqueId'];

        $uniq = $payload['uniqueId'];

        $this->$uniq = $this->uploadedImageId;
    }

    public function update()
    {
        $this->validate([
            'status_id' => 'required',
        ]);
        if ($this->status_id == 5) {
            $this->validate([
                'com_id' => 'required'
            ]);
        } elseif ($this->status_id == 2) {
            $this->validate([
                'remark_data' => 'required'
            ]);
        }


        $order = PrimaryOrder::find($this->edit);
        if (!$this->partial) {
            $order->update([
                'distributor_id' => $this->distributor_id,
                'credit_days' => $this->credit_days,
                'amount' => $this->totalAmount,
                'status' => $this->status_id,
            ]);

 PrimaryActivity::create([
                'message' => 11,
                'date' => date('d-m-y H:i:s'),
                'order_id' => $this->edit,
                'distributor_id' => $this->distributor_id,
            ]);
            PrimaryActivity::create([
                'message' => ($this->status_id == 2) ? 8 : (($this->status_id == 3) ? 3 : 2),
                'date' => date('d-m-y H:i:s'),
                'order_id' => $this->edit,
                'distributor_id' => $this->distributor_id,
            ]);
            
            if ($this->com_id) {
                $order->update([
                    'file_id' => implode(',', $this->com_id),
                ]);
            }
            if ($this->remark_data) {
                $order->update([
                    'remark' => $this->remark_data,
                ]);
            }

            PrimaryOrderItem::where('order_id', $this->edit)->delete();
            foreach ($this->products as $product) {
                PrimaryOrderItem::create([
                    'order_id' => $order->id,
                    'order_code' => $order->code,
                    'item_name' => $product['product_name'],
                    'quantity' => $product['quantity'],
                    'price' => $product['price'],
                    'total_price' => $product['sub_total'],
                ]);
            }
            $this->resetForm();
            $this->dispatch('swal:toast', ['type' => 'success', 'message' => 'Primary order Updated successfully!']);
            return redirect()->route('erp.primary_order');
        } else if ($this->partial) {
            $code = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 5);
            $decimal_value = preg_match('/\.(\d+)$/', $order->po_number, $matches) ? $matches[1] : null;

            $po_number = $order->po_number;
            $po_number_new = preg_replace('/\.0?\d+/', '', $po_number);
            $po_number_new = $po_number_new . ($decimal_value ? '.0' . ((float)$decimal_value + 1) : '.01');

            $partialOrder = PrimaryOrder::create([
                    'party_name' => $order->party_name,
                    'credit_days' => $order->credit_days,
                    'po_number' => $po_number_new,
                    'code' => $code,
                    'amount' => $this->partialTotal,
                    'date' => date('Y-m-d'),
                    'status' => 0,
                    'is_partial' => 1,
                ]);
                
                PrimaryActivity::create([
                'message' => 1,
                'date' => date('d-m-y H:i:s'),
                'order_id' => $partialOrder->id,
                'distributor_id' => $this->distributor_id,
            ]);

            PrimaryActivity::create([
                'message' => 12,
                'date' => date('d-m-y H:i:s'),
                'order_id' => $this->edit,
                'distributor_id' => $this->distributor_id,
                'is_partial' => $po_number_new
            ]);

                
            foreach ($this->partialItem as $product) {
                // foreach ($product as $products) {
                PrimaryOrderItem::create([
                    'order_id' => $partialOrder->id,
                    'order_code' => $code,
                    'item_name' => $product['product_name'],
                    'quantity' => $product['quantity'],
                    'price' => $product['price'],
                    'total_price' => $product['sub_total'],
                ]);
                // }
            }
            $this->resetForm();
            $this->dispatch('swal:toast', ['type' => 'success', 'message' => 'Partial Order Created successfully!']);
            return redirect()->route('erp.primary_order');
        }
    }
}
