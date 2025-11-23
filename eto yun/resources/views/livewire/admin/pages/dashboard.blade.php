<div>

    <div class="callout bg-info border-dark mt-1">
        <div class="d-flex justify-content-between align-items-center w-100">
            <div>
                @if ($morning)
                    <i class="fas fa-sunrise text-warning"></i> Good Morning
                @elseif($afternoon)
                    <i class="fas fa-sun text-warning"></i> Good Afternoon
                @elseif($evening)
                    <i class="fas fa-moon-stars text-dark"></i> Good Evening
                @else
                    Have a nice day
                @endif, <span class="user-name-highlight">{{ auth()->user()->name }}</span>
            </div>
            <div class="export-buttons">
                <a href="{{ route('admin.dashboard.export.pdf') }}" class="apple-btn apple-btn-primary" target="_blank">
                    <svg class="apple-btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Export Dashboard PDF
                </a>
                <a href="{{ route('admin.dashboard.export.excel') }}" class="apple-btn apple-btn-success"
                    target="_blank">
                    <svg class="apple-btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Export Dashboard CSV
                </a>
                <button class="apple-btn apple-btn-secondary" wire:click="refresh" wire:loading.attr="disabled">
                    <svg class="apple-btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        wire:loading.remove wire:target="refresh">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    <svg class="apple-btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" wire:loading
                        wire:target="refresh">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    <span wire:loading.remove wire:target="refresh">Refresh</span>
                    <span wire:loading wire:target="refresh">Refreshing...</span>
                </button>
            </div>
        </div>
    </div>

    <div class="container-fluid px-0">
        <div class="row g-0">
            <div class="col-lg-3 col-md-4 col-6">
                <div class="apple-card-full">
                    <div class="info">
                        <span class="info-label">ADMINS</span>
                        <span class="info-value">{{ $adminsCount }}</span>
                    </div>
                    <span class="info-icon"><i class="fa-solid fa-user-lock"></i></span>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-6">
                <a wire:navigate href="/admin/users" class="apple-card-link">
                    <div class="apple-card-full">
                        <div class="info">
                            <span class="info-label">USERS</span>
                            <span class="info-value">{{ $usersCount }}</span>
                        </div>
                        <span class="info-icon"><i class="fa-solid fa-users"></i></span>
                    </div>
                </a>
            </div>
            <div class="col-lg-3 col-md-4 col-6">
                <a wire:navigate href="/admin/products" class="apple-card-link">
                    <div class="apple-card-full">
                        <div class="info">
                            <span class="info-label">PRODUCTS & CATEGORIES</span>
                            <span class="info-value">{{ $productsCount }}</span>
                        </div>
                        <span class="info-icon"><i class="fa-solid fa-box-open"></i></span>
                    </div>
                </a>
            </div>
            <div class="col-lg-3 col-md-4 col-6">
                <a wire:navigate href="/admin/orders" class="apple-card-link">
                    <div class="apple-card-full">
                        <div class="info">
                            <span class="info-label">ORDERS</span>
                            <span class="info-value">{{ $ordersCount }}</span>
                        </div>
                        <span class="info-icon"><i class="fa-solid fa-bag-shopping"></i></span>
                    </div>
                </a>
            </div>
            <div class="col-lg-3 col-md-4 col-6">
                <a wire:navigate href="/admin/product-sales" class="apple-card-link">
                    <div class="apple-card-full">
                        <div class="info">
                            <span class="info-label">PRODUCT SALES</span>
                            <span class="info-value">{{ $productSalesCount }}</span>
                        </div>
                        <span class="info-icon"><i class="fa-solid fa-database"></i></span>
                    </div>
                </a>
            </div>
            <div class="col-lg-3 col-md-4 col-6">
                <a wire:navigate href="/admin/feedbacks" class="apple-card-link">
                    <div class="apple-card-full">
                        <div class="info">
                            <span class="info-label">FEED BACKS</span>
                            <span class="info-value">{{ $feedbacks }}</span>
                        </div>
                        <span class="info-icon"><i class="fa-solid fa-comments"></i></span>
                    </div>
                </a>
            </div>
            <div class="col-lg-3 col-md-4 col-6">
                <a wire:navigate href="/admin/performance-report" class="apple-card-link">
                    <div class="apple-card-full">
                        <div class="info">
                            <span class="info-label">PERFORMANCE MANAGEMENT</span>
                            <span class="info-value">📊</span>
                        </div>
                        <span class="info-icon"><i class="fa-solid fa-chart-bar"></i></span>
                    </div>
                </a>
            </div>
        </div>
    </div>
    <div class="container-fluid px-0 mt-5">
        <div class="apple-section-title">REVENUE SALES RECORD</div>
        <hr>
        <div class="row g-0">
            <div class="col-lg-3 col-md-6 col-12">
                <div class="apple-card-full revenue-card">
                    <div class="info">
                        <span class="info-label">TOTAL REVENUE</span>
                        <span class="info-value">&#8369;{{ number_format($grandTotal, 2, '.', ',') }}</span>
                    </div>
                    <span class="info-icon"><i class="fa-solid fa-hand-holding-dollar"></i></span>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-12">
                <div class="apple-card-full revenue-card">
                    <div class="info">
                        <span class="info-label">TODAY REVENUE</span>
                        <span class="info-value">&#8369;{{ number_format($todaysTotal, 2, '.', ',') }}</span>
                    </div>
                    <span class="info-icon"><i class="fa-solid fa-calendar-day"></i></span>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-12">
                <div class="apple-card-full revenue-card">
                    <div class="info">
                        <span class="info-label">MONTHLY REVENUE</span>
                        <span class="info-value">&#8369;{{ number_format($monthlyTotal, 2, '.', ',') }}</span>
                    </div>
                    <span class="info-icon"><i class="fa-solid fa-calendar-days"></i></span>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-12">
                <div class="apple-card-full revenue-card">
                    <div class="info">
                        <span class="info-label">YEARLY REVENUE</span>
                        <span class="info-value">&#8369;{{ number_format($yearlyTotal, 2, '.', ',') }}</span>
                    </div>
                    <span class="info-icon"><i class="fa-solid fa-calendar"></i></span>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid px-0 mt-5">
        <div class="apple-section-title">NET WORTH MANAGEMENT</div>
        <hr>
        <div class="row g-0">
            <div class="col-lg-6 col-12">
                <div class="apple-chart-card">
                    <div class="chart-header">
                        <h5 class="chart-title">Monthly Net Worth</h5>
                        <p class="chart-subtitle">Revenue growth over time</p>
                    </div>
                    <div class="chart-container">
                        <canvas id="sales-chart" height="200" width="487"
                            style="display: block; width: 100%; height: 200px;" class="chartjs-render-monitor"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-12">
                <div class="apple-chart-card">
                    <div class="chart-header">
                        <h5 class="chart-title">Product Sales Trend</h5>
                        <p class="chart-subtitle">Monthly product sales performance</p>
                    </div>
                    <div class="chart-container">
                        <canvas id="product-sales-chart" height="200" width="487"
                            style="display: block; width: 100%; height: 200px;" class="chartjs-render-monitor"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Apple-inspired dashboard card styles */
        .apple-card {
            background: var(--apple-bg, #fff);
            border-radius: 20px;
            border: 1px solid var(--apple-border, #e5e5e5);
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.06);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 2.2rem 2rem 2rem 2rem;
            margin-bottom: 2rem;
            min-height: 120px;
            transition: box-shadow 0.2s, transform 0.2s;
            font-family: -apple-system, BlinkMacSystemFont, "SF Pro Text", "Helvetica Neue", Arial, sans-serif;
        }

        /* Full-width Apple cards without spacing */
        .apple-card-full {
            background: var(--apple-bg, #fff);
            border-radius: 0;
            border: 1px solid var(--apple-border, #e5e5e5);
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.04);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 2rem 1.5rem;
            min-height: 140px;
            transition: all 0.3s ease;
            font-family: -apple-system, BlinkMacSystemFont, "SF Pro Text", "Helvetica Neue", Arial, sans-serif;
            position: relative;
            overflow: hidden;
        }

        .apple-card-full::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0));
            pointer-events: none;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .apple-card-full:hover {
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.12);
            transform: translateY(-2px) scale(1.01);
            z-index: 10;
        }

        .apple-card-full:hover::before {
            opacity: 1;
        }

        .apple-card-full .info {
            display: flex;
            flex-direction: column;
            gap: 0.3rem;
            z-index: 2;
        }

        .apple-card-full .info-label {
            color: var(--apple-text-secondary, #86868b);
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.05em;
            margin-bottom: 0.3rem;
            text-transform: uppercase;
        }

        .apple-card-full .info-value {
            color: var(--apple-text, #1d1d1f);
            font-size: 2.2rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            line-height: 1.1;
        }

        .apple-card-full .info-icon {
            color: #1976d2;
            opacity: 0.8;
            font-size: 3.5rem !important;
            margin-left: 1.5rem;
            transition: all 0.3s ease;
            z-index: 2;
        }

        .apple-card-full:hover .info-icon {
            opacity: 1;
            color: #1565c0;
            transform: scale(1.1);
        }

        /* Revenue cards special styling */
        .revenue-card {
            background: linear-gradient(135deg, #f8f9fa, #ffffff);
            border-left: 4px solid #28a745;
        }

        .revenue-card:hover {
            background: linear-gradient(135deg, #e8f5e8, #f8f9fa);
        }

        .revenue-card .info-icon {
            color: #28a745 !important;
        }

        .revenue-card:hover .info-icon {
            color: #1e7e34 !important;
        }

        /* Chart cards styling */
        .apple-chart-card {
            background: var(--apple-bg, #fff);
            border-radius: 20px;
            border: 1px solid var(--apple-border, #e5e5e5);
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.06);
            padding: 2rem;
            margin: 0;
            transition: all 0.3s ease;
            font-family: -apple-system, BlinkMacSystemFont, "SF Pro Text", "Helvetica Neue", Arial, sans-serif;
            height: 100%;
        }

        .apple-chart-card:hover {
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.12);
            transform: translateY(-2px);
        }

        .chart-header {
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .chart-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--apple-text, #1d1d1f);
            margin-bottom: 0.5rem;
            letter-spacing: -0.01em;
        }

        .chart-subtitle {
            font-size: 0.9rem;
            color: var(--apple-text-secondary, #86868b);
            margin: 0;
            font-weight: 500;
        }

        .chart-container {
            position: relative;
            height: 200px;
            width: 100%;
        }

        .apple-card:hover {
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.12);
            transform: translateY(-2px) scale(1.02);
        }

        .apple-card .info {
            display: flex;
            flex-direction: column;
            gap: 0.2rem;
        }

        .apple-card .info-label {
            color: var(--apple-text-secondary, #86868b);
            font-size: 13px;
            font-weight: 500;
            letter-spacing: 0.04em;
            margin-bottom: 0.2rem;
            text-transform: uppercase;
        }

        .apple-card .info-value {
            color: var(--apple-text, #1d1d1f);
            font-size: 2.1rem;
            font-weight: 600;
            letter-spacing: -0.01em;
            line-height: 1.1;
        }

        .apple-card .info-icon {
            color: #1976d2;
            opacity: 0.8;
            font-size: 3.2rem !important;
            margin-left: 1.5rem;
            transition: all 0.2s;
        }

        .apple-card:hover .info-icon {
            opacity: 1;
            color: #1565c0;
        }

        .apple-card-link {
            text-decoration: none !important;
            color: inherit !important;
        }

        .apple-section-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--apple-text, #1d1d1f);
            letter-spacing: 0.01em;
            margin: 2.5rem 0 1.2rem 0;
            font-family: -apple-system, BlinkMacSystemFont, "SF Pro Text", "Helvetica Neue", Arial, sans-serif;
        }

        @media (max-width: 991px) {
            .apple-card {
                padding: 1.5rem 1rem;
            }

            .apple-card .info-value {
                font-size: 1.5rem;
            }

            .apple-card .info-icon {
                font-size: 2.2rem !important;
                color: #1976d2 !important;
                opacity: 0.8 !important;
            }

            .apple-card-full {
                padding: 1.5rem 1rem;
                min-height: 120px;
            }

            .apple-card-full .info-value {
                font-size: 1.8rem;
            }

            .apple-card-full .info-icon {
                font-size: 2.5rem !important;
            }
        }

        @media (max-width: 768px) {
            .apple-card-full {
                padding: 1.2rem 0.8rem;
                min-height: 100px;
            }

            .apple-card-full .info-value {
                font-size: 1.5rem;
            }

            .apple-card-full .info-icon {
                font-size: 2rem !important;
                margin-left: 1rem;
            }

            .apple-card-full .info-label {
                font-size: 11px;
            }
        }

        /* Base styles */
        .dash {
            border-left: 8px solid #343a40;
            border-right-color: #343a40;
            transition: all 0.3s ease;
            background: linear-gradient(145deg, #ffffff, #f5f5f5);
            box-shadow: 5px 5px 15px rgba(0, 0, 0, 0.1),
                -5px -5px 15px rgba(255, 255, 255, 0.8);
        }

        .info-box {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
            position: relative;
        }

        .info-box::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0));
            pointer-events: none;
        }

        .info-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.12);
        }

        .info-box-icon {
            transition: all 0.3s ease;
        }

        .info-box:hover .info-box-icon {
            transform: scale(1.1) rotate(5deg);
        }

        /* Card animations */
        .card {
            transition: all 0.3s ease;
            background: linear-gradient(145deg, #ffffff, #f5f5f5);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
            border: none;
            border-radius: 15px;
        }

        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
        }

        /* Headings and text effects */
        h4 {
            position: relative;
            display: inline-block;
            margin-bottom: 1rem;
        }

        h4::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, #007bff, #00bcd4);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.3s ease;
        }

        h4:hover::after {
            transform: scaleX(1);
        }

        /* Light mode styles */
        .info-box-text {
            color: #000 !important;
            font-weight: 600 !important;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .info-box-number {
            color: #000 !important;
            font-weight: 700 !important;
            font-size: 1.5rem;
        }

        .callout {
            color: #000 !important;
            font-weight: 600 !important;
            border: none;
            border-radius: 10px;
            background: linear-gradient(145deg, #e6f3ff, #ffffff);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }

        .callout:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.12);
        }


        /* Chart container effects */
        .chartjs-render-monitor {
            transition: all 0.3s ease;
            filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.1));
        }

        .card:hover .chartjs-render-monitor {
            filter: drop-shadow(0 6px 12px rgba(0, 0, 0, 0.15));
        }

        /* Loading animations */
        @keyframes pulse {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.02);
            }

            100% {
                transform: scale(1);
            }
        }

        .loading {
            animation: pulse 1.5s infinite ease-in-out;
        }

        /* Smooth scrolling */
        html {
            scroll-behavior: smooth;
        }

        /* Container animations */
        .container {
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 0.6s forwards;
        }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Enhanced Welcome Message Styling */
        .callout.bg-info {
            background: linear-gradient(135deg, #ffffff, #f8f9fa) !important;
            border-left: 5px solid #007bff;
            padding: 1rem 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            border-radius: 10px;
        }

        .callout.bg-info i {
            font-size: 1.5rem;
            margin-right: 10px;
            background: linear-gradient(135deg, #ffd700, #ffa500);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            filter: drop-shadow(0 2px 2px rgba(0, 0, 0, 0.1));
        }

        .callout.bg-info {
            font-size: 1.2rem;
            color: #2c3e50 !important;
            font-weight: 600;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
        }

        .callout.bg-info:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
        }


        /* Name highlight effect */
        .user-name-highlight {
            background: linear-gradient(90deg, #007bff, #00bcd4);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 700;
            padding: 0 5px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
        }


        /* Enhanced button and text visibility */
        .btn {
            font-weight: 600 !important;
            padding: 8px 16px;
            border-radius: 8px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        /* Export buttons styling - matching SOF PDF button style */
        .export-buttons {
            display: flex;
            gap: 12px;
            align-items: center;
            margin-left: auto;
            justify-content: flex-end;
            flex-shrink: 0;
        }

        /* Ensure the parent container pushes buttons to far right */
        .callout .d-flex {
            width: 100%;
        }

        .apple-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 13px;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            color: white !important;
        }

        .apple-btn-icon {
            width: 16px;
            height: 16px;
            stroke-width: 2;
        }

        .apple-btn-success {
            background: linear-gradient(145deg, #1976d2, #1565c0);
            color: white !important;
            box-shadow: 0 2px 8px rgba(25, 118, 210, 0.3);
        }

        .apple-btn-success:hover {
            background: linear-gradient(145deg, #1565c0, #0d47a1);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(25, 118, 210, 0.4);
            color: white !important;
        }

        .apple-btn-primary {
            background: linear-gradient(145deg, #1976d2, #1565c0);
            color: white !important;
            box-shadow: 0 2px 8px rgba(25, 118, 210, 0.3);
        }

        .apple-btn-primary:hover {
            background: linear-gradient(145deg, #1565c0, #0d47a1);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(25, 118, 210, 0.4);
            color: white !important;
        }

        .apple-btn-secondary {
            background: linear-gradient(145deg, #6c757d, #495057);
            color: white !important;
            box-shadow: 0 2px 8px rgba(108, 117, 125, 0.3);
        }

        .apple-btn-secondary:hover {
            background: linear-gradient(145deg, #495057, #343a40);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(108, 117, 125, 0.4);
            color: white !important;
        }

        @media (max-width: 768px) {
            .callout.bg-info .d-flex {
                flex-direction: column;
                gap: 15px;
            }

            .export-buttons {
                justify-content: center;
                width: 100%;
                margin-left: 0;
            }
        }

        .btn-primary {
            background: linear-gradient(145deg, #007bff, #0056b3) !important;
            border: none !important;
            box-shadow: 0 4px 15px rgba(0, 123, 255, 0.3);
            color: #ffffff !important;
        }

        .btn-secondary {
            background: linear-gradient(145deg, #6c757d, #495057) !important;
            border: none !important;
            box-shadow: 0 4px 15px rgba(108, 117, 125, 0.3);
            color: #ffffff !important;
        }

        .btn-save {
            background: linear-gradient(145deg, #28a745, #1e7e34) !important;
            color: #ffffff !important;
            font-weight: 600 !important;
            border: none !important;
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
        }

        .btn:active {
            transform: translateY(1px);
        }

        /* Enhanced text visibility */
        .text-content {
            color: #2c3e50 !important;
            font-weight: 500;
        }

        /* Form labels and inputs */
        label {
            color: #2c3e50 !important;
            font-weight: 600;
        }

        .form-control {
            border-radius: 8px;
            border: 1px solid #dee2e6;
            padding: 10px 15px;
            transition: all 0.3s ease;
        }

        /* Table styles */
        .table {
            color: #2c3e50 !important;
        }
    </style>

    <script>
        document.addEventListener('livewire:navigated', function () {
            // Toastr notification support
            Livewire.on('toastr', (event) => {
                if (typeof toastr !== 'undefined') {
                    toastr[event.type](event.message);
                } else {
                    // Fallback to alert if toastr is not available
                    alert(event.message);
                }
            });

            var canvas = document.getElementById("sales-chart");
            var salesData = @json($salesData);

            var chart = new Chart(canvas, {
                type: "bar",
                data: {
                    labels: salesData.map(data => `Month of ${data.month}`),
                    datasets: [{
                        label: "Net Worth",
                        data: salesData.map(data => data.sales),
                        backgroundColor: "#007bff"
                    }]
                },
                options: {
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });


            var productSalesData = @json($productSalesData);
            var ctx = document.getElementById('product-sales-chart').getContext('2d');

            var productSalesChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: productSalesData.map(data => `Month of ${data.month}`),
                    datasets: [{
                        label: 'Monthly Product Sales',
                        backgroundColor: 'rgba(255, 99, 132, 0.2)',
                        borderColor: 'red',
                        data: productSalesData.map(data => data.product_sales),
                        fill: true
                    }]
                },
                options: {
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }

            });
        })
    </script>
</div>