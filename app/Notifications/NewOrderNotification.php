<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewOrderNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Order $order
    ) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("New Order: {$this->order->order_number}")
            ->line("You have received a new order from {$this->order->customer_name}.")
            ->line("Order Number: {$this->order->order_number}")
            ->line("Total Amount: \${$this->order->total_amount}")
            ->line("Customer Phone: {$this->order->customer_phone}")
            ->action('View Order', url('/admin/orders/'.$this->order->id))
            ->line('Thank you for using our platform!');
    }
}
