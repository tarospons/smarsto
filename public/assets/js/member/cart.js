/**
 * Smarsto — Shopping Cart & Checkout interaction.
 *
 * Reads temporary cart from localStorage (window.SmarstoCart), syncs fresh
 * prices & stock from backend, manages quantity & item notes, and submits checkout.
 */
(function () {
    'use strict';

    function formatRupiah(amount) {
        return 'Rp ' + Number(amount || 0).toLocaleString('id-ID');
    }

    document.addEventListener('DOMContentLoaded', () => {
        const page = document.querySelector('[data-cart-page]');
        if (!page || !window.SmarstoCart) {
            return;
        }

        const syncUrl = page.dataset.syncUrl;
        const checkoutUrl = page.dataset.checkoutUrl;
        const loginUrl = page.dataset.loginUrl;
        const isMember = page.dataset.isMember === '1';
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

        const listEl = page.querySelector('[data-cart-list]');
        const emptyEl = page.querySelector('[data-cart-empty]');
        const itemBadgeEl = page.querySelector('[data-cart-item-badge]');
        const totalEl = page.querySelector('[data-cart-total]');
        const totalItemsEl = page.querySelector('[data-cart-total-items]');
        const errorEl = page.querySelector('[data-cart-error]');
        const submitBtn = page.querySelector('[data-checkout-submit]');
        const resetNotesBtn = page.querySelector('[data-reset-notes]');

        // QRIS modal elements
        const qrisModalEl = document.getElementById('qrisModal');
        const qrisModal = qrisModalEl && window.bootstrap ? new window.bootstrap.Modal(qrisModalEl) : null;
        const qrisAmountEl = document.querySelector('[data-qris-amount]');
        const qrisOrderNumberEl = document.querySelector('[data-qris-order-number]');
        const qrisTimerEl = document.querySelector('[data-qris-timer]');
        const qrisConfirmBtn = document.querySelector('[data-qris-confirm]');

        let menuMap = {};
        let pendingQrisOrder = null;
        let qrisTimerInterval = null;

        function showError(message) {
            if (!message) {
                errorEl.classList.add('d-none');
                errorEl.textContent = '';

                return;
            }

            errorEl.textContent = message;
            errorEl.classList.remove('d-none');
            errorEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text ?? '';

            return div.innerHTML;
        }

        function renderCart() {
            const items = window.SmarstoCart.getItems();
            const isEmpty = items.length === 0;

            emptyEl.classList.toggle('d-none', !isEmpty);
            listEl.classList.toggle('d-none', isEmpty);
            submitBtn.disabled = isEmpty;

            let totalAmount = 0;
            let totalQuantity = 0;

            listEl.innerHTML = '';

            items.forEach((item, index) => {
                const liveMenu = menuMap[item.menuId] || null;
                const price = liveMenu ? liveMenu.price : Number(item.price || 0);
                const maxStock = liveMenu ? liveMenu.current_stock : 99;
                const categoryName = liveMenu ? liveMenu.category_name : 'Menu Kantin';
                const imageHtml = liveMenu && liveMenu.image_source
                    ? `<img src="${escapeHtml(liveMenu.image_source)}" alt="${escapeHtml(item.name)}">`
                    : `<i class="bi bi-egg-fried"></i>`;
                const subtotal = price * item.quantity;

                totalAmount += subtotal;
                totalQuantity += item.quantity;

                const card = document.createElement('div');
                card.className = 'cart-item-card';
                card.innerHTML = `
                    <div class="cart-item-thumb">${imageHtml}</div>
                    <div class="flex-grow-1 min-w-0">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div>
                                <span class="badge-soft-green mb-1">${escapeHtml(categoryName)}</span>
                                <h3 class="h6 fw-bold mb-0">${escapeHtml(liveMenu ? liveMenu.name : item.name)}</h3>
                            </div>
                            <button type="button" class="btn btn-link btn-sm text-muted p-0" data-remove-index="${index}" aria-label="Hapus item">
                                <i class="bi bi-trash3"></i>
                            </button>
                        </div>

                        <div class="mt-2">
                            <input
                                type="text"
                                class="cart-item-note-input"
                                placeholder="Tambah catatan khusus (misal: Sambal dipisah, sedikit es)..."
                                value="${escapeHtml(item.notes || '')}"
                                data-note-index="${index}"
                                maxlength="255"
                            >
                        </div>

                        <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mt-2">
                            <div>
                                <div class="text-muted" style="font-size: 0.7rem;">Harga ${formatRupiah(price)}</div>
                                <div class="fw-bold text-brand">${formatRupiah(subtotal)}</div>
                            </div>
                            <div class="qty-control">
                                <button type="button" class="qty-btn qty-btn-minus" data-qty-minus="${index}">-</button>
                                <span class="fw-bold px-2 small">${item.quantity}</span>
                                <button type="button" class="qty-btn qty-btn-plus" data-qty-plus="${index}" data-max-stock="${maxStock}">+</button>
                            </div>
                        </div>
                    </div>
                `;

                listEl.appendChild(card);
            });

            itemBadgeEl.textContent = `${items.length} Menu Terpilih`;
            totalEl.textContent = formatRupiah(totalAmount);
            totalItemsEl.textContent = `${totalQuantity} Porsi`;
        }

        async function syncMenusWithBackend() {
            const items = window.SmarstoCart.getItems();
            if (items.length === 0) {
                renderCart();

                return;
            }

            try {
                const response = await fetch(syncUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({
                        menu_ids: items.map((item) => item.menuId),
                    }),
                });

                if (response.ok) {
                    const data = await response.json();
                    menuMap = data.menus || {};
                }
            } catch (error) {
                // Keep rendering with cached cart data if network hiccups
            }

            renderCart();
        }

        listEl.addEventListener('click', (event) => {
            const removeBtn = event.target.closest('[data-remove-index]');
            const minusBtn = event.target.closest('[data-qty-minus]');
            const plusBtn = event.target.closest('[data-qty-plus]');

            if (!removeBtn && !minusBtn && !plusBtn) {
                return;
            }

            const items = window.SmarstoCart.getItems();

            if (removeBtn) {
                items.splice(Number(removeBtn.dataset.removeIndex), 1);
            } else if (minusBtn) {
                const idx = Number(minusBtn.dataset.qtyMinus);
                if (items[idx].quantity > 1) {
                    items[idx].quantity -= 1;
                } else {
                    items.splice(idx, 1);
                }
            } else if (plusBtn) {
                const idx = Number(plusBtn.dataset.qtyPlus);
                const maxStock = Number(plusBtn.dataset.maxStock || 99);
                if (items[idx].quantity < maxStock) {
                    items[idx].quantity += 1;
                } else {
                    showError(`Stok maksimal untuk ${items[idx].name} adalah ${maxStock}.`);

                    return;
                }
            }

            showError('');
            window.SmarstoCart.saveItems(items);
            renderCart();
        });

        listEl.addEventListener('change', (event) => {
            const noteInput = event.target.closest('[data-note-index]');
            if (!noteInput) {
                return;
            }

            const items = window.SmarstoCart.getItems();
            const idx = Number(noteInput.dataset.noteIndex);
            if (items[idx]) {
                items[idx].notes = noteInput.value.trim();
                window.SmarstoCart.saveItems(items);
            }
        });

        resetNotesBtn?.addEventListener('click', () => {
            const items = window.SmarstoCart.getItems().map((item) => ({ ...item, notes: '' }));
            window.SmarstoCart.saveItems(items);
            renderCart();
        });

        function startQrisCountdown(seconds) {
            clearInterval(qrisTimerInterval);
            let remaining = seconds;

            const tick = () => {
                const mins = String(Math.floor(remaining / 60)).padStart(2, '0');
                const secs = String(remaining % 60).padStart(2, '0');
                qrisTimerEl.innerHTML = `<i class="bi bi-stopwatch"></i> ${mins}:${secs}`;
                if (remaining > 0) {
                    remaining -= 1;
                }
            };

            tick();
            qrisTimerInterval = setInterval(tick, 1000);
        }

        submitBtn.addEventListener('click', async () => {
            showError('');

            if (!isMember) {
                window.location.href = loginUrl;

                return;
            }

            const items = window.SmarstoCart.getItems();
            if (items.length === 0) {
                showError('Keranjang belanja masih kosong.');

                return;
            }

            const pickupTime = document.querySelector('input[name="pickup_time"]:checked')?.value;
            const paymentMethod = document.querySelector('input[name="payment_method"]:checked')?.value;

            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memproses Pesanan...';

            try {
                const response = await fetch(checkoutUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({
                        pickup_time: pickupTime,
                        payment_method: paymentMethod,
                        items: items.map((item) => ({
                            menu_id: item.menuId,
                            quantity: item.quantity,
                            notes: item.notes || null,
                        })),
                    }),
                });

                const data = await response.json();

                if (!response.ok) {
                    showError(data.message || 'Gagal memproses pesanan. Periksa kembali keranjang Anda.');
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<span>Konfirmasi Pesanan Sekarang</span> <i class="bi bi-arrow-right ms-1"></i>';

                    return;
                }

                // Clear local cart once order is safely persisted in database
                window.SmarstoCart.saveItems([]);

                if (data.order.payment_method === 'QRIS' && qrisModal) {
                    pendingQrisOrder = data.order;
                    qrisAmountEl.textContent = data.order.formatted_total;
                    qrisOrderNumberEl.textContent = `ID: #${data.order.order_number}`;
                    startQrisCountdown(300);
                    qrisModal.show();
                    renderCart();
                } else {
                    window.location.href = data.order.redirect_url;
                }
            } catch (error) {
                showError('Terjadi kesalahan koneksi. Silakan coba lagi.');
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<span>Konfirmasi Pesanan Sekarang</span> <i class="bi bi-arrow-right ms-1"></i>';
            }
        });

        qrisConfirmBtn?.addEventListener('click', async () => {
            if (!pendingQrisOrder) {
                return;
            }

            qrisConfirmBtn.disabled = true;
            qrisConfirmBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memverifikasi...';

            try {
                const response = await fetch(pendingQrisOrder.confirm_qris_url, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                });

                const data = await response.json();
                window.location.href = data.redirect_url || pendingQrisOrder.redirect_url;
            } catch (error) {
                window.location.href = pendingQrisOrder.redirect_url;
            }
        });

        qrisModalEl?.addEventListener('hidden.bs.modal', () => {
            clearInterval(qrisTimerInterval);
            if (pendingQrisOrder) {
                window.location.href = pendingQrisOrder.redirect_url;
            }
        });

        syncMenusWithBackend();
    });
})();
