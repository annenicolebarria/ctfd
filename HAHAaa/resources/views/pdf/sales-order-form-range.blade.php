<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Sales Order Forms (Date Range)</title>
    <style>
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 12px;
            background: #f8fafd;
        }
        .sof-container {
            background: #fff;
            border: 2px solid #7ed6f7;
            border-radius: 8px;
            max-width: 800px;
            margin: 30px auto 30px auto;
            padding: 32px 32px 24px 32px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.07);
            page-break-after: always;
        }
        .header {
            text-align: center;
            margin-bottom: 18px;
        }
        .company-name {
            font-size: 22px;
            font-weight: bold;
            color: #1a237e;
            margin-bottom: 2px;
        }
        .company-info {
            font-size: 12px;
            color: #333;
            margin-bottom: 8px;
        }
        .document-title {
            font-size: 20px;
            color: #f9a825;
            font-weight: bold;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }
        .sof-meta {
            width: 100%;
            margin-bottom: 18px;
        }
        .sof-meta td {
            font-size: 12px;
            padding: 2px 6px;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }
        .info-table th, .info-table td {
            border: 1px solid #b2ebf2;
            padding: 6px 8px;
            font-size: 12px;
        }
        .info-table th {
            background: #e0f7fa;
            color: #0277bd;
            font-weight: bold;
            text-align: left;
        }
        .info-table td {
            background: #fafdff;
        }
        .totals-table {
            width: 100%;
            margin-top: 10px;
            border-collapse: collapse;
        }
        .totals-table td {
            font-size: 12px;
            padding: 4px 8px;
        }
        .totals-table .label {
            text-align: right;
            color: #333;
        }
        .totals-table .value {
            text-align: right;
            font-weight: bold;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 11px;
            color: #888;
        }
        .grand-total {
            font-size: 18px;
            font-weight: bold;
            color: #1a237e;
            text-align: right;
            margin-top: 40px;
        }
    </style>
</head>
<body>
    @php $overallTotal = 0; @endphp
    @foreach($salesHistories as $salesHistory)
    <div class="sof-container">
        <div class="header">
            <div class="company-name">NATURA SMILES INC.</div>
            <div class="company-info">
                Filinvest Technology Park, Ciudad de Calamba, Punta, Calamba, Philippines<br>
                Phone: 0917 186 5354
            </div>
            <div class="document-title">SALES ORDER</div>
        </div>
        <table class="sof-meta">
            <tr>
                <td><strong>Date:</strong> {{ $salesHistory->created_at->format('F d, Y') }}</td>
                <td><strong>SOF #:</strong> {{ $salesHistory->sof_number }}</td>
                <td><strong>Status:</strong> {{ ucfirst($salesHistory->status) }}</td>
            </tr>
        </table>
        <table class="sof-meta">
            <tr>
                <td><strong>TO:</strong> {{ $salesHistory->user->name }}</td>
                <td><strong>SHIP TO:</strong> {{ $salesHistory->user->address ?? '-' }}</td>
            </tr>
        </table>
        <table class="sof-meta">
            <tr>
                <td><strong>Salesperson:</strong> Natura Smiles</td>
                <td><strong>Shipping Method:</strong> Ground Shipping</td>
                <td><strong>Payment Terms:</strong> Cash On Delivery</td>
                @if($salesHistory->order && $salesHistory->order->order_status === 'delivered')
                <td><strong>Delivery Date:</strong> {{ $salesHistory->order->updated_at->format('F d, Y') }}</td>
                @endif
            </tr>
        </table>
        <table class="info-table">
            <thead>
                <tr>
                    <th>QUANTITY</th>
                    <th>ITEM #</th>
                    <th>DESCRIPTION</th>
                    <th>UNIT PRICE</th>
                    <th>DISCOUNT</th>
                    <th>LINE TOTAL</th>
                </tr>
            </thead>
            <tbody>
                @foreach($salesHistory->salesOrderForms as $sof)
                <tr>
                    <td>{{ $sof->quantity }}</td>
                    <td>{{ $sof->product->id }}</td>
                    <td>{{ $sof->product->product_name }}</td>
                    <td>₱ {{ number_format($sof->unit_price, 2) }}</td>
                    <td>₱ {{ number_format(0, 2) }}</td>
                    <td>₱ {{ number_format($sof->total_price, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <table class="totals-table">
            <tr>
                <td class="label">Total Discount:</td>
                <td class="value">₱ {{ number_format(0, 2) }}</td>
            </tr>
            <tr>
                <td class="label">Subtotal:</td>
                <td class="value">₱ {{ number_format($salesHistory->total_amount, 2) }}</td>
            </tr>
            <tr>
                <td class="label">Sales Tax:</td>
                <td class="value">₱ {{ number_format(0, 2) }}</td>
            </tr>
            <tr>
                <td class="label">Total:</td>
                <td class="value">₱ {{ number_format($salesHistory->total_amount, 2) }}</td>
            </tr>
        </table>
        <div class="footer">
            Value all checks payable to Natura Smiles Inc.<br>
            THANK YOU FOR YOUR BUSINESS!
        </div>
    </div>
    @php $overallTotal += $salesHistory->total_amount; @endphp
    @endforeach
    <div class="grand-total">
        Grand Total for All Sales: ₱ {{ number_format($overallTotal, 2) }}
    </div>
</body>
</html> 