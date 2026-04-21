<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'client_name', 'client_email', 'description', 'status', 
        'progress', 'start_date', 'due_date', 'budget', 'technologies', 'featured_image', 
        'assigned_to', 'created_by'
    ];

    protected $casts = [
        'due_date' => 'date',
        'start_date' => 'date',
        'budget' => 'decimal:2',
    ];

    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'Completed' => 'badge-completed',
            'In Progress' => 'badge-progress',
            'Planning' => 'badge-planning',
            'On Hold' => 'badge-warning',
            default => 'badge-secondary',
        };
    }
}