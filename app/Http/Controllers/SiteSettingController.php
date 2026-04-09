<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SiteSetting;

class SiteSettingController extends Controller
{
    public function edit()
    {
        $setting = SiteSetting::first();

        if (!$setting) {
            $setting = SiteSetting::create([
                'site_name' => 'Your Website Name'
            ]);
        }

        return view('admin.site_settings.edit', compact('setting'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'site_name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'start_year' => 'nullable|digits:4|integer|min:1900|max:' . date('Y'),
            'logo' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',

            'facebook' => 'nullable|url',
            'twitter' => 'nullable|url',
            'instagram' => 'nullable|url',
            'linkedin' => 'nullable|url',
            'youtube' => 'nullable|url',
            'whatsapp' => 'nullable|string|max:20',
            'footer_description' => 'nullable|string|max:500',
        ]);

        $setting = SiteSetting::first();

        if ($request->hasFile('logo')) {

            if ($setting->logo && file_exists(public_path($setting->logo))) {
                unlink(public_path($setting->logo));
            }

            $file = $request->file('logo');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/site'), $filename);

            $setting->logo = 'uploads/site/' . $filename;
        }

        $setting->update([
            'site_name' => $request->site_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'start_year' => $request->start_year,

            'facebook' => $request->facebook,
            'twitter' => $request->twitter,
            'instagram' => $request->instagram,
            'linkedin' => $request->linkedin,
            'youtube' => $request->youtube,
            'whatsapp' => $request->whatsapp,
            'footer_description' => $request->footer_description,
        ]);

        return back()->with('success', 'Site Settings Updated Successfully.');
    }
}