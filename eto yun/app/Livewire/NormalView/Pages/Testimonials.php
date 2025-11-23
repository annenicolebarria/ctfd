<?php

namespace App\Livewire\NormalView\Pages;

use App\Models\Contact;
use Livewire\Attributes\Title;
use Livewire\Component;

class Testimonials extends Component
{
    #[Title('Testimonials')]

    public function index()
    {
        $testimonials = Contact::query()
            ->where('is_published', true)
            ->latest()
            ->get([
                'name',
                'email',
                'message',
                'created_at',
                'hide_name',
                'hide_email', // ✅ add these two lines
            ]);

        return compact('testimonials');
    }

    public function render()
    {
        return view('livewire.normal-view.pages.testimonials', $this->index());
    }
}
