<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $order;
    public $type; // 'checkout' or 'paid'

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(Order $order, $type)
    {
        $this->order = $order;
        $this->type = $type;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $subject = $this->type === 'checkout' ? "Pesanan Baru: ORD-{$this->order->id}" : "Pembayaran Berhasil: ORD-{$this->order->id}";
        
        return $this->subject($subject)
                    ->view('emails.order_notification');
    }
}
