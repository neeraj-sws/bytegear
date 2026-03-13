<?php

namespace App\Livewire\Erp;

use App\Models\PrimaryOrder;
use App\Models\PrimaryOrderItems;
use App\Models\Distributor;
use App\Models\Product;
use Livewire\Component;
use Livewire\WithPagination;

class PrimaryOrderAddController extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    public $unassign =0, $approved =0, $pending =0, $deliver =0, $cancel =0, $total = 0;
    public  $status,$distributors=[],$sales=[];
    public $distributor_id,$sale_id,$po;
    public $selectedDistributor, $totalBasicAmount =0, $totalGST =0, $roundOffAmount =0, $totalAmount =0;
    public $add = false;
    public $credit_days;
    public $productnames;
    public $address, $phone, $email, $gstNumber;
    public $tax, $price;

    public function mount(){
        $this->distributors= Distributor::where('distributor.role', 0)
        ->where('distributor.status', 1)
        ->join('distrbutor_orders', 'distributor.id', '=', 'distrbutor_orders.party_name')
        ->select('distributor.id', 'distributor.full_name')
        ->groupBy('distributor.id', 'distributor.full_name')
        ->get();
        $this->productnames = Product::where('status',1)->get();
    }

     // This method will be triggered when the distributor_id changes
     public function updatedDistributorId($value)
     {
         if ($value) {
             $distributor = Distributor::find($value);
             if ($distributor) {
                 $this->selectedDistributor = $distributor;
                 $this->address = $distributor->address;  // Assuming `address` is a column in the Distributor model
                 $this->phone = $distributor->phone;      // Assuming `phone` is a column in the Distributor model
                 $this->email = $distributor->email;      // Assuming `email` is a column in the Distributor model
                 $this->gstNumber = $distributor->gst_number; // Assuming `gst_number` is a column in the Distributor model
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

    // Update tax, price, and sub_total when a product is selected
    // public function updateProductDetails($index)
    // {
    //     // Find the selected product by its ID
    //     $product = Product::find($this->products[$index]['product_name']);
        
    //     if ($product) {
    //         // Update the corresponding tax and price for the selected product
    //         $this->products[$index]['tax'] = $product->tax;
    //         $this->products[$index]['price'] = $product->price;
    //     }
    // }

    public function render()
    {
        // return view('livewire.erp.primary_order_add', compact('primaryorders'));
        return view('livewire.erp.primary_order_add'); // Return a view for the add page
    }

    public function updateStatus($status){
        $this->status = $status;
    }

    public function resetFilter(){
        $this->status = $this->distributor_id = $this->po='';
    }


    public function create()
    {
        $this->resetForm(); // Reset form fields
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

   
    //    public function store()
    //    {
    //     $this->validate([
    //         'distributor_id' => 'required',
    //         'credit_days'=> 'required',
    //         'product_name'=> 'required',
    //         'quantity'=> 'required',
    //         'tax'=> 'required',
    //         'price'=> 'required',
    //         'sub_total'=> 'required',
    //     ]);

    //     // Create a new Zone
    //     PrimaryOrder::create([
    //         'distributor_id' => $this->distributor_id,
    //         'credit_days'=> $this->credit_days,
    //         'product_name'=> $this->product_name,
    //         'quantity'=> $this->quantity,
    //         'tax'=> $this->tax,
    //         'price'=> $this->price,
    //         'sub_total'=> $this->sub_total,
    //      ]);
   
    //        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Zone added successfully!']);
    //        $this->resetForm();
    //    }

    public function store()
    {
        // Validate input
        $this->validate([
            'distributor_id' => 'required',
            'credit_days' => 'required',
            'products.*.product_name' => 'required', // Ensure product_name exists for each product
            'products.*.quantity' => 'required|integer|min:1', // Validate quantity
            'products.*.tax' => 'required|numeric', // Validate tax
            'products.*.price' => 'required|numeric', // Validate price
            'products.*.sub_total' => 'required|numeric', // Validate subtotal
        ]);
    
        // Store distributor order data
        $distributorOrder = PrimaryOrder::create([
            'distributor_id' => $this->distributor_id,
            'credit_days' => $this->credit_days,
            // 'address' => $this->address,
            // 'phone' => $this->phone,
            // 'email' => $this->email,
            // 'gst_number' => $this->gstNumber,
            // Add any other necessary fields
        ]);
    
        // Store the products in the distributor_order_items table
        foreach ($this->products as $product) {
            PrimaryOrderItems::create([
                'order_id' => $distributorOrder->id,
                'product_id' => $product['product_name'],
                'quantity' => $product['quantity'],
                'tax' => $product['tax'],
                'price' => $product['price'],
                // 'sub_total' => $product['sub_total'],
            ]);
        }
    
        // Success message
        $this->dispatch('swal:toast', ['type' => 'success', 'title' => '', 'message' => 'Primary order created successfully!']);
    
        // Reset the form
        $this->resetForm();
    }

       public $products = [
        ['product_name' => '', 'quantity' => null,'tax' => '0', 'price' => '0','sub_total' => '0' ]  // Initially, add one empty row
        ]; 

        // Method to add a new row
        // public function addProduct()
        // {
        //     $this->products[] = ['category' => '', 'amount' => ''];  // Add a blank row
        // }
    
        // Method to remove a row
        public function removeProduct($index)
        {
            unset($this->products[$index]);  // Remove the row by index
            $this->products = array_values($this->products);  // Re-index the array
        }



    // Add a new product entry to the products array (if required)
    public function addProduct()
    {
        $this->products[] = [
            'product_name' => null,  // Initially null until a product is selected
            'quantity' => null,         // Default quantity set to 0
            'tax' => 0,              // Default tax as 0
            'price' => 0,            // Default price as 0
            'sub_total' => 0,        // Default subtotal as 0
        ];
    }

    // Update tax, price, sub_total and recalculate totals when a product is selected or quantity changes
    public function updateProductDetails($index)
    {
        // Ensure quantity is set, default to 0 if not
        if (!isset($this->products[$index]['quantity'])) {
            $this->products[$index]['quantity'] = 0;
        }

        // Find the selected product by its ID
        $product_id = $this->products[$index]['product_name'];
        if ($product_id) {
            $product = Product::find($product_id);
            
            if ($product) {
                // Update the corresponding tax and price for the selected product
                $this->products[$index]['tax'] = $product->tax;
                $this->products[$index]['price'] = $product->price;

                // Recalculate sub_total based on quantity and price
                $this->products[$index]['sub_total'] = $this->products[$index]['quantity'] * $product->price;
            }
        }

        // Recalculate totals whenever a product is updated
        $this->recalculateTotals();
    }

    // Recalculate the total basic amount, GST, and final total amount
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
        $this->roundOffAmount = $roundedTotal - $this->totalAmount;

        // Set the rounded total amount
        $this->totalAmount = $roundedTotal;
    }   
     
}
    
    

