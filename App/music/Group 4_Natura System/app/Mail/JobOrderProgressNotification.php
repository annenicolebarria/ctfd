<?php

namespace App\Mail;

use App\Models\JobOrder;
use App\Models\JobOrderNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class JobOrderProgressNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $jobOrder;
    public $status;
    public $notification;

    /**
     * Create a new message instance.
     */
    public function __construct(JobOrder $jobOrder, string $status, JobOrderNotification $notification)
    {
        $this->jobOrder = $jobOrder;
        $this->status = $status;
        $this->notification = $notification;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Job Order Update: #{$this->jobOrder->order_reference} - {$this->notification->title}",
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.job-order-progress',
            with: [
                'jobOrder' => $this->jobOrder,
                'status' => $this->status,
                'notification' => $this->notification,
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
