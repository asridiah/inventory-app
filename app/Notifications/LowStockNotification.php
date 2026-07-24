<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class LowStockNotification extends Notification
{
    use Queueable;

    public function __construct(protected string $itemName, protected int $quantity, protected int $minStock)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Peringatan Stok Rendah: ' . $this->itemName)
            ->line('Stok untuk item "' . $this->itemName . '" berada di ' . $this->quantity . '.')
            ->line('Ambang minimum stok ditetapkan pada ' . $this->minStock . '.')
            ->line('Segera lakukan pengisian kembali atau pemeriksaan stok.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'item_name' => $this->itemName,
            'quantity' => $this->quantity,
            'min_stock' => $this->minStock,
            'message' => 'Stok item "' . $this->itemName . '" berada di ' . $this->quantity . ' dan membutuhkan perhatian.',
        ];
    }
}
