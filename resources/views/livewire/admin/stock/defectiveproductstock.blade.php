<div>
    <!-- Success Message -->
    @if (session()->has('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif

    <div class="card mb-3">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="breadcrumb-title" style="border: none;">Defective Product Stock</div>
            <div class="">

            </div>
        </div>
    </div>
    <div class="card">
            <div class="card-body ">
        @if (!empty($defectiveproducts) && $defectiveproducts->count())
                <div class="table-responsive">
                    <table class="table table-bordered data-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Service Center</th>
                                <th>Product </th>
                                <th>Quantity </th>
                                <th> Quantity (without serial no) </th>
                                <th>Status </th>
                                <th>Action</th>

                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($defectiveproducts as $index => $defectiveproduct)
                                <tr>
                                    <td>{{ $defectiveproducts->firstItem() + $index }}</td>
                                    <td>
                                        {{ $defectiveproduct->ServiceCenter->name }}
                                    </td>
                                    <td>{{ App\Models\DefectiveProductChallan::where('good_products_id', $defectiveproduct->id)->count() }}
                                    </td>
                                    {{-- <td>-</td> --}}
                                    <td> {{ App\Models\DefectiveProductChallan::where('good_products_id', $defectiveproduct->id)->sum('quantity') }}
                                    </td>
                                    <td> {{ App\Models\DefectiveProductChallan::where('good_products_id', $defectiveproduct->id)->sum('unknown_serial_qty') }}
                                    </td>
                                    <td>
                                        @if ($defectiveproduct->status == 1)
                                            Intranject
                                        @elseif($defectiveproduct->status == 0)
                                            Created
                                        @elseif($defectiveproduct->status == 3)
                                            Canceled
                                        @else
                                            In Stock
                                        @endif

                                    </td>

                                    <td>
                                        @if ($defectiveproduct->status == '2')
                                            <span class="text-success btn">In Stock</span>
                                        @elseif ($defectiveproduct->status == '1')
                                            <a wire:click.prevent="status(2, {{ $defectiveproduct->id }})"
                                                class="btn btn-outline-info px-2"> Accept </a>
                                        @elseif ($defectiveproduct->status == '0')
                                            <span class="text-success btn">Intranject</span>
                                        @else
                                            <span class="text-danger">Rejected</span>
                                        @endif
                                        <a href="{{ route('admin.view.defective.productstock', [base64_encode($defectiveproduct->id)]) }}"
                                            class="btn btn-sm p-0"><i class="bx bx-show"></i> <span
                                                class="small"></span></a>
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
                <div class="pagination-wrapper">
                    {{ $defectiveproducts->links() }} <!-- Correct pagination links -->
                </div>
        @else
            <div class="my-2">
                <div class="alert alert-info">No Defective Product Stock found!</div>
            </div>
        @endif
            </div>
    </div>
</div>
