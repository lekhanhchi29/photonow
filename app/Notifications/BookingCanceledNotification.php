<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BookingCanceledNotification extends Notification
{
    use Queueable;

    public $booking;
    public $canceledBy;

    /**
     * Create a new notification instance.
     */
    public function __construct($booking, $canceledBy = 'Nhiếp ảnh gia')
    {
        $this->booking = $booking;
        $this->canceledBy = $canceledBy;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database']; // Store in database for UI
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'booking_id' => $this->booking->id,
            'title' => 'Buổi chụp đã bị hủy',
            'message' => $this->canceledBy . ' đã hủy yêu cầu đặt lịch: ' . $this->booking->title,
            'type' => 'booking_canceled',
            'link' => $notifiable->role == 2 ? route('photographer.booking.requests') : route('customer.booking.index')
        ];
    }
}
