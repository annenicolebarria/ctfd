<?php

namespace App\Http\Livewire;

use Livewire\Component;

class Profile extends Component
{
    public $user;
    public $sessionOpenedAt;

    // This method is called when the component is mounted
    public function mount()
    {
        // Fetch the logged-in user
        $this->user = auth()->user();

        // Retrieve the IP address of the logged-in user
        $this->user->ip_address = request()->ip();

        // Set the session opening timestamp
        $this->sessionOpenedAt = now()->format('Y-m-d H:i:s');
    }

    public function render()
    {
        // Pass the user and sessionOpenedAt data to the view
        return view('livewire.profile');
    }
}
