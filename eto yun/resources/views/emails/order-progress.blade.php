<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Progress Update</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f8f9fa;
        }
        .container {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #e9ecef;
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #007aff;
            margin-bottom: 10px;
        }
        .status-badge {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 14px;
            letter-spacing: 0.5px;
        }
        .status-pending { background: #fff3e0; color: #f57c00; }
        .status-processing { background: #e3f2fd; color: #1976d2; }
        .status-to-deliver { background: #e8f5e8; color: #2e7d32; }
        .status-delivered { background: #e8f5e8; color: #2e7d32; }
        .status-paid { background: #e8f5e8; color: #2e7d32; }
        .status-completed { background: #e8f5e8; color: #2e7d32; }
        .status-cancelled { background: #ffebee; color: #d32f2f; }
        
        .content {
            margin-bottom: 30px;
        }
        .order-details {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding: 8px 0;
            border-bottom: 1px solid #e9ecef;
        }
        .detail-row:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }
        .detail-label {
            font-weight: 600;
            color: #666;
        }
        .detail-value {
            color: #333;
        }
        .message {
            background: #e3f2fd;
            border-left: 4px solid #007aff;
            padding: 15px;
            margin: 20px 0;
            border-radius: 0 8px 8px 0;
        }
        .footer {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid #e9ecef;
            color: #666;
            font-size: 14px;
        }
        .btn {
            display: inline-block;
            padding: 12px 24px;
            background: #007aff;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            margin: 20px 0;
        }
        .btn:hover {
            background: #0056cc;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">Natura System</div>
            <h1>{{ $notification->title }}</h1>
            <span class="status-badge status-{{ strtolower(str_replace(' ', '-', $status)) }}">
                {{ $status }}
            </span>
        </div>

        <div class="content">
            @if($isAdmin)
                <p><strong>Admin Alert:</strong> Order status has been updated and requires your attention.</p>
            @else
                <p>Hello {{ $order->user->name }},</p>
                <p>We have an update regarding your order. Here are the details:</p>
            @endif

            <div class="message">
                <strong>Update Message:</strong><br>
                {{ $notification->message }}
            </div>

            <div class="order-details">
                <h3>Order Details</h3>
                <div class="detail-row">
                    <span class="detail-label">Order Number:</span>
                    <span class="detail-value">#{{ $order->transaction_code }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Customer:</span>
                    <span class="detail-value">{{ $order->user->name }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Product:</span>
                    <span class="detail-value">{{ $order->product->product_name }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Quantity:</span>
                    <span class="detail-value">{{ $order->order_quantity }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Total Amount:</span>
                    <span class="detail-value">₱{{ number_format($order->order_total_amount, 2) }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Order Date:</span>
                    <span class="detail-value">{{ $order->created_at->format('F j, Y g:i A') }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Current Status:</span>
                    <span class="detail-value">{{ $status }}</span>
                </div>
            </div>

            @if(!$isAdmin)
                <p>Thank you for choosing Natura System. If you have any questions, please don't hesitate to contact us.</p>
            @endif
        </div>

        <div class="footer">
            <p>This is an automated notification from Natura System.</p>
            <p>© {{ date('Y') }} Natura System. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
