<?php

namespace App\Services;

use App\Models\Order;
use App\Models\JobOrder;
use App\Models\OrderNotification;
use App\Models\JobOrderNotification;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use App\Mail\OrderProgressNotification;
use App\Mail\JobOrderProgressNotification;

class NotificationService
{
    /**
     * Send notification for order progress updates
     */
    public function notifyOrderProgress(Order $order, string $status, string $message = null, array $metadata = [])
    {
        try {
            // Create notification record
            $notification = OrderNotification::create([
                'order_id' => $order->id,
                'type' => $this->getOrderNotificationType($status),
                'title' => $this->getOrderNotificationTitle($status),
                'message' => $message ?: $this->getOrderNotificationMessage($status, $order),
                'is_read' => false,
                'metadata' => array_merge($metadata, [
                    'order_status' => $status,
                    'order_code' => $order->transaction_code,
                    'customer_name' => $order->user->name,
                    'updated_at' => now()->toISOString()
                ])
            ]);

            // Send email notification to customer
            if ($order->user->email) {
                Mail::to($order->user->email)->send(
                    new OrderProgressNotification($order, $status, $notification)
                );
            }

            // Send email notification to all admins
            $admins = User::role('admin')->get();
            foreach ($admins as $admin) {
                if ($admin->email) {
                    Mail::to($admin->email)->send(
                        new OrderProgressNotification($order, $status, $notification, true)
                    );
                }
            }

            // Broadcast real-time notification
            $this->broadcastNotification($notification, 'order');

            Log::info("Order progress notification sent for order {$order->id} with status {$status}");

            return $notification;
        } catch (\Exception $e) {
            Log::error("Failed to send order progress notification: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Send notification for job order progress updates
     */
    public function notifyJobOrderProgress(JobOrder $jobOrder, string $status, string $message = null, array $metadata = [])
    {
        try {
            // Create notification record
            $notification = JobOrderNotification::create([
                'job_order_id' => $jobOrder->id,
                'type' => $this->getJobOrderNotificationType($status),
                'title' => $this->getJobOrderNotificationTitle($status),
                'message' => $message ?: $this->getJobOrderNotificationMessage($status, $jobOrder),
                'is_read' => false,
                'metadata' => array_merge($metadata, [
                    'job_order_status' => $status,
                    'job_order_reference' => $jobOrder->order_reference,
                    'customer_name' => $jobOrder->customer_name,
                    'updated_at' => now()->toISOString()
                ])
            ]);

            // Send email notification to all admins
            $admins = User::role('admin')->get();
            foreach ($admins as $admin) {
                if ($admin->email) {
                    Mail::to($admin->email)->send(
                        new JobOrderProgressNotification($jobOrder, $status, $notification)
                    );
                }
            }

            // Broadcast real-time notification
            $this->broadcastNotification($notification, 'job_order');

            Log::info("Job order progress notification sent for job order {$jobOrder->id} with status {$status}");

            return $notification;
        } catch (\Exception $e) {
            Log::error("Failed to send job order progress notification: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get order notification type based on status
     */
    private function getOrderNotificationType(string $status): string
    {
        return match ($status) {
            // All buy, new order, and repurchase related statuses
            'Pending', 'Processing', 'To Deliver', 'Delivered', 'Paid', 'Completed' => 'order_update',

            // Cancelled orders
            'Cancelled' => 'cancelled_order',

            // Default fallback
            default => 'order_update'
        };
    }


    /**
     * Get job order notification type based on status
     */
    private function getJobOrderNotificationType(string $status): string
    {
        return match ($status) {
            'pending' => 'job_order_update',
            'in_progress' => 'job_order_update',
            'completed' => 'job_order_completion',
            'cancelled' => 'job_order_cancellation',
            default => 'job_order_update'
        };
    }

    /**
     * Get order notification title based on status
     */
    private function getOrderNotificationTitle(string $status): string
    {
        return match ($status) {
            'Pending' => 'Order Received',
            'Processing' => 'Order Processing Started',
            'To Deliver' => 'Order Ready for Delivery',
            'Delivered' => 'Order Delivered',
            'Paid' => 'Payment Received',
            'Completed' => 'Order Completed',
            'Cancelled' => 'Order Cancelled',
            default => 'Order Status Updated'
        };
    }

    /**
     * Get job order notification title based on status
     */
    private function getJobOrderNotificationTitle(string $status): string
    {
        return match ($status) {
            'pending' => 'Job Order Created',
            'in_progress' => 'Job Order In Progress',
            'completed' => 'Job Order Completed',
            'cancelled' => 'Job Order Cancelled',
            default => 'Job Order Status Updated'
        };
    }

    /**
     * Get order notification message based on status
     */
    private function getOrderNotificationMessage(string $status, Order $order): string
    {
        $orderCode = $order->transaction_code;
        $customerName = $order->user->name;

        return match ($status) {
            'Pending' => "Your order #{$orderCode} has been received and is being prepared.",
            'Processing' => "Your order #{$orderCode} is now being processed. We'll update you on the progress.",
            'To Deliver' => "Great news! Your order #{$orderCode} is ready and will be delivered soon.",
            'Delivered' => "Your order #{$orderCode} has been successfully delivered. Thank you for choosing us!",
            'Paid' => "Payment for order #{$orderCode} has been received. Thank you!",
            'Completed' => "Your order #{$orderCode} has been completed successfully. We hope you're satisfied!",
            'Cancelled' => "Your order #{$orderCode} has been cancelled. Please contact us if you have any questions.",
            default => "Your order #{$orderCode} status has been updated to {$status}."
        };
    }

    /**
     * Get job order notification message based on status
     */
    private function getJobOrderNotificationMessage(string $status, JobOrder $jobOrder): string
    {
        $jobOrderRef = $jobOrder->order_reference;
        $customerName = $jobOrder->customer_name;

        return match ($status) {
            'pending' => "New job order #{$jobOrderRef} for {$customerName} has been created and is awaiting processing.",
            'in_progress' => "Job order #{$jobOrderRef} for {$customerName} is now in progress. Production has started.",
            'completed' => "Job order #{$jobOrderRef} for {$customerName} has been completed successfully.",
            'cancelled' => "Job order #{$jobOrderRef} for {$customerName} has been cancelled.",
            default => "Job order #{$jobOrderRef} for {$customerName} status has been updated to {$status}."
        };
    }

    /**
     * Broadcast notification in real-time
     */
    private function broadcastNotification($notification, string $type)
    {
        try {
            // Broadcast to all users
            broadcast(new \App\Events\NotificationBroadcast($notification, $type))->toOthers();
        } catch (\Exception $e) {
            Log::error("Failed to broadcast notification: " . $e->getMessage());
        }
    }

    /**
     * Get unread notifications count for a user
     */
    public function getUnreadCount(User $user): int
    {
        $count = 0;

        try {
            $count += OrderNotification::unread()->count();
        } catch (\Exception $e) {
            Log::warning("Order notifications table not found: " . $e->getMessage());
        }

        // Only try job order notifications if the table exists
        try {
            if (Schema::hasTable('job_order_notifications')) {
                $count += JobOrderNotification::unread()->count();
            }
        } catch (\Exception $e) {
            Log::warning("Job order notifications table not found: " . $e->getMessage());
        }

        return $count;
    }

    /**
     * Mark notification as read
     */
    public function markAsRead($notificationId, string $type)
    {
        try {
            if ($type === 'order') {
                $notification = OrderNotification::find($notificationId);
            } else {
                $notification = JobOrderNotification::find($notificationId);
            }

            if ($notification) {
                $notification->markAsRead();
                return true;
            }

            return false;
        } catch (\Exception $e) {
            Log::error("Failed to mark notification as read: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Send notification for return request activities
     */
    public function notifyReturnRequest(Order $order, string $action, string $message = null, array $metadata = [])
    {
        try {
            // Create notification record
            $notification = OrderNotification::create([
                'order_id' => $order->id,
                'type' => 'return_request',
                'title' => $this->getReturnNotificationTitle($action),
                'message' => $message ?: $this->getReturnNotificationMessage($action, $order),
                'is_read' => false,
                'metadata' => array_merge($metadata, [
                    'return_action' => $action,
                    'order_code' => $order->transaction_code,
                    'customer_name' => $order->user->name,
                    'updated_at' => now()->toISOString()
                ])
            ]);

            // Send email notification to all admins
            $admins = User::role('admin')->get();
            foreach ($admins as $admin) {
                if ($admin->email) {
                    Mail::to($admin->email)->send(
                        new OrderProgressNotification($order, $action, $notification, true)
                    );
                }
            }

            // Broadcast real-time notification
            $this->broadcastNotification($notification, 'return');

            Log::info("Return request notification sent for order {$order->id} with action {$action}");

            return $notification;
        } catch (\Exception $e) {
            Log::error("Failed to send return request notification: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Send notification for product sales activities
     */
    public function notifyProductSalesActivity(string $action, array $data = [], string $message = null)
    {
        try {
            // Create notification record
            $notification = OrderNotification::create([
                'order_id' => null,
                'type' => in_array($action, ['repurchase', 'new_order', 'buy_now'])
                    ? 'order_update'
                    : 'sales_activity',

                'title' => $this->getSalesNotificationTitle($action),
                'message' => $message ?: $this->getSalesNotificationMessage($action, $data),
                'is_read' => false,
                'metadata' => array_merge($data, [
                    'sales_action' => $action,
                    'updated_at' => now()->toISOString()
                ])
            ]);

            // 🚫 Leave this commented — it can crash due to missing order object
            /*
            $admins = User::role('admin')->get();
            foreach ($admins as $admin) {
                if ($admin->email) {
                    Mail::to($admin->email)->send(
                        new \App\Mail\OrderProgressNotification(null, $action, $notification, true)
                    );
                }
            }
            */

            // ✅ Broadcast real-time notification (to show up in dropdown)
            $this->broadcastNotification($notification, 'sales');

            Log::info("✅ Product sales activity notification sent for action {$action}");

            return $notification;
        } catch (\Exception $e) {
            Log::error("❌ Failed to send product sales activity notification: " . $e->getMessage());
            return false;
        }
    }


    /**
     * Get return notification title based on action
     */
    private function getReturnNotificationTitle(string $action): string
    {
        return match ($action) {
            'requested' => 'Return Request Received',
            'approved' => 'Return Request Approved',
            'rejected' => 'Return Request Rejected',
            'processed' => 'Return Processed',
            default => 'Return Status Updated'
        };
    }

    /**
     * Get return notification message based on action
     */
    private function getReturnNotificationMessage(string $action, Order $order): string
    {
        $orderCode = $order->transaction_code;
        $customerName = $order->user->name;

        return match ($action) {
            'requested' => "Customer {$customerName} has requested a return for order #{$orderCode}.",
            'approved' => "Return request for order #{$orderCode} has been approved.",
            'rejected' => "Return request for order #{$orderCode} has been rejected.",
            'processed' => "Return for order #{$orderCode} has been processed successfully.",
            default => "Return status for order #{$orderCode} has been updated to {$action}."
        };
    }

    /**
     * Get sales notification title based on action
     */
    private function getSalesNotificationTitle(string $action): string
    {
        return match ($action) {
            'report_generated' => 'Sales Report Generated',
            'export_completed' => 'Sales Data Exported',
            'new_sale' => 'New Sale Recorded',
            'sale_updated' => 'Sale Record Updated',
            'repurchase' => 'Customer Purchased ',
            default => 'Order Updates'
        };
    }



    /**
     * Get sales notification message based on action
     */
    private function getSalesNotificationMessage(string $action, array $data): string
    {
        switch ($action) {
            case 'report_generated':
                return "Sales report has been generated for the selected period.";
            case 'export_completed':
                return "Sales data has been exported successfully.";
            case 'new_sale':
                return "A new sale has been recorded in the system.";
            case 'sale_updated':
                return "A sale record has been updated in the system.";
            case 'repurchase':
                $product = $data['product'] ?? 'a product';
                $amount = number_format($data['amount'] ?? 0, 2);
                return "A customer has purchased an item — {$product} for ₱{$amount}.";
            default:
                return "A new order update has been recorded.";
        }
    }


    /**
     * Get recent notifications
     */
    public function getRecentNotifications(int $limit = 10)
    {
        $allNotifications = collect();

        try {
            $orderNotifications = OrderNotification::with('order.user')
                ->orderBy('created_at', 'desc')
                ->limit($limit)
                ->get()
                ->map(function ($notification) {
                    return [
                        'id' => $notification->id,
                        'type' => 'order',
                        'title' => $notification->title,
                        'message' => $notification->message,
                        'is_read' => $notification->is_read,
                        'created_at' => $notification->created_at,
                        'order_code' => $notification->order->transaction_code ?? null,
                        'customer_name' => $notification->order->user->name ?? null,
                        'admin_url' => $this->getAdminUrl($notification->type, $notification->order_id ?? null),
                    ];
                });

            $allNotifications = $allNotifications->merge($orderNotifications);
        } catch (\Exception $e) {
            Log::warning("Failed to load order notifications: " . $e->getMessage());
        }

        // Only try job order notifications if the table exists
        try {
            if (Schema::hasTable('job_order_notifications')) {
                $jobOrderNotifications = JobOrderNotification::orderBy('created_at', 'desc')
                    ->limit($limit)
                    ->get()
                    ->map(function ($notification) {
                        return [
                            'id' => $notification->id,
                            'type' => 'job_order',
                            'title' => $notification->title,
                            'message' => $notification->message,
                            'is_read' => $notification->is_read,
                            'created_at' => $notification->created_at,
                            'job_order_reference' => $notification->jobOrder->order_reference ?? null,
                            'customer_name' => $notification->jobOrder->customer_name ?? null,
                            'admin_url' => $this->getAdminUrl('job_order', $notification->job_order_id ?? null),
                        ];
                    });

                $allNotifications = $allNotifications->merge($jobOrderNotifications);
            }
        } catch (\Exception $e) {
            Log::warning("Failed to load job order notifications: " . $e->getMessage());
        }

        return $allNotifications->sortByDesc('created_at')->take($limit);
    }




























    /**
     * Get all notifications with filtering and pagination
     */
    public function getAllNotifications(array $filters = [], int $perPage = 15, int $page = 1)
    {
        $search = $filters['search'] ?? '';
        $filterType = $filters['filterType'] ?? 'all';
        $filterStatus = $filters['filterStatus'] ?? 'all';
        $sortBy = $filters['sortBy'] ?? 'created_at';
        $sortDirection = $filters['sortDirection'] ?? 'desc';

        $allNotifications = collect();

        try {
            // Get order notifications
            $orderNotifications = OrderNotification::with(['order.user', 'order.product'])
                ->when($search, function ($query) use ($search) {
                    $query->where(function ($q) use ($search) {
                        $q->where('title', 'like', '%' . $search . '%')
                            ->orWhere('message', 'like', '%' . $search . '%')
                            ->orWhereHas('order', function ($q) use ($search) {
                                $q->where('transaction_code', 'like', '%' . $search . '%');
                            });
                    });
                })
                // 🔍 Type filter (improved mapping)
                ->when($filterType !== 'all', function ($query) use ($filterType) {
                    $typeMap = [
                        'order_update' => ['order', 'order_update', 'delivery', 'payment', 'completion'],
                        'job_order_update' => ['job_order', 'job_order_update', 'job_order_completion', 'job_order_cancellation'],
                        'return_request' => ['return', 'return_request'],
                        'sales_activity' => ['sales', 'sales_activity', 'product_sales_activity'],
                        'cancelled_order' => ['cancelled', 'cancelled_order'],
                        'feedback' => ['feedback', 'testimonial', 'review'],
                    ];

                    $mappedTypes = $typeMap[$filterType] ?? [$filterType];
                    $query->whereIn('type', $mappedTypes);
                })

                ->when($filterStatus !== 'all', function ($query) use ($filterStatus) {
                    if ($filterStatus === 'read') {
                        $query->where('is_read', true);
                    } elseif ($filterStatus === 'unread') {
                        $query->where('is_read', false);
                    }
                })
                ->orderBy($sortBy, $sortDirection)
                ->get()
                ->map(function ($notification) {
                    return [
                        'id' => $notification->id,
                        'type' => 'order',
                        'title' => $notification->title,
                        'message' => $notification->message,
                        'is_read' => $notification->is_read,
                        'created_at' => $notification->created_at,
                        'read_at' => $notification->read_at,
                        'order_code' => $notification->order ? $notification->order->transaction_code : null,
                        'customer_name' => $notification->order && $notification->order->user ? $notification->order->user->name : null,
                        'product_name' => $notification->order && $notification->order->product ? $notification->order->product->product_name : null,
                        'admin_url' => $this->getAdminUrl($notification->type, $notification->order_id ?? null),
                    ];
                });

            $allNotifications = $allNotifications->merge($orderNotifications);
        } catch (\Exception $e) {
            Log::warning("Failed to load order notifications: " . $e->getMessage());
        }

        // Get job order notifications if table exists
        try {
            if (Schema::hasTable('job_order_notifications')) {
                $jobOrderNotifications = JobOrderNotification::with(['jobOrder'])
                    ->when($search, function ($query) use ($search) {
                        $query->where(function ($q) use ($search) {
                            $q->where('title', 'like', '%' . $search . '%')
                                ->orWhere('message', 'like', '%' . $search . '%')
                                ->orWhereHas('jobOrder', function ($q) use ($search) {
                                    $q->where('order_reference', 'like', '%' . $search . '%');
                                });
                        });
                    })
                    // 🔍 Type filter with mapped categories
                    ->when($filterType !== 'all', function ($query) use ($filterType) {
                        $typeMap = [
                            'order_update' => ['order', 'order_update', 'delivery', 'payment', 'completion'],
                            'job_order_update' => ['job_order', 'job_order_update', 'job_order_completion', 'job_order_cancellation'],
                            'return_request' => ['return', 'return_request'],
                            'sales_activity' => ['sales', 'sales_activity', 'product_sales_activity'],
                            'cancelled_order' => ['cancelled', 'cancelled_order'],
                            'feedback' => ['feedback', 'testimonial', 'review'],
                        ];

                        $mappedTypes = $typeMap[$filterType] ?? [$filterType];
                        $query->whereIn('type', $mappedTypes);
                    })

                    ->when($filterStatus !== 'all', function ($query) use ($filterStatus) {
                        if ($filterStatus === 'read') {
                            $query->where('is_read', true);
                        } elseif ($filterStatus === 'unread') {
                            $query->where('is_read', false);
                        }
                    })
                    ->orderBy($sortBy, $sortDirection)
                    ->get()
                    ->map(function ($notification) {
                        return [
                            'id' => $notification->id,
                            'type' => 'job_order',
                            'title' => $notification->title,
                            'message' => $notification->message,
                            'is_read' => $notification->is_read,
                            'created_at' => $notification->created_at,
                            'read_at' => $notification->read_at,
                            'job_order_reference' => $notification->jobOrder ? $notification->jobOrder->order_reference : null,
                            'customer_name' => $notification->jobOrder ? $notification->jobOrder->customer_name : null,
                            'admin_url' => $this->getAdminUrl('job_order', $notification->job_order_id ?? null),
                        ];
                    });

                $allNotifications = $allNotifications->merge($jobOrderNotifications);
            }
        } catch (\Exception $e) {
            Log::warning("Failed to load job order notifications: " . $e->getMessage());
        }

        // Combine and sort all notifications
        $notifications = $allNotifications->sortByDesc($sortBy)->values();

        // Apply pagination manually using LengthAwarePaginator
        $total = $notifications->count();
        $currentPage = $page ?: 1;

        // Get the items for the current page
        $items = $notifications->forPage($currentPage, $perPage);

        // Create a LengthAwarePaginator instance
        return new \Illuminate\Pagination\LengthAwarePaginator(
            $items,
            $total,
            $perPage,
            $currentPage,
            [
                'path' => request()->url(),
                'pageName' => 'page',
            ]
        );
    }

    /**
     * Get notifications for dropdown (limited count)
     */
    public function getNotificationsForDropdown(array $filters = [], int $limit = 10)
    {
        $search = $filters['search'] ?? '';
        $filterType = $filters['filterType'] ?? 'all';
        $filterStatus = $filters['filterStatus'] ?? 'all';

        $allNotifications = collect();

        try {
            // Get order notifications
            $orderNotifications = OrderNotification::with(['order.user', 'order.product'])
                ->when($search, function ($query) use ($search) {
                    $query->where(function ($q) use ($search) {
                        $q->where('title', 'like', '%' . $search . '%')
                            ->orWhere('message', 'like', '%' . $search . '%')
                            ->orWhereHas('order', function ($q) use ($search) {
                                $q->where('transaction_code', 'like', '%' . $search . '%');
                            });
                    });
                })
                ->when($filterType !== 'all', function ($query) use ($filterType) {
                    $query->where('type', $filterType);
                })
                ->when($filterStatus !== 'all', function ($query) use ($filterStatus) {
                    if ($filterStatus === 'read') {
                        $query->where('is_read', true);
                    } elseif ($filterStatus === 'unread') {
                        $query->where('is_read', false);
                    }
                })
                ->orderBy('created_at', 'desc')
                ->get()
                ->map(function ($notification) {
                    return [
                        'id' => $notification->id,
                        'type' => 'order',
                        'title' => $notification->title,
                        'message' => $notification->message,
                        'is_read' => $notification->is_read,
                        'created_at' => $notification->created_at,
                        'read_at' => $notification->read_at,
                        'order_code' => $notification->order ? $notification->order->transaction_code : null,
                        'customer_name' => $notification->order && $notification->order->user ? $notification->order->user->name : null,
                        'product_name' => $notification->order && $notification->order->product ? $notification->order->product->product_name : null,
                        'admin_url' => $this->getAdminUrl($notification->type, $notification->order_id ?? null),
                    ];
                });

            $allNotifications = $allNotifications->merge($orderNotifications);
        } catch (\Exception $e) {
            Log::warning("Failed to load order notifications: " . $e->getMessage());
        }

        // Get job order notifications if table exists
        try {
            if (Schema::hasTable('job_order_notifications')) {
                $jobOrderNotifications = JobOrderNotification::with(['jobOrder'])
                    ->when($search, function ($query) use ($search) {
                        $query->where(function ($q) use ($search) {
                            $q->where('title', 'like', '%' . $search . '%')
                                ->orWhere('message', 'like', '%' . $search . '%')
                                ->orWhereHas('jobOrder', function ($q) use ($search) {
                                    $q->where('order_reference', 'like', '%' . $search . '%');
                                });
                        });
                    })
                    ->when($filterType !== 'all', function ($query) use ($filterType) {
                        $query->where('type', $filterType);
                    })
                    ->when($filterStatus !== 'all', function ($query) use ($filterStatus) {
                        if ($filterStatus === 'read') {
                            $query->where('is_read', true);
                        } elseif ($filterStatus === 'unread') {
                            $query->where('is_read', false);
                        }
                    })
                    ->orderBy('created_at', 'desc')
                    ->get()
                    ->map(function ($notification) {
                        return [
                            'id' => $notification->id,
                            'type' => 'job_order',
                            'title' => $notification->title,
                            'message' => $notification->message,
                            'is_read' => $notification->is_read,
                            'created_at' => $notification->created_at,
                            'read_at' => $notification->read_at,
                            'job_order_reference' => $notification->jobOrder ? $notification->jobOrder->order_reference : null,
                            'customer_name' => $notification->jobOrder ? $notification->jobOrder->customer_name : null,
                            'admin_url' => $this->getAdminUrl('job_order', $notification->job_order_id ?? null),
                        ];
                    });

                $allNotifications = $allNotifications->merge($jobOrderNotifications);
            }
        } catch (\Exception $e) {
            Log::warning("Failed to load job order notifications: " . $e->getMessage());
        }

        // Combine and sort all notifications, then limit
        return $allNotifications->sortByDesc('created_at')->take($limit);
    }

    /**
     * Get admin URL for notification type
     */
    private function getAdminUrl(string $type, $id = null): string
    {
        return match ($type) {
            // Order-related notifications
            'order',
            'order_update',
            'delivery',
            'payment',
            'completion',
            'cancellation',
            'cancelled_order' // ✅ add this line
            => route('admin.orders'),


            // ✅ Return request notifications — go directly to the specific return view
            'return_request'
            => $id ? route('admin.returns.view', ['orderId' => $id]) : route('admin.returns'),

            // Job order notifications
            'job_order', 'job_order_update', 'job_order_completion', 'job_order_cancellation'
            => route('admin.job-orders'),

            // Sales activity notifications
            'sales_activity'
            => route('admin.orders'),

            default => route('admin.dashboard')
        };
    }



    /**
     * Send notification for new customer feedback
     */
    public function notifyFeedbackSubmitted(array $data, string $message = null)
    {
        try {
            // Create notification entry
            $notification = \App\Models\OrderNotification::create([
                'order_id' => null,
                'type' => 'feedback',
                'title' => 'New Customer Feedback',
                'message' => $message ?: (
                    'Customer ' . ($data['customer_name'] ?? 'Unknown') . ' submitted new feedback.'
                ),
                'is_read' => false,
                'metadata' => array_merge($data, [
                    'feedback_action' => 'new_feedback',
                    'updated_at' => now()->toISOString(),
                ]),
            ]);

            // Broadcast notification (shows up in admin dropdown)
            $this->broadcastNotification($notification, 'feedback');

            \Log::info("✅ Feedback notification created successfully");
            return $notification;
        } catch (\Exception $e) {
            \Log::error("❌ Failed to create feedback notification: " . $e->getMessage());
            return false;
        }
    }

}
