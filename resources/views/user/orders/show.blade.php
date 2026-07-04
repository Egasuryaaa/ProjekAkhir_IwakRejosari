<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan - IwakMart</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="/js/auth.js"></script>
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'Inter',sans-serif;background:#F4F7FB;min-height:100vh;display:flex;flex-direction:column}
        
        .page-header{
            background:linear-gradient(135deg,#1E88E5,#1565C0);
            padding:16px 24px;
            display:flex;
            align-items:center;
            gap:16px;
            color:white;
            position:relative;
            overflow:hidden;
            height:70px;
        }
        .back-btn{
            width:36px;
            height:36px;
            border-radius:12px;
            background:rgba(255,255,255,0.15);
            border:1px solid rgba(255,255,255,0.3);
            color:white;
            display:flex;
            align-items:center;
            justify-content:center;
            cursor:pointer;
            transition:all .2s;
            z-index:1;
            border:none;
        }
        .header-title{
            flex:1;
            text-align:center;
            font-size:18px;
            font-weight:700;
            z-index:1;
            margin-right:36px; /* offset for centering */
        }
        
        .content{
            flex:1;
            padding:16px;
            overflow-y:auto;
            padding-bottom:100px; /* space for bottom sheet */
        }
        
        .premium-card{
            background:white;
            border-radius:20px;
            margin-bottom:16px;
            box-shadow:0 4px 16px rgba(0,0,0,0.04);
            border:1px solid rgba(0,0,0,0.03);
            overflow:hidden;
        }
        .card-header{
            padding:16px 20px;
            border-bottom:1px solid #F0F0F0;
            display:flex;
            align-items:center;
            gap:10px;
            font-weight:700;
            color:#1565C0;
            font-size:15px;
        }
        .card-body{
            padding:16px 20px;
        }
        
        .status-badge{
            display:inline-flex;
            align-items:center;
            gap:8px;
            padding:8px 16px;
            border-radius:12px;
            font-weight:700;
            font-size:14px;
        }
        
        .info-row{
            display:flex;
            justify-content:space-between;
            margin-bottom:12px;
            font-size:13px;
        }
        .info-row:last-child{margin-bottom:0;}
        .info-label{color:#777; font-weight:500;}
        .info-value{color:#222; font-weight:600;}
        
        .item-card{
            display:flex;
            gap:12px;
            margin-bottom:16px;
            padding-bottom:16px;
            border-bottom:1px dashed #eee;
        }
        .item-card:last-child{
            margin-bottom:0;
            padding-bottom:0;
            border-bottom:none;
        }
        .item-img{
            width:60px;
            height:60px;
            border-radius:12px;
            object-fit:cover;
            background:#f5f5f5;
        }
        .item-details{flex:1;}
        .item-name{font-weight:700; color:#333; font-size:14px; margin-bottom:4px;}
        .item-variant{font-size:12px; color:#666; margin-bottom:8px;}
        .item-price-row{
            display:flex;
            justify-content:space-between;
            align-items:center;
        }
        .item-price{font-weight:800; color:#1976D2; font-size:14px;}
        .item-qty{font-size:12px; color:#555; font-weight:600;}

        .total-row{
            display:flex;
            justify-content:space-between;
            padding-top:12px;
            margin-top:12px;
            border-top:1px solid #eee;
            font-weight:800;
            color:#2E7D32;
            font-size:16px;
        }
        
        .bottom-sheet{
            position:fixed;
            bottom:0;
            left:0;
            right:0;
            background:white;
            padding:16px 20px;
            box-shadow:0 -5px 20px rgba(0,0,0,0.05);
            display:flex;
            gap:12px;
            z-index:100;
        }
        .btn-action{
            flex:1;
            padding:14px;
            border-radius:14px;
            font-weight:700;
            font-size:14px;
            text-align:center;
            cursor:pointer;
            border:none;
        }
        .btn-primary{
            background:linear-gradient(135deg,#1976D2,#1565C0);
            color:white;
            box-shadow:0 6px 12px rgba(25,118,210,0.2);
        }
        .btn-outline{
            background:transparent;
            border:1.5px solid #1976D2;
            color:#1976D2;
        }
        .btn-danger{
            background:transparent;
            border:1.5px solid #E53935;
            color:#E53935;
        }
        
        #loadingOverlay{
            position:fixed;top:0;left:0;right:0;bottom:0;
            background:#F4F7FB;z-index:999;
            display:flex;align-items:center;justify-content:center;
        }
    </style>
</head>
<body>
    <div class="page-header">
        <button class="back-btn" onclick="goBack()"><i class="fas fa-arrow-left"></i></button>
        <div class="header-title">Detail Pesanan</div>
    </div>
    
    <div id="loadingOverlay"><i class="fas fa-spinner fa-spin" style="font-size:32px; color:#1976D2;"></i></div>
    
    <div class="content" id="orderContent" style="display:none;">
        <!-- Status Card -->
        <div class="premium-card">
            <div class="card-body" style="display:flex; justify-content:space-between; align-items:center;">
                <div>
                    <div style="font-size:12px; color:#888; margin-bottom:4px;">Status Pesanan</div>
                    <div class="status-badge" id="statusBadge">
                        <i class="fas fa-clock"></i> <span>Menunggu</span>
                    </div>
                </div>
                <i class="fas fa-box-open" style="font-size:36px; color:#e0e0e0; opacity:0.5;"></i>
            </div>
        </div>

        <!-- Order Info Card -->
        <div class="premium-card">
            <div class="card-header"><i class="fas fa-receipt"></i> Informasi Pesanan</div>
            <div class="card-body">
                <div class="info-row"><span class="info-label">No. Pesanan</span><span class="info-value" id="orderIdText"></span></div>
                <div class="info-row"><span class="info-label">Tanggal</span><span class="info-value" id="orderDateText"></span></div>
                <div class="info-row"><span class="info-label">Status Pembayaran</span><span class="info-value" style="color:#0D47A1;" id="payStatusText"></span></div>
                <div class="info-row"><span class="info-label">Metode Pembayaran</span><span class="info-value" style="color:#0D47A1;" id="payMethodText"></span></div>
                <div class="info-row"><span class="info-label">Metode Pengiriman</span><span class="info-value" style="color:#0D47A1;" id="shippingMethodText"></span></div>
                <div class="info-row" id="noteRow" style="display:none;"><span class="info-label">Catatan</span><span class="info-value" style="color:#0D47A1; text-align:right;" id="noteText"></span></div>
            </div>
        </div>

        <!-- Courier Chat Card (Injected via JS) -->
        <div id="courierChatContainer" style="display:none; margin-bottom:16px;"></div>

        <!-- Address Card -->
        <div class="premium-card">
            <div class="card-header"><i class="fas fa-map-marker-alt"></i> Alamat Pengiriman</div>
            <div class="card-body">
                <div style="font-weight:700; color:#333; margin-bottom:4px;" id="addrName"></div>
                <div style="font-size:13px; color:#666; margin-bottom:8px;" id="addrPhone"></div>
                <div style="font-size:13px; color:#444; line-height:1.5;" id="addrFull"></div>
            </div>
        </div>

        <!-- Items Card -->
        <div class="premium-card">
            <div class="card-header"><i class="fas fa-shopping-bag"></i> Detail Produk</div>
            <div class="card-body" id="itemsContainer"></div>
        </div>

        <!-- Price Summary Card -->
        <div class="premium-card" style="background:linear-gradient(135deg, #E8F5E8, #C8E6C9); border:2px solid rgba(76,175,80,0.3); box-shadow:0 5px 15px rgba(76,175,80,0.1);">
            <div class="card-body">
                <div style="display:flex; align-items:center; gap:12px; margin-bottom:16px;">
                    <div style="background:rgba(76,175,80,0.2); padding:8px; border-radius:8px;">
                        <i class="fas fa-receipt" style="color:#2E7D32;"></i>
                    </div>
                    <span style="font-weight:700; font-size:16px; color:#2E7D32;">Ringkasan Pembayaran</span>
                </div>
                <div class="info-row"><span class="info-label" style="color:#2E7D32; font-weight:600;">Subtotal</span><span class="info-value" style="color:#2E7D32;" id="subtotalText"></span></div>
                <div class="info-row" id="taxRow" style="display:none;"><span class="info-label" style="color:#2E7D32; font-weight:600;">Pajak</span><span class="info-value" style="color:#2E7D32;" id="taxText"></span></div>
                <div style="margin:16px 0; border-top:2px solid rgba(76,175,80,0.3);"></div>
                <div class="info-row" style="font-size:16px;"><span class="info-label" style="color:#2E7D32; font-weight:800;">Total</span><span class="info-value" style="color:#2E7D32; font-weight:800;" id="grandTotalText"></span></div>
            </div>
        </div>
    </div>
    
    <div class="bottom-sheet" id="bottomSheet" style="display:none;"></div>

    <!-- Review Modal -->
    <div id="reviewModal" class="modal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:2000; align-items:center; justify-content:center;">
        <div style="background:#fff; width:90%; max-width:500px; border-radius:16px; padding:20px; box-shadow:0 10px 25px rgba(0,0,0,0.2);">
            <h3 style="margin-top:0; color:#1976D2; font-weight:700;">Beri Penilaian</h3>
            
            <div id="reviewItemSelection" style="display:none; margin-bottom:16px;">
                <p style="color:#666; font-size:14px; margin-bottom:10px;">Pilih produk untuk diulas:</p>
                <div id="reviewItemContainer" style="display:flex; flex-direction:column; gap:10px;"></div>
            </div>
            
            <form id="reviewForm" onsubmit="submitReview(event)" style="display:none;">
                <input type="hidden" id="reviewProductId" name="produk_id">
                <input type="hidden" id="reviewOrderItemId" name="item_pesanan_id">
                
                <div style="margin-bottom:16px; text-align:center;">
                    <p id="reviewProductName" style="font-weight:600; color:#222; margin-bottom:8px;"></p>
                    <div id="starRating" style="font-size:36px; color:#ccc; cursor:pointer; display:flex; justify-content:center; gap:8px;">
                        <i class="fas fa-star" data-rating="1" onclick="setRating(1)"></i>
                        <i class="fas fa-star" data-rating="2" onclick="setRating(2)"></i>
                        <i class="fas fa-star" data-rating="3" onclick="setRating(3)"></i>
                        <i class="fas fa-star" data-rating="4" onclick="setRating(4)"></i>
                        <i class="fas fa-star" data-rating="5" onclick="setRating(5)"></i>
                    </div>
                    <input type="hidden" id="reviewRating" value="5">
                </div>
                
                <div style="margin-bottom:16px;">
                    <label style="font-size:13px; color:#666; display:block; margin-bottom:6px;">Komentar (Opsional)</label>
                    <textarea id="reviewComment" rows="3" style="width:100%; padding:12px; border:1px solid #e0e0e0; border-radius:12px; font-family:inherit; resize:none; font-size:13px;" placeholder="Bagaimana kualitas produk ini?"></textarea>
                </div>
                
                <div style="display:flex; gap:10px; justify-content:flex-end;">
                    <button type="button" onclick="closeReviewModal()" style="padding:10px 20px; background:#f5f5f5; color:#666; font-weight:600; border:none; border-radius:12px; cursor:pointer;">Batal</button>
                    <button type="submit" id="submitReviewBtn" style="padding:10px 20px; background:linear-gradient(to right, #1976D2, #1565C0); color:#fff; font-weight:600; border:none; border-radius:12px; cursor:pointer;">Kirim Ulasan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const API_BASE_URL = '/api';
        const ORDER_ID = '{{ $orderId }}';
        let orderData = null;

        function getToken(){return localStorage.getItem('auth_token')||sessionStorage.getItem('auth_token');}
        function formatRupiah(n){return 'Rp '+Math.round(n).toString().replace(/\B(?=(\d{3})+(?!\d))/g,'.');}
        function goBack(){
            if(document.referrer) window.history.back();
            else window.location.href='/profile';
        }

        async function init() {
            try {
                // Fetch order summary
                const res = await fetch(`${API_BASE_URL}/orders/${ORDER_ID}`, {
                    headers: { 'Authorization': 'Bearer ' + getToken(), 'Accept': 'application/json' }
                });
                
                if(res.ok) {
                    const data = await res.json();
                    orderData = data.data || data;
                    
                    // Fetch order items (because backend puts them in a separate endpoint)
                    try {
                        const itemsRes = await fetch(`${API_BASE_URL}/orders/${ORDER_ID}/items`, {
                            headers: { 'Authorization': 'Bearer ' + getToken(), 'Accept': 'application/json' }
                        });
                        if (itemsRes.ok) {
                            const itemsData = await itemsRes.json();
                            orderData.items = itemsData.data || itemsData || [];
                        }
                    } catch(e) {
                        console.error('Failed to load items', e);
                    }
                    
                    render();
                } else {
                    alert('Gagal memuat pesanan');
                    goBack();
                }
            } catch(e) {
                console.error('Init Error:', e);
                alert('Terjadi kesalahan: ' + (e.message || 'Jaringan bermasalah'));
                goBack();
            }
        }

        function getStatusInfo(status) {
            status = (status || '').toLowerCase();
            if(['pending', 'menunggu'].includes(status)) return { color: '#FF9800', bg: '#FFF3E0', icon: 'fa-clock', text: 'Menunggu Pembayaran' };
            if(['dibayar', 'paid'].includes(status)) return { color: '#2196F3', bg: '#E3F2FD', icon: 'fa-box-open', text: 'Sedang Diproses' };
            if(['dikirim', 'shipped'].includes(status)) return { color: '#9C27B0', bg: '#F3E5F5', icon: 'fa-truck', text: 'Sedang Dikirim' };
            if(['selesai', 'completed'].includes(status)) return { color: '#4CAF50', bg: '#E8F5E9', icon: 'fa-check-circle', text: 'Pesanan Selesai' };
            if(['dibatalkan', 'cancelled'].includes(status)) return { color: '#F44336', bg: '#FFEBEE', icon: 'fa-times-circle', text: 'Dibatalkan' };
            return { color: '#757575', bg: '#F5F5F5', icon: 'fa-info-circle', text: status.toUpperCase() };
        }

        function render() {
            document.getElementById('loadingOverlay').style.display = 'none';
            document.getElementById('orderContent').style.display = 'block';

            // Status
            const st = getStatusInfo(orderData.status);
            const badge = document.getElementById('statusBadge');
            badge.style.color = st.color;
            badge.style.backgroundColor = st.bg;
            badge.innerHTML = `<i class="fas ${st.icon}"></i> <span>${st.text}</span>`;

            // Order Info
            document.getElementById('orderIdText').textContent = orderData.nomor_pesanan || orderData.id;
            try {
                const d = new Date(orderData.created_at);
                document.getElementById('orderDateText').textContent = orderData.tanggal_pesan_formatted || d.toLocaleDateString('id-ID', {day:'numeric',month:'long',year:'numeric',hour:'2-digit',minute:'2-digit'});
            } catch(e){}
            
            document.getElementById('payStatusText').textContent = orderData.status_pembayaran_label || orderData.status_pembayaran || '-';
            document.getElementById('payMethodText').textContent = orderData.metode_pembayaran_label || orderData.metode_pembayaran || '-';
            document.getElementById('shippingMethodText').textContent = orderData.metode_pengiriman || '-';
            
            if(orderData.catatan) {
                document.getElementById('noteRow').style.display = 'flex';
                document.getElementById('noteText').textContent = orderData.catatan;
            }

            // Courier Chat Card
            const courierContainer = document.getElementById('courierChatContainer');
            if (orderData.can_contact_courier && orderData.courier_chat_template) {
                const template = orderData.courier_chat_template;
                courierContainer.innerHTML = `
                <div class="premium-card" style="margin-bottom:0;">
                    <div class="card-body">
                        <div style="display:flex; align-items:center; gap:8px; margin-bottom:12px;">
                            <i class="fas fa-shipping-fast" style="color:#4CAF50;"></i>
                            <span style="font-weight:700; font-size:16px; color:#4CAF50;">Template Chat Kurir</span>
                            <i class="fas fa-check-circle" style="color:#4CAF50; font-size:20px; margin-left:auto;"></i>
                        </div>
                        <div style="font-size:13px; color:#888; margin-bottom:16px;">Pesanan Anda sudah siap! Hubungi kurir untuk pengiriman.</div>
                        <div style="background:#F5F5F5; padding:12px; border-radius:12px; border:1px solid #E0E0E0; font-size:14px; color:#424242; line-height:1.4; margin-bottom:16px; white-space:pre-wrap;">${template}</div>
                        
                        <div style="display:flex; gap:12px;">
                            <button onclick="copyToClipboard(this)" data-text="${template.replace(/"/g, '&quot;')}" style="flex:1; background:transparent; border:1.5px solid #1976D2; color:#1976D2; padding:12px; border-radius:12px; font-weight:600; cursor:pointer;"><i class="fas fa-copy"></i> Salin</button>
                            <button onclick="openWhatsApp('${template.replace(/"/g, '&quot;')}')" style="flex:1; background:#25D366; border:none; color:white; padding:12px; border-radius:12px; font-weight:600; cursor:pointer;"><i class="fab fa-whatsapp"></i> Chat Kurir</button>
                        </div>
                    </div>
                </div>
                `;
                courierContainer.style.display = 'block';
            } else {
                courierContainer.style.display = 'none';
            }

            // Address
            const addr = orderData.address || orderData.alamat || {};
            document.getElementById('addrName').textContent = addr.nama_penerima || addr.name || '-';
            document.getElementById('addrPhone').textContent = addr.telepon || addr.phone || '-';
            document.getElementById('addrFull').textContent = addr.alamat_lengkap || addr.address || '-';

            // Items
            const items = orderData.items || orderData.order_items || [];
            document.getElementById('itemsContainer').innerHTML = items.map(it => {
                let imgUrl = it.product?.image_url || it.image_url || '';
                
                try {
                    let rawGambar = it.produk?.gambar || it.product?.gambar || it.gambar;
                    if (rawGambar) {
                        if (Array.isArray(rawGambar)) {
                            if (rawGambar.length > 0) imgUrl = rawGambar[0];
                        } else if (typeof rawGambar === 'string') {
                            if (rawGambar.startsWith('[')) {
                                let arr = JSON.parse(rawGambar);
                                if (Array.isArray(arr) && arr.length > 0) imgUrl = arr[0];
                            } else {
                                imgUrl = rawGambar;
                            }
                        }
                    }
                } catch(e) {}

                imgUrl = (typeof imgUrl === 'string') ? imgUrl.trim() : '';
                if(imgUrl && !imgUrl.startsWith('http')) imgUrl = '/storage/' + imgUrl;
                
                return `
                <div class="item-card">
                    ${imgUrl ? `<img src="${imgUrl}" class="item-img">` : `<div class="item-img" style="display:flex;align-items:center;justify-content:center;color:#ccc;"><i class="fas fa-image"></i></div>`}
                    <div class="item-details">
                        <div class="item-name">${it.nama_produk || it.product?.nama || it.product?.name || it.produk?.nama || 'Produk'}</div>
                        ${it.nama_varian ? `<div class="item-variant">Varian: ${it.nama_varian}</div>` : ''}
                        <div class="item-price-row">
                            <div class="item-price">${formatRupiah(it.harga || it.price || 0)}</div>
                            <div class="item-qty">${it.jumlah || it.quantity || 1}x</div>
                        </div>
                    </div>
                </div>`;
            }).join('');

            // Price Summary
            document.getElementById('subtotalText').textContent = orderData.subtotal_formatted || formatRupiah(orderData.subtotal || 0);
            if(orderData.pajak > 0) {
                document.getElementById('taxRow').style.display = 'flex';
                document.getElementById('taxText').textContent = orderData.pajak_formatted || formatRupiah(orderData.pajak);
            }
            document.getElementById('grandTotalText').textContent = orderData.total_formatted || formatRupiah(orderData.total_amount || orderData.total_harga || orderData.total || 0);

            // Bottom Sheet Actions
            renderActions(st.text);
        }

        function canReviewAnyItem() {
            const st = (orderData.status || '').toLowerCase();
            const items = orderData.items || [];
            if (!['dibayar', 'paid', 'diproses', 'dikirim', 'selesai'].includes(st)) return false;
            return items.some(item => item.has_review !== true);
        }

        function openReviewFlow() {
            const items = orderData.items || [];
            const unreviewed = items.filter(item => item.has_review !== true);
            
            if(unreviewed.length === 1) {
                showReviewForm(unreviewed[0]);
            } else if (unreviewed.length > 1) {
                showReviewItemSelection(unreviewed);
            } else {
                return;
            }
            
            document.getElementById('reviewModal').style.display = 'flex';
        }

        function showReviewItemSelection(items) {
            document.getElementById('reviewForm').style.display = 'none';
            document.getElementById('reviewItemSelection').style.display = 'block';
            
            const container = document.getElementById('reviewItemContainer');
            container.innerHTML = items.map(item => {
                const name = item.nama_produk || item.product?.nama || item.produk?.nama || 'Produk';
                return `<button type="button" onclick='showReviewForm(${JSON.stringify(item).replace(/'/g, "&apos;")})' style="padding:14px; background:#fafafa; border:1px solid #eee; border-radius:12px; text-align:left; cursor:pointer; font-weight:500; color:#333; transition:all 0.2s;"><i class="fas fa-box" style="color:#1976D2; margin-right:8px;"></i> ${name}</button>`;
            }).join('');
        }

        function showReviewForm(item) {
            document.getElementById('reviewItemSelection').style.display = 'none';
            document.getElementById('reviewForm').style.display = 'block';
            
            document.getElementById('reviewProductId').value = item.produk_id || item.product_id || item.product?.id || '';
            document.getElementById('reviewOrderItemId').value = item.id || item.order_item_id || '';
            
            document.getElementById('reviewProductName').textContent = item.nama_produk || item.product?.nama || item.produk?.nama || 'Produk';
            setRating(5);
            document.getElementById('reviewComment').value = '';
        }

        function setRating(rating) {
            document.getElementById('reviewRating').value = rating;
            const stars = document.getElementById('starRating').children;
            for(let i=0; i<stars.length; i++) {
                if(i < rating) {
                    stars[i].style.color = '#FF9800';
                } else {
                    stars[i].style.color = '#e0e0e0';
                }
            }
        }

        function closeReviewModal() {
            document.getElementById('reviewModal').style.display = 'none';
        }

        async function submitReview(e) {
            e.preventDefault();
            const btn = document.getElementById('submitReviewBtn');
            btn.textContent = 'Mengirim...';
            btn.disabled = true;
            
            try {
                const formData = new FormData();
                formData.append('produk_id', document.getElementById('reviewProductId').value);
                formData.append('item_pesanan_id', document.getElementById('reviewOrderItemId').value);
                formData.append('rating', document.getElementById('reviewRating').value);
                
                const komentar = document.getElementById('reviewComment').value.trim();
                if(komentar) formData.append('komentar', komentar);
                
                const response = await fetch('/api/reviews', {
                    method: 'POST',
                    headers: {
                        'Authorization': 'Bearer ' + getToken(),
                        'Accept': 'application/json'
                    },
                    body: formData
                });
                
                if(response.ok) {
                    closeReviewModal();
                    alert('Ulasan berhasil dikirim! Terima kasih.');
                    location.reload();
                } else {
                    const data = await response.json();
                    alert(data.message || 'Gagal mengirim ulasan');
                }
            } catch(err) {
                console.error(err);
                alert('Terjadi kesalahan saat mengirim ulasan');
            } finally {
                btn.textContent = 'Kirim Ulasan';
                btn.disabled = false;
            }
        }

        function renderActions(statusText) {
            const bs = document.getElementById('bottomSheet');
            let btns = '';
            const st = (orderData.status || '').toLowerCase();
            
            if(['pending', 'menunggu'].includes(st)) {
                btns = `
                    <button class="btn-action btn-danger" onclick="cancelOrder()">Batalkan Pesanan</button>
                    <button class="btn-action btn-primary" onclick="payNow()">Bayar Sekarang</button>
                `;
            } else if(['dibayar', 'paid', 'diproses', 'dikirim'].includes(st)) {
                btns = `
                    <button class="btn-action btn-outline" onclick="contactSeller()"><i class="fas fa-comment-dots"></i> Hubungi Penjual</button>
                    ${canReviewAnyItem() ? `<button class="btn-action" style="background:linear-gradient(to right, #FFB300, #FF9800); color:white; border:none; box-shadow:0 4px 8px rgba(255,179,0,0.3);" onclick="openReviewFlow()"><i class="fas fa-star"></i> Beri Penilaian</button>` : ''}
                    <button class="btn-action btn-primary" onclick="completeOrder()">Pesanan Diterima</button>
                `;
            } else {
                btns = `
                    <button class="btn-action btn-primary" onclick="buyAgain()">Beli Lagi</button>
                    ${canReviewAnyItem() ? `<button class="btn-action" style="background:linear-gradient(to right, #FFB300, #FF9800); color:white; border:none; box-shadow:0 4px 8px rgba(255,179,0,0.3);" onclick="openReviewFlow()"><i class="fas fa-star"></i> Beri Penilaian</button>` : ''}
                `;
            }
            
            if(btns) {
                bs.innerHTML = btns;
                bs.style.display = 'flex';
                document.getElementById('orderContent').style.paddingBottom = '80px';
            }
        }

        function payNow() {
            // Re-store payment data if available and redirect to instruction
            if (orderData.payment_data || orderData.payment_info) {
                sessionStorage.setItem('payment_data', JSON.stringify(orderData.payment_data || orderData.payment_info));
                sessionStorage.setItem('order_data', JSON.stringify(orderData));
                window.location.href = '/payment/instruction';
            } else {
                // Fetch payment url from checkout or simply redirect
                window.location.href = '/payment/instruction';
            }
        }
        
        async function cancelOrder() {
            if(!confirm('Yakin ingin membatalkan pesanan ini?')) return;
            try {
                await fetch(`${API_BASE_URL}/orders/${ORDER_ID}/cancel`, {
                    method:'POST',
                    headers: {'Authorization':'Bearer '+getToken(), 'Accept':'application/json'}
                });
                window.location.reload();
            } catch(e){}
        }

        async function completeOrder() {
            if(!confirm('Pesanan sudah Anda terima dengan baik?')) return;
            try {
                await fetch(`${API_BASE_URL}/orders/${ORDER_ID}/complete`, {
                    method:'POST',
                    headers: {'Authorization':'Bearer '+getToken(), 'Accept':'application/json'}
                });
                window.location.reload();
            } catch(e){}
        }

        function contactSeller() {
            alert('Fitur chat belum tersedia di web, silakan gunakan aplikasi IwakMart Flutter!');
        }

        function buyAgain() {
            window.location.href = '/fishmarket';
        }

        function copyToClipboard(btn) {
            const text = btn.getAttribute('data-text');
            navigator.clipboard.writeText(text).then(() => {
                const originalHtml = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-check"></i> Tersalin!';
                setTimeout(() => btn.innerHTML = originalHtml, 2000);
            });
        }

        function openWhatsApp(text) {
            const courierPhone = '6281335190701';
            const encodedText = encodeURIComponent(text);
            window.open(`https://wa.me/${courierPhone}?text=${encodedText}`, '_blank');
        }

        document.addEventListener('DOMContentLoaded', init);
    </script>
</body>
</html>
