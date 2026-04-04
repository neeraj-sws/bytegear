<div>
    <!-- Create / Edit Form (Modal) -->


    <div class="form-body" style="max-height: 80vh; overflow-y: auto;">
        <div class="container-fluid">
             @if(@$jobcardSearch->product->product_name)
            <div class="card">
                <div class="card-body">
                    <div class="col-lg-6">
                     <h6>  {{ $jobcardSearch->product->product_name .' - '.$jobcardSearch->product->model_num ?? N/A }}</h6>
                         <span class="badge bg-primary fw-normal py-1 px-2 d-inline">{{ $jobcardSearch->serial_number }}</span> 
                    </div>
                </div>
            </div>
            @endif
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">

                                @if (!empty($productStocks) && $productStocks->count())
                                    <div class="row mt-2">
                                        <div class="col-md-12">
                                            <div class="card-body">
                                                 @foreach ($productStocks as $index => $productstock)
                                                    <div class="row g-0">
                                                        @if($loop->iteration % 2 == 0)
            <!-- Even case: Empty col first -->
            <div class="col-sm"></div>
          <div class="col-sm-1 text-center flex-column d-none d-sm-flex">
									<div class="row h-50">
										<div class="col border-end">&nbsp;</div>
										<div class="col">&nbsp;</div>
									</div>
									<h5 class="mx-auto">
									<span class="badge rounded-pill bg-primary fullround">&nbsp;</span>
								</h5>
									<div class="row h-50">
										<div class="col border-end">&nbsp;</div>
										<div class="col">&nbsp;</div>
									</div>
								</div>
        @endif
                                                    <div class="col-sm py-2">
                                                        <div class="card radius-15">
                                                            <div class="card-header ">
                                                                <h6 class="card-title mb-0">{{ $productstock->jobcard->jobcard_unicode ?? '' }}
                                                                    <span class="float-end text-primary small"> {{ \Carbon\Carbon::parse($productstock->created_at)->format('d M Y h:i A') }}</span>
                                                                </h6>
                                                            </div>
                                                            <div class="card-body">
                                                                @php
                                                                    $receiverDetails = getReceiverDetails($productstock->jobcard);
                                                                @endphp
                                                                
                                                                @if($receiverDetails)
                                                                    @php 
                                                                        $Admin = $receiverDetails['Admin'] ?? null;
                                                                        $serviceCenter = $receiverDetails['serviceCenter'] ?? null;
                                                                    @endphp
                                                              
                                                               <p class="card-text">
                                                                    @if($productstock->jobcard->product_type == 2)
                                                                        {{-- Case: Defective Product => ServiceCenter always first --}}
                                                                         {{ ucwords($receiverDetails['Admin']?->full_name ?? $receiverDetails['Admin']?->name ?? '') }}
                                                                       
                                                                        @if(!empty($receiverDetails['Admin']?->full_name) || !empty($receiverDetails['Admin']?->name))
                                                                            <i class="lni lni-arrow-right px-1"></i>
                                                                        @endif
                                                                        {{ ucwords($receiverDetails['serviceCenter']?->full_name ?? $receiverDetails['serviceCenter']?->name ?? 'N/A') }}
                                                                    @else
                                                                        {{-- Normal Rule --}}
                                                                        @if(!empty($receiverDetails['Admin']?->full_name))
                                                                            {{ ucwords($receiverDetails['serviceCenter']?->full_name ?? $receiverDetails['serviceCenter']?->name ?? 'N/A') }}
                                                                            @if(!empty($receiverDetails['serviceCenter']?->full_name) || !empty($receiverDetails['serviceCenter']?->name))
                                                                                <i class="lni lni-arrow-right px-1"></i>
                                                                            @endif
                                                                            {{ ucwords($receiverDetails['Admin']?->full_name) }}
                                                                        @else
                                                                            {{ ucwords($receiverDetails['Admin']?->name ?? 'N/A') }}
                                                                            @if(!empty($receiverDetails['serviceCenter']?->full_name) || !empty($receiverDetails['serviceCenter']?->name))
                                                                                <i class="lni lni-arrow-right px-1"></i>
                                                                            @endif
                                                                            {{ ucwords($receiverDetails['serviceCenter']?->full_name ?? $receiverDetails['serviceCenter']?->name ?? 'N/A') }}
                                                                        @endif
                                                                    @endif
                                                                </p>
                                                               
                                                                <div class="d-flex justify-content-between align-items-center">
                                                                        @if ($productstock->jobcard->transfer_type == 1)
                                                                           <span class="badge bg-success fw-normal py-1 px-2"> Send </span>
                                                                        @elseif ($productstock->jobcard->transfer_type == 2)
                                                                            <span class="badge bg-success  fw-normal py-1 px-2"> Return</span>
                                                                        @endif
                                                                    <span>
                                                                         @if ($productstock->jobcard->product_type == 1)
                                                                           <span class="badge bg-primary fw-normal py-1 px-2"> Fresh Product</span>
                                                                        @elseif ($productstock->jobcard->product_type == 2)
                                                                           <span class="badge bg-danger fw-normal py-1 px-2"> Defective Product</span>
                                                                        @endif
                                                                    </span>
                                                                </div>
                                                                 @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- timeline item 1 center dot -->
                                                    
                                                    <!-- timeline item 1 event content -->
                                                    @if($loop->iteration % 2 != 0)
                                                   <div class="col-sm-1 text-center flex-column d-none d-sm-flex">
									<div class="row h-50">
										<div class="col border-end">&nbsp;</div>
										<div class="col">&nbsp;</div>
									</div>
									<h5 class="mx-auto">
										<span class="badge rounded-pill bg-light border fullround">&nbsp;</span>
									</h5>
									<div class="row h-50">
										<div class="col border-end">&nbsp;</div>
										<div class="col">&nbsp;</div>
									</div>
								</div>
            <!-- Odd case: Empty col last -->
            <div class="col-sm"></div>
        @endif
                                                </div>
                                                 @endforeach
                                                
                                            </div>
                                         
                                        </div>
                                    </div>
                                @else
                                    <div class="my-2">
                                        <div class="alert alert-info text-center">No Stock Reports found!</div>
                                    </div>
                                @endif

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @section('footerscript')
        <script>
            document.addEventListener('livewire:init', () => {
                $('#search').select2({
                    placeholder: "Select type"
                }).on('change', function() {
                    @this.set('search', $(this).val());
                });

                Livewire.hook('morphed', (message, component) => {
                    $('#search').select2({
                        placeholder: "Select Distributor"
                    });
                });
            });
        </script>
    @endsection
