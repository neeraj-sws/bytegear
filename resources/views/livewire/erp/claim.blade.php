<div>
    <!-- Success Message -->
     <div wire:loading class="global-loader">
        <div class="custom-loader"></div>
    </div>

    <div class="card">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="breadcrumb-title pe-2" style="border: none;"><i class="bx bx-clipboard"></i> Claim List</div>
            <div class="">
                 @if(getRoleAccessRoute(['route' => 'erp.claim.create']))
                <a href="{{route('erp.claim_add')}}" class="btn btn-primary radius-30"><i
                    class="bx bxs-plus-square"></i>Add </a>
                    @endif
            </div>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-body">
           <div class="row">
              <div class="col-md-3 col-sm-4 mb-2">
              
                  <select id='distributor_id' class="form-select" name="" wire:model.live='distributor_id'>
                      <option value=''>Select Distributor</option>
                      @foreach ($distributer as $index => $distributer )
                         <option value="{{ $index }}" {{ $index == $distributor_id ? 'selected' : '' }}>{{ $distributer }}</option>
                      @endforeach
                    </select>
              </div>
              <div class="col-md-3 col-sm-4 mb-2">
                  <select id='user_id' class="form-select" name="" wire:model.live='user_id'>
                      <option value=''>User Name</option>
                      @foreach ($user as $index => $user )
                         <option value="{{ $index }}" {{ $index == $user_id ? 'selected' : '' }}>{{ $user }}</option>
                      @endforeach
                    </select>
              </div>
              <div class="col-md-6 col-sm-4 text-sm-end">
                  <a wire:click='clear' class="mr-2 btn btn-info  text-white">Clear</a>
              </div>
           </div>
        </div>
    </div>

    <div class="card mt-4">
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
                             @if(getRoleAccessRoute(['route' => 'erp.claim.edit']))
                                <tr wire:click='detail({{$claim->id}})'>
                            @else
                            <tr>
                            @endif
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
</div>

@section('footerscript')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('livewire:init', () => {
        $('#user_id').select2({placeholder: "Select User Name"}).on('change', function () {
            @this.set('user_id', $(this).val());
        });

        $('#distributor_id').select2({ placeholder: "Select Distributer Name"}).on('change', function () {
            @this.set('distributor_id', $(this).val());
        });

        Livewire.hook('morphed', (message, component) => {
            $('#user_id').select2({placeholder: "Select User Name"});
            $('#distributor_id').select2({ placeholder: "Select Distributer Name"});
        });
    });
</script>
@endsection