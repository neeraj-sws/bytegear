<?php

namespace App\Livewire\Erp\Sales;

use App\Models\Attendance;
use App\Models\Holiday;
use App\Models\Order;
use App\Models\SalesPerson;
use App\Models\Target;
use App\Models\Tour;
use App\Models\TourCity;
use App\Models\TourDetail;
use Carbon\Carbon;
use Livewire\Component;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Illuminate\Support\Facades\Response;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;

class SalseOverviewController extends Component
{
        use WithPagination;

    protected $paginationTheme = 'bootstrap';
    
    public $events = [];
    public $id;
    public $tab;
    public $mtdSalse;
    public $ytdSalse;
    public $todaySalse;
    
        public $startDate, $endDate;


    public function mount($id)
    {
        $this->tab = 1;
        $this->mtdSalse = $this->getCurrentMonthTotal();
        $this->ytdSalse = $this->getCurrentYearTotal();
        $this->todaySalse = $this->getTodayTotal();
        $holidy = Holiday::where('status', 1)->get();
        foreach ($holidy as $ho) {
            $this->events[] = [
                'title' => 'Holiday: ' . $ho->tittle,
                'start' => Carbon::parse($ho->holiday_date)->format('Y-m-d H:i:s'),
                'end' => Carbon::parse($ho->holiday_date)->format('Y-m-d H:i:s'),
                'color'=>'black',
                'extendedProps' => [
                    'backgroundColor' => '#face2d',
                    'textColor' => 'black'
                ]
            ];
        }
        // $attendense = Attendance::where('seller_id',$this->id)->with('target.zone')->get();
        $attendense = Attendance::where('seller_id',$this->id)->with('target.city')->get();
     
        foreach ($attendense as $attendanse) {
            $this->events[] = [
                'title' => $attendanse->status == 1 ? 'Present' : 'Absent',
                'start' => Carbon::parse($attendanse->created_at)->format('Y-m-d H:i:s'),
                'end' => Carbon::parse($attendanse->created_at)->format('Y-m-d H:i:s'),
                'color'=>'white',
                'extendedProps' => [
                        'backgroundColor' => $attendanse->status == 1 ? '#7cad00' : '#d43132',
                        'textColor' => $attendanse->status == 1 ? 'white' : 'white'
                    ]
            ];
            foreach ($attendanse->target as $target) {
                $this->events[] = [
                    // 'title' => $target->zone->title . '||' .'₹'. $target->target,
                    'title' => $target->city->city_name . '||' .'₹'. $target->target,
                    'start' => Carbon::parse($target->created_at)->format('Y-m-d H:i:s'),
                    'end' => Carbon::parse($target->created_at)->format('Y-m-d H:i:s'),
                    'color'=>'black',
                    'extendedProps' => [
                        'backgroundColor' => '#c6baff',
                        'textColor' => 'black'
                    ]
                ];
            }
        }
        
        $tourData = Tour::where('sales_id', $this->id)
            ->where('date', now()->month)
            ->where('year', now()->year)
            ->get();

        foreach ($tourData as $tour) {
            $tourDetails = TourDetail::where('tour_id', $tour->id)->get();
            foreach ($tourDetails as $detail) {
                $cities = DB::table('tour_city')
                    ->leftJoin('all_cities', 'all_cities.id', '=', 'tour_city.city_id')
                    ->where('tour_city.tourdetails_id', $detail->id)
                    ->pluck('all_cities.city_name')
                    ->implode(', ');
                $this->events[] = [
                    'title' => 'Tour: ' . $cities . ' || ' . '₹' . $detail->target,
                    'start' => $detail->date,
                    'end' => $detail->date,
                    'color' => 'black',
                    'extendedProps' => [
                        'backgroundColor' => '#f5a623',
                        'textColor' => 'white'
                    ]
                ];
            }
        }
        
    }

    #[Layout('components.layouts.erp')]
    public function render()
    {
        $salsman = SalesPerson::where('id',$this->id)->first();
        $attendanse = Attendance::where('seller_id', $this->id)
        ->when($this->startDate && $this->endDate, function ($query) {
                $query->whereBetween('created_at', [$this->startDate, $this->endDate]);
            })
        ->paginate(10);
        
        $targets = Target::with('zone')
            ->where('saler_id', $this->id)
             ->when($this->startDate && $this->endDate, function ($query) {
                $query->whereBetween('target_date', [$this->startDate, $this->endDate]);
            })
            ->paginate(10);
            
        return view('livewire.erp.sales.salse-overview-controller')
            ->with([
                'events' => $this->events,
                'attendanse' => $attendanse,
                'targets' => $targets,
                'salsman_fullname' => $salsman->full_name,
            ]);;
    }
    public function tabchange($id)
    {
        $this->tab = $id;
         $this->resetPagination();
        if ($this->tab == 1) {
            $this->dispatch('showcalender');
        }
        if ($this->tab == 4 || $this->tab == 2) {
            $this->dispatch('tabChanged');
        }
    }
    public function getCurrentMonthTotal()
    {
        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;
        return Order::whereMonth('created_at', $currentMonth)
            ->whereYear('created_at', $currentYear)
            ->where('user_id',$this->id)
            ->sum('amount');
    }
    public function getCurrentYearTotal()
    {
        $currentYear = Carbon::now()->year;
        return Order::whereYear('created_at', $currentYear)
        ->where('user_id',$this->id)
        ->sum('amount');
    }

    public function getTodayTotal()
    {
        return Order::whereDate('created_at', Carbon::today())
        ->where('user_id',$this->id)
        ->sum('amount');
    }


    public function exportattendanse(){
        $attendanse = Attendance::where('seller_id', $this->id)
        ->when($this->startDate && $this->endDate, function ($query) {
            $query->whereBetween('created_at', [$this->startDate, $this->endDate]);
        })
        ->with('salse')->get();
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setCellValue('A1', 'Name');
        $sheet->setCellValue('B1', 'Attendense');
        $sheet->setCellValue('C1', 'Arrival Time');

        $row = 2;
        foreach ($attendanse as $salseman) {
            $sheet->setCellValue('A' . $row, $salseman->salse->full_name);
            $sheet->setCellValue('B' . $row, $salseman->status ==  1 ? 'Present' : 'Absent');
            $sheet->setCellValue('C' . $row, $salseman->login_time ?? 'NA');
            $row++;
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'attendanse.xlsx';
        return Response::stream(function () use ($writer) {
            $writer->save('php://output');
        }, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="attendanse.xlsx"',
        ]);
    }

    public function exporttarget(){
        $target = Target::where('saler_id', $this->id)
         ->when($this->startDate && $this->endDate, function ($query) {
            $query->whereBetween('target_date', [$this->startDate, $this->endDate]);
        })
        ->with('salse','zone')->get();
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setCellValue('A1', 'Name');
        $sheet->setCellValue('B1', 'Target');
        $sheet->setCellValue('C1', 'Zone');
        $sheet->setCellValue('D1', 'Target Date');

        $row = 2;
        foreach ($target as $target) {
            $sheet->setCellValue('A' . $row, $target->salse->full_name);
            $sheet->setCellValue('B' . $row, $target->target);
            $sheet->setCellValue('C' . $row, $target->zone->title ?? 'NA');
            $sheet->setCellValue('D' . $row, $target->target_date ?? 'NA');
            $row++;
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'target.xlsx';
        return Response::stream(function () use ($writer) {
            $writer->save('php://output');
        }, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="target.xlsx"',
        ]);
    }
    
    public function resetPagination()
    {
        $this->resetPage();
    }
}