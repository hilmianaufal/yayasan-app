<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FoundationProfile;
use Illuminate\Http\Request;

class FoundationProfileController extends Controller
{
    public function edit()
    {
        $profile = FoundationProfile::firstOrCreate([
            'id' => 1,
        ]);

        return view('admin.foundation-profile.edit', compact('profile'));
    }

    public function update(Request $request)
    {
        $profile = FoundationProfile::firstOrCreate([
            'id' => 1,
        ]);

        $validated = $request->validate([
            'history' => ['nullable', 'string'],
            'vision' => ['nullable', 'string'],
            'mission' => ['nullable', 'string'],
            'organization_structure' => ['nullable', 'string'],
            'legality' => ['nullable', 'string'],
            'work_program' => ['nullable', 'string'],
            'leader_greeting' => ['nullable', 'string'],
            'leader_name' => ['nullable', 'string', 'max:255'],
            'leader_position' => ['nullable', 'string', 'max:255'],
            'leader_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('leader_photo')) {
            if ($profile->leader_photo && file_exists(public_path($profile->leader_photo))) {
                unlink(public_path($profile->leader_photo));
            }

            $file = $request->file('leader_photo');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            $file->move(public_path('uploads/foundation'), $filename);

            $validated['leader_photo'] = 'uploads/foundation/' . $filename;
        }

        $profile->update($validated);

        return back()->with('success', 'Profil yayasan berhasil diperbarui.');
    }
}