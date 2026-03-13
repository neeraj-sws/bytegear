<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Print</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        h2, h3 {
            margin-bottom: 10px;
        }

        p {
            margin: 5px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            border: 1px solid black;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        .text-right {
            text-align: right;
        }

        .print-btn {
            margin-top: 15px;
            padding: 10px 15px;
            background: blue;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 16px;
            display: block;
            width: 100px;
            text-align: center;
        }

        @media print {
            .print-btn {
                display: none;
            }
        }
    </style>
</head>

<body>

    <h2>Order Details</h2>
    <p><strong>Party Name:</strong> {{ $order->distributor->full_name }}</p>
    <p><strong>PO Number:</strong> {{ $order->po_number }}</p>
    <p><strong>Credit Days:</strong> {{ $order->credit_days }}</p>
    <p><strong>Contact Person:</strong> {{ $distributer_name->phone }}</p>
    <p><strong>Email:</strong> {{ $distributer_name->email }}</p>
    <p><strong>GST Number:</strong> {{ $distributer_name->distributorDetail->gst_num }}</p>
    <p><strong>Address:</strong> {{  $distributer_name->distributorDetail->shop_address ?? 'NA' }}</p>

    <h3>Order Items</h3>
    <table>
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
            @php $totalBasicAmount = 0; @endphp
            @foreach ($order->items as $index => $item)
                @php $totalBasicAmount += $item->total_price; @endphp
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->product->product_name ?? 'NA' }}</td>
                    <td>{{ $item->product->master_cartoon ?? 'NA' }}</td>
                    <td>{{ $item->quantity ?? 'NA' }}</td>
                    <td>{{ $item->product->tex ?? 'NA' }}%</td>
                    <td>₹{{ number_format($item->product->price, 2) ?? 'NA' }}</td>
                    <td>₹{{ number_format($item->total_price, 2) ?? 'NA' }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="6" class="text-right">Total Basic Amount:</th>
                <th class="text-right">₹{{ number_format($totalBasicAmount, 2) }}</th>
            </tr>
            <tr>
                <th colspan="6" class="text-right">GST 18% :</th>
                <th class="text-right">₹{{ $totalBasicAmount * 0.18 }}</th>
            </tr>
            <tr>
                <th colspan="6" class="text-right">Round Off:</th>
                <th class="text-right">₹{{ number_format(round($totalBasicAmount * 1.18) - ($totalBasicAmount * 1.18), 2) }}</th>
            </tr>
            <tr>
                <th colspan="6" class="text-right"><strong>Total Amount:</strong></th>
                <th class="text-right"><strong>₹{{ number_format(round($totalBasicAmount * 1.18,2)) }}</strong></th>
            </tr>
        </tfoot>
    </table>

    <button class="print-btn" onclick="window.print()">Print</button>

</body>

</html>
