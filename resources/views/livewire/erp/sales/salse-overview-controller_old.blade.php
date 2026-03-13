<div>

         <div class="card mb-3">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="breadcrumb-title" style="border: none;"><i class="bx bx-receipt"></i> {{$salsman_fullname}}</div>
             <div class="text-sm-end">
                  <a href="{{route('erp.sales_person')}}"  class="btn btn-primary btn-sm"><i class="bx bx-arrow-back"></i> Back</a>
              </div>
        </div>

    </div>


     <div>
     <ul class="nav nav-tabs nav-justified apexnavtab" role="tablist">
            <li class="nav-item" role="presentation">
                <a wire:click="tabchange(1)"
                    class="nav-link @if ($tab == 1) active text-white font-weight-bold bg-dark @endif"
                    id="justified-tab-0" data-bs-toggle="tab" href="#justified-tabpanel-0" role="tab"
                    aria-controls="justified-tabpanel-0" aria-selected="true">Summary</a>
            </li>
            <li class="nav-item" role="presentation">
                <a wire:click="tabchange(2)"
                    class="nav-link @if ($tab == 2) active text-white font-weight-bold bg-dark @endif"
                    id="justified-tab-1" data-bs-toggle="tab" href="#justified-tabpanel-1" role="tab"
                    aria-controls="justified-tabpanel-1" aria-selected="false">Attendance</a>
            </li>
            <li class="nav-item" role="presentation">
                <a wire:click="tabchange(3)"
                    class="nav-link @if ($tab == 3) active text-white font-weight-bold bg-dark @endif"
                    id="justified-tab-2" data-bs-toggle="tab" href="#justified-tabpanel-2" role="tab"
                    aria-controls="justified-tabpanel-2" aria-selected="false">Targets</a>
            </li>
            <li class="nav-item" role="presentation">
                <a wire:click="tabchange(4)"
                    class="nav-link @if ($tab == 4) active text-white font-weight-bold bg-dark @endif"
                    id="justified-tab-2" data-bs-toggle="tab" href="#justified-tabpanel-2" role="tab"
                    aria-controls="justified-tabpanel-2" aria-selected="false">Total Sales</a>
            </li>
        </ul>
     </div>


    @if ($tab == 1)
    <div id="calendar" class='card mt-4 p-4'></div>
        @endif

@if ($tab == 2)
         

            <div class="card mb-3">

         @if(!empty($attendanse) && $attendanse->count())
        <div class="card-body ">
            <div class="table-responsive">
                <table class="table table-bordered data-table mb-0">
                    <thead>
                        <tr>
                             <th>#</th>
                            <th>Attendance</th>
                            <th>Arrival Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($attendanse as $index => $item)
                            <tr>
                                <td>{{$index+1 }}</td>
                                <td style="background: {!! $item->status == 1 ? '#7cad00' : '#d43132' !!};" class="text-white text-uppercase">
    {{ $item->status == 1 ? 'Present' : 'Absent' }}
