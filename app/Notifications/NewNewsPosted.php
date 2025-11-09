<?php

namespace App\Notifications;

use App\Models\News;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;

class NewNewsPosted extends Notification implements ShouldQueue
{
    use Queueable;

    protected $news;

    public function __construct(News $news)
    {
        $this->news = $news;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'type' => 'news',
            'news_id' => $this->news->id,
            'title' => $this->news->title,
            'message' => "มีข่าวสารใหม่: {$this->news->title}",
        ];
    }
}
