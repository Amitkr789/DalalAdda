<?php

namespace App\Models\Admin;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use Notifiable;

    protected $table = 'admins';

    protected $fillable = [
        'name',
        'email',
        'password',
        'is_super_admin',
        'permissions',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'is_super_admin' => 'boolean',
        'permissions'    => 'array',
    ];

    /**
     * Module keys available for per-admin access assignment.
     * Keep this in sync with checkboxes rendered in Manage Admins UI.
     */
    public static function availableModules(): array
    {
        return [
            'users'          => 'Users',
            'ads'            => 'Ads',
            'categories'     => 'Categories',
            'category_forms' => 'Category Forms',
            'locations'      => 'Locations',
            'subscriptions'  => 'Subscriptions',
            'payments'       => 'Payments',
            'cms'            => 'CMS Pages',
            'keywords'       => 'Keywords',
            'footer'         => 'Footer Sections',
            'blog'           => 'Blog',
            'admins'         => 'Manage Admins',
            'system'         => 'System / Cache',
        ];
    }

    /**
     * Whether this admin can access the given module.
     * Super admins always pass.
     */
    public function hasAccess(string $module): bool
    {
        if ($this->is_super_admin) {
            return true;
        }

        return in_array($module, $this->permissions ?? [], true);
    }
}
