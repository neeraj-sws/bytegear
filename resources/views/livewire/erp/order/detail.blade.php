<div>
    <!-- Success Message -->
    @if (session()->has('message'))
    <div class="alert alert-success">{{ session('message') }}</div>
    @endif
    
       <div class="modal @if ($showModal) show @endif" tabindex="-1"
      style="opacity:1; background-color:#0606068c; display:@if($showModal == 'show')block @endif">
      <div class="modal-dialog modal-lg">
         <div class="modal-content">
            <form wire:submit.prevent="store">
               <div class="modal-header">
                  <h4 class="modal-title">Change Distributor</h4>
                  <button type="button" class="btn-close" wire:click="$set('showModal', false)" data-bs-dismiss="modal"
                     aria-label="Close"></button>
               </div>
               <div class="modal-body ">
                  @csrf
                  <div class="row g-3">
                     <div class="col-md-12">
                        <div class="form-group">
                           <label class="form-label">Select Distributor<sup class="text-danger">*</sup></label>
                           <select class="form-select" wire:model="dist_id" id='dist_id'>
                              <option value=""> Select Status </option>
                              @foreach ($distlist as $distlist)
                              <option value="{{ $distlist->id }}">{{ $distlist->full_name }}</option>
                              @endforeach
                           </select>
                           @error('distlist')
                           <span class="text-danger error">{{ $message }}</span>
                           @enderror
                        </div>
                     </div>
                  </div>

               </div>


               <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" wire:click="$set('showModal', false)"
                     data-bs-dismiss="modal">Cancel</button>
                  <button type="submit" class="btn btn-primary">Change <i
                        class="st_loader spinner-border spinner-border-sm" style="display:none;"></i></button>
               </div>
            </form>
         </div>
      </div>
   </div>
    
   <div class="modal @if ($showDispatchModal) show @endif" tabindex="-1"
        style="opacity:1; background-color:#0606068c; display:@if ($showDispatchModal == 'show') block @endif">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form wire:submit.prevent="create">
                    <div class="modal-header">
                        <h4 class="modal-title">Dispatch Order</h4>
                        <button type="button" class="btn-close" wire:click="$set('showDispatchModal', false)"
                            data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body ">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <input type="file" wire:model="image" class="form-control">
                                    <div>
                                        @error('image')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                @if ($imagePreview)
                                    <div class="mx-2">
                                        <a href="{{ $imagePreview }}" download>
                                            @if ($imageExtension)
                                                <i style="font-size: 20px" class="m-4 lni lni-download"></i>
                                            @else
                                                <img src="{{ $imagePreview }}" alt="Preview"
                                                    style="max-width: 80px; max-height: 80px;" class="m-4">
                                            @endif
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>

                    </div>


                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="$set('showDispatchModal', false)"
                            data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Dispatch <i
                                class="st_loader spinner-border spinner-border-sm" style="display:none;"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
        <div class="modal @if ($shoImageModel) show @endif" tabindex="-1"
        style="opacity:1; background-color:#0606068c; display:@if ($shoImageModel) block @endif">
        <div class="modal-dialog modal-s">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Image</h4>
                    <button type="button" class="btn-close" wire:click="$set('shoImageModel', false)" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body py-3">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <div class="form-group">
                                 <a href="{{ isset($order->file[0]) ? asset('uploads/order/'.$order->file[0]->file) : '#' }}" download="">
                                <img src="{{ isset($order->file[0]) ? asset('uploads/order/'.$order->file[0]->file) : '#' }}"
                                    alt="Maintenance Service Parts" style="width: 100%; height: auto;">
                                    </a>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="content-header">
        <div class="row">
           <div class="col-lg-12">
              <div class="container-fluid px-2">
                 <div class="card mt-2 mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
                            <h4 class="mb-0">Order Detail- #{{$id}}</h4> 
                             <a href="{{route('erp.orders')}}"  class="btn btn-primary btn-sm d-flex align-items-center"><i class="bx bx-arrow-back "></i> Back</a>

                        </div>
                       </div>
                    </div>
                <div class="row">
                 <div class="col-lg-8">    
                 <div class="card mb-3">
                    <div class="card-body">
                       {{-- <form id="add_user" method="post" onsubmit="user_save();return false;">
                          <div class="">
                             <div class="row">
                                <div class="col-md-6">
                                   <div class="form-group">
                                        <label class="form-label">Distributor<sup class="text-danger">*</sup></label>                                        
                                        <select class="form-select" wire:model.change="">
                                            <option value="{{ $order->distributor_id ?? 'NA' }}">--Select Distributor--</option>
                                        </select>                                            
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                         <label class="form-label">Delivery Boy<sup class="text-danger">*</sup></label>                                        
                                         <select class="form-select" wire:model.change="">
                                             <option value="">--Select Delivery Boy--</option>
                                         </select>                                            
                                    </div>
                                </div>
                             </div>
                             <div class="row pt-3">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="other" class="form-label">Other<sup class="text-danger">*</sup></label>
                                        <input type="text" class="form-control" value="{{ $order->other ?? 'NA' }}"  wire:model="other" readonly="">
                                    </div>
                                    @error('other')
                                        <span class="text-danger error">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="other" class="form-label">Invoice No.<sup class="text-danger">*</sup></label>
                                        <input type="text" class="form-control" value="{{ $order->invoice_number ?? 'NA' }}"  wire:model="invoice_number">
                                    </div>
                                    @error('')
                                        <span class="text-danger error">{{ $message }}</span>
                                    @enderror
                                </div>
                             </div>
                             <div class="row pt-3">
                                <div class="col-md-12">
                                   <div class="form-group">
                                      <label for="remark" class="form-label">Remark</label>
                                      <textarea class="form-control" placeholder="Remark" name="remark" rows="2"></textarea>
                                      <input type="hidden" id="custId" name="order_id" value="">
                                   </div>
                                </div>
                             </div>
                             <div class="row align-items-center pt-3">
                                <div class="col-md-7">  
                                   <div class="form-group mb-md-3 mb-2">
                                      <label>Attachment<sup class="text-danger">*</sup></label>
                                      <div class="input-group pt-2">
                                         <div class="custom-file">
                                            <input type="file" class="custom-file-input" name="files[]" multiple="" onchange="upload_photo('add_user')">
                                            <input type="hidden" name="file_id" id="file_id" value="">
                                         </div>
                                      </div>
                                   </div>
                                </div>
                                <div class="col-md-1">
                                   <!--<label style="width:100%;">&nbsp;</label>-->
                                   <span class="pull-right load2" style="display:none;"><i class="fa fa-refresh fa-spin fa-1x fa-fw"></i></span>
                                   <!-- <img id="simage" src="" class="preview_comman img-fluid"> -->
                                   <div id="image_container"></div>
                                   <!-- <iframe id="simage" src="" class="preview_comman "></iframe> -->
                                </div>
                                <div class="col-md-4 attachmentfile mt-2 mb-md-0 mb-3" style="display: none;">
                                   <button type="button" class="btn btn-sm btn-primary" onclick="changebutton(this)"> Change</button>
                                   <button type="button" class="btn btn-sm btn-warning" onclick="removedata(this)">Remove</button>
                                </div>
                             </div>
                             <div class="modal-footer justify-content-end">
                                <button type="submit" class="btn btn-primary">Set Dispatch <i class="st_loader fa-btn-loader fa fa-refresh fa-spin fa-1x fa-fw" style="display:none;"></i></button>
                             </div>
                             <br>
                          </div>
                       </form> --}}

                       <div class="table-responsive">
                           <table class="table table-bordered mt-2 datecreate">
                                 <tbody>
                                   <tr>
                                    <td colspan="2" class="text-start py-3">
                                        <b class="bg-primary text-white p-1 px-2 rounded-3">
                                            Created Date: {{$order->created_at}}
                                        </b>
                                    </td>
                                
                                   @if ($order->delivery_file && $order->is_dispatch == 1)
                                        <td colspan="2" class="text-start py-3">
                                           
                                                @if (in_array($order->file[0]->ext, ['pdf', 'xlsx', 'csv']))
                                                 <a href="{{ asset('uploads/order/'.$order->file[0]->file) }}" download="">
                                                    <i class="fas fa-file-pdf" style="font-size: 50px; color: red;"></i>
                                                     </a>
                                                @else
                                                    <a class='text-decoration-underline text-danger fw-bold ms-4' wire:click="$set('shoImageModel', true)">VIEW POD</a>
                                                @endif
                                           
                                        </td>
                                    @else
                                        @if ($order->is_approve == 1 && $order->is_cancel == 0 && $order->is_dispatch == 0)
                                            <td colspan="2" class="text-start py-3">
                                                <a wire:click="$set('showDispatchModal', true)"
                                                    class="bg-primary text-white p-1 px-2 rounded-3">
                                                    Dispatch
                                                </a>
                                            </td>
                                        @endif
                                    @endif 
                                    
                                </tr>

                                    <tr>
                                       <th style="text-align:left;">Party Name</th>
                                       <td>{{$order->party_name?? 'NA'}}</td>
                                    </tr>
                                    <tr>
                                       <th style="text-align:left;">Party Number</th>
                                       <td>{{$order->number?? 'NA'}}</td>
                                    </tr>
                                    <tr>
                                    <th style="text-align:left;">Distributor Name</th>
                                    @if($is_distributer)
                                    <td>
                                       <a wire:click="$set('showModal', true)"
                                          class="btn btn-primary btn-sm d-inline-block align-items-center">
                                          <i class="bx bx-user"></i> Change Distributer
                                       </a>
                                    </td>
                                    @else
                                    <td>{{ $order->distributor->full_name ?? 'NA' }}</td>
                                    @endif
                                 </tr>
                                    <tr>
                                       <th style="text-align:left;">Distributor Number</th>
                                       <td>{{$order->distributor->phone?? 'NA'}}</td>
                                    </tr>
                                    <tr>
                                       <th style="text-align:left;">Salse Person Name</th>
                                       <td>{{$order->salesPerson->full_name?? 'NA'}}</td>
                                    </tr>
                                    <tr>
                                       <th style="text-align:left;">Salse Person Number</th>
                                       <td>{{$order->salesPerson->phone?? 'NA'}}</td>
                                    </tr>
                                    <tr>
                                       <th style="text-align:left;">Total Items</th>
                                       <td>{{ count($order->items) ?? '' }}</td>
                                    </tr>
                                 </tbody>
                              </table>
                        </div>
                    </div>
                 </div>
                 <div class="card mb-3">
                    <div class="card-body">
                       <h4>Sales Person Order Detail </h4>
                    </div>
                 </div>
                 <div class="card mb-3">
                    <div class="card-body">
                       <div class="row">
                          <!-- left column -->
                          <div class="col-md-12">
                             <!-- general form elements -->
                             <div class="row">
                                <div class="col-md-6">
                                   <div class="form-group border-bottom mb-2">
                                      <label class="mb-0">Party Name</label>
                                      <p class="mb-2">{{ $order->party_name ?? 'NA' }}</p>
                                   </div>
                                </div>
                                <div class="col-md-6">
                                   <div class="form-group border-bottom mb-2">
                                      <label class="mb-0">Payment Terms</label>
                                      <p class="mb-2">{{ $order->payment_term ?? '---' }}</p>
                                   </div>
                                </div>
                                <div class="col-md-6 ">
                                   <div class="form-group border-bottom mb-2">
                                      <label class="mb-0">Phone Number</label>
                                      <p class="mb-2">{{ $order->number ?? 'NA' }}</p>
                                   </div>
                                </div>
                                <div class="col-md-6 ">
                                   <div class="form-group border-bottom mb-2">
                                      <label class="mb-0">City</label>
                                      <p class="mb-2">{{ $order->city_name->city_name ?? 'NA' }}</p>
                                   </div>
                                </div>
                                @if ($order->remark)
                                    <div class="col-md-6 ">
                                       <div class="form-group border-bottom mb-2">
                                          <label class="mb-0">Remark</label>
                                          <p class="mb-2">{{ $order->remark  }}</p>
                                       </div>
                                    </div>
                                    @endif
                                <!--  -->
                             </div>
                          </div>
                       </div>
                    </div>
                 </div>
                 <div class="card mb-3">
                    <div class="card-body">
                       <div class="col-12">
                          <div class="">
                             <div class=" pt-3">
                                <h5 class="text-center mb-3"><b>Order Item</b></h5>
                                        <div class="table-responsive">
                                            <table class="table table-bordered mt-2" border="1" style="border-collapse: collapse; width: 100%;">
                                       <thead>
                                          <tr>
                                             <th>#</th>
                                             <th>Item Name</th>
                                             <th>Quantity</th>
                                             <th>Price (₹)</th>
                                             <th>Sub-Total (₹)</th>
                                          </tr>
                                       </thead>
                                       <tbody>
                                       @php
                                          $totalAmount = 0;
                                       @endphp
                                          @foreach ($order->items as $index => $orderItem)
                                          @php
                                             $totalAmount += $orderItem->total_price;
                                          @endphp
                                          <tr>
                                             <td style="text-align: center;">{{ $index + 1 }}</td>
                                             <td>{{ $orderItem->product->product_name ?? 'NA' }}</td>
                                             <td style="text-align: center;">{{ $orderItem->quantity ?? 'NA' }}</td>
                                             <td style="text-align: right;">₹{{ number_format($orderItem->price,2) ?? 'NA' }}</td>
                                             <td style="text-align: right;">₹{{ number_format($orderItem->total_price,2) ?? 'NA' }}</td>
                                          </tr>
                                          @endforeach
                                       </tbody>
                                       <tfoot>
                                          <tr>
                                             <th colspan="4" class="text-right" style="text-align: right;">Total Amount:</th>
                                             <th style="text-align: right;">₹{{ number_format($totalAmount,2) }}</th>
                                          </tr>
                                       </tfoot>
                                    </table>
                                        </div>
                             </div>
                          </div>
                       </div>
                    </div>
                 </div>
              </div>
              <!-- /.card-body -->
           
           <div class="col-lg-4">
              <div class="container-fluid px-1">
                 <div class="card mb-3">
                    <div class="card-body">
                       <div class="col-12">
                          <div class="">
                             <div class=" pt-3">
                                <h5 class="text-center pb-2"><b>Order Activity</b></h5>
                                <div class="table-responsive">
                                   <table class="table table-bordered">
                                      <thead>
                                         <tr>
                                            <th style="width:10px;padding:8px !important;">#</th>
                                            <th>Message</th>
                                            <th style="width:100px;padding:8px !important;">Date</th>
                                         </tr>
                                      </thead>
                                      <tbody>
                                            @foreach ($order->activity as $index => $activity )
                                                <tr>
                                                   <td>{{$index+1}}</td>
                                                   <td class="text-wrap">
                                                      @if ($activity->is_partial)
                                                      <span class="badge bg-success">{{$activity->is_partial ??
                                                         $activity->is_partial}}
                                                      </span>
                                                      <br />
                                                      @endif{{$activity->msg?->message_type}} by
                                                      <!--{{$order->salesPerson->full_name}} <br />-->
                                                      {{$activity->user?->full_name ?? $activity->party?->full_name ?? 'Admin' ?? $order->salesPerson?->full_name}} <br />
                                                      @if($activity?->message_type == 8 || $activity?->message_type ==
                                                      16)<span
                                                         class="badge @if($activity->message_type == 8)bg-warning @else bg-danger @endif">Reamrk:
                                                         {{$order->remark}}</span> @endif
                                                   </td>
                                                   <td>
                                                   {{ $activity->created_at ? $activity->created_at->format('d-m-Y h:i  A') : 'NA' }}
                                                   </td>
                        
                                                </tr>
                                                @endforeach

                                      </tbody>
                                   </table>
                                </div>
                             </div>
                          </div>
                       </div>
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
                 $('#dist_id').select2({ placeholder: "Select Zones"}).on('change', function () {
                     @this.set('dist_id', $(this).val());
                 });
                 Livewire.hook('morphed', (message, component) => {
                     $('#dist_id').select2({placeholder: "Select Distributor"});
                 });
             });
         </script>
         @endsection