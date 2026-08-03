<?php

namespace App\Traits;

use App\Models\Role;
use App\Models\Permission;

trait HasRolesAndPermissions
{
    public function roles() {
        return $this->belongsToMany(Role::class);
    }

    public function hasRole(...$roles) {
        return $this->roles()->whereIn('slug', $roles)->exists();
    }

    public function hasPermissionTo($permissionSlug) {
        return $this->roles()->whereHas('permissions', function ($query) use ($permissionSlug) {
            $query->where('slug', $permissionSlug);
        })->exists();
    }
}