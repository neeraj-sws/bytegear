<div>
    <!-- Success Message -->
    @if (session()->has('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif

    <div class="card mb-3">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="breadcrumb-title" style="border: none;">Claim List</div>
            <div class="">
               
            </div>
        </div>
    </div>
    <div class="card">
            <div class="card-body ">
        @if (!empty($claims) && $claims->count())
                <div class="table-responsive">
                    <table class="table table-bordered data-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Purchase Date</th>
                                <th>Claim Type</th>
                                <th>Code</th>
                                <th>Distributor Name</th>
                                <th>Invoice No.</th>
                                <th>Freight Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($claims as $index => $claim)
                                <tr>
                                    <td>{{ $claims->firstItem() + $index }}</td>
                                    <td> 
                                        {{$claim->purchase_date}} 
                                    </td>
                                    <td>{{$claim->scheme ? $claim->scheme->heading : 'Freight-User'}}</td>
                                    <td>  {{$claim->code}}  </td>
                                    <td>{{ !empty($claim->distributor)?  $claim->distributor->full_name : 'NA' }}</td>
                                    <td>{{ $claim->invoice_no}}</td>
                                    <td>{{ $claim->freight_amount}}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
                <div class="pagination-wrapper">
                    {{ $claims->links() }} <!-- Correct pagination links -->
                </div>
        @else
            <div class="my-2">
                <div class="alert alert-info">No Receipts found!</div>
            </div>
        @endif
            </div>
    </div>



    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</div>
