<!DOCTYPE html>
<html lang="en-US">

<head>
    <meta charset="UTF-8">
    <title>BYTEGEAR ORDER</title>
    <meta name="description" content="Appointment Reminder Email Template">
    <style>
        a:hover {
            text-decoration: underline !important;
        }

        table {
            width: 100%;
            max-width: 670px;
            margin: 0 auto;
            border-collapse: collapse;
        }

        td, th {
            padding: 12px;
            text-align: left;
            font-family: 'Open Sans', sans-serif;
            font-size: 14px;
        }

        .table-container {
            background-color: #fff;
            border-radius: 3px;
            box-shadow: 0 6px 18px 0 rgba(0, 0, 0, .06);
            padding: 18px;
        }

        .table th, .table td {
            border: 1px solid #ddd;
            text-align: right;
        }

        .logo img {
            display: block;
            margin: 0 auto;
            max-width: 145px;
        }

        .buttons a {
            display: inline-block;
            padding: 10px 20px;
            font-size: 14px;
            border-radius: 5px;
            text-decoration: none;
        }

        .approve {
            background: #28a745;
            color: #fff;
        }

        .reject {
            background: #dc3545;
            color: #fff;
        }
    </style>
</head>

<body style="margin: 0px; background-color: #f2f3f8; padding: 0 18px;">
    <table bgcolor="#f2f3f8">
        <tr>
            <td>
                <table class="table-container">
                    <tr>
                        <td>
                            <table>
                                <tr>
                                    <td style="height:40px;">&nbsp;</td>
                                </tr>
                                <tr>
                                    <td>
                                        <table>
                                            <tbody>
                                                <tr>
                                                    <td style="width: 35%; font-weight: 500; color: black;">
                                                        Party Name: {{ $order->party_name }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width: 35%; font-weight: 500; color: black;">
                                                        Phone: {{ $order->number }}
                                                    </td>
                                                </tr>
                                                @if(!empty($order->city))
                                                    <tr>
                                                        <td style="width: 35%; font-weight: 500; color: black;">
                                                            City: {{ $order->city_name->city_name }}
                                                        </td>
                                                    </tr>
                                                @endif
                                                <tr>
                                                    <td style="width: 35%; font-weight: 500; color: black;">
                                                        Distributor: {{ $order->distributor->full_name ?? 'N/A' }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="width: 35%; font-weight: 500; color: black;">
                                                        Sales Agent: {{ $order->salesPerson->full_name ?? 'N/A' }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    @php 
                                                    $status = '';
                                                    switch (true) {
                                                        case ($order->status == 0 && $order->is_hold == 1):
                                                            $status =  'pending';
                                                            break;
                                                        case ($order->status == 0 && $order->is_new == 1):
                                                            $status =  'unassign';  
                                                            break;
                                                        case ($order->status == 0 && $order->is_dispatch == 1):
                                                            $status =  'dispatch';   
                                                            break;
                                                        case ($order->status == 0 && $order->is_cancel == 1):
                                                            $status =  'cancel';    
                                                            break;
                                                        case ($order->status == 1):
                                                            $status =  'delivered'; 
                                                            break;
                                                        case ($order->status == 0 && $order->is_assign == 1):
                                                            $status =  'assign'; 
                                                            break;
                                                        default:
                                                            $status = '';           
                                                            break;
                                                    }
                                                    @endphp
                                                    <td style="width: 35%; font-weight: 500; color: black;">
                                                        Status: {{ $status ?? 'N/A' }}
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </td>
                                    <td style="vertical-align:top;width:25%; padding-top:15px;">
                                        <a href="{{ url('/') }}" target="_blank" class="logo">
                                            <img src="{{ $logo }}" alt="Logo">
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2" style="padding-top:35px;">
                                        <table class="table">
                                            <thead>
                                                <tr>
                                                    <th>S.NO</th>
                                                    <th class="text-center">Item Name</th>
                                                    <th>Quantity</th>
                                                    <th>Amount</th>
                                                    <th>SubTotal</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php $total = 0; $i = 1; @endphp
                                                @foreach($order->items as $item)
                                                    <tr>
                                                        <td>{{ $i }}</td>
                                                        <td>{{ ucwords($item->product->product_name) }}</td>
                                                        <td>{{ $item->quantity }}</td>
                                                        <td>₹{{ number_format($item->price, 2) }}</td>
                                                        <td style="text-align:right;">₹
                                                            @php
                                                            $totalprice = $item->price * $item->quantity;
                                                            $total += $totalprice;
                                                            @endphp
                                                            {{ number_format($totalprice, 2) }}
                                                        </td>
                                                    </tr>
                                                    @php $i++; @endphp
                                                @endforeach
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <th colspan="4" style="text-align:right;">Total</th>
                                                    <td style="text-align:right;">₹{{ number_format($total, 2) }}</td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </td>
                                </tr>
                                @if($order->checked_status == 0)
                                    <tr>
                                        <td colspan="2" style="padding-top:20px;">
                                            <div class="buttons">
                                                <a href="{{ route('erp.secondary-order-status', ['status' => 'accept', 'id' => base64_encode($order->id)]) }}" class="approve">
                                                    Approve
                                                </a>
                                                <a href="{{ route('erp.secondary-order-status', ['status' => 'reject', 'id' => base64_encode($order->id)]) }}" class="reject">
                                                    Reject
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endif
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="height:40px;">&nbsp;</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>
