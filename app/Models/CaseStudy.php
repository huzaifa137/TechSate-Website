<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class CaseStudy extends Model
{
    use HasUlids;

    protected $fillable = ['title', 'slug', 'sector', 'type', 'label', 'categories', 'summary', 'stack', 'img', 'year', 'published', 'featured', 'position', 'tag', 'slide_img', 'slide_mobile', 'logo', 'slide_order'];

    protected $casts = ['stack' => 'array', 'published' => 'boolean', 'featured' => 'boolean', 'year' => 'integer'];

    public function toConsole(): array
    {
        return ['id' => $this->id, 'views' => 0, 'stack' => $this->stack ?? []] + $this->only($this->fillable);
    }
}
