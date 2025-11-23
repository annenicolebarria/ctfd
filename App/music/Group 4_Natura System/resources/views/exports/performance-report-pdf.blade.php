<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Performance Report</title>
    <style>
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 11px;
            line-height: 1.4;
            color: #333;
            margin: 0;
            padding: 0;
            background: #f8f9fa;
        }
        .container {
            max-width: 100%;
            margin: 0;
            padding: 20px;
            background: #fff;
        }
        .header {
            text-align: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 3px solid #007bff;
        }
        .header h1 {
            font-size: 24px;
            font-weight: bold;
            color: #007bff;
            margin-bottom: 5px;
            letter-spacing: 1px;
        }
        .header p {
            font-size: 11px;
            color: #666;
            margin-bottom: 10px;
        }
        .company-name {
            font-size: 24px;
            font-weight: bold;
            color: #007bff;
            margin-bottom: 5px;
            letter-spacing: 1px;
        }
        .company-info {
            font-size: 11px;
            color: #666;
            margin-bottom: 10px;
        }
        .document-title {
            font-size: 18px;
            color: #28a745;
            font-weight: bold;
            margin-top: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .report-meta {
            width: 100%;
            margin-bottom: 20px;
            background: #f8f9fa;
            padding: 10px;
            border-radius: 5px;
        }
        .report-meta td {
            font-size: 10px;
            padding: 3px 8px;
            vertical-align: top;
        }
        .content {
            padding: 0;
        }
        .section {
            margin-bottom: 25px;
        }
        .section h2 {
            font-size: 14px;
            color: #007bff;
            font-weight: bold;
            margin: 25px 0 12px 0;
            padding: 8px 0;
            border-bottom: 2px solid #007bff;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #e9ecef;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            padding: 12px;
            text-align: center;
        }
        .stat-value {
            font-size: 18px;
            font-weight: bold;
            color: #28a745;
            margin-bottom: 5px;
        }
        .stat-label {
            font-size: 10px;
            color: #6c757d;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 10px;
        }
        .table th, .table td {
            border: 1px solid #dee2e6;
            padding: 8px 10px;
            text-align: left;
        }
        .table th {
            background: #007bff;
            color: white;
            font-weight: bold;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .table td {
            background: #fff;
            font-size: 10px;
        }
        .table tr:nth-child(even) td {
            background: #f8f9fa;
        }
        .badge {
            display: inline-block;
            padding: 2px 6px;
            font-size: 9px;
            font-weight: bold;
            border-radius: 3px;
            color: white;
        }
        .badge-success { background-color: #28a745; }
        .badge-info { background-color: #17a2b8; }
        .badge-warning { background-color: #ffc107; color: #212529; }
        .badge-danger { background-color: #dc3545; }
        .metric-value {
            font-weight: bold;
            color: #28a745;
        }
        .revenue-value {
            font-weight: bold;
            color: #dc3545;
            text-align: right;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 9px;
            color: #6c757d;
            border-top: 1px solid #dee2e6;
            padding-top: 10px;
        }
        .page-break {
            page-break-before: always;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .mb-0 {
            margin-bottom: 0;
        }
        .mt-3 {
            margin-top: 1rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="company-name">NATURA SMILES INC.</div>
            <div class="company-info">
                Filinvest Technology Park, Ciudad de Calamba, Punta, Calamba, Philippines<br>
                Phone: 0917 186 5354
            </div>
            <div class="document-title">PERFORMANCE REPORT</div>
            <table class="report-meta">
                <tr>
                    <td><strong>Generated Date:</strong> {{ $data['generated_at'] }}</td>
                    <td><strong>Generated By:</strong> {{ $data['generated_by'] }}</td>
                    <td><strong>Report Period:</strong> {{ $data['date_from'] }} to {{ $data['date_to'] }}</td>
                </tr>
            </table>
        </div>

        <!-- Content -->
        <div class="content">
            <!-- Overview Statistics -->
            <div class="section">
                <h2>Overview Statistics</h2>
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-value">{{ number_format($data['overview']['total_orders']) }}</div>
                        <div class="stat-label">Total Orders</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value revenue-value">₱{{ number_format($data['overview']['total_revenue'], 2) }}</div>
                        <div class="stat-label">Total Revenue</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value revenue-value">₱{{ number_format($data['overview']['average_order_value'], 2) }}</div>
                        <div class="stat-label">Average Order Value</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value">{{ number_format($data['overview']['total_job_orders']) }}</div>
                        <div class="stat-label">Total Job Orders</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value">{{ number_format($data['overview']['active_users']) }}</div>
                        <div class="stat-label">Active Users</div>
                    </div>
                </div>
            </div>

            <!-- Order Status Breakdown -->
            <div class="section">
                <h2>Order Status Breakdown</h2>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Status</th>
                            <th>Count</th>
                            <th>Percentage</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data['order_status_breakdown'] as $status => $count)
                        <tr>
                            <td>
                                <span class="badge badge-{{ $status === 'Paid' ? 'success' : ($status === 'Pending' ? 'warning' : ($status === 'Cancelled' ? 'danger' : 'info')) }}">
                                    {{ $status }}
                                </span>
                            </td>
                            <td><span class="metric-value">{{ number_format($count) }}</span></td>
                            <td><span class="metric-value">{{ $data['overview']['total_orders'] > 0 ? round(($count / $data['overview']['total_orders']) * 100, 2) : 0 }}%</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Job Order Status Breakdown -->
            <div class="section">
                <h2>Job Order Status Breakdown</h2>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Status</th>
                            <th>Count</th>
                            <th>Percentage</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data['job_order_status_breakdown'] as $status => $count)
                        <tr>
                            <td>
                                <span class="badge badge-{{ $status === 'Completed' ? 'success' : ($status === 'In progress' ? 'warning' : ($status === 'Cancelled' ? 'danger' : 'info')) }}">
                                    {{ $status }}
                                </span>
                            </td>
                            <td><span class="metric-value">{{ number_format($count) }}</span></td>
                            <td><span class="metric-value">{{ $data['overview']['total_job_orders'] > 0 ? round(($count / $data['overview']['total_job_orders']) * 100, 2) : 0 }}%</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Top Performing Users -->
            <div class="section page-break">
                <h2>Top Performing Users</h2>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Rank</th>
                            <th>User Name</th>
                            <th>Email</th>
                            <th>Total Orders</th>
                            <th>Total Spent</th>
                            <th>Average Order Value</th>
                            <th>Last Order Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data['top_users'] as $index => $user)
                        <tr>
                            <td>
                                @if($index < 3)
                                    <span class="badge badge-{{ $index === 0 ? 'success' : ($index === 1 ? 'warning' : 'info') }}">
                                        #{{ $index + 1 }}
                                    </span>
                                @else
                                    <span class="metric-value">#{{ $index + 1 }}</span>
                                @endif
                            </td>
                            <td><strong>{{ $user['name'] }}</strong></td>
                            <td>{{ $user['email'] }}</td>
                            <td><span class="metric-value">{{ number_format($user['order_count']) }}</span></td>
                            <td class="revenue-value">₱{{ number_format($user['total_spent'], 2) }}</td>
                            <td class="revenue-value">₱{{ number_format($user['average_order_value'], 2) }}</td>
                            <td><span class="badge badge-info">{{ $user['last_order_date'] }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Daily Performance Data -->
            <div class="section">
                <h2>Daily Performance Data</h2>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Orders Count</th>
                            <th>Revenue (₱)</th>
                            <th>Job Orders Count</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data['daily_performance'] as $day)
                        <tr>
                            <td><strong>{{ $day['date'] }}</strong></td>
                            <td><span class="metric-value">{{ number_format($day['orders_count']) }}</span></td>
                            <td class="revenue-value">₱{{ number_format($day['revenue'], 2) }}</td>
                            <td><span class="metric-value">{{ number_format($day['job_orders_count']) }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p class="mb-0">This report was generated automatically by the Natura System Performance Management module.</p>
            <p class="mb-0 mt-3">© {{ date('Y') }} Natura System. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
