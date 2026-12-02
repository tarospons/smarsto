/**
 * Smarsto — Cashier POS Terminal interaction.
 */
(function () {
    'use strict';

    function formatRupiah(amount) {
        return 'Rp ' + Number(amount || 0).toLocaleString('id-ID');
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text ?? '';

        return div.innerHTML;
    }

    document.addEventListener('DOMContentLoaded', () => {
        const terminal = document.querySelector('[data-pos-terminal]');
        if (!terminal) {
            return;
        }

        const storeUrl = terminal.dataset.storeUrl;
        const memberSearchUrl = terminal.dataset.memberSearchUrl;
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

        const errorEl = terminal.querySelector('[data-pos-error]');
        const searchInput = terminal.querySelector('[data-pos-search]');
        const categoryBtns = terminal.querySelectorAll('[data-pos-category]');
        const menuCols = terminal.querySelectorAll('[data-pos-menu-col]');
        const cartListEl = terminal.querySelector('[data-pos-cart-list]');
        const totalEl = terminal.querySelector('[data-pos-total]');
        const clearBtn = terminal.querySelector('[data-pos-clear]');
        const submitBtn = terminal.querySelector('[data-pos-submit]');

        const memberBox = terminal.querySelector('[data-pos-member-box]');
        const selectedMemberId = terminal.querySelector('[data-selected-member-id]');
        const selectedMemberName = terminal.querySelector('[data-selected-member-name]');
        const selectedMemberMeta = terminal.querySelector('[data-selected-member-meta]');

        const cashBox = terminal.querySelector('[data-pos-cash-box]');
        const qrisBox = terminal.querySelector('[data-pos-qris-box]');
        const cashInput = terminal.querySelector('[data-pos-cash-input]');
        const changeEl = terminal.querySelector('[data-pos-change]');

        const memberModalEl = document.getElementById('memberSearchModal');
        const memberModal = memberModalEl && window.bootstrap ? window.bootstrap.Modal.getOrCreateInstance(memberModalEl) : null;
        const memberKeyword = document.querySelector('[data-member-keyword]');
        const memberLevelBtns = document.querySelectorAll('[data-member-level]');
        const memberResults = document.querySelector('[data-member-results]');

        const receiptModalEl = document.getElementById('posReceiptModal');
        const receiptModal = receiptModalEl && window.bootstrap ? window.bootstrap.Modal.getOrCreateInstance(receiptModalEl) : null;
        const receiptBody = document.querySelector('[data-pos-receipt-body]');

        let cart = [];
        let activeCategory = 'all';
        let activeMemberLevel = 'ALL';

        function showError(message) {
            if (!message) {
                errorEl.classList.add('d-none');
                errorEl.textContent = '';

                return;
            }

            errorEl.textContent = message;
            errorEl.classList.remove('d-none');
        }

        function getTotal() {
            return cart.reduce((sum, item) => sum + item.price * item.quantity, 0);
        }

        function updateChange() {
            const total = getTotal();
            const received = Number(cashInput.value || 0);
            const change = received - total;

            changeEl.textContent = change >= 0 ? formatRupiah(change) : 'Kurang ' + formatRupiah(Math.abs(change));
            changeEl.classList.toggle('text-danger', change < 0);
            changeEl.classList.toggle('text-brand', change >= 0);
        }

        function renderCart() {
            const total = getTotal();
            totalEl.textContent = formatRupiah(total);
            submitBtn.disabled = cart.length === 0;

            if (cart.length === 0) {
                cartListEl.innerHTML = '<p class="text-center text-muted small py-4 mb-0">Klik menu di sebelah kiri untuk menambahkan.</p>';
                updateChange();

                return;
            }

            cartListEl.innerHTML = cart.map((item, idx) => `
                <div class="d-flex align-items-center justify-content-between gap-2 py-2 border-bottom small">
                    <div class="min-w-0">
                        <div class="fw-bold text-truncate">${escapeHtml(item.name)}</div>
                        <div class="text-muted">${formatRupiah(item.price)} x ${item.quantity}</div>
                    </div>
                    <div class="d-flex align-items-center gap-1 flex-shrink-0">
                        <button type="button" class="btn btn-light btn-sm px-2 py-0" data-pos-minus="${idx}">-</button>
                        <span class="fw-bold px-1">${item.quantity}</span>
                        <button type="button" class="btn btn-brand btn-sm px-2 py-0" data-pos-plus="${idx}">+</button>
                    </div>
                </div>
            `).join('');

            updateChange();
        }

        function filterMenus() {
            const keyword = (searchInput.value || '').trim().toLowerCase();
            menuCols.forEach((col) => {
                const matchCategory = activeCategory === 'all' || col.dataset.categoryId === activeCategory;
                const matchKeyword = keyword === '' || col.dataset.menuName.includes(keyword);
                col.classList.toggle('d-none', !(matchCategory && matchKeyword));
            });
        }

        searchInput.addEventListener('input', filterMenus);
        categoryBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                activeCategory = btn.dataset.posCategory;
                categoryBtns.forEach((other) => {
                    other.classList.toggle('btn-brand', other === btn);
                    other.classList.toggle('btn-light', other !== btn);
                });
                filterMenus();
            });
        });

        terminal.querySelectorAll('[data-pos-add]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const menuId = Number(btn.dataset.menuId);
                const maxStock = Number(btn.dataset.menuStock);
                const existing = cart.find((item) => item.menuId === menuId);

                if (existing) {
                    if (existing.quantity >= maxStock) {
                        showError(`Stok ${existing.name} hanya tersisa ${maxStock}.`);

                        return;
                    }
                    existing.quantity += 1;
                } else {
                    cart.push({
                        menuId,
                        name: btn.dataset.menuTitle,
                        price: Number(btn.dataset.menuPrice),
                        maxStock,
                        quantity: 1,
                    });
                }

                showError('');
                renderCart();
            });
        });

        cartListEl.addEventListener('click', (event) => {
            const minusBtn = event.target.closest('[data-pos-minus]');
            const plusBtn = event.target.closest('[data-pos-plus]');
            if (!minusBtn && !plusBtn) {
                return;
            }

            if (minusBtn) {
                const idx = Number(minusBtn.dataset.posMinus);
                if (cart[idx].quantity > 1) {
                    cart[idx].quantity -= 1;
                } else {
                    cart.splice(idx, 1);
                }
            } else if (plusBtn) {
                const idx = Number(plusBtn.dataset.posPlus);
                if (cart[idx].quantity < cart[idx].maxStock) {
                    cart[idx].quantity += 1;
                }
            }

            renderCart();
        });

        clearBtn.addEventListener('click', () => {
            cart = [];
            cashInput.value = '';
            showError('');
            renderCart();
        });

        document.querySelectorAll('input[name="pos_customer_type"]').forEach((radio) => {
            radio.addEventListener('change', () => {
                memberBox.classList.toggle('d-none', radio.value !== 'MEMBER');
            });
        });

        document.querySelectorAll('input[name="pos_payment_method"]').forEach((radio) => {
            radio.addEventListener('change', () => {
                const isTunai = radio.value === 'TUNAI';
                cashBox.classList.toggle('d-none', !isTunai);
                qrisBox.classList.toggle('d-none', isTunai);
            });
        });

        cashInput.addEventListener('input', updateChange);
        terminal.querySelectorAll('[data-quick-cash]').forEach((btn) => {
            btn.addEventListener('click', () => {
                cashInput.value = btn.dataset.quickCash === 'exact' ? String(getTotal()) : btn.dataset.quickCash;
                updateChange();
            });
        });

        // Member search modal
        async function fetchMembers() {
            const url = new URL(memberSearchUrl, window.location.origin);
            url.searchParams.set('q', memberKeyword.value.trim());
            url.searchParams.set('level', activeMemberLevel);

            try {
                const response = await fetch(url.toString(), { headers: { 'Accept': 'application/json' } });
                const data = await response.json();
                const members = data.members || [];

                if (members.length === 0) {
                    memberResults.innerHTML = '<div class="text-center text-muted small py-4">Data Member tidak ditemukan.</div>';

                    return;
                }

                memberResults.innerHTML = members.map((m) => `
                    <button
                        type="button"
                        class="list-group-item list-group-item-action d-flex justify-content-between align-items-center"
                        data-pick-member
                        data-id="${m.id}"
                        data-name="${escapeHtml(m.full_name)}"
                        data-meta="${escapeHtml(m.identity_number)} • ${escapeHtml(m.department_or_class)}"
                    >
                        <div>
                            <div class="fw-bold small">${escapeHtml(m.full_name)}</div>
                            <div class="text-muted" style="font-size: 0.75rem;">${escapeHtml(m.identity_number)} &bull; ${escapeHtml(m.department_or_class)}</div>
                        </div>
                        <span class="badge bg-success-subtle text-success rounded-pill">${escapeHtml(m.member_type)}</span>
                    </button>
                `).join('');
            } catch (error) {
                memberResults.innerHTML = '<div class="text-center text-danger small py-4">Gagal memuat data Member.</div>';
            }
        }

        memberModalEl?.addEventListener('shown.bs.modal', fetchMembers);
        memberKeyword?.addEventListener('input', fetchMembers);
        memberLevelBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                activeMemberLevel = btn.dataset.memberLevel;
                memberLevelBtns.forEach((other) => {
                    other.classList.toggle('btn-brand', other === btn);
                    other.classList.toggle('btn-light', other !== btn);
                });
                fetchMembers();
            });
        });

        memberResults?.addEventListener('click', (event) => {
            const pick = event.target.closest('[data-pick-member]');
            if (!pick) {
                return;
            }

            selectedMemberId.value = pick.dataset.id;
            selectedMemberName.textContent = pick.dataset.name;
            selectedMemberMeta.textContent = pick.dataset.meta;
            memberModal?.hide();
        });

        // Submit POS transaction
        submitBtn.addEventListener('click', async () => {
            showError('');

            const customerType = document.querySelector('input[name="pos_customer_type"]:checked')?.value || 'WALK_IN';
            const paymentMethod = document.querySelector('input[name="pos_payment_method"]:checked')?.value || 'TUNAI';

            if (customerType === 'MEMBER' && !selectedMemberId.value) {
                showError('Pilih data Member terlebih dahulu melalui tombol Cari.');

                return;
            }

            if (paymentMethod === 'TUNAI' && Number(cashInput.value || 0) < getTotal()) {
                showError('Nominal uang tunai kurang dari total tagihan.');

                return;
            }

            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...';

            try {
                const response = await fetch(storeUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({
                        customer_type: customerType,
                        member_id: customerType === 'MEMBER' ? Number(selectedMemberId.value) : null,
                        payment_method: paymentMethod,
                        cash_received: paymentMethod === 'TUNAI' ? Number(cashInput.value) : null,
                        items: cart.map((item) => ({
                            menu_id: item.menuId,
                            quantity: item.quantity,
                        })),
                    }),
                });

                const data = await response.json();

                if (!response.ok) {
                    showError(data.message || 'Transaksi gagal diproses.');
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="bi bi-printer"></i> Cetak Struk &amp; Selesaikan';

                    return;
                }

                const order = data.order;
                receiptBody.innerHTML = `
                    <div class="text-center pb-3 mb-3 border-bottom">
                        <h3 class="h5 fw-bold mb-0">SMARSTO CANTEEN</h3>
                        <div class="small text-muted">Struk Pembayaran POS</div>
                        <div class="display-6 fw-bold text-brand mt-2">#${escapeHtml(order.queue_number)}</div>
                        <div class="small text-muted">${escapeHtml(order.order_number)} &bull; ${escapeHtml(order.created_at)}</div>
                    </div>
                    <div class="small mb-3">
                        <div>Pelanggan: <strong>${escapeHtml(order.customer_name)}</strong></div>
                        <div>Metode: <strong>${escapeHtml(order.payment_method)} (LUNAS)</strong></div>
                    </div>
                    <div class="border-top border-bottom py-2 mb-3 small">
                        ${order.items.map((item) => `
                            <div class="d-flex justify-content-between mb-1">
                                <span>${item.quantity}x ${escapeHtml(item.menu_name)}</span>
                                <strong>${formatRupiah(item.subtotal)}</strong>
                            </div>
                        `).join('')}
                    </div>
                    <div class="small">
                        <div class="d-flex justify-content-between fs-6 fw-bold">
                            <span>Total</span>
                            <span class="text-brand">${escapeHtml(order.formatted_total)}</span>
                        </div>
                        ${order.cash_received !== null ? `
                            <div class="d-flex justify-content-between text-muted">
                                <span>Tunai</span><span>${formatRupiah(order.cash_received)}</span>
                            </div>
                            <div class="d-flex justify-content-between text-muted">
                                <span>Kembalian</span><span>${formatRupiah(order.cash_change)}</span>
                            </div>
                        ` : ''}
                    </div>
                `;

                cart = [];
                cashInput.value = '';
                renderCart();
                submitBtn.innerHTML = '<i class="bi bi-printer"></i> Cetak Struk &amp; Selesaikan';
                receiptModal?.show();
            } catch (error) {
                showError('Terjadi kesalahan jaringan.');
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="bi bi-printer"></i> Cetak Struk &amp; Selesaikan';
            }
        });
    });
})();
