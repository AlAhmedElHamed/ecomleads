<x-docs.rtl-layout>
    <x-slot:title>
        {{ __('docs.getting_started.title') }}
    </x-slot:title>

    <x-slot:breadcrumbs>
        <li class="flex items-center">
            <span class="mx-2">/</span>
            <span class="text-gray-900">{{ __('docs.getting_started.title') }}</span>
        </li>
    </x-slot:breadcrumbs>

    <x-slot:sidebar>
        <div class="space-y-4">
            <div>
                <h3 class="font-medium text-gray-900 mb-2">{{ __('docs.navigation.getting_started') }}</h3>
                <ul class="space-y-2 {{ app()->getLocale() === 'ar' ? 'pr-4' : 'pl-4' }}">
                    <li>
                        <a href="#introduction" class="text-gray-600 hover:text-gray-900">
                            {{ __('docs.getting_started.introduction') }}
                        </a>
                    </li>
                    <li>
                        <a href="#features" class="text-gray-600 hover:text-gray-900">
                            {{ __('docs.getting_started.features') }}
                        </a>
                    </li>
                    <li>
                        <a href="#requirements" class="text-gray-600 hover:text-gray-900">
                            {{ __('docs.getting_started.requirements') }}
                        </a>
                    </li>
                    <li>
                        <a href="#quick-start" class="text-gray-600 hover:text-gray-900">
                            {{ __('docs.getting_started.quick_start') }}
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </x-slot:sidebar>

    <div class="space-y-8">
        <!-- Introduction -->
        <section id="introduction">
            <h2 class="text-2xl font-bold text-gray-900 mb-4">
                {{ __('docs.getting_started.introduction') }}
            </h2>
            <p class="text-gray-600">
                {{ __('docs.getting_started.introduction_text') }}
            </p>
        </section>

        <!-- Features -->
        <section id="features">
            <h2 class="text-2xl font-bold text-gray-900 mb-4">
                {{ __('docs.getting_started.features') }}
            </h2>
            <ul class="space-y-4 {{ app()->getLocale() === 'ar' ? 'pr-6' : 'pl-6' }}">
                @foreach(__('docs.getting_started.features_list') as $feature)
                    <li class="flex items-start">
                        <svg class="h-6 w-6 text-green-500 {{ app()->getLocale() === 'ar' ? 'ml-2' : 'mr-2' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <span>{{ $feature }}</span>
                    </li>
                @endforeach
            </ul>
        </section>

        <!-- Requirements -->
        <section id="requirements">
            <h2 class="text-2xl font-bold text-gray-900 mb-4">
                {{ __('docs.getting_started.requirements') }}
            </h2>
            <ul class="space-y-2 {{ app()->getLocale() === 'ar' ? 'pr-6' : 'pl-6' }}">
                @foreach(__('docs.getting_started.requirements_list') as $requirement)
                    <li class="flex items-center">
                        <span class="w-2 h-2 bg-primary-500 rounded-full {{ app()->getLocale() === 'ar' ? 'ml-3' : 'mr-3' }}"></span>
                        {{ $requirement }}
                    </li>
                @endforeach
            </ul>
        </section>

        <!-- Quick Start -->
        <section id="quick-start">
            <h2 class="text-2xl font-bold text-gray-900 mb-4">
                {{ __('docs.getting_started.quick_start') }}
            </h2>
            <div class="space-y-4">
                @foreach(__('docs.getting_started.quick_start_steps') as $step)
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h3 class="font-medium text-gray-900 mb-2">{{ $step['title'] }}</h3>
                        <p class="text-gray-600">{{ $step['description'] }}</p>
                        @if(isset($step['code']))
                            <div class="mt-3 bg-gray-800 rounded-md p-4">
                                <pre class="text-white overflow-x-auto"><code>{{ $step['code'] }}</code></pre>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </section>
    </div>

    <x-slot:nextPage>
        [
            'url' => route('docs.leads'),
            'title' => __('docs.navigation.managing_leads')
        ]
    </x-slot:nextPage>
</x-docs.rtl-layout>
