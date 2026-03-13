<div>
    <!-- Success Message -->
   

    <div class="card">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="breadcrumb-title pe-2" style="border: none;"><i class="bx bx-user-check"></i> Claim User List</div>
            <div class="pe-3">

            </div>
        </div>
    </div>
    <div class="card mt-4">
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
                                        
                                     <a href="{{route('erp.claim_user_detail',['id' => $userclaim->id ])}}">
                                        {{ $userclaim->full_name }}
                                     </a>
                                         
                                    </td>
                                    <td>{{ $userclaim->phone }}</td>
                                    <td> {{ $userclaim->address }} </td>
                                    <td> {{ $userclaim->email }} </td>
                                    <td> {{ $userclaim->gstNo }} </td>
                                    <td> {{ $userclaim->cityName->city_name }} </td>
                                    <td> {{ $userclaim->stateName->state_title ?? 'NA' }} </td>
                                   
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
