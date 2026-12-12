<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ReturnDateReminder extends Notification
{
    use Queueable;

    
    public function __construct(
    
     public string $bookTitle,
     public string $returnDate   
    ){}

    
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->line('The introduction to the notification.')
            ->action('Notification Action', url('/'))
            ->line('Thank you for using our application!');
    }

    
    public function toArray(object $notifiable): array
    {
        return [
            'message'=>"Book return date<{$this->bookTitle}>day{$this->returnDate}",
            'typy'=>'return_reminder',
            'book'=>$this->bookTitle,
            'date'=>$this->returnDate,
        ];
    }
}
