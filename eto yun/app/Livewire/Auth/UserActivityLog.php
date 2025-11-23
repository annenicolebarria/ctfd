<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use App\Models\UserLoginHistory;
use Illuminate\Support\Facades\Auth;

class UserActivityLog extends Component
{
    public $logs = [];

    public function loadLogs()
    {
        $user = Auth::user();

        if (!$user)
            return;

        if (method_exists($user, 'isAdmin') && $user->isAdmin()) {
            // Admin view – show recent 20 for all users
            $this->logs = UserLoginHistory::with('user:id,name,email')
                ->latest()
                ->take(20)
                ->get(['id', 'user_id', 'ip_address', 'browser_address', 'created_at'])
                ->map(function ($log) {
                    return [
                        'name' => $log->user->name ?? 'Unknown',
                        'email' => $log->user->email ?? '-',
                        'ip' => $log->ip_address,
                        'browser' => $log->browser_address,
                        'time' => $log->created_at->format('M d, Y h:i A'),
                    ];
                });
        } else {
            // Normal user – show their own logs
            $this->logs = UserLoginHistory::where('user_id', $user->id)
                ->latest()
                ->take(10)
                ->get(['ip_address', 'browser_address', 'created_at'])
                ->map(function ($log) {
                    return [
                        'ip' => $log->ip_address,
                        'browser' => $log->browser_address,
                        'time' => $log->created_at->format('M d, Y h:i A'),
                    ];
                });
        }
    }

    public function render()
    {
        return view('livewire.auth.user-activity-log');
    }
}
