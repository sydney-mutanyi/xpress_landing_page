/**
 * Demo enquiry form: prevent duplicate submissions while the request is in flight.
 */
document.querySelectorAll('[data-demo-form]').forEach((form) => {
    form.addEventListener('submit', () => {
        const submit = form.querySelector('[data-submit-button]');

        if (!submit) {
            return;
        }

        submit.disabled = true;
        submit.setAttribute('aria-busy', 'true');

        const label = submit.querySelector('[data-submit-label]');

        if (label) {
            label.textContent = 'Sending…';
        }
    });
});
