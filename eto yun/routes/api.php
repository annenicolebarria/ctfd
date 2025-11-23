<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\UserLoginHistory;
use App\Models\User;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::middleware('web')->get('/user-log-activity', function () {
    $user = Auth::user();

    if (!$user) {
        return response()->json([], 401);
    }

    // ADMIN → show all users' login activity (latest 50)
    if (method_exists($user, 'isAdmin') && $user->isAdmin()) {
        return UserLoginHistory::with('user:id,name,email')
            ->latest()
            ->take(50)
            ->get()
            ->map(function ($log) {
                return [
                    'user_name' => $log->user->name ?? 'Unknown User',
                    'user_email' => $log->user->email ?? '-',
                    'ip_address' => $log->ip_address,
                    'browser_address' => $log->browser_address,
                    'created_at' => $log->created_at,
                ];
            });
    }

    // USER → show only their login history (latest 10)
    return UserLoginHistory::where('user_id', $user->id)
        ->latest()
        ->take(10)
        ->get(['ip_address', 'browser_address', 'created_at']);
});


// Keep this below — used by Sanctum
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
