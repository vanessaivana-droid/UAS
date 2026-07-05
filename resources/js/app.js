import './bootstrap';
import '@fontsource/inter/latin-400.css';
import '@fontsource/inter/latin-500.css';
import '@fontsource/inter/latin-600.css';
import '@fontsource/inter/latin-700.css';
import * as bootstrap from 'bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    const setLoading = (element) => {
        if (! element || element.classList.contains('is-loading')) {
            return;
        }

        element.classList.add('is-loading');
        element.setAttribute('aria-busy', 'true');

        if (element.tagName === 'BUTTON') {
            element.disabled = true;
        }
    };

    document.querySelectorAll('.auto-dismiss-alert').forEach((alert) => {
        window.setTimeout(() => {
            alert.classList.add('is-hiding');

            window.setTimeout(() => {
                bootstrap.Alert.getOrCreateInstance(alert).close();
            }, 260);
        }, 4200);
    });

    document.querySelectorAll('form').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (form.dataset.confirm && ! window.confirm(form.dataset.confirm)) {
                event.preventDefault();
                return;
            }

            document.body.classList.add('page-is-leaving');
            setLoading(form.querySelector('button[type="submit"], .btn[type="submit"]'));
        });
    });

    document.querySelectorAll('a[href]').forEach((link) => {
        link.addEventListener('click', (event) => {
            if (event.defaultPrevented || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
                return;
            }

            const href = link.getAttribute('href');

            if (! href || href.startsWith('#') || link.target === '_blank' || link.hasAttribute('download')) {
                return;
            }

            const url = new URL(href, window.location.href);

            if (url.origin !== window.location.origin) {
                return;
            }

            if (link.classList.contains('btn')) {
                setLoading(link);
            }

            event.preventDefault();
            document.body.classList.add('page-is-leaving');

            window.setTimeout(() => {
                window.location.href = url.href;
            }, 140);
        });
    });

    const checkboxes = document.querySelectorAll('.krs-class-checkbox');
    const totalOutput = document.getElementById('selected-sks');

    if (checkboxes.length && totalOutput) {
        const updateTotal = () => {
            const total = Array.from(checkboxes)
                .filter((checkbox) => checkbox.checked)
                .reduce((sum, checkbox) => sum + Number(checkbox.dataset.sks || 0), 0);

            totalOutput.textContent = total;
        };

        checkboxes.forEach((checkbox) => checkbox.addEventListener('change', updateTotal));
        updateTotal();
    }
});
