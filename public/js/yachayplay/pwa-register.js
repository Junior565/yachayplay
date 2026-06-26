// YachayPlay PWA Registration
// Service Worker registration for offline-first capabilities

class PWARegister {
    constructor() {
        this.swPath = '/sw.js';
        this.registration = null;
    }

    async register() {
        if ('serviceWorker' in navigator) {
            try {
                this.registration = await navigator.serviceWorker.register(this.swPath);
                console.log('Service Worker registered:', this.registration.scope);
                
                // Listen for updates
                this.registration.addEventListener('updatefound', () => {
                    const newWorker = this.registration.installing;
                    newWorker.addEventListener('statechange', () => {
                        if (newWorker.state === 'installed' && navigator.serviceWorker.controller) {
                            // New version available
                            this.notifyUpdateAvailable();
                        }
                    });
                });
                
                return true;
            } catch (error) {
                console.error('Service Worker registration failed:', error);
                return false;
            }
        } else {
            console.log('Service Worker not supported');
            return false;
        }
    }

    notifyUpdateAvailable() {
        // Show notification to user (can be customized)
        if (confirm('Nueva versión disponible. ¿Deseas actualizar?')) {
            this.registration.waiting.postMessage({ type: 'SKIP_WAITING' });
            window.location.reload();
        }
    }

    async unregister() {
        if (this.registration) {
            await this.registration.unregister();
            console.log('Service Worker unregistered');
        }
    }

    isOnline() {
        return navigator.onLine;
    }

    getRegistration() {
        return this.registration;
    }
}

// Initialize PWA
document.addEventListener('DOMContentLoaded', function() {
    const pwa = new PWARegister();
    pwa.register();
    
    // Make pwa available globally
    window.pwa = pwa;
});
