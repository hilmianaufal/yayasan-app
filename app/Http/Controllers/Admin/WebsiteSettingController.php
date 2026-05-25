<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;

class WebsiteSettingController extends Controller
{
    public function edit()
    {
        $setting = WebsiteSetting::firstOrCreate([
            'id' => 1,
        ], [
            'site_name' => 'Yayasan Islam',
            'tagline' => 'Pendidikan & Dakwah',
        ]);

        return view('admin.setting.edit', compact('setting'));
    }

    public function update(Request $request)
    {
        $setting = WebsiteSetting::firstOrCreate([
            'id' => 1,
        ]);

        $validated = $request->validate([
            'site_name' => ['required', 'string', 'max:255'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'email' => ['nullable', 'email'],
            'phone' => ['nullable', 'string', 'max:50'],
            'whatsapp' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string'],
            'maps_embed' => ['nullable', 'string'],
            'facebook' => ['nullable', 'string'],
            'instagram' => ['nullable', 'string'],
            'youtube' => ['nullable', 'string'],
        ]);

        if ($request->hasFile('logo')) {
            if ($setting->logo && file_exists(public_path($setting->logo))) {
                unlink(public_path($setting->logo));
            }

            $file = $request->file('logo');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/settings'), $filename);

            $validated['logo'] = 'uploads/settings/' . $filename;
        }

        $setting->update($validated);

        return back()->with('success', 'Setting website berhasil diperbarui.');
    }
}