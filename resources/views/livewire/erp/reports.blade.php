<div>
    <!-- Success Message -->
    @if (session()->has('message'))
    <div class="alert alert-success">{{ session('message') }}</div>
    @endif
      <div wire:loading class="global-loader">
        <div class="custom-loader"></div>
    </div>
    <div class="card">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div class="breadcrumb-title pe-2" style="border: none;"><i class="bx bx-chart"></i> Reports</div>
        </div>
    </div>
    <div class="card mt-4">
        <div class="card-body">
            <div class="breadcrumb-title pb-4 d-flex align-items-center" style="border: none;"><i class="bx bx-chart"></i> Customer Orders Items</div>
            <div class="row ">
            <div class="col-9">
                <div class="mb-0">
    <label class="form-label">Select Date Range</label>
    <input class="form-control form-control-solid" placeholder="Pick Dates" id="kt_daterangepicker_1"/>
</div>

            </div>
            <div class="col-xl-3  col-sm-12 text-right mt-4">
                 <a wire:click='customerexport' class="btn btn-primary radius-20 mt-2 mt-lg-0"><i
                        class="lni lni-exit-down"></i> Export</a>
             </div>
            </div>
            
        </div>
    </div>


        <div class="card mt-4">
        <div class="card-body">
            <div class="breadcrumb-title pb-4 d-flex align-items-center" style="border: none;"><i class="bx bx-chart"></i> Orders</div>
            <div class="row ">
            <div class="col-9">
                <div class="mb-0">
    <label class="form-label">Select Date Range</label>
    <input class="form-control form-control-solid" placeholder="Pick Dates" id="kt_daterangepicker_2"/>
</div>

            </div>
            <div class="col-xl-3  col-sm-12 text-right mt-4">
                 <a wire:click='orderexport' class="btn btn-primary radius-20 mt-2 mt-lg-0"><i
                        class="lni lni-exit-down"></i> Export</a>
             </div>
            </div>
            
        </div>
    </div>

</div>
@section('footerscript')
<link href="assets/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css"/>
<script src="assets/plugins/global/plugins.bundle.js"></script>

<script>
document.addEventListener('livewire:init', function () {
    $("#kt_daterangepicker_1").daterangepicker({
        locale: {
            cancelLabel: 'Clear',
        },
        ranges: {
            'Today': [moment(), moment()],
            'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
            'Last 7 Days': [moment().subtract(6, 'days'), moment()],
            'Last 30 Days': [moment().subtract(29, 'days'), moment()],
            'This Month': [moment().startOf('month'), moment().endOf('month')],
            'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')],
        },
    });

    $("#kt_daterangepicker_2").daterangepicker({
        locale: {
            cancelLabel: 'Clear',
        },
        ranges: {
            'Today': [moment(), moment()],
            'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
            'Last 7 Days': [moment().subtract(6, 'days'), moment()],
            'Last 30 Days': [moment().subtract(29, 'days'), moment()],
            'This Month': [moment().startOf('month'), moment().endOf('month')],
            'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')],
        },
    });

    $('#kt_daterangepicker_1').on('apply.daterangepicker', function(ev, picker) {
        let startDate = picker.startDate.format('YYYY-MM-DD');
        let endDate = picker.endDate.format('YYYY-MM-DD');
        
        @this.set('startDate', startDate);
        @this.set('endDate', endDate);
    });

    $('#kt_daterangepicker_2').on('apply.daterangepicker', function(ev, picker) {
        let startDate = picker.startDate.format('YYYY-MM-DD');
        let endDate = picker.endDate.format('YYYY-MM-DD');
        
        @this.set('ordstartDate', startDate);
        @this.set('ordendDate', endDate);
    });

    $('#kt_daterangepicker_1').on('cancel.daterangepicker', function(ev, picker) {
        @this.set('startDate', null);
        @this.set('endDate', null);
    });

    $('#kt_daterangepicker_2').on('cancel.daterangepicker', function(ev, picker) {
        @this.set('ordstartDate', null);
        @this.set('ordendDate', null);
    });
});
</script>
@endsection
