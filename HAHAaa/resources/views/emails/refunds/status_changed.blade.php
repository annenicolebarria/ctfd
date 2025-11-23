<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Refund Request Update</title>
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

        .status-approved {
            background: #e8f5e8;
            color: #2e7d32;
        }

        .status-rejected {
            background: #ffebee;
            color: #d32f2f;
        }

        .status-pending {
            background: #fff3e0;
            color: #f57c00;
        }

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
    </style>
</head>

<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="logo">Natura System</div>
            <h1>Refund Request Update</h1>
            <span class="status-badge status-{{ strtolower($newStatus) }}">
                {{ strtoupper($newStatus) }}
            </span>
        </div>

        <!-- Message -->
        <div class="content">
            <p>Hello {{ $order->user->name }},</p>
            <p>Your refund request for <strong>{{ $order->product->product_name }}</strong> has been
                <strong>{{ strtoupper($newStatus) }}</strong>.</p>

            @if($newStatus === 'Approved')
                <div class="message">
                    ✅ Your refund has been approved and will be processed soon.
                    Please allow a few business days for the transaction to complete.
                </div>
            @elseif($newStatus === 'Rejected')
                <div class="message" style="background:#ffebee;border-left-color:#d32f2f;">
                    ❌ Unfortunately, your refund request was rejected.
                    If you need clarification, please contact our support team.
                </div>
            @else
                <div class="message" style="background:#fff3e0;border-left-color:#f57c00;">
                    ⏳ Your refund request is still under review.
                </div>
            @endif

            <!-- Order Details -->
            <div class="order-details">
                <h3>Refund Details</h3>
                <div class="detail-row">
                    <span class="detail-label">Transaction Code:</span>
                    <span class="detail-value">{{ $order->transaction_code }}</span>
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
                    <span class="detail-label">Previous Status:</span>
                    <span class="detail-value">{{ $oldStatus }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Reason:</span>
                    <span class="detail-value">{{ $order->refund_reason ?? $order->return_reason ?? 'N/A' }}</span>
                </div>
            </div>

            <p>Thank you for choosing <strong>Natura System</strong>.
                We appreciate your patience as we work to ensure your satisfaction.</p>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>This is an automated notification from Natura System.</p>
            <p>© {{ date('Y') }} Natura System. All rights reserved.</p>
        </div>
    </div>
</body>

</html>