<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Email</title>
    <!-- Include Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        .email-container {
            max-width: 680px;
            margin: 0 auto;
            background-color: #ffffff;
            padding: 15px;
            border: 1px solid #dddddd;
        }
        .order-details {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .order-details th, .order-details td {
            border: 1px solid #dddddd;
            padding: 8px;
            text-align: left;
            font-size: 12px;
        }
        .order-details th {
            background-color: #FFEB3B;
            font-weight: bold;
        }
        .totals td {
            text-align: right;
            font-weight: bold;
            border: 0;
        }
        @media only screen and (max-width: 600px) {
            .email-container {
                padding: 10px;
            }
            .order-details th, .order-details td {
                font-size: 10px;
                padding: 5px;
            }
        }
    </style>
</head>
<body class="bg-light">
    <div class="container mt-4">
        <div class="email-container">
            <!-- Buyer and Order Info Section -->
            <div class="d-flex justify-content-between mb-4">
                <div class="col-12 col-md-6">
                    <p class="mb-1"><strong>Buyer Name:</strong> {{ ucfirst(strtolower($distributer_name->full_name)) }}</p>
                    <p class="mb-1"><strong>Address:</strong> {{ $distributer_name->address }}</p>
                    <p class="mb-1"><strong>Contact Person:</strong> {{ $distributer_name->phone }}</p>
                    <p class="mb-1"><strong>Email:</strong> {{ $distributer_name->email }}</p>
                    <p class="mb-1"><strong>GST No.:</strong> {{ $distributer_name->distributorDetail->gst_num }}</p>
                    @if($order->credit_days > 0)
                        <p class="text-muted">Payment Terms: Local Billing {{ $order->credit_days }} Days, IGST Billing {{ $order->credit_days + 5 }} Days Credit Limit.</p>
                    @endif
                </div>
                <div class="col-12 col-md-6 text-end">
                    <p class="mb-1"><strong>P O No.:</strong> {{ $order->po_number }}</p>
                    <p class="mb-1"><strong>Date:</strong> {{ $order->date }}</p>
                </div>
            </div>

            <!-- Order Table -->
            <table class="order-details table table-bordered table-striped table-sm">
                <thead class="table-warning">
                    <tr>
                        <th>Sr. No.</th>
                        <th colspan="2">Product Name</th>
                        <th>Quantity</th>
                        <th>Tax</th>
                        <th class="text-end">Price</th>
                        <th class="text-end">Total Basic</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $i = 1;
                        $sbTotal = $total_gst = 0;
                        $GstTotal = [];
                    @endphp
                    @foreach ($order->items as $item)
                    <tr>
                        <td>{{ $i++ }}</td>
                        <td colspan="2">{{ $item->product->model_num }} | {{ $item->product->product_name }} | {{ $item->product->master_cartoon }}</td>
                        <td class="text-center">{{ $item->quantity }}</td>
                        <td class="text-center">{{ $item->product->tex }}%</td>
                        <td class="text-end">&#8377; {{ number_format($item->price, 2) }}</td>
                        <td class="text-end">
                            @php
                                $Total = $item->quantity * $item->price;
                                $sbTotal += $Total;
                                $Gst = ($Total * $item->product->tex) / 100;
                                $total_gst += $Gst;
                                $GstTotal[$item->product->tex] = ($GstTotal[$item->product->tex] ?? 0) + $Gst;
                            @endphp
                            &#8377; {{ number_format($Total, 2) }}
                        </td>
                    </tr>
                    @endforeach

                    <!-- Total Basic Amount -->
                    <tr class="totals">
                        <td colspan="6" class="text-end">Total Basic Amount</td>
                        <td class="text-end">&#8377; {{ number_format($sbTotal, 2) }}</td>
                    </tr>

                    <!-- GST Totals -->
                    @foreach ($GstTotal as $key => $value)
                    <tr class="totals">
                        <td colspan="6" class="text-end">GST {{ $key }}%</td>
                        <td class="text-end">&#8377; {{ number_format($value, 2) }}</td>
                    </tr>
                    @endforeach

                    <!-- Round Off -->
                    @php
                        $total = $sbTotal + $total_gst;
                        $roundoff = round($total) - $total;
                    @endphp
                    <tr class="totals">
                        <td colspan="6" class="text-end">Round Off</td>
                        <td class="text-end">&#8377; {{ number_format($roundoff, 2) }}</td>
                    </tr>

                    <!-- Total Billing Amount -->
                    @php
                        $total_round = round($total);
                    @endphp
                    <tr class="totals">
                        <td colspan="6" class="text-end">Total Billing Amount</td>
                        <td class="text-end">&#8377; {{ number_format($total_round, 2) }}</td>
                    </tr>

                    @if (!$show)
                    <tr class="totals">
                        <td colspan="6">
                            <a href="{{ route('erp.order-status', ['status' => 'reject', 'id' => $order->id]) }}" style="background-color: red; color: white; padding: 5px 10px; text-decoration: none; display: inline-block;">Reject</a>
                        </td>
                        <td>
                            <a href="{{ route('erp.order-status', ['status' => 'accept', 'id' => $order->id]) }}" style="background-color: green; color: white; padding: 5px 10px; text-decoration: none; display: inline-block;">Accept</a>
                        </td>
                    </tr>
                    @endif
                        
                </tbody>
            </table>

        </div>
    </div>

    <!-- Include Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>
</body>
</html>
