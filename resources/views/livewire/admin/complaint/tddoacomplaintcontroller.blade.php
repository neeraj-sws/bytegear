<div>
    <!-- Success Message -->
    @if (session()->has('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif

    <div class="card mb-3">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="breadcrumb-title" style="border: none;">Td/Doa Complaint List</div>
            <div class="">
                
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body ">
            @if (!empty($complaints) && $complaints->count())
                    <div class="table-responsive">
                        <table class="table table-bordered data-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Complaint Code</th>
                                    <th>Service Center</th>
                                    <th>In Warranty</th>
                                    <th> JobSheet Date</th>
                                    <th>Name</th>
                                    <th>Mobile</th>
                                    <th>Video </th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($complaints as $index => $complaint)
                                    <tr>
                                        <td>{{ $complaints->firstItem() + $index }}</td>
                                        <td>
                                            {{ $complaint->complain_code }}
                                        </td>
                                        <td>{{ ucfirst($complaint->User?->name) }}</td>
                                        <td> {{ ucfirst($complaint->inWarranty) }} </td>
                                        <td>{{ $complaint->jobSheetDate }}</td>
                                        <td>{{ $complaint->name }}</td>
                                        <td>{{ $complaint->mobile }}</td>
                                        <td>-</td>
                                        <td>
                                            @if ($complaint->status == '1')
                                                <p class="badge bg-success text-white">Completed</p>
                                            @elseif($complaint->status == '0')
                                                <p class="badge bg-warning text-white">Pending</p>
                                            @else
                                                <p class="badge bg-danger text-white>Return Without Repair (RWR)</p>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
    
                    </div>
                    <div class="pagination-wrapper">
                        {{ $complaints->links() }} <!-- Correct pagination links -->
                    </div>
            @else
                <div class="my-2">
                    <div class="alert alert-info">No Td/Doa Complain found!</div>
                </div>
            @endif
        </div>
    </div>
</div>
