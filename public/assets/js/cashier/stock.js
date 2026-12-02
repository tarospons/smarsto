/**
 * Smarsto — Real-time stock quick increment/decrement & toggle sync.
 */
(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('[data-stock-row]').forEach((row) => {
            const input = row.querySelector('[data-stock-input]');
            const toggle = row.querySelector('[data-stock-toggle]');
            const hiddenAvailable = row.querySelector('[data-stock-available-hidden]');

            row.querySelectorAll('[data-stock-step]').forEach((button) => {
                button.addEventListener('click', () => {
                    const delta = Number(button.dataset.stockStep || 0);
                    const nextValue = Math.max(0, Number(input.value || 0) + delta);
                    input.value = String(nextValue);
                });
            });

            toggle?.addEventListener('change', () => {
                hiddenAvailable.value = toggle.checked ? '1' : '0';
                const label = toggle.nextElementSibling;
                if (label) {
                    label.textContent = toggle.checked ? 'Tersedia' : 'Habis';
                }
            });
        });
    });
})();