</td>
                                <td>{{ $item->login_time }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
               <div class='text-sm-end my-3 me-sm-4'>
                    <a wire:click='exporttarget' class="btn btn-primary radius-30"
                        style='width:120px;'>Export</a>
                </div>
                <div class="pagination-wrapper">
                    {{ $attendanse->links() }}
                </div>
         @else
            <div class="my-2">
                <div class="alert alert-info">No Attendense found!</div>
            </div>
        @endif
    </div>
 @endif

 @if ($tab == 3)
            <div class="card mb-3">
         @if(!empty($targets) && $targets->count())
        <div class="card-body ">
            <div class="table-responsive">
                <table class="table table-bordered data-table mb-0">
                    <thead>
                        <tr>
                             <th>#</th>
                            <th>Target</th>
                            <th>zone</th>
                            <th>Target Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($targets as $index => $item)
                            <tr>
                                <td>{{$index+1 }}</td>
                                <td >₹{{ $item->target}}</td>
                                <td>{{ $item->zone->title }}</td>
                                <td>{{ $item->target_date }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
          <div class='text-sm-end my-3 me-sm-4'>
                    <a wire:click='exporttarget' class="btn btn-primary radius-30"
                        style='width:120px;'>Export</a>
                </div>
                <div class="pagination-wrapper">
                    {{ $targets->links() }}
                </div>
        </div>
         @else
            <div class="my-2">
                <div class="alert alert-info">No Targets found!</div>
            </div>
        @endif
    </div>
 @endif


  @if ($tab == 4)
        <div class='card mt-4'>
        <div class='card-body'>
            <div id="chart" class='d-flex align-items-center justify-content-center' ></div>

            <div class='d-flex justify-content-around flex-wrap apexcharth5'>
           <div class='d-flex align-items-center justify-content-center border border-danger rounded-circle apexroundwh'>
           <div class='p--4'>
            <h5>YTD SALES</h5>
            <h5>₹{{$ytdSalse}} Rs</h5>
         </div>
         </div>
         <div class='d-flex align-items-center justify-content-center border border-danger rounded-circle apexroundwh'>
         <div class='p--4'>
            <h5>MTD SALES</h5>
            <h5>₹{{$mtdSalse}} Rs</h5>
         </div>
         </div>
         <div class='d-flex align-items-center justify-content-center border border-danger rounded-circle apexroundwh'>
         <div class='p--4'>
            <h5>TOD SALES</h5>
            <h5>₹{{$todaySalse}} Rs</h5>
         </div>
         </div>
         </div>
      
        </div>
        </div>
  @endif


</div>

@section('footerscript')
<link href="{{ asset('assets/plugins/fullcalendar/css/main.css') }}" rel="stylesheet" />
    <script src="{{ asset('assets/plugins/fullcalendar/js/main.js') }}"></script>
        <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
 document.addEventListener('livewire:init', function () {

        function renderCalendar() {
            let calendarEl = document.getElementById('calendar');
             let today = new Date();
            let firstDayOfMonth = new Date(today.getFullYear(), today.getMonth(), 1);
            let firstDay = firstDayOfMonth.getDay();

            if (!calendarEl) return;

            let calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: window.innerWidth < 768 ? 'listMonth' : 'dayGridMonth', // Switch view for mobile
                events: @json($events),
                showNonCurrentDates: false,
                fixedWeekCount: false,
                firstDay: firstDay,
                dateClick: function (info) {
                    alert('Clicked date: ' + info.dateStr);
                },
                eventClick: function (info) {
                    alert('Event: ' + info.event.title);
                },
                eventDidMount: function(info) {
                    if (info.event.extendedProps.backgroundColor) {
                        info.el.style.backgroundColor = info.event.extendedProps.backgroundColor;
                    }
                    if (info.event.extendedProps.textColor) {
                        info.el.style.color = info.event.extendedProps.textColor;
                    }
                },
                dayCellDidMount: function (info) {
                    const events = @json($events); 
                    const dateStr = FullCalendar.formatDate(info.date, { year: 'numeric', month: '2-digit', day: '2-digit' });
                    const event = events.find(event => 
                        FullCalendar.formatDate(new Date(event.start), { year: 'numeric', month: '2-digit', day: '2-digit' }) === dateStr
                    );
                    if (event && event.extendedProps.backgroundColor) {
                        info.el.style.backgroundColor = event.extendedProps.backgroundColor;
                    }
                }
            });

            calendar.render();

            // Resize handling
            window.addEventListener('resize', () => {
                let newView = window.innerWidth < 768 ? 'listMonth' : 'dayGridMonth';
                if (calendar.view.type !== newView) {
                    calendar.changeView(newView);
                }
            });
        }

        renderCalendar();

        Livewire.on('showcalender', () => {
            setTimeout(renderCalendar, 100);
        });

        function renderChart() {
            let ytd = {{$ytdSalse}};
            let mtd = {{$mtdSalse}};
            let today = {{$todaySalse}};

            let options = {
                chart: {
                    width: window.innerWidth < 768 ? '100%' : 580,
                    type: 'pie',
                },
                series: [ytd, mtd, today],  
                labels: ['YTD SALES', 'MTD SALES', 'TOD SALES'],
                responsive: [
                    {
                        breakpoint: 768,
                        options: {
                            chart: { width: '100%' },
                        }
                    }
                ],
                colors: ['#F44336', '#E91E63']
            };

            let chartElement = document.querySelector("#chart");
            if (chartElement) {
                chartElement.innerHTML = ""; // Prevents duplicate rendering
                let chart = new ApexCharts(chartElement, options);
                chart.render();
            }
        }

        renderChart();

        Livewire.on('tabChanged', () => {
            setTimeout(renderChart, 100);
        });

    });
</script>
@endsection