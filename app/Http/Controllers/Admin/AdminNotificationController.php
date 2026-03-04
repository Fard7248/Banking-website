<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\BroadcastNotification;

class AdminNotificationController extends Controller
{
    public function index()
    {
        return view('admin.notifications.broadcast');
    }

    public function broadcast(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required',
            'target' => 'required|in:all,retailer,distributor',
            'type' => 'required|in:info,success,warning,error',
            'category' => 'required|in:info,alert,offer,transaction',
            'channels' => 'required|array',
            'image' => 'nullable|image|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('notifications', 'public');
        }

        $usersQuery = User::query();
        if ($request->target === 'retailer') {
            $usersQuery->where('role', 'retailer');
        } elseif ($request->target === 'distributor') {
            $usersQuery->where('role', 'distributor');
        }

        $users = $usersQuery->get();

        foreach ($users as $user) {
            $notification = Notification::create([
                'user_id' => $user->id,
                'title' => $request->title,
                'message' => $request->message,
                'image' => $imagePath,
                'type' => $request->type,
                'category' => $request->category,
                'delivery_channels' => $request->channels,
                'source' => 'admin',
                'is_read' => false,
            ]);

            // Email Logic
            if (in_array('email', $request->channels)) {
                try {
                    Mail::to($user->email)->send(new BroadcastNotification($notification));
                } catch (\Exception $e) {
                    \Log::error('Email failed for ' . $user->email . ': ' . $e->getMessage());
                }
            }

            // TODO: Implement actual SMS logic if needed
        }

        return back()->with('success', 'Notification broadcasted successfully to ' . count($users) . ' users.');
    }

    public function history(Request $request)
    {
        $query = Notification::where('source', 'admin')->with('user');

        if ($request->search) {
            $searchTerm = $request->search;
            $idSearch = ltrim($searchTerm, '#');

            $query->where(function($q) use ($searchTerm, $idSearch) {
                $q->where('title', 'like', '%' . $searchTerm . '%')
                  ->orWhere('message', 'like', '%' . $searchTerm . '%')
                  ->orWhere('id', $idSearch)
                  ->orWhereHas('user', function($u) use ($searchTerm) {
                      $u->where('name', 'like', '%' . $searchTerm . '%')
                        ->orWhere('email', 'like', '%' . $searchTerm . '%')
                        ->orWhere('phone', 'like', '%' . $searchTerm . '%');
                  });
            });
        }

        if ($request->category && $request->category !== 'All Categories') {
            $query->where('category', strtolower($request->category));
        }

        if ($request->date) {
            $query->whereDate('created_at', $request->date);
        }

        $notifications = $query->latest()->paginate(20);

        return view('admin.notifications.history', compact('notifications'));
    }

    public function destroy($id)
    {
        $notification = Notification::findOrFail($id);
        
        // Delete image if exists
        if ($notification->image) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($notification->image);
        }
        
        $notification->delete();

        return back()->with('success', 'Notification record removed successfully.');
    }
}
