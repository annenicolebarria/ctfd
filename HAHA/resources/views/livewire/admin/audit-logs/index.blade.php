<div>
    <style>
        /* Custom styles for blue theme form controls */
        .form-control:focus {
            background-color: white !important;
            border-color: #2980b9 !important;
            color: #2c3e50 !important;
            box-shadow: 0 0 0 0.2rem rgba(41, 128, 185, 0.25) !important;
        }
        
        .form-control::placeholder {
            color: #6c757d !important;
        }
        
        .form-control option {
            background-color: white !important;
            color: #2c3e50 !important;
        }
        
        .form-control option:hover {
            background-color: #f8f9fa !important;
        }
        
        /* Pagination styling */
        .pagination .page-link {
            background-color: white !important;
            border-color: #2980b9 !important;
            color: #2c3e50 !important;
        }
        
        .pagination .page-link:hover {
            background-color: #e3f2fd !important;
            border-color: #2980b9 !important;
            color: #2980b9 !important;
        }
        
        .pagination .page-item.active .page-link {
            background-color: #2980b9 !important;
            border-color: #2980b9 !important;
            color: white !important;
        }
        
        .pagination .page-item.disabled .page-link {
            background-color: #f8f9fa !important;
            border-color: #dee2e6 !important;
            color: #6c757d !important;
        }
        
        /* Badge styling for better visibility */
        .badge {
            font-weight: 600;
        }
        
        /* Table row alternating colors for better readability */
        .table tbody tr:nth-child(even) {
            background-color: #f8f9fa !important;
        }
        
        .table tbody tr:nth-child(odd) {
            background-color: white !important;
        }
        
        .table tbody tr:hover {
            background-color: #e3f2fd !important;
            border-left: 3px solid #2980b9 !important;
        }
        
        /* Ensure all text in table is visible */
        .table td, .table th {
            vertical-align: middle;
        }
        
        /* Clear Filters button styling */
        .btn[wire\\:click="clearFilters"]:hover {
            background: #c0392b !important;
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(231, 76, 60, 0.3);
        }
        
        .btn[wire\\:click="clearFilters"]:active {
            transform: translateY(0);
            box-shadow: 0 2px 4px rgba(231, 76, 60, 0.3);
        }
        
        .btn[wire\\:click="clearFilters"]:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(231, 76, 60, 0.3);
        }
    </style>
    <div class="container-fluid">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card" style="background: linear-gradient(135deg, #3498db 0%, #2980b9 100%); color: white;">
                    <div class="card-header" style="background: transparent; border-bottom: 1px solid rgba(255,255,255,0.2);">
                        <h3 class="card-title" style="color: white; font-weight: 600;">
                            <i class="fas fa-clipboard-list mr-2"></i>
                            System Audit Logs
                        </h3>
                        <div class="card-tools">
                            <button class="btn btn-sm" wire:click="clearFilters" style="background: #e74c3c; color: white; border: none; font-weight: 600; transition: all 0.3s ease; border-radius: 4px;">
                                <i class="fas fa-times mr-1"></i>
                                Clear Filters
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-lg-2 col-6">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h3>{{ $stats['total_actions'] }}</h3>
                        <p>Total Actions</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-list"></i>
                    </div>
                </div>
            </div>
            <div class="col-lg-2 col-6">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h3>{{ $stats['high_risk_actions'] }}</h3>
                        <p>High Risk</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                </div>
            </div>
            <div class="col-lg-2 col-6">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3>{{ $stats['unique_users'] }}</h3>
                        <p>Active Users</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
            </div>
            <div class="col-lg-2 col-6">
                <div class="small-box bg-danger">
                    <div class="inner">
                        <h3>{{ $stats['failed_actions'] }}</h3>
                        <p>Failed Actions</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-times"></i>
                    </div>
                </div>
            </div>
            <div class="col-lg-2 col-6">
                <div class="small-box bg-primary">
                    <div class="inner">
                        <h3>{{ $stats['login_events'] }}</h3>
                        <p>Login Events</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-sign-in-alt"></i>
                    </div>
                </div>
            </div>
            <div class="col-lg-2 col-6">
                <div class="small-box bg-secondary">
                    <div class="inner">
                        <h3>{{ $stats['logout_events'] }}</h3>
                        <p>Logout Events</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-sign-out-alt"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card" style="background: linear-gradient(135deg, #3498db 0%, #2980b9 100%); color: white; border: 1px solid #2980b9;">
                    <div class="card-header" style="background: rgba(255,255,255,0.1); border-bottom: 1px solid rgba(255,255,255,0.2);">
                        <h5 class="card-title" style="color: white; margin: 0; font-weight: 600;">
                            <i class="fas fa-search mr-2"></i>
                            Search & Filter Options
                        </h5>
                    </div>
                    <div class="card-body" style="background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);">
                        <div class="row">
                            <div class="col-md-2 mb-3">
                                <label style="color: white; font-weight: 500; margin-bottom: 5px; display: block;">Search</label>
                                <input type="text" wire:model.live="search" class="form-control" placeholder="Search by name, action, or description..." 
                                       style="background: rgba(255,255,255,0.9); border: 1px solid #2980b9; color: #2c3e50;">
                            </div>
                            <div class="col-md-2 mb-3">
                                <label style="color: white; font-weight: 500; margin-bottom: 5px; display: block;">Action</label>
                                <select wire:model.live="actionFilter" class="form-control" 
                                        style="background: rgba(255,255,255,0.9); border: 1px solid #2980b9; color: #2c3e50;">
                                    <option value="" style="background: white; color: #2c3e50;">All Actions</option>
                                    <option value="LOGIN" style="background: white; color: #2c3e50;">Login</option>
                                    <option value="LOGOUT" style="background: white; color: #2c3e50;">Logout</option>
                                    <option value="LOGIN_FAILED" style="background: white; color: #2c3e50;">Login Failed</option>
                                    <option value="CREATE" style="background: white; color: #2c3e50;">Create</option>
                                    <option value="UPDATE" style="background: white; color: #2c3e50;">Update</option>
                                    <option value="DELETE" style="background: white; color: #2c3e50;">Delete</option>
                                    <option value="VIEW" style="background: white; color: #2c3e50;">View</option>
                                </select>
                            </div>
                            <div class="col-md-2 mb-3">
                                <label style="color: white; font-weight: 500; margin-bottom: 5px; display: block;">Resource</label>
                                <select wire:model.live="resourceFilter" class="form-control" 
                                        style="background: rgba(255,255,255,0.9); border: 1px solid #2980b9; color: #2c3e50;">
                                    <option value="" style="background: white; color: #2c3e50;">All Resources</option>
                                    <option value="USER" style="background: white; color: #2c3e50;">Users</option>
                                    <option value="ORDER" style="background: white; color: #2c3e50;">Orders</option>
                                    <option value="PRODUCT" style="background: white; color: #2c3e50;">Products</option>
                                    <option value="ADMIN_PANEL" style="background: white; color: #2c3e50;">Admin Panel</option>
                                    <option value="SYSTEM" style="background: white; color: #2c3e50;">System</option>
                                </select>
                            </div>
                            <div class="col-md-2 mb-3">
                                <label style="color: white; font-weight: 500; margin-bottom: 5px; display: block;">Risk Level</label>
                                <select wire:model.live="riskLevelFilter" class="form-control" 
                                        style="background: rgba(255,255,255,0.9); border: 1px solid #2980b9; color: #2c3e50;">
                                    <option value="" style="background: white; color: #2c3e50;">All Risk Levels</option>
                                    <option value="LOW" style="background: white; color: #2c3e50;">Low</option>
                                    <option value="MEDIUM" style="background: white; color: #2c3e50;">Medium</option>
                                    <option value="HIGH" style="background: white; color: #2c3e50;">High</option>
                                    <option value="CRITICAL" style="background: white; color: #2c3e50;">Critical</option>
                                </select>
                            </div>
                            <div class="col-md-2 mb-3">
                                <label style="color: white; font-weight: 500; margin-bottom: 5px; display: block;">User</label>
                                <select wire:model.live="userFilter" class="form-control" 
                                        style="background: rgba(255,255,255,0.9); border: 1px solid #2980b9; color: #2c3e50;">
                                    <option value="" style="background: white; color: #2c3e50;">All Users</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" style="background: white; color: #2c3e50;">{{ $user->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2 mb-3">
                                <label style="color: white; font-weight: 500; margin-bottom: 5px; display: block;">Date From</label>
                                <input type="date" wire:model.live="dateFrom" class="form-control" 
                                       style="background: rgba(255,255,255,0.9); border: 1px solid #2980b9; color: #2c3e50;">
                            </div>
                            <div class="col-md-2 mb-3">
                                <label style="color: white; font-weight: 500; margin-bottom: 5px; display: block;">Date To</label>
                                <input type="date" wire:model.live="dateTo" class="form-control" 
                                       style="background: rgba(255,255,255,0.9); border: 1px solid #2980b9; color: #2c3e50;">
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-12">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        @if($search || $actionFilter || $resourceFilter || $riskLevelFilter || $userFilter || $dateFrom !== now()->subDays(30)->format('Y-m-d') || $dateTo !== now()->format('Y-m-d'))
                                        <span class="badge badge-info" style="background: #17a2b8; color: white;">
                                            <i class="fas fa-filter"></i> Filters Applied
                                        </span>
                                        @endif
                                        
                                        
                                    </div>
                                    <div>
                                        <button class="btn btn-sm btn-outline-light" wire:click="clearFilters" style="border: 1px solid rgba(255,255,255,0.5); color: white;">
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

        <!-- Audit Logs Table -->
        <div class="row">
            <div class="col-12">
                <div class="card" style="background: linear-gradient(135deg, #3498db 0%, #2980b9 100%); color: white; border: 1px solid #2980b9;">
                    <div class="card-header" style="background: rgba(255,255,255,0.1); border-bottom: 1px solid rgba(255,255,255,0.2);">
                        <h5 class="card-title" style="color: white; margin: 0; font-weight: 600;">
                            <i class="fas fa-list mr-2"></i>
                            Audit Logs Table
                            <div wire:loading class="spinner-border spinner-border-sm ml-2" role="status">
                                <span class="sr-only">Loading...</span>
                            </div>
                        </h5>
                    </div>
                    <div class="card-body" style="background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);">
                        <div wire:loading.class="opacity-50" class="table-responsive">
                            <table class="table table-bordered table-striped" style="background: white; color: #2c3e50;">
                                <thead style="background: linear-gradient(135deg, #2980b9 0%, #1f4e79 100%);">
                                    <tr>
                                        <th wire:click="sortBy('created_at')" style="cursor: pointer; color: white; border-color: #1f4e79; background: linear-gradient(135deg, #2980b9 0%, #1f4e79 100%);">
                                            Timestamp
                                            @if($sortBy === 'created_at')
                                                <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                            @endif
                                        </th>
                                        <th style="color: white; border-color: #1f4e79; background: linear-gradient(135deg, #2980b9 0%, #1f4e79 100%);">User</th>
                                        <th style="color: white; border-color: #1f4e79; background: linear-gradient(135deg, #2980b9 0%, #1f4e79 100%);">Action</th>
                                        <th style="color: white; border-color: #1f4e79; background: linear-gradient(135deg, #2980b9 0%, #1f4e79 100%);">Resource</th>
                                        <th style="color: white; border-color: #1f4e79; background: linear-gradient(135deg, #2980b9 0%, #1f4e79 100%);">Description</th>
                                        <th style="color: white; border-color: #1f4e79; background: linear-gradient(135deg, #2980b9 0%, #1f4e79 100%);">Risk Level</th>
                                        <th style="color: white; border-color: #1f4e79; background: linear-gradient(135deg, #2980b9 0%, #1f4e79 100%);">IP Address</th>
                                        <th style="color: white; border-color: #1f4e79; background: linear-gradient(135deg, #2980b9 0%, #1f4e79 100%);">Status</th>
                                    </tr>
                                </thead>
                                <tbody style="background: white;">
                                    @forelse($auditLogs as $log)
                                    <tr style="border-color: #dee2e6; background: white;">
                                        <td style="color: #2c3e50; border-color: #dee2e6; background: white;">
                                            <small style="color: #495057; font-weight: 600;">{{ $log->created_at->format('M d, Y') }}</small><br>
                                            <small style="color: #6c757d;">{{ $log->created_at->format('H:i:s') }}</small>
                                        </td>
                                        <td style="color: #2c3e50; border-color: #dee2e6; background: white;">
                                            @if($log->user)
                                                <strong style="color: #2c3e50;">{{ $log->user->name }}</strong><br>
                                                <small style="color: #6c757d;">{{ $log->user->email }}</small>
                                            @else
                                                <span style="color: #6c757d;">System</span>
                                            @endif
                                        </td>
                                        <td style="color: #2c3e50; border-color: #dee2e6; background: white;">
                                            <span class="badge badge-{{ $log->getActionBadgeClass() }}">
                                                {{ $log->action }}
                                            </span>
                                        </td>
                                        <td style="color: #2c3e50; border-color: #dee2e6; background: white;">
                                            <span class="badge badge-secondary" style="background: #6c757d; color: white;">{{ $log->resource_type }}</span>
                                            @if($log->resource_id)
                                                <br><small style="color: #6c757d;">ID: {{ $log->resource_id }}</small>
                                            @endif
                                        </td>
                                        <td style="color: #2c3e50; border-color: #dee2e6; background: white;">
                                            <span title="{{ $log->description }}" style="color: #495057;">
                                                @strlimit($log->description, 50)
                                            </span>
                                        </td>
                                        <td style="color: #2c3e50; border-color: #dee2e6; background: white;">
                                            <span class="badge badge-{{ $log->getRiskBadgeClass() }}">
                                                {{ $log->risk_level }}
                                            </span>
                                        </td>
                                        <td style="color: #2c3e50; border-color: #dee2e6; background: white;">
                                            <small style="color: #495057; font-family: monospace;">{{ $log->ip_address }}</small>
                                        </td>
                                        <td style="color: #2c3e50; border-color: #dee2e6; background: white;">
                                            @if($log->status_code)
                                                <span class="badge badge-{{ $log->status_code < 400 ? 'success' : 'danger' }}">
                                                    {{ $log->status_code }}
                                                </span>
                                            @else
                                                <span style="color: #6c757d;">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @empty
                                    <tr style="border-color: #dee2e6; background: white;">
                                        <td colspan="8" class="text-center py-4" style="color: #6c757d; border-color: #dee2e6; background: white;">
                                            <i class="fas fa-search fa-2x mb-2" style="color: #adb5bd;"></i><br>
                                            <span style="color: #6c757d;">No audit logs found</span>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-3" style="background: rgba(255,255,255,0.9); padding: 15px; border-radius: 5px; border: 1px solid #2980b9;">
                            <div>
                                <label style="color: #2980b9; font-weight: 600; margin-right: 10px;">Items per page:</label>
                                <select wire:model.live="perPage" class="form-control form-control-sm" 
                                        style="width: auto; display: inline-block; background: white; border: 1px solid #2980b9; color: #2c3e50;">
                                    <option value="10" style="background: white; color: #2c3e50;">10 per page</option>
                                    <option value="25" style="background: white; color: #2c3e50;">25 per page</option>
                                    <option value="50" style="background: white; color: #2c3e50;">50 per page</option>
                                    <option value="100" style="background: white; color: #2c3e50;">100 per page</option>
                                </select>
                            </div>
                            <div>
                                {{ $auditLogs->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('livewire:init', () => {
    console.log('Audit Logs Livewire component initialized');
    
    // Listen for Livewire updates
    Livewire.on('component.updated', (component) => {
        console.log('Audit Logs component updated:', component);
    });
    
    // Listen for errors
    Livewire.on('component.error', (error) => {
        console.error('Audit Logs component error:', error);
    });
});

// Test if Livewire is working
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded, checking Livewire...');
    
    // Check if Livewire is available
    if (typeof Livewire !== 'undefined') {
        console.log('Livewire is available');
        console.log('Available components:', Object.keys(Livewire.all()));
    } else {
        console.error('Livewire is not available!');
    }
});
</script>