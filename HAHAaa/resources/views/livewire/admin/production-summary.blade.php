<div class="production-summary-page">
    <h1 class="page-title">PRODUCTION SUMMARY</h1>
    <p class="page-subtitle">All completed job orders synced from Raw Materials, Finished Goods, and Job Orders.</p>

    <!-- 🔍 Search + Filter -->
    <div class="filter-bar">
        <div class="left">
            <input type="text" wire:model.defer="search" placeholder="Search..." />
            <button class="btn-search" wire:click="applySearch">Search</button>
            <select wire:model.live="filterStatus">
                <option value="">All Status</option>
                <option value="Completed">Completed</option>
                <option value="In Stock">In Stock</option>
                <option value="Low Stock">Low Stock</option>
                <option value="Rejected">Rejected</option>
                <option value="Ready for Packaging">Ready for Packaging</option>
            </select>

        </div>
        <button class="btn-sync" wire:click="syncData">Sync Data</button>
    </div>

    <!-- ✅ Table -->
    <table class="summary-table">
        <thead>
            <tr>
                <th>Item / Product</th>
                <th>Status</th>
                <th>Last Updated</th>
                <th>Source</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($summaries as $summary)
                <tr>
                    <!-- ✅ Product Name / Category -->
                    <td>{{ $summary->name ?? $summary->category ?? 'Unnamed' }}</td>

                    <!-- ✅ Colored Status -->
                    <td>
                        @php
                            $status = strtolower(trim($summary->status ?? ''));
                            $color = match ($status) {
                                'in stock' => 'background:#e6ffe6;color:#30d158;',         // green
                                'low stock' => 'background:#fff3cd;color:#ff9500;',         // orange
                                'rejected' => 'background:#ffebee;color:#ff3b30;',          // red
                                'completed' => 'background:#e3f2fd;color:#007aff;',          // blue
                                'ready for packaging' => 'background:#f3e8ff;color:#7c3aed;', // violet
                                default => 'background:#f8f9fa;color:#333;',                // neutral
                            };
                        @endphp
                        <span
                            style="padding:0.35rem 0.75rem;border-radius:10px;font-size:0.75rem;font-weight:600;{{ $color }}">
                            {{ ucfirst($summary->status) }}
                        </span>
                    </td>

                    <!-- ✅ Updated Date -->
                    <td>{{ $summary->updated_at ? $summary->updated_at->format('M d, Y h:i A') : '—' }}</td>

                    <!-- ✅ Source Type -->
                    <td>{{ $summary->source_type ?? 'Unknown' }}</td>

                    <td>
                        <button class="btn-delete" wire:click="deleteSummary({{ $summary->id }})"
                            onclick="return confirm('Are you sure you want to delete this record?')">
                            Delete
                        </button>

                    </td>

                </tr>
            @empty
                <tr>
                    <td colspan="5" class="empty">No production records found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if($showViewModal && $selectedSummary)
        <div class="modal-overlay">
            <div class="modal">
                <div class="modal-header">
                    <h2>{{ strtoupper($selectedSummary->source_type) }} DETAILS</h2>
                    <button class="close-btn" wire:click="closeViewModal">×</button>
                </div>

                <div class="modal-body">
                    @if($selectedSummary->source_type === 'Raw Material')
                        <h3>Raw Material Information</h3>
                        <div class="details-grid">
                            <p><strong>Name:</strong> {{ $selectedSummary->name }}</p>
                            <p><strong>Category:</strong> {{ $selectedSummary->category }}</p>
                            <p><strong>Status:</strong> {{ ucfirst($selectedSummary->status) }}</p>
                            <p><strong>Quantity:</strong> {{ $selectedSummary->quantity }}</p>
                            <p><strong>Created At:</strong> {{ $selectedSummary->created_at?->format('M d, Y h:i A') }}</p>
                        </div>

                    @elseif($selectedSummary->source_type === 'Finished Goods Checker')
                        <h3>Finished Goods Details</h3>
                        <div class="details-grid">
                            <p><strong>Product:</strong> {{ $selectedSummary->name }}</p>
                            <p><strong>Status:</strong> {{ ucfirst($selectedSummary->status) }}</p>
                            <p><strong>Stock:</strong> {{ $selectedSummary->quantity }}</p>
                            <p><strong>Updated At:</strong> {{ $selectedSummary->updated_at?->format('M d, Y h:i A') }}</p>
                        </div>

                    @elseif($selectedSummary->source_type === 'Job Order')
                        <h3>Job Order Details</h3>
                        <div class="details-grid">
                            <p><strong>Product:</strong> {{ $selectedSummary->name }}</p>
                            <p><strong>Status:</strong> {{ ucfirst($selectedSummary->status) }}</p>
                            <p><strong>Quantity:</strong> {{ $selectedSummary->quantity }}</p>
                            <p><strong>Revenue:</strong> ₱{{ number_format($selectedSummary->revenue, 2) }}</p>
                            <p><strong>Last Updated:</strong> {{ $selectedSummary->updated_at?->format('M d, Y h:i A') }}</p>
                        </div>
                    @endif
                </div>

                <div class="modal-footer">
                    <button class="close-btn" wire:click="closeViewModal">Close</button>
                </div>
            </div>
        </div>
    @endif

    @if($showViewModal)
        <div style="position:fixed;top:10%;left:10%;background:white;padding:1rem;z-index:9999">
            ✅ Modal logic is working
        </div>
    @endif


    <style>
        .btn-delete {
            background: #ff3b30;
            border: none;
            color: white;
            border-radius: 6px;
            padding: 0.4rem 0.9rem;
            font-size: 0.85rem;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-delete:hover {
            background: #d32f2f;
        }

        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 999;
        }

        .modal {
            background: #fff;
            width: 600px;
            max-height: 80vh;
            overflow-y: auto;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #ddd;
            margin-bottom: 1rem;
        }

        .modal-header h2 {
            font-size: 1.25rem;
            font-weight: 600;
        }

        .close-btn {
            background: #ccc;
            border: none;
            border-radius: 6px;
            padding: 0.4rem 0.8rem;
            cursor: pointer;
        }

        .close-btn:hover {
            background: #aaa;
        }

        .status-badge {
            display: inline-block;
            padding: 0.35rem 0.75rem;
            border-radius: 10px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: capitalize;
        }

        /* 🟩 In Stock - Green */
        .status-instock {
            background: #e6ffe6;
            color: #2ecc71;
        }

        /* 🟧 Low Stock - Orange */
        .status-lowstock {
            background: #fff3cd;
            color: #ff9500;
        }

        /* 🔴 Rejected - Red */
        .status-rejected {
            background: #ffe6e6;
            color: #e74c3c;
        }

        /* 🟢 Completed - Green */
        .status-completed {
            background: #e3fcec;
            color: #30d158;
        }

        /* ⚪ Pending or others - Gray */
        .status-pending {
            background: #f1f1f1;
            color: #555;
        }

        .production-summary-page {
            padding: 2rem;
            background: #f9fafc;
            font-family: 'SF Pro Display', sans-serif;
        }

        .page-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: #1d1d1f;
            margin-bottom: 0.25rem;
        }

        .page-subtitle {
            color: #6c757d;
            margin-bottom: 1.5rem;
        }

        .filter-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .filter-bar .left {
            display: flex;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        .filter-bar input,
        .filter-bar select {
            padding: 0.5rem 0.75rem;
            border: 1px solid #dee2e6;
            border-radius: 6px;
            outline: none;
            background: #fff;
            transition: border 0.2s;
        }

        .filter-bar input:focus,
        .filter-bar select:focus {
            border-color: #007aff;
        }

        .btn-sync {
            background: #007aff;
            color: #fff;
            border: none;
            border-radius: 6px;
            padding: 0.6rem 1.2rem;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-sync:hover {
            background: #005fcc;
        }

        .summary-table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
        }

        .summary-table th,
        .summary-table td {
            padding: 0.9rem 1rem;
            border-bottom: 1px solid #e9ecef;
            text-align: left;
            font-size: 0.95rem;
        }

        .summary-table th {
            background: #f8f9fa;
            font-weight: 600;
            color: #333;
        }

        .summary-table tbody tr:hover {
            background: #f1f5ff;
        }

        .btn-view {
            background: #007aff;
            border: none;
            color: white;
            border-radius: 6px;
            padding: 0.4rem 0.9rem;
            font-size: 0.85rem;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-view:hover {
            background: #005fcc;
        }

        .status-badge {
            padding: 0.35rem 0.75rem;
            border-radius: 10px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .status-badge.completed {
            background: #e6ffe6;
            color: #30d158;
        }

        .status-badge.in_stock {
            background: #e3f2fd;
            color: #007aff;
        }

        .status-badge.low_stock {
            background: #fff3cd;
            color: #ff9500;
        }

        .status-badge.rejected {
            background: #ffebee;
            color: #ff3b30;
        }

        .empty {
            text-align: center;
            color: #888;
            padding: 2rem;
        }

        .btn-search {
            background: #007aff;
            /* same blue as Sync Data */
            color: #fff;
            border: none;
            border-radius: 6px;
            padding: 0.5rem 1rem;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-search:hover {
            background: #005fcc;
            /* darker blue on hover */
        }
    </style>
</div>