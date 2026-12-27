<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = ['subject', 'client', 'project', 'priority', 'status', 'assignee', 'channel', 'created', 'updated', 'thread'];

    protected $casts = ['thread' => 'array'];

    protected static function booted(): void
    {
        // The server numbers new records, so two people cannot take the same number.
        static::creating(function (Ticket $record) {
            if (! $record->id) {
                $last = static::pluck('id')->map(fn ($id) => (int) substr($id, strrpos($id, '-') + 1))->max();
                $record->id = 'T-'.(($last ?? 1000) + 1);
            }
        });
    }

    /** The shape the console scripts expect. */
    public function toConsole(): array
    {
        return ['id' => $this->id] + $this->only($this->fillable);
    }
}
