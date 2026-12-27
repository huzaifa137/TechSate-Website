<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Offering extends Model
{
    protected $fillable = ['kind', 'slug', 'name', 'summary', 'lead', 'points', 'image', 'address', 'alt', 'position'];

    public function pointList(): array
    {
        return array_values(array_filter(array_map('trim', explode("\n", (string) $this->points))));
    }
}
