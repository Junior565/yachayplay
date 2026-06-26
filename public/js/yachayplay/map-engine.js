// YachayPlay Map Engine
// Local JavaScript for character movement on the gamified map

class MapEngine {
    constructor() {
        this.character = document.getElementById('character');
        this.currentX = 100;
        this.currentY = 350;
        this.step = 50;
    }

    moveCharacter(direction) {
        if (!this.character) return;

        const svg = document.getElementById('game-map');
        if (!svg) return;

        const svgRect = svg.getBoundingClientRect();
        const maxX = 700;
        const minX = 50;
        const maxY = 400;
        const minY = 200;

        if (direction === 'left') {
            this.currentX = Math.max(minX, this.currentX - this.step);
        } else if (direction === 'right') {
            this.currentX = Math.min(maxX, this.currentX + this.step);
        }

        // Animate character movement
        this.character.setAttribute('transform', `translate(${this.currentX}, ${this.currentY})`);
        
        // Add bounce animation
        this.character.style.transition = 'transform 0.3s ease-out';
        
        // Check if near a location
        this.checkLocationProximity();
    }

    checkLocationProximity() {
        const locations = document.querySelectorAll('.location-marker');
        locations.forEach(location => {
            const transform = location.getAttribute('transform');
            const match = transform.match(/translate\((\d+),\s*(\d+)\)/);
            if (match) {
                const locX = parseInt(match[1]);
                const locY = parseInt(match[2]);
                
                const distance = Math.sqrt(
                    Math.pow(this.currentX - locX, 2) + 
                    Math.pow(this.currentY - locY, 2)
                );
                
                if (distance < 60) {
                    location.querySelector('circle').setAttribute('fill', '#FCD34D');
                    location.querySelector('circle').setAttribute('stroke', '#F59E0B');
                    location.querySelector('circle').setAttribute('stroke-width', '6');
                } else {
                    location.querySelector('circle').setAttribute('fill', '#FBBF24');
                    location.querySelector('circle').setAttribute('stroke', '#F59E0B');
                    location.querySelector('circle').setAttribute('stroke-width', '4');
                }
            }
        });
    }
}

// Initialize map when page loads
document.addEventListener('DOMContentLoaded', function() {
    const mapEngine = new MapEngine();
    
    // Make moveCharacter available globally
    window.moveCharacter = function(direction) {
        mapEngine.moveCharacter(direction);
    };
    
    // Add click handlers to location markers
    const locationMarkers = document.querySelectorAll('.location-marker');
    locationMarkers.forEach(marker => {
        marker.addEventListener('click', function() {
            const gameId = this.dataset.gameId;
            if (gameId && typeof studentId !== 'undefined') {
                window.location.href = `/yachayplay/estudiante/${studentId}/juego/${gameId}`;
            }
        });
    });
    
    // Add keyboard controls
    document.addEventListener('keydown', function(e) {
        if (e.key === 'ArrowLeft') {
            mapEngine.moveCharacter('left');
        } else if (e.key === 'ArrowRight') {
            mapEngine.moveCharacter('right');
        }
    });
});
