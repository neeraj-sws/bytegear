<div>
    <!-- Success Message -->
    @if (session()->has('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif

    <div class="card mb-3">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="breadcrumb-title" style="border: none;">Stock Report</div>
            <div class="">
               
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body ">
            @if (!empty($scproducts) && $scproducts->count())
                    <div class="table-responsive">
                        <table class="table table-bordered data-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>State</th>
                                    <th>City </th>
                                    <th>Plant Code </th>
                                    <th>Plant Name </th>
                                    <th>Store Name </th>
                                    <th>Item Code </th>
                                    <th>Material Name </th>
                                    <th>Grade  </th>
                                    <th>Day </th>
                                    <th>Total qty </th>
                                    <th>Plant Type </th>
                                   
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($scproducts as $index => $scproduct)
                                    <tr>
                                        <td>{{ $scproducts->firstItem() + $index }}</td>
                                        <td> 
                                            {{ $scproduct->user?->State->name ?? ''  }} 
                                        </td>
                                        <td>{{ $scproduct->user?->City->name ?? ''; }}</td>
                                        {{-- <td>-</td> --}}
                                        <td>  {{ $scproduct->user?->plant_code; }}  </td>
                                        <td>{{ $scproduct->user?->name ?? ''; }}</td>
                                        <td>{{  $scproduct->plant; }}</td>
                                        <td>{{  $scproduct->product?->item_code; }}</td>
                                        <td>{{  $scproduct->product?->product_name; }}</td>
                                        <td>{{  $scproduct->user->name ?? ''; }}</td>
                                        <td>{{  $scproduct->user->name ?? ''; }}</td>
                                        <td>{{  $scproduct->quantity ?? 0; }}</td>
                                        <td>{{  $scproduct->user->name ?? ''; }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
    
                    </div>
                    <div class="pagination-wrapper">
                        {{ $scproducts->links() }} <!-- Correct pagination links -->
                    </div>
            @else
                <div class="my-2">
                    <div class="alert alert-info">No Stock Reports found!</div>
                </div>
            @endif
        </div>
    </div>
</div>
