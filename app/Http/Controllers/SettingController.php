<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->pluck('value', 'key');
        return view('settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->except('_token');

        foreach ($data as $key => $value) {
            if ($request->hasFile($key)) {
                // Handle Logo Upload
                $oldValue = Setting::get($key);
                if ($oldValue) {
                    Storage::disk('public')->delete($oldValue);
                }
                $path = $request->file($key)->store('settings', 'public');
                Setting::set($key, $path, 'image');
            } else {
                Setting::set($key, $value);
            }
        }

        return back()->with('success', 'Pengaturan berhasil diperbarui.');
    }
}
