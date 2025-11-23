<div>
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Quality Control Analytics</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Quality Control Analytics</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">
            <!-- Overview Stats -->
            <div class="row mb-4">
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3>{{ $overviewStats['total_issues'] }}</h3>
                            <p>Total Issues</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h3>{{ $overviewStats['open_issues'] }}</h3>
                            <p>Open Issues</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3>{{ $overviewStats['defect_rate'] }}%</h3>
                            <p>Defect Rate</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-danger">
                        <div class="inner">
                            <h3>{{ $overviewStats['cancellation_rate'] }}%</h3>
                            <p>Cancellation Rate</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-times-circle"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Feedback Summary -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Issues by Type</h3>
                        </div>
                        <div class="card-body">
                            <canvas id="typeChart" width="400" height="200"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Recent Feedback</h3>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Order</th>
                                            <th>Type</th>
                                            <th>Category</th>
                                            <th>Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($issuesList->take(5) as $issue)
                                        <tr>
                                            <td>#{{ $issue->order->id }}</td>
                                            <td>
                                                <span class="badge badge-info">{{ ucfirst($issue->issue_type) }}</span>
                                            </td>
                                            <td>{{ ucfirst(str_replace('_', ' ', $issue->category)) }}</td>
                                            <td>{{ $issue->created_at->format('M d') }}</td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="4" class="text-center">No recent feedback</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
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
                            <h3 class="card-title">Quality Control Issues & Feedback</h3>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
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
                                        @forelse($issuesList as $issue)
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
                                                    <button type="button" class="btn btn-sm btn-info">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                    @if($issue->status === 'open')
                                                    <button type="button" class="btn btn-sm btn-warning" 
                                                            wire:click="updateIssueStatus({{ $issue->id }}, 'investigating')">
                                                        <i class="fas fa-search"></i>
                                                    </button>
                                                    @endif
                                                    @if($issue->status === 'investigating')
                                                    <button type="button" class="btn btn-sm btn-success" 
                                                            wire:click="updateIssueStatus({{ $issue->id }}, 'resolved')">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                    @endif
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
                            
                            @if($issuesList->hasPages())
                            <div class="d-flex justify-content-center mt-3">
                                {{ $issuesList->links() }}
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('livewire:init', function () {
            // Type Chart
            const typeCtx = document.getElementById('typeChart').getContext('2d');
            new Chart(typeCtx, {
                type: 'pie',
                data: {
                    labels: {!! json_encode(array_keys($issuesByType->toArray())) !!},
                    datasets: [{
                        data: {!! json_encode(array_values($issuesByType->toArray())) !!},
                        backgroundColor: [
                            '#FF6384', // Cancellation
                            '#36A2EB', // Feedback
                            '#FFCE56', // Defect
                            '#4BC0C0', // Complaint
                            '#9966FF'  // Other
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        });
    </script>
    @endpush
</div>
