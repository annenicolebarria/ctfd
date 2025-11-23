@php
    use Illuminate\Support\Facades\Storage;
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Details (Admin View)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        /* Apple-style Design System */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            color: #1d1d1f;
            line-height: 1.6;
        }

        .apple-orders-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }

        /* Header Section */
        .apple-page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 2rem;
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(0, 0, 0, 0.04);
        }

        .apple-page-title h1 {
            font-size: 2.5rem;
            font-weight: 700;
            color: #1d1d1f;
            margin-bottom: 0.5rem;
        }

        .apple-page-subtitle {
            font-size: 1.1rem;
            color: #86868b;
            margin: 0;
        }

        .apple-page-stats {
            display: flex;
            gap: 1.5rem;
        }

        .apple-stat-card {
            background: linear-gradient(135deg, #007aff, #5856d6);
            color: white;
            padding: 1.5rem;
            border-radius: 16px;
            text-align: center;
            min-width: 140px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(0, 0, 0, 0.04);
        }

        .apple-stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: white;
            margin-bottom: 0.25rem;
        }

        .apple-stat-label {
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.8);
            font-weight: 500;
        }

        /* Order Card */
        .apple-order-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(0, 0, 0, 0.04);
            margin-bottom: 2rem;
        }

        .apple-order-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 2rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid #f2f2f7;
        }

        .apple-order-code {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1d1d1f;
            display: block;
        }

        .apple-order-date {
            font-size: 1rem;
            color: #86868b;
            margin-top: 0.5rem;
            display: block;
        }

        .apple-status-badge {
            padding: 0.75rem 1.5rem;
            border-radius: 25px;
            font-size: 0.9rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .apple-order-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .apple-section {
            background: #f8f9fa;
            border-radius: 16px;
            padding: 1.5rem;
        }

        .apple-section-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #1d1d1f;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .apple-section-icon {
            width: 20px;
            height: 20px;
            color: #007aff;
        }

        .apple-detail-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            padding: 0.75rem 0;
            border-bottom: 1px solid #e5e5e7;
        }

        .apple-detail-row:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }

        .apple-detail-label {
            font-size: 0.9rem;
            color: #86868b;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .apple-detail-value {
            font-size: 1rem;
            color: #1d1d1f;
            font-weight: 600;
        }

        .apple-product-section {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            border-radius: 16px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .apple-product-info {
            display: flex;
            gap: 1.5rem;
            align-items: flex-start;
        }

        .apple-product-image {
            width: 120px;
            height: 120px;
            border-radius: 12px;
            object-fit: cover;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .apple-product-details {
            flex: 1;
        }

        .apple-product-name {
            font-size: 1.25rem;
            font-weight: 600;
            color: #1d1d1f;
            margin-bottom: 0.5rem;
        }

        .apple-product-price {
            font-size: 1.5rem;
            font-weight: 700;
            color: #30d158;
            margin-bottom: 1rem;
        }

        .apple-customization-section {
            background: linear-gradient(135deg, #e3f2fd, #f0f8ff);
            border: 1px solid #bbdefb;
            border-radius: 16px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .apple-customization-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }

        .apple-customization-item {
            background: white;
            padding: 1rem;
            border-radius: 12px;
            border: 1px solid #e3f2fd;
        }

        .apple-customization-label {
            font-size: 0.8rem;
            color: #1976d2;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.5rem;
        }

        .apple-customization-value {
            font-size: 1rem;
            color: #1d1d1f;
            font-weight: 600;
        }

        .apple-actions {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-top: 2rem;
        }

        .apple-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 1rem 2rem;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
            font-family: inherit;
            white-space: nowrap;
        }

        .apple-btn-icon {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
        }

        .apple-btn-primary {
            background: #007aff;
            color: white;
        }

        .apple-btn-primary:hover {
            background: #0056cc;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 122, 255, 0.3);
        }

        .apple-btn-secondary {
            background: #5856d6;
            color: white;
        }

        .apple-btn-secondary:hover {
            background: #4c4acf;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(88, 86, 214, 0.3);
        }

        .apple-btn-outline {
            background: transparent;
            color: #007aff;
            border: 2px solid #007aff;
        }

        .apple-btn-outline:hover {
            background: #007aff;
            color: white;
            transform: translateY(-2px);
        }

        /* Status Badge Colors */
        .apple-status-pending { background: #fff3e0; color: #f57c00; }
        .apple-status-processing { background: #e3f2fd; color: #1976d2; }
        .apple-status-to-deliver { background: #e8f5e8; color: #2e7d32; }
        .apple-status-delivered { background: #e8f5e8; color: #2e7d32; }
        .apple-status-paid { background: #e8f5e8; color: #2e7d32; }
        .apple-status-completed { background: #e8f5e8; color: #2e7d32; }
        .apple-status-cancelled { background: #ffebee; color: #d32f2f; }

        /* Responsive Design */
        @media (max-width: 768px) {
            .apple-orders-container {
                padding: 1rem;
            }
            
            .apple-page-header {
                flex-direction: column;
                gap: 1.5rem;
            }
            
            .apple-page-stats {
                width: 100%;
                justify-content: space-between;
            }
            
            .apple-order-content {
                grid-template-columns: 1fr;
            }
            
            .apple-product-info {
                flex-direction: column;
                text-align: center;
            }
            
            .apple-customization-grid {
                grid-template-columns: 1fr;
            }
            
            .apple-actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
<div class="apple-orders-container">
    <!-- Header Section -->
    <div class="apple-page-header">
        <div class="apple-page-title">
            <h1>Order Details</h1>
            <p class="apple-page-subtitle">Complete order information and tracking</p>
        </div>
        <div class="apple-page-stats">
            <div class="apple-stat-card">
                <div class="apple-stat-value">#{{ $order->id }}</div>
                <div class="apple-stat-label">Order ID</div>
            </div>
            <div class="apple-stat-card">
                <div class="apple-stat-value">₱{{ number_format($order->order_total_amount, 0) }}</div>
                <div class="apple-stat-label">Total Amount</div>
            </div>
        </div>
    </div>

    <!-- Main Order Card -->
    <div class="apple-order-card">
        <!-- Order Header -->
        <div class="apple-order-header">
            <div>
                <span class="apple-order-code">{{ $order->transaction_code }}</span>
                <span class="apple-order-date">{{ $order->created_at->format('F j, Y g:i A') }}</span>
            </div>
            <div class="apple-status-badge apple-status-{{ strtolower(str_replace(' ', '-', $order->order_status)) }}">
                {{ $order->order_status }}
            </div>
        </div>

        <!-- Order Content -->
        <div class="apple-order-content">
            <!-- Customer Information -->
            <div class="apple-section">
                <div class="apple-section-title">
                    <i class="fas fa-user apple-section-icon"></i>
                    Customer Information
                </div>
                <div class="apple-detail-row">
                    <span class="apple-detail-label">Name</span>
                    <span class="apple-detail-value">{{ $order->user->name }}</span>
                </div>
                <div class="apple-detail-row">
                    <span class="apple-detail-label">Email</span>
                    <span class="apple-detail-value">{{ $order->user->email }}</span>
                </div>
                <div class="apple-detail-row">
                    <span class="apple-detail-label">Location</span>
                    <span class="apple-detail-value">{{ $order->user->user_location }}</span>
                </div>
                <div class="apple-detail-row">
                    <span class="apple-detail-label">Phone</span>
                    <span class="apple-detail-value">{{ $order->user->phone_number ?? 'Not provided' }}</span>
                </div>
            </div>

            <!-- Order Information -->
            <div class="apple-section">
                <div class="apple-section-title">
                    <i class="fas fa-shopping-cart apple-section-icon"></i>
                    Order Information
                </div>
                <div class="apple-detail-row">
                    <span class="apple-detail-label">Quantity</span>
                    <span class="apple-detail-value">{{ $order->order_quantity }}</span>
                </div>
                <div class="apple-detail-row">
                    <span class="apple-detail-label">Payment Method</span>
                    <span class="apple-detail-value">{{ $order->order_payment_method }}</span>
                </div>
                <div class="apple-detail-row">
                    <span class="apple-detail-label">Order Date</span>
                    <span class="apple-detail-value">{{ $order->created_at->format('M j, Y') }}</span>
                </div>
                @if($order->courier)
                <div class="apple-detail-row">
                    <span class="apple-detail-label">Courier</span>
                    <span class="apple-detail-value">{{ $order->courier }}</span>
                </div>
                @endif
                @if($order->courierAdmin)
                <div class="apple-detail-row">
                    <span class="apple-detail-label">Courier Admin</span>
                    <span class="apple-detail-value">{{ $order->courierAdmin->name }}</span>
                </div>
                @endif
            </div>
        </div>

        <!-- Product Details Section -->
        <div class="apple-product-section">
            <div class="apple-section-title">
                <i class="fas fa-box apple-section-icon"></i>
                Product Details
            </div>
            <div class="apple-product-info">
                <div>
                    @if($order->product->product_image)
                        @php
                            $imagePath = $order->product->product_image;
                            
                            // Check if it's a full URL
                            if (filter_var($imagePath, FILTER_VALIDATE_URL)) {
                                $imageUrl = $imagePath;
                            }
                            // Check if file exists in storage
                            elseif (Storage::exists($imagePath)) {
                                $imageUrl = Storage::url($imagePath);
                            }
                            // Check if file exists in public storage
                            else {
                                $publicPath = 'storage/' . str_replace('public/', '', $imagePath);
                                if (file_exists(public_path($publicPath))) {
                                    $imageUrl = asset($publicPath);
                                } else {
                                    $imageUrl = url($imagePath);
                                }
                            }
                        @endphp
                        <img src="{{ $imageUrl }}" alt="{{ $order->product->product_name }}" class="apple-product-image" 
                             onerror="this.src='{{ asset('images/no-image.png') }}'">
                    @else
                        <img src="{{ asset('images/no-image.png') }}" alt="No Image" class="apple-product-image">
                    @endif
                </div>
                <div class="apple-product-details">
                    <div class="apple-product-name">{{ $order->product->product_name }}</div>
                    <div class="apple-product-price">₱{{ number_format($order->product->product_price, 2, '.', ',') }}</div>
                    
                    <div class="apple-detail-row">
                        <span class="apple-detail-label">Product Code</span>
                        <span class="apple-detail-value">{{ $order->product->product_code }}</span>
                    </div>
                    @if($order->product->product_old_price)
                    <div class="apple-detail-row">
                        <span class="apple-detail-label">Original Price</span>
                        <span class="apple-detail-value" style="text-decoration: line-through; color: #86868b;">₱{{ number_format($order->product->product_old_price, 2, '.', ',') }}</span>
                    </div>
                    @endif
                    <div class="apple-detail-row">
                        <span class="apple-detail-label">Stock</span>
                        <span class="apple-detail-value">{{ $order->product->product_stock }}</span>
                    </div>
                    <div class="apple-detail-row">
                        <span class="apple-detail-label">Status</span>
                        <span class="apple-detail-value">{{ $order->product->product_status }}</span>
                    </div>
                    @if($order->product->product_description)
                    <div class="apple-detail-row">
                        <span class="apple-detail-label">Description</span>
                        <span class="apple-detail-value">{{ $order->product->product_description }}</span>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Customization Details Section -->
        <div class="apple-customization-section">
            <div class="apple-section-title">
                <i class="fas fa-cogs apple-section-icon"></i>
                Customization Details
            </div>
            <div class="apple-customization-grid">
                <div class="apple-customization-item">
                    <div class="apple-customization-label">Tooth Type</div>
                    <div class="apple-customization-value">{{ $order->tooth_type ?: 'Not specified' }}</div>
                </div>
                <div class="apple-customization-item">
                    <div class="apple-customization-label">Tooth Shade</div>
                    <div class="apple-customization-value">{{ $order->tooth_shade ?: 'Not specified' }}</div>
                </div>
                <div class="apple-customization-item">
                    <div class="apple-customization-label">Jaw Side</div>
                    <div class="apple-customization-value">{{ $order->jaw_side ?: 'Not specified' }}</div>
                </div>
                <div class="apple-customization-item">
                    <div class="apple-customization-label">Tooth Size</div>
                    <div class="apple-customization-value">{{ $order->tooth_size ?: 'Not specified' }}</div>
                </div>
                @if($order->additional_notes)
                <div class="apple-customization-item" style="grid-column: 1 / -1;">
                    <div class="apple-customization-label">Additional Notes</div>
                    <div class="apple-customization-value">{{ $order->additional_notes }}</div>
                </div>
                @endif
            </div>
        </div>

        @if($order->order_status === 'Cancelled')
        <!-- Cancellation Details Section -->
        <div class="apple-section" style="background: linear-gradient(135deg, #ffebee, #ffcdd2); border: 1px solid #ffcdd2;">
            <div class="apple-section-title">
                <i class="fas fa-times-circle apple-section-icon" style="color: #d32f2f;"></i>
                Cancellation Details
            </div>
            <div class="apple-detail-row">
                <span class="apple-detail-label">Cancellation Reason</span>
                <span class="apple-detail-value">{{ $order->return_reason }}</span>
            </div>
            <div class="apple-detail-row">
                <span class="apple-detail-label">Cancelled By</span>
                <span class="apple-detail-value">{{ $order->return_processed_by ? 'Admin' : 'Customer' }}</span>
            </div>
            <div class="apple-detail-row">
                <span class="apple-detail-label">Cancellation Date</span>
                <span class="apple-detail-value">{{ $order->return_processed_at ? $order->return_processed_at->format('F j, Y g:i A') : $order->return_requested_at->format('F j, Y g:i A') }}</span>
            </div>
        </div>
        @endif

        <!-- Actions -->
        <div class="apple-actions">
            <a href="{{ url()->previous() }}" class="apple-btn apple-btn-outline">
                <i class="fas fa-arrow-left apple-btn-icon"></i>
                Back to Orders
            </a>
            <a href="{{ route('admin.orders') }}" class="apple-btn apple-btn-primary">
                <i class="fas fa-list apple-btn-icon"></i>
                All Orders
            </a>
        </div>
    </div>
</div>
</body>
</html>