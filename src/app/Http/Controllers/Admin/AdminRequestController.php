<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RequestApplication;

class AdminRequestController extends Controller
{
    public function index()
    {
        $pendingRequests = RequestApplication::where('status', 'pending')
            ->with('user')
            ->get();

        $approvedRequests = RequestApplication::where('status', 'approved')
            ->with('user')
            ->get();

        return view('admin.request.index', compact('pendingRequests', 'approvedRequests'));
    }

    public function approve($attendance_correct_request_id)
    {
        $request = RequestApplication::with('user')
            ->findOrFail($attendance_correct_request_id);

        return view('admin.request.approve', compact('request'));
    }

    public function approvePost($attendance_correct_request_id)
    {
        $request = RequestApplication::findOrFail($attendance_correct_request_id);

        $request->status = 'approved';
        $request->save();

        return redirect()
            ->route('admin.request.approve', ['attendance_correct_request_id' => $attendance_correct_request_id])
            ->with('approved', true);
    }
}