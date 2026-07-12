<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index()
    {
        $user = User::with([
            'doctorProfile.specialization',
            'doctorProfile.services'
        ])->find(Auth::id());

        return view('profile.index', compact('user'));
    }

    public function indexMember()
    {
        $user = Auth::user();
        return view('member.profile', compact('user'));
    }

    public function create()
    {
    }

    public function store(Request $request)
    {
    }

    public function show(string $id)
    {
    }

    public function edit()
    {
        $user = User::findOrFail(Auth::id());
        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $this->applyProfileUpdate($request);

        return redirect()->route('profile')->with('success', 'Profile updated!');
    }

    public function editMember(Request $request)
    {
        $user = Auth::user();
        return view('member.editMember', compact('user'));
    }

    public function updateMember(Request $request)
    {
        $this->applyProfileUpdate($request);

        return redirect()->route('member.profile')->with('success', 'Profile updated!');
    }

    public function destroy(string $id)
    {
    }

    private function applyProfileUpdate(Request $request): User
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . Auth::id(),
            'phone' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:8|confirmed',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user = User::findOrFail(Auth::id());

        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        if ($request->hasFile('avatar')) {
            if ($user->avatar && File::exists(public_path('storage/' . $user->avatar))) {
                File::delete(public_path('storage/' . $user->avatar));
            }

            $file = $request->file('avatar');
            $filename = 'user-' . $user->id . '.' . $file->extension();

            $file->move(
                public_path('storage/img/profiles/'),
                $filename
            );

            $user->avatar = 'img/profiles/' . $filename;
        }

        $user->save();

        return $user;
    }
}