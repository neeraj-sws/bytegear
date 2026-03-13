<div>
   <div>
      @if (session()->has('message'))
      <div class="alert alert-success">{{ session('message') }}</div>
      @endif
      <!-- Add/Edit Modal -->
      <div class="card shadow-none border radius-7">
         <div class="card-body">
            <div class="d-flex align-items-top justify-content-between flex-wrap">
               <div class="d-flex align-items-center mb-2">
                  <div class="avatar avatar-xxl avatar-rounded border bg-light-primary text-primary border-primary me-3 flex-shrink-0">
                     <h6 class="mb-0 text-primary">{{ substr(strtoupper($complaints?->Customer?->full_name), 0, 2) }}</h6>
                  </div>
                  <div>
                     <h5 class="mb-1">{{ ucwords($complaints?->Customer?->full_name) }}</h5>
                     @if($complaints?->Customer?->phone)	
                     <p class="mb-1"><i class="lni lni-phone me-1"></i>{{ ucwords($complaints?->Customer?->phone) }}</p>
                     @endif
                     @if($complaints?->Customer?->email) 
                     <p class="mb-0"><i class="lni lni-envelope me-1"></i>{{ ucwords($complaints?->Customer?->email) }}</p>
                     @endif
                     <p class="mb-0"><i class="bx bx-map-alt me-1"></i>{{ ucwords($complaints?->Customer?->cityName?->city_name) }}
                        @if (!empty($complaints?->Customer?->stateName?->state_title))
                        , {{ ucwords($complaints->Customer->stateName->state_title) }}
                        @endif
                     </p>
                  </div>
               </div>
               <div class="d-flex  flex-column align-items-end justify-content-between">
                  <a href="{{  route('complaint')  }}" class="btn btn-primary btn-sm" style="font-size:13px;"><i class="bx bx-arrow-back"></i> Back</a>
                  
                  <div class="text-end">
                     <a href="{{ route('create.pdf', $complaints->complain_code) }}"
                        class="btn btn-outline-primary btn-sm my-2"><i class="lni lni-download mx-auto" style="font-size:13px;"></i> Complaint Receipt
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
                        
                  <div class="">
                     @if($complaints->status == 0 && $complaints->ready_to_dispatch == 0)
                           <a href="javascript:;"
                              @click="$dispatch('openRDispatch', { value: 'RWR', id: {{ $complaints->id }} })"
                              class="btn btn-outline-warning btn-sm" style="font-size:13px;">
                           RWR
                           </a>
                    
                           <a href="javascript:;" wire:click="readyToDispatch" class="btn btn-outline-warning btn-sm" style="font-size:13px;">
                              Ready To Dispatch
                           </a>
                           
                           <a href="javascript:;"
                              @click="$dispatch('openRDispatch', { value: 'creditNotes', id: {{ $complaints->id }} })"
                              class="btn btn-outline-warning btn-sm" style="font-size:13px;">
                              Credit Note
                           </a>
                     @else 
                       @if($complaints->status == 0)
                           <a href="javascript:;"
                                 @click="$dispatch('openRDispatch', { value: 'replacement', id: {{ $complaints->id }} })"
                                 class="btn btn-outline-warning btn-sm" style="font-size:13px;">
                              Replacement
                              </a>
                        @elseif($complaints->dispatch_status == 0 && $complaints->status == 1)
                         <a href="javascript:;" @click="$dispatch('openDispatch', { id: {{ $complaints->id }} })"
                            class="btn btn-outline-warning btn-sm d-none"> Dispatch
                           </a>
                        @endif
                     @endif
                  </div>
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
                  </div>
                  <h6 class="mb-3 fw-semibold">Product Details</h6>
                  <div class="border-bottom mb-3 pb-2">
                     <div class="d-flex flex-wrap align-items-center justify-content-between mb-2">
                        <p class="mb-0 text-secondary">Product</p>
                        <p class="mb-0 text-dark">  {{ $complaints->ProductDetails->product_name }}</p>
                     </div>
                     <div class="d-flex align-items-center justify-content-between mb-2">
                        <p class="mb-0 text-secondary">Model Number</p>
                        <p class="mb-0 text-dark"> 
                           {{ $complaints->modelNumber }}
                        </p>
                     </div>
                     @if(!empty($complaints->hsmNumber))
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
                        <p class="mb-0 text-dark">  {{ $complaints->invoiceNo }}</p>
                     </div>
                     <div class="d-flex align-items-center justify-content-between mb-2">
                        <p class="mb-0 text-secondary">Invoice Date</p>
                        <p class="mb-0 text-dark"> 
                           {{ \Carbon\Carbon::parse($complaints->invoiceDate)->format('d M Y') }}
                        </p>
                     </div>
                  </div>
                  <h6 class="mb-3 fw-semibold">Receiving Details</h6>
                  <div class="border-bottom mb-3 pb-2">
                     <div class="d-flex align-items-center justify-content-between mb-2">
                        <p class="mb-0 text-secondary">Receive Type</p>
                        <p class="mb-0 text-dark">  {{ ucwords($complaints->receiveType) }}</p>
                     </div>
                     @if($complaints->receiveType == 'walkin')
                          @if($complaints?->walkinname)
                         <div class="d-flex align-items-center justify-content-between mb-2">
                            <p class="mb-0 text-secondary"> Name</p>
                            <p class="mb-0 text-dark"> 
                               {{ $complaints?->walkinname }}
                            </p>
                         </div>
                         @endif
                          @if($complaints?->walkinnumber)
                         <div class="d-flex align-items-center justify-content-between mb-2">
                            <p class="mb-0 text-secondary"> Mobile No.</p>
                            <p class="mb-0 text-dark"> 
                               {{ $complaints?->walkinnumber }}
                            </p>
                         </div>
                         @endif
                         @else
                          @if($complaints?->courierName)
                         <div class="d-flex align-items-center justify-content-between mb-2">
                            <p class="mb-0 text-secondary">Courier/ Transporter Name</p>
                            <p class="mb-0 text-dark"> 
                               {{ $complaints?->courierName }}
                            </p>
                         </div>
                         @endif
                         @if($complaints?->docketNumber)
                         <div class="d-flex align-items-center justify-content-between mb-2">
                            <p class="mb-0 text-secondary">Docket Number</p>
                            <p class="mb-0 text-dark"> 
                               {{ $complaints?->docketNumber }}
                            </p>
                         </div>
                         @endif
                     @endif
                    
                    
                  </div>
                  @if($complaints->remark)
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
          @if(in_array($complaints->status, [1, 2]))

    @if($complaints->delivery_receiveType == 'walkin')
        <div class="card shadow-none border radius-7">
            <div class="card-body">
                <h6 class="mb-3 fw-semibold">Dispatch Details</h6>
                <div class="pb-2">
                     @if(!empty($complaints->tranjectId))
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <p class="mb-0 text-secondary">Transit Id</p>
                        <p class="mb-0 text-dark">{{ $complaints->tranjectId }}</p>
                    </div>
                    @endif
                     @if(!empty($complaints->dateOfDispach))
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <p class="mb-0 text-secondary">Date Of Dispatch</p>
                        <p class="mb-0 text-dark">{{ \Carbon\Carbon::parse($complaints->dateOfDispach)->format('d M Y') }}</p>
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
                    @if(!empty($complaints?->RwrRemark))
                    <div class="d-flex flex-wrap align-items-center justify-content-between mb-2">
                        <p class="mb-1 text-secondary">Remark</p>
                        <p class="mb-0 text-dark">{{ $complaints?->RwrRemark }}</p>
                    </div>
                    @endif
                    @if(!empty($complaints->dispatchImg->file))
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <p class="mb-0 text-secondary">Attachment</p>
                            <p class="mb-0 text-dark">
                                <img src="{{ asset($complaints->dispatchImg->file) }}" class="img-fluid img-thumbnail" width="80">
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
                    @if(!empty($complaints->tranjectId))
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <p class="mb-0 text-secondary">Transit Id</p>
                        <p class="mb-0 text-dark">{{ $complaints->tranjectId }}</p>
                    </div>
                    @endif
                     @if(!empty($complaints->dateOfDispach))
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <p class="mb-0 text-secondary">Date Of Dispatch</p>
                        <p class="mb-0 text-dark">{{ \Carbon\Carbon::parse($complaints->dateOfDispach)->format('d M Y') }}</p>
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
                    @if(!empty($complaints->dispatchImg->file))
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <p class="mb-0 text-secondary">Attachment</p>
                            <p class="mb-0 text-dark">
                                <img src="{{ asset($complaints->dispatchImg->file) }}" class="img-fluid img-thumbnail" width="80">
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
            <div class="">
               <div class="step-progress d-flex flex-wrap gap-2">
                  <div class="step bg-indigo  holdOrder  text-white">Received</div>
                  <div class="step bg-cyan @if($complaints->status == 1) deliverOrder  text-white @endif">Replacement</div>
                  <div class="step @if ($complaints->status == 3) dispatchOrder  text-white @endif"> Credit Note </div>
                  <div class="step @if($complaints->status == 2) cancelOrder  text-white @endif">Return Without Repair (RWR)</div>
                  <!--<div class="step @if($complaints->dispatch_status == 1 && ($complaints->status == 1 OR $complaints->status == 2)) deliverOrder  text-white @endif">Dispatched</div>-->
                  <div class="step bg-transparent"></div>
               </div>
            </div>
            <div class="card shadow-none border radius-7 d-none">
               <div class="card-body py-0 px-2">
                  <ul class="nav  nav-pills" role="tablist">
                     <li class="nav-item" role="presentation">
                        <a class="nav-link active pb-2 pt-3" data-bs-toggle="tab" href="#Productshome" role="tab" aria-selected="true">
                           <div class="d-flex align-items-center">
                              <div class="tab-icon"><i class="bx bx-category me-1"></i>
                              </div>
                              <div class="tab-title">Products</div>
                           </div>
                        </a>
                     </li>
                     <li class="nav-item" role="presentation">
                        <a class="nav-link pb-2 pt-3" data-bs-toggle="tab" href="#Activities" role="tab" aria-selected="true">
                           <div class="d-flex align-items-center">
                              <div class="tab-icon"><i class="lni lni-alarm-clock me-1"></i>
                              </div>
                              <div class="tab-title">Activities</div>
                           </div>
                        </a>
                     </li>
                  </ul>
               </div>
            </div>
            <div class="tab-content py-3">
               <div class="tab-pane fade  d-none" id="Productshome" role="tabpanel">
                  <div class="card shadow-none border radius-7">
                     <div class="card-header d-flex align-items-center justify-content-between flex-wrap row-gap-3 py-3">
                        <h6 class="fw-semibold mb-0">Products</h6>
                     </div>
                     <div class="card-body">
                        <div class="col-md-12 table-responsive">
                           @if(!empty($productStocks)  && $productStocks->count())
                           <table class="table table-bordered">
                              <thead>
                                 <tr>
                                    <th>Material Name</th>
                                    <th>Material Code</th>
                                    <th>Serial Number</th>
                                    <th>Model Number</th>
                                    <th>Price</th>
                                 </tr>
                              </thead>
                              <tbody>
                                 @foreach($productStocks as $productStock)
                                 <tr>
                                    <td>{{$productStock->Product->product_name}}</td>
                                    <td>{{$productStock->Product->hsn_number}}</td>
                                    <td>
                                       @if($productStock->product->unknown_serial_number != 1)
                                       <span class="text-wrap" style="width:200px; display: block;">
                                       @php $formatesn =  convertSerialNumber($productStock->jobcard_serial_numbers,$productStock); @endphp
                                       {{ $formatesn  }}
                                       </span>
                                       @endif
                                    </td>
                                    <td>{{$productStock->Product->model_num ?? 0}}</td>
                                    <td>{{$productStock->Product->price ?? 0}}</td>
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
               <div class="tab-pane fade active show" id="Activities" role="tabpanel">
                  <div class="card shadow-none border radius-7">
                     <div class="card-header d-flex align-items-center justify-content-between flex-wrap row-gap-3 py-3">
                        <h6 class="fw-semibold mb-0">Activities</h6>
                     </div>
                     <div class="card-body">
                        @if($complaints)
                        <div class="row g-0 mt-3">
                           <div class="col-sm py-2">
                              <div class="card radius-15">
                                 <div class="card-header ">
                                    <h6 class="card-title mb-0">Received
                                       <span class="float-end text-primary small"> {{ \Carbon\Carbon::parse($complaints->created_at)->format('d M Y h:i A') }}</span>
                                    </h6>
                                 </div>
                                 <div class="card-body">
                                    <p class="card-text">
                                       @if(count($complaintSerialNumbers) > 0)
                                       Serial Number:<br>
                                       @foreach($complaintSerialNumbers as $complaintSerialNumber)
                                       <b>{{ $complaintSerialNumber->serial_number }}</b>
                                       @endforeach
                                       @endif
                                    </p>
                                 </div>
                              </div>
                           </div>
                           <!-- timeline item 1 center dot -->
                           <div class="col-sm-1 text-center flex-column d-none d-sm-flex">
                              <div class="row h-50">
                                 <div class="col">&nbsp;</div>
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
                           <!-- timeline item 1 event content -->
                           <div class="col-sm">
                           </div>
                        </div>
                        @endif
                       
                        <!-- timeline item 3 -->
                    @if ($complaints->status == 1 || $complaints->status == 2)
                        <div class="row g-0">
                            <div class="col-sm">
                           </div>
                            <div class="col-sm-1 text-center flex-column d-none d-sm-flex">
                              <div class="row h-50">
                                 <div class="col border-end">&nbsp;</div>
                                 <div class="col">&nbsp;</div>
                              </div>
                              <h5 class="mx-auto">
                                 <span class="badge rounded-pill bg-primary border fullround">&nbsp;</span>
                              </h5>
                              <div class="row h-50">
                                 <div class="col border-end">&nbsp;</div>
                                 <div class="col">&nbsp;</div>
                              </div>
                           </div>
                           <div class="col-sm py-2">
                              <div class="card radius-15">
                                 <div class="card-header">
                                    <h6 class="card-title mb-0">Dispatched
                                       <span class="float-end text-primary small">{{ \Carbon\Carbon::parse(@$thirdJobcard->created_at)->format('d M Y h:i A') }}</span>
                                    </h6>
                                 </div>
                                 <div class="card-body">
                                    <p class="card-text">
                                       @if(count($complaintSerialNumbers) > 0)
                                       Serial Number:<br>
                                       @foreach($complaintSerialNumbers as $complaintSerialNumber)
                                       <b>{{ $complaintSerialNumber->serial_number }}</b>
                                       @endforeach
                                       @endif
                                    </p>
                                    <hr>
                                    <p class="card-text">
                                       @if(count($secondproductStocks) > 0)
                                       @foreach($secondproductStocks as $productStock)
                                     
                                       Replacement Serial Number:<br>
                                       @php $formatesn =  convertSerialNumber($productStock->jobcard_serial_numbers,$productStock); @endphp
                                       <b>{{ $formatesn  }}</b>
                                   
                                       @endforeach
                                       @endif
                                    </p>
                                 </div>
                              </div>
                           </div>
                          
                           
                        </div>
                        @endif
                        
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
   @if($complaints->dispatch_status == 0 && $complaints->status == 1)
   <livewire:user.complaint.dispatch />
   @endif
   @if($complaints->status == 0)
   <livewire:user.complaint.pending-dispatch />
   @endif
</div>