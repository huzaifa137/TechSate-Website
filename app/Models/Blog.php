<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Blog extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'content',
        'featured_image',
        'category',
        'status',
        'views',
        'author_id',
        'published_at'
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'views' => 'integer',
    ];

    // Relationship with User (author)
    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    // Get status badge class
    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'Published' => 'badge-published',
            'Draft' => 'badge-draft',
            default => 'badge-secondary',
        };
    }

    // Get category badge class
    public function getCategoryBadgeAttribute()
    {
        return match($this->category) {
            'Web Design' => 'badge-web',
            'Development' => 'badge-dev',
            'Security' => 'badge-security',
            'Digital Marketing' => 'badge-marketing',
            default => 'badge-secondary',
        };
    }

    // Boot method to generate slug
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($blog) {
            if (empty($blog->slug)) {
                $blog->slug = Str::slug($blog->title) . '-' . uniqid();
            }
        });
    }
}