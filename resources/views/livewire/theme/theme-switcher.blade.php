<button 
    wire:click="toggleTheme"
    type="button" 
    class="relative inline-flex flex-shrink-0 h-6 transition-colors duration-200 ease-in-out border-2 border-transparent rounded-full cursor-pointer w-11 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary bg-secondary dark:bg-primary"
    role="switch"
    :aria-checked="darkMode"
>
    <span class="sr-only">Toggle dark mode</span>
    <span
        aria-hidden="true"
        :class="{ 'translate-x-5': darkMode, 'translate-x-0': !darkMode }"
        class="relative inline-block w-5 h-5 transition duration-200 ease-in-out transform translate-x-0 bg-white rounded-full shadow pointer-events-none ring-0"
    >
        <span
            :class="{ 'opacity-0 ease-out duration-100': darkMode, 'opacity-100 ease-in duration-200': !darkMode }"
            class="absolute inset-0 flex items-center justify-center w-full h-full transition-opacity"
        >
            <svg class="w-3 h-3 text-secondary-foreground" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707" />
            </svg>
        </span>
        <span
            :class="{ 'opacity-100 ease-in duration-200': darkMode, 'opacity-0 ease-out duration-100': !darkMode }"
            class="absolute inset-0 flex items-center justify-center w-full h-full transition-opacity"
        >
            <svg class="w-3 h-3 text-primary-foreground" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
            </svg>
        </span>
    </span>
</button>

<script>
    document.addEventListener('livewire:initialized', () => {
        @this.on('theme-changed', (event) => {
            if (event.darkMode) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        });
    });
</script>
