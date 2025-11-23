<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Str;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Mail;
use App\Mail\EmailVerification;

class Register extends Component
{
    #[Title("Register")]
    public $name, $address, $email, $password, $password_confirmation, $phone_number, $remember_token;

    public function mount()
    {
        if (auth()->check()) {
            session()->flash('already_login', [
                'title' => 'Ops!',
                'type' => 'warning',
                'message' => 'You are already login'
            ]);
            return $this->redirect('/', navigate: true);
        }
    }

    public function register()
    {
        $validatedData = $this->validate([
            'name'              =>          'required|string|max:255',
            'address'           =>          'required|string|max:255',
            'email'             =>          'required|string|email|max:255|unique:users',
            'password'          =>          'required|string|min:4|confirmed',
            'phone_number'      =>          'required|numeric|regex:/(0)[0-9]/|digits:11',
        ]);

        $token = Str::random(24);
        
        // Generate username from first name
        $firstName = explode(' ', $validatedData['name'])[0];
        $username = strtolower($firstName) . rand(100, 999);

        $user = User::create([
            'name'              => $validatedData['name'],
            'address'           => $validatedData['address'],
            'email'             => $validatedData['email'],
            'password'          => Hash::make($validatedData['password']),
            'phone_number'      => $validatedData['phone_number'],
            'remember_token'    => $token,
            'username'          => $username,
            'gender'            => 'Not Specified'
        ]);

        $user->assignRole('user');
        
        $this->dispatch('alert', alerts: [
            'type'          =>          "success",
            'title'         =>          "Registered",
            'message'       =>          "Registration successful! You can now login."
        ]);

        return;
    }

    public function render()
    {
        return view('livewire.auth.register');
    }
}
