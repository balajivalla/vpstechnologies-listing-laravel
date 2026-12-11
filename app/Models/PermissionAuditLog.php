<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PermissionAuditLog extends Model
{
    protected $fillable = [
        'role_id', 'changed_by', 'old_permissions', 'new_permissions'
    ];

    protected $casts = [
        'old_permissions' => 'array',
        'new_permissions' => 'array',
    ];
}