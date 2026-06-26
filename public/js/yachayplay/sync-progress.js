// YachayPlay Sync Progress
// Handles syncing offline progress to server

class SyncProgress {
    constructor(offlineStorage) {
        this.offlineStorage = offlineStorage;
        this.syncUrl = '/yachayplay/api/sync-progress';
        this.isOnline = navigator.onLine;
    }

    init() {
        // Listen for online/offline events
        window.addEventListener('online', () => {
            this.isOnline = true;
            this.syncPendingProgress();
        });

        window.addEventListener('offline', () => {
            this.isOnline = false;
        });

        // Sync when page loads if online
        if (this.isOnline) {
            this.syncPendingProgress();
        }
    }

    async syncPendingProgress() {
        if (!this.isOnline) return;

        try {
            const pendingItems = await this.offlineStorage.getPendingProgress();

            for (const item of pendingItems) {
                try {
                    const response = await fetch(this.syncUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                        },
                        body: JSON.stringify({
                            student_id: item.student_id,
                            game_id: item.game_id,
                            question_id: item.question_id,
                            selected_option: item.selected_option,
                            is_correct: item.is_correct,
                            score: item.score,
                            time_spent: item.time_spent,
                            created_at: item.created_at
                        })
                    });

                    if (response.ok) {
                        await this.offlineStorage.markProgressAsSynced(item.id);
                        console.log('Progress synced successfully');
                    } else {
                        console.error('Failed to sync progress:', await response.text());
                    }
                } catch (error) {
                    console.error('Error syncing individual progress item:', error);
                }
            }

            // Clean up synced items
            await this.offlineStorage.deleteSyncedProgress();
        } catch (error) {
            console.error('Error during sync:', error);
        }
    }

    async saveProgressOffline(progress) {
        if (!this.isOnline) {
            try {
                await this.offlineStorage.savePendingProgress(progress);
                console.log('Progress saved offline');
                return true;
            } catch (error) {
                console.error('Error saving progress offline:', error);
                return false;
            }
        }
        return false;
    }

    getStatus() {
        return {
            isOnline: this.isOnline,
            pendingSync: this.offlineStorage.getPendingProgress().then(items => items.length)
        };
    }
}

// Initialize sync progress
document.addEventListener('DOMContentLoaded', function() {
    if (typeof OfflineStorage !== 'undefined') {
        const offlineStorage = new OfflineStorage();
        offlineStorage.init().then(() => {
            const syncProgress = new SyncProgress(offlineStorage);
            syncProgress.init();
        });
    }
});
