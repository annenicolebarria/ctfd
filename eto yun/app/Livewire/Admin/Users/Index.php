<?php

namespace App\Livewire\Admin\Users;

use Illuminate\Support\Str;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Spatie\Permission\Models\Role;

class Index extends Component
{
    use WithPagination;

    use WithFileUploads;

    #[Title('Users')]

    public $perPage = 5;
    public $userEdit;
    public $userView;
    public $userToDelete;
    public $roles;
    public $role;
    public $search;
    public $sortBy = 'name';
    public $sortDirection = 'asc';
    public $profile_image_url;
    
    // Form properties for editing
    public $name, $address, $email, $gender, $phone_number, $username, $profile_image;

    public function sortItemBy($field)
    {
        if ($this->sortBy === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $field;
            $this->sortDirection = 'asc';
        }
        
        // Reset to first page when sorting
        $this->resetPage();
    }
    
    public function updatedSearch()
    {
        // Reset to first page when searching
        $this->resetPage();
    }
    
    public function updatedPerPage()
    {
        // Reset to first page when changing per page
        $this->resetPage();
    }

    public function loadUsers()
    {
        return User::whereHas('roles', function ($query) {
            $query->where('name', '=', 'user')
                ->orWhere('name', '=', 'admin');
        })
            ->where(function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('email', 'like', '%' . $this->search . '%');
            })
            ->where('id', '!=', auth()->id())
            ->orderBy($this->sortBy, $this->sortDirection)
            ->paginate($this->perPage);
    }

    #[On('verifyUser')]
    public function verifyUser($id) {
        $user = User::find($id);

        if(!$user) {
            $this->dispatch('alert', alerts: [
                'title'     =>      'Not Found',
                'message'   =>      'Sorry the user you\'re trying to verify does not exists.',
                'type'      =>      'error'
            ]);
            return;
        }

        if($user->email_verified_at !== null) {
            $this->dispatch('alert', alerts: [
                'title'     =>      'Ops.',
                'message'   =>      'Sorry the user you\'re trying to verify is already verified.',
                'type'      =>      'warning'
            ]);
            return;
        }

        $user->update([
            'email_verified_at'     =>      now()
        ]);

        $this->dispatch('alert', alerts: [
            'title'     =>      'Verified',
            'message'   =>      "{$user->name} is successfully verified.",
            'type'      =>      'success'
        ]);
        return;
    }



    public function edit($id)
    {
        \Log::info('Edit user called with ID:', ['id' => $id]);
        
        $this->userEdit = User::find($id);
        if (!$this->userEdit) {
            \Log::error('User not found with ID:', ['id' => $id]);
            return;
        }
        
        // Get the first role (assuming users have one primary role)
        $userRole = $this->userEdit->roles->first();
        $this->role = $userRole ? $userRole->id : null;
        \Log::info('User role:', ['role' => $this->role]);

        // Populate form properties
        $this->name = $this->userEdit->name;
        $this->address = $this->userEdit->address;
        $this->email = $this->userEdit->email;
        $this->gender = $this->userEdit->gender;
        $this->phone_number = $this->userEdit->phone_number;
        $this->username = $this->userEdit->username;
        $this->profile_image = null; // Reset file upload

        if (is_string($this->userEdit->profile_image) && Storage::exists($this->userEdit->profile_image)) {
            $this->profile_image_url = Storage::url($this->userEdit->profile_image);
        } else {
            $this->profile_image_url = 'https://cdn-icons-png.flaticon.com/512/2919/2919906.png';
        }
        
        \Log::info('Edit form populated:', [
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role
        ]);
    }

    public function updateUser()
    {
        \Log::info('Update user called:', [
            'user_id' => $this->userEdit->id,
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
            'role_type' => gettype($this->role)
        ]);
        
        $this->validate([
            'name'              =>      'required|string|max:255',
            'address'           =>      'required|string|max:255',
            'email'             =>      ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $this->userEdit->id],
            'username'          =>      ['required', 'string', 'lowercase', 'max:255', 'unique:users,username,' . $this->userEdit->id],
            'phone_number'      =>      'required|string|regex:/^09[0-9]{9}$/',
            'gender'            =>      ['required', 'string', Rule::in('Male', 'Female')],
            'role'              =>      'required|exists:roles,id',
        ]);

        // Handle profile image upload if present
        $path = $this->userEdit->profile_image; // Keep existing image by default
        
        if ($this->profile_image) {
            // Simple file size check
            if ($this->profile_image->getSize() > 10240 * 1024) {
                $this->addError('profile_image', 'File is too large. Maximum size is 10MB.');
                return;
            }
            
            // Store the new file
            try {
                $path = $this->profile_image->store('public/profile/images');
            } catch (\Exception $e) {
                $this->addError('profile_image', 'Failed to save the file. Please try again.');
                return;
            }
        }

        $this->userEdit->update([
            'name' => $this->name,
            'address' => $this->address,
            'email' => $this->email,
            'gender' => $this->gender,
            'username' => $this->username,
            'phone_number' => $this->phone_number,
            'profile_image' => $path,
        ]);

        // Sync roles - convert single role ID to array for syncRoles method
        $roleIds = is_array($this->role) ? $this->role : [$this->role];
        $this->userEdit->syncRoles($roleIds);
        \Log::info('Roles synced:', ['roles' => $roleIds]);

        $this->dispatch('alert', alerts: [
            'title'         =>          'User Updated',
            'type'          =>          'success',
            'message'       =>          "The user is updated successfully with new access level."
        ]);

        $this->dispatch('closeModal');

        return;
    }

    // Form field update methods to clear validation errors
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

    public function updatedPhoneNumber()
    {
        $this->resetErrorBag('phone_number');
    }

    public function updatedGender()
    {
        $this->resetErrorBag('gender');
    }

    public function updatedRole()
    {
        $this->resetErrorBag('role');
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

    public function openAddUserModal()
    {
        $this->dispatch('openAddUserModal');
    }

    public function mount()
    {
        // Load available roles
        $this->roles = Role::all();
    }

    public function delete($id)
    {
        \Log::info('Delete user called with ID:', ['id' => $id]);
        $this->userToDelete = User::find($id);

        if (!$this->userToDelete) {
            \Log::error('User not found for deletion with ID:', ['id' => $id]);
            return;
        }

        if ($id === Auth::id()) {
            \Log::info('User tried to delete their own account');
            $this->dispatch('alert', alerts: [
                'title'         =>          'Ops.',
                'type'          =>          'warning',
                'message'       =>          "Sorry, you cannot remove your own account."
            ]);
            $this->dispatch("closeModal");
            return;
        }
        
        \Log::info('User ready for deletion:', ['name' => $this->userToDelete->name, 'email' => $this->userToDelete->email]);
    }

    public function deleteUser()
    {
        \Log::info('Delete user confirmed:', ['user_id' => $this->userToDelete->id, 'name' => $this->userToDelete->name]);
        
        if ($this->userToDelete->profile_image && is_string($this->userToDelete->profile_image)) {
            Storage::delete($this->userToDelete->profile_image);
        }

        $this->userToDelete->delete();

        $this->dispatch('alert', alerts: [
            'title'         =>          'User Removed',
            'type'          =>          'success',
            'message'       =>          "The user \"{$this->userToDelete->name}\" has been removed successfully."
        ]);

        $this->dispatch('closeModal');

        $this->userView = null;
        $this->userEdit = null;
        $this->userToDelete = null;

        \Log::info('User deletion completed');
        return;
    }

    public function view($id)
    {
        \Log::info('View user called with ID:', ['id' => $id]);
        $this->userView = User::find($id);
        if (!$this->userView) {
            \Log::error('User not found for view with ID:', ['id' => $id]);
        } else {
            \Log::info('User found for view:', ['name' => $this->userView->name, 'email' => $this->userView->email]);
        }
    }



    #[On('resetInputs')]
    public function resetInputs()
    {
        $this->userView = null;
        $this->userEdit = null;
        $this->userToDelete = null;

        $this->resetValidation();
    }

    public function render()
    {
        $this->roles = Role::all();
        
        $users = $this->loadUsers();

        return view('livewire.admin.users.index', compact('users'));
    }
    
    public function testPagination()
    {
        $users = $this->loadUsers();
        
        $this->dispatch('alert', alerts: [
            'title' => 'Pagination Test',
            'type' => 'info',
            'message' => "Current Page: {$users->currentPage()}, Total Pages: {$users->lastPage()}, Total Records: {$users->total()}, Per Page: {$users->perPage()}"
        ]);
    }
    
}
