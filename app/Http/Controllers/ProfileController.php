<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use App\Models\Division;
use App\Models\Section;

class ProfileController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function show()
    {
        $user = Auth::user();
        return view('profile.show', compact('user'));
    }

    public function edit()
    {
        $user = Auth::user();
        $divisions = Division::orderBy('name')->get();
        $sections = Section::orderBy('name')->get();
        return view('profile.edit', compact('user', 'divisions', 'sections'));
    }

    public function update(Request $request)
{
    $user = Auth::user();

    $firstName = $request->input('first_name', $request->input('firstName'));
    $lastName = $request->input('last_name', $request->input('lastName'));

    // Validating inputs
    $validator = Validator::make($request->all(), [
        'first_name' => 'required|string|max:255',
        'last_name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
        'division_id' => 'nullable|exists:divisions,id',
        'section_id' => 'nullable|exists:sections,id',
        'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:800',
        'reset_avatar' => 'nullable|boolean',
    ]);

    if ($validator->fails()) {
        return redirect()->back()
            ->withErrors($validator)
            ->withInput();
    }

    // Handle avatar reset first
    if ($request->input('reset_avatar') == 1) {
        if ($user->photo && Storage::exists('public/' . $user->photo)) {
            Storage::delete('public/' . $user->photo);
        }
        $user->photo = null;
    }

    // Handle photo upload
    if ($request->hasFile('photo')) {
        // Delete old photo
        if ($user->photo && Storage::exists('public/' . $user->photo)) {
            Storage::delete('public/' . $user->photo);
        }

        // Store new photo
        $image = $request->file('photo');
        $filename = time() . '.' . $image->getClientOriginalExtension();
        $path = $image->storeAs('profile_photos', $filename, 'public');

        $user->photo = $path;
    }

    // Update user data
    $user->update([
        'first_name' => $firstName,
        'last_name' => $lastName,
        'name' => trim($firstName . ' ' . $lastName),
        'email' => $request->email,
        'division_id' => $request->division_id ?: null,
        'section_id' => $request->section_id ?: null,
    ]);

    return redirect()->back()
        ->with('success', 'Profile updated successfully!');
}
    public function changePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'current_password' => 'required|current_password',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user = Auth::user();
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('profile.show')
            ->with('success', 'Password changed successfully!');
    }
}
