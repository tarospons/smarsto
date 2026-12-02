/**
 * Smarsto — Global scripts.
 *
 * - SmarstoCart: temporary guest cart stored in localStorage.
 * - Cart badge in the navbar.
 * - Operational status & break countdown in the info bar.
 */
(function () {
    'use strict';

    const CART_STORAGE_KEY = 'smarsto_cart';

    const SmarstoCart = {
        /**
         * @returns {Array<{menuId:number, name:string, price:number, quantity:number}>}
         */
        getItems() {
            try {
                const storedItems = JSON.parse(localStorage.getItem(CART_STORAGE_KEY) || '[]');

                return Array.isArray(storedItems) ? storedItems : [];
            } catch (error) {
                return [];
            }
        },

        saveItems(items) {
            localStorage.setItem(CART_STORAGE_KEY, JSON.stringify(items));
            document.dispatchEvent(new CustomEvent('smarsto:cart-updated', { detail: { items } }));
        },

        /**
         * Add a menu to the cart. Returns false when the stock limit is reached.
         * Price and stock are re-validated by the backend during checkout.
         */
        addItem({ menuId, name, price, maxQuantity }) {
            const items = this.getItems();
            const existingItem = items.find((item) => item.menuId === menuId);

            if (existingItem) {
                if (maxQuantity && existingItem.quantity >= maxQuantity) {
                    return false;
                }

                existingItem.quantity += 1;
            } else {
                items.push({ menuId, name, price, quantity: 1 });
            }

            this.saveItems(items);

            return true;
        },

        getTotalQuantity() {
            return this.getItems().reduce((total, item) => total + item.quantity, 0);
        },
    };

    window.SmarstoCart = SmarstoCart;

    function renderCartCount() {
        const totalQuantity = SmarstoCart.getTotalQuantity();

        document.querySelectorAll('[data-cart-count]').forEach((badge) => {
            badge.textContent = totalQuantity > 99 ? '99+' : String(totalQuantity);
        });
    }

    document.addEventListener('smarsto:cart-updated', renderCartCount);
    window.addEventListener('storage', (event) => {
        if (event.key === CART_STORAGE_KEY) {
            renderCartCount();
        }
    });

    /* ---------- Break countdown ---------- */

    function toSecondsOfDay(timeText) {
        const [hours, minutes] = timeText.split(':').map(Number);

        return hours * 3600 + minutes * 60;
    }

    function formatDuration(totalSeconds) {
        const hours = Math.floor(totalSeconds / 3600);
        const minutes = Math.floor((totalSeconds % 3600) / 60);
        const seconds = totalSeconds % 60;

        return [hours, minutes, seconds].map((value) => String(value).padStart(2, '0')).join(':');
    }

    function initBreakCountdown() {
        const countdown = document.querySelector('[data-break-countdown]');

        if (!countdown) {
            return;
        }

        const label = countdown.querySelector('[data-break-countdown-label]');
        const timer = countdown.querySelector('[data-break-countdown-timer]');
        const breakSlots = JSON.parse(countdown.dataset.breakSlots || '[]').map((slot) => ({
            label: slot.label,
            start: toSecondsOfDay(slot.start),
            end: toSecondsOfDay(slot.end),
        }));

        function update() {
            const now = new Date();
            const nowSeconds = now.getHours() * 3600 + now.getMinutes() * 60 + now.getSeconds();

            const ongoingSlot = breakSlots.find((slot) => nowSeconds >= slot.start && nowSeconds < slot.end);

            if (ongoingSlot) {
                label.textContent = `${ongoingSlot.label} berakhir dalam`;
                timer.textContent = formatDuration(ongoingSlot.end - nowSeconds);

                return;
            }

            const nextSlot = breakSlots.find((slot) => nowSeconds < slot.start);

            if (nextSlot) {
                label.textContent = `Menuju ${nextSlot.label}`;
                timer.textContent = formatDuration(nextSlot.start - nowSeconds);

                return;
            }

            label.textContent = 'Istirahat hari ini selesai';
            timer.textContent = '--:--:--';
        }

        update();
        setInterval(update, 1000);
    }

    document.addEventListener('DOMContentLoaded', () => {
        renderCartCount();
        initBreakCountdown();
    });
})();
