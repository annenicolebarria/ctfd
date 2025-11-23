<?php

namespace App\Livewire\Layouts;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\On;

class Navbar extends Component
{
    public $profile_picture;

    #[On('profileRefresh')]
    public function profilePicture()
    {
        return $this->profile_picture = Auth::user()?->profile_image;
    }
    public function logout()
    {
        \Log::info('Navbar logout method called');
        
        try {
            // Capture user data before logout
            $userName = auth()->user()?->name ?? 'User';
            \Log::info('Logging out user: ' . $userName);
            
            // Use JavaScript to submit the hidden form with CSRF token
            $this->js('
                const form = document.getElementById("logout-form");
                if (form) {
                    form.submit();
                } else {
                    // Fallback: create form dynamically
                    const dynamicForm = document.createElement("form");
                    dynamicForm.method = "POST";
                    dynamicForm.action = "/logout";
                    dynamicForm.style.display = "none";
                    
                    const csrfToken = document.querySelector(\'meta[name="csrf-token"]\')?.getAttribute("content");
                    if (csrfToken) {
                        const csrfInput = document.createElement("input");
                        csrfInput.type = "hidden";
                        csrfInput.name = "_token";
                        csrfInput.value = csrfToken;
                        dynamicForm.appendChild(csrfInput);
                    }
                    
                    document.body.appendChild(dynamicForm);
                    dynamicForm.submit();
                }
            ');
            
        } catch (\Exception $e) {
            \Log::error('Navbar logout error: ' . $e->getMessage());
            
            // Fallback to direct redirect
            $this->js('window.location.href = "/login";');
        }
    }
    public function render()
    {
        return view('livewire.layouts.navbar', [
            $this->profilePicture()
        ]);
    }
}
