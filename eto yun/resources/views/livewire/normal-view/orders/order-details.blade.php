<div wire:poll.5s>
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
            }

            .modern-step {
                text-align: center;
                flex: 1;
            }

            .modern-step .circle {
                width: 48px;
                height: 48px;
                border-radius: 50%;
                background: #ccc;
                color: #fff;
                margin: 0 auto 10px auto;
                font-size: 22px;
                display: flex;
                align-items: center;
                justify-content: center;
                transition: 0.3s;
            }

            .modern-step.completed .circle {
                background: linear-gradient(135deg, #006400, #0057b8);
                box-shadow: 0 0 16px #00640055;
            }

            .modern-step.active .circle {
                background: linear-gradient(135deg, #0057b8, #006400);
                box-shadow: 0 0 24px #0057b888;
                animation: pulse 1s infinite alternate;
            }

            .modern-step.upcoming .circle {
                background: #e0e0e0;
                color: #aaa;
            }

            .modern-step-line {
                height: 6px;
                background: #ccc;
                flex: 1;
                margin: 0 2px;
                border-radius: 3px;
                position: relative;
                top: -24px;
            }

            .modern-step-label {
                font-size: 14px;
                font-weight: 500;
            }

            @keyframes pulse {
                from {
                    transform: scale(1);
                }

                to {
                    transform: scale(1.1);
                }
            }
        </style>
    </head>

    <body>
        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-md-10">

                    {{-- Stepper --}}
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

                    {{-- Tracking --}}
                    <div class="mb-4">
                        <strong>Tracking Number:</strong> {{ $order->tracking_number ?? 'N/A' }}
                        <ul class="list-group mt-2">
                            {{-- 1. Order Placed --}}
                            @if($order->created_at)
                                <li class="list-group-item">
                                    <span class="fw-bold">{{ $order->created_at->format('Y-m-d H:i') }}</span> - Order
                                    placed
                                </li>
                            @else
                                <li class="list-group-item text-muted">Order placed</li>
                            @endif

                            {{-- 2. Order Paid --}}
                            @if($order->paid_at)
                                <li class="list-group-item">
                                    <span class="fw-bold">{{ $order->paid_at->format('Y-m-d H:i') }}</span> - Order paid
                                </li>
                            @else
                                <li class="list-group-item text-muted">Order paid</li>
                            @endif

                            {{-- 3. Shipped Out (NEW ORDER before Deliver) --}}
                            @if($order->shipped_at)
                                <li class="list-group-item">
                                    <span class="fw-bold">{{ $order->shipped_at->format('Y-m-d H:i') }}</span> - Shipped out
                                </li>
                            @else
                                <li class="list-group-item text-muted">Shipped out</li>
                            @endif

                            {{-- 4. In Transit --}}
                            @if($order->in_transit_at)
                                <li class="list-group-item">
                                    <span class="fw-bold">{{ $order->in_transit_at->format('Y-m-d H:i') }}</span> - In
                                    transit
                                </li>
                            @else
                                <li class="list-group-item text-muted">In transit</li>
                            @endif

                            {{-- 5. Delivered --}}
                            @if($order->delivered_at)
                                <li class="list-group-item">
                                    <span class="fw-bold">{{ $order->delivered_at->format('Y-m-d H:i') }}</span> - Delivered
                                </li>
                            @else
                                <li class="list-group-item text-muted">Delivered</li>
                            @endif
                        </ul>

                    </div>

                    {{-- Order Info --}}
                    <div class="card shadow mb-4">
                        <div class="card-header bg-primary text-white">
                            <h4 class="mb-0">Order Information</h4>
                        </div>
                        <div class="card-body">
                            <p><strong>Transaction Code:</strong> {{ $order->transaction_code }}</p>
                            <p><strong>Status:</strong> {{ $order->order_status }}</p>
                            <p><strong>Product:</strong> {{ $order->product->product_name ?? '-' }}</p>
                            <p><strong>Quantity:</strong> {{ $order->order_quantity }}</p>
                            <p><strong>Total Amount:</strong> ₱{{ number_format($order->order_total_amount, 2) }}</p>
                            <p><strong>Order Date:</strong> {{ $order->created_at->format('F j, Y g:i A') }}</p>
                            <p><strong>Payment Method:</strong> {{ $order->order_payment_method }}</p>
                        </div>
                    </div>

                    <div class="text-center mt-3">
                        <a href="{{ url()->previous() }}" class="btn btn-secondary"><i class="fa fa-arrow-left"></i>
                            Back to Orders</a>
                    </div>

                </div>
            </div>
        </div>
        <script src="https://js.pusher.com/8.2/pusher.min.js"></script>
        <script>
            Pusher.logToConsole = false;

            const pusher = new Pusher("63076ac82da93e97e473", {
                cluster: "ap1"
            });

            const userId = "{{ auth()->id() }}";
            const channel = pusher.subscribe(`order.${userId}`);

            channel.bind("order-status-updated", function (data) {
                console.log("Order updated:", data);

                if (parseInt(data.id) === {{ $order->id }}) {
                    Livewire.dispatch("$refresh"); // refreshes the Livewire component live
                }
            });
        </script>

    </body>

    </html>
</div>