import './bootstrap';
import Alpine from 'alpinejs';
import AOS from 'aos';

// Initialize Alpine.js
window.Alpine = Alpine;
Alpine.start();

// Initialize AOS (Animate On Scroll)
AOS.init({
    duration: 600,
    easing: 'ease-out-cubic',
    once: true,
    offset: 50
});

// Global JavaScript utilities
window.citizenJournalism = {
    // Toast notification system
    showToast: function(message, type = 'success', duration = 5000) {
        const toast = document.createElement('div');
        toast.className = `toast toast-${type} transform translate-x-full`;
        
        const icon = {
            success: 'fas fa-check-circle',
            error: 'fas fa-exclamation-circle',
            warning: 'fas fa-exclamation-triangle',
            info: 'fas fa-info-circle'
        };
        
        toast.innerHTML = `
            <div class="flex items-center space-x-3">
                <i class="${icon[type] || icon.info} text-lg"></i>
                <span class="font-medium">${message}</span>
                <button onclick="this.parentElement.parentElement.remove()" class="ml-4 text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `;
        
        const container = document.getElementById('toast-container') || this.createToastContainer();
        container.appendChild(toast);
        
        // Animate in
        setTimeout(() => toast.classList.remove('translate-x-full'), 100);
        
        // Auto remove
        setTimeout(() => {
            toast.classList.add('translate-x-full');
            setTimeout(() => toast.remove(), 300);
        }, duration);
    },
    
    createToastContainer: function() {
        const container = document.createElement('div');
        container.id = 'toast-container';
        container.className = 'fixed top-4 right-4 z-50 space-y-2';
        document.body.appendChild(container);
        return container;
    },
    
    // Loading state manager
    setLoading: function(element, loading = true) {
        if (loading) {
            element.classList.add('loading');
            const originalText = element.innerHTML;
            element.dataset.originalText = originalText;
            element.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Loading...';
            element.disabled = true;
        } else {
            element.classList.remove('loading');
            element.innerHTML = element.dataset.originalText || element.innerHTML;
            element.disabled = false;
        }
    },
    
    // Confirmation dialog
    confirm: function(message, callback) {
        if (window.confirm(message)) {
            callback();
        }
    },
    
    // File size formatter
    formatFileSize: function(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    },
    
    // Copy to clipboard
    copyToClipboard: function(text) {
        navigator.clipboard.writeText(text).then(() => {
            this.showToast('Copied to clipboard!', 'success', 2000);
        });
    },
    
    // AJAX helper
    ajax: function(url, options = {}) {
        const defaultOptions = {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content
            }
        };
        
        return fetch(url, { ...defaultOptions, ...options })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            });
    }
};

// Global event listeners
document.addEventListener('DOMContentLoaded', function() {
    // Auto-hide alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 300);
        }, 5000);
    });
    
    // Initialize tooltips (if using a tooltip library)
    const tooltips = document.querySelectorAll('[data-tooltip]');
    tooltips.forEach(tooltip => {
        // Initialize tooltip library here
    });
    
    // Form validation feedback
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn && !submitBtn.disabled) {
                citizenJournalism.setLoading(submitBtn, true);
            }
        });
    });
});

// Show Laravel flash messages as toasts
document.addEventListener('DOMContentLoaded', function() {
    @if(session('success'))
        citizenJournalism.showToast('{{ session('success') }}', 'success');
    @endif
    
    @if(session('error'))
        citizenJournalism.showToast('{{ session('error') }}', 'error');
    @endif
    
    @if(session('warning'))
        citizenJournalism.showToast('{{ session('warning') }}', 'warning');
    @endif
    
    @if(session('info'))
        citizenJournalism.showToast('{{ session('info') }}', 'info');
    @endif
});
