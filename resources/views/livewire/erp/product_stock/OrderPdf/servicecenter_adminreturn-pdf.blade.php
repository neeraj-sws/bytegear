<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Delivery Challan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            margin: 20px;
        }
        .container {
            width: 100%;
            margin: 0 auto;
        }
        .header, .footer {
            text-align: center;
            margin-bottom: 20px;
        }
        .details {
            width: 100%;
            border-collapse: collapse;
        }
        .details td, .details th {
            border: 1px solid #000;
            padding: 8px;
            text-align: center;
        }
        .details th {
            background-color: #f2f2f2;
        }
        .right {
            text-align: right;
        }
        .spacer {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
             @php
              $erp = App\Models\Erp::where('id', 1)->first();
              $admin = App\Models\Admin::first();
              $service = App\Models\ServiceCenter::where('id',$job_data->servicecenter_id)->first();
              $setting = App\Models\Setting::where('meta_key','invoice_footer_content')->first();
             @endphp
            <h2>DELIVERY CHALLAN</h2>
             <p><strong>GENTECH PERIPHERALS</strong></p>
               <p> {{ $erp->address }}</p>
            <!--<p>GSTIN No.: {{SERVICECENTER_GSTNO}}</p>-->
            <p>Return:{{ PRODUCT_TYPE[$job_data->product_type] }}</p>
        </div>

        <table style="width:100%;">
            <tbody>
            <tr>
                <td style="width:50%;"><strong>Challan No:</strong> {{ $job_data->jobcard_unicode }}</td>
                <td style="width:50%;text-align:right;"><strong>Challan Date:</strong> {{ optional($job_data->created_at)->format('Y-m-d') }}</td>
            </tr>
            </tbody>
           
        </table>

        <table class="spacer">
            <tr>
                <td style="width:50%;">
                    <h3>From:</h3>
                    <!--<h3>Place of Supply/Delivery:</h3>-->
                    <p style="padding-right:20px;">
                        <strong>{{ ucwords($service->name) }}</strong><br>
                      {{ $service->CsProfile->registrationAddress }}<br>
                        <!--GSTIN No.: {{SERVICECENTER_GSTNO}}-->
                    </p>
                    <p>
                         <br>
                        <strong>Mobile No.</strong>-
                       {{ $service->phone }}<br>
                      
                    </p>
                     <p>
                        <strong>GST No</strong>-
                       {{ $service->CsProfile->gstNo }}<br>
                      
                    </p>
                </td>
                <td style="width:50%;padding-left:15px;text-align:right;">
                    <h3>To:</h3>
                    <p>
                        <strong>{{ $admin->company_name }}</strong><br>
                         {{ $admin->address }}<br>
                        <!--GSTIN No.: {{ADMIN_GSTNO}}-->
                    </p>
                     <p>
                         <br>
                        <strong>Mobile No.</strong>-
                       {{ $admin->phone }}<br>
                      
                    </p>
                </td>
                
            </tr>
        </table>

        <table class="details">
            <thead>
             
                <tr>
                    <th>SR No.</th>
                    <th>ITEM NAME</th>
                    <th>HSN Code</th>
                    <th>QTY</th>
                    <th>Rate</th>
                    <th>Tax</th>
                    <th>Taxable Value</th>
                    <th>IGST</th>
                    <th>CGST</th>
                    <th>SGST</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @php $grandTotal = 0; @endphp
                @foreach ($productStocks as $index => $item)
                    @php 
                        $data = calculateTax($item) ?? ['total' => 0, 'taxable_value' => 0, 'igst' => 0]; 
                        $grandTotal += $data['total']; 
                    @endphp
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td style="width: 33%;">{{ $item->productData->product_name ?? 'N/A' }}
                            @if($item->productData->unknown_serial_number != 1)
                            <br><span class=""  style="width:150px; display: block;padding:5px 0;line-height:13px;font-size:7px;color:red;">
                            @php
                                $seriaNumber = $item->jobcard_serial_numbers;
                                 $formate = convertSerialNumber($seriaNumber,$item);
                                 $formatted = str_replace(',', ', ', $formate);
                            @endphp
                            {!! $formatted !!}
                            </span>
                            @endif
                        </td>
                        <td>{{ $item->productData->hsn_number ?? 'N/A' }}</td>
                        
                        
                        <td>{{ $item->quantity ?? 0 }}</td>
                        <td>{{ $item->price ?? 0 }}</td>
                        <td>{{ $item->tax ?? 0 }}</td>
                        <td>{{ $data['taxable_value'] ?? 0 }}</td>
                        <td>{{ $data['igst'] ?? 0 }}</td>
                        <td>0.00</td>
                        <td>0.00</td>
                        <td>{{ $data['total'] ?? 0 }}</td>
                    </tr>
                @endforeach             
            </tbody>
        </table>

        <h3>Total Amount: Rs. {{ $grandTotal }}</h3>

        <div class="footer">
            <p>Authorised Signature</p>
            <p>Note: Goods Return After Repair/Replacement Under Warranty</p>
        </div>
         <div>
            <table>
                <tbody>
                     <tr class="border-bottom">
                        <td  class="meta_value">
                           {!! $setting->meta_value !!}
                        </td>
                     </tr>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>