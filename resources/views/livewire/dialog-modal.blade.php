<div
    x-data="{ show: @entangle('show') }"
    x-on:close.stop="show = false"
    x-on:keydown.escape.window="show = false"
    x-show="show"
    class="fixed inset-0 z-50 px-4 py-6 overflow-y-auto"
    style="display: none;"
>
    <div class="fixed inset-0 transition-all transform" 
        x-show="show"
        x-on:click="show = false"
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0">
        <div class="absolute inset-0 bg-gray-500/75"></div>
    </div>

    <div class="mb-6 bg-white rounded-lg overflow-hidden shadow-xl transform transition-all sm:w-full sm:mx-auto"
        x-show="show"
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
        x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
        :class="{
            'sm:max-w-sm': maxWidth === 'sm',
            'sm:max-w-md': maxWidth === 'md',
            'sm:max-w-lg': maxWidth === 'lg',
            'sm:max-w-xl': maxWidth === 'xl',
            'sm:max-w-2xl': maxWidth === '2xl',
            'sm:max-w-3xl': maxWidth === '3xl',
            'sm:max-w-4xl': maxWidth === '4xl',
            'sm:max-w-5xl': maxWidth === '5xl',
            'sm:max-w-6xl': maxWidth === '6xl',
            'sm:max-w-7xl': maxWidth === '7xl',
        }">
        {{ $slot }}
    </div>
</div>
