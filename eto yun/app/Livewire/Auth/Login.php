<?php

namespace App\Livewire\Auth;

use App\Events\UserLoginHistory;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Jenssegers\Agent\Agent;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;

class Login extends Component
{
    #[Title("Login")]

    public $username_or_email;
    public $password;
    public $remember = false;
    public $user;
    public $isLoading = false;

    public function mount()
    {
        $this->username_or_email = $this->username_or_email ?: Cookie::get('remembered_username_or_email');
        $this->remember = Cookie::has('remembered_username_or_email');

        if (auth()->check()) {
            session()->flash('already_login', [
                'title' => 'Ops!',
                'type' => 'warning',
                'message' => 'You are already login'
            ]);
            return $this->redirect('/', navigate: true);
        }
    }

    public function login()
    {
        \Log::info('Login method called');
        $this->isLoading = true;
        
        try {
            $this->validate([
                'username_or_email' => ['required'],
                'password' => ['required']
            ]);

            \Log::info('Validation passed, looking for user: ' . $this->username_or_email);

            $user = User::where('email', $this->username_or_email)
                ->orWhere('username', $this->username_or_email)
                ->first();

            if (!$user) {
                \Log::info('User not found');
                
                // Log failed login attempt
                AuditService::logFailedLogin($this->username_or_email);
                
                $this->isLoading = false;
                $this->dispatch('alert', alerts: [
                    'type'          =>          "error",
                    'title'         =>          "Account not found",
                    'message'       =>          "Account not found. Please input valid username or email"
                ]);
                return;
            }

            \Log::info('User found: ' . $user->email);

            if (!Auth::attempt([
                'email' => $user->email,
                'password' => $this->password
            ], $this->remember)) {
                \Log::info('Authentication failed');
                
                // Log failed login attempt
                AuditService::logFailedLogin($this->username_or_email);
                
                $this->isLoading = false;
                $this->dispatch('alert', alerts: [
                    'type'          =>          "error",
                    'title'         =>          "Invalid password",
                    'message'       =>          "Invalid password. Please input valid password"
                ]);
                return;
            }

            \Log::info('Authentication successful');

            // Log successful login
            AuditService::logLogin($user->id);

            // Handle remember me functionality
            if ($this->remember) {
                Cookie::queue('remembered_username_or_email', $this->username_or_email, 60 * 24 * 30); // 30 days
            } else {
                Cookie::queue(Cookie::forget('remembered_username_or_email'));
            }

            // Login successful
            \Log::info('Login successful, dispatching events');
            
            // Dispatch events first
            $this->dispatch('login-success');
            $this->dispatch('closeModal');
            
            // Show success message
            $this->dispatch('alert', alerts: [
                'type'          =>          "success",
                'title'         =>          "Login Success",
                'message'       =>          "You have successfully logged in!"
            ]);

            $this->reset('username_or_email', 'password');
            \Log::info('About to check user role');

            // Check user role and redirect
            try {
                $user = auth()->user();
                \Log::info('User authenticated: ' . ($user ? $user->email : 'null'));
                
                // Simple role check without hasRole method
                $isAdmin = false;
                if ($user) {
                    $isAdmin = $user->roles()->where('name', 'admin')->exists();
                    \Log::info('Is admin: ' . ($isAdmin ? 'yes' : 'no'));
                }
                
                $this->isLoading = false;
                
                if ($isAdmin) {
                    \Log::info('User is admin, redirecting to admin dashboard');
                    $this->js('window.location.href = "/admin/dashboard";');
                } else {
                    \Log::info('User is not admin, redirecting to home');
                    $this->js('window.location.href = "/";');
                }
            } catch (\Exception $e) {
                \Log::error('Redirect error: ' . $e->getMessage());
                $this->isLoading = false;
                // Fallback redirect
                $this->js('window.location.href = "/";');
            }

        } catch (\Exception $e) {
            \Log::error('Login error: ' . $e->getMessage());
            $this->isLoading = false;
            
            $this->dispatch('alert', alerts: [
                'type'          =>          "error",
                'title'         =>          "Login Error",
                'message'       =>          "An error occurred during login. Please try again."
            ]);
        }
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}
