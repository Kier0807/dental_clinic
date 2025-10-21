/**
 * Dental Clinic Management System - JavaScript
 */

// Global application object
const DentalClinic = {
    // Configuration
    config: {
        apiUrl: '/api',
        csrfToken: document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
        userId: null,
        userRole: null
    },

    // Initialize application
    init: function() {
        this.setupEventListeners();
        this.setupAjax();
        this.initializeComponents();
        this.setupTooltips();
        this.setupModals();
    },

    // Setup global event listeners
    setupEventListeners: function() {
        // Mobile sidebar toggle
        document.addEventListener('click', function(e) {
            if (e.target.matches('.sidebar-toggle')) {
                document.querySelector('.sidebar').classList.toggle('show');
            }
        });

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(e) {
            const sidebar = document.querySelector('.sidebar');
            const toggle = document.querySelector('.sidebar-toggle');
            
            if (window.innerWidth <= 768 && sidebar && !sidebar.contains(e.target) && !toggle?.contains(e.target)) {
                sidebar.classList.remove('show');
            }
        });

        // Auto-hide alerts
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                if (!alert.classList.contains('alert-permanent')) {
                    alert.style.transition = 'opacity 0.5s ease';
                    alert.style.opacity = '0';
                    setTimeout(function() {
                        alert.remove();
                    }, 500);
                }
            });
        }, 5000);

        // Form validation
        document.addEventListener('submit', function(e) {
            if (e.target.classList.contains('needs-validation')) {
                if (!e.target.checkValidity()) {
                    e.preventDefault();
                    e.stopPropagation();
                }
                e.target.classList.add('was-validated');
            }
        });
    },

    // Setup AJAX defaults
    setupAjax: function() {
        // Add CSRF token to all AJAX requests
        const originalFetch = window.fetch;
        window.fetch = function(url, options = {}) {
            if (DentalClinic.config.csrfToken) {
                options.headers = options.headers || {};
                options.headers['X-CSRF-TOKEN'] = DentalClinic.config.csrfToken;
            }
            return originalFetch(url, options);
        };
    },

    // Initialize components
    initializeComponents: function() {
        this.initializeCharts();
        this.initializeDataTables();
        this.initializeDatePickers();
        this.initializeSelect2();
    },

    // Setup tooltips
    setupTooltips: function() {
        if (typeof bootstrap !== 'undefined') {
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        }
    },

    // Setup modals
    setupModals: function() {
        // Confirmation modals
        document.addEventListener('click', function(e) {
            if (e.target.matches('[data-confirm]')) {
                e.preventDefault();
                const message = e.target.getAttribute('data-confirm');
                if (confirm(message)) {
                    if (e.target.tagName === 'A') {
                        window.location.href = e.target.href;
                    } else if (e.target.tagName === 'BUTTON' && e.target.form) {
                        e.target.form.submit();
                    }
                }
            }
        });
    },

    // Initialize charts
    initializeCharts: function() {
        // This will be called for specific chart implementations
    },

    // Initialize DataTables
    initializeDataTables: function() {
        if (typeof $ !== 'undefined' && $.fn.DataTable) {
            $('.data-table').DataTable({
                responsive: true,
                pageLength: 25,
                order: [[0, 'desc']],
                language: {
                    search: "Search:",
                    lengthMenu: "Show _MENU_ entries",
                    info: "Showing _START_ to _END_ of _TOTAL_ entries",
                    paginate: {
                        first: "First",
                        last: "Last",
                        next: "Next",
                        previous: "Previous"
                    }
                }
            });
        }
    },

    // Initialize date pickers
    initializeDatePickers: function() {
        const dateInputs = document.querySelectorAll('input[type="date"]');
        dateInputs.forEach(function(input) {
            if (!input.value && input.hasAttribute('data-default-today')) {
                input.value = new Date().toISOString().split('T')[0];
            }
        });
    },

    // Initialize Select2
    initializeSelect2: function() {
        if (typeof $ !== 'undefined' && $.fn.select2) {
            $('.select2').select2({
                theme: 'bootstrap-5',
                width: '100%'
            });
        }
    },

    // Utility functions
    utils: {
        // Format currency
        formatCurrency: function(amount, currency = 'USD') {
            return new Intl.NumberFormat('en-US', {
                style: 'currency',
                currency: currency
            }).format(amount);
        },

        // Format date
        formatDate: function(date, options = {}) {
            const defaultOptions = {
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            };
            return new Date(date).toLocaleDateString('en-US', {...defaultOptions, ...options});
        },

        // Format time
        formatTime: function(time) {
            return new Date('2000-01-01 ' + time).toLocaleTimeString('en-US', {
                hour: 'numeric',
                minute: '2-digit',
                hour12: true
            });
        },

        // Show loading spinner
        showLoading: function(element) {
            if (typeof element === 'string') {
                element = document.querySelector(element);
            }
            if (element) {
                element.innerHTML = '<div class="spinner"></div>';
            }
        },

        // Hide loading spinner
        hideLoading: function(element) {
            if (typeof element === 'string') {
                element = document.querySelector(element);
            }
            if (element) {
                const spinner = element.querySelector('.spinner');
                if (spinner) {
                    spinner.remove();
                }
            }
        },

        // Show toast notification
        showToast: function(message, type = 'info') {
            const toast = document.createElement('div');
            toast.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
            toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
            toast.innerHTML = `
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            
            document.body.appendChild(toast);
            
            // Auto remove after 5 seconds
            setTimeout(function() {
                if (toast.parentNode) {
                    toast.remove();
                }
            }, 5000);
        },

        // Debounce function
        debounce: function(func, wait, immediate) {
            let timeout;
            return function executedFunction() {
                const context = this;
                const args = arguments;
                const later = function() {
                    timeout = null;
                    if (!immediate) func.apply(context, args);
                };
                const callNow = immediate && !timeout;
                clearTimeout(timeout);
                timeout = setTimeout(later, wait);
                if (callNow) func.apply(context, args);
            };
        },

        // Throttle function
        throttle: function(func, limit) {
            let inThrottle;
            return function() {
                const args = arguments;
                const context = this;
                if (!inThrottle) {
                    func.apply(context, args);
                    inThrottle = true;
                    setTimeout(() => inThrottle = false, limit);
                }
            };
        }
    },

    // API helper functions
    api: {
        // Generic GET request
        get: function(endpoint, params = {}) {
            const url = new URL(DentalClinic.config.apiUrl + endpoint, window.location.origin);
            Object.keys(params).forEach(key => url.searchParams.append(key, params[key]));
            
            return fetch(url, {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            }).then(response => response.json());
        },

        // Generic POST request
        post: function(endpoint, data = {}) {
            return fetch(DentalClinic.config.apiUrl + endpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify(data)
            }).then(response => response.json());
        },

        // Generic PUT request
        put: function(endpoint, data = {}) {
            return fetch(DentalClinic.config.apiUrl + endpoint, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify(data)
            }).then(response => response.json());
        },

        // Generic DELETE request
        delete: function(endpoint) {
            return fetch(DentalClinic.config.apiUrl + endpoint, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            }).then(response => response.json());
        }
    },

    // Dashboard specific functions
    dashboard: {
        // Load dashboard data
        loadData: function(type) {
            DentalClinic.utils.showLoading('#dashboard-content');
            
            return DentalClinic.api.get('/dashboard/data', { type: type })
                .then(data => {
                    DentalClinic.utils.hideLoading('#dashboard-content');
                    return data;
                })
                .catch(error => {
                    DentalClinic.utils.hideLoading('#dashboard-content');
                    DentalClinic.utils.showToast('Error loading dashboard data', 'danger');
                    console.error('Dashboard data error:', error);
                });
        },

        // Refresh dashboard
        refresh: function() {
            location.reload();
        }
    },

    // Appointment specific functions
    appointments: {
        // Book appointment
        book: function(data) {
            return DentalClinic.api.post('/appointments', data);
        },

        // Cancel appointment
        cancel: function(id, reason = null) {
            return DentalClinic.api.put(`/appointments/${id}/cancel`, { reason: reason });
        },

        // Update appointment status
        updateStatus: function(id, status) {
            return DentalClinic.api.put(`/appointments/${id}/status`, { status: status });
        },

        // Get available slots
        getAvailableSlots: function(doctorId, date) {
            return DentalClinic.api.get('/appointments/available-slots', {
                doctor_id: doctorId,
                date: date
            });
        }
    },

    // Patient specific functions
    patients: {
        // Search patients
        search: function(query) {
            return DentalClinic.api.get('/patients/search', { q: query });
        },

        // Get patient details
        getDetails: function(id) {
            return DentalClinic.api.get(`/patients/${id}`);
        }
    },

    // Form helpers
    forms: {
        // Serialize form data
        serialize: function(form) {
            const formData = new FormData(form);
            const data = {};
            for (let [key, value] of formData.entries()) {
                data[key] = value;
            }
            return data;
        },

        // Validate form
        validate: function(form) {
            return form.checkValidity();
        },

        // Reset form
        reset: function(form) {
            form.reset();
            form.classList.remove('was-validated');
        }
    }
};

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    DentalClinic.init();
});

// Export for global use
window.DentalClinic = DentalClinic;