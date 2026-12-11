<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class UserManageController extends Controller
{
    public function superAdmins()
    {
        return User::role('super-admin')->latest()->get();
    }

    public function admins()
    {
        return User::role('admin')->latest()->get();
    }

    public function users()
    {
        return User::role('user')->latest()->get();
    }

    public function vendors()
    {
        return User::role('vendor')->latest()->get();
    }

    public function staff()
    {
        return User::role('staff')->latest()->get();
    }
}