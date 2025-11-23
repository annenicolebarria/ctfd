<?php

namespace App\Livewire\Admin\Users;

use Illuminate\Support\Str;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;
use Spatie\Permission\Models\Role;

class Create extends Component
{
    use WithFileUploads;

    public $name, $address, $email, $password, $password_confirmation, $gender, $phone_number, $profile_image, $username, $role_id;
    public $roles;

    public function addUser()
    {
        // Basic validation for required fields
        $this->validate([
            'name'              =>          'required|string|max:255',
            'address'           =>          'required|string|max:255',
            'email'             =>          'required|string|email|max:255|unique:users',
            'username'          =>          'required|string|max:255|unique:users|lowercase',
            'password'          =>          'required|string|min:4|confirmed',
            'gender'            =>          ['required', 'string', Rule::in('Male', 'Female')],
            'phone_number'      =>          'required|string|regex:/^09[0-9]{9}$/',
            'role_id'           =>          'required|exists:roles,id',
        ]);

        $token = Str::random(24);
        $path = null;
        
        // Handle profile image upload if present
        if ($this->profile_image) {
            // Simple file size check
            if ($this->profile_image->getSize() > 10240 * 1024) {
                $this->addError('profile_image', 'File is too large. Maximum size is 10MB.');
                return;
            }
            
            // Store the file
            try {
                $path = $this->profile_image->store('public/profile/images');
            } catch (\Exception $e) {
                $this->addError('profile_image', 'Failed to save the file. Please try again.');
                return;
            }
        }

        $user = User::create([
            'name'              => $this->name,
            'address'           => $this->address,
            'email'             => $this->email,
            'password'          => Hash::make($this->password),
            'gender'            => $this->gender,
            'phone_number'      => $this->phone_number,
            'username'          => $this->username,
            'remember_token'    => $token,
            'profile_image'     => $path
        ]);

        // Assign the selected role
        $selectedRole = Role::find($this->role_id);
        if ($selectedRole) {
            $user->assignRole($selectedRole->name);
        }

        $this->dispatch('alert', alerts: [
            'title'         =>          'User Added',
            'type'          =>          'success',
            'message'       =>          "User \"{$user->email}\" has been added successfully with {$selectedRole->name} access level."
        ]);

        $this->dispatch('closeModal');
        $this->resetInputs();

        return;
    }

    #[On('resetInputs')]
    public function resetInputs()
    {
        $this->profile_image = null;
        $this->name = '';
        $this->address = '';
        $this->email = '';
        $this->password = '';
        $this->password_confirmation = '';
        $this->gender = '';
        $this->phone_number = '';
        $this->username = '';
        $this->role_id = '';

        // Clear all validation errors
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function removeImage()
    {
        $this->profile_image = null;
    }


    public function updatedProfileImage()
    {
        if ($this->profile_image) {
            // Clear any previous errors
            $this->resetErrorBag('profile_image');
            
            // Simple validation - just check if file exists and is not too large
            if ($this->profile_image && $this->profile_image->getSize() > 10240 * 1024) {
                $this->addError('profile_image', 'File is too large. Maximum size is 10MB.');
                return;
            }
        }
    }

    public function updatedName()
    {
        $this->resetErrorBag('name');
    }

    public function updatedAddress()
    {
        $this->resetErrorBag('address');
    }

    public function updatedEmail()
    {
        $this->resetErrorBag('email');
    }

    public function updatedUsername()
    {
        // Convert username to lowercase
        $this->username = strtolower($this->username);
        $this->resetErrorBag('username');
    }

    public function updatedPassword()
    {
        $this->resetErrorBag('password');
    }

    public function updatedPasswordConfirmation()
    {
        $this->resetErrorBag('password_confirmation');
    }

    public function updatedPhoneNumber()
    {
        $this->resetErrorBag('phone_number');
    }

    public function updatedGender()
    {
        $this->resetErrorBag('gender');
    }

    public function updatedRoleId()
    {
        $this->resetErrorBag('role_id');
    }


    public function mount()
    {
        // Load available roles
        $this->roles = Role::all();
        
        // Clear any existing validation errors when component mounts
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.admin.users.create');
    }
}
