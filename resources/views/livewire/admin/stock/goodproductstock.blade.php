<div>
    <!-- Success Message -->
    @if (session()->has('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif

    <div class="card mb-3">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="breadcrumb-title" style="border: none;">Good Product Stock</div>
            <div class="">
               
            </div>
        </div>
    </div>
    <div class="card">
            <div class="card-body ">
        @if (!empty($goodProducts) && $goodProducts->count())
                <div class="table-responsive">
                    <table class="table table-bordered data-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Service Center</th>
                                <th>Product </th>
                                <th>Quantity </th>
                                <th>Status </th>
                                <th>Action</th>
                               
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($goodProducts as $index => $goodProduct)
                                <tr>
                                    <td>{{ $goodProducts->firstItem() + $index }}</td>
                                    <td> 
                                        {{ $goodProduct->ServiceCenter->name  }} 
                                    </td>
                                    <td>{{  App\Models\GoodProductChallan::where('good_product_id',$goodProduct->id)->count();  }}</td>
                                    {{-- <td>-</td> --}}
                                    <td>  {{  App\Models\GoodProductChallan::where('good_product_id',$goodProduct->id)->sum('quantity');   }}  </td>
                                    <td>
                                        @if($goodProduct->status == 1)
                                            Intranject
                                        @elseif($goodProduct->status == 0)
                                           Created
                                        @elseif($goodProduct->status == 3)
                                           Canceled
                                        @else
                                            In Stock
                                        @endif

                                    </td>
                                    
                                    <td>
                                        @if ($goodProduct->status == '2')
                                        <span class="text-success btn">In Stock</span>
                                    @elseif ($goodProduct->status == '1')
                                    <a wire:click.prevent="status(2, {{ $goodProduct->id }})" class="btn btn-outline-info px-2"> Accept  </a>
                                    @elseif ($goodProduct->status == '0')
                                    <span class="text-success btn">Intranject</span>
                                    @else
                                        <span class="text-danger">Rejected</span>
                                    @endif
                                    <a href="{{ route('admin.view.good.productstock', [base64_encode($goodProduct->id)]) }}"
                                        class="btn btn-sm p-0"><i class="bx bx-show"></i> <span
                                            class="small"></span></a>
                                    </td>
                                   
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
                <div class="pagination-wrapper">
                    {{ $goodProducts->links() }} <!-- Correct pagination links -->
                </div>
        @else
            <div class="my-2">
                <div class="alert alert-info">No Good Product Stock found!</div>
            </div>
        @endif
            </div>
    </div>
</div>
