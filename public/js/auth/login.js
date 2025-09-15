/**
 * Login Page JavaScript
 * Handles user login form submission with FetchModule
 */

// Import FetchModule
import fetchModule from '../modules/FetchModule.js';

class LoginForm {
    constructor() {
        this.form = document.querySelector('form');
        this.submitButton = this.form.querySelector('button[type="submit"]');
        this.originalButtonText = this.submitButton.textContent;
        
        this.init();
    }

    init() {
        this.form.addEventListener('submit', this.handleSubmit.bind(this));
        this.setupLoadingListener();
        this.setupValidation();
    }

    /**
     * Handle form submission
     */
    async handleSubmit(event) {
        event.preventDefault();
        
        // Clear previous errors
        this.clearErrors();
        
        // Get form data
        const formData = this.getFormData();
        
        // Validate form
        if (!this.validateForm(formData)) {
            return;
        }

        try {
            // Submit login
            const response = await fetchModule.post('/auth/login', formData, {
                loadingKey: 'login-form'
            });

            // Handle successful login
            this.handleSuccess(response.data);
            
        } catch (error) {
            this.handleError(error);
        }
    }

    /**
     * Get form data as object
     */
    getFormData() {
        return {
            email: document.getElementById('email').value.trim(),
            password: document.getElementById('password').value,
            remember: document.getElementById('basic-checkbox').checked
        };
    }

    /**
     * Client-side form validation
     */
    validateForm(data) {
        let isValid = true;

        // Email validation
        if (!data.email) {
            this.showFieldError('email', 'Email is required');
            isValid = false;
        } else if (!this.isValidEmail(data.email)) {
            this.showFieldError('email', 'Please enter a valid email address');
            isValid = false;
        }

        // Password validation
        if (!data.password) {
            this.showFieldError('password', 'Password is required');
            isValid = false;
        }

        return isValid;
    }

    /**
     * Email validation helper
     */
    isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    /**
     * Show field error
     */
    showFieldError(fieldId, message) {
        const field = document.getElementById(fieldId);
        const fieldContainer = field.closest('.mb-3');
        
        // Remove existing error
        const existingError = fieldContainer.querySelector('.error-message');
        if (existingError) {
            existingError.remove();
        }

        // Add error class to field
        field.classList.add('is-invalid');

        // Create error message
        const errorDiv = document.createElement('div');
        errorDiv.className = 'error-message text-danger mt-1 fs-9';
        errorDiv.textContent = message;
        
        // Insert error message after the field container
        const passwordContainer = field.closest('[data-password]');
        if (passwordContainer) {
            passwordContainer.parentNode.insertBefore(errorDiv, passwordContainer.nextSibling);
        } else {
            const iconContainer = field.closest('.form-icon-container');
            if (iconContainer) {
                iconContainer.parentNode.insertBefore(errorDiv, iconContainer.nextSibling);
            } else {
                field.parentNode.insertBefore(errorDiv, field.nextSibling);
            }
        }
    }

    /**
     * Clear all errors
     */
    clearErrors() {
        // Remove error classes
        const fields = this.form.querySelectorAll('.is-invalid');
        fields.forEach(field => field.classList.remove('is-invalid'));

        // Remove error messages
        const errorMessages = this.form.querySelectorAll('.error-message');
        errorMessages.forEach(msg => msg.remove());

        // Remove alert messages
        const alerts = this.form.querySelectorAll('.alert');
        alerts.forEach(alert => alert.remove());
    }

    /**
     * Handle successful login
     */
    handleSuccess(data) {
        // Show success message
        const message = data.message || 'Login successful! Redirecting...';
        this.showAlert(message, 'success');
        
        // Redirect after short delay
        setTimeout(() => {
            window.location.href = data.redirect_url || '/dashboard';
        }, 1000);
    }

    /**
     * Handle login error
     */
    handleError(error) {
        console.error('Login error:', error);

        // Handle validation errors
        if (error.cause && typeof error.cause === 'object') {
            Object.keys(error.cause).forEach(field => {
                this.showFieldError(field, error.cause[field][0]);
            });
        } else {
            // Show general error message
            let message = 'Login failed. Please check your credentials.';
            
            if (error.message && error.message.includes('401')) {
                message = 'Invalid email or password. Please try again.';
            } else if (error.message && error.message.includes('429')) {
                message = 'Too many login attempts. Please try again later.';
            } else if (error.message) {
                message = error.message;
            }
            
            this.showAlert(message, 'danger');
        }
    }

    /**
     * Show alert message
     */
    showAlert(message, type = 'info') {
        // Remove existing alerts
        const existingAlerts = this.form.querySelectorAll('.alert');
        existingAlerts.forEach(alert => alert.remove());

        // Create alert
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
        alertDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;

        // Insert at top of form
        this.form.insertBefore(alertDiv, this.form.firstChild);
    }

    /**
     * Setup loading state listener
     */
    setupLoadingListener() {
        window.addEventListener('fetchLoading', (event) => {
            const { key, isLoading } = event.detail;
            
            if (key === 'login-form') {
                this.updateLoadingState(isLoading);
            }
        });
    }

    /**
     * Update loading state UI
     */
    updateLoadingState(isLoading) {
        if (isLoading) {
            this.submitButton.disabled = true;
            this.submitButton.innerHTML = `
                <span class="spinner-border spinner-border-sm me-2" role="status"></span>
                Signing In...
            `;
        } else {
            this.submitButton.disabled = false;
            this.submitButton.textContent = this.originalButtonText;
        }
    }

    /**
     * Setup real-time validation
     */
    setupValidation() {
        // Email validation on blur
        const emailField = document.getElementById('email');
        emailField.addEventListener('blur', () => {
            const email = emailField.value.trim();
            if (email && !this.isValidEmail(email)) {
                this.showFieldError('email', 'Please enter a valid email address');
            } else {
                this.clearFieldError('email');
            }
        });

        // Clear errors when user starts typing
        emailField.addEventListener('input', () => {
            this.clearFieldError('email');
        });

        const passwordField = document.getElementById('password');
        passwordField.addEventListener('input', () => {
            this.clearFieldError('password');
        });
    }

    /**
     * Clear field error
     */
    clearFieldError(fieldId) {
        const field = document.getElementById(fieldId);
        field.classList.remove('is-invalid');
        
        const fieldContainer = field.closest('.mb-3');
        const errorMessage = fieldContainer.querySelector('.error-message');
        if (errorMessage) {
            errorMessage.remove();
        }
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    new LoginForm();
});

// Also initialize if module is loaded after DOM
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        new LoginForm();
    });
} else {
    new LoginForm();
}