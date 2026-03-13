<?php

namespace App\Livewire\Erp;

use App\Models\CampionParty;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportFileUploads\WithFileUploads;

class CampionPartyController extends Component
{
    use WithPagination;
    use WithFileUploads;

    protected $paginationTheme = 'bootstrap';
    public  $code, $partyname, $mobileno, $alternateno, $isEdit, $CampionParty_id, $showModal,$campionsp, $showImportModal = false, $importFile;
     public $search;

    protected $listeners = ['delete'];

    #[Layout('components.layouts.erp')]
    public function render()
    {
         $items = CampionParty::query()
            ->where('code', 'like', '%' . $this->search . '%')
            ->orWhere('party_name', 'like', '%' . $this->search . '%')
            ->orWhere('mobile_no', 'like', '%' . $this->search . '%')
            ->orWhere('alternate_no', 'like', '%' . $this->search . '%')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        return view('livewire.erp.campion_party', compact('items'));
    }

    public function create()
    {
        $this->resetForm(); // Reset form fields
        $this->resetErrorBag();
        $this->isEdit = false; // Set it to add mode
        $this->showModal = true; // Show the modal
    }

    public function store()
    {

        $this->validate([
            'code' => 'required',
            'partyname' => 'required|string',
            'mobileno' => ['required', 'numeric', 'regex:/^[0-9]{10}$/'],
            //'alternateno' => ['required', 'numeric', 'regex:/^[0-9]{10}$/'],
        ]);

        // Create a new receipt
        CampionParty::create([
            'code' => $this->code,
            'party_name' => $this->partyname,
            'mobile_no' => $this->mobileno,
            'alternate_no' => $this->alternateno,
        ]);

        $this->dispatch('swal:toast', ['type' => 'success', 'title' => '', 'message' => 'Campion Party added successfully!']);
        $this->resetForm();
        $this->campionsp = CampionParty::all();
        $this->showModal = false;
    }

    public function edit($id)
    {
       
        $this->resetForm();
        $this->isEdit = true;
        $campionparty = CampionParty::findOrFail($id);
        $this->CampionParty_id = $campionparty->id;
        $this->partyname = $campionparty->party_name;
        $this->code = $campionparty->code;
        $this->mobileno = $campionparty->mobile_no;
        $this->alternateno = $campionparty->alternate_no;
        $this->showModal = true;
    }

    public function update()
    {
        $this->validate([
            'code' => 'required',
            'partyname' => 'required|string',
            'mobileno' => ['required', 'numeric', 'regex:/^[0-9]{10}$/'],
            //'alternateno' => ['required', 'numeric', 'regex:/^[0-9]{10}$/'],
        ]);
        $campionparty = CampionParty::findOrFail($this->CampionParty_id);
        $campionparty->update([
            'code' => $this->code,
            'party_name' => $this->partyname,
            'mobile_no' => $this->mobileno,
            'alternate_no' => $this->alternateno,
        ]);

        $this->dispatch('swal:toast', ['type' => 'success', 'title' => '', 'message' => 'Campion Party updated successfully!']);
        $this->campionsp = CampionParty::all();
        $this->resetForm();
        $this->showModal = false;
    }

    public function confirmDelete($id)
    {
        $this->CampionParty_id = $id;
        $this->dispatch('swal:confirm', [
            'name' => 'Are you sure?',
            'text' => 'This action cannot be undone.',
            'icon' => 'warning',
            'showCancelButton' => true,
            'confirmButtonText' => 'Yes, delete it!',
            'cancelButtonText' => 'Cancel',
            'action' => 'delete'
        ]);
    }

    public function delete()
    {
        CampionParty::destroy($this->CampionParty_id);
        $this->campionsp = CampionParty::all();

        $this->dispatch('swal:toast', ['type' => 'success', 'title' => '', 'message' => 'Campion Party deleted successfully!']);
    }

    private function resetForm()
    {
        // Reset form fields
        $this->partyname = '';
        $this->code = '';
        $this->mobileno = '';
        $this->alternateno = '';
        $this->resetErrorBag();
    }
    
    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function importPary()
    {
        $this->showImportModal = true;
        $this->resetValidation();
        $this->reset('importFile');
    }

