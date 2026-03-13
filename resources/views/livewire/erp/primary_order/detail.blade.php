<div>
 
    <div class="content-header">
      <div class="row">
         <div class="col-lg-12">
            <div class="">
               <div class="card mt-2">
                  <div class="card-body d-flex justify-content-between flex-wrap gap-2">
                     <div class=""> 
                        <a onclick="window.open('{{ route('erp.order.print', $order->id) }}', '_blank')" class="btn btn-primary print btn-xs">Print</a>
                         @if(getRoleAccessRoute(['route' => 'erp.primary_order.edit']))
                        <a href="{{ route('erp.primary_order_edit',['edit'=>$order->id])}}"><button type="button" class="btn btn-primary btn-xs">Edit</button></a>
                        @endif
                     </div>
                     <a href="{{route('erp.primary_order')}}"  class="btn btn-primary btn-sm d-flex align-items-center"><i class="bx bx-arrow-back "></i> Back</a>
                  </div>
                     </div>
               </div>
               <div class="card">
                  <div class="card-body">
                     <div class="row">
                        <div class="col-md-8">
                           <div id="printTable">
                              <div class="table-responsive">
                                <table class="table table-bordered mt-2 datecreate">
                                 <tbody>
                                    <tr>
                                       <td colspan="2" class="text-start py-3">
                                          <b class="bg-primary text-white p-1 px-2 rounded-3">
                                             Created Date: {{$order->created_at}}
                                          </b>
                                       </td>
                                    </tr>
                                    <tr>
                                       <th style="text-align:left;">Party Name</th>
                                       <td>{{$distributer_name->full_name?? 'NA'}}</td>
                                    </tr>
                                    <tr>
                                       <th style="text-align:left;">Credit Days</th>
                                       <td>{{$order->credit_days?? 'NA'}}</td>
                                    </tr>
                                    <tr>
                                       <th style="text-align:left;">Contact Person</th>
                                       <td>{{$distributer_name->phone?? 'NA'}}</td>
                                    </tr>
                                    <tr>
                                       <th style="text-align:left;">Email</th>
                                       <td>{{ $distributer_name->email ?? '' }}</td>
                                    </tr>
                                    <tr>
                                       <th style="text-align:left;">GST Number</th>
                                       <td>{{ $distributer_name->distributorDetail->gst_num ?? '' }}</td>
                                    </tr>
                                    <tr>
                                       <th style="text-align:left;">PO Number</th>
                                       <td>{{$order->po_number?? 'NA'}}</td>
                                    </tr>
                                    <tr>
                                       <th style="text-align:left;">Address</th>
                                       <td>{{ $distributer_name->distributorDetail->shop_address ?? 'NA' }}</td>
                                    </tr>
                                 </tbody>
                              </table>
                              </div>
                              <h5 class="text-center mt-3"><b>Order Item</b></h5>
                              <div class="table-responsive">
                                  <table class="table table-bordered mt-2" border="1" style="border-collapse: collapse;">
                                 <thead>
                                    <tr>
                                       <th>#</th>
                                       <th>Product Name</th>
                                       <th>Box</th>
                                       <th>Quantity</th>
                                       <th>Tax (%)</th>
                                       <th>Price (₹)</th>
                                       <th>Sub-Total (₹)</th>
                                    </tr>
                                 </thead>
                                 <tbody>
                                    @foreach ($order->items as $orderItem )
                                       <tr>
                                       <td>1</td>
                                       <td class="text-wrap">{{ $orderItem->product->product_name?? 'NA' }}</td>
                                       <td>
                                          {{ $orderItem->product->master_cartoon?? 'NA' }}                                     
                                       </td>
                                       <td>{{ $orderItem->quantity?? 'NA' }}</td>
                                       <td>{{ $orderItem->product->tex?? 'NA' }}%</td>
                                       <td>{{ number_format($orderItem->product->price,2) ?? 'NA' }}</td>
                                       <td>{{ $orderItem->total_price?? 'NA' }}</td>
                                    </tr>
                                    @endforeach
                                 </tbody>
                                 <tfoot>
                                    <tr>
                                       <th colspan="6" class="text-right" style="text-align:right;">Total Basic Amount:
                                       </th>
                                       <td class="text-right" style="text-align:right;">
                                          ₹{{number_format($totalBasicAmount,2)}}                                          
                                       </td>
                                    </tr>
                                    <tr>
                                       <th colspan="6" class="text-right" style="text-align:right;">GST
                                          18% : 
                                       </th>
                                       <td class="text-right" style="text-align:right;">
                                          ₹{{$totalGST}}
                                       </td>
                                    </tr>
                                    <tr>
                                       <th colspan="6" class="text-right" style="text-align:right;">Round Off:</th>
                                       <td class="text-right" style="text-align:right;">₹{{$roundOffAmount}}</td>
                                    </tr>
                                    <tr>
                                       <th colspan="6" class="text-right" style="text-align:right;">Total Amount:</th>
                                       <td class="text-right" style="text-align:right;">
                                          ₹{{ number_format($totalAmount,2) }}
                                       </td>
                                    </tr>
                                 </tfoot>
                              </table>
                              </div>
                           </div>
                        </div>
                        <div class="col-md-4">
                           <div class="card mt-2">
                              <div class="card-body">
                                 <div class="">
                                    <h5 class="text-center pb-2"><b>Order Activity</b></h5>
                                    <div class="">
                                       <table class="table table-bordered" >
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
                                             {{-- <td>Order has been <span
                                                   class="badge @if ($activity->status ==1 || $activity->status == 4) bg-primary @elseif ($activity->status ==2)bg-primary @elseif($activity->status ==3) bg-success @endif">{{$status}}</span>
                                                successfully by {{$activity->status == 4 ?
                                                'Admin' : ''}}
                                             </td> --}}
                                             <td>
                                               @if ($activity->is_partial)
                                               <span class="badge bg-success">{{$activity->is_partial ?? $activity->is_partial}}
                                             </span>
                                                <br/>
                                                @endif{{$activity->msg?->message_type}} <br/>
                                             @if($activity->message == 8 || $activity->message == 3)<span class="badge @if($activity->message == 8)bg-warning @else bg-danger @endif">Reamrk: {{$order->remark}}</span> @endif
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
            <!-- /.card-body -->
         </div>
      </div>
   </div>

</div>