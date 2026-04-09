<?php

namespace App\Http\Controllers;

use App\Models\GeneralSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GeneralSettingController extends Controller
{
    public function index()
    {
        $settings = GeneralSetting::getAll();
        return view('settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'app_name'       => 'nullable|string|max:255',
            'app_version'    => 'nullable|string|max:50',
            'developer_name' => 'nullable|string|max:255',
            'school_name'    => 'nullable|string|max:255',
            'npsn'           => 'nullable|string|max:20',
            'address'        => 'nullable|string',
            'district'       => 'nullable|string|max:255',
            'regency'        => 'nullable|string|max:255',
            'principal_name' => 'nullable|string|max:255',
            'principal_nip'  => 'nullable|string|max:50',
            'school_logo'    => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // Handle settings except logo
        $settings = $request->except(['_token', 'school_logo']);
        foreach ($settings as $key => $value) {
            GeneralSetting::setValue($key, $value);
        }

        // Handle Logo Upload separately
        if ($request->hasFile('school_logo')) {
            $oldLogo = GeneralSetting::getValue('school_logo');
            if ($oldLogo) {
                Storage::disk('public')->delete($oldLogo);
            }
            $path = $request->file('school_logo')->store('logos', 'public');
            GeneralSetting::setValue('school_logo', $path);
        }

        return redirect()->route('settings.index')->with('success', 'Pengaturan sistem berhasil diperbarui.');
    }
}
