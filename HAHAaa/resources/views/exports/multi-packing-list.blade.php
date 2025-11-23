<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Selected Packing List</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #333;
        }

        h2,
        h3 {
            text-align: center;
            margin: 0;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #007bff;
            margin-bottom: 20px;
            padding-bottom: 5px;
        }

        .order-section {
            margin-bottom: 30px;
            border: 1px solid #ccc;
            padding: 10px;
            border-radius: 6px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 6px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        .text-right {
            text-align: right;
        }

        .status {
            font-weight: bold;
        }

        .ready {
            color: green;
        }

        .insufficient {
            color: red;
        }
    </style>
</head>

<body>
    <div class="header">
        <h2>NATURA SYSTEM</h2>
        <h3>Selected Finished Goods Packing List</h3>
        <p>Generated on: {{ now()->format('M d, Y h:i A') }}</p>
    </div>

    @foreach($orders as $order)
        <div class="order-section">
            <h4>Order Code: <strong>{{ $order->transaction_code }}</strong></h4>
            <p>Product: <strong>{{ $order->product->product_name ?? 'N/A' }}</strong></p>
            <p>Order Date: {{ $order->created_at->format('M d, Y h:i A') }}</p>

            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Ordered Quantity</th>
                        <th>Available Stock</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{ $order->product->product_name ?? 'N/A' }}</td>
                        <td>{{ $order->order_quantity }}</td>
                        <td>{{ $order->product->product_stock ?? 0 }}</td>
                        <td
                            class="status {{ ($order->product->product_stock ?? 0) >= $order->order_quantity ? 'ready' : 'insufficient' }}">
                            {{ ($order->product->product_stock ?? 0) >= $order->order_quantity ? 'Ready for Packaging' : 'Insufficient Stock' }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    @endforeach

    <hr>
    <p style="text-align: center; font-size: 11px; color: #666;">
        Generated automatically by Natura System.
    </p>
</body>

</html>