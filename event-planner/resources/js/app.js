import axios from 'axios';

// Initialize CSRF token for axios
if (document.head.querySelector('meta[name="csrf-token"]')) {
    axios.defaults.headers.common['X-CSRF-TOKEN'] = document.head.querySelector('meta[name="csrf-token"]').getAttribute('content');
}

// Example: enable tooltips or any small behavior
document.addEventListener('DOMContentLoaded', () => {
  console.log('Vite + Tailwind v4 ready')
})

class ModalManager {
    constructor() {
        this.modals = new Map();
        this.activeModal = null;
        this.focusableSelector = [
            'a[href]',
            'button:not([disabled])',
            'textarea:not([disabled])',
            'input:not([type="hidden"]):not([disabled])',
            'select:not([disabled])',
            '[tabindex]:not([tabindex="-1"])'
        ].join(',');
    }

    mount() {
        this.registerExistingModals();
        document.addEventListener('click', (event) => this.handleDocumentClick(event));
        document.addEventListener('keydown', (event) => this.handleKeydown(event));
        document.addEventListener('open-modal', (event) => this.show(event.detail));
        document.addEventListener('close-modal', (event) => this.hide(event.detail));
    }

    registerExistingModals() {
        document.querySelectorAll('[data-modal-wrapper]').forEach((modal) => this.registerModal(modal));
    }

    registerModal(modal) {
        const name = modal.dataset.modalName;
        if (!name) return;
        this.modals.set(name, modal);
        modal.setAttribute('aria-hidden', modal.classList.contains('hidden') ? 'true' : 'false');

        const backdrop = modal.querySelector('[data-modal-backdrop]');
        if (backdrop) {
            backdrop.addEventListener('click', () => this.hide(name));
        }

        modal.querySelectorAll('[data-close-modal]').forEach((closeBtn) => {
            closeBtn.addEventListener('click', (event) => {
                event.preventDefault();
                const target = closeBtn.getAttribute('data-close-modal') || name;
                this.hide(target);
            });
        });

        if (!modal.classList.contains('hidden')) {
            this.activeModal = modal;
            this.lockScroll();
            this.focusFirstElement(modal);
        }
    }

    handleDocumentClick(event) {
        const openTrigger = event.target.closest('[data-open-modal]');
        if (openTrigger) {
            event.preventDefault();
            const modalName = openTrigger.getAttribute('data-open-modal');
            this.show(modalName);
            return;
        }

        const closeTrigger = event.target.closest('[data-close-modal]');
        if (closeTrigger) {
            event.preventDefault();
            const targetName = closeTrigger.getAttribute('data-close-modal');
            this.hide(targetName);
        }
    }

    handleKeydown(event) {
        if (!this.activeModal) {
            return;
        }

        if (event.key === 'Escape') {
            event.preventDefault();
            this.hide(this.activeModal.dataset.modalName);
            return;
        }

        if (event.key === 'Tab' && this.activeModal.dataset.modalFocusable === 'true') {
            this.maintainFocus(event);
        }
    }

    show(name) {
        if (!name) return;
        const modal = this.modals.get(name);
        if (!modal) return;

        if (this.activeModal && this.activeModal !== modal) {
            this.hide(this.activeModal.dataset.modalName);
        }

        modal.classList.remove('hidden');
        modal.setAttribute('aria-hidden', 'false');
        this.activeModal = modal;
        this.lockScroll();
        this.focusFirstElement(modal);
    }

    hide(name) {
        const modal = name ? this.modals.get(name) : this.activeModal;
        if (!modal) return;

        modal.classList.add('hidden');
        modal.setAttribute('aria-hidden', 'true');

        if (this.activeModal === modal) {
            this.activeModal = null;
        }

        if (!this.hasVisibleModal()) {
            this.unlockScroll();
        }
    }

    hasVisibleModal() {
        for (const modal of this.modals.values()) {
            if (!modal.classList.contains('hidden')) {
                return true;
            }
        }
        return false;
    }

    lockScroll() {
        document.body.classList.add('overflow-hidden');
    }

