<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Message;

class NewMessageNotification extends Notification
{
    use Queueable;

    public $message;

    /**
     * Create a new notification instance.
     */
    public function __construct(Message $message)
    {
        $this->message = $message;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $senderName = $this->message->sender ? $this->message->sender->name : 'Ai đó';
        
        return [
            'booking_id' => $this->message->conversation->booking_id ?? null,
            'conversation_id' => $this->message->conversation_id,
            'title' => 'Tin nhắn mới',
            'message' => $senderName . ' đã gửi cho bạn một tin nhắn mới.',
            'type' => 'new_message',
            'link' => route('messages.index') // Add a link if needed
        ];
    }
}
