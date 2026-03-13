<div>
    <!-- Success Message -->
    @if (session()->has('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif
    @if (session()->has('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    
    <!-- Scheme List -->
    <div class="card">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div class="breadcrumb-title pe-2">Distributor List</div>
            <div class="pe-3">
                <a href="{{ route('admin.add.distributor',0) }}"  class="btn btn-primary radius-30 mt-2 mt-lg-0"><i class="bx bxs-plus-square"></i>Add</a>
            </div>
        </div>
    </div>

    <div class="card mt-4">
        @if (!empty($distributors) && $distributors->count())
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>S.No.</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone Number</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($distributors as $index => $distributor)
                                <tr>
                                    <td>{{ $distributors->firstItem() + $index }}</td>
                                    <td>{{ $distributor->full_name }}</td>
                                    <td>{{ $distributor->email }}</td>
                                    <td>{{ $distributor->phone }}</td>
                                    <td>
                                        <div class="form-check form-switch">
                                            <input  class="form-check-input"  type="checkbox"  wire:change="toggleStatus({{ $distributor->id }}, {{ $distributor->status == 1 ? 0 : 1 }})"   {{ $distributor->status == 1 ? 'checked' : '' }}>
                                        </div>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.add.distributor',[1,'id' => base64_encode($distributor->id)]) }}"  class="btn btn-primary btn-sm mt-2 mt-lg-0">Edit</a>
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="pagination-wrapper">
                        {{ $distributors->links() }}
                    </div>
                </div>
            </div>
        @else
            <div class="my-2">
                <div class="alert alert-info">No Distributor found!</div>
            </div>
        @endif
    </div>
</div>
