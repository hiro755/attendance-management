<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    public function index()
    {
        $staffs = User::all();
        return view('admin.staff.index', compact('staffs'));
    }

    public function monthly($id)
    {
        $staff = User::findOrFail($id);
        return view('admin.staff.monthly', compact('staff'));
    }
}