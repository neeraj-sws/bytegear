<div>
    <!-- Success Message -->
    @if (session()->has('message'))
    <div class="alert alert-success">{{ session('message') }}</div>
    @endif

    <div class="card">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="breadcrumb-title pe-2" style="border: none;"><i class="bx bx-box"></i> Complaint</div>
        </div>
    </div>
    <div class="card mt-4">
        <div class="card-body ">
            <div class="table-responsive">
                <table class="table table-bordered data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Complaint Code</th>
                            <th>Service Center</th>
                            <th>In Warranty</th>
                            <th>JobSheet Date </th>
                            <th>Name</th>
                            <th>Mobile</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $index => $item)
                        <tr>
                            <td>{{ $items->firstItem() + $index }}</td>
                            <td>{{ $item->complain_code }}</td>
                            <!-- <td>{{ $item->service_center_id }}</td> -->
                            <td>{{ ucfirst($item->User ? $item->User->full_name : 'NA') }} </td>
                            <td>{{ $item->inWarranty }}</td>
                            <td>{{ $item->jobSheetDate }}</td>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->mobile }}</td>
                            <td>
                                @if($item->status == '1')
                                <span class="badge bg-success">Completed</span>
                                @elseif($item->status == '0')
                                <span class="badge bg-warning">Pending</span>

                                @else
                                <span class="badge bg-danger">Return Without Repair (RWR)</span>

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