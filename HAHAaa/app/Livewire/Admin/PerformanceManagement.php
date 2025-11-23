<?php

namespace App\Livewire\Admin;

use App\Models\Order;
use App\Models\JobOrder;
use App\Models\User;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class PerformanceManagement extends Component
{
    use WithPagination;

    #[Title('Performance Management')]

    public $activeTab = 'overview'; // 'overview', 'orders', 'job_orders', 'users', 'notifications'
    public $perPage = 10;
    public $search = '';
    public $filterType = 'orders'; // 'orders' or 'job_orders' for tracker tab
    public $dateFrom;
    public $dateTo;
    public $sortBy = 'created_at';
    public $sortDirection = 'desc';
    public $reportType = 'orders'; // 'orders', 'job_orders', 'users' for report tab
    public $userId;
    public $users = [];

    // Notification properties
    public $notificationType = 'all';
    public $notificationStatus = 'all';
    public $notificationDateFrom;
    public $notificationDateTo;

    public function mount()
    {
        $this->dateFrom = now()->subDays(30)->format('Y-m-d');
        $this->dateTo = now()->format('Y-m-d');
        $this->users = User::whereHas('roles', function ($q) {
            $q->where('name', 'user');
        })->get();

        // Handle tab parameter from URL
        if (request()->has('tab')) {
            $tab = request()->get('tab');
            if (in_array($tab, ['overview', 'tracker', 'report', 'notifications'])) {
                $this->activeTab = $tab;
            }
        }

        // Set notification date range
        $this->notificationDateFrom = now()->subDays(30)->format('Y-m-d');
        $this->notificationDateTo = now()->format('Y-m-d');
    }

    public function setActiveTab($tab)
    {
        $this->activeTab = $tab;
        $this->resetPage();
    }

    // Overview Tab Methods
    public function getOverviewStats()
    {
        // ✅ Add this block FIRST to ensure fallback dates
        if (!$this->dateFrom || !$this->dateTo) {
            $this->dateFrom = now()->subDays(30)->format('Y-m-d');
            $this->dateTo = now()->format('Y-m-d');
        }

        $orderStats = $this->getOrderStatistics();
        $jobOrderStats = $this->getJobOrderStatistics();

        return [
            'orders' => $orderStats,
            'job_orders' => $jobOrderStats,
            'active_users' => User::whereHas('roles', function ($q) {
                $q->where('name', 'user');
            })
                ->whereHas('orders', function ($q) {
                    $q->whereBetween('created_at', [
                        Carbon::parse($this->dateFrom)->startOfDay(),
                        Carbon::parse($this->dateTo)->endOfDay()
                    ])

                        ->whereNotIn('order_status', ['Cancelled']);
                })
                ->count()
        ];
    }

    public function getDailyPerformance()
    {
        $days = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $days[] = [
                'date' => $date,
                'order_count' => Order::whereDate('created_at', $date)
                    ->whereNotIn('order_status', ['Cancelled'])
                    ->count(),
                'order_revenue' => Order::whereDate('created_at', $date)
                    ->whereNotIn('order_status', ['Cancelled'])
                    ->sum('order_total_amount'),
                'job_order_count' => JobOrder::whereDate('created_at', $date)->count()
            ];
        }
        return $days;
    }

    // Orders Tab Methods (from Performance Tracker)
    public function getOrderPerformance()
    {
        $query = Order::with(['user', 'product'])
            ->whereBetween('created_at', [
                Carbon::parse($this->dateFrom)->startOfDay(),
                Carbon::parse($this->dateTo)->endOfDay()
            ])

            ->whereNotIn('order_status', ['Cancelled']);

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('transaction_code', 'like', '%' . $this->search . '%')
                    ->orWhereHas('user', function ($subQuery) {
                        $subQuery->where('name', 'like', '%' . $this->search . '%')
                            ->orWhere('email', 'like', '%' . $this->search . '%');
                    })
                    ->orWhereHas('product', function ($subQuery) {
                        $subQuery->where('product_name', 'like', '%' . $this->search . '%');
                    });
            });
        }

        return $query->orderBy($this->sortBy, $this->sortDirection)
            ->paginate($this->perPage);
    }

    public function getJobOrderPerformance()
    {
        $query = JobOrder::with(['creator'])
            ->whereBetween('created_at', [
                Carbon::parse($this->dateFrom)->startOfDay(),
                Carbon::parse($this->dateTo)->endOfDay()
            ]);


        if ($this->search) {
            $query->where(function ($q) {
                $q->where('order_reference', 'like', '%' . $this->search . '%')
                    ->orWhere('customer_name', 'like', '%' . $this->search . '%')
                    ->orWhere('product', 'like', '%' . $this->search . '%')
                    ->orWhereHas('creator', function ($subQuery) {
                        $subQuery->where('name', 'like', '%' . $this->search . '%')
                            ->orWhere('email', 'like', '%' . $this->search . '%');
                    });
            });
        }

        return $query->orderBy($this->sortBy, $this->sortDirection)
            ->paginate($this->perPage);
    }

    public function getUserOrderStats()
    {
        return User::whereHas('roles', function ($q) {
            $q->where('name', 'user');
        })
            ->withCount([
                'orders' => function ($q) {
                    $q->whereBetween('created_at', [
                        Carbon::parse($this->dateFrom)->startOfDay(),
                        Carbon::parse($this->dateTo)->endOfDay()
                    ])

                        ->whereNotIn('order_status', ['Cancelled']);
                }
            ])
            ->withSum([
                'orders' => function ($q) {
                    $q->whereBetween('created_at', [Carbon::parse($this->dateFrom)->startOfDay(), Carbon::parse($this->dateTo)->endOfDay()])
                        ->whereNotIn('order_status', ['Cancelled']);
                }
            ], 'order_total_amount')
            ->whereHas('orders', function ($q) {
                $q->whereBetween('created_at', [Carbon::parse($this->dateFrom)->startOfDay(), Carbon::parse($this->dateTo)->endOfDay()])
                    ->whereNotIn('order_status', ['Cancelled']);
            })
            ->orderBy('orders_count', 'desc')
            ->limit(10)
            ->get();
    }

    public function getJobOrderStats()
    {
        return User::whereHas('roles', function ($q) {
            $q->where('name', 'user');
        })
            ->withCount([
                'jobOrders' => function ($q) {
                    $q->whereBetween('created_at', [Carbon::parse($this->dateFrom)->startOfDay(), Carbon::parse($this->dateTo)->endOfDay()]);
                }
            ])
            ->whereHas('jobOrders', function ($q) {
                $q->whereBetween('created_at', [
                    Carbon::parse($this->dateFrom)->startOfDay(),
                    Carbon::parse($this->dateTo)->endOfDay()
                ]);

            })
            ->orderBy('job_orders_count', 'desc')
            ->limit(10)
            ->get();
    }

    // Report Tab Methods (from Performance Report)
    public function getOrderStatistics()
    {
        $start = $this->dateFrom ? Carbon::parse($this->dateFrom)->startOfDay() : now()->subDays(30)->startOfDay();
        $end = $this->dateTo ? Carbon::parse($this->dateTo)->endOfDay() : now()->endOfDay();

        $query = Order::whereBetween('created_at', [$start, $end])
            ->whereNotIn('order_status', ['Cancelled']);

        if ($this->userId) {
            $query->where('user_id', $this->userId);
        }

        $totalOrders = $query->count();
        $totalRevenue = $query->sum('order_total_amount');
        $avgOrderValue = $totalOrders > 0 ? $totalRevenue / $totalOrders : 0;

        return [
            'total_orders' => $totalOrders,
            'total_revenue' => $totalRevenue,
            'avg_order_value' => $avgOrderValue
        ];
    }

    public function getJobOrderStatistics()
    {
        $start = $this->dateFrom ? Carbon::parse($this->dateFrom)->startOfDay() : now()->subDays(30)->startOfDay();
        $end = $this->dateTo ? Carbon::parse($this->dateTo)->endOfDay() : now()->endOfDay();

        $query = JobOrder::whereBetween('created_at', [$start, $end]);

        if ($this->userId) {
            $query->where('created_by', $this->userId);
        }

        return [
            'total_job_orders' => $query->count()
        ];
    }


    public function getOrdersList()
    {
        $query = Order::with(['user', 'product'])
            ->whereBetween('created_at', [
                Carbon::parse($this->dateFrom)->startOfDay(),
                Carbon::parse($this->dateTo)->endOfDay()
            ])

            ->whereNotIn('order_status', ['Cancelled']);

        if ($this->userId) {
            $query->where('user_id', $this->userId);
        }

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('transaction_code', 'like', '%' . $this->search . '%')
                    ->orWhereHas('user', function ($subQuery) {
                        $subQuery->where('name', 'like', '%' . $this->search . '%')
                            ->orWhere('email', 'like', '%' . $this->search . '%');
                    })
                    ->orWhereHas('product', function ($subQuery) {
                        $subQuery->where('product_name', 'like', '%' . $this->search . '%');
                    });
            });
        }

        return $query->orderBy('created_at', 'desc')->paginate($this->perPage);
    }

    public function getJobOrdersList()
    {
        $query = JobOrder::with(['creator'])
            ->whereBetween('created_at', [
                Carbon::parse($this->dateFrom)->startOfDay(),
                Carbon::parse($this->dateTo)->endOfDay()
            ]);


        if ($this->userId) {
            $query->where('created_by', $this->userId);
        }

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('order_reference', 'like', '%' . $this->search . '%')
                    ->orWhere('customer_name', 'like', '%' . $this->search . '%')
                    ->orWhere('product', 'like', '%' . $this->search . '%')
                    ->orWhereHas('creator', function ($subQuery) {
                        $subQuery->where('name', 'like', '%' . $this->search . '%')
                            ->orWhere('email', 'like', '%' . $this->search . '%');
                    });
            });
        }

        return $query->orderBy('created_at', 'desc')->paginate($this->perPage);
    }

    public function getUsersList()
    {
        $query = User::whereHas('roles', function ($q) {
            $q->where('name', 'user');
        })
            ->withCount([
                'orders' => function ($q) {
                    $q->whereBetween('created_at', [
                        Carbon::parse($this->dateFrom)->startOfDay(),
                        Carbon::parse($this->dateTo)->endOfDay()
                    ])

                        ->whereNotIn('order_status', ['Cancelled']);
                }
            ])
            ->withSum([
                'orders' => function ($q) {
                    $q->whereBetween('created_at', [
                        Carbon::parse($this->dateFrom)->startOfDay(),
                        Carbon::parse($this->dateTo)->endOfDay()
                    ])

                        ->whereNotIn('order_status', ['Cancelled']);
                }
            ], 'order_total_amount');

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('email', 'like', '%' . $this->search . '%');
            });
        }

        return $query->orderBy('name', 'asc')->paginate($this->perPage);
    }

    public function sortBy($field)
    {
        if ($this->sortBy === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedFilterType()
    {
        $this->resetPage();
    }

    public function updatedReportType()
    {
        $this->resetPage();
    }

    public function updatedUserId()
    {
        $this->resetPage();
    }

    public function updatedDateFrom()
    {
        $this->resetPage();
    }

    public function updatedDateTo()
    {
        $this->resetPage();
    }

    // Notification methods
    public function getNotificationStats()
    {
        $query = \App\Models\OrderNotification::query();

        if ($this->notificationDateFrom && $this->notificationDateTo) {
            $query->whereBetween('created_at', [
                $this->notificationDateFrom . ' 00:00:00',
                $this->notificationDateTo . ' 23:59:59'
            ]);
        }

        return [
            'total_notifications' => $query->count(),
            'unread_notifications' => $query->where('is_read', false)->count(),
            'order_updates' => $query->where('type', 'order_update')->count(),
            'completion_alerts' => $query->where('type', 'completion')->count(),
        ];
    }

    public function getNotifications()
    {
        $query = \App\Models\OrderNotification::with(['order.user'])
            ->orderBy('created_at', 'desc');
        if ($this->notificationType !== 'all') {
            $query->where(function ($q) {
                $q->where('type', 'like', '%' . $this->notificationType . '%');
            });
        }


        // Filter by status
        if ($this->notificationStatus === 'unread') {
            $query->where('is_read', false);
        } elseif ($this->notificationStatus === 'read') {
            $query->where('is_read', true);
        }

        // Filter by date range
        if ($this->notificationDateFrom && $this->notificationDateTo) {
            $query->whereBetween('created_at', [
                $this->notificationDateFrom . ' 00:00:00',
                $this->notificationDateTo . ' 23:59:59'
            ]);
        }

        return $query->paginate($this->perPage);
    }

    public function markAsRead($notificationId)
    {
        $notification = \App\Models\OrderNotification::find($notificationId);
        if ($notification) {
            $notification->update(['is_read' => true]);
            $this->dispatch('toastr', data: [
                'type' => 'success',
                'message' => 'Notification marked as read'
            ]);
        }
    }

    public function markAllAsRead()
    {
        \App\Models\OrderNotification::where('is_read', false)->update(['is_read' => true]);
        $this->dispatch('toastr', data: [
            'type' => 'success',
            'message' => 'All notifications marked as read'
        ]);
    }

    public function deleteNotification($notificationId)
    {
        $notification = \App\Models\OrderNotification::find($notificationId);
        if ($notification) {
            $notification->delete();
            $this->dispatch('toastr', data: [
                'type' => 'success',
                'message' => 'Notification deleted'
            ]);
        }
    }

    public function clearAllNotifications()
    {
        \App\Models\OrderNotification::truncate();
        $this->dispatch('toastr', data: [
            'type' => 'success',
            'message' => 'All notifications cleared'
        ]);
    }

    public function updatedNotificationType()
    {
        $this->resetPage();
    }

    public function updatedNotificationStatus()
    {
        $this->resetPage();
    }

    public function updatedNotificationDateFrom()
    {
        $this->resetPage();
    }

    public function updatedNotificationDateTo()
    {
        $this->resetPage();
    }

    public function render()
    {
        $data = [];
        $userStats = [];
        $overviewStats = null;
        $dailyPerformance = [];
        $orderStats = null;
        $jobOrderStats = null;
        $notificationStats = null;
        $notifications = null;
        $unreadNotificationsCount = 0;

        if ($this->activeTab === 'overview') {
            $overviewStats = $this->getOverviewStats();
            $dailyPerformance = $this->getDailyPerformance();
        } elseif ($this->activeTab === 'tracker') {
            $data = $this->filterType === 'orders'
                ? $this->getOrderPerformance()
                : $this->getJobOrderPerformance();
            $userStats = $this->filterType === 'orders'
                ? $this->getUserOrderStats()
                : $this->getJobOrderStats();
        } elseif ($this->activeTab === 'notifications') {
            $notificationStats = $this->getNotificationStats();
            $notifications = $this->getNotifications();
        } else { // report tab
            $orderStats = $this->getOrderStatistics();
            $jobOrderStats = $this->getJobOrderStatistics();

            if ($this->reportType === 'orders') {
                $data = $this->getOrdersList();
            } elseif ($this->reportType === 'job_orders') {
                $data = $this->getJobOrdersList();
            } else {
                $data = $this->getUsersList();
            }
        }

        // Get unread notifications count for all tabs
        $unreadNotificationsCount = \App\Models\OrderNotification::where('is_read', false)->count();

        return view('livewire.admin.performance-management', [
            'data' => $data,
            'userStats' => $userStats,
            'overviewStats' => $overviewStats,
            'dailyPerformance' => $dailyPerformance,
            'orderStats' => $orderStats,
            'jobOrderStats' => $jobOrderStats,
            'notificationStats' => $notificationStats,
            'notifications' => $notifications,
            'unreadNotificationsCount' => $unreadNotificationsCount,
            'trackerStats' => $this->getTrackerStats(),

        ]);
    }

    // Export Methods
    public function exportPdf()
    {
        try {
            $data = $this->getExportData();

            $pdf = Pdf::loadView('exports.performance-report-pdf', compact('data'));
            $pdf->setPaper('A4', 'landscape');

            $filename = 'performance-report-' . now()->format('Y-m-d-H-i-s') . '.pdf';
            return response()->streamDownload(function () use ($pdf) {
                echo $pdf->output();
            }, $filename);
        } catch (\Exception $e) {
            \Log::error('PDF Export Error: ' . $e->getMessage());
            $this->dispatch('toastr', data: [
                'type' => 'error',
                'message' => 'Error generating PDF: ' . $e->getMessage()
            ]);
        }
    }

    public function exportExcel()
    {
        try {
            $data = $this->getExportData();

            $filename = 'performance-report-' . now()->format('Y-m-d-H-i-s') . '.csv';

            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ];

            $callback = function () use ($data) {
                $file = fopen('php://output', 'w');

                // Add BOM for UTF-8
                fwrite($file, "\xEF\xBB\xBF");

                // Company Header
                fputcsv($file, ['NATURA SMILES INC.']);
                fputcsv($file, ['Filinvest Technology Park, Ciudad de Calamba, Punta, Calamba, Philippines']);
                fputcsv($file, ['Phone: 0917 186 5354']);
                fputcsv($file, []);

                // Report Header
                fputcsv($file, ['PERFORMANCE REPORT']);
                fputcsv($file, ['=====================================']);
                fputcsv($file, []);

                // Report Information
                fputcsv($file, ['REPORT INFORMATION']);
                fputcsv($file, ['Generated Date', $data['generated_at']]);
                fputcsv($file, ['Generated By', $data['generated_by']]);
                fputcsv($file, ['Report Period', $data['date_from'] . ' to ' . $data['date_to']]);
                fputcsv($file, ['Report Type', 'Performance Management Analysis']);
                fputcsv($file, []);

                // Overview Statistics
                fputcsv($file, ['OVERVIEW STATISTICS']);
                fputcsv($file, ['=====================================']);
                fputcsv($file, ['Metric', 'Value', 'Description']);
                fputcsv($file, ['Total Orders', number_format($data['overview']['total_orders']), 'All orders in the system']);
                fputcsv($file, ['Total Revenue', '₱' . number_format($data['overview']['total_revenue'], 2), 'Total revenue generated']);
                fputcsv($file, ['Average Order Value', '₱' . number_format($data['overview']['average_order_value'], 2), 'Average value per order']);
                fputcsv($file, ['Total Job Orders', number_format($data['overview']['total_job_orders']), 'All job orders in the system']);
                fputcsv($file, ['Active Users', number_format($data['overview']['active_users']), 'Users with orders']);
                fputcsv($file, []);

                // Order Status Breakdown
                fputcsv($file, ['ORDER STATUS BREAKDOWN']);
                fputcsv($file, ['=====================================']);
                fputcsv($file, ['Status', 'Count', 'Percentage', 'Description']);
                foreach ($data['order_status_breakdown'] as $status => $count) {
                    $percentage = $data['overview']['total_orders'] > 0 ? round(($count / $data['overview']['total_orders']) * 100, 2) : 0;
                    $description = $status === 'Paid' ? 'Completed orders' :
                        ($status === 'Pending' ? 'Awaiting payment' :
                            ($status === 'Cancelled' ? 'Cancelled orders' : 'Other status'));
                    fputcsv($file, [$status, number_format($count), $percentage . '%', $description]);
                }
                fputcsv($file, []);

                // Job Order Status Breakdown
                fputcsv($file, ['JOB ORDER STATUS BREAKDOWN']);
                fputcsv($file, ['=====================================']);
                fputcsv($file, ['Status', 'Count', 'Percentage', 'Description']);
                foreach ($data['job_order_status_breakdown'] as $status => $count) {
                    $percentage = $data['overview']['total_job_orders'] > 0 ? round(($count / $data['overview']['total_job_orders']) * 100, 2) : 0;
                    $description = $status === 'Completed' ? 'Finished job orders' :
                        ($status === 'In progress' ? 'Currently processing' :
                            ($status === 'Cancelled' ? 'Cancelled job orders' : 'Other status'));
                    fputcsv($file, [$status, number_format($count), $percentage . '%', $description]);
                }
                fputcsv($file, []);

                // Top Performing Users
                fputcsv($file, ['TOP PERFORMING USERS']);
                fputcsv($file, ['=====================================']);
                fputcsv($file, ['Rank', 'User Name', 'Email', 'Total Orders', 'Total Spent (₱)', 'Average Order Value (₱)', 'Last Order Date', 'Performance Level']);
                foreach ($data['top_users'] as $index => $user) {
                    $performanceLevel = $index < 3 ? 'Top Performer' :
                        ($index < 7 ? 'High Performer' : 'Regular User');
                    fputcsv($file, [
                        $index + 1,
                        $user['name'],
                        $user['email'],
                        number_format($user['order_count']),
                        number_format($user['total_spent'], 2),
                        number_format($user['average_order_value'], 2),
                        $user['last_order_date'],
                        $performanceLevel
                    ]);
                }
                fputcsv($file, []);

                // Daily Performance Data
                fputcsv($file, ['DAILY PERFORMANCE DATA']);
                fputcsv($file, ['=====================================']);
                fputcsv($file, ['Date', 'Orders Count', 'Revenue (₱)', 'Job Orders Count', 'Daily Average Revenue (₱)']);
                foreach ($data['daily_performance'] as $day) {
                    $dailyAvg = $day['orders_count'] > 0 ? round($day['revenue'] / $day['orders_count'], 2) : 0;
                    fputcsv($file, [
                        $day['date'],
                        number_format($day['orders_count']),
                        number_format($day['revenue'], 2),
                        number_format($day['job_orders_count']),
                        number_format($dailyAvg, 2)
                    ]);
                }
                fputcsv($file, []);

                // Summary
                fputcsv($file, ['SUMMARY']);
                fputcsv($file, ['=====================================']);
                fputcsv($file, ['Total Revenue Generated', '₱' . number_format($data['overview']['total_revenue'], 2)]);
                fputcsv($file, ['Total Orders Processed', number_format($data['overview']['total_orders'])]);
                fputcsv($file, ['Total Job Orders', number_format($data['overview']['total_job_orders'])]);
                fputcsv($file, ['Active Users', number_format($data['overview']['active_users'])]);
                fputcsv($file, ['Average Order Value', '₱' . number_format($data['overview']['average_order_value'], 2)]);
                fputcsv($file, []);

                // Footer
                fputcsv($file, ['Report Generated by Natura System Performance Management Module']);
                fputcsv($file, ['© ' . date('Y') . ' Natura System. All rights reserved.']);

                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        } catch (\Exception $e) {
            \Log::error('Excel Export Error: ' . $e->getMessage());
            $this->dispatch('toastr', data: [
                'type' => 'error',
                'message' => 'Error generating Excel: ' . $e->getMessage()
            ]);
        }
    }

    private function getExportData()
    {
        $startDate = $this->dateFrom ? Carbon::parse($this->dateFrom)->startOfDay() : now()->subDays(30)->startOfDay();
        $endDate = $this->dateTo ? Carbon::parse($this->dateTo)->endOfDay() : now()->endOfDay();

        // Get overview statistics
        $totalOrders = Order::whereBetween('created_at', [$startDate, $endDate])->count();
        $totalRevenue = Order::whereBetween('created_at', [$startDate, $endDate])
            ->whereNotIn('order_status', ['Cancelled'])
            ->sum('order_total_amount');
        $averageOrderValue = $totalOrders > 0 ? $totalRevenue / $totalOrders : 0;
        $totalJobOrders = JobOrder::whereBetween('created_at', [$startDate, $endDate])->count();
        $activeUsers = User::whereHas('orders', function ($q) use ($startDate, $endDate) {
            $q->whereBetween('created_at', [$startDate, $endDate]);
        })->count();

        // Order status breakdown
        $orderStatusBreakdown = Order::whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('order_status, count(*) as count')
            ->groupBy('order_status')
            ->pluck('count', 'order_status')
            ->toArray();

        // Job order status breakdown
        $jobOrderStatusBreakdown = JobOrder::whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->mapWithKeys(function ($count, $status) {
                // Convert status to proper case for display
                $displayStatus = ucfirst(str_replace('_', ' ', $status));
                return [$displayStatus => $count];
            })
            ->toArray();

        // Top performing users - simplified approach
        $topUsers = User::whereHas('orders', function ($q) use ($startDate, $endDate) {
            $q->whereBetween('created_at', [$startDate, $endDate]);
        })
            ->with([
                'orders' => function ($q) use ($startDate, $endDate) {
                    $q->whereBetween('created_at', [$startDate, $endDate])
                        ->whereNotIn('order_status', ['Cancelled']);
                }
            ])
            ->get()
            ->map(function ($user) {
                $userOrders = $user->orders;
                $totalSpent = $userOrders->sum('order_total_amount');
                $orderCount = $userOrders->count();
                $lastOrder = $userOrders->sortByDesc('created_at')->first();

                return [
                    'name' => $user->name,
                    'email' => $user->email,
                    'order_count' => $orderCount,
                    'total_spent' => $totalSpent,
                    'average_order_value' => $orderCount > 0 ? $totalSpent / $orderCount : 0,
                    'last_order_date' => $lastOrder ? $lastOrder->created_at->format('Y-m-d') : 'N/A'
                ];
            })
            ->sortByDesc('order_count')
            ->take(10)
            ->values();

        // Daily performance data
        $dailyPerformance = [];
        $currentDate = $startDate->copy();
        while ($currentDate->lte($endDate)) {
            $dayOrders = Order::whereDate('created_at', $currentDate)->count();
            $dayRevenue = Order::whereDate('created_at', $currentDate)
                ->whereNotIn('order_status', ['Cancelled'])
                ->sum('order_total_amount');
            $dayJobOrders = JobOrder::whereDate('created_at', $currentDate)->count();

            $dailyPerformance[] = [
                'date' => $currentDate->format('Y-m-d'),
                'orders_count' => $dayOrders,
                'revenue' => $dayRevenue,
                'job_orders_count' => $dayJobOrders
            ];

            $currentDate->addDay();
        }

        return [
            'generated_at' => now()->format('Y-m-d H:i:s'),
            'generated_by' => auth()->user()->name ?? 'System',
            'date_from' => $startDate->format('Y-m-d'),
            'date_to' => $endDate->format('Y-m-d'),
            'overview' => [
                'total_orders' => $totalOrders,
                'total_revenue' => $totalRevenue,
                'average_order_value' => $averageOrderValue,
                'total_job_orders' => $totalJobOrders,
                'active_users' => $activeUsers
            ],
            'order_status_breakdown' => $orderStatusBreakdown,
            'job_order_status_breakdown' => $jobOrderStatusBreakdown,
            'top_users' => $topUsers,
            'daily_performance' => $dailyPerformance
        ];
    }

    public function refresh()
    {
        $this->dispatch('toastr', data: [
            'type' => 'success',
            'message' => 'Performance data refreshed successfully!'
        ]);
    }

    public function getTrackerStats()
    {
        $start = \Carbon\Carbon::parse($this->dateFrom)->startOfDay();
        $end = \Carbon\Carbon::parse($this->dateTo)->endOfDay();

        // Use exactly the same computation logic as the one used in the Performance Tracker cards
        $orders = \App\Models\Order::whereBetween('created_at', [$start, $end])
            ->whereNotIn('order_status', ['Cancelled']);

        $totalOrders = $orders->count();
        $totalRevenue = $orders->sum('order_total_amount'); // ✅ same as the bottom card
        $totalJobOrders = \App\Models\JobOrder::whereBetween('created_at', [$start, $end])->count();

        $activeUsers = \App\Models\User::whereHas('orders', function ($q) use ($start, $end) {
            $q->whereBetween('created_at', [$start, $end])
                ->whereNotIn('order_status', ['Cancelled']);
        })->count();

        return [
            'total_orders' => $totalOrders,
            'total_revenue' => $totalRevenue, // ✅ make sure this matches bottom card
            'total_job_orders' => $totalJobOrders,
            'active_users' => $activeUsers,
        ];
    }


}
