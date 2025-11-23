<?php

namespace App\Livewire\Admin\Pages;

use App\Models\Contact;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

class ContactUs extends Component
{
    use WithPagination;
    #[Title('Feedbacks')]

    public function feedbacksLists()
    {
        $feedbacks = Contact::latest()->paginate(10);
        return compact('feedbacks');
    }

    #[On('publishCall')]
    public function handlePublish($id)
    {
        $feedback = Contact::find($id);

        if(!$feedback) {
            $this->dispatch('alert', alerts: [
                'type'          => 'error',
                'title'         => 'Error',
                'message'       => "Feedback with the id of {$id} does not exist"
            ]);
            return;
        }

        $feedback->update([
            'is_published'      => !$feedback->is_published
        ]);

        $status = $feedback->is_published ? 'published' : 'unpublished';

        $this->dispatch('alert', alerts: [
            'type'          => 'success',
            'title'         => 'Success',
            'message'       => "Feedback successfully {$status}"
        ]);
    }

    #[On('toggleHideName')]
    public function toggleHideName($id)
    {
        $feedback = Contact::find($id);

        if(!$feedback) {
            $this->dispatch('alert', alerts: [
                'type'          => 'error',
                'title'         => 'Error',
                'message'       => "Feedback with the id of {$id} does not exist"
            ]);
            return;
        }

        $feedback->update([
            'hide_name' => !$feedback->hide_name
        ]);

        $status = $feedback->hide_name ? 'hidden' : 'shown';

        $this->dispatch('alert', alerts: [
            'type'          => 'success',
            'title'         => 'Success',
            'message'       => "Name successfully {$status}"
        ]);
    }

    #[On('toggleHideEmail')]
    public function toggleHideEmail($id)
    {
        $feedback = Contact::find($id);

        if(!$feedback) {
            $this->dispatch('alert', alerts: [
                'type'          => 'error',
                'title'         => 'Error',
                'message'       => "Feedback with the id of {$id} does not exist"
            ]);
            return;
        }

        $feedback->update([
            'hide_email' => !$feedback->hide_email
        ]);

        $status = $feedback->hide_email ? 'hidden' : 'shown';

        $this->dispatch('alert', alerts: [
            'type'          => 'success',
            'title'         => 'Success',
            'message'       => "Email successfully {$status}"
        ]);
    }

    public function render()
    {
        return view('livewire.admin.pages.contact-us', $this->feedbacksLists());
    }
}
