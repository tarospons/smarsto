/**
 * Smarsto — Menu catalog (Beranda Menu).
 *
 * - Instant category filter.
 * - "Tambah" button adds a menu to the temporary cart.
 */
(function () {
    'use strict';

    function initCategoryFilter(catalog) {
        const filterButtons = catalog.querySelectorAll('[data-category-filter]');
        const menuColumns = catalog.querySelectorAll('[data-menu-column]');
        const visibleCount = catalog.querySelector('[data-catalog-count]');
        const emptyState = catalog.querySelector('[data-catalog-empty]');

        filterButtons.forEach((button) => {
            button.addEventListener('click', () => {
                const selectedCategory = button.dataset.categoryFilter;
                let totalVisible = 0;

                filterButtons.forEach((otherButton) => {
                    const isActive = otherButton === button;

                    otherButton.classList.toggle('active', isActive);
                    otherButton.setAttribute('aria-selected', String(isActive));
                });

                menuColumns.forEach((column) => {
                    const isVisible = selectedCategory === 'all' || column.dataset.categoryId === selectedCategory;

                    column.classList.toggle('d-none', !isVisible);
                    totalVisible += isVisible ? 1 : 0;
                });

                visibleCount.textContent = String(totalVisible);
                emptyState.classList.toggle('d-none', totalVisible > 0);
            });
        });
    }

    function initAddToCart(catalog) {
        const toastElement = document.querySelector('[data-cart-toast]');
        const toastMessage = document.querySelector('[data-cart-toast-message]');
        const cartToast = toastElement && window.bootstrap ? new window.bootstrap.Toast(toastElement, { delay: 2200 }) : null;
        const cartButton = document.querySelector('.btn-cart');

        function showToast(message) {
            if (!cartToast) {
                return;
            }

            toastMessage.textContent = message;
            cartToast.show();
        }

        catalog.querySelectorAll('[data-add-to-cart]').forEach((button) => {
            button.addEventListener('click', () => {
                const menuName = button.dataset.menuName;
                const isAdded = window.SmarstoCart.addItem({
                    menuId: Number(button.dataset.menuId),
                    name: menuName,
                    price: Number(button.dataset.menuPrice),
                    maxQuantity: Number(button.dataset.menuStock),
                });

                if (!isAdded) {
                    showToast(`Stok ${menuName} tidak mencukupi.`);

                    return;
                }

                showToast(`${menuName} ditambahkan ke keranjang.`);

                if (cartButton) {
                    cartButton.classList.add('is-bumped');
                    setTimeout(() => cartButton.classList.remove('is-bumped'), 180);
                }
            });
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        const catalog = document.querySelector('[data-catalog]');

        if (!catalog) {
            return;
        }

        initCategoryFilter(catalog);
        initAddToCart(catalog);
    });
})();
