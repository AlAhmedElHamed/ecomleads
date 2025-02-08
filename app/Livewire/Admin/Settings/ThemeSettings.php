<?php

namespace App\Livewire\Admin\Settings;

use Livewire\Component;
use App\Services\ThemeService;
use Illuminate\Support\Facades\Auth;

class ThemeSettings extends Component
{
    public $currentTheme;
    public $showCustomizeModal = false;
    public $dashboardLayout;
    public $availableThemes;
    public $customizableWidgets;
    public $useSystemTheme = false;

    public function mount(ThemeService $themeService)
    {
        $this->currentTheme = $themeService->getCurrentTheme(Auth::id());
        $this->dashboardLayout = $themeService->getDashboardLayout(Auth::id());
        $this->availableThemes = config('theme.available_themes');
        $this->customizableWidgets = config('theme.dashboard.customizable_widgets');
        $this->useSystemTheme = $themeService->getUseSystemTheme(Auth::id());
    }

    public function updateTheme(string $theme, ThemeService $themeService)
    {
        if ($theme === 'system') {
            $this->toggleSystemTheme($themeService);
            return;
        }
        
        $themeService->setTheme(Auth::id(), $theme);
        $this->currentTheme = $theme;
        $this->useSystemTheme = false;
        $this->dispatch('theme-updated', [
            'theme' => $theme,
            'useSystemTheme' => false
        ]);
    }

    public function toggleSystemTheme(ThemeService $themeService)
    {
        $this->useSystemTheme = !$this->useSystemTheme;
        $themeService->setUseSystemTheme(Auth::id(), $this->useSystemTheme);
        $this->dispatch('theme-updated', [
            'theme' => $this->currentTheme,
            'useSystemTheme' => $this->useSystemTheme
        ]);
    }

    public function toggleWidget(string $widgetId)
    {
        $widget = collect($this->dashboardLayout)->firstWhere('id', $widgetId);
        if ($widget && $this->customizableWidgets[$widgetId]['removable']) {
            $widget['visible'] = !$widget['visible'];
            $this->saveDashboardLayout();
        }
    }

    public function updateWidgetPosition(string $widgetId, int $newPosition)
    {
        $widget = collect($this->dashboardLayout)->firstWhere('id', $widgetId);
        if ($widget) {
            $widget['position'] = $newPosition;
            $this->saveDashboardLayout();
        }
    }

    protected function saveDashboardLayout()
    {
        app(ThemeService::class)->setDashboardLayout(Auth::id(), $this->dashboardLayout);
        $this->dispatch('dashboard-layout-updated', layout: $this->dashboardLayout);
    }

    public function render()
    {
        return view('livewire.admin.settings.theme-settings');
    }
}
