<div class="relative">
    <button 
        type="button" 
        class="inline-flex items-center gap-x-1.5 rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50"
        x-on:click="$refs.langMenu.classList.toggle('hidden')"
    >
        <span x-text="$wire.currentLocale.toUpperCase()">{{ $currentLocale }}</span>
        <svg class="-mr-1 h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
        </svg>
    </button>

    <div 
        x-ref="langMenu"
        class="absolute right-0 z-10 mt-2 w-40 origin-top-right rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none hidden"
        role="menu" 
        tabindex="-1"
    >
        <div class="py-1" role="none">
            @foreach($availableLocales as $locale)
                <button
                    wire:click="switchLocale('{{ $locale }}')"
                    class="block w-full px-4 py-2 text-start text-sm {{ $currentLocale === $locale ? 'bg-gray-100 text-gray-900' : 'text-gray-700 hover:bg-gray-50' }}"
                    role="menuitem"
                    tabindex="-1"
                >
                    {{ $locale === 'en' ? 'English' : 'العربية' }}
                </button>
            @endforeach
        </div>
    </div>
</div>
