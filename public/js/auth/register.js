/**
 * Register Page JavaScript
 * Handles user registration form submission with FetchModule
 */

// Import FetchModule
import fetchModule from '../modules/FetchModule.js';

class RegisterForm {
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
            // Submit registration
            const response = await fetchModule.post('/auth/register', formData, {
                loadingKey: 'register-form'
            });

            // Handle successful registration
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
            name: document.getElementById('name').value.trim(),
            email: document.getElementById('email').value.trim(),
            password: document.getElementById('password').value,
            password_confirmation: document.getElementById('confirmPassword').value
        };
    }

    /**
     * Client-side form validation
     */
    validateForm(data) {
        let isValid = true;

        // Name validation
        if (!data.name) {
            this.showFieldError('name', 'Name is required');
            isValid = false;
        }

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
        } else if (data.password.length < 8) {
            this.showFieldError('password', 'Password must be at least 8 characters');
            isValid = false;
        }

        // Confirm password validation
        if (!data.password_confirmation) {
            this.showFieldError('confirmPassword', 'Please confirm your password');
            isValid = false;
        } else if (data.password !== data.password_confirmation) {
            this.showFieldError('confirmPassword', 'Passwords do not match');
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
        const fieldContainer = field.closest('.mb-3') || field.closest('.col-sm-6');
        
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
        
        // Insert error message after the field (or password container)
        const passwordContainer = field.closest('[data-password]');
        if (passwordContainer) {
            passwordContainer.parentNode.insertBefore(errorDiv, passwordContainer.nextSibling);
        } else {
            field.parentNode.insertBefore(errorDiv, field.nextSibling);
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
     * Handle successful registration
     */
    handleSuccess(data) {
        // Show success message
        const message = data.message || 'Registration successful! Redirecting...';
        this.showAlert(message, 'success');
        
        // Clear form
        this.form.reset();
        
        // Redirect after short delay
        setTimeout(() => {
            // Try to redirect to dashboard or login page
            window.location.href = '/auth/login';
        }, 1500);
    }

    /**
     * Handle registration error
     */
    handleError(error) {
        console.error('Registration error:', error);

        // Handle validation errors
        if (error.cause && typeof error.cause === 'object') {
            Object.keys(error.cause).forEach(field => {
                const fieldId = field === 'password_confirmation' ? 'confirmPassword' : field;
                this.showFieldError(fieldId, error.cause[field][0]);
            });
        } else {
            // Show general error message
            const message = error.message || 'Registration failed. Please try again.';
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
            
            if (key === 'register-form') {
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
                Creating Account...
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

        // Password strength indicator
        const passwordField = document.getElementById('password');
        passwordField.addEventListener('input', () => {
            this.updatePasswordStrength(passwordField.value);
        });

        // Confirm password validation
        const confirmPasswordField = document.getElementById('confirmPassword');
        confirmPasswordField.addEventListener('blur', () => {
            const password = passwordField.value;
            const confirmPassword = confirmPasswordField.value;
            
            if (confirmPassword && password !== confirmPassword) {
                this.showFieldError('confirmPassword', 'Passwords do not match');
            } else {
                this.clearFieldError('confirmPassword');
            }
        });
    }

    /**
     * Clear field error
     */
    clearFieldError(fieldId) {
        const field = document.getElementById(fieldId);
        field.classList.remove('is-invalid');
        
        const fieldContainer = field.closest('.mb-3') || field.closest('.col-sm-6');
        const errorMessage = fieldContainer.querySelector('.error-message');
        if (errorMessage) {
            errorMessage.remove();
        }
    }

    /**
     * Update password strength indicator
     */
    updatePasswordStrength(password) {
        // Remove existing strength indicator
        const existingIndicator = document.querySelector('.password-strength');
        if (existingIndicator) {
            existingIndicator.remove();
        }

        if (password.length === 0) return;

        const strength = this.calculatePasswordStrength(password);
        const passwordContainer = document.getElementById('password').closest('.col-sm-6');
        
        const strengthDiv = document.createElement('div');
        strengthDiv.className = 'password-strength mt-1';
        strengthDiv.innerHTML = `
            <div class="progress" style="height: 4px;">
                <div class="progress-bar bg-${strength.color}" 
                     style="width: ${strength.percentage}%"></div>
            </div>
            <small class="text-${strength.color} fs-9">${strength.text}</small>
        `;
        
        passwordContainer.appendChild(strengthDiv);
    }

    /**
     * Calculate password strength
     */
    calculatePasswordStrength(password) {
        let score = 0;
        
        if (password.length >= 8) score++;
        if (/[a-z]/.test(password)) score++;
        if (/[A-Z]/.test(password)) score++;
        if (/[0-9]/.test(password)) score++;
        if (/[^A-Za-z0-9]/.test(password)) score++;

        const strengths = [
            { color: 'danger', text: 'Very Weak', percentage: 20 },
            { color: 'warning', text: 'Weak', percentage: 40 },
            { color: 'info', text: 'Fair', percentage: 60 },
            { color: 'primary', text: 'Good', percentage: 80 },
            { color: 'success', text: 'Strong', percentage: 100 }
        ];

        return strengths[score] || strengths[0];
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    new RegisterForm();
});

// Also initialize if module is loaded after DOM
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        new RegisterForm();
    });
} else {
    new RegisterForm();
}