<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function notifications()
    {
        $notifications = auth()->user()->notifications;
        
        // Tandai semua sudah dibaca saat halaman dibuka
        auth()->user()->notifications()->where('is_read', false)->update(['is_read' => true]);

        return view('user.notifications', compact('notifications'));
    }
}