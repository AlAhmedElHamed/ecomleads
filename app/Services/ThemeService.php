<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class ThemeService
{
    private const CACHE_PREFIX = 'user_theme_';
    private const SYSTEM_THEME_PREFIX = 'user_system_theme_';
    private const LAYOUT_PREFIX = 'user_dashboard_layout_';

    public function getCurrentTheme(int $userId): string
    {
        return Cache::remember(self::CACHE_PREFIX . $userId, 86400, function () use ($userId) {
            $theme = DB::table('user_preferences')
                ->where('user_id', $userId)
                ->where('key', 'theme')
                ->value('value');

            return $theme ?? config('theme.default');
        });
    }

    public function setTheme(int $userId, string $theme): void
    {
        DB::table('user_preferences')->updateOrInsert(
            ['user_id' => $userId, 'key' => 'theme'],
            ['value' => $theme]
        );

        Cache::put(self::CACHE_PREFIX . $userId, $theme, 86400);
    }

    public function getUseSystemTheme(int $userId): bool
    {
        return Cache::remember(self::SYSTEM_THEME_PREFIX . $userId, 86400, function () use ($userId) {
            $useSystem = DB::table('user_preferences')
                ->where('user_id', $userId)
                ->where('key', 'use_system_theme')
                ->value('value');

            return (bool) ($useSystem ?? false);
        });
    }

    public function setUseSystemTheme(int $userId, bool $useSystemTheme): void
    {
        DB::table('user_preferences')->updateOrInsert(
            ['user_id' => $userId, 'key' => 'use_system_theme'],
            ['value' => $useSystemTheme]
        );

        Cache::put(self::SYSTEM_THEME_PREFIX . $userId, $useSystemTheme, 86400);
    }

    public function getDashboardLayout(int $userId): array
    {
        return Cache::remember(self::LAYOUT_PREFIX . $userId, 86400, function () use ($userId) {
            $layout = DB::table('user_preferences')
                ->where('user_id', $userId)
                ->where('key', 'dashboard_layout')
                ->value('value');

            return json_decode($layout, true) ?? config('theme.dashboard.default_layout');
        });
    }

    public function setDashboardLayout(int $userId, array $layout): void
    {
        DB::table('user_preferences')->updateOrInsert(
            ['user_id' => $userId, 'key' => 'dashboard_layout'],
            ['value' => json_encode($layout)]
        );

        Cache::put(self::LAYOUT_PREFIX . $userId, $layout, 86400);
    }
}
