<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasUlids;

    protected $fillable = ['from', 'email', 'org', 'subject', 'body', 'read', 'starred', 'folder'];

    protected $casts = ['read' => 'boolean', 'starred' => 'boolean'];

    public function toConsole(): array
    {
        return ['id' => $this->id, 'at' => $this->created_at->toIso8601String()] + $this->only($this->fillable);
    }
}
