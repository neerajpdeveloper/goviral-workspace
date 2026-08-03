<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'status', // 'active' ya 'inactive'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Relationship with Roles (Pivot: role_user)
     */
    public function roles()
    {
        return $this->belongsToMany(Role::class);
    }

    /**
     * Check if user has a specific role
     */
    public function hasRole($roleName): bool
    {
        return $this->roles()->where('name', $roleName)->exists();
    }

    public function hasPermission($permissionSlug)
{
    // Agar user Admin hai, toh seedha true (Full Access)
    if ($this->roles()->where('slug', 'admin')->exists() || $this->email == 'superadmin@gmail.com') {
        return true;
    }

    // Role ke through check karein ki permission assigned hai ya nahi
    return $this->roles()
        ->whereHas('permissions', function ($query) use ($permissionSlug) {
            $query->where('slug', $permissionSlug);
        })->exists();
}
    public function isActive(): bool
    {
        return strtolower($this->status ?? 'active') === 'active';
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class); // Agar aapka attendance model ka naam Attendance hai
    }

    public function leaves()
    {
        return $this->hasMany(Leave::class); // Agar aapka leave model ka naam Leave hai
    }
}