import './bootstrap';

import flatpickr from 'flatpickr';
import { Lithuanian } from 'flatpickr/dist/l10n/lt.js';

document.querySelectorAll('[data-date-picker]').forEach((input) => {
    flatpickr(input, {
        dateFormat: 'Y-m-d',
        locale: Lithuanian,
    });
});

document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!window.confirm(form.dataset.confirm ?? '')) {
            event.preventDefault();
        }
    });
});
