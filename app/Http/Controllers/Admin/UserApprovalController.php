<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class UserApprovalController extends Controller
{
    public function index()
    {
        $pendingUsers = User::where('is_approved', false)
            ->latest()
            ->get();

        return view('admin.pending-users', compact('pendingUsers'));
    }

    public function approve($id)
    {
        $user = User::findOrFail($id);
        $user->is_approved = true;
        $user->save();

        return back()->with('success', 'Compte validé avec succès.');
    }

    public function reject($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return back()->with('success', 'Compte refusé et supprimé.');
    }
}