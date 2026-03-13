<div>
    <!-- Success Message -->
    @if (session()->has('message'))
    <div class="alert alert-success">{{ session('message') }}</div>
    @endif

    <div class="card mb-3">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div class="breadcrumb-title pe-2" style="border: none;"><i class="bx bx-buildings"></i> Import Log</div>
        </div>
    </div>
    <div class="card">
        <div class="card-body ">
            <div class="table-responsive">
                <table class="table table-bordered data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Code</th>
                            <th>Party Name</th>
                            <th>Cdc/Pdc </th>
                            <th>Invoice Date</th>
                            <th>Invoice No.</th>
                            <th>Due Days</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $index => $item)
                        <tr>
                            <td>{{ $items?->firstItem() + $index }}</td>
                            <td>{{ $item?->CampionName ? $item?->CampionName?->title : 'NA' }}</td>
                            <td>{{ $item?->code }}</td>
                            <td>{{ ucfirst($item?->CampionTitle?->CampionParty ? $item?->CampionTitle?->CampionParty?->party_name : 'NA') }} </td>
                            <td>{{ $item?->CampionTitle ? $item?->CampionTitle?->cdc_pdc : 'NA' }}</td>
                            <td>{{ $item?->CampionTitle ? $item?->CampionTitle?->invoice_date : 'NA' }}</td>
                            <td>{{ $item?->CampionTitle ? $item?->CampionTitle?->invoice_no : 'NA' }}</td>
                            <td>{{ $item?->CampionTitle ? $item?->CampionTitle?->due_days : 'NA' }}</td>
                            <td>{{ $item?->CampionTitle ? $item?->CampionTitle?->amount : 'NA' }}</td>
                            <td>
                                @if($item->status == '1')
                                <span class="badge bg-success">Success</span>

                                @else
                                <span class="badge bg-danger">Pending</span>
                                @endif
                            </td>

                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>