    unlockScroll() {
        document.body.classList.remove('overflow-hidden');
    }

    focusFirstElement(modal) {
        if (modal.dataset.modalFocusable !== 'true') {
            return;
        }
        const focusable = this.getFocusableElements(modal);
        if (focusable.length) {
            setTimeout(() => focusable[0].focus(), 10);
        }
    }

    maintainFocus(event) {
        const focusable = this.getFocusableElements(this.activeModal);
        if (!focusable.length) {
            return;
        }

        const first = focusable[0];
        const last = focusable[focusable.length - 1];

        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault();
            last.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
            event.preventDefault();
            first.focus();
        }
    }

    getFocusableElements(modal) {
        return Array.from(modal.querySelectorAll(this.focusableSelector)).filter((element) => {
            return !element.hasAttribute('disabled') && this.isVisible(element);
        });
    }

    isVisible(element) {
        return !!(element.offsetWidth || element.offsetHeight || element.getClientRects().length);
    }
}

// Global event planner application
class EventPlannerApp {
    constructor() {
        this.currentDropdown = null;
        this.init();
        this.initEventListeners();
        this.initTooltips();
    }

    init() {
        // Initialize theme
        this.applyTheme();
        
        // Initialize loading states
        this.initLoadingStates();
        
        // Initialize form submissions
        this.initFormSubmissions();
        
        // Initialize dynamic components
        this.initDynamicComponents();

        // UI helpers that replace Alpine interactions
        this.initDropdowns();
        this.initMobileNav();
        this.initAutoDismissMessages();
    }

    initEventListeners() {
        // Theme toggle
        document.addEventListener('click', (e) => {
            if (e.target.closest('#theme-toggle')) {
                e.preventDefault();
                this.toggleTheme();
            }
        });

        // Notification dropdown
        document.addEventListener('click', (e) => {
            const notificationToggle = document.getElementById('notification-toggle');
            const notificationDropdown = document.getElementById('notification-dropdown');
            
            if (notificationToggle && notificationDropdown) {
                if (e.target.closest('#notification-toggle')) {
                    e.stopPropagation();
                    notificationDropdown.classList.toggle('hidden');
                } else if (!notificationDropdown.contains(e.target) && !notificationToggle.contains(e.target)) {
                    notificationDropdown.classList.add('hidden');
                }
            }
        });

        // Sidebar toggle
        document.addEventListener('click', (e) => {
            const toggleBtn = document.getElementById('toggleSidebar');
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');

            if (toggleBtn && sidebar && e.target.closest('#toggleSidebar')) {
                // Toggle translate classes
                sidebar.classList.toggle('-translate-x-full');
                sidebar.classList.toggle('translate-x-0');

                // Toggle overlay visibility on small screens
                if (overlay) {
                    overlay.classList.toggle('hidden');
                    overlay.classList.toggle('block');
                }

                // Update aria-expanded for assistive tech
                const expanded = toggleBtn.getAttribute('aria-expanded') === 'true';
                toggleBtn.setAttribute('aria-expanded', (!expanded).toString());
            }
        });

        // Close sidebar when overlay is clicked (mobile)
        document.addEventListener('click', (e) => {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            const toggleBtn = document.getElementById('toggleSidebar');

            if (overlay && e.target === overlay) {
                sidebar.classList.add('-translate-x-full');
                sidebar.classList.remove('translate-x-0');
                overlay.classList.add('hidden');
                overlay.classList.remove('block');
                if (toggleBtn) toggleBtn.setAttribute('aria-expanded', 'false');
            }
        });

        // Collapsible menu functionality
        document.addEventListener('click', (e) => {
            const collapseToggle = e.target.closest('[data-toggle="collapse"]');
            if (collapseToggle) {
                e.preventDefault();
                const targetId = collapseToggle.getAttribute('data-target');
                const target = document.getElementById(targetId);
                if (!target) return;
                
                target.classList.toggle('hidden');
                const chev = collapseToggle.querySelector('.chev');
                if (chev) {
                    chev.classList.toggle('bi-chevron-down');
                    chev.classList.toggle('bi-chevron-up');
                }
            }
        });

        // Search functionality
        document.addEventListener('input', (e) => {
            if (e.target.matches('input[type="search"]')) {
                this.handleSearch(e.target.value);
            }
        });

        // Form validation
        document.addEventListener('submit', (e) => {
            const form = e.target.closest('form');
            if (form && !form.classList.contains('no-validation')) {
                if (!this.validateForm(form)) {
                    e.preventDefault();
                }
            }
        });
    }

