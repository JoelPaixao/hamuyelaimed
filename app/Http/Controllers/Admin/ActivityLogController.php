<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use App\Models\User;


class ActivityLogController extends Controller
{
    //
    public function index()
{
    $logs = ActivityLog::with('user')->latest()->paginate(20);

    /* Alerts */
        $admin = Auth::user();
        $notifications = auth()->user()->notifications()->latest()->get();

        // Adiciona o usuário autor de cada notificação
        $notifications->each(function ($notif) {
            if (isset($notif->data['user_id'])) {
                $notif->user = User::find($notif->data['user_id']);
            } else {
                $notif->user = null;
            }
        });          // todas
        $unreadNotifications = $admin->unreadNotifications; // não lidas
        $unreadCount = auth()->user()->unreadNotifications->count();

    return view('_admin.logging.index', compact(
        'logs',
        'notifications',
            'unreadNotifications',
            'unreadCount'
    ));
}
}
