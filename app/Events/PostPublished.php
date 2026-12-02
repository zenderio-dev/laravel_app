<?php

namespace App\Events;

class PostPublished
{
    public function __construct(public readonly int $postId) {}
}
