import './bootstrap';
import 'bootstrap/dist/js/bootstrap.bundle.min.js';

import Alpine from 'alpinejs';

// SBHQ Admin Database Alpine.js Component
window.sbhqApp = function() {
    return {
        sidebarOpen: true,

        init() {
            // Load sidebar state from localStorage on page load
            const savedState = localStorage.getItem('sbhq_sidebar_open');
            if (savedState !== null) {
                this.sidebarOpen = JSON.parse(savedState);
            }

            // Watch for sidebar changes and save to localStorage
            this.$watch('sidebarOpen', (value) => {
                localStorage.setItem('sbhq_sidebar_open', JSON.stringify(value));
            });

            console.log('SBHQ Admin Database loaded successfully');
        },

        toggleSidebar() {
            this.sidebarOpen = !this.sidebarOpen;
        }
    }
}

window.Alpine = Alpine;

Alpine.start();
