<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    protected $table = 'contact_messages';

    protected $fillable = [
        'name',
        'email',
        'subject',
        'message',
        'status',
        'admin_reply',
        'replied_at',
        'replied_by',
        'ip_address',
        'user_agent'
    ];

    protected $casts = [
        'replied_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function markAsRead()
    {
        if ($this->status == 'New') {
            $this->status = 'Read';
            $this->save();
        }
    }

    public function markAsReplied($reply, $adminId = null)
    {
        $this->admin_reply = $reply;
        $this->status = 'Replied';
        $this->replied_at = now();
        $this->replied_by = $adminId;
        $this->save();
    }

    public function getStatusBadgeAttribute()
    {
        switch ($this->status) {
            case 'New':
                return '<span class="badge bg-danger"><i class="fas fa-envelope"></i> New</span>';
            case 'Read':
                return '<span class="badge bg-info"><i class="fas fa-eye"></i> Read</span>';
            case 'Replied':
                return '<span class="badge bg-success"><i class="fas fa-reply-all"></i> Replied</span>';
            default:
                return '<span class="badge bg-secondary">' . $this->status . '</span>';
        }
    }
}