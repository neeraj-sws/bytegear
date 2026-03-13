<div>
    <!-- Success Message -->
    @if (session()->has('message'))
    <div class="alert alert-success">{{ session('message') }}</div>
    @endif  
    <div class="content-header">
      <div class="row">
         <div class="col-lg-12">
            <div class="">
               <div class="card mt-2">
                  <div class="card-body d-flex justify-content-between">
                     <div class=""> 
                        <a href="javascript:void(0);" class="btn btn-primary print btn-xs">Print</a>
                        <a href="#"><button type="button" class="btn btn-primary btn-xs">Edit</button></a>
                     </div>
                        <a href="http://bytegear.local.com/erp/primary-order"> <span class="close"><img id="icon" src="http://bytegear.local.com/assets/images/back.png" class=""></span> </a>                    </div>
                     </div>
               </div>
               <div class="card">
                  <div class="card-body">
                     <div class="row">
                        <div class="col-md-8">
                           <div id="printTable">
                              <table class="table table-bordered mt-2 datecreate">
                                 <tbody>
                                    <tr>
                                       <td colspan="2" class="text-start py-3">
                                          <b class="bg-primary text-white p-1 px-2 rounded-3">
                                             Created Date: 2024-12-09  11:33:54 AM
                                          </b>
                                       </td>
                                    </tr>
                                    <tr>
                                       <th style="text-align:left;">Party Name</th>
                                       <td>{{ $primaryorder->party_name ?? '' }}</td>
                                    </tr>
                                    <tr>
                                       <th style="text-align:left;">Credit Days</th>
                                       <td>{{ $primaryorder->credit_days ?? '' }}</td>
                                    </tr>
                                    <tr>
                                       <th style="text-align:left;">Contact Person</th>
                                       <td>{{ $primaryorder->cont_person ?? '' }}</td>
                                    </tr>
                                    <tr>
                                       <th style="text-align:left;">Email</th>
                                       <td>{{ $primaryorder->is_email ?? '' }}</td>
                                    </tr>
                                    <tr>
                                       <th style="text-align:left;">GST Number</th>
                                       <td>{{ $primaryorder->gst_number ?? '' }}</td>
                                    </tr>
                                    <tr>
                                       <th style="text-align:left;">PO Number</th>
                                       <td>{{ $primaryorder->po_number ?? '' }}</td>
                                    </tr>
                                    <tr>
                                       <th style="text-align:left;">Address</th>
                                       <td>{{ $primaryorder->address ?? '' }}</td>
                                    </tr>
                                 </tbody>
                              </table>
                              <h5 class="text-center mt-4"><b>Order Item</b></h5>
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
                                    <tr>
                                       <td>1</td>
                                       <td>{{ $order->item_name ?? 'NA' }}</td>
                                       <td>
                                          1.56                                             
                                       </td>
                                       <td>25</td>
                                       <td>18%</td>
                                       <td>380.00</td>
                                       <td>9,500.00</td>
                                    </tr>
                                    <tr>
                                       <td>2</td>
                                       <td>SSD-512GB | 512GB, 2.5", SATA3 INTERNAL TLC+SMI SSD  | MC 20</td>
                                       <td>
                                          1.25                                             
                                       </td>
                                       <td>25</td>
                                       <td>18%</td>
                                       <td>1,600.00</td>
                                       <td>40,000.00</td>
                                    </tr>
                                 </tbody>
                                 <tfoot>
                                    <tr>
                                       <th colspan="6" class="text-right" style="text-align:right;">Total Basic Amount:
                                       </th>
                                       <td class="text-right" style="text-align:right;">
                                          ₹49,500.00                                          
                                       </td>
                                    </tr>
                                    <tr>
                                       <th colspan="6" class="text-right" style="text-align:right;">GST
                                          18% :
                                       </th>
                                       <td class="text-right" style="text-align:right;">
                                          ₹8,910.00
                                       </td>
                                    </tr>
                                    <tr>
                                       <th colspan="6" class="text-right" style="text-align:right;">Round Off:</th>
                                       <td class="text-right" style="text-align:right;">₹0.00</td>
                                    </tr>
                                    <tr>
                                       <th colspan="6" class="text-right" style="text-align:right;">Total Amount:</th>
                                       <td class="text-right" style="text-align:right;">
                                          ₹58,410.00
                                       </td>
                                    </tr>
                                 </tfoot>
                              </table>
                           </div>
                        </div>
                        <div class="col-md-4">
                           <div class="card mt-2">
                              <div class="card-body">
                                 <div class=" pt-3">
                                    <h5 class="text-center pb-2"><b>Order Activity</b></h5>
                                    <div class="">
                                       <table class="table table-bordered" >
                                          <thead>
                                             <tr>
                                                <th style="width:10px;padding:8px !important;">#</th>
                                                <th>Massage</th>
                                                <th style="width:100px;padding:8px !important;">Date</th>
                                             </tr>
                                          </thead>
                                          <tbody>
                                             <tr>
                                                <td>1</td>
                                                <td>Order has been created successfully by admin                                                   </td>
                                                <td>{{ $order->created_at ?? 'NA' }}</td>
                                             </tr>
                                             <tr>
                                                <td>2</td>
                                                <td>Distributor approved order                                                   </td>
                                                <td>{{ $order->created_at ?? 'NA' }}</td>
                                             </tr>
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