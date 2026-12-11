<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function admins()
    {
        $admins = User::role('admin')->get();
        return view('admin.admins.index', compact('admins'));
    }

    public function users()
    {
        $users = User::role('user')->get();
        return view('admin.users.index', compact('users'));
    }

    public function vendors()
    {
        $vendors = User::role('vendor')->get();
        return view('admin.vendors.vendor_list', compact('vendors'));
    }

    public function staff()
    {
        $staff = User::role('staff')->get();
        return view('admin.staff.index', compact('staff'));
    }
}
