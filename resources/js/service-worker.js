export function registerServiceWorker() {
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
            navigator.serviceWorker.register('/service-worker.js')
                .then(registration => {
                    console.log('ServiceWorker registration successful');
                })
                .catch(error => {
                    console.error('ServiceWorker registration failed:', error);
                });
        });
    }
}

// Handle offline/online events
window.addEventListener('online', () => {
    document.dispatchEvent(new CustomEvent('connection-changed', { detail: { online: true } }));
});

window.addEventListener('offline', () => {
    document.dispatchEvent(new CustomEvent('connection-changed', { detail: { online: false } }));
});
