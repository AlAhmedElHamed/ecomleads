<?php

namespace App\Livewire\Components;

use Livewire\Component;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class LanguageSwitcher extends Component
{
    public $currentLocale;
    public $languages = [
        'en' => ['name' => 'English', 'flag' => '🇺🇸', 'direction' => 'ltr'],
        'ar' => ['name' => 'العربية', 'flag' => '🇸🇦', 'direction' => 'rtl'],
    ];

    public function mount()
    {
        $this->currentLocale = App::getLocale();
    }

    public function switchLocale($locale)
    {
        if (array_key_exists($locale, $this->languages)) {
            Session::put('locale', $locale);
            Session::put('direction', $this->languages[$locale]['direction']);
            $this->currentLocale = $locale;
            $this->dispatch('localeUpdated');
            return redirect(request()->header('Referer'));
        }
    }

    public function render()
    {
        return view('livewire.components.language-switcher');
    }
}
