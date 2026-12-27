<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = ['client', 'project', 'issued', 'due', 'amount', 'paid', 'status', 'items'];

    protected $casts = ['items' => 'array', 'amount' => 'integer', 'paid' => 'integer'];

    protected static function booted(): void
    {
        // The server numbers new records, so two people cannot take the same number.
        static::creating(function (Invoice $record) {
            if (! $record->id) {
                $last = static::pluck('id')->map(fn ($id) => (int) substr($id, strrpos($id, '-') + 1))->max();
                $record->id = 'INV-'.date('Y').'-'.str_pad((string) ($last + 1), 3, '0', STR_PAD_LEFT);
            }
        });
    }

    /** The shape the console scripts expect. */
    public function toConsole(): array
    {
        return ['id' => $this->id] + $this->only($this->fillable);
    }
}
