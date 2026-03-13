<div>
    <!-- Success Message -->
    @if (session()->has('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif

    <div class="card mb-3">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="breadcrumb-title" style="border: none;">Stocks List</div>
            <div class="">
               
            </div>
        </div>
    </div>
    <div class="card">
            <div class="card-body ">
        @if (!empty($sericeCenterStocks) && $sericeCenterStocks->count())
                <div class="table-responsive">
                    <table class="table table-bordered data-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Product</th>
                                <th>Stock </th>
                                {{-- <th>Stock (without serial no)</th> --}}
                                <th> Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($sericeCenterStocks as $index => $sericeCenterStock)
                                <tr>
                                    <td>{{ $sericeCenterStocks->firstItem() + $index }}</td>
                                    <td> 
                                        {{$sericeCenterStock?->product?->product_name}} 
                                    </td>
                                    <td>{{ $sericeCenterStock->stock}}</td>
                                    {{-- <td>-</td> --}}
                                    <td>  {{ $sericeCenterStock->status }}  </td>
                                    <td>{{ $sericeCenterStock->created_at }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
                <div class="pagination-wrapper">
                    {{ $sericeCenterStocks->links() }} <!-- Correct pagination links -->
                </div>
        @else
            <div class="my-2">
                <div class="alert alert-info">No Stock History found!</div>
            </div>
        @endif
            </div>
    </div>
</div>
