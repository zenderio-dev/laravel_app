<?php

namespace App\Console\Commands;

use App\Models\Post;
use Illuminate\Console\Command;

class PublishScheduledPosts extends Command
{
    protected $signature = 'blog:publish-scheduled';

    protected $description = 'Публикует статьи, для которых наступило время публикации';

    public function handle(): int
    {
        $count = 0;

        foreach (Post::whereNull('published_at')->where('scheduled_at', '<=', now())->lazyById() as $post) {
            if ($post->publish(scheduled: true)) {
                $count++;
            }
        }

        $this->info("Опубликовано статей: {$count}");

        return self::SUCCESS;
    }
}
