import { BehaviorSubject } from 'rxjs';

class WebSocketService {
    constructor() {
        this.maxReconnectAttempts = 5;
        this.reconnectAttempts = 0;
        this.reconnectDelay = 1000; // Start with 1 second
        this.maxReconnectDelay = 30000; // Max 30 seconds
        this.connectionStatus = new BehaviorSubject('disconnected');
        this.setupEchoListeners();
    }

    setupEchoListeners() {
        window.Echo.connector.pusher.connection.bind('connected', () => {
            this.onConnected();
        });

        window.Echo.connector.pusher.connection.bind('disconnected', () => {
            this.onDisconnected();
        });

        window.Echo.connector.pusher.connection.bind('error', (error) => {
            this.onError(error);
        });

        // Monitor connection state
        window.Echo.connector.pusher.connection.bind('state_change', (states) => {
            this.handleStateChange(states);
        });
    }

    onConnected() {
        this.connectionStatus.next('connected');
        this.reconnectAttempts = 0;
        this.reconnectDelay = 1000;
        this.dispatchConnectionEvent('connected');
    }

    onDisconnected() {
        this.connectionStatus.next('disconnected');
        this.handleReconnection();
        this.dispatchConnectionEvent('disconnected');
    }

    onError(error) {
        console.error('WebSocket Error:', error);
        this.connectionStatus.next('error');
        this.dispatchConnectionEvent('error', { error });
    }

    handleStateChange(states) {
        const { previous, current } = states;
        console.log(`WebSocket state changed from ${previous} to ${current}`);
        
        // Update connection status in localStorage for offline support
        localStorage.setItem('websocket_last_state', current);
        localStorage.setItem('websocket_last_state_time', Date.now());
    }

    handleReconnection() {
        if (this.reconnectAttempts >= this.maxReconnectAttempts) {
            console.error('Max reconnection attempts reached');
            this.dispatchConnectionEvent('max_attempts_reached');
            return;
        }

        this.reconnectAttempts++;
        const delay = Math.min(this.reconnectDelay * Math.pow(2, this.reconnectAttempts - 1), this.maxReconnectDelay);

        console.log(`Attempting to reconnect in ${delay}ms (Attempt ${this.reconnectAttempts}/${this.maxReconnectAttempts})`);
        
        setTimeout(() => {
            this.reconnect();
        }, delay);
    }

    reconnect() {
        if (window.Echo.connector.pusher.connection.state === 'connected') {
            return;
        }

        try {
            window.Echo.connector.pusher.connect();
            this.dispatchConnectionEvent('reconnecting');
        } catch (error) {
            console.error('Reconnection error:', error);
            this.onError(error);
        }
    }

    dispatchConnectionEvent(status, data = {}) {
        window.dispatchEvent(
            new CustomEvent('websocket:status', {
                detail: {
                    status,
                    timestamp: Date.now(),
                    reconnectAttempts: this.reconnectAttempts,
                    ...data
                }
            })
        );
    }

    // Utility method to check connection health
    checkConnection() {
        const currentState = window.Echo.connector.pusher.connection.state;
        const isConnected = currentState === 'connected';
        
        if (!isConnected) {
            this.handleReconnection();
        }
        
        return isConnected;
    }

    // Method to force reconnection
    forceReconnect() {
        this.reconnectAttempts = 0;
        this.reconnectDelay = 1000;
        this.reconnect();
    }
}

// Create a single instance for the application
const websocketService = new WebSocketService();
export default websocketService;
