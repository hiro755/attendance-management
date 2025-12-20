<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RequestApplication;

class StampCorrectionRequestController extends Controller
{
    public function index()
    {
        $pendingRequests = RequestApplication::with(['user', 'attendance'])
            ->where('status', 'pending')
            ->orderByDesc('created_at')
            ->get();

        $approvedRequests = RequestApplication::with(['user', 'attendance'])
            ->where('status', 'approved')
            ->orderByDesc('created_at')
            ->get();

        return view('admin.stamp_requests.index', compact('pendingRequests', 'approvedRequests'));
    }

    public function approveDetail($id)
    {
        $application = RequestApplication::with(['user', 'attendance'])
            ->findOrFail($id);

        return view('admin.stamp_requests.approve', [
            'request' => $application,
        ]);
    }

    public function approve($id)
    {
        $application = RequestApplication::findOrFail($id);

        $application->status = 'approved';
        $application->approved_at = now();
        $application->save();

        return redirect()
            ->route('admin.request.index')
            ->with('status', '修正申請を承認しました。');
    }
}