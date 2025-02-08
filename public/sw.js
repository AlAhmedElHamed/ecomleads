const CACHE_NAME = 'ecomleads-cache-v1';
const OFFLINE_URL = '/offline';

// Don't cache in development mode
const isDevelopment = location.hostname === '127.0.0.1' || location.hostname === 'localhost';

const ASSETS_TO_CACHE = isDevelopment ? [] : [
    '/offline',
    '/build/assets/app.css',
    '/build/assets/app.js',
    '/images/logo.png',
    '/images/offline.svg',
    '/fonts/inter-var.woff2',
];

// Error handling utility
const handleError = async (error, context) => {
    console.error(`Error in ${context}:`, error);
    
    // Log error to server if online
    try {
        if (navigator.onLine) {
            await fetch('/api/log-error', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    context,
                    error: error.message,
                    timestamp: new Date().toISOString()
                })
            });
        }
    } catch (e) {
        console.error('Failed to log error:', e);
    }
};

// Install Service Worker
self.addEventListener('install', (event) => {
    // Skip caching in development
    if (isDevelopment) {
        return self.skipWaiting();
    }

    event.waitUntil(
        caches.open(CACHE_NAME)
            .then((cache) => {
                return cache.addAll(ASSETS_TO_CACHE);
            })
            .then(() => self.skipWaiting())
            .catch((error) => handleError(error, 'install'))
    );
});

// Activate Service Worker
self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys()
            .then((cacheNames) => {
                return Promise.all(
                    cacheNames
                        .filter((cacheName) => cacheName !== CACHE_NAME)
                        .map((cacheName) => caches.delete(cacheName))
                );
            })
            .then(() => self.clients.claim())
            .catch((error) => handleError(error, 'activate'))
    );
});

// Fetch Event Handler
self.addEventListener('fetch', (event) => {
    // Skip caching in development
    if (isDevelopment) {
        return;
    }

    // Skip Vite HMR requests
    if (event.request.url.includes('/@vite/client') || 
        event.request.url.includes('hmr') ||
        event.request.url.includes(':5173')) {
        return;
    }

    if (event.request.mode === 'navigate') {
        event.respondWith(
            fetch(event.request)
                .catch(() => {
                    return caches.match(OFFLINE_URL);
                })
                .catch((error) => {
                    handleError(error, 'fetch-navigate');
                    return new Response('Offline page not available', {
                        status: 503,
                        statusText: 'Service Unavailable'
                    });
                })
        );
        return;
    }

    event.respondWith(
        caches.match(event.request)
            .then((response) => {
                if (response) {
                    return response;
                }

                return fetch(event.request)
                    .then((response) => {
                        if (!response || response.status !== 200 || response.type !== 'basic') {
                            return response;
                        }

                        const responseToCache = response.clone();
                        caches.open(CACHE_NAME)
                            .then((cache) => {
                                cache.put(event.request, responseToCache);
                            })
                            .catch((error) => handleError(error, 'cache-put'));

                        return response;
                    })
                    .catch((error) => {
                        handleError(error, 'fetch');
                        if (event.request.headers.get('accept').includes('text/html')) {
                            return caches.match(OFFLINE_URL);
                        }
                        throw error;
                    });
            })
            .catch((error) => {
                handleError(error, 'cache-match');
                return new Response('Failed to fetch resource', {
                    status: 503,
                    statusText: 'Service Unavailable'
                });
            })
    );
});

// Background Sync with error handling
self.addEventListener('sync', (event) => {
    if (event.tag === 'sync-leads') {
        event.waitUntil(
            syncLeads()
                .catch((error) => handleError(error, 'sync-leads'))
        );
    }
});

// Push notifications with error handling
self.addEventListener('push', (event) => {
    try {
        const data = event.data.json();
        
        const options = {
            body: data.body,
            icon: '/images/icon-192x192.png',
            badge: '/images/badge.png',
            data: data.url,
            actions: data.actions || [],
            renotify: true,
            tag: 'ecomleads-notification'
        };

        event.waitUntil(
            self.registration.showNotification(data.title, options)
                .catch((error) => handleError(error, 'push-notification'))
        );
    } catch (error) {
        handleError(error, 'push-event');
    }
});

// Notification click handler with error handling
self.addEventListener('notificationclick', (event) => {
    event.notification.close();
    
    if (event.notification.data) {
        event.waitUntil(
            clients.openWindow(event.notification.data)
                .catch((error) => handleError(error, 'notification-click'))
        );
    }
});

// IndexedDB error handling wrapper
const withIndexedDB = async (operation) => {
    try {
        return await operation();
    } catch (error) {
        handleError(error, 'indexeddb');
        throw error;
    }
};

// Function to sync offline leads with error handling
async function syncLeads() {
    const offlineLeads = await withIndexedDB(() => getOfflineLeads());
    
    for (const lead of offlineLeads) {
        try {
            await fetch('/api/leads', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(lead)
            });
            
            await withIndexedDB(() => removeOfflineLead(lead.id));
        } catch (error) {
            handleError(error, 'sync-lead');
            // Don't throw here to continue syncing other leads
        }
    }
}

// IndexedDB functions with error handling
const DB_NAME = 'EcomLeadsOfflineDB';
const STORE_NAME = 'offlineLeads';

function openDB() {
    return withIndexedDB(() => {
        return new Promise((resolve, reject) => {
            const request = indexedDB.open(DB_NAME, 1);
            
            request.onerror = () => reject(request.error);
            request.onsuccess = () => resolve(request.result);
            
            request.onupgradeneeded = (event) => {
                const db = event.target.result;
                if (!db.objectStoreNames.contains(STORE_NAME)) {
                    db.createObjectStore(STORE_NAME, { keyPath: 'id', autoIncrement: true });
                }
            };
        });
    });
}

async function getOfflineLeads() {
    const db = await openDB();
    return withIndexedDB(() => {
        return new Promise((resolve, reject) => {
            const transaction = db.transaction(STORE_NAME, 'readonly');
            const store = transaction.objectStore(STORE_NAME);
            const request = store.getAll();
            
            request.onerror = () => reject(request.error);
            request.onsuccess = () => resolve(request.result);
        });
    });
}

async function removeOfflineLead(id) {
    const db = await openDB();
    return withIndexedDB(() => {
        return new Promise((resolve, reject) => {
            const transaction = db.transaction(STORE_NAME, 'readwrite');
            const store = transaction.objectStore(STORE_NAME);
            const request = store.delete(id);
            
            request.onerror = () => reject(request.error);
            request.onsuccess = () => resolve();
        });
    });
}
