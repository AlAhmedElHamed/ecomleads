import './bootstrap';
import './theme';
import './components/skeleton-loader';
import websocketService from './services/websocket';
import offlineManager from './services/offline-manager';
import Alpine from 'alpinejs';
import Focus from '@alpinejs/focus';

// Only initialize Alpine if it hasn't been initialized yet
if (!window.Alpine) {
    window.Alpine = Alpine;
    Alpine.plugin(Focus);
    Alpine.start();
}

// Register service worker
if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js')
            .then(registration => {
                console.log('ServiceWorker registration successful');
            })
            .catch(error => {
                console.error('ServiceWorker registration failed:', error);
            });
    });
}

window.websocketService = websocketService;
window.offlineManager = offlineManager;
