<?php

namespace App\Providers;

use App\Services\Payment\Gateways\InstapayGateway;
use App\Services\Payment\Gateways\PaymentGatewayInterface;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use Livewire\Livewire;
use App\Livewire\Components\LanguageSwitcher;
use App\Http\Middleware\CheckRole;
use App\Livewire\Components\DialogModal;
use Illuminate\View\Components\View;
use Mobile_Detect;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(PaymentGatewayInterface::class, InstapayGateway::class);
        $this->app->bind('role', CheckRole::class);
        $this->app->bind('mobile.detect', function () {
            return new Mobile_Detect;
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Livewire::component('components.language-switcher', LanguageSwitcher::class);
        Livewire::component('dialog-modal', DialogModal::class);
        Blade::component('app-layout', \App\View\Components\AppLayout::class);
        Blade::component('danger-button', \App\View\Components\DangerButton::class);
    }
}
