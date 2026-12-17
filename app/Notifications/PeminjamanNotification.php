<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PeminjamanNotification extends Notification
{
    use Queueable;

    protected string $judul;
    protected string $pesan;
    protected string $url;
    protected string $tipe;

    public function __construct(
        string $judul,
        string $pesan,
        string $url,
        string $tipe = 'info'
    ) {
        $this->judul = $judul;
        $this->pesan = $pesan;
        $this->url = $url;
        $this->tipe = $tipe;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'judul' => $this->judul,
            'pesan' => $this->pesan,
            'url' => $this->url,
            'tipe' => $this->tipe,
        ];
    }
}
