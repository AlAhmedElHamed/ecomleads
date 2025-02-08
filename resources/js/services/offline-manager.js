class OfflineManager {
    constructor() {
        this.db = null;
        this.dbName = 'EcomLeadsOfflineDB';
        this.stores = {
            leads: 'offlineLeads',
            actions: 'offlineActions',
            forms: 'offlineForms'
        };
        this.initDB();
        this.setupNetworkListeners();
    }

    async initDB() {
        try {
            this.db = await this.openDB();
            console.log('IndexedDB initialized successfully');
        } catch (error) {
            console.error('Failed to initialize IndexedDB:', error);
        }
    }

    openDB() {
        return new Promise((resolve, reject) => {
            const request = indexedDB.open(this.dbName, 1);

            request.onerror = () => reject(request.error);
            request.onsuccess = () => resolve(request.result);

            request.onupgradeneeded = (event) => {
                const db = event.target.result;
                
                // Create stores if they don't exist
                if (!db.objectStoreNames.contains(this.stores.leads)) {
                    db.createObjectStore(this.stores.leads, { keyPath: 'id', autoIncrement: true });
                }
                if (!db.objectStoreNames.contains(this.stores.actions)) {
                    db.createObjectStore(this.stores.actions, { keyPath: 'id', autoIncrement: true });
                }
                if (!db.objectStoreNames.contains(this.stores.forms)) {
                    db.createObjectStore(this.stores.forms, { keyPath: 'id', autoIncrement: true });
                }
            };
        });
    }

    setupNetworkListeners() {
        window.addEventListener('online', () => this.handleOnline());
        window.addEventListener('offline', () => this.handleOffline());
    }

    async handleOnline() {
        document.body.classList.remove('offline-mode');
        await this.syncOfflineData();
        window.dispatchEvent(new CustomEvent('connection-status-changed', { detail: { status: 'online' } }));
    }

    handleOffline() {
        document.body.classList.add('offline-mode');
        window.dispatchEvent(new CustomEvent('connection-status-changed', { detail: { status: 'offline' } }));
    }

    async syncOfflineData() {
        try {
            await this.syncOfflineLeads();
            await this.syncOfflineActions();
            await this.syncOfflineForms();
        } catch (error) {
            console.error('Error syncing offline data:', error);
        }
    }

    async saveOfflineLead(lead) {
        return this.saveToStore(this.stores.leads, lead);
    }

    async saveOfflineAction(action) {
        return this.saveToStore(this.stores.actions, action);
    }

    async saveOfflineForm(form) {
        return this.saveToStore(this.stores.forms, form);
    }

    async saveToStore(storeName, data) {
        if (!this.db) await this.initDB();

        return new Promise((resolve, reject) => {
            const transaction = this.db.transaction(storeName, 'readwrite');
            const store = transaction.objectStore(storeName);
            const request = store.add({ ...data, timestamp: Date.now() });

            request.onsuccess = () => resolve(request.result);
            request.onerror = () => reject(request.error);
        });
    }

    async getOfflineData(storeName) {
        if (!this.db) await this.initDB();

        return new Promise((resolve, reject) => {
            const transaction = this.db.transaction(storeName, 'readonly');
            const store = transaction.objectStore(storeName);
            const request = store.getAll();

            request.onsuccess = () => resolve(request.result);
            request.onerror = () => reject(request.error);
        });
    }

    async removeFromStore(storeName, id) {
        if (!this.db) await this.initDB();

        return new Promise((resolve, reject) => {
            const transaction = this.db.transaction(storeName, 'readwrite');
            const store = transaction.objectStore(storeName);
            const request = store.delete(id);

            request.onsuccess = () => resolve();
            request.onerror = () => reject(request.error);
        });
    }

    async syncOfflineLeads() {
        const leads = await this.getOfflineData(this.stores.leads);
        for (const lead of leads) {
            try {
                await fetch('/api/leads', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(lead)
                });
                await this.removeFromStore(this.stores.leads, lead.id);
            } catch (error) {
                console.error('Failed to sync lead:', error);
            }
        }
    }

    async syncOfflineActions() {
        const actions = await this.getOfflineData(this.stores.actions);
        for (const action of actions) {
            try {
                await fetch('/api/actions', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(action)
                });
                await this.removeFromStore(this.stores.actions, action.id);
            } catch (error) {
                console.error('Failed to sync action:', error);
            }
        }
    }

    async syncOfflineForms() {
        const forms = await this.getOfflineData(this.stores.forms);
        for (const form of forms) {
            try {
                await fetch('/api/forms', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(form)
                });
                await this.removeFromStore(this.stores.forms, form.id);
            } catch (error) {
                console.error('Failed to sync form:', error);
            }
        }
    }

    isOnline() {
        return navigator.onLine;
    }
}

export const offlineManager = new OfflineManager();
export default offlineManager;
