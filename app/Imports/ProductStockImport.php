<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Reader\Exception;

class ProductStockImport extends Component
{
    use WithFileUploads;

    public $file;

    // Validation for file
    protected $rules = [
        'file' => 'required|file|mimes:xlsx,xls',
    ];

    public function import()
    {
        $this->validate();

    dd($this->file); 

        try {
            $spreadsheet = IOFactory::load($this->file->getRealPath());

            $sheet = $spreadsheet->getActiveSheet();
            $data = $sheet->toArray(null, true, true, true);

            session()->flash('message', 'Excel file imported successfully!');
        } catch (Exception $e) {
            session()->flash('error', 'Error importing file: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.excel-import');
    }
}
