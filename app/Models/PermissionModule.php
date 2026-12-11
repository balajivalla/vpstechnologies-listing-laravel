<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PermissionModule extends Model
{
    protected $fillable = ['name', 'label', 'actions'];

    protected $casts = [
        'actions' => 'array'
    ];
}