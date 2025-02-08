// Skeleton loader component for better UX during loading states
document.addEventListener('alpine:init', () => {
    Alpine.data('skeletonLoader', (config = {}) => ({
        loading: true,
        rows: config.rows || 3,
        animate: config.animate !== false,
        type: config.type || 'text', // text, card, table
        className: config.className || '',

        init() {
            // Listen for Livewire load events
            Livewire.hook('message.sent', () => (this.loading = true));
            Livewire.hook('message.processed', () => (this.loading = false));
        },

        get classes() {
            return `skeleton-loader ${this.animate ? 'animate-pulse' : ''} ${this.className}`;
        },

        // Generate skeleton markup based on type
        template() {
            switch (this.type) {
                case 'card':
                    return this.cardTemplate();
                case 'table':
                    return this.tableTemplate();
                default:
                    return this.textTemplate();
            }
        },

        textTemplate() {
            return Array(this.rows)
                .fill()
                .map(() => `
                    <div class="${this.classes} h-4 bg-gray-200 dark:bg-gray-700 rounded mb-2"></div>
                `)
                .join('');
        },

        cardTemplate() {
            return `
                <div class="${this.classes} rounded-lg overflow-hidden">
                    <div class="h-48 bg-gray-200 dark:bg-gray-700"></div>
                    <div class="p-4">
                        <div class="h-6 bg-gray-200 dark:bg-gray-700 rounded mb-4"></div>
                        ${Array(this.rows)
                            .fill()
                            .map(() => `
                                <div class="h-4 bg-gray-200 dark:bg-gray-700 rounded mb-2"></div>
                            `)
                            .join('')}
                    </div>
                </div>
            `;
        },

        tableTemplate() {
            return `
                <div class="${this.classes} overflow-hidden">
                    <div class="h-10 bg-gray-200 dark:bg-gray-700 mb-4"></div>
                    ${Array(this.rows)
                        .fill()
                        .map(() => `
                            <div class="h-12 bg-gray-100 dark:bg-gray-800 mb-2"></div>
                        `)
                        .join('')}
                </div>
            `;
        }
    }));
});
