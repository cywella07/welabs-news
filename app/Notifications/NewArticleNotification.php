<?php

namespace App\Notifications;

use App\Models\Article;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewArticleNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected Article $article;

    public function __construct(Article $article)
    {
        $this->article = $article;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->subject('New Article: ' . $this->article->title)
                    ->greeting('Hello ' . $notifiable->name . '!')
                    ->line('A new article has been published that might interest you.')
                    ->line('**' . $this->article->title . '**')
                    ->line($this->article->excerpt)
                    ->action('Read Article', route('articles.show', $this->article))
                    ->line('Thank you for using our news aggregator!');
    }

    public function toArray($notifiable)
    {
        return [
            'article_id' => $this->article->id,
            'article_title' => $this->article->title,
            'article_url' => route('articles.show', $this->article),
            'source_name' => $this->article->source->name,
            'published_at' => $this->article->published_at->toISOString(),
        ];
    }
}
