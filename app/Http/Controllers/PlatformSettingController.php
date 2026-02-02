<?php

namespace App\Http\Controllers;

use App\Models\PlatformSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PlatformSettingController extends Controller
{
    public function edit()
    {
        $settings = [
            'platform_color' => PlatformSetting::get('platform_color', '#064E3B'),
            'platform_accent' => PlatformSetting::get('platform_accent', '#22C55E'),
            'platform_text' => PlatformSetting::get('platform_text', '#0F172A'),
            'platform_name' => PlatformSetting::get('platform_name', 'Dekredit'),
            'platform_logo' => PlatformSetting::get('platform_logo'),
            'platform_logo_dark' => PlatformSetting::get('platform_logo_dark'),
            'platform_icon' => PlatformSetting::get('platform_icon'),
        ];

        return view('settings.platform', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'platform_color' => ['required', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'platform_accent' => ['required', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'platform_text' => ['required', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'platform_name' => ['required', 'string', 'max:50'],
            'platform_logo' => ['nullable', 'file', 'mimes:png,jpg,jpeg,svg,webp', 'max:2048'],
            'platform_logo_dark' => ['nullable', 'file', 'mimes:png,jpg,jpeg,svg,webp', 'max:2048'],
            'platform_icon' => ['nullable', 'file', 'mimes:png,jpg,jpeg,svg,webp,ico', 'max:1024'],
        ]);

        PlatformSetting::set('platform_color', $request->platform_color);
        PlatformSetting::set('platform_accent', $request->platform_accent);
        PlatformSetting::set('platform_text', $request->platform_text);
        PlatformSetting::set('platform_name', $request->platform_name);

        $logoFields = [
            'platform_logo' => 'platform',
            'platform_logo_dark' => 'platform',
            'platform_icon' => 'platform',
        ];

        foreach ($logoFields as $field => $folder) {
            if ($request->hasFile($field)) {
                $old = PlatformSetting::get($field);
                if ($old && Storage::disk('public')->exists($old)) {
                    Storage::disk('public')->delete($old);
                }
                $path = $request->file($field)->store($folder, 'public');
                PlatformSetting::set($field, $path);
            }

            if ($request->has("remove_{$field}") && $request->input("remove_{$field}")) {
                $old = PlatformSetting::get($field);
                if ($old && Storage::disk('public')->exists($old)) {
                    Storage::disk('public')->delete($old);
                }
                PlatformSetting::set($field, null);
            }
        }

        return back()->with('success', 'Configuracion actualizada correctamente.');
    }
}
