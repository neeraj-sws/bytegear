<!DOCTYPE html>
<html lang="en-US">

<head>
    <meta charset="UTF-8">
    <title>BYTEGEAR ORDER</title>
    <meta name="description" content="Appointment Reminder Email Template">
</head>
<style>
    a:hover {
        text-decoration: underline !important;
    }
</style>

<body style="margin: 0px; background-color: #f2f3f8;">
    <table width="100%" bgcolor="#f2f3f8" style="font-family: 'Open Sans', sans-serif;">
        <tr>
            <td>
                <table style="background-color: #f2f3f8; max-width:670px; margin:0 auto;" width="100%" align="center">
                    <tr>
                        <td>
                            <table width="95%" align="center" style="max-width:670px; background:#fff; border-radius:3px; 
                                box-shadow:0 6px 18px 0 rgba(0,0,0,.06);
                                padding:0 18px; text-transform: uppercase; letter-spacing: 1px;">
                                <tr>
                                    <td style="height:40px;">&nbsp;</td>
                                </tr>
                                <tr>
                                    <td>
                                        <table style="width: 100%;">
                                            <tbody>
                                                <tr>
                                                    <td>
                                                        <table style="width: 100%;">
                                                            <tr>
                                                                <td
                                                                    style="padding: 5px 0; width: 35%; font-weight:500; color:black;">
                                                                    Party Name: {{ $order->party_name }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td
                                                                    style="padding: 5px 0; width: 35%; font-weight:500; color:black;">
                                                                    Phone: {{ $order->number }}
                                                                </td>
                                                            </tr>
                                                            @if(!empty($order->city))
                                                            <tr>
                                                                <td
                                                                    style="padding: 5px 0; width: 35%; font-weight:500; color:black;">
                                                                    City: {{ $order->city_name->city_name }}
                                                                </td>
                                                            </tr>
                                                            @endif
                                                            <tr>
                                                                <td
                                                                    style="padding: 5px 0; width: 35%; font-weight:500; color:black;">
                                                                    Distributor: {{ $order->distributor->full_name ??
                                                                    'N/A' }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td
                                                                    style="padding: 5px 0; width: 35%; font-weight:500; color:black;">
                                                                    Sales Agent: {{ $order->salesPerson->full_name
                                                                    ?? 'N/A' }}
                                                                </td>
                                                            </tr>
                                                        </table>
                                                    </td>
                                                    <td style="vertical-align:top;width:25%;padding-top:15px;">
                                                        <a href="{{ url('/') }}" target="_blank"
                                                            style="color: #c3c3c3; text-decoration: none;">
                                                            <img src="{{ asset('assets/uploads/site_setting/1725004051.png') }}"
                                                                class="logo" width="145"
                                                                style="display: block; text-align: center; margin: auto;">
                                                        </a>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="padding-top:35px;" colspan="2">
                                                        <table border="1" style="border-collapse:collapse;width:100%;"
                                                            cellpadding="12">
                                                            <thead>
                                                                <tr>
                                                                    <th>S.NO</th>
                                                                    <th>Item Name</th>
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
                                                                    <td>
                                                                        <img src="{{ asset('front-assets/images/rupee-indian.png') }}"
                                                                            class="logo" width="12">
                                                                        {{ number_format($item->price,2) }}
                                                                    </td>
                                                                    <td style="text-align:right;">
                                                                        <img src="{{ asset('front-assets/images/rupee-indian.png') }}"
                                                                            class="logo" width="12">
                                                                        @php
                                                                        $totalprice = $item->price * $item->quantity;
                                                                        $total += $totalprice;
                                                                        @endphp
                                                                        {{ number_format($totalprice,2) }}
                                                                    </td>
                                                                </tr>
                                                                @php $i++; @endphp
                                                                @endforeach
                                                            </tbody>
                                                            <tfoot>
                                                                <tr>
                                                                    <th colspan="4" style="text-align:right;">Total</th>
                                                                    <td style="text-align:right;">
                                                                        <img src="{{ asset('front-assets/images/rupee-indian.png') }}"
                                                                            width="12">
                                                                        {{ number_format($total,2) }}
                                                                    </td>
                                                                </tr>
                                                            </tfoot>
                                                        </table>
                                                    </td>
                                                </tr>
                                            </tbody>
                                            <tr>
                                                <td style="padding-top:20px;" colspan="2">
                                                    <div
                                                        style="display: flex; justify-content: space-between; align-items: center;">
                                                        <a href="{{ route('erp.secondary-order-status', ['status' => 'accept', 'id' => base64_encode($order->id)]) }}"
                                                            style="display:inline-block; background:#28a745; color:#fff; font-size:14px; padding:10px 20px; text-decoration:none; border-radius:5px;">
                                                            Approve
                                                        </a>
                                                        <a href="{{ route('erp.secondary-order-status', ['status' => 'reject', 'id' => base64_encode($order->id)]) }}"
                                                            style="display:inline-block; background:#dc3545; color:#fff; font-size:14px; padding:10px 20px; text-decoration:none; border-radius:5px;">
                                                            Reject
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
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
            </td>
        </tr>
    </table>
</body>

</html>