    public function closeImportModal()
    {
        $this->showImportModal = false;
        $this->resetValidation();
        $this->reset('importFile');
    }

    public function importPartyData()
    {

        $this->validate([
            'importFile' => 'required|file|mimes:xlsx,xls|max:10240',
        ], [
            'importFile.required' => 'Please select an Excel file to import.',
            'importFile.mimes' => 'The file must be an Excel spreadsheet (.xlsx or .xls).',
            'importFile.max' => 'The file size must not exceed 10MB.',
        ]);

        try {
            $path = $this->importFile->store('public/temp_excel_imports');
            $fullPath = Storage::path($path);

            if (!Storage::exists($path)) {
                $this->dispatch('swal:toast', ['type' => 'error', 'title' => '', 'message' => 'Uploaded file not found on disk.']);
                $this->closeImportModal();
                return;
            }

            $spreadsheet = IOFactory::load($fullPath);
            $worksheet = $spreadsheet->getActiveSheet();
            $rows = $worksheet->toArray(null, true, true, true);

            $success_rows = [];
            $error_rows_ci_logic = [];
            $errorMessages = [];

            $headerRowSkipped = false;

            foreach ($rows as $index => $row) {
                if (!$headerRowSkipped) {
                    $headerRowSkipped = true;
                    continue;
                }

                if (array_filter($row) === []) {
                    continue;
                }

                $code = $row['A'] ?? null;
                $party_name = $row['B'] ?? null;
                $mobile_no = $row['C'] ?? null;
                $alternate_no = $row['D'] ?? null;

                if (empty($code) || empty($party_name) || empty($mobile_no)) {
                    $error_rows_ci_logic[] = $index;
                    $errorMessages[] = "Row {$index}: Missing required data (Code, Party Name, or Mobile No).";
                    continue;
                }

                $mobile_no = (string) $mobile_no;
                $alternate_no = (string) ($alternate_no ?? '');

                $is_mobile = (strlen($mobile_no) == 10) ? 1 : 0;

                $campion_party_import = CampionParty::where('code', $code)->first();

                if (empty($campion_party_import)) {

                    CampionParty::create([
                        'code' => $code,
                        'party_name' => $party_name,
                        'mobile_no' => $mobile_no,
                        'alternate_no' => $alternate_no,
                        'is_mobile' => $is_mobile,
                    ]);


                    $success_rows[] = [
                        'code' => $code,
                        'party_name' => $party_name,
                        'mobile_no' => $mobile_no,
                        'alternate_no' => $alternate_no,
                    ];
                } else {

                    $error_rows_ci_logic[] = $index;
                }
            }

            Storage::delete($path);

            $num_success = count($success_rows);
            $num_error = count($error_rows_ci_logic);

            if ($num_success > 0 && $num_error == 0) {
                $this->dispatch('swal:toast', ['type' => 'success', 'title' => '', 'message' => "Successfully imported {$num_success} party records!"]);
            } elseif ($num_success == 0 && $num_error > 0) {
                $message = "No records imported. Found {$num_error} errors. Please check the Excel file. Errors on rows: " . implode(', ', array_unique($error_rows_ci_logic));
                $this->dispatch('swal:toast', ['type' => 'error', 'title' => '', 'message' => $message]);
            } else {
                $message = "Import complete: {$num_success} records imported, {$num_error} records skipped (or had errors). Errors on rows: " . implode(', ', array_unique($error_rows_ci_logic));
                $this->dispatch('swal:toast', ['type' => 'warning', 'title' => '', 'message' => $message]);
            }
            $this->closeImportModal();
        } catch (\PhpOffice\PhpSpreadsheet\Exception $e) {
            $this->dispatch('swal:toast', ['type' => 'error', 'title' => '', 'message' => 'Error reading Excel file: ' . $e->getMessage()]);
        } catch (\Exception $e) {
            $this->dispatch('swal:toast', ['type' => 'error', 'title' => '', 'message' => 'An unexpected error occurred during import: ' . $e->getMessage()]);
        } finally {
            if (isset($path) && Storage::exists($path)) {
                Storage::delete($path);
            }
            $this->reset('importFile');
        }
    }
}