    initTooltips() {
        // Initialize tooltips
        document.addEventListener('mouseover', (e) => {
            const tooltipTrigger = e.target.closest('[data-tooltip]');
            if (tooltipTrigger) {
                this.showTooltip(tooltipTrigger);
            }
        });

        document.addEventListener('mouseout', (e) => {
            const tooltipTrigger = e.target.closest('[data-tooltip]');
            if (tooltipTrigger) {
                this.hideTooltip();
            }
        });
    }

    initLoadingStates() {
        // Add loading states to buttons on form submit (not on click)
        document.addEventListener('submit', (e) => {
            const form = e.target;
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn && !form.hasAttribute('data-ajax')) {
                // Only show loading for non-AJAX forms
                this.showLoading(submitBtn);
            }
        });
    }

    initFormSubmissions() {
        // Handle AJAX form submissions
        document.addEventListener('submit', (e) => {
            const form = e.target.closest('[data-ajax]');
            if (form) {
                e.preventDefault();
                this.submitFormAjax(form);
            }
        });
    }

    initDynamicComponents() {
        // Initialize dynamic components like date pickers, etc.
        this.initDatePickers();
        this.initTimePickers();
        this.initSelect2();
    }

    initDropdowns() {
        document.addEventListener('click', (event) => {
            const toggle = event.target.closest('[data-dropdown-toggle]');
            if (toggle) {
                event.preventDefault();
                const wrapper = toggle.closest('[data-dropdown]');
                if (!wrapper) return;
                this.toggleDropdown(wrapper);
                return;
            }

            const interactive = event.target.closest('[data-dropdown-panel] a, [data-dropdown-panel] button, [data-dropdown-close]');
            if (interactive) {
                const wrapper = interactive.closest('[data-dropdown]');
                if (wrapper) {
                    this.closeDropdown(wrapper);
                }
                return;
            }

            if (this.currentDropdown && !event.target.closest('[data-dropdown]')) {
                this.closeDropdown(this.currentDropdown);
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && this.currentDropdown) {
                this.closeDropdown(this.currentDropdown);
            }
        });
    }

    toggleDropdown(wrapper) {
        if (!wrapper) return;
        if (wrapper.classList.contains('dropdown-open')) {
            this.closeDropdown(wrapper);
            return;
        }

        if (this.currentDropdown && this.currentDropdown !== wrapper) {
            this.closeDropdown(this.currentDropdown);
        }

        this.openDropdown(wrapper);
    }

    openDropdown(wrapper) {
        const panel = wrapper.querySelector('[data-dropdown-panel]');
        const toggle = wrapper.querySelector('[data-dropdown-toggle]');
        if (!panel) return;
        panel.classList.remove('hidden');
        panel.setAttribute('aria-hidden', 'false');
        toggle?.setAttribute('aria-expanded', 'true');
        wrapper.classList.add('dropdown-open');
        this.currentDropdown = wrapper;
    }

    closeDropdown(wrapper) {
        const panel = wrapper.querySelector('[data-dropdown-panel]');
        const toggle = wrapper.querySelector('[data-dropdown-toggle]');
        if (!panel) return;
        panel.classList.add('hidden');
        panel.setAttribute('aria-hidden', 'true');
        toggle?.setAttribute('aria-expanded', 'false');
        wrapper.classList.remove('dropdown-open');
        if (this.currentDropdown === wrapper) {
            this.currentDropdown = null;
        }
    }

    initMobileNav() {
        const nav = document.querySelector('[data-mobile-nav]');
        if (!nav) return;
        const toggle = nav.querySelector('[data-mobile-nav-toggle]');
        const panel = nav.querySelector('[data-mobile-nav-panel]');
        if (!toggle || !panel) return;
        const openIcon = toggle.querySelector('[data-mobile-nav-icon="open"]');
        const closedIcon = toggle.querySelector('[data-mobile-nav-icon="closed"]');

        const setState = (isOpen) => {
            panel.classList.toggle('hidden', !isOpen);
            toggle.setAttribute('aria-expanded', isOpen.toString());
            openIcon?.classList.toggle('hidden', !isOpen);
            closedIcon?.classList.toggle('hidden', isOpen);
        };

        setState(false);

        toggle.addEventListener('click', () => {
            const isOpen = panel.classList.contains('hidden');
            setState(isOpen);
        });
    }

    initAutoDismissMessages() {
        document.querySelectorAll('[data-auto-dismiss]').forEach((element) => {
            const delay = parseInt(element.dataset.autoDismiss, 10) || 2000;
            const originalTransition = element.style.transition;
            if (!originalTransition) {
                element.style.transition = 'opacity 300ms ease';
            }
            element.style.opacity = '1';
            setTimeout(() => {
                element.style.opacity = '0';
                element.style.pointerEvents = 'none';
                setTimeout(() => element.remove(), 320);
            }, delay);
        });
    }

    initDatePickers() {
        // Initialize date pickers
        const dateInputs = document.querySelectorAll('input[type="date"]');
        dateInputs.forEach(input => {
            input.addEventListener('change', (e) => {
                this.validateDateInput(e.target);
            });
        });
    }

    initTimePickers() {
        // Initialize time pickers
        const timeInputs = document.querySelectorAll('input[type="time"]');
        timeInputs.forEach(input => {
            input.addEventListener('change', (e) => {
                this.validateTimeInput(e.target);
            });
        });
    }

    initSelect2() {
        // Initialize enhanced select elements
        const selects = document.querySelectorAll('select[data-enhanced]');
        selects.forEach(select => {
            this.enhanceSelect(select);
        });
    }

    toggleTheme() {
        const isDarkMode = document.documentElement.classList.toggle('dark');
        localStorage.setItem('theme', isDarkMode ? 'dark' : 'light');
        this.setThemeToggleIcon(isDarkMode);
    }

    applyTheme() {
        let useDark = false;
        try {
            useDark = localStorage.getItem('theme') === 'dark';
        } catch (e) {
            // ignore (private mode)
        }

        if (useDark) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }

        this.setThemeToggleIcon(useDark);
    }

    setThemeToggleIcon(isDarkMode) {
        const themeToggle = document.getElementById('theme-toggle');
        if (!themeToggle) return;
        const icon = themeToggle.querySelector('.bi');
        if (!icon) return;
        icon.classList.toggle('bi-sun-fill', isDarkMode);
        icon.classList.toggle('bi-moon-fill', !isDarkMode);
    }

    showTooltip(element) {
        const tooltipText = element.getAttribute('data-tooltip');
        let tooltip = document.getElementById('global-tooltip');
        
        if (!tooltip) {
            tooltip = document.createElement('div');
            tooltip.id = 'global-tooltip';
            tooltip.className = 'fixed z-50 px-3 py-2 text-sm text-white bg-gray-900 rounded shadow-lg';
            document.body.appendChild(tooltip);
        }
        
        tooltip.textContent = tooltipText;
        
        const rect = element.getBoundingClientRect();
        tooltip.style.left = rect.left + 'px';
        tooltip.style.top = rect.top - tooltip.offsetHeight - 8 + 'px';
        tooltip.style.display = 'block';
    }

    hideTooltip() {
        const tooltip = document.getElementById('global-tooltip');
        if (tooltip) {
            tooltip.style.display = 'none';
        }
    }

    openModal(modalId) {
        const modal = document.getElementById(modalId);
        if (!modal) {
            return;
        }

        const modalName = modal.dataset.modalName;
        if (modalName && window.modalManager) {
            window.modalManager.show(modalName);
            return;
        }

        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    closeModal() {
        if (window.modalManager) {
            window.modalManager.hide();
            return;
        }

        const modals = document.querySelectorAll('[id*="modal"]');
        modals.forEach(modal => {
            modal.classList.add('hidden');
        });
        document.body.classList.remove('overflow-hidden');
    }

    showLoading(button) {
        const originalText = button.innerHTML;
        button.innerHTML = '<span class="flex items-center"><span class="animate-spin mr-2">⏳</span> Loading...</span>';
        button.disabled = true;
        
        // Reset after 3 seconds or when form submission completes
        setTimeout(() => {
            button.innerHTML = originalText;
            button.disabled = false;
        }, 3000);
    }

    validateForm(form) {
        let isValid = true;
        const requiredFields = form.querySelectorAll('[required]');
        
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                this.showFieldError(field, 'This field is required');
                isValid = false;
            } else {
                this.clearFieldError(field);
            }
        });
        
        return isValid;
    }

    showFieldError(field, message) {
        field.classList.add('border-red-500');
        let errorElement = field.parentNode.querySelector('.error-message');
        
        if (!errorElement) {
            errorElement = document.createElement('div');
            errorElement.className = 'error-message text-red-500 text-sm mt-1';
            field.parentNode.appendChild(errorElement);
        }
        
        errorElement.textContent = message;
    }

    clearFieldError(field) {
        field.classList.remove('border-red-500');
        const errorElement = field.parentNode.querySelector('.error-message');
        if (errorElement) {
            errorElement.remove();
        }
    }

    validateDateInput(input) {
        const date = new Date(input.value);
        const today = new Date();
        
        if (date < today) {
            this.showFieldError(input, 'Date cannot be in the past');
        } else {
            this.clearFieldError(input);
        }
    }

    validateTimeInput(input) {
        // Basic time validation
        const timeRegex = /^([01]?[0-9]|2[0-3]):[0-5][0-9]$/;
        if (!timeRegex.test(input.value)) {
            this.showFieldError(input, 'Invalid time format');
        } else {
            this.clearFieldError(input);
        }
    }

    enhanceSelect(select) {
        // Create enhanced select dropdown
        const wrapper = document.createElement('div');
        wrapper.className = 'relative';
        
        const selectBox = document.createElement('div');
        selectBox.className = 'select-box bg-white dark:bg-gray-800 border rounded px-3 py-2 cursor-pointer flex justify-between items-center';
        
        const selectedText = document.createElement('span');
        selectedText.textContent = select.options[select.selectedIndex].text;
        
        const arrow = document.createElement('span');
        arrow.innerHTML = '▼';
        
        selectBox.appendChild(selectedText);
        selectBox.appendChild(arrow);
        wrapper.appendChild(selectBox);
        
        select.parentNode.insertBefore(wrapper, select);
        select.style.display = 'none';
        
        // Create dropdown options
        const dropdown = document.createElement('div');
        dropdown.className = 'dropdown absolute left-0 w-full bg-white dark:bg-gray-800 border rounded mt-1 hidden z-10';
        
        for (let i = 0; i < select.options.length; i++) {
            const option = document.createElement('div');
            option.className = 'option px-3 py-2 cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-700';
            option.textContent = select.options[i].text;
            option.dataset.value = select.options[i].value;
            
            option.addEventListener('click', () => {
                select.value = select.options[i].value;
                selectedText.textContent = select.options[i].text;
                dropdown.classList.add('hidden');
                
                // Trigger change event
                select.dispatchEvent(new Event('change'));
            });
            
            dropdown.appendChild(option);
        }
        
        wrapper.appendChild(dropdown);
        
        // Toggle dropdown
        selectBox.addEventListener('click', () => {
            dropdown.classList.toggle('hidden');
        });
    }

    handleSearch(query) {
        // Debounce search to avoid too many requests
        clearTimeout(this.searchTimeout);
        this.searchTimeout = setTimeout(() => {
            if (query.length > 2) {
                this.performSearch(query);
            }
        }, 300);
    }

    performSearch(query) {
        // Implement search functionality
        console.log('Searching for:', query);
        // In a real implementation, you would make an API call here
    }

    async submitFormAjax(form) {
        const formData = new FormData(form);
        const action = form.getAttribute('action');
        const method = form.getAttribute('method') || 'POST';
        
        try {
            const response = await axios({
                method: method,
                url: action,
                data: formData,
                headers: {
                    'Content-Type': 'multipart/form-data'
                }
            });
            
            this.handleFormSuccess(response, form);
        } catch (error) {
            this.handleFormError(error, form);
        }
    }

    handleFormSuccess(response, form) {
        // Show success message
        this.showMessage('Success!', 'success');
        
        // Reset form if needed
        if (form.getAttribute('data-reset') !== 'false') {
            form.reset();
        }
        
        // Close modal if form is in a modal
        if (form.closest('[data-modal-wrapper]') || form.closest('[id*="modal"]')) {
            this.closeModal();
        }
        
        // Refresh page or update content as needed
        if (form.getAttribute('data-refresh') === 'true') {
            location.reload();
        }
    }

    handleFormError(error, form) {
        // Show error message
        this.showMessage('An error occurred. Please try again.', 'error');
        
        // Display field-specific errors if available
        if (error.response && error.response.data.errors) {
            Object.keys(error.response.data.errors).forEach(field => {
                const fieldElement = form.querySelector(`[name="${field}"]`);
                if (fieldElement) {
                    this.showFieldError(fieldElement, error.response.data.errors[field][0]);
                }
            });
        }
    }

    showMessage(message, type = 'info') {
        // Create and show a notification message
        const notification = document.createElement('div');
        notification.className = `notification fixed top-4 right-4 px-4 py-3 rounded shadow-lg z-50 ${
            type === 'success' ? 'bg-green-500 text-white' : 
            type === 'error' ? 'bg-red-500 text-white' : 
            'bg-blue-500 text-white'
        }`;
        notification.textContent = message;
        
        document.body.appendChild(notification);
        
        // Remove after 3 seconds
        setTimeout(() => {
            notification.remove();
        }, 3000);
    }
}

