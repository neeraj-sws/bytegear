<?php

namespace App\Livewire\Erp;

use App\Models\Product;
use App\Models\ProductCategory;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Illuminate\Support\Facades\Response;

class ProductController extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    public $productCategories, $product_name, $price, $modal_number, $product_category_id, $master_carton, $tax, $hsn_number, $commission, $status, $isEdit, $ProductCategory_id, $confirmingDelete, $showModal, $product_id = false;
    public $isOpen = "",$confirm_serail_number;

    public $activeState = 1;
    public $activeCount;
    public $inactiveCount;
    protected $listeners = ['delete'];

    public $cat, $name, $modal_num, $category, $master_car, $hsn_num, $filter_price;
    public $perPage=10;

    protected $rules = [
        'product_name' => 'required',
        'price' => 'required',
        'modal_number' => 'required',
        'product_category_id' => 'required',
        'master_carton' => 'required',
        'tax' => 'required',
        'hsn_number' => 'required',
        'commission' => 'required',
        'status' => 'required',
        'confirm_serail_number' => 'required',
    ];

    public function mount()
    {
        $this->productCategories = ProductCategory::where('status', 1)->get();
    }

    #[Layout('components.layouts.erp')]
    public function render()
    {
        $this->cat = ProductCategory::all();
        $query = Product::where('status', $this->activeState)
            ->with('productCategory');

        $this->activeCount = Product::where('status', 1)->count();
        $this->inactiveCount = Product::where('status', 0)->count();

        if ($this->name) {
            $query->where('product_name', 'LIKE', '%' . $this->name . '%');
            $this->activeCount = Product::where('status', 1)
            ->where('product_name', 'LIKE', '%' . $this->name . '%')
            ->count();

            $this->inactiveCount = Product::where('status', 0)
            ->where('product_name', 'LIKE', '%' . $this->name . '%')
            ->count();
        }

        if ($this->modal_num) {
            $query->where('model_num', 'LIKE', '%' . $this->modal_num . '%');

            $this->activeCount = Product::where('status', 1)
            ->where('model_num', 'LIKE', '%' . $this->modal_num . '%')
            ->count();

            $this->inactiveCount = Product::where('status', 0)
            ->where('model_num', 'LIKE', '%' . $this->modal_num . '%')
            ->count();
        }
        if ($this->master_car) {
            $query->where('master_cartoon', 'LIKE', '%' . $this->master_car . '%');

            $this->activeCount = Product::where('status', 1)
            ->where('master_cartoon', 'LIKE', '%' . $this->master_car . '%')
            ->count();

            $this->inactiveCount = Product::where('status', 0)
            ->where('master_cartoon', 'LIKE', '%' . $this->master_car . '%')
            ->count();
        }
        if ($this->hsn_num) {
            $query->where('hsn_number', 'LIKE', '%' . $this->hsn_num . '%');

            $this->activeCount = Product::where('status', 1)
            ->where('hsn_number', 'LIKE', '%' . $this->hsn_num . '%')
            ->count();

            $this->inactiveCount = Product::where('status', 0)
            ->where('hsn_number', 'LIKE', '%' . $this->hsn_num . '%')
            ->count();
        }
        if ($this->filter_price) {
            $query->where('price', 'LIKE', '%' . $this->filter_price . '%');

            $this->activeCount = Product::where('status', 1)
            ->where('price', 'LIKE', '%' . $this->filter_price . '%')
            ->count();

            $this->inactiveCount = Product::where('status', 0)
            ->where('price', 'LIKE', '%' . $this->filter_price . '%')
            ->count();
        }

        if ($this->category) {
            $query->where('product_category_id', $this->category);

            $this->activeCount = Product::where('status', 1)
            ->where('product_category_id', $this->category)
            ->count();

            $this->inactiveCount = Product::where('status', 0)
            ->where('product_category_id', $this->category)
            ->count();
        }

        $items = $query->orderBy('created_at', 'desc')->paginate($this->perPage);

        return view('livewire.erp.product', compact('items'));
    }

    public function create()
    {
        $this->resetForm();
        $this->resetErrorBag();
        $this->productCategories = ProductCategory::where('status', 1)->get();
        $this->isEdit = false;
        $this->showModal = "show";
    }

    public function store()
    {

        $this->validate();

        Product::create([
            'product_name' => $this->product_name,
            'price' => $this->price,
            'model_num' => $this->modal_number,
            'product_category_id' => $this->product_category_id,
            'master_cartoon' => $this->master_carton,
            'tex' => $this->tax,
            'hsn_number' => $this->hsn_number,
            'commission' => $this->commission,
            'status' => $this->status,
             'unknown_serial_number' => $this->confirm_serail_number,
        ]);

        $this->dispatch('swal:toast', ['type' => 'success', 'title' => '', 'message' => 'Product added successfully!']);
        $this->resetForm();
        $this->showModal = "";
    }

    public function edit($id)
    {
        $this->isEdit = true;
        $this->productCategories = ProductCategory::where('status', 1)->get();

        $product = Product::findOrFail($id);

        $this->product_id = $product->id;
        $this->product_name = $product->product_name;
        $this->price = $product->price;
        $this->modal_number = $product->model_num;
        $this->product_category_id = $product->product_category_id;
        $this->master_carton = $product->master_cartoon;
        $this->tax = $product->tex;
        $this->hsn_number = $product->hsn_number;
        $this->commission = $product->commission;
        $this->status = $product->status;
         $this->confirm_serail_number = $product->unknown_serial_number;

        $this->showModal = true;
    }

    public function update()
    {
        $this->validate();

        $receipt = Product::findOrFail($this->product_id);
        $receipt->update([
            'product_name' => $this->product_name,
            'price' => $this->price,
            'modal_number' => $this->modal_number,
            'product_category_id' => $this->product_category_id,
            'master_cartoon' => $this->master_carton,
            'tex' => $this->tax,
            'hsn_number' => $this->hsn_number,
            'commission' => $this->commission,
            'status' => $this->status,
            'unknown_serial_number' => $this->confirm_serail_number,
        ]);

        $this->dispatch('swal:toast', ['type' => 'success', 'title' => '', 'message' => 'Product updated successfully!']);
        $this->resetForm();
        $this->showModal = false;
    }

    public function confirmDelete($id)
    {
        $this->product_id = $id;
        $this->dispatch('swal:confirm', [
            'title' => 'Are you sure?',
            'text' => 'This action cannot be undone.',
            'icon' => 'warning',
            'showCancelButton' => true,
            'confirmButtonText' => 'Yes, delete it!',
            'cancelButtonText' => 'Cancel',
            'action' => 'delete'
        ]);
    }

    public function toggleStatus($id, $status)
    {
        $product = Product::find($id);

        if ($product) {

            $product->update(['status' => $status]);
            $this->dispatch('swal:toast', ['type' => 'success', 'title' => '', 'message' => 'Status updated successfully']);
        } else {
            $this->dispatch('swal:toast', ['type' => 'error', 'title' => '', 'message' => 'Data not found']);
        }
    }

    public function delete()
    {
        Product::destroy($this->product_id);
        $this->dispatch('swal:toast', ['type' => 'success', 'title' => '', 'message' => 'Product  deleted successfully!']);
        $this->confirmingDelete = false;
    }

    private function resetForm()
    {
        // Reset form fields
        $this->product_name = '';
        $this->price = '';
        $this->modal_number = '';
        $this->product_category_id = '';
        $this->master_carton = '';
        $this->tax  = '';
        $this->hsn_number  = '';
        $this->commission  = '';
        $this->status  = '';
        $this->confirm_serail_number = '';
        $this->resetErrorBag();
    }

    public function resetFilter()
    {
        $this->name = '';
        $this->modal_num = '';
        $this->category = '';
        $this->master_car = '';
        $this->hsn_num = '';
        $this->filter_price = '';
    }
    
    public function export()
    {
        $query = Product::where('status', $this->activeState)
            ->with('productCategory');


        if ($this->name) {
            $query->where('product_name', 'LIKE', '%' . $this->name . '%');
        }

        if ($this->modal_num) {
            $query->where('model_num', 'LIKE', '%' . $this->modal_num . '%');
        }
        if ($this->master_car) {
            $query->where('master_cartoon', 'LIKE', '%' . $this->master_car . '%');
        }
        if ($this->hsn_num) {
            $query->where('hsn_number', 'LIKE', '%' . $this->hsn_num . '%');
        }
        if ($this->filter_price) {
            $query->where('price', 'LIKE', '%' . $this->filter_price . '%');
        }

        if ($this->category) {
            $query->where('product_category_id', $this->category);
        }

        $items = $query->orderBy('created_at', 'desc')->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setCellValue('A1', 'Product Name');
        $sheet->setCellValue('B1', 'Modal Number');
        $sheet->setCellValue('C1', 'Category');
        $sheet->setCellValue('D1', 'Master Carton');
        $sheet->setCellValue('E1', 'HSN Number');
        $sheet->setCellValue('F1', 'Price');
        $sheet->setCellValue('G1', 'Status');

        $row = 2;
        foreach ($items as $user) {
            $sheet->setCellValue('A' . $row, $user->product_name);
            $sheet->setCellValue('B' . $row, $user->model_num ?? 'NA');
            $sheet->setCellValue('C' . $row, $user->productCategory->title ?? 'NA');
            $sheet->setCellValue('D' . $row, $user->master_cartoon ?? 'NA');
            $sheet->setCellValue('E' . $row, $user->hsn_number ?? 'NA');
            $sheet->setCellValue('F' . $row, '₹'.$user->price ?? 'NA');
            $sheet->setCellValue('G' . $row, $user->status == 1 ? 'Active' : 'In Active' ?? 'NA');
            $row++;
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'checkcustomer.xlsx';
        return Response::stream(function () use ($writer) {
            $writer->save('php://output');
        }, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="product.xlsx"',
        ]);
    }
    
}
