<?php

namespace App\Livewire\Auth;

use App\Mail\EmailVerification;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Livewire\Component;

class ResendEmail extends Component
{
    public $email;

    public function resend()
    {
        $this->validate([
            'email' => ['required', 'email']
        ]);

        $user = User::where('email', $this->email)->first();

        if (!$user) {
            $this->dispatch('alert', alerts: [
                'type'          =>          "error",
                'title'         =>          "Email not found",
                'message'       =>          "Email not found. Please input valid email"
            ]);
            return;
        } elseif ($user->email_verified_at != null) {
            $this->dispatch('alert', alerts: [
                'type'          =>          "error",
                'title'         =>          "Already verified",
                'message'       =>          "This email is already verified. You can login now!"
            ]);
            return;
        }

        try {
            $token = Str::random(24);

            $user->update([
                'remember_token' => $token
            ]);

            Mail::to($user->email)->send(new EmailVerification($user));

            $this->dispatch('alert', alerts: [
                'type'          =>          "success",
                'title'         =>          "Verification Email Sent",
                'message'       =>          "A new verification email has been sent. Please check your email or the Laravel log file (storage/logs/laravel.log) for the verification link."
            ]);

            $this->dispatch('closeModal');
            $this->reset('email');
        } catch (\Exception $e) {
            $this->dispatch('alert', alerts: [
                'type'          =>          "error",
                'title'         =>          "Failed to Send Email",
                'message'       =>          "There was a problem sending the verification email. Please try again later."
            ]);
        }
    }

    public function render()
    {
        return view('livewire.auth.resend-email');
    }
} 