// Initialize the app when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    window.modalManager = new ModalManager();
    window.modalManager.mount();

    window.eventPlannerApp = new EventPlannerApp();
    
    // Initialize responsive sparklines with Chart.js
    import('chart.js/auto').then((ChartModule) => {
        const Chart = ChartModule.default;
        
        document.querySelectorAll('canvas.sparkline').forEach((canvas) => {
            try {
                const values = JSON.parse(canvas.dataset.values || '[]');
                const ctx = canvas.getContext('2d');
                const color = canvas.dataset.color || '#60a5fa';
                
                function hexToRgba(hex, alpha) {
                    let c = hex.replace('#', '');
                    if (c.length === 3) c = c.split('').map(ch => ch + ch).join('');
                    const bigint = parseInt(c, 16);
                    const r = (bigint >> 16) & 255;
                    const g = (bigint >> 8) & 255;
                    const b = bigint & 255;
                    return `rgba(${r}, ${g}, ${b}, ${alpha})`;
                }
                
                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: values.map((_, i) => i + 1),
                        datasets: [{
                            data: values,
                            borderColor: color,
                            backgroundColor: hexToRgba(color, 0.12),
                            tension: 0.4,
                            fill: true,
                            pointRadius: 0,
                            borderWidth: 2
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        animation: { duration: 750, easing: 'easeInOutQuart' },
                        plugins: { legend: { display: false }, tooltip: { enabled: false } },
                        elements: { line: { borderCapStyle: 'round' } },
                        scales: { x: { display: false }, y: { display: false } }
                    }
                });
            } catch (e) {
                console.error('Sparkline init error:', e);
            }
        });
    }).catch(err => console.error('Failed to load Chart.js:', err));
});

// Export for use in other modules if needed
export default EventPlannerApp;