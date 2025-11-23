<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Order Progress Update</title>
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
        .status-in-progress { background: #e3f2fd; color: #1976d2; }
        .status-completed { background: #e8f5e8; color: #2e7d32; }
        .status-cancelled { background: #ffebee; color: #d32f2f; }
        
        .content {
            margin-bottom: 30px;
        }
        .job-order-details {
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
        .priority-high { color: #d32f2f; font-weight: bold; }
        .priority-urgent { color: #d32f2f; font-weight: bold; background: #ffebee; padding: 2px 6px; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">Natura System</div>
            <h1>{{ $notification->title }}</h1>
            <span class="status-badge status-{{ str_replace('_', '-', $status) }}">
                {{ ucfirst(str_replace('_', ' ', $status)) }}
            </span>
        </div>

        <div class="content">
            <p><strong>Admin Alert:</strong> Job order status has been updated and requires your attention.</p>

            <div class="message">
                <strong>Update Message:</strong><br>
                {{ $notification->message }}
            </div>

            <div class="job-order-details">
                <h3>Job Order Details</h3>
                <div class="detail-row">
                    <span class="detail-label">Job Order Reference:</span>
                    <span class="detail-value">#{{ $jobOrder->order_reference }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Customer:</span>
                    <span class="detail-value">{{ $jobOrder->customer_name }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Priority:</span>
                    <span class="detail-value {{ $jobOrder->priority === 'urgent' ? 'priority-urgent' : ($jobOrder->priority === 'high' ? 'priority-high' : '') }}">
                        {{ ucfirst($jobOrder->priority) }}
                    </span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Due Date:</span>
                    <span class="detail-value">{{ $jobOrder->due_date->format('F j, Y g:i A') }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Total Items:</span>
                    <span class="detail-value">{{ $jobOrder->total_items }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Created By:</span>
                    <span class="detail-value">{{ $jobOrder->creator->name ?? 'Unknown' }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Created Date:</span>
                    <span class="detail-value">{{ $jobOrder->created_at->format('F j, Y g:i A') }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Current Status:</span>
                    <span class="detail-value">{{ ucfirst(str_replace('_', ' ', $status)) }}</span>
                </div>
                @if($jobOrder->description)
                <div class="detail-row">
                    <span class="detail-label">Description:</span>
                    <span class="detail-value">{{ $jobOrder->description }}</span>
                </div>
                @endif
            </div>

            <p>Please review the job order details and take appropriate action if needed.</p>
        </div>

        <div class="footer">
            <p>This is an automated notification from Natura System.</p>
            <p>© {{ date('Y') }} Natura System. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
