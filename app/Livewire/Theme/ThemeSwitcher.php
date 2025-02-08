<?php

namespace App\Livewire\Theme;

use Livewire\Component;
use Illuminate\Support\Facades\Cookie;

class ThemeSwitcher extends Component
{
    public $darkMode = false;

    public function mount()
    {
        $this->darkMode = Cookie::get('dark_mode', false) === 'true';
    }

    public function toggleTheme()
    {
        $this->darkMode = !$this->darkMode;
        Cookie::queue('dark_mode', $this->darkMode ? 'true' : 'false', 525600); // 1 year
        $this->dispatch('theme-changed', ['darkMode' => $this->darkMode]);
    }

    public function render()
    {
        return view('livewire.theme.theme-switcher');
    }
}
