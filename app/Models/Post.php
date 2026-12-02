<?php

namespace App\Models;

use App\Events\PostPublished;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Post extends Model
{
    protected $fillable = ['title', 'body', 'scheduled_at'];

    protected function casts(): array
    {
        return ['scheduled_at' => 'datetime', 'published_at' => 'datetime'];
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->whereNotNull('published_at');
    }

    public function publish(bool $scheduled = false): bool
    {
        $now = now();
        $updated = static::whereKey($this->id)
            ->whereNull('published_at')
            ->when($scheduled, fn (Builder $query) => $query->where('scheduled_at', '<=', $now))
            ->update(['published_at' => $now, 'scheduled_at' => null]);

        if ($updated === 0) {
            return false;
        }

        event(new PostPublished($this->id));

        return true;
    }
}
