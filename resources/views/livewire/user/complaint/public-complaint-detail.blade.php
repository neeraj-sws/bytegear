<div>
    <div class="container">
        @if (session()->has('message'))
            <div class="alert alert-success">{{ session('message') }}</div>
        @endif
        <!-- Add/Edit Modal -->
        <div class="card shadow-none border radius-7">
            <div class="card-body">
                <div class="d-flex align-items-top justify-content-between flex-wrap">
                    <div class="d-flex align-items-center mb-2">
                        <div
                            class="avatar avatar-xxl avatar-rounded border bg-light-primary text-primary border-primary me-3 flex-shrink-0">
                            <h6 class="mb-0 text-primary">
                                {{ substr(strtoupper($complaints?->Customer?->full_name), 0, 2) }}
                            </h6>
                        </div>
                        <div>
                            <h5 class="mb-1">{{ ucwords($complaints?->Customer?->full_name) }}</h5>
                            @if ($complaints?->Customer?->phone)
                                <p class="mb-1"><i
                                        class="lni lni-phone me-1"></i>{{ ucwords($complaints?->Customer?->phone) }}</p>
                            @endif
                            @if ($complaints?->Customer?->email)
                                <p class="mb-0"><i
                                        class="lni lni-envelope me-1"></i>{{ ucwords($complaints?->Customer?->email) }}
                                </p>
                            @endif
                            <p class="mb-0"><i
                                    class="bx bx-map-alt me-1"></i>{{ ucwords($complaints?->Customer?->cityName?->city_name) }}
                                @if (!empty($complaints?->Customer?->stateName?->state_title))
                                    , {{ ucwords($complaints->Customer->stateName->state_title) }}
                                @endif
                            </p>
                        </div>
                    </div>
                    <div class="d-flex  flex-row align-items-end justify-content-between gap-3">
                         <div class="text-end">
                            <a href="{{ route('create-public.pdf', $complaints->complain_code) }}"
                                class="btn btn-outline-primary btn-sm my-2"><i class="lni lni-download mx-auto"
                                    style="font-size:13px;"></i> Complaint Receipt
                            </a>
                        </div>
                        @if (!empty($complaints->invoiceFile))
                            <div class="">
                                <a href="{{ asset($complaints?->invoiceFile?->file) }}" download target="_blank"
                                    class="btn btn-outline-primary btn-sm my-2"><i class="lni lni-download mx-auto"
                                        style="font-size:13px;"></i> Download Invoice
                                </a>
                            </div>
                        @endif
                        @if (!empty($complaints->docFile))
                            <div class="">
                                <a href="{{ asset($complaints?->docFile?->file) }}" download target="_blank"
                                    class="btn btn-outline-primary btn-sm my-2"><i class="lni lni-download mx-auto"
                                        style="font-size:13px;"></i> Download Attachment
                                </a>
                            </div>
                        @endif  
                       
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-4">
                <div class="card shadow-none border radius-7">
                    <div class="card-body">
                        <h6 class="mb-3 fw-semibold d-flex align-items-center justify-content-between">Complaint Details
                        </h6>
                        <div class="border-bottom mb-3 pb-2">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <p class="mb-0 text-secondary">Complaint No.</p>
                                <p class="mb-0 text-dark">
                                    <b>{{ $complaints->complain_code }}</b>
                                </p>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <p class="mb-0 text-secondary">Date</p>
                                <p class="mb-0 text-dark">
                                    @if ($complaints->jobSheetDate)
                                        {{ \Carbon\Carbon::parse($complaints->created_at)->format('d M Y h:i A') }}
                                    @else
                                        N/A
                                    @endif
                                </p>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <p class="mb-0 text-secondary">Last Updated Date</p>
                                <p class="mb-0 text-dark">
                                    @if ($complaints->updated_at)
                                        {{ \Carbon\Carbon::parse($complaints->updated_at)->format('d M Y h:i A') }}
                                    @else
                                        N/A
                                    @endif
                                </p>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <p class="mb-0 text-secondary">In Warranty</p>
                                <p class="mb-0 text-dark">
                                    {{ $complaints->inWarranty }}
                                </p>
                            </div>
                              <div class="d-flex align-items-center justify-content-between mb-2">
                                <p class="mb-0 text-secondary">Current Status</p>
                                <p class="mb-0 text-dark">
                                    @if ($complaints->status == 3)
                                        <span
                                            class=" badge  @if ($complaints->status == 3) dispatchOrder  text-white @endif">
                                            Credit Note </span>
                                    @elseif($complaints->status == 1)
                                        <span
                                            class="badge bg-cyan @if ($complaints->status == 1) deliverOrder  text-white @endif">
                                            Replacement</span>
                                    @elseif($complaints->status == 2)
                                        <span
                                            class="badge @if ($complaints->status == 2) cancelOrder  text-white @endif">
                                            Return Without Repair (RWR)</span>
                                    @elseif($complaints->status == 0)
                                        <span
                                            class="badge  bg-indigo @if ($complaints->status == 0) holdOrder  text-white @endif">
                                            Received</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                        <h6 class="mb-3 fw-semibold">Product Details</h6>
                        <div class="border-bottom mb-3 pb-2">
                            <div class="d-flex flex-wrap align-items-center justify-content-between mb-2">
                                <p class="mb-0 text-secondary">Product</p>
                                <p class="mb-0 text-dark"> {{ $complaints->ProductDetails->product_name }}</p>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <p class="mb-0 text-secondary">Model Number</p>
                                <p class="mb-0 text-dark">
                                    {{ $complaints->modelNumber }}
                                </p>
                            </div>
                            @if (!empty($complaints->hsmNumber))
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <p class="mb-0 text-secondary">HSN Number</p>
                                    <p class="mb-0 text-dark">
                                        {{ $complaints->hsmNumber }}
                                    </p>
                                </div>
                            @endif
                        </div>
                        <h6 class="mb-3 fw-semibold">Invoice Details</h6>
                        <div class="border-bottom mb-3 pb-2">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <p class="mb-0 text-secondary">Invoice No</p>
                                <p class="mb-0 text-dark"> {{ $complaints->invoiceNo }}</p>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <p class="mb-0 text-secondary">Invoice Date</p>
                                <p class="mb-0 text-dark">
                                    {{ \Carbon\Carbon::parse($complaints->invoiceDate)->format('d M Y') }}
                                </p>
                            </div>
                            {{-- @if (!empty($complaints->invoiceFile))
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <p class="mb-0 text-secondary">Uploaded Invoice</p>
                                    <p class="mb-0 text-dark">
                                        <a href="{{ asset($complaints?->invoiceFile?->file) }}" download
                                            target="_blank" class="text-primary fw-bold">Download Invoice </a>
                                    </p>
                                </div>
                            @endif --}}
                        </div>
                        <h6 class="mb-3 fw-semibold">Receiving Details</h6>
                        <div class="border-bottom mb-3 pb-2">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <p class="mb-0 text-secondary">Receive Type</p>
                                <p class="mb-0 text-dark"> {{ ucwords($complaints->receiveType) }}</p>
                            </div>
                            @if ($complaints->receiveType == 'walkin')
                                @if ($complaints?->walkinname)
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <p class="mb-0 text-secondary"> Name</p>
                                        <p class="mb-0 text-dark">
                                            {{ $complaints?->walkinname }}
                                        </p>
                                    </div>
                                @endif
                                @if ($complaints?->walkinnumber)
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <p class="mb-0 text-secondary"> Mobile No.</p>
                                        <p class="mb-0 text-dark">
                                            {{ $complaints?->walkinnumber }}
                                        </p>
                                    </div>
                                @endif
                            @else
                                @if ($complaints?->courierName)
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <p class="mb-0 text-secondary">Courier/ Transporter Name</p>
                                        <p class="mb-0 text-dark">
                                            {{ $complaints?->courierName }}
                                        </p>
                                    </div>
                                @endif
                                @if ($complaints?->docketNumber)
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <p class="mb-0 text-secondary">Docket Number</p>
                                        <p class="mb-0 text-dark">
                                            {{ $complaints?->docketNumber }}
                                        </p>
                                    </div>
                                @endif
                            @endif


                        </div>
                        @if ($complaints->remark)
                            <h6 class="mb-3 fw-semibold">Remark</h6>
                            <div class="pb-2">
                                <div class="align-items-center justify-content-between mb-2">
                                    <p class="mb-0 text-dark">
                                        {{ $complaints->remark }}
                                    </p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
                @if (in_array($complaints->status, [1, 2]))

                    @if ($complaints->delivery_receiveType == 'walkin')
                        <div class="card shadow-none border radius-7">
                            <div class="card-body">
                                <h6 class="mb-3 fw-semibold">Dispatch Details</h6>
                                <div class="pb-2">
                                    @if (!empty($complaints->tranjectId))
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <p class="mb-0 text-secondary">Transit Id</p>
                                            <p class="mb-0 text-dark">{{ $complaints->tranjectId }}</p>
                                        </div>
                                    @endif
                                    @if (!empty($complaints->dateOfDispach))
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <p class="mb-0 text-secondary">Date Of Dispatch</p>
                                            <p class="mb-0 text-dark">
                                                {{ \Carbon\Carbon::parse($complaints->dateOfDispach)->format('d M Y') }}
                                            </p>
                                        </div>
                                    @endif
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <p class="mb-0 text-secondary">Name</p>
                                        <p class="mb-0 text-dark">{{ ucwords($complaints?->RwrwalkinName) }}</p>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <p class="mb-0 text-secondary">Mobile No.</p>
                                        <p class="mb-0 text-dark">{{ $complaints?->RwrNumber }}</p>
                                    </div>
                                    @if (!empty($complaints?->RwrRemark))
                                        <div class="d-flex flex-wrap align-items-center justify-content-between mb-2">
                                            <p class="mb-1 text-secondary">Remark</p>
                                            <p class="mb-0 text-dark">{{ $complaints?->RwrRemark }}</p>
                                        </div>
                                    @endif
                                    @if (!empty($complaints->dispatchImg->file))
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <p class="mb-0 text-secondary">Attachment</p>
                                            <p class="mb-0 text-dark">
                                                <img src="{{ asset($complaints->dispatchImg->file) }}"
                                                    class="img-fluid img-thumbnail" width="80">
                                            </p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @elseif($complaints->delivery_receiveType == 'courier')
                        <div class="card shadow-none border radius-7">
                            <div class="card-body">
                                <h6 class="mb-3 fw-semibold">Dispatch Details</h6>
                                <div class="pb-2">
                                    @if (!empty($complaints->tranjectId))
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <p class="mb-0 text-secondary">Transit Id</p>
                                            <p class="mb-0 text-dark">{{ $complaints->tranjectId }}</p>
                                        </div>
                                    @endif
                                    @if (!empty($complaints->dateOfDispach))
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <p class="mb-0 text-secondary">Date Of Dispatch</p>
                                            <p class="mb-0 text-dark">
                                                {{ \Carbon\Carbon::parse($complaints->dateOfDispach)->format('d M Y') }}
                                            </p>
                                        </div>
                                    @endif
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <p class="mb-0 text-secondary">Name</p>
                                        <p class="mb-0 text-dark">{{ ucwords($complaints?->RwrcourierName) }}</p>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <p class="mb-0 text-secondary"> No. Of Dispatch</p>
                                        <p class="mb-0 text-dark">{{ $complaints?->RwrdocketNumber }}</p>
                                    </div>
                                    @if (!empty($complaints->dispatchImg->file))
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <p class="mb-0 text-secondary">Attachment</p>
                                            <p class="mb-0 text-dark">
                                                <img src="{{ asset($complaints->dispatchImg->file) }}"
                                                    class="img-fluid img-thumbnail" width="80">
                                            </p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif

                @endif


            </div>
            <div class="col-lg-8">
                <div class="card shadow-none border radius-7">
                    <div
                        class="card-header d-flex align-items-center justify-content-between flex-wrap row-gap-3 py-3">
                        <h6 class="fw-semibold mb-0">Products</h6>
                    </div>
                    <div class="card-body">
                        <div class="col-md-12 table-responsive">
                            @if (!empty($productStocks) && $productStocks->count())
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Material Name</th>
                                            <th>Material Code</th>
                                            <th>Serial Number</th>
                                            <th>Model Number</th>
                                            {{-- <th>Price</th> --}}
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($productStocks as $productStock)
                                            <tr>
                                                <td>{{ $productStock->Product->product_name }}</td>
                                                <td>{{ $productStock->Product->hsn_number }}</td>
                                                <td>
                                                    @if ($productStock->product->unknown_serial_number != 1)
                                                        <span class="text-wrap" style="width:200px; display: block;">
                                                            @php
                                                            $formatesn = convertSerialNumber($productStock->jobcard_serial_numbers,  $productStock,);
                                                            @endphp
                                                            {{ $formatesn }}
                                                        </span>
                                                    @endif
                                                </td>
                                                <td>{{ $productStock->Product->model_num ?? 0 }}</td>
                                                {{-- <td>{{$productStock->Product->price ?? 0}}</td> --}}
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @else
                                <div class="my-2">
                                    <div class="alert alert-info text-center"> Product Not Found!</div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
