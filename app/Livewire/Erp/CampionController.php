<?php

namespace App\Livewire\Erp;

use App\Models\Campion;
use App\Models\CampionParty;
use App\Models\CampionTitle;
use App\Models\ImportLog;
use Exception;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use PhpOffice\PhpSpreadsheet\IOFactory;


class CampionController extends Component
{
    use WithPagination;
        use WithFileUploads;


 public $file;
    public $title;
    
    protected $paginationTheme = 'bootstrap';
    public  $code, $partyname, $mobileno, $alternateno, $isEdit, $Campion_id, $showModal,$campions = [];
    public $search = '';

    protected $listeners = ['delete'];

    #[Layout('components.layouts.erp')]
    public function render()
    {
        $items = Campion::withCount([
            'CampionImportLog as status_0_count' => function ($query) {
                $query->where('status', 0);
            },
            'CampionImportLog as status_1_count' => function ($query) {
                $query->where('status', 1);
            },
            'CampionTitle as is_send_0_count' => function ($query) {
                $query->where('is_send', 0);
            },
            'CampionTitle as is_send_1_count' => function ($query) {
                $query->where('is_send', 1);
            },
            'CampionTitle as total' => function ($query) {
                $query->where('is_send', 1);
            }
        ])
        ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('title', 'like', '%' . $this->search . '%')
                        ->orWhereHas('CampionTitle', function ($q2) {
                            $q2->where('title', 'like', '%' . $this->search . '%');
                        });
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);


        return view('livewire.erp.campion', compact('items'));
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
            'title' => 'required|string',
            'file' => 'required|file|mimes:xlsx,xls',
        ]);

        $path = $this->file->store('temp');

        if (!$path) {
            session()->flash('error', 'File upload failed.');
            return;
        }

        $fullPath = Storage::path($path);

        if (!Storage::exists($path)) {
            session()->flash('error', 'Uploaded file not found.');
            return;
        }

        $spreadsheet = IOFactory::load($fullPath);
        $worksheet = $spreadsheet->getActiveSheet();
        $rows = $worksheet->toArray();

        $campion = Campion::create([
            'title' => $this->title,
            'file_name' => $this->file->getClientOriginalName(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);


        $success = [];
        $error = [];
        foreach ($rows as $index => $row) {
            if ($index == 0) continue;


            $code = $row[0] ?? null;
            $partyName = $row[1] ?? null;
            $cdc_pdc = $row[2] ?? null;
            $invoice_date = $row[3] ?? null;
            $invoice_no = $row[4] ?? null;
            $due_days = $row[5] ?? null;
            $amount = $row[6] ?? null;
            $campionParty = CampionParty::firstOrCreate(
                ['code' => $code],
                ['party_name' => $partyName]
            );

            $campionImport = CampionTitle::create([
                'cdc_pdc'  => $cdc_pdc,
                'invoice_no'  => $invoice_no,
                'invoice_date' => $invoice_date,
                'due_days' => $due_days,
                'amount' => $amount,
                'campion_party_id' => $campionParty->id,
                'is_party' => $campionParty->wasRecentlyCreated ? 0 : 1,
                'campion_id' => $campion->id,
            ]);

            ImportLog::create([
                'campion_title_id' => $campionImport->id,
                'campion_id' => $campion->id,
                'code' => $code,
                'status' => $campionParty->wasRecentlyCreated ? 0 : 1,
            ]);
        }


        Storage::delete($path);
        $this->dispatch('swal:toast', ['type' => 'success', 'title' => '', 'message' => 'Campion Party added successfully!']);
        $this->resetForm();
        $this->showModal = false;
    }

    public function edit($id)
    {
        $this->resetForm();
        $this->isEdit = true;
        $campion = Campion::findOrFail($id);
        $this->Campion_id = $campion->id;
        $this->partyname = $campion->party_name;
        $this->code = $campion->code;
        $this->mobileno = $campion->mobile_no;
        $this->alternateno = $campion->alternate_no;

        $this->showModal = true;
    }

    public function update()
    {
        $this->validate([
            'code' => 'required',
            'partyname' => 'required|string',
            'mobileno' => ['required', 'numeric', 'regex:/^[0-9]{10}$/'],
            'alternateno' => ['required', 'numeric', 'regex:/^[0-9]{10}$/'],
        ]);
        $campion = Campion::findOrFail($this->Campion_id);
        $campion->update([
            'code' => $this->code,
            'party_name' => $this->partyname,
            'mobile_no' => $this->mobileno,
            'alternate_no' => $this->alternateno,
        ]);

        $this->dispatch('swal:toast', ['type' => 'success', 'title' => '', 'message' => 'Campion Party updated successfully!']);
        $this->campions = Campion::all();
        $this->resetForm();
        $this->showModal = false;
    }

    public function confirmDelete($id)
    {
        $this->Campion_id = $id;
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
        Campion::destroy($this->Campion_id);
        $this->campions = Campion::all();

        $this->dispatch('swal:toast', ['type' => 'success', 'title' => '', 'message' => 'Campion Party deleted successfully!']);
    }

    private function resetForm()
    {
        // // Reset form fields
        // $this->partyname = '';
        // $this->code = '';
        // $this->mobileno = '';
        // $this->alternateno = '';
         // Reset form fields
        $this->file = '';
        $this->title = '';
        $this->resetErrorBag();
    }
    
        public function updatingSearch()
    {
        $this->resetPage();
    }
    
     public function startCampion($id){
       $campion =  Campion::find($id);
       $campion->is_start =1;
       $campion->save();
        $this->dispatch('swal:toast', ['type' => 'success', 'title' => '', 'message' => 'Campion started successfully!']);
    }
}
