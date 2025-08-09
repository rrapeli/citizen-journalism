<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;

class ProfileController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:user']);
    }

    public function show()
    {
        $user = auth()->user()->load(['newsSubmissions.category', 'points']);
        
        $stats = [
            'total_submissions' => $user->newsSubmissions()->count(),
            'published' => $user->newsSubmissions()->where('status', 'published')->count(),
            'pending' => $user->newsSubmissions()->where('status', 'pending')->count(),
            'total_points' => $user->total_points,
            'accuracy_rate' => $user->calculateAccuracyRate(),
        ];

        $recentSubmissions = $user->newsSubmissions()
            ->with('category')
            ->latest()
            ->take(5)
            ->get();

        $pointHistory = $user->points()
            ->with('newsSubmission')
            ->latest()
            ->take(10)
            ->get();

        return view('user.profile.show', compact('user', 'stats', 'recentSubmissions', 'pointHistory'));
    }

    public function edit()
    {
        $user = auth()->user();
        return view('user.profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . auth()->id(),
            'phone' => 'nullable|string|regex:/^(\+62|62|0)8[1-9][0-9]{6,11}$/',
            'bio' => 'nullable|string|max:500',
            'current_password' => 'nullable|required_with:password',
            'password' => 'nullable|min:8|confirmed',
        ]);

        $user = auth()->user();

        // Validate current password if new password is provided
        if ($request->password) {
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Password saat ini tidak sesuai.']);
            }
        }

        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'bio' => $request->bio,
        ];

        if ($request->password) {
            $updateData['password'] = Hash::make($request->password);
        }

        $user->update($updateData);

        return redirect()->route('user.profile.show')->with('success', 'Profil berhasil diperbarui!');
    }

    public function updateAvatar(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user = auth()->user();

        // Delete old avatar
        if ($user->avatar) {
            Storage::disk('public')->delete('avatars/' . $user->avatar);
        }

        // Upload new avatar
        $filename = time() . '_' . uniqid() . '.' . $request->file('avatar')->getClientOriginalExtension();
        
        $image = Image::make($request->file('avatar'))
            ->fit(200, 200)
            ->encode('jpg', 90);

        Storage::disk('public')->put('avatars/' . $filename, $image);

        $user->update(['avatar' => $filename]);

        return response()->json([
            'success' => true,
            'avatar_url' => $user->avatar_url,
        ]);
    }
}