<?php

namespace App\Livewire\NormalView\Pages;

use App\Models\Contact;
use Livewire\Attributes\Title;
use Livewire\Component;

class ContactUs extends Component
{
    #[Title("Contact Us")]
    public $user;
    public $name;
    public $email;
    public $message;

    public function submit()
    {
        $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'message' => ['required', 'string', 'max:65535']
        ]);

        // Save feedback to database
        $feedback = \App\Models\Contact::create([
            'name' => $this->name,
            'email' => $this->email,
            'message' => $this->message,
        ]);

        // ✅ Trigger admin notification
        app(\App\Services\NotificationService::class)->notifyFeedbackSubmitted(
            [
                'customer_name' => $feedback->name,
                'email' => $feedback->email,
                'message' => $feedback->message,
                'feedback_id' => $feedback->id,
            ],
            "Customer {$feedback->name} submitted new feedback: \"{$feedback->message}\""
        );

        // ✅ Show user success message
        $this->dispatch('alert', alerts: [
            'type' => 'success',
            'title' => 'Submitted',
            'message' => 'Thank you for submitting feedback! We appreciate it. Have a nice day.'
        ]);

        $this->reset('message');
        return;
    }

    public function mount()
    {
        if (auth()->check()) {
            $this->user = auth()->user();
            $this->name = $this->user->name;
            $this->email = $this->user->email;
        }
    }

    public function render()
    {
        return view('livewire.normal-view.pages.contact-us');
    }
}
