<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .email-container {
            max-width: 680px;
            margin: 0 auto;
            background-color: #ffffff;
        }

        .header-content-wrapper {
            display: flex;
            justify-content: center;
            padding: 20px;
            background-color: #fff067;
        }

        .header img {
            max-width: 150px;
        }

        .section {
            padding: 20px 35px;
        }

        .customer-info h2,
        .order-summary h2 {
            font-size: 18px;
            margin-bottom: 10px;
            border-bottom: 2px solid #ddd;
            padding-bottom: 5px;
        }

        .customer-info p,
        .order-summary p,
        .totals p {
            font-size: 12px;
            margin: 3px 0;
        }

        .order-details table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .order-details th,
        .order-details td {
            padding: 8px;
            border: 1px solid #dddddd;
            text-align: left;
            font-size: 12px;
        }

        .order-details th {
            background-color: #eee;
            font-weight: bold;
        }

        .totals td {
            text-align: right;
            font-weight: bold;
            border: 0;
        }

        .order-summary a {
            font-weight: bold;
            font-size: 12px;
            text-decoration: none;
            color: #007bff;
        }

        .order-summary a:hover {
            text-decoration: underline;
        }

        /* Media query for mobile responsiveness */
        @media only screen and (max-width: 600px) {
            .email-container {
                padding: 10px;
            }

            .header-content-wrapper {
                flex-direction: column;
                text-align: center;
            }

            .order-details th,
            .order-details td {
                font-size: 10px;
                padding: 5px;
            }

            .order-summary a {
                font-size: 10px;
            }
        }
    </style>
</head>

<body>
    <div class="email-container">
        <!-- Header Section -->
        <div class="header-content-wrapper" style="display: flex; justify-content: center; padding: 10px;">
            <img src="{{ asset('assets/uploads/site_setting/1725004051.png') }}" alt="Mini Logo" style="width: 75px; height: auto;">
        </div>
        <div class="section customer-info">
            <div style="display: flex; justify-content: space-between;">
                <div>
                    <p><strong>Buyer Name:</strong> {{ ucwords($data['primaryOrder']->full_name) }}</p>
                    <p><strong>Contact Person:</strong> {{ $data['primaryOrder']->phone }}</p>
                    <p><strong>Email:</strong> {{ $data['primaryOrder']->email }}</p>
                    <p><strong>GST No.:</strong> {{ $data['primaryOrder']->gst_num }}</p>
                    <p><strong>Address:</strong> {{ $data['primaryOrder']->address }}</p>
                </div>
            </div>
            <div>
                <p><strong>P O No.:</strong> {{ $data['primaryOrder']->po_number }}</p>
                <p><strong>Date:</strong> {{ $data['primaryOrder']->date }}</p>
            </div>
        </div>
    </div>
    <div class="section">
        <p>Your Order Has Been Delivered. Please find the attached delivery proof.</p>
        <p style="font-size: 12px;">Payment Terms Local Billing {{ $data['primaryOrder']->credit_days ?? 0 }} Days, IGST Billing {{ $data['primaryOrder']->credit_days ? $data['primaryOrder']->credit_days + 5 : 5 }} Days Credit Limit.</p>
    </div>
    <div class="section order-summary">
        <a href="{{ asset('assets/uploads/claims/'.$data['primaryOrder']->file) }}" download> <i class="fa fa-download"></i> Download </a>
        <h4>Order Summary</h4>
        <div class="order-details">
            <table>
                <thead>
                    <tr>
                        <th>Sr. No.</th>
                        <th>Product Name</th>
                        <th>Quantity</th>
                        <th>Tax</th>
                        <th>Price</th>
                        <th>Total Basic</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $basicTotal = $totalTaxableAmount = 0;
                        $no = 1;
                        $GstTotal = [];
                    @endphp
                    @foreach($data['primaryItem'] as $item)
                        @php
                            $totalPrice = $item->quantity * $item->price;
                            $taxAmount = ($totalPrice * $item->tex) / 100;
                            $basicTotal += $totalPrice;
                            $totalTaxableAmount += $taxAmount;
                            $GstTotal[$item->tex] = ($GstTotal[$item->tex] ?? 0) + $taxAmount;
                            $grandTotal = $basicTotal + $totalTaxableAmount;
                            $roundOff = round($grandTotal) - $grandTotal;
                        @endphp
                        <tr>
                            <td>{{ $no++ }}</td>
                            <td>{{ $item->model_num }} | {{ $item->product_name }} | {{ $item->hsn_number }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>{{ $item->tex }}%</td>
                            <td>{{ $item->price }}</td>
                            <td>{{ number_format($totalPrice, 2) }}</td>
                        </tr>
                    @endforeach

                    <!-- Totals -->
                    <tr class="totals">
                        <td colspan="5"><strong>Total Basic Amount</strong></td>
                        <td>{{ number_format($basicTotal, 2) }}</td>
                    </tr>
                    @foreach($GstTotal as $taxRate => $amount)
                        <tr class="totals">
                            <td colspan="5">GST {{ $taxRate }}%</td>
                            <td>{{ number_format($amount, 2) }}</td>
                        </tr>
                    @endforeach
                    <tr class="totals">
                        <td colspan="5">Round Off</td>
                        <td>{{ number_format($roundOff, 2) }}</td>
                    </tr>
                    <tr class="totals">
                        <td colspan="5"><strong>Total Billing Amount</strong></td>
                        <td>{{ number_format(round($grandTotal), 2) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>
