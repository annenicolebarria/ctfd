<div>
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Quality Control Issues</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Quality Control Issues</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">
            <!-- Filter Options -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Filter Options</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3">
                                    <label>Search:</label>
                                    <div class="input-group">
                                        <input type="text" wire:model.live="search" class="form-control" placeholder="Search issues...">
                                        @if($search)
                                        <div class="input-group-append">
                                            <button class="btn btn-outline-secondary" type="button" wire:click="$set('search', '')">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <label>Category:</label>
                                    <select wire:model.live="selectedCategory" class="form-control">
                                        <option value="all">All Categories</option>
                                        <option value="product_quality">Product Quality</option>
                                        <option value="shipping">Shipping</option>
                                        <option value="packaging">Packaging</option>
                                        <option value="customer_service">Customer Service</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label>Severity:</label>
                                    <select wire:model.live="selectedSeverity" class="form-control">
                                        <option value="all">All Severities</option>
                                        <option value="low">Low</option>
                                        <option value="medium">Medium</option>
                                        <option value="high">High</option>
                                        <option value="critical">Critical</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label>Status:</label>
                                    <select wire:model.live="selectedStatus" class="form-control">
                                        <option value="all">All Statuses</option>
                                        <option value="open">Open</option>
                                        <option value="investigating">Investigating</option>
                                        <option value="resolved">Resolved</option>
                                        <option value="closed">Closed</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-12">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            @if($search || $selectedCategory !== 'all' || $selectedSeverity !== 'all' || $selectedStatus !== 'all')
                                            <span class="badge badge-info">
                                                <i class="fas fa-filter"></i> Filters Applied
                                            </span>
                                            @endif
                                        </div>
                                        <div>
                                            <button class="btn btn-sm btn-outline-secondary" wire:click="resetFilters">
                                                <i class="fas fa-undo"></i> Reset Filters
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Issues List -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                Quality Control Issues
                                <div wire:loading class="spinner-border spinner-border-sm ml-2" role="status">
                                    <span class="sr-only">Loading...</span>
                                </div>
                            </h3>
                        </div>
                        <div class="card-body">
                            <div wire:loading.class="opacity-50" class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>Issue ID</th>
                                            <th>Order</th>
                                            <th>User</th>
                                            <th>Type</th>
                                            <th>Category</th>
                                            <th>Severity</th>
                                            <th>Status</th>
                                            <th>Description</th>
                                            <th>Created</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($issues as $issue)
                                        <tr>
                                            <td>#{{ $issue->id }}</td>
                                            <td>
                                                <a href="{{ route('admin.orders') }}?search={{ $issue->order->id }}" 
                                                   class="text-primary">
                                                    Order #{{ $issue->order->id }}
                                                </a>
                                                <br>
                                                <small class="text-muted">{{ $issue->order->product->product_name ?? 'N/A' }}</small>
                                            </td>
                                            <td>{{ $issue->user->name }}</td>
                                            <td>
                                                <span class="badge badge-info">{{ ucfirst($issue->issue_type) }}</span>
                                            </td>
                                            <td>{{ ucfirst(str_replace('_', ' ', $issue->category)) }}</td>
                                            <td>
                                                <span class="badge badge-{{ $issue->severity_color }}">
                                                    {{ ucfirst($issue->severity) }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge badge-{{ $issue->status_color }}">
                                                    {{ ucfirst($issue->status) }}
                                                </span>
                                            </td>
                                            <td>
                                                <div style="max-width: 200px; overflow: hidden; text-overflow: ellipsis;">
                                                    @strlimit($issue->description, 50)
                                                </div>
                                                @if($issue->reason)
                                                <br>
                                                <small class="text-muted">
                                                    <strong>Reason:</strong> @strlimit($issue->reason, 30)
                                                </small>
                                                @endif
                                            </td>
                                            <td>{{ $issue->created_at->format('M d, Y') }}</td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <button type="button" class="btn btn-sm btn-info" 
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#issueModal{{ $issue->id }}">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="10" class="text-center">No issues found</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            
                            @if($issues->hasPages())
                            <div class="d-flex justify-content-center mt-3">
                                {{ $issues->links() }}
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Issue Detail Modals -->
    @foreach($issues->items() as $issue)
<div class="modal fade" id="issueModal{{ $issue->id }}" tabindex="-1" role="dialog" aria-labelledby="issueModalLabel{{ $issue->id }}" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="issueModalLabel{{ $issue->id }}">
                    Issue #{{ $issue->id }} - {{ ucfirst($issue->issue_type) }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6><strong>Order Information</strong></h6>
                        <p><strong>Order ID:</strong> 
                            @if($issue->order)
                                <a href="{{ route('admin.orders') }}?search={{ $issue->order->id }}" class="text-primary">
                                    #{{ $issue->order->id }}
                                </a>
                            @else
                                N/A
                            @endif
                        </p>
                        <p><strong>Product:</strong> {{ $issue->order && $issue->order->product ? $issue->order->product->product_name : 'N/A' }}</p>
                        <p><strong>Order Date:</strong> {{ $issue->order ? $issue->order->created_at->format('M d, Y H:i') : 'N/A' }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6><strong>Issue Details</strong></h6>
                        <p><strong>Category:</strong> {{ ucfirst(str_replace('_', ' ', $issue->category)) }}</p>
                        <p><strong>Severity:</strong> 
                            <span class="badge badge-{{ $issue->severity_color }}">
                                {{ ucfirst($issue->severity) }}
                            </span>
                        </p>
                        <p><strong>Status:</strong> 
                            <span class="badge badge-{{ $issue->status_color }}">
                                {{ ucfirst($issue->status) }}
                            </span>
                        </p>
                        <p><strong>Reported By:</strong> {{ $issue->user ? $issue->user->name : 'N/A' }}</p>
                        <p><strong>Reported Date:</strong> {{ $issue->created_at->format('M d, Y H:i') }}</p>
                    </div>
                </div>
                
                <hr>
                
                <div class="row">
                    <div class="col-12">
                        <h6><strong>Description</strong></h6>
                        <p>{{ $issue->description }}</p>
                        
                        @if($issue->reason)
                        <h6><strong>Reason</strong></h6>
                        <p>{{ $issue->reason }}</p>
                        @endif
                        
                        @if($issue->images && count($issue->images) > 0)
                        <h6><strong>Images</strong></h6>
                        <div class="row">
                            @foreach($issue->images as $image)
                            <div class="col-md-4 mb-2">
                                <img src="{{ asset('storage/' . $image) }}" class="img-fluid img-thumbnail" alt="Issue Image">
                            </div>
                            @endforeach
                        </div>
                        @endif
                        
                        @if($issue->resolution_notes)
                        <h6><strong>Resolution Notes</strong></h6>
                        <p>{{ $issue->resolution_notes }}</p>
                        @endif
                        
                        @if($issue->resolvedBy && $issue->resolved_at)
                        <h6><strong>Resolved By</strong></h6>
                        <p>{{ $issue->resolvedBy->name }} on {{ $issue->resolved_at->format('M d, Y H:i') }}</p>
                        @endif
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                @if($issue->status === 'open' || $issue->status === 'investigating')
                <button type="button" class="btn btn-warning" wire:click="updateStatus({{ $issue->id }}, 'investigating')">
                    <i class="fas fa-search"></i> Mark as Investigating
                </button>
                <button type="button" class="btn btn-success" wire:click="updateStatus({{ $issue->id }}, 'resolved')">
                    <i class="fas fa-check"></i> Mark as Resolved
                </button>
                @elseif($issue->status === 'investigating')
                <button type="button" class="btn btn-success" wire:click="updateStatus({{ $issue->id }}, 'resolved')">
                    <i class="fas fa-check"></i> Mark as Resolved
                </button>
                @elseif($issue->status === 'resolved')
                <button type="button" class="btn btn-secondary" wire:click="updateStatus({{ $issue->id }}, 'closed')">
                    <i class="fas fa-times"></i> Close Issue
                </button>
                @endif
            </div>
        </div>
    </div>
    @endforeach

    <style>
        .btn-outline-secondary:hover {
            color: white !important;
            background-color: #5a6268;
            border-color: #545b62;
        }
    </style>
</div>
