<?php

namespace App\Traits;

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

        // Ensure roles are loaded
        if (! $this->relationLoaded('roles')) {
            $this->load('roles:id,name');
        }

        // get the user's role IDs
        $roleIds = $this->roles->pluck('id');

        // get all permissions for the user's roles, unique by name
        $permissions = $rolePermissions->whereIn('id', $roleIds)
            ->pluck('permissions')
            ->flatten()
            ->unique('name')
            ->keyBy('name');

        // check if the permission exists
        return $permissions->has($permission_name);
    }

    public function hasRole(string|array $role_name): bool
    {
        // Ensure roles are loaded
        if (! $this->relationLoaded('roles')) {
            $this->load('roles:id,name');
        }

        // if a single role name is provided as a string check directly
        if (is_string($role_name)) {
            return in_array($role_name, $this->roles->pluck('name')->toArray());
        }

        // if an array of role names is provided, check for any matches
        return count(array_intersect($role_name, $this->roles->pluck('name')->toArray())) > 0;
    }
}
