<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Article extends Model
{
    protected $fillable = ['title', 'slug', 'category', 'excerpt', 'body', 'image', 'minutes', 'published_on'];

    protected $casts = ['published_on' => 'date'];

    /** No date means draft; a future date means scheduled. */
    public function scopePublished(Builder $query): void
    {
        $query->whereNotNull('published_on')->whereDate('published_on', '<=', now('Africa/Kampala')->toDateString());
    }

    /** Markdown with raw HTML and unsafe links removed. */
    public function html(): string
    {
        return Str::markdown($this->body, ['html_input' => 'strip', 'allow_unsafe_links' => false]);
    }
}
