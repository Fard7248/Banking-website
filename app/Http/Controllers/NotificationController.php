<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $query = Notification::where('user_id', auth()->id());

        if ($request->has('date')) {
            $query->whereDate('created_at', $request->date);
        }

        if ($request->has('category')) {
            $query->where('category', $request->category);
        }

        $notifications = $query->latest()->paginate(20);
        $settings = auth()->user()->notificationSettings()->get()->keyBy('category');

        return view('notifications.index', compact('notifications', 'settings'));
    }

    public function markAsRead($id)
    {
        Notification::where('user_id', auth()->id())->where('id', $id)->update(['is_read' => true]);
        return back()->with('success', 'Notification marked as read.');
    }

    public function markAllAsRead()
    {
        Notification::where('user_id', auth()->id())->where('is_read', false)->update(['is_read' => true]);
        return back()->with('success', 'All notifications marked as read.');
    }

    public function clearAll()
    {
        Notification::where('user_id', auth()->id())->delete();
        return back()->with('success', 'All notifications cleared.');
    }

    public function updateSettings(Request $request)
    {
        $request->validate([
            'settings' => 'required|array',
        ]);

        foreach ($request->settings as $category => $channels) {
            auth()->user()->notificationSettings()->updateOrCreate(
                ['category' => $category],
                [
                    'push_enabled' => isset($channels['push']),
                    'email_enabled' => isset($channels['email']),
                    'sms_enabled' => isset($channels['sms']),
                ]
            );
        }

        return back()->with('success', 'Notification settings updated.');
    }

    /**
     * Store for Admin Broadcasting
     */
    public function store(Request $request)
    {
        // Admin broadcast logic will go here
    }
}
