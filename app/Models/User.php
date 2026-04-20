<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'username', 'email', 'phone', 'password', 'role', 'is_active'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    // Role Constants
    const ROLE_SUPER_ADMIN = 1;
    const ROLE_ADMIN = 2;
    const ROLE_STAFF = 3;

    // Role names mapping
    const ROLES = [
        1 => 'Super Admin',
        2 => 'Admin',
        3 => 'Staff',
    ];

    /**
     * Check if user is Super Admin
     */
    public function isSuperAdmin()
    {
        return $this->role == self::ROLE_SUPER_ADMIN;
    }

    /**
     * Check if user is Admin (including Super Admin)
     */
    public function isAdmin()
    {
        return $this->role == self::ROLE_SUPER_ADMIN || $this->role == self::ROLE_ADMIN;
    }

    /**
     * Check if user is Staff
     */
    public function isStaff()
    {
        return $this->role == self::ROLE_STAFF;
    }

    /**
     * Check if user is Active
     */
    public function isActive()
    {
        return $this->is_active == true;
    }

    /**
     * Get Role Name
     */
    public function getRoleNameAttribute()
    {
        return self::ROLES[$this->role] ?? 'Unknown';
    }
    
    /**
     * Find user by username or email (for login)
     */
    public function findForPassport($username)
    {
        return $this->where('username', $username)->orWhere('email', $username)->first();
    }

    // Add this method to your User model
public function blogs()
{
    return $this->hasMany(Blog::class, 'author_id');
}
}