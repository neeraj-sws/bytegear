<div>
    <!-- Success Message -->
    @if (session()->has('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif

    <div class="card mb-3">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="breadcrumb-title" style="border: none;">Claim User List</div>
            <div class="">

            </div>
        </div>
    </div>
    <div class="card">
            <div class="card-body ">
        @if (!empty($userclaims) && $userclaims->count())
                <div class="table-responsive">
                    <table class="table table-bordered data-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>User Name</th>
                                <th> Phone </th>
                                <th>Address</th>
                                <th>Email</th>
                                <th> Gst.No.</th>
                                <th> City</th>
                                <th> State</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($userclaims as $index => $userclaim)
                                <tr>
                                    <td>{{ $userclaims->firstItem() + $index }}</td>
                                    <td>
                                        {{ $userclaim->full_name }}
                                    </td>
                                    <td>{{ $userclaim->phone }}</td>
                                    <td> {{ $userclaim->address }} </td>
                                    <td> {{ $userclaim->email }} </td>
                                    <td> {{ $userclaim->gstNo }} </td>
                                    <td> {{ $userclaim->city }} </td>
                                    <td> {{ $userclaim->city }} </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
                <div class="pagination-wrapper">
                    {{ $userclaims->links() }} <!-- Correct pagination links -->
                </div>
        @else
            <div class="my-2">
                <div class="alert alert-info">No Claim User found!</div>
            </div>
        @endif
            </div>
    </div>
    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</div>
