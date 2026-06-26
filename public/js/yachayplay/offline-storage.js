// YachayPlay Offline Storage
// IndexedDB preparation for future offline-first functionality

class OfflineStorage {
    constructor() {
        this.dbName = 'YachayPlayDB';
        this.dbVersion = 1;
        this.db = null;
    }

    async init() {
        return new Promise((resolve, reject) => {
            const request = indexedDB.open(this.dbName, this.dbVersion);

            request.onerror = () => reject(request.error);
            request.onsuccess = () => {
                this.db = request.result;
                resolve(this.db);
            };

            request.onupgradeneeded = (event) => {
                const db = event.target.result;

                // Create object store for pending progress
                if (!db.objectStoreNames.contains('pendingProgress')) {
                    const progressStore = db.createObjectStore('pendingProgress', { keyPath: 'id', autoIncrement: true });
                    progressStore.createIndex('studentId', 'student_id', { unique: false });
                    progressStore.createIndex('synced', 'synced', { unique: false });
                }

                // Create object store for cached games
                if (!db.objectStoreNames.contains('cachedGames')) {
                    const gamesStore = db.createObjectStore('cachedGames', { keyPath: 'id' });
                    gamesStore.createIndex('type', 'type', { unique: false });
                }

                // Create object store for cached questions
                if (!db.objectStoreNames.contains('cachedQuestions')) {
                    const questionsStore = db.createObjectStore('cachedQuestions', { keyPath: 'id' });
                    questionsStore.createIndex('gameId', 'game_id', { unique: false });
                }
            };
        });
    }

    async savePendingProgress(progress) {
        if (!this.db) await this.init();

        return new Promise((resolve, reject) => {
            const transaction = this.db.transaction(['pendingProgress'], 'readwrite');
            const store = transaction.objectStore('pendingProgress');

            const request = store.add({
                ...progress,
                synced: false,
                created_at: new Date().toISOString()
            });

            request.onsuccess = () => resolve(request.result);
            request.onerror = () => reject(request.error);
        });
    }

    async getPendingProgress() {
        if (!this.db) await this.init();

        return new Promise((resolve, reject) => {
            const transaction = this.db.transaction(['pendingProgress'], 'readonly');
            const store = transaction.objectStore('pendingProgress');
            const index = store.index('synced');

            const request = index.getAll(false);

            request.onsuccess = () => resolve(request.result);
            request.onerror = () => reject(request.error);
        });
    }

    async markProgressAsSynced(id) {
        if (!this.db) await this.init();

        return new Promise((resolve, reject) => {
            const transaction = this.db.transaction(['pendingProgress'], 'readwrite');
            const store = transaction.objectStore('pendingProgress');

            const request = store.get(id);

            request.onsuccess = () => {
                const data = request.result;
                if (data) {
                    data.synced = true;
                    const updateRequest = store.put(data);
                    updateRequest.onsuccess = () => resolve();
                    updateRequest.onerror = () => reject(updateRequest.error);
                } else {
                    resolve();
                }
            };

            request.onerror = () => reject(request.error);
        });
    }

    async deleteSyncedProgress() {
        if (!this.db) await this.init();

        return new Promise((resolve, reject) => {
            const transaction = this.db.transaction(['pendingProgress'], 'readwrite');
            const store = transaction.objectStore('pendingProgress');
            const index = store.index('synced');

            const request = index.openCursor(IDBKeyRange.only(true));

            request.onsuccess = (event) => {
                const cursor = event.target.result;
                if (cursor) {
                    cursor.delete();
                    cursor.continue();
                } else {
                    resolve();
                }
            };

            request.onerror = () => reject(request.error);
        });
    }

    async cacheGames(games) {
        if (!this.db) await this.init();

        return new Promise((resolve, reject) => {
            const transaction = this.db.transaction(['cachedGames'], 'readwrite');
            const store = transaction.objectStore('cachedGames');

            games.forEach(game => {
                store.put(game);
            });

            transaction.oncomplete = () => resolve();
            transaction.onerror = () => reject(transaction.error);
        });
    }

    async getCachedGames() {
        if (!this.db) await this.init();

        return new Promise((resolve, reject) => {
            const transaction = this.db.transaction(['cachedGames'], 'readonly');
            const store = transaction.objectStore('cachedGames');

            const request = store.getAll();

            request.onsuccess = () => resolve(request.result);
            request.onerror = () => reject(request.error);
        });
    }
}

// Export for use in other modules
if (typeof module !== 'undefined' && module.exports) {
    module.exports = OfflineStorage;
}
