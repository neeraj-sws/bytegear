<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }

        table {
            max-width: 600px;
            margin: 0 auto;
            border-collapse: collapse;
            width: 100%;
            border: 1px solid black;
        }

       th, td {
    padding: 3px 8px;
    vertical-align: top;
    font-size: 11px;
}

        th {
            text-align: left;
        }

        .center {
            text-align: center;
        }

        .border-bottom {
            border-bottom: 1px solid black;
        }

        ol {
            margin: 0;
            padding-left: 20px;
        }
        .productstock td,.productstock th{
            border: 1px solid #ddd;
    border-collapse: collapse;
        }
        b {
    color: gray;
}
.meta_value b{
    color: #000 !important;
}
    </style>
</head>

<body>
    <table>
        <tr>
            <!-- <td colspan="6" class="center"><img src="image/intex.png" /></td> -->
        </tr>
        <tr>
            <td colspan="6" class="center">Bytegear</td>
        </tr>
        <tr>
            <td colspan="6" class="center">{{ $complaints->serviceCenter->CsProfile->aspName }}</td>
        </tr>
        <tr>
            <td colspan="6" class="center">{{ $complaints->serviceCenter->CsProfile->registrationAddress }}</td>
        </tr>
        <tr>
            <td colspan="6" class="center">{{ $complaints->serviceCenter->City->city_name }}<br>{{ $complaints->serviceCenter->State->state_title }}</td>
        </tr>
        <tr>
            <td colspan="6" class="center">Mobile: {{ $complaints->serviceCenter->phone }} Email: {{ $complaints->serviceCenter->email }}</td>
        </tr>
        <tr>
            <td colspan="6" class="center">GSTIN No.: {{ $complaints->serviceCenter->CsProfile->gstNo }}</td>
        </tr>

        <tr>
            <th colspan="6">Customer Details</th>
        </tr>
        <tr>
            <td><b>Name</b></td>
            <td>{{ $complaints?->Customer->full_name }}</td>
            <td><b>Customer Type</b></td>
            <td>: {{ ucwords($complaints?->customerType) }}</td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td><b>Contact Number</b></td>
            <td>: {{ $complaints?->Customer->phone }}</td>
            <td>Create Date</td>
            <td colspan="3">:  {{ \Carbon\Carbon::parse($complaints->created_at)->format('d M Y h:i A') }}</td>
        </tr>
       
        <tr class="border-bottom">
             @if(!empty($complaints?->Customer->email))
            <td><b>Email</b></td>
            <td>: {{ $complaints?->Customer->email }}</td>
            @endif
             @if(!empty($complaints?->address))
            <td><b>Address</b></td>
            <td>: {{ $complaints?->address }}</td>
            @endif
            <td></td>
            <td></td>
        </tr>

        <tr>
            <th colspan="6">Receiving Details</th>
        </tr>
         <tr>
            <td><b>Receive Type</b></td>
            <td colspan="6">: {{ ucwords($complaints->receiveType) }}</td>
            </tr>
        <tr>
           
              @if($complaints->receiveType == 'walkin')
              @if($complaints?->walkinname)
                <td><b>Name</b></td>
                <td>: {{ $complaints?->walkinname }}</td>
              @endif
               @if($complaints?->walkinnumber)
                <td><b>Mobile No.</b></td>
                <td>: {{ $complaints?->walkinnumber }}</td>
              @endif
              @else
               @if($complaints?->courierName)
                <td><b>Courier/ Transporter Name</b></td>
                <td>: {{ $complaints?->courierName }}</td>
              @endif
                @if($complaints?->docketNumber)
                <td><b>Docket Number</b></td>
                <td>: {{ $complaints?->docketNumber }}</td>
              @endif
              @endif
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td><b>Remarks</b></td>
            <td colspan="4">: {{ $complaints?->remark }}</td>
            <td></td>
            <td></td>
        </tr>

        <!--<tr>-->
        <!--    <th colspan="6">Product Received Details</th>-->
        <!--</tr>-->
        <!--<tr>-->
        <!--    <td colspan="2">Product Received at Service Center</td>-->
        <!--    <td colspan="2">:  {{ \Carbon\Carbon::parse($complaints->updated_at)->format('d M Y h:i A') }}</td>-->
           
        <!--    <td></td>-->
        <!--    <td></td>-->
        <!--</tr>-->
        <tr>
            <th colspan="2">Group Service Code</th>
            <td colspan="2">:  {{ $complaints->service_complaint_code   }}</td>
            <td></td>
            <td></td>
        </tr>
        <tr>
        <!--    <td>Serial No</td>-->
        <!--    <td>: -->
        <!--        @if(count($complaintSerialNumbers) > 0)-->
        	    
        <!--	    @foreach($complaintSerialNumbers as $complaintSerialNumber)-->
        <!--	    <b>{{ $complaintSerialNumber->serial_number }}</b>-->
        <!--	    @endforeach-->
        <!--	    @endif-->
        <!--    </td>-->
        <!--    <td></td>-->
        <!--    <td></td>-->
        <!--    <td></td>-->
        <!--    <td></td>-->
        <!--</tr>-->
        <tr>
            <td colspan="6">
                
                   <div class="col-md-12 table-responsive productstock">
                                            @if(!empty($productStocks)  && $productStocks->count())
                                            <table class="table table-bordered" style="border:1px solid #ddd;border-collapse:collapse;">
                                                <thead>
                                                    <tr>
                                                        <th style="border:1px solid #ddd;border-collapse:collapse;">Product Name</th>
                                                        <th style="border:1px solid #ddd;border-collapse:collapse;">Material Code</th>
                                                        <th style="border:1px solid #ddd;border-collapse:collapse;">Serial Number</th>
                                                        <th style="border:1px solid #ddd;border-collapse:collapse;">Complain Number</th>
                                                        <th style="border:1px solid #ddd;border-collapse:collapse;">Status</th>
                                                        <th style="border:1px solid #ddd;border-collapse:collapse;">Model Number</th>
                                                        
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                  
                                                    @foreach($productStocks as $productStock)
                                                   
                                                    <tr  style="border:1px solid #ddd;border-collapse:collapse;">
                                                          <td style="border:1px solid #ddd;border-collapse:collapse;">{{$productStock?->Product?->product_name}}</td>
                                                          <td style="border:1px solid #ddd;border-collapse:collapse;">{{$productStock?->Product?->hsn_number}}</td>
                                                         
                                                            <td style="border:1px solid #ddd;border-collapse:collapse;">

                                                                @if ($productStock?->unknown_serial_number != 1)
                                                                    <span class="text-wrap"
                                                                        style="width:200px; display:block; {{ $productStock->status == 1 ? 'color:red;' : '' }}">
                                                                        @php
                                                                            $formatesn = convertSerialNumber(
                                                                                $productStock->jobcard_serial_numbers,
                                                                                $productStock,
                                                                            );
                                                                        @endphp
                                                                        {{ $formatesn }}
                                                                    </span>
                                                                @endif

                                                                @if ($productStock->status == 1)
                                                                    @php
                                                                        $replacementJobProduct = GetReplacementSerialNumber(
                                                                            $productStock->complain_code,
                                                                        );
                                                                    @endphp
                                                                    @if (count($replacementJobProduct) > 0)
                                                                        @foreach ($replacementJobProduct as $replaceProduct)
                                                                            @if ($replaceProduct->product_id == $productStock->product_id)
                                                                                <br>
                                                                                <span class="text-wrap"
                                                                                    style="width:200px; display:block;  color:#58c22b;font-weight:bold;">
                                                                                    @php
                                                                                        $replaceNumber = convertSerialNumber(
                                                                                            $replaceProduct->jobcard_serial_numbers,
                                                                                            $replaceProduct,
                                                                                        );
                                                                                    @endphp
                                                                                    {{ $replaceNumber }}
                                                                                </span>
                                                                            @endif
                                                                        @endforeach
                                                                    @endif
                                                                @endif
                                                            </td>
                                                          <td style="border:1px solid #ddd;border-collapse:collapse;">{{$productStock->complain_code ?? 0}}</td>
                                                          <td style="border:1px solid #ddd;border-collapse:collapse;text-align:center;">
                                                              
                                                              @if($productStock->status == 1)
                                                             <p style="color: #58c22b; padding: 5px 8px; border-radius: 5px; font-weight: bold;display: block; white-space: nowrap;font-size: 11px;"> Replacement</p>
                                                              @elseif($productStock->status == 2)
                                                               <p style="color: red;padding: 5px 8px; border-radius: 4px; font-weight: bold; display: block; white-space: nowrap;font-size: 11px;">Return Without Replace </p>
                                                              @elseif($productStock->status == 3)
                                                                <p
                                                                    style="color: #FF914D ;padding: 5px 8px; border-radius: 4px; font-weight: bold; display: block; white-space: nowrap;font-size: 11px;">
                                                                   Credit Note </p>
                                                            @else
                                                              <p style="color: #000; padding: 5px 8px !important; border-radius: 5px; font-weight: bold;display: block; white-space: nowrap;font-size: 11px;"> Pending </p>
                                                              @endif
                                                            
                                                          </td>
                                                          <td style="border:1px solid #ddd;border-collapse:collapse;">{{$productStock->Product->model_num ?? 0}}</td>
                                                          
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
            </td>
        </tr>
<!--        @if(count($secondproductStocks) > 0)-->
<!--        <tr>-->
<!--            <td>Replacement Serial No</td>-->
<!--            <td>: -->
<!--               @foreach($secondproductStocks as $productStock)-->
<!--											       @if($productStock->product->unknown_serial_number != 1)-->
                                                               
<!--                                                                @php $formatesn =  convertSerialNumber($productStock->jobcard_serial_numbers,$productStock); @endphp-->
<!--                                                                 <b>{{ $formatesn  }}</b>-->
                                                               
<!--                                                                @endif-->
<!--											    @endforeach-->
<!--            </td>-->
<!--            <td></td>-->
<!--            <td></td>-->
<!--            <td></td>-->
<!--            <td></td>-->
<!--        </tr>-->
<!--@endif-->
        <tr class="border-bottom">
            <td colspan="6" class="meta_value">
               {!! $setting->meta_value !!}
            </td>
        </tr>
        <tr>
            <td>Date</td>
            <td>{{ $complaints->jobSheetDate }}</td>
            <td>Customer Signature</td>
            <td>Authorized Signature</td>
            <td></td>
            <td></td>
        </tr>
    </table>
</body>

</html>
