<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://site-assets.fontawesome.com/releases/v6.4.0/css/all.css">
    <style>
        .modern-stepper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            position: relative;
        }

        .modern-step {
            text-align: center;
            flex: 1;
            position: relative;
            z-index: 2;
        }

        .modern-step .circle {
            width: 48px;
            height: 48px;
            line-height: 48px;
            border-radius: 50%;
            background: #ccc;
            color: #fff;
            margin: 0 auto 10px auto;
            font-size: 22px;
            box-shadow: 0 4px 16px rgba(79, 140, 255, 0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: box-shadow 0.3s, background 0.3s;
            border: 3px solid #fff;
            position: relative;
        }

        .modern-step.completed .circle {
            background: linear-gradient(135deg, #006400 60%, #0057b8 100%);
            box-shadow: 0 0 16px #00640055;
        }

        .modern-step.active .circle {
            background: linear-gradient(135deg, #0057b8 0%, #006400 100%);
            box-shadow: 0 0 24px #0057b888;
            animation: pulse 1s infinite alternate;
        }

        .modern-step.upcoming .circle {
            background: #e0e0e0;
            color: #aaa;
        }

        .modern-step-label {
            font-size: 14px;
            font-weight: 500;
            color: #222;
            margin-top: 8px;
        }

        .modern-step-line {
            height: 6px;
            background: #ccc;
            flex: 1;
            margin: 0 2px;
            border-radius: 3px;
            z-index: 1;
            position: relative;
            top: -24px;
            transition: background 0.3s;
        }

        .modern-step.completed~.modern-step-line {
            background: linear-gradient(90deg, #006400 0%, #0057b8 100%);
        }

        .modern-step .fa {
            font-size: 22px;
        }

        /* Timeline fade-in */
        .tracking-timeline {
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 0.8s 0.2s forwards;
        }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: none;
            }
        }

        .card,
        .card-header,
        .list-group,
        .list-group-item,
        .card .list-group-item {
            border: none !important;
            box-shadow: none !important;
        }

        .list-group-item {
            background: #f6f8fa !important;
            margin-bottom: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
            padding: 18px 22px;
            font-size: 1.07rem;
        }

        .card {
            background: #fff;
            box-shadow: 0 4px 32px rgba(0, 0, 0, 0.09);
            border-radius: 20px;
            padding-bottom: 10px;
        }

        .card-header {
            background: linear-gradient(90deg, #0057b8 0%, #006400 100%) !important;
            color: #fff !important;
            border-radius: 20px 20px 0 0 !important;
            font-size: 1.3rem;
            font-weight: 600;
            letter-spacing: 1px;
            padding: 18px 24px;
        }

        .list-group {
            border-radius: 14px;
        }

        .modern-step-label {
            margin-top: 8px;
        }

        .tracking-timeline ul.list-group {
            background: transparent;
        }
    </style>
</head>

<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <!-- Modern Delivery Status Progress Bar -->
                <div class="mb-4">
                    @php
                        $steps = [
                            ['label' => 'Process Order', 'icon' => 'fa-solid fa-gears'],
                            ['label' => 'Deliver', 'icon' => 'fa-solid fa-truck-fast'],
                            ['label' => 'Delivered', 'icon' => 'fa-solid fa-box-check'],
                            ['label' => 'Paid Order', 'icon' => 'fa-solid fa-money-check-dollar'],
                            ['label' => 'Completed', 'icon' => 'fa-solid fa-star'],
                        ];
                        $statusMap = [
                            'Pending' => 0,
                            'Processing Order' => 0,
                            'To Deliver' => 1,
                            'Delivered' => 2,
                            'Paid' => 3,
                            'Complete' => 4,
                        ];
                        $currentStep = $statusMap[$order->order_status] ?? 0;
                    @endphp
                    <div class="modern-stepper">
                        @foreach($steps as $i => $step)
                            <div
                                class="modern-step {{ $i < $currentStep ? 'completed' : ($i == $currentStep ? 'active' : '') }}">
                                <div class="circle">
                                    <i class="{{ $step['icon'] }}"></i>
                                </div>
                                <div class="modern-step-label">{{ $step['label'] }}</div>
                            </div>
                            @if($i < count($steps) - 1)
                                <div class="modern-step-line {{ $i < $currentStep ? 'completed' : '' }}"></div>
                            @endif
                        @endforeach
                    </div>
                </div>
                <!-- Tracking Number and Timeline (Sample) -->
                <div class="mb-4 tracking-timeline">
                    <div><strong>Tracking Number:</strong> {{ $order->tracking_number ?? 'N/A' }}</div>
                    <ul class="list-group mt-2">
                        {{-- Order placed --}}
                        @if($order->created_at)
                            <li class="list-group-item">
                                <span class="fw-bold">{{ $order->created_at->format('Y-m-d H:i') }}</span> - Order placed
                            </li>
                        @endif

                        {{-- Order paid --}}
                        @if($order->paid_at)
                            <li class="list-group-item">
                                <span class="fw-bold">{{ $order->paid_at->format('Y-m-d H:i') }}</span> - Order paid
                            </li>
                        @endif

                        {{-- Shipped out --}}
                        @if($order->shipped_at)
                            <li class="list-group-item">
                                <span class="fw-bold">{{ $order->shipped_at->format('Y-m-d H:i') }}</span> - Shipped out
                            </li>
                        @endif

                        {{-- In transit --}}
                        @if($order->in_transit_at)
                            <li class="list-group-item">
                                <span class="fw-bold">{{ $order->in_transit_at->format('Y-m-d H:i') }}</span> - In transit
                            </li>
                        @endif

                        {{-- Delivered --}}
                        @if($order->delivered_at)
                            <li class="list-group-item">
                                <span class="fw-bold">{{ $order->delivered_at->format('Y-m-d H:i') }}</span> - Delivered
                            </li>
                        @endif
                    </ul>

                </div>
                {{-- Order Information Card --}}
                <div class="card shadow mb-4">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Order Information</h4>
                    </div>
                    <div class="card-body">
                        <div class="row mb-2">
                            <div class="col-md-4 font-weight-bold">Transaction Code</div>
                            <div class="col-md-8">{{ $order->transaction_code }}</div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-md-4 font-weight-bold">Status</div>
                            <div class="col-md-8">{{ $order->order_status }}</div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-md-4 font-weight-bold">Product</div>
                            <div class="col-md-8">{{ $order->product->product_name ?? '-' }}</div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-md-4 font-weight-bold">Quantity</div>
                            <div class="col-md-8">{{ $order->order_quantity }}</div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-md-4 font-weight-bold">Total Amount</div>
                            <div class="col-md-8">&#8369;{{ number_format($order->order_total_amount, 2, '.', ',') }}
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-md-4 font-weight-bold">Order Date</div>
                            <div class="col-md-8">{{ $order->created_at->format('F j, Y g:i A') }}</div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-md-4 font-weight-bold">Payment Method</div>
                            <div class="col-md-8">{{ $order->order_payment_method }}</div>
                        </div>
                    </div>
                </div>

                {{-- Product Details Card --}}
                <div class="card shadow mb-4">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Product Details</h4>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-4">
                                @if($order->product->product_image)
                                    <img src="{{ asset('storage/' . $order->product->product_image) }}"
                                        alt="{{ $order->product->product_name }}" class="img-fluid rounded">
                                @else
                                    <img src="{{ asset('images/no-image.png') }}" alt="No Image" class="img-fluid rounded">
                                @endif
                            </div>
                            <div class="col-md-8">
                                <h5 class="mb-3">{{ $order->product->product_name }}</h5>
                                <p class="mb-2"><strong>Product Code:</strong> {{ $order->product->product_code }}</p>
                                <p class="mb-2"><strong>Price:</strong>
                                    &#8369;{{ number_format($order->product->product_price, 2, '.', ',') }}</p>
                                @if($order->product->product_old_price)
                                    <p class="mb-2"><strong>Original Price:</strong> <span
                                            class="text-decoration-line-through">&#8369;{{ number_format($order->product->product_old_price, 2, '.', ',') }}</span>
                                    </p>
                                @endif
                                <p class="mb-2"><strong>Description:</strong> {{ $order->product->product_description }}
                                </p>
                            </div>
                        </div>
                        <hr>
                        <h5 class="mb-3">Customization Details</h5>
                        <div class="row mb-2">
                            <div class="col-md-4 font-weight-bold">Tooth Type</div>
                            <div class="col-md-8">{{ $order->tooth_type ?: 'Not specified' }}</div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-md-4 font-weight-bold">Tooth Shade</div>
                            <div class="col-md-8">{{ $order->tooth_shade ?: 'Not specified' }}</div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-md-4 font-weight-bold">Jaw Side</div>
                            <div class="col-md-8">{{ $order->jaw_side ?: 'Not specified' }}</div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-md-4 font-weight-bold">Tooth Size</div>
                            <div class="col-md-8">{{ $order->tooth_size ?: 'Not specified' }}</div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-md-4 font-weight-bold">Additional Notes</div>
                            <div class="col-md-8">{{ $order->additional_notes ?: 'No additional notes' }}</div>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-3">
                    <a href="{{ url()->previous() }}" class="btn btn-secondary"><i class="fa fa-arrow-left"></i> Back to
                        Orders</a>
                </div>
            </div>
        </div>
    </div>
</body>

</html>