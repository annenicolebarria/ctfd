<?php

namespace App\Mail;

use App\Models\Order;
use App\Models\OrderNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderProgressNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $order;
    public $status;
    public $notification;
    public $isAdmin;

    /**
     * Create a new message instance.
     */
    public function __construct(Order $order, string $status, OrderNotification $notification, bool $isAdmin = false)
    {
        $this->order = $order;
        $this->status = $status;
        $this->notification = $notification;
        $this->isAdmin = $isAdmin;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subject = $this->isAdmin 
            ? "Admin Alert: Order #{$this->order->transaction_code} - {$this->notification->title}"
            : "Order Update: #{$this->order->transaction_code} - {$this->notification->title}";

        return new Envelope(
            subject: $subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.order-progress',
            with: [
                'order' => $this->order,
                'status' => $this->status,
                'notification' => $this->notification,
                'isAdmin' => $this->isAdmin,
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
