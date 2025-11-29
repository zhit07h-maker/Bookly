/**
 * Navigation Management for Admin Dashboard
 * Handles sidebar navigation and section switching
 */

class NavigationManager {
    constructor() {
        this.currentSection = 'user-section';
        this.init();
    }

    init() {
        this.setupEventListeners();
        this.showSection(this.currentSection);
    }

    setupEventListeners() {
        // Add click event listeners to sidebar links
        const sidebarLinks = document.querySelectorAll('.sidebar a[onclick]');
        sidebarLinks.forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const sectionId = this.extractSectionId(link.getAttribute('onclick'));
                if (sectionId) {
                    this.showSection(sectionId);
                }
            });
        });
    }

    extractSectionId(onclickValue) {
        // Extract section ID from onclick attribute
        const match = onclickValue.match(/showSection\('([^']+)'\)/);
        return match ? match[1] : null;
    }

    showSection(sectionId) {
        // Hide all sections
        const sections = ['user-section', 'product-section'];
        sections.forEach(id => {
            const element = document.getElementById(id);
            if (element) {
                element.classList.add('hidden');
            }
        });

        // Show target section
        const targetSection = document.getElementById(sectionId);
        if (targetSection) {
            targetSection.classList.remove('hidden');
            targetSection.classList.add('fade-in');
            this.currentSection = sectionId;
        }

        // Update active sidebar link
        this.updateActiveSidebarLink(sectionId);
    }

    updateActiveSidebarLink(sectionId) {
        // Remove active class from all sidebar links
        const sidebarLinks = document.querySelectorAll('.sidebar a');
        sidebarLinks.forEach(link => {
            link.classList.remove('active');
        });

        // Add active class to current link
        const activeLink = document.querySelector(`.sidebar a[onclick*="${sectionId}"]`);
        if (activeLink) {
            activeLink.classList.add('active');
        }
    }

    getCurrentSection() {
        return this.currentSection;
    }
}

// Global function for backward compatibility
function showSection(sectionId) {
    if (window.navigationManager) {
        window.navigationManager.showSection(sectionId);
    }
}

// Initialize navigation when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    window.navigationManager = new NavigationManager();
});
