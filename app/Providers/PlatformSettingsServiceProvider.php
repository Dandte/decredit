<?php

namespace App\Providers;

use App\Models\PlatformSetting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class PlatformSettingsServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        View::composer('*', function ($view) {
            try {
                if (Schema::hasTable('platform_settings')) {
                    $view->with([
                        'platformColor' => PlatformSetting::get('platform_color', '#064E3B'),
                        'platformAccent' => PlatformSetting::get('platform_accent', '#22C55E'),
                        'platformText' => PlatformSetting::get('platform_text', '#0F172A'),
                        'platformName' => PlatformSetting::get('platform_name', 'Dekredit'),
                        'platformLogo' => PlatformSetting::get('platform_logo'),
                        'platformLogoDark' => PlatformSetting::get('platform_logo_dark'),
                        'platformIcon' => PlatformSetting::get('platform_icon'),
                    ]);
                }
            } catch (\Exception $e) {
                $view->with([
                    'platformColor' => '#064E3B',
                    'platformAccent' => '#22C55E',
                    'platformText' => '#0F172A',
                    'platformName' => 'Dekredit',
                    'platformLogo' => null,
                    'platformLogoDark' => null,
                    'platformIcon' => null,
                ]);
            }
        });
    }
}
