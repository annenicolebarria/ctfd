<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\SecurityEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuditService
{
    /**
     * Log a user action
     */
    public static function logAction(
        string $action,
        string $resourceType = 'SYSTEM',
        ?int $resourceId = null,
        ?string $description = null,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?Request $request = null
    ): void {
        $request = $request ?? request();
        
        AuditLog::create([
            'user_id' => Auth::id(),
            'session_id' => session()->getId(),
            'action' => $action,
            'resource_type' => $resourceType,
            'resource_id' => $resourceId,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'url' => $request->fullUrl(),
            'method' => $request->method(),
            'status_code' => 200,
            'risk_level' => self::determineRiskLevel($action, $resourceType),
            'description' => $description ?? self::generateDescription($action, $resourceType, $resourceId),
            'metadata' => [
                'timestamp' => now()->toISOString(),
                'user_agent_parsed' => self::parseUserAgent($request->userAgent()),
            ]
        ]);
    }

    /**
     * Log login event
     */
    public static function logLogin(?int $userId = null, ?Request $request = null): void
    {
        $request = $request ?? request();
        $userId = $userId ?? Auth::id();
        
        self::logAction(
            action: 'LOGIN',
            resourceType: 'USER',
            resourceId: $userId,
            description: 'User logged in successfully',
            request: $request
        );
    }

    /**
     * Log logout event
     */
    public static function logLogout(?int $userId = null, ?Request $request = null): void
    {
        $request = $request ?? request();
        $userId = $userId ?? Auth::id();
        
        self::logAction(
            action: 'LOGOUT',
            resourceType: 'USER',
            resourceId: $userId,
            description: 'User logged out',
            request: $request
        );
    }

    /**
     * Log failed login attempt
     */
    public static function logFailedLogin(string $email, ?Request $request = null): void
    {
        $request = $request ?? request();
        
        // Log as security event
        SecurityEvent::create([
            'user_id' => null,
            'event_type' => 'FAILED_LOGIN',
            'severity' => 'MEDIUM',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'description' => "Failed login attempt for email: {$email}",
            'metadata' => [
                'attempted_email' => $email,
                'timestamp' => now()->toISOString(),
            ]
        ]);

        // Also log as audit log
        self::logAction(
            action: 'LOGIN_FAILED',
            resourceType: 'USER',
            description: "Failed login attempt for email: {$email}",
            request: $request
        );
    }

    /**
     * Log suspicious activity
     */
    public static function logSuspiciousActivity(
        string $description,
        string $severity = 'MEDIUM',
        ?int $userId = null,
        ?Request $request = null
    ): void {
        $request = $request ?? request();
        
        SecurityEvent::create([
            'user_id' => $userId ?? Auth::id(),
            'event_type' => 'SUSPICIOUS_ACTIVITY',
            'severity' => $severity,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'description' => $description,
            'metadata' => [
                'timestamp' => now()->toISOString(),
                'url' => $request->fullUrl(),
            ]
        ]);
    }

    /**
     * Determine risk level based on action and resource
     */
    private static function determineRiskLevel(string $action, string $resourceType): string
    {
        $highRiskActions = ['DELETE', 'LOGIN_FAILED'];
        $highRiskResources = ['USER', 'ADMIN_PANEL'];
        
        if (in_array($action, $highRiskActions)) {
            return 'HIGH';
        }
        
        if (in_array($resourceType, $highRiskResources)) {
            return 'MEDIUM';
        }
        
        if ($action === 'LOGIN' || $action === 'LOGOUT') {
            return 'LOW';
        }
        
        return 'LOW';
    }

    /**
     * Generate description for action
     */
    private static function generateDescription(string $action, string $resourceType, ?int $resourceId): string
    {
        $resourceName = $resourceType;
        if ($resourceId) {
            $resourceName .= " #{$resourceId}";
        }
        
        return "{$action} action on {$resourceName}";
    }

    /**
     * Parse user agent for better readability
     */
    private static function parseUserAgent(?string $userAgent): array
    {
        if (!$userAgent) {
            return [];
        }

        // Simple user agent parsing
        $browser = 'Unknown';
        $os = 'Unknown';
        
        if (strpos($userAgent, 'Chrome') !== false) {
            $browser = 'Chrome';
        } elseif (strpos($userAgent, 'Firefox') !== false) {
            $browser = 'Firefox';
        } elseif (strpos($userAgent, 'Safari') !== false) {
            $browser = 'Safari';
        } elseif (strpos($userAgent, 'Edge') !== false) {
            $browser = 'Edge';
        }
        
        if (strpos($userAgent, 'Windows') !== false) {
            $os = 'Windows';
        } elseif (strpos($userAgent, 'Mac') !== false) {
            $os = 'macOS';
        } elseif (strpos($userAgent, 'Linux') !== false) {
            $os = 'Linux';
        } elseif (strpos($userAgent, 'Android') !== false) {
            $os = 'Android';
        } elseif (strpos($userAgent, 'iOS') !== false) {
            $os = 'iOS';
        }
        
        return [
            'browser' => $browser,
            'os' => $os,
            'raw' => $userAgent
        ];
    }
}
