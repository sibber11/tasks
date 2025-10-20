<?php

namespace App;

use App\Models\Role;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Cache;

trait HasRoles
{
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class);
    }

    public function hasPermission(string $permission_name): bool
    {
        $rolePermissions = Cache::rememberForever('role_permissions', function () {
            return Role::with('permissions')->get();
        });

        if (! $this->relationLoaded('roles')) {
            $this->load('roles:id,name');
        }

        $roleIds = $this->roles->pluck('id');

        $permissions = $rolePermissions->whereIn('id', $roleIds)->pluck('permissions')->flatten()->unique('name')->keyBy('name');

        return $permissions->has($permission_name);
    }

    public function hasRole(string|array $role_name): bool
    {
        if (! $this->relationLoaded('roles')) {
            $this->load('roles:id,name');
        }

        if (is_string($role_name)) {
            return in_array($role_name, $this->roles->pluck('name')->toArray());
        }

        return count(array_intersect($role_name, $this->roles->pluck('name')->toArray())) > 0;
    }
}
