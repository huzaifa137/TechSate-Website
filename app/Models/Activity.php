<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $fillable = ['user_id', 'user_name', 'action', 'details'];

    /** Records something the signed-in person did. Visitors and seeders are not logged. */
    public static function record(string $action, string $details = ''): void
    {
        if ($user = auth()->user()) {
            static::create(['user_id' => $user->id, 'user_name' => $user->name, 'action' => $action, 'details' => mb_substr($details, 0, 200)]);
        }
    }
}
