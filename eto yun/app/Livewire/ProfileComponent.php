<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Carbon\Carbon;
use Jenssegers\Agent\Agent;
use Illuminate\Support\Facades\Storage;

class ProfileComponent extends Component
{
    public $user;
    public function createLogoutFile()
    {
        $user = auth()->user();
        if (!$user)
            return;

        $agent = new \Jenssegers\Agent\Agent();
        $ip = request()->ip();
        $browser = $agent->browser() . ' (' . $agent->platform() . ')';
        $timestamp = now()->format('Y-m-d H:i:s');

        // folder at filename
        $folder = public_path('logout_logs');
        if (!file_exists($folder)) {
            mkdir($folder, 0777, true);
        }

        $filename = 'logout_' . $user->id . '_' . now()->format('Ymd_His') . '.txt';

        // laman ng file
        $content = "Name: {$user->name}\n";
        $content .= "Email: {$user->email}\n";
        $content .= "IP Address: {$ip}\n";
        $content .= "Browser: {$browser}\n";
        $content .= "Timestamp: {$timestamp}\n";

        // gumawa ng file sa public/logout_logs
        file_put_contents($folder . '/' . $filename, $content);
    }
    public function logout()
    {
        dd('Logout triggered!');
        $this->createLogoutFile();

        auth()->logout();
        session()->invalidate();
        session()->regenerateToken();

        $this->dispatch('logout-success');
    }


}
