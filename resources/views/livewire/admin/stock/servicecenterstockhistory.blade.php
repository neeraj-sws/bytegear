<div>
    <!-- Success Message -->
    @if (session()->has('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif

    <div class="card mb-3">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="breadcrumb-title" style="border: none;">Service Center Stock History List</div>
            <div class="">
               
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body ">
            @if (!empty($serviceCenterStocks) && $serviceCenterStocks->count())
                    <div class="table-responsive">
                        <table class="table table-bordered data-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Product</th>
                                    <th>Stock </th>
                                    {{-- <th>Stock (without serial no)</th> --}}
                                    <th> Status</th>
                                    <th>Service Center</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($serviceCenterStocks as $index => $serviceCenterStock)
                                    <tr>
                                        <td>{{ $serviceCenterStocks->firstItem() + $index }}</td>
                                        <td> 
                                            {{$serviceCenterStock->product?->product_name}} 
                                        </td>
                                        <td>{{ $serviceCenterStock->stock}}</td>
                                        {{-- <td>-</td> --}}
                                        <td>  {{ $serviceCenterStock->status }}  </td>
                                        <td>{{ $serviceCenterStocks->serviceCenter->name ?? '' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
    
                    </div>
                    <div class="pagination-wrapper">
                        {{ $serviceCenterStocks->links() }} <!-- Correct pagination links -->
                    </div>
            @else
                <div class="my-2">
                    <div class="alert alert-info">No Service Center Stock History found!</div>
                </div>
            @endif
        </div>
    </div>
</div>
