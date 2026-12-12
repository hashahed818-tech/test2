<?php
namespace App\Notifications;
use Illuminate\Notifications\Notification;

class NewOrderNotification extends Notification
{
    public function __construct(public $order) {}

    public function via($notifiable) { return ['database']; }

    public function toArray($notifiable)
    {
        return [
            'message' => 'You Have received a new loan request' . $this->order->id,
            'type' => 'new_order',
        ];
    }
}