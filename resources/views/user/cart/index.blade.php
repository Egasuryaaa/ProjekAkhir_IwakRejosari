<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Keranjang Belanja - IwakMart</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="/js/auth.js"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #F0F8FF; min-height: 100vh; display: flex; flex-direction: column; }

        /* Header */
        .page-header {
            background: linear-gradient(135deg, #1565C0, #0D47A1, #002171);
            padding: 16px 24px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
            display: flex; align-items: center; gap: 16px;
        }
        .back-btn {
            width: 36px; height: 36px; border-radius: 12px;
            background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.3);
            color: white; display: flex; align-items: center; justify-content: center;
            cursor: pointer; text-decoration: none; transition: all 0.2s;
        }
        .back-btn:hover { background: rgba(255,255,255,0.25); }
        .header-icon {
            width: 42px; height: 42px; border-radius: 12px;
            background: rgba(255,255,255,0.15);
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: 20px;
        }
        .header-info h1 { color: white; font-size: 16px; font-weight: 700; }
        .header-info span { color: rgba(255,255,255,0.8); font-size: 11px; }

        /* Content */
        .content { flex: 1; padding: 16px; overflow-y: auto; }

        /* Store Group Card */
        .store-group {
            background: white; border-radius: 16px; margin-bottom: 16px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05); overflow: hidden;
            animation: slideUp 0.4s ease forwards; opacity: 0;
        }
        @keyframes slideUp { to { opacity: 1; transform: translateY(0); } from { opacity: 0; transform: translateY(20px); } }
        .store-header {
            padding: 12px 16px; display: flex; align-items: center; gap: 12px;
            border-bottom: 1px solid #E0E0E0;
        }
        .store-header .group-check { accent-color: #1976D2; width: 18px; height: 18px; cursor: pointer; }
        .store-header .store-icon { color: #1976D2; font-size: 18px; }
        .store-header .store-name { flex: 1; font-weight: 700; font-size: 14px; color: #0D47A1; }
        .store-header .edit-btn { color: #999; font-size: 14px; cursor: pointer; font-weight: 500; }
        .store-header .edit-btn:hover { color: #1976D2; }

        /* Cart Item */
        .cart-item {
            padding: 12px 16px; display: flex; align-items: center; gap: 12px;
            border-bottom: 1px solid #F5F5F5; transition: background 0.2s;
        }
        .cart-item:last-child { border-bottom: none; }
        .cart-item:hover { background: #FAFAFA; }
        .cart-item .item-check { accent-color: #1976D2; width: 18px; height: 18px; cursor: pointer; }
        .cart-item .item-img {
            width: 72px; height: 72px; border-radius: 12px; object-fit: cover;
            background: #E3F2FD; flex-shrink: 0;
        }
        .cart-item .item-info { flex: 1; min-width: 0; }
        .cart-item .item-name { font-weight: 600; font-size: 14px; color: #0D47A1; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .cart-item .item-variant { font-size: 11px; color: #1976D2; font-weight: 600; margin-top: 2px; }
        .cart-item .item-price { font-size: 15px; font-weight: 700; color: #4CAF50; margin-top: 4px; }
        .cart-item .item-unit { font-size: 11px; color: #999; }

        /* Quantity Control */
        .qty-control {
            display: flex; align-items: center; gap: 0;
            border: 1px solid #E0E0E0; border-radius: 8px; overflow: hidden;
        }
        .qty-btn {
            width: 32px; height: 32px; border: none; background: #F5F5F5;
            cursor: pointer; font-size: 16px; color: #333; display: flex;
            align-items: center; justify-content: center; transition: background 0.2s;
        }
        .qty-btn:hover { background: #E3F2FD; }
        .qty-btn:disabled { opacity: 0.3; cursor: not-allowed; }
        .qty-val { width: 36px; text-align: center; font-weight: 600; font-size: 14px; border: none; outline: none; background: white; }

        /* Delete button */
        .delete-btn {
            width: 32px; height: 32px; border: none; background: transparent;
            color: #EF4444; cursor: pointer; border-radius: 8px; font-size: 16px;
            display: none; align-items: center; justify-content: center; transition: all 0.2s;
        }
        .delete-btn:hover { background: #FEE2E2; }
        .editing .delete-btn { display: flex; }

        /* Footer */
        .cart-footer {
            background: white; padding: 16px 20px;
            box-shadow: 0 -5px 20px rgba(0,0,0,0.05);
            display: flex; align-items: center; gap: 16px;
        }
        .select-all { display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 13px; color: #666; }
        .select-all input { accent-color: #1976D2; width: 18px; height: 18px; }
        .footer-price-area { flex: 1; text-align: right; }
        .footer-price-area .label { font-size: 12px; color: #999; }
        .footer-price-area .total { font-size: 18px; font-weight: 800; color: #0D47A1; }
        .checkout-btn {
            padding: 12px 28px; border: none; border-radius: 14px;
            background: linear-gradient(135deg, #1976D2, #1565C0);
            color: white; font-weight: 700; font-size: 14px; cursor: pointer;
            transition: all 0.3s; box-shadow: 0 4px 12px rgba(25,118,210,0.3);
        }
        .checkout-btn:hover { transform: translateY(-2px); box-shadow: 0 6px 16px rgba(25,118,210,0.4); }
        .checkout-btn:disabled { opacity: 0.5; cursor: not-allowed; transform: none; box-shadow: none; }
        .checkout-btn .count-badge {
            display: inline-flex; align-items: center; justify-content: center;
            background: rgba(255,255,255,0.3); border-radius: 8px; padding: 2px 8px;
            font-size: 12px; margin-left: 8px;
        }

        /* Empty State */
        .empty-state {
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            padding: 80px 20px; text-align: center; animation: fadeIn 0.5s ease;
        }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        .empty-icon {
            width: 120px; height: 120px; border-radius: 50%;
            background: rgba(25,118,210,0.1); display: flex; align-items: center;
            justify-content: center; font-size: 56px; color: #1976D2; margin-bottom: 24px;
        }
        .empty-state h2 { font-size: 18px; color: #0D47A1; margin-bottom: 12px; }
        .empty-state p { font-size: 14px; color: #999; line-height: 1.5; margin-bottom: 32px; }
        .shop-btn {
            padding: 14px 32px; border: none; border-radius: 25px;
            background: #1976D2; color: white; font-weight: 600; font-size: 14px;
            cursor: pointer; transition: all 0.3s;
            box-shadow: 0 8px 16px rgba(25,118,210,0.4);
        }
        .shop-btn:hover { transform: translateY(-2px); }

        /* Loading */
        .loading-center { display: flex; align-items: center; justify-content: center; padding: 80px; }
        .spinner { width: 40px; height: 40px; border: 3px solid #E3F2FD; border-top-color: #1976D2; border-radius: 50%; animation: spin 0.8s linear infinite; }
        @keyframes spin { to { transform: rotate(360deg); } }

        /* Toast */
        .toast-container { position: fixed; top: 20px; right: 20px; z-index: 9999; display: flex; flex-direction: column; gap: 12px; }
        .iwak-toast { min-width: 300px; max-width: 380px; background: white; border-radius: 12px; padding: 14px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); display: flex; align-items: flex-start; gap: 12px; transform: translateX(120%); opacity: 0; transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); border-left: 4px solid #1565C0; }
        .iwak-toast.show { transform: translateX(0); opacity: 1; }
        .iwak-toast.error { border-color: #EF4444; }
        .iwak-toast.success { border-color: #10B981; }
        .toast-icon { font-size: 18px; margin-top: 2px; }
        .iwak-toast.error .toast-icon { color: #EF4444; }
        .iwak-toast.success .toast-icon { color: #10B981; }
        .toast-content { flex: 1; }
        .toast-title { font-weight: 700; color: #1e293b; font-size: 14px; margin-bottom: 2px; }
        .toast-message { font-size: 12px; color: #64748b; }

        /* Delete Confirm Modal */
        .modal-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 999; align-items: center; justify-content: center; backdrop-filter: blur(4px); }
        .modal-overlay.active { display: flex; }
        .modal-box { background: white; border-radius: 24px; padding: 24px; max-width: 340px; width: 90%; text-align: center; animation: popIn 0.3s ease; }
        @keyframes popIn { from { transform: scale(0.8); opacity: 0; } to { transform: scale(1); opacity: 1; } }
        .modal-box .modal-icon { width: 64px; height: 64px; border-radius: 50%; background: linear-gradient(135deg, #EF5350, #C62828); display: flex; align-items: center; justify-content: center; margin: 0 auto 14px; color: white; font-size: 30px; }
        .modal-box h3 { font-size: 20px; color: #1e293b; margin-bottom: 8px; }
        .modal-box p { font-size: 14px; color: #64748b; margin-bottom: 20px; line-height: 1.5; }
        .modal-actions { display: flex; gap: 12px; }
        .modal-actions button { flex: 1; padding: 12px; border-radius: 12px; font-weight: 600; font-size: 14px; cursor: pointer; transition: all 0.2s; }
        .modal-cancel { background: #F1F5F9; border: none; color: #64748b; }
        .modal-cancel:hover { background: #E2E8F0; }
        .modal-confirm { background: linear-gradient(135deg, #EF5350, #C62828); border: none; color: white; }
        .modal-confirm:hover { transform: translateY(-1px); }

        @media (max-width: 600px) {
            .page-header { padding: 12px 16px; }
            .cart-footer { flex-wrap: wrap; padding: 12px 16px; gap: 12px; }
            .footer-price-area { order: -1; text-align: left; }
            .checkout-btn { width: 100%; text-align: center; padding: 14px; }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="page-header">
        <a href="/fishmarket" class="back-btn"><i class="fas fa-arrow-left"></i></a>
        <div class="header-icon"><i class="fas fa-shopping-cart"></i></div>
        <div class="header-info">
            <h1>Keranjang Belanja</h1>
            <span id="itemCount">0 item</span>
        </div>
    </div>

    <!-- Content -->
    <div class="content" id="cartContent">
        <div class="loading-center"><div class="spinner"></div></div>
    </div>

    <!-- Footer -->
    <div class="cart-footer" id="cartFooter" style="display: none;">
        <label class="select-all">
            <input type="checkbox" id="selectAll" onchange="toggleSelectAll()">
            <span>Semua</span>
        </label>
        <div class="footer-price-area">
            <div class="label">Total</div>
            <div class="total" id="totalPrice">Rp 0</div>
        </div>
        <button class="checkout-btn" id="checkoutBtn" onclick="goCheckout()" disabled>
            Checkout <span class="count-badge" id="selectedBadge">0</span>
        </button>
    </div>

    <!-- Delete Modal -->
    <div class="modal-overlay" id="deleteModal">
        <div class="modal-box">
            <div class="modal-icon"><i class="fas fa-trash-alt"></i></div>
            <h3>Hapus Item?</h3>
            <p id="deleteModalText">Yakin ingin menghapus item ini dari keranjang?</p>
            <div class="modal-actions">
                <button class="modal-cancel" onclick="closeDeleteModal()">Batal</button>
                <button class="modal-confirm" id="confirmDeleteBtn">Hapus</button>
            </div>
        </div>
    </div>

    <div class="toast-container" id="toast-container"></div>

    <script>
        let cartItems = [];
        let selectedItems = [];
        let quantities = [];
        let editingStores = new Set();

        function getToken() {
            return localStorage.getItem('auth_token') || sessionStorage.getItem('auth_token');
        }

        function formatRupiah(num) {
            return 'Rp ' + Math.round(num).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        function getImageUrl(product) {
            if (!product || !product.gambar) return '';
            let gambar = product.gambar;
            if (typeof gambar === 'string') {
                try { gambar = JSON.parse(gambar); } catch(e) { return '/storage/' + gambar; }
            }
            if (Array.isArray(gambar) && gambar.length > 0) return '/storage/' + gambar[0];
            return '';
        }

        function getProduct(item) { return item.product || {}; }
        function getVariant(item) { return item.variant || null; }

        function getUnitPrice(item) {
            const v = getVariant(item);
            if (v && v.harga) return parseFloat(v.harga);
            const p = getProduct(item);
            return parseFloat(p.harga || 0);
        }

        function getStock(item) {
            const v = getVariant(item);
            if (v && v.stok !== undefined) return parseInt(v.stok);
            return parseInt(getProduct(item).stok || 0);
        }

        async function fetchCart() {
            try {
                const res = await authenticatedFetch('/api/cart');
                if (!res) return; // authenticatedFetch handles 401 redirect
                
                const data = await res.json();
                cartItems = data.data?.items || [];
                selectedItems = new Array(cartItems.length).fill(false);
                quantities = cartItems.map(item => {
                    const qty = item.quantity || item.jumlah || 1;
                    return typeof qty === 'number' ? qty : parseInt(qty) || 1;
                });
                renderCart();
            } catch(e) {
                showToast('Gagal memuat keranjang', 'error');
            }
        }

        function renderCart() {
            const content = document.getElementById('cartContent');
            const footer = document.getElementById('cartFooter');
            document.getElementById('itemCount').textContent = cartItems.length + ' item';

            if (cartItems.length === 0) {
                footer.style.display = 'none';
                content.innerHTML = `
                    <div class="empty-state">
                        <div class="empty-icon"><i class="fas fa-shopping-cart"></i></div>
                        <h2>Keranjang Kosong</h2>
                        <p>Belum ada produk di keranjang Anda.<br>Mulai berbelanja sekarang!</p>
                        <button class="shop-btn" onclick="window.location.href='/fishmarket'"><i class="fas fa-shopping-bag"></i> Mulai Belanja</button>
                    </div>`;
                return;
            }

            footer.style.display = 'flex';

            // Group by seller
            const groups = {};
            cartItems.forEach((item, i) => {
                const p = item.product || {};
                const seller = p.seller?.nama_toko || p.seller?.name || p.seller?.nama || 'Toko Lainnya';
                if (!groups[seller]) groups[seller] = [];
                groups[seller].push(i);
            });

            let html = '';
            let delay = 0;
            for (const [seller, indices] of Object.entries(groups)) {
                const allSelected = indices.every(i => selectedItems[i]);
                const isEditing = editingStores.has(seller);
                html += `<div class="store-group ${isEditing ? 'editing' : ''}" style="animation-delay: ${delay}ms">
                    <div class="store-header">
                        <input type="checkbox" class="group-check" ${allSelected ? 'checked' : ''} onchange="toggleGroup('${seller.replace(/'/g, "\\'")}', this.checked)">
                        <i class="fas fa-store store-icon"></i>
                        <span class="store-name">${seller}</span>
                        <span class="edit-btn" onclick="toggleEdit('${seller.replace(/'/g, "\\'")}')">${isEditing ? 'Selesai' : 'Ubah'}</span>
                    </div>`;

                indices.forEach(i => {
                    const item = cartItems[i];
                    const p = getProduct(item);
                    const v = getVariant(item);
                    const price = getUnitPrice(item);
                    const stock = getStock(item);
                    const qty = quantities[i];
                    const imgUrl = getImageUrl(p);
                    const variantName = v?.nama || item.nama_varian || '';

                    html += `<div class="cart-item">
                        <input type="checkbox" class="item-check" ${selectedItems[i] ? 'checked' : ''} onchange="toggleItem(${i})">
                        <img class="item-img" src="${imgUrl || '/images/placeholder-fish.png'}" alt="${p.nama || ''}" onerror="this.src='/images/placeholder-fish.png'">
                        <div class="item-info">
                            <div class="item-name">${p.nama || 'Produk'}</div>
                            ${variantName ? `<div class="item-variant">Varian: ${variantName}</div>` : ''}
                            <div class="item-price">${formatRupiah(price)}<span class="item-unit">/kg</span></div>
                        </div>
                        <div class="qty-control">
                            <button class="qty-btn" onclick="changeQty(${i}, -1)" ${qty <= 1 ? 'disabled' : ''}>−</button>
                            <input class="qty-val" value="${qty}" readonly>
                            <button class="qty-btn" onclick="changeQty(${i}, 1)" ${qty >= stock ? 'disabled' : ''}>+</button>
                        </div>
                        <button class="delete-btn" onclick="showDeleteModal(${i})"><i class="fas fa-trash"></i></button>
                    </div>`;
                });
                html += '</div>';
                delay += 100;
            }
            content.innerHTML = html;
            updateFooter();
        }

        function toggleItem(index) {
            selectedItems[index] = !selectedItems[index];
            renderCart();
        }

        function toggleGroup(seller, checked) {
            const groups = {};
            cartItems.forEach((item, i) => {
                const p = item.product || {};
                const s = p.seller?.nama_toko || p.seller?.name || p.seller?.nama || 'Toko Lainnya';
                if (!groups[s]) groups[s] = [];
                groups[s].push(i);
            });
            if (groups[seller]) {
                groups[seller].forEach(i => selectedItems[i] = checked);
            }
            renderCart();
        }

        function toggleSelectAll() {
            const allChecked = selectedItems.every(v => v);
            selectedItems = selectedItems.map(() => !allChecked);
            renderCart();
            document.getElementById('selectAll').checked = !allChecked;
        }

        function toggleEdit(seller) {
            if (editingStores.has(seller)) editingStores.delete(seller);
            else editingStores.add(seller);
            renderCart();
        }

        async function changeQty(index, delta) {
            const newQty = quantities[index] + delta;
            if (newQty < 1) return;
            const stock = getStock(cartItems[index]);
            if (newQty > stock) { showToast(`Jumlah melebihi stok (${stock} kg)`, 'error'); return; }

            const oldQty = quantities[index];
            quantities[index] = newQty;
            cartItems[index].jumlah = newQty;
            renderCart();

            try {
                const res = await authenticatedFetch(`/api/cart/${cartItems[index].id}`, {
                    method: 'PUT',
                    body: JSON.stringify({ jumlah: newQty })
                });
                if (!res || !res.ok) { quantities[index] = oldQty; cartItems[index].jumlah = oldQty; renderCart(); showToast('Gagal mengupdate jumlah', 'error'); }
            } catch(e) { quantities[index] = oldQty; cartItems[index].jumlah = oldQty; renderCart(); showToast('Error update jumlah', 'error'); }
        }

        let deleteIndex = -1;
        function showDeleteModal(index) {
            deleteIndex = index;
            const name = getProduct(cartItems[index]).nama || 'Produk';
            document.getElementById('deleteModalText').textContent = `Yakin ingin menghapus "${name}" dari keranjang?`;
            document.getElementById('deleteModal').classList.add('active');
            document.getElementById('confirmDeleteBtn').onclick = () => confirmDelete();
        }
        function closeDeleteModal() { document.getElementById('deleteModal').classList.remove('active'); deleteIndex = -1; }

        async function confirmDelete() {
            if (deleteIndex < 0) return;
            const id = cartItems[deleteIndex].id;
            cartItems.splice(deleteIndex, 1);
            selectedItems.splice(deleteIndex, 1);
            quantities.splice(deleteIndex, 1);
            closeDeleteModal();
            renderCart();

            try {
                const res = await authenticatedFetch(`/api/cart/${id}`, { method: 'DELETE' });
                if (res && res.ok) showToast('Item berhasil dihapus', 'success');
                else { fetchCart(); showToast('Gagal menghapus item', 'error'); }
            } catch(e) { fetchCart(); showToast('Error menghapus', 'error'); }
        }

        function updateFooter() {
            let total = 0, count = 0;
            selectedItems.forEach((sel, i) => {
                if (sel) { total += getUnitPrice(cartItems[i]) * quantities[i]; count++; }
            });
            document.getElementById('totalPrice').textContent = formatRupiah(total);
            document.getElementById('selectedBadge').textContent = count;
            document.getElementById('checkoutBtn').disabled = count === 0;
            document.getElementById('selectAll').checked = selectedItems.length > 0 && selectedItems.every(v => v);
        }

        function goCheckout() {
            const selected = [];
            selectedItems.forEach((sel, i) => { if (sel) selected.push(cartItems[i]); });
            if (selected.length === 0) return;
            sessionStorage.setItem('checkout_items', JSON.stringify(selected));
            sessionStorage.setItem('checkout_count', selected.length);
            window.location.href = '/checkout';
        }

        function showToast(message, type = 'info') {
            let container = document.getElementById('toast-container');
            const icons = { success: 'fas fa-check-circle', error: 'fas fa-exclamation-circle', info: 'fas fa-info-circle' };
            const titles = { success: 'Berhasil', error: 'Oops!', info: 'Info' };
            const toast = document.createElement('div');
            toast.className = `iwak-toast ${type}`;
            toast.innerHTML = `<div class="toast-icon"><i class="${icons[type] || icons.info}"></i></div><div class="toast-content"><div class="toast-title">${titles[type] || titles.info}</div><div class="toast-message">${message}</div></div>`;
            container.appendChild(toast);
            void toast.offsetWidth;
            toast.classList.add('show');
            setTimeout(() => { toast.classList.remove('show'); setTimeout(() => toast.remove(), 400); }, 3000);
        }

        // Init
        document.addEventListener('DOMContentLoaded', fetchCart);
    </script>
</body>
</html>
