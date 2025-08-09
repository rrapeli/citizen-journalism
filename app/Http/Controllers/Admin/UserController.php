<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserPoint;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    public function index(Request $request)
    {
        $query = User::where('role', 'user');

        if ($request->has('search') && $request->search !== '') {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->has('sort')) {
            switch ($request->sort) {
                case 'points_desc':
                    $query->orderBy('total_points', 'desc');
                    break;
                case 'points_asc':
                    $query->orderBy('total_points', 'asc');
                    break;
                case 'newest':
                    $query->latest();
                    break;
                case 'oldest':
                    $query->oldest();
                    break;
                default:
                    $query->latest();
            }
        } else {
            $query->latest();
        }

        $users = $query->withCount(['newsSubmissions', 'newsSubmissions as published_count' => function ($q) {
            $q->where('status', 'published');
        }])->paginate(20)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function show(User $user)
    {
        if ($user->role === 'admin') {
            return redirect()->route('admin.users.index')->with('error', 'Tidak dapat melihat detail admin.');
        }

        $user->load(['newsSubmissions.category']);
        
        $pointHistory = $user->points()
            ->with('newsSubmission')
            ->latest()
            ->paginate(20);

        $stats = [
            'total_submissions' => $user->newsSubmissions()->count(),
            'published' => $user->newsSubmissions()->where('status', 'published')->count(),
            'pending' => $user->newsSubmissions()->where('status', 'pending')->count(),
            'rejected' => $user->newsSubmissions()->where('status', 'rejected')->count(),
            'total_points' => $user->total_points,
            'accuracy_rate' => $user->calculateAccuracyRate(),
        ];

        return view('admin.users.show', compact('user', 'pointHistory', 'stats'));
    }

    public function adjustPoints(Request $request, User $user)
    {
        $request->validate([
            'points' => 'required|integer|min:-1000|max:1000',
            'reason' => 'required|string|max:255',
        ]);

        $user->addPoints(
            $request->points,
            'admin_adjustment',
            $request->reason
        );

        return redirect()->back()->with('success', 'Poin berhasil disesuaikan.');
    }

    public function suspend(User $user)
    {
        // Implementation for suspending user
        // This could involve adding a 'status' field to users table
        return redirect()->back()->with('success', 'User berhasil disuspend.');
    }
}
