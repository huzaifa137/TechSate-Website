<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    use HasUlids;

    protected $fillable = ['name', 'org', 'email', 'phone', 'service', 'source', 'budget', 'timeline', 'owner', 'stage', 'value', 'notes'];

    /** The shape the console scripts expect. */
    public function toConsole(): array
    {
        return ['id' => $this->id, 'created' => $this->created_at->toIso8601String()] + $this->only($this->fillable);
    }
}
