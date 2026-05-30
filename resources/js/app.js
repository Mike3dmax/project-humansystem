import './bootstrap';
import 'chart.js';
import 'lucide';

document.addEventListener('alpine:init', () => {
    Alpine.data('formHandler', () => ({
        loading: false,
        errors: {},
        success: null,
        error: null,

        async submit(event) {
            this.loading = true;
            this.errors = {};
            this.success = null;
            this.error = null;

            const form = event.target;
            const formData = new FormData(form);

            if (form.method.toLowerCase() === 'post' && form.querySelector('input[name="_method"]')) {
                formData.set('_method', form.querySelector('input[name="_method"]').value);
            }

            try {
                const response = await fetch(form.action, {
                    method: form.method,
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                    },
                });

                if (response.redirected) {
                    window.location.href = response.url;
                    return;
                }

                const data = await response.json();

                if (!response.ok) {
                    if (data.errors) {
                        this.errors = data.errors;
                    } else if (data.message) {
                        this.error = data.message;
                    } else {
                        this.error = 'An error occurred.';
                    }
                    return;
                }

                this.success = data.message || 'Success!';

                if (data.redirect) {
                    setTimeout(() => { window.location.href = data.redirect; }, 500);
                    return;
                }

                if (data.reset) {
                    form.reset();
                }

                if (data.reload) {
                    setTimeout(() => { window.location.reload(); }, 500);
                }

            } catch (err) {
                this.error = 'Network error. Please try again.';
            } finally {
                this.loading = false;
            }
        },

        clearErrors() {
            this.errors = {};
        },
    }));
});
