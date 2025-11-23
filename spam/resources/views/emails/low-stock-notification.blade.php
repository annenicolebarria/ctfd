<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Low Stock Alert</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .alert {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            color: #856404;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .product-info {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .stock-level {
            font-size: 18px;
            font-weight: bold;
            color: #dc3545;
        }
        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            font-size: 12px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Low Stock Alert - Natura System</h2>
        <p>Dear {{ $supplier->contact_person ?? $supplier->name }},</p>
    </div>

    <div class="alert">
        <strong>⚠️ URGENT: Low Stock Alert</strong><br>
        One of your supplied products is running low on stock and requires immediate attention.
    </div>

    <div class="product-info">
        <h3>Product Details:</h3>
        <p><strong>Product Name:</strong> {{ $product->product_name }}</p>
        <p><strong>Product Code:</strong> {{ $product->product_code }}</p>
        <p><strong>Current Stock:</strong> <span class="stock-level">{{ $currentStock }} units</span></p>
        <p><strong>Minimum Threshold:</strong> {{ $thresholdStock }} units</p>
        <p><strong>Shortage:</strong> {{ $thresholdStock - $currentStock }} units needed</p>
        @if($product->product_description)
        <p><strong>Description:</strong> {{ $product->product_description }}</p>
        @endif
    </div>

    <div>
        <h3>Action Required:</h3>
        <p>Please arrange to supply additional stock for the above product as soon as possible to avoid stockout situations.</p>
        
        <p>If you have any questions or need to discuss delivery schedules, please contact us immediately.</p>
    </div>

    <div class="footer">
        <p>This is an automated notification from Natura System.</p>
        <p>Generated on: {{ now()->format('F j, Y \a\t g:i A') }}</p>
    </div>
</body>
</html>
