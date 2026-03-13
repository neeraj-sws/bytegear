<?php

namespace App\Livewire\Erp\Sales;

use App\Models\Category;
use App\Models\Distributor;
use App\Models\RegionalZone;
use App\Models\SalesPerson;
use App\Models\State;
use App\Models\Zone;
use App\Models\ZoneCity;
use Livewire\Component;
use Livewire\WithPagination;
use Carbon\Carbon;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Illuminate\Support\Facades\Response;
use Livewire\Attributes\Layout;

class SalesPersonController extends Component
{
    use WithPagination;

    public $name, $email,$id,$phone_number, $status,$state_id,$zone_id,$city_id,$password,$category_id,$admin_id,$arrival_time;
    public $states = [], $zones = [],$zoneData=[],$zonecities=[],$categories=[];
    public $showModal = false, $isEdit = false,$confirmingDelete = false;
    public $selectedState = null;
    public $search;
    public $activeState = 1;
    public $activeCount;
    public $inactiveCount;

    protected $paginationTheme = 'bootstrap';

    protected $listeners = ['delete'];

    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'phone_number' => 'required|numeric|digits:10',
        'status' => 'required',
        'state_id' => 'required',
        'zone_id' => 'required',
        'city_id' => 'required',
        'admin_id' => 'required',
        'arrival_time' => 'required',
    ];

    public function mount()
    {
        $this->states = State::where(['status' => 1])->get();
        $this->categories = Category::all();
        $this->category_id = 3;
    }

    #[Layout('components.layouts.erp')]
    public function render()
    {

        $firstDayOfMonth = Carbon::now()->startOfMonth();
        $lastDayOfMonth = Carbon::now()->endOfMonth();
        $currentDate = Carbon::now()->toDateString(); 
        $this->activeCount = SalesPerson::where('status',1)
        ->where('role',1)
        ->count();
        $this->inactiveCount = SalesPerson::where('status',0)
        ->where('role',1)
        ->count();

        $query = SalesPerson::where('status',$this->activeState)
        ->with(['cat', 'orders' => function ($query) use ($firstDayOfMonth, $lastDayOfMonth) {
            $query->whereBetween('created_at', [$firstDayOfMonth, $lastDayOfMonth])
                  ->where('is_cancel', 0);
        }, 'orders.items'])
        ->where('role', 1);
        if ($this->search && $this->search != '') {
            $query->where(function ($subQuery) {
                $subQuery->where('full_name', 'LIKE', '%' . $this->search . '%')
                         ->orWhere('email', 'LIKE', '%' . $this->search . '%')
                         ->orWhere('phone', 'LIKE', '%' . $this->search . '%');
            });
        }

        if ($this->state_id) {
            $query->whereHas('regionalzones', function ($subquery) {
                $subquery->where('state_id', $this->state_id);
            });
        }

        if ($this->zone_id) {
            $query->whereHas('regionalzones', function ($subquery) {
                $subquery->where('zone_id', $this->zone_id);
            });
        }

        if ($this->city_id) {
            $query->whereHas('regionalzones', function ($subquery) {
                $subquery->where('city_id', $this->city_id);
            });
        }

        $salesPersons = $query->orderBy('created_at', 'desc')->paginate(10);
        
        foreach ($salesPersons as $salesPerson) {
            $salesPerson->current_month_sales = $salesPerson->orders->sum(function ($order) {
                return $order->items->sum(function ($item) {
                    return $item->price * $item->quantity;
                });
            });
        
            $salesPerson->daily_sales = $salesPerson->orders->filter(function ($order) use ($currentDate) {
                return Carbon::parse($order->created_at)->toDateString() === $currentDate;
            })->sum(function ($order) {
                return $order->items->sum(function ($item) {
                    return $item->price * $item->quantity;
                });
            });
        }
        return view('livewire.erp.sales.list', compact('salesPersons'));
    }

    public function toggleStatus($id, $status)
    {
        $salesPerson = SalesPerson::find($id);

        if ($salesPerson) {
            $salesPerson->update(['status' => $status]);
            if($status == 0){
                $salesPerson->update(['is_tour_enable' =>0,'is_admin'=>0]);
            }
            $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Status updated successfully.']);
        } else {
             $this->dispatch('swal:toast', ['type' => 'error','title'=>'', 'message' => 'Sales Person not found.']);
        }
    }

    public function toggleTourPlan($id, $status)
    {
        $salesPerson = SalesPerson::find($id);

        if ($salesPerson) {
            $salesPerson->update(['is_tour_enable' => $status]);
            $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Tour plan updated successfully.']);
        } else {
             $this->dispatch('swal:toast', ['type' => 'error','title'=>'', 'message' => 'Sales Person not found.']);
        }
    }
    public function toggleAdmin($id, $status)
    {
        $salesPerson = SalesPerson::find($id);

        if ($salesPerson) {
            $salesPerson->update(['is_admin' => $status]);
            $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'admin status updated successfully.']);
        } else {
             $this->dispatch('swal:toast', ['type' => 'error','title'=>'', 'message' => 'Sales Person not found.']);
        }
    }


    public function confirmDelete($id)
    {
        $this->id = $id;
        // $this->confirmingDelete = true;
        $this->dispatch('swal:confirm', [
            'title' => 'Are you sure?',
            'text' => 'This action cannot be undone.',
            'icon' => 'warning',
            'showCancelButton' => true,
            'confirmButtonText' => 'Yes, delete it!',
            'cancelButtonText' => 'Cancel',
            'action'=>'delete'
        ]);
    }

    public function delete()
    {

        SalesPerson::destroy($this->id);
        $this->dispatch('swal:toast', ['type' => 'success','title'=>'', 'message' => 'Sales Person Deleted Successfully!']);
        // $this->confirmingDelete = false; 
    }


    public function resetFilter()
    {
        $this->reset(['search','state_id','zone_id','city_id']);
   }

   public function updatedStateId($value)
    {
        if ($this->state_id) {
            $this->zones = Zone::where('state',$this->state_id)->get();
        } else {
            $this->zones = [];
           
        }
        $this->zonecities = [];
    }

    public function updatedZoneId($value)
    {
     
        if ($this->zone_id) {
            $this->zonecities = ZoneCity::with('cityData')->where('zone_id', $this->zone_id)->get();
        }else{
            $this->zonecities = [];
        }
    }

    public function export()
    {

        $query = SalesPerson::with(['cat', 'regionalzones.states','regionalzones.zone','regionalzones.city'])
            ->where('role', 1);
        if ($this->search && $this->search != '') {
            $query->where(function ($subQuery) {
                $subQuery->where('full_name', 'LIKE', '%' . $this->search . '%')
                    ->orWhere('email', 'LIKE', '%' . $this->search . '%')
                    ->orWhere('phone', 'LIKE', '%' . $this->search . '%');
            });
        }
        if ($this->state_id) {
            $query->whereHas('regionalzones', function ($subquery) {
                $subquery->where('state_id', $this->state_id);
            });
        }
        if ($this->zone_id) {
            $query->whereHas('regionalzones', function ($subquery) {
                $subquery->where('zone_id', $this->zone_id);
            });
        }
        if ($this->city_id) {
            $query->whereHas('regionalzones', function ($subquery) {
                $subquery->where('city_id', $this->city_id);
            });
        }

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $salesPersons = $query->get();
         

        $sheet->setCellValue('A1', 'Full Name');
        $sheet->setCellValue('B1', 'Email');
        $sheet->setCellValue('C1', 'Phone');
        $sheet->setCellValue('D1', 'Admin');
        $sheet->setCellValue('E1', 'Arrival time');
        $sheet->setCellValue('F1', 'Status');
        $sheet->setCellValue('G1', 'Category');
        $sheet->setCellValue('H1', 'Zone');
        $sheet->setCellValue('I1', 'State');
        $sheet->setCellValue('J1', 'City');

        $row = 2;

        foreach ($salesPersons as $salseman) {
            $sheet->setCellValue('A' . $row, $salseman->full_name);
            $sheet->setCellValue('B' . $row, $salseman->email);
            $sheet->setCellValue('C' . $row, $salseman->phone);
            $sheet->setCellValue('D' . $row, $salseman->is_admin == 0 ? 'No' : 'Yes');
            $sheet->setCellValue('E' . $row, $salseman->arrival_time);
            $sheet->setCellValue('F' . $row, $salseman->status == 0 ? 'Inactive' : 'Active');
            $sheet->setCellValue('G' . $row, $salseman->cat->title);

            $zonetittyle = array();
            foreach ($salseman->regionalzones as $zone) {
                $zonetittyle[] = $zone->zone->title;
            }
            $statetittle = '';
            foreach ($salseman->regionalzones as $state) {
                $statetittle = $state->states->state_title;
            }


          

            $citytittyle = array();
            foreach ($salseman->regionalzones as $citys) {
                if ($citys->city) {
                    $citytittyle[] = $citys->city->city_name;
                }
            }
            $sheet->setCellValue('H' . $row, implode(",",$zonetittyle));
            $sheet->setCellValue('I' . $row, $statetittle?? null);
            $sheet->setCellValue('J' . $row, implode(",",$citytittyle));

       

            $row++;
        }
        $writer = new Xlsx($spreadsheet);
        $filename = 'salesman.xlsx';
        return Response::stream(function () use ($writer) {
            $writer->save('php://output');
        }, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="salesman.xlsx"',
        ]);
    }
}
