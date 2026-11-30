<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderStatusUpdatedMail extends Mailable
{
    use SerializesModels;

    public function __construct(public Order $order, public string $oldStatus) {}

    public function envelope(): \Illuminate\Mail\Envelope
    {
        return new \Illuminate\Mail\Envelope(
            subject: __('messages.mail_status_updated_subject', [
                'order'  => $this->order->order_number,
                'status' => __('messages.status_'.$this->order->status),
            ]),
        );
    }

    public function content(): \Illuminate\Mail\Content
    {
        return new \Illuminate\Mail\Content(
            view: 'emails.order-status-updated',
        );
    }
}
