<?php

namespace App\Listeners;

use App\Events\PostPublished;
use Illuminate\Support\Facades\Log;

class LogPostPublication
{
    public function handle(PostPublished $event): void
    {
        Log::info('Статья опубликована', ['post_id' => $event->postId]);
    }
}
