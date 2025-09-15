/**
 * Reusable Fetch Module with AJAX functionality
 * Provides a clean API for making HTTP requests with proper error handling
 */
class FetchModule {
    constructor(options = {}) {
        this.defaultOptions = {
            baseURL: options.baseURL || '',
            timeout: options.timeout || 30000,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                ...options.headers
            },
            credentials: 'same-origin'
        };

        // Get CSRF token if available (Laravel)
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        if (csrfToken) {
            this.defaultOptions.headers['X-CSRF-TOKEN'] = csrfToken;
        }

        this.interceptors = {
            request: [],
            response: []
        };

        this.loadingStates = new Map();
    }

    /**
     * Add request interceptor
     * @param {Function} interceptor - Function to modify request before sending
     */
    addRequestInterceptor(interceptor) {
        this.interceptors.request.push(interceptor);
    }

    /**
     * Add response interceptor
     * @param {Function} interceptor - Function to modify response after receiving
     */
    addResponseInterceptor(interceptor) {
        this.interceptors.response.push(interceptor);
    }

    /**
     * Set loading state for a specific request
     * @param {string} key - Unique key for the request
     * @param {boolean} isLoading - Loading state
     */
    setLoading(key, isLoading) {
        this.loadingStates.set(key, isLoading);
        this._dispatchLoadingEvent(key, isLoading);
    }

    /**
     * Check if a request is loading
     * @param {string} key - Unique key for the request
     * @returns {boolean}
     */
    isLoading(key) {
        return this.loadingStates.get(key) || false;
    }

    /**
     * Dispatch custom loading event
     * @private
     */
    _dispatchLoadingEvent(key, isLoading) {
        window.dispatchEvent(new CustomEvent('fetchLoading', {
            detail: { key, isLoading }
        }));
    }

    /**
     * Apply request interceptors
     * @private
     */
    _applyRequestInterceptors(config) {
        return this.interceptors.request.reduce((acc, interceptor) => {
            return interceptor(acc) || acc;
        }, config);
    }

    /**
     * Apply response interceptors
     * @private
     */
    _applyResponseInterceptors(response) {
        return this.interceptors.response.reduce((acc, interceptor) => {
            return interceptor(acc) || acc;
        }, response);
    }

    /**
     * Make HTTP request
     * @param {string} url - Request URL
     * @param {Object} options - Request options
     * @returns {Promise}
     */
    async request(url, options = {}) {
        const loadingKey = options.loadingKey || url;
        
        try {
            // Set loading state
            this.setLoading(loadingKey, true);

            // Merge options with defaults
            const config = {
                ...this.defaultOptions,
                ...options,
                headers: {
                    ...this.defaultOptions.headers,
                    ...options.headers
                }
            };

            // Apply request interceptors
            const finalConfig = this._applyRequestInterceptors(config);

            // Handle timeout
            const controller = new AbortController();
            const timeoutId = setTimeout(() => controller.abort(), config.timeout);

            // Make request
            const response = await fetch(this._buildURL(url, config.params), {
                ...finalConfig,
                signal: controller.signal
            });

            clearTimeout(timeoutId);

            // Check if response is ok
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
            }

            // Parse response based on content type
            const contentType = response.headers.get('content-type');
            let data;

            if (contentType?.includes('application/json')) {
                data = await response.json();
            } else if (contentType?.includes('text/')) {
                data = await response.text();
            } else {
                data = await response.blob();
            }

            const result = {
                data,
                status: response.status,
                statusText: response.statusText,
                headers: response.headers,
                ok: response.ok
            };

            // Apply response interceptors
            return this._applyResponseInterceptors(result);

        } catch (error) {
            // Handle different types of errors
            if (error.name === 'AbortError') {
                throw new Error('Request timeout');
            }

            // Network error
            if (!navigator.onLine) {
                throw new Error('Network unavailable');
            }

            throw error;
        } finally {
            // Clear loading state
            this.setLoading(loadingKey, false);
        }
    }

    /**
     * Build URL with query parameters
     * @private
     */
    _buildURL(url, params) {
        const fullURL = this.defaultOptions.baseURL + url;
        
        if (!params) return fullURL;

        const urlObj = new URL(fullURL, window.location.origin);
        Object.keys(params).forEach(key => {
            urlObj.searchParams.append(key, params[key]);
        });

        return urlObj.toString();
    }

    /**
     * GET request
     * @param {string} url - Request URL
     * @param {Object} options - Request options
     * @returns {Promise}
     */
    get(url, options = {}) {
        return this.request(url, {
            ...options,
            method: 'GET'
        });
    }

    /**
     * POST request
     * @param {string} url - Request URL
     * @param {*} data - Request body data
     * @param {Object} options - Request options
     * @returns {Promise}
     */
    post(url, data = null, options = {}) {
        return this.request(url, {
            ...options,
            method: 'POST',
            body: this._prepareBody(data, options.headers)
        });
    }

    /**
     * PUT request
     * @param {string} url - Request URL
     * @param {*} data - Request body data
     * @param {Object} options - Request options
     * @returns {Promise}
     */
    put(url, data = null, options = {}) {
        return this.request(url, {
            ...options,
            method: 'PUT',
            body: this._prepareBody(data, options.headers)
        });
    }

    /**
     * PATCH request
     * @param {string} url - Request URL
     * @param {*} data - Request body data
     * @param {Object} options - Request options
     * @returns {Promise}
     */
    patch(url, data = null, options = {}) {
        return this.request(url, {
            ...options,
            method: 'PATCH',
            body: this._prepareBody(data, options.headers)
        });
    }

    /**
     * DELETE request
     * @param {string} url - Request URL
     * @param {Object} options - Request options
     * @returns {Promise}
     */
    delete(url, options = {}) {
        return this.request(url, {
            ...options,
            method: 'DELETE'
        });
    }

    /**
     * Upload file(s)
     * @param {string} url - Upload URL
     * @param {File|FileList|FormData} files - Files to upload
     * @param {Object} options - Request options
     * @returns {Promise}
     */
    upload(url, files, options = {}) {
        let formData;

        if (files instanceof FormData) {
            formData = files;
        } else {
            formData = new FormData();
            
            if (files instanceof FileList) {
                Array.from(files).forEach((file, index) => {
                    formData.append(`file_${index}`, file);
                });
            } else if (files instanceof File) {
                formData.append('file', files);
            }
        }

        // Remove Content-Type header to let browser set it with boundary
        const headers = { ...options.headers };
        delete headers['Content-Type'];

        return this.post(url, formData, {
            ...options,
            headers
        });
    }

    /**
     * Prepare request body based on content type
     * @private
     */
    _prepareBody(data, headers = {}) {
        if (!data) return null;

        if (data instanceof FormData) {
            return data;
        }

        const contentType = headers['Content-Type'] || this.defaultOptions.headers['Content-Type'];

        if (contentType.includes('application/json')) {
            return JSON.stringify(data);
        }

        if (contentType.includes('application/x-www-form-urlencoded')) {
            if (typeof data === 'object') {
                return new URLSearchParams(data).toString();
            }
        }

        return data;
    }

    /**
     * Create a new instance with different base configuration
     * @param {Object} options - Configuration options
     * @returns {FetchModule}
     */
    create(options = {}) {
        return new FetchModule({
            ...this.defaultOptions,
            ...options,
            headers: {
                ...this.defaultOptions.headers,
                ...options.headers
            }
        });
    }
}

// Create default instance
const fetchModule = new FetchModule();

// Add common response interceptor for Laravel error handling
fetchModule.addResponseInterceptor((response) => {
    // Handle Laravel validation errors
    if (response.status === 422 && response.data.errors) {
        throw new Error('Validation failed', { cause: response.data.errors });
    }

    // Handle unauthorized requests
    if (response.status === 401) {
        // Redirect to login or dispatch event
        window.dispatchEvent(new CustomEvent('unauthorized'));
    }

    // Handle server errors
    if (response.status >= 500) {
        throw new Error('Server error occurred');
    }

    return response;
});

export default fetchModule;

window.FetchModule = FetchModule;
window.fetchModule = fetchModule;