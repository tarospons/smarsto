/**
 * Smarsto — Member Orders helper (refresh active status & reorder button).
 */
(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', () => {
        // Refresh status button on active order page
        const tracker = document.querySelector('[data-order-tracker]');
        const refreshBtn = document.querySelector('[data-refresh-status]');

        if (tracker && refreshBtn) {
            refreshBtn.addEventListener('click', async () => {
                refreshBtn.disabled = true;
                refreshBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Memperbarui...';

                try {
                    const response = await fetch(tracker.dataset.statusUrl, {
                        headers: { 'Accept': 'application/json' },
                    });

                    if (response.ok) {
                        window.location.reload();
                    }
                } finally {
                    refreshBtn.disabled = false;
                }
            });
        }

        // Reorder button on order history page
        document.querySelectorAll('[data-reorder-items]').forEach((button) => {
            button.addEventListener('click', () => {
                if (!window.SmarstoCart) {
                    return;
                }

                try {
                    const items = JSON.parse(button.dataset.reorderItems || '[]');
                    const currentCart = window.SmarstoCart.getItems();

                    items.forEach((item) => {
                        const existing = currentCart.find((cartItem) => cartItem.menuId === item.menuId);
                        if (existing) {
                            existing.quantity += item.quantity;
                        } else {
                            currentCart.push({
                                menuId: item.menuId,
                                name: item.name,
                                price: item.price,
                                quantity: item.quantity,
                            });
                        }
                    });

                    window.SmarstoCart.saveItems(currentCart);
                    window.location.href = button.dataset.cartUrl;
                } catch (error) {
                    // Ignore malformed payload
                }
            });
        });
    });
})();
