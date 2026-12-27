<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasUlids;

    protected $fillable = ['name', 'sector', 'status', 'contact', 'email', 'phone', 'city', 'since', 'health', 'revenue', 'slug'];

    /** The shape the console scripts expect. */
    public function toConsole(): array
    {
        return ['id' => $this->id, 'projects' => []] + $this->only($this->fillable);
    }
}
