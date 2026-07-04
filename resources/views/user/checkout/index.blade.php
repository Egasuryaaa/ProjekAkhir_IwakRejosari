<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Checkout - IwakMart</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="/js/auth.js"></script>
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'Inter',sans-serif;background:#F0F8FF;min-height:100vh;display:flex;flex-direction:column}
        .page-header{background:linear-gradient(135deg,#1565C0,#0D47A1,#002171);padding:16px 24px;box-shadow:0 2px 8px rgba(0,0,0,0.2);display:flex;align-items:center;gap:16px}
        .back-btn{width:36px;height:36px;border-radius:12px;background:rgba(255,255,255,0.15);border:1px solid rgba(255,255,255,0.3);color:white;display:flex;align-items:center;justify-content:center;cursor:pointer;text-decoration:none;transition:all .2s}
        .back-btn:hover{background:rgba(255,255,255,0.25)}
        .header-icon{width:42px;height:42px;border-radius:12px;background:rgba(255,255,255,0.15);display:flex;align-items:center;justify-content:center;color:white;font-size:20px}
        .header-info h1{color:white;font-size:16px;font-weight:700}
        .header-info span{color:rgba(255,255,255,0.8);font-size:11px}
        .content{flex:1;padding:16px;overflow-y:auto}
        .card{background:white;border-radius:16px;margin-bottom:16px;box-shadow:0 4px 10px rgba(0,0,0,0.05);overflow:hidden;animation:slideUp .4s ease forwards;opacity:0}
        @keyframes slideUp{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}
        .card-header{padding:14px 16px;display:flex;align-items:center;gap:10px;border-bottom:1px solid #F0F0F0}
        .card-header i{color:#1976D2;font-size:18px}
        .card-header span{font-weight:700;font-size:14px;color:#0D47A1}
        .card-body{padding:16px}
        .address-item{padding:12px;border:2px solid #E0E0E0;border-radius:12px;margin-bottom:10px;cursor:pointer;transition:all .2s}
        .address-item.selected{border-color:#1976D2;background:#E3F2FD}
        .address-item .addr-name{font-weight:700;font-size:14px;color:#0D47A1}
        .address-item .addr-detail{font-size:12px;color:#666;margin-top:4px}
        .address-item .addr-phone{font-size:12px;color:#999;margin-top:2px}
        .order-row{display:flex;align-items:center;gap:12px;padding:8px 0;border-bottom:1px solid #F5F5F5}
        .order-row:last-child{border:none}
        .order-row img{width:40px;height:40px;border-radius:8px;object-fit:cover;background:#E3F2FD}
        .order-row .info{flex:1;min-width:0}
        .order-row .info .name{font-weight:600;font-size:13px;color:#0D47A1}
        .order-row .info .variant{font-size:11px;color:#1976D2;font-weight:600}
        .order-row .info .unit{font-size:11px;color:#999}
        .order-row .subtotal{font-weight:700;font-size:13px;color:#4CAF50;white-space:nowrap}
        .shipping-option{padding:12px;border:2px solid #E0E0E0;border-radius:12px;margin-bottom:10px;cursor:pointer;display:flex;align-items:center;gap:12px;transition:all .2s}
        .shipping-option.selected{border-color:#1976D2;background:#E3F2FD}
        .shipping-option i{font-size:20px;color:#1976D2}
        .shipping-option .ship-name{font-weight:600;font-size:14px;color:#333}
        .shipping-option .ship-desc{font-size:11px;color:#999}
        .payment-group{margin-bottom:12px}
        .payment-group-title{font-weight:700;font-size:14px;color:#0D47A1;margin-bottom:12px;display:flex;align-items:center;gap:8px;cursor:pointer;padding:12px 16px;background:#F8FAFC;border-radius:12px;border:1px solid #E2E8F0}
        .payment-channel{padding:14px 16px;border:1px solid rgba(158,158,158,0.3);border-radius:12px;margin-bottom:10px;cursor:pointer;display:flex;align-items:center;gap:12px;transition:all .2s;background:transparent}
        .payment-channel.selected{border-color:#1976D2;border-width:2px;background:rgba(25,118,210,0.05)}
        .payment-channel-icon{font-size:24px;color:#1976D2;width:32px;text-align:center}
        .payment-channel-info{flex:1}
        .payment-channel .ch-name{font-weight:600;font-size:14px;color:#0D47A1;display:block}
        .payment-channel .ch-desc{font-size:12px;color:#666;display:block;margin-top:2px}
        .payment-channel .radio-btn{width:20px;height:20px;border-radius:50%;border:2px solid #999;display:flex;align-items:center;justify-content:center;transition:all .2s}
        .payment-channel.selected .radio-btn{border-color:#1976D2}
        .payment-channel.selected .radio-btn::after{content:'';width:10px;height:10px;border-radius:50%;background:#1976D2}
        textarea.notes{width:100%;border:1px solid rgba(158,158,158,0.3);border-radius:12px;padding:12px;font-family:inherit;font-size:14px;resize:vertical;min-height:80px;outline:none;background:#F8FBFF}
        textarea.notes:focus{border-color:#1976D2;border-width:2px}
        .summary-row{display:flex;justify-content:space-between;padding:6px 0;font-size:14px;color:#666}
        .summary-row.total{font-weight:800;font-size:16px;color:#0D47A1;border-top:2px solid #E3F2FD;padding-top:12px;margin-top:8px}
        .summary-row .green{color:#4CAF50;font-weight:700}
        .checkout-footer{background:white;padding:16px 24px;box-shadow:0 -5px 20px rgba(0,0,0,0.05);display:flex;align-items:center;gap:16px;border-radius:24px 24px 0 0}
        .footer-total{flex:1}
        .footer-total .label{font-size:13px;color:#666;margin-bottom:4px}
        .footer-total .amount{font-size:20px;font-weight:800;color:#4CAF50}
        .pay-btn{padding:14px 24px;border:none;border-radius:16px;background:linear-gradient(135deg,#1976D2,#0D47A1);color:white;font-weight:700;font-size:15px;cursor:pointer;transition:all .3s;box-shadow:0 6px 12px rgba(25,118,210,0.3);display:flex;align-items:center;justify-content:center;gap:8px}
        .pay-btn:hover{transform:translateY(-2px);box-shadow:0 8px 16px rgba(25,118,210,0.4)}
        .pay-btn:disabled{background:#E0E0E0;color:#9E9E9E;cursor:not-allowed;transform:none;box-shadow:none}
        .loading-center{display:flex;align-items:center;justify-content:center;padding:80px}
        .spinner{width:40px;height:40px;border:3px solid #E3F2FD;border-top-color:#1976D2;border-radius:50%;animation:spin .8s linear infinite}
        @keyframes spin{to{transform:rotate(360deg)}}
        .toast-container{position:fixed;top:20px;right:20px;z-index:9999;display:flex;flex-direction:column;gap:12px}
        .iwak-toast{min-width:300px;max-width:380px;background:white;border-radius:12px;padding:14px;box-shadow:0 10px 25px rgba(0,0,0,0.1);display:flex;align-items:flex-start;gap:12px;transform:translateX(120%);opacity:0;transition:all .4s cubic-bezier(0.175,0.885,0.32,1.275);border-left:4px solid #1565C0}
        .iwak-toast.show{transform:translateX(0);opacity:1}
        .iwak-toast.error{border-color:#EF4444}.iwak-toast.success{border-color:#10B981}
        .toast-icon{font-size:18px;margin-top:2px}
        .iwak-toast.error .toast-icon{color:#EF4444}.iwak-toast.success .toast-icon{color:#10B981}
        .toast-content{flex:1}.toast-title{font-weight:700;color:#1e293b;font-size:14px;margin-bottom:2px}.toast-message{font-size:12px;color:#64748b}
        
        /* Modal */
        .modal-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:999;align-items:flex-end;justify-content:center;backdrop-filter:blur(4px)}
        .modal-overlay.active{display:flex}
        .modal-box{background:white;border-radius:24px 24px 0 0;padding:24px;width:100%;max-width:600px;max-height:80vh;overflow-y:auto;animation:slideUpModal .3s ease}
        @keyframes slideUpModal{from{transform:translateY(100%)}to{transform:translateY(0)}}
        .modal-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;border-bottom:1px solid #eee;padding-bottom:16px}
        .modal-header h3{font-size:16px;color:#0D47A1;font-weight:700}
        .close-modal{background:none;border:none;font-size:20px;color:#999;cursor:pointer}

        @media(max-width:600px){.page-header{padding:12px 16px}.checkout-footer{flex-wrap:wrap}.pay-btn{width:100%;text-align:center}}
    </style>
</head>
<body>
    <div class="page-header">
        <a href="/cart" class="back-btn"><i class="fas fa-arrow-left"></i></a>
        <div class="header-icon"><i class="fas fa-receipt"></i></div>
        <div class="header-info"><h1>Checkout</h1><span id="itemCountLabel">0 item dipilih</span></div>
    </div>
    <div class="content" id="checkoutContent"><div class="loading-center"><div class="spinner"></div></div></div>
    <div class="checkout-footer" id="checkoutFooter" style="display:none">
        <div class="footer-total"><div class="label">Total Pembayaran</div><div class="amount" id="grandTotalFooter">Rp 0</div></div>
        <button class="pay-btn" id="payBtn" onclick="processCheckout()" disabled><i class="fas fa-credit-card"></i>Proses Checkout</button>
    </div>

    <!-- Address Modal -->
    <div class="modal-overlay" id="addressModal">
        <div class="modal-box">
            <div class="modal-header">
                <h3>Pilih Alamat Pengiriman</h3>
                <button class="close-modal" onclick="closeAddressModal()"><i class="fas fa-times"></i></button>
            </div>
            <div id="addressListModal"></div>
        </div>
    </div>

    <div class="toast-container" id="toast-container"></div>

    <script>
        let checkoutItems=[], addresses=[], selectedAddressId=null, shippingMethod='cak-ed', shippingCost=0;
        let paymentMethods=[], selectedPaymentMethod=null, selectedPaymentChannel=null, isPaymentExpanded=false, selectedPaymentName=null;
        let isProcessing=false;

        function getToken(){return localStorage.getItem('auth_token')||sessionStorage.getItem('auth_token')}
        function formatRupiah(n){return 'Rp '+Math.round(n).toString().replace(/\B(?=(\d{3})+(?!\d))/g,'.')}
        function getImageUrl(p){if(!p||!p.gambar)return '';let g=p.gambar;if(typeof g==='string'){try{g=JSON.parse(g)}catch(e){return '/storage/'+g}}if(Array.isArray(g)&&g.length>0)return '/storage/'+g[0];return ''}
        function getUnitPrice(item){const v=item.variant;if(v&&v.harga)return parseFloat(v.harga);return parseFloat((item.product||{}).harga||0)}
        function getQty(item){const q=item.jumlah||item.quantity||1;return typeof q==='number'?q:parseInt(q)||1}

        function getTotalPrice(){return checkoutItems.reduce((t,item)=>t+getUnitPrice(item)*getQty(item),0)}
        function getGrandTotal(){return getTotalPrice()+shippingCost}

        async function init(){
            const raw=sessionStorage.getItem('checkout_items');
            if(!raw){window.location.href='/cart';return}
            checkoutItems=JSON.parse(raw);
            document.getElementById('itemCountLabel').textContent=checkoutItems.length+' item dipilih';
            await Promise.all([fetchAddresses(),fetchPaymentMethods()]);
            render();
        }

        async function fetchAddresses(){
            try{
                const res=await authenticatedFetch('/api/addresses');
                if(!res)return;
                const data=await res.json();
                if(data.success)addresses=data.data||[];
                if(addresses.length>0){const main=addresses.find(a=>a.alamat_utama)||addresses[0];selectedAddressId=main.id}
            }catch(e){}
        }

        async function fetchPaymentMethods(){
            try{
                const res=await fetch('/api/payment/methods',{headers:{'Accept':'application/json'}});
                const data=await res.json();
                paymentMethods=(data.data||[]).filter(m=>m.is_active);
            }catch(e){}
        }

        function render(){
            const c=document.getElementById('checkoutContent');
            document.getElementById('checkoutFooter').style.display='flex';
            let html='';

            // Address Card
            const selectedAddr = addresses.find(a=>a.id===selectedAddressId) || addresses[0];
            html+=`<div class="card" style="animation-delay:0ms"><div class="card-header"><i class="fas fa-map-marker-alt" style="color:#4CAF50"></i><span>Alamat Pengiriman</span></div><div class="card-body">`;
            if(!selectedAddr){
                html+=`
                <div style="display:flex; flex-direction:column; align-items:center; justify-content:center; padding: 24px 0; gap: 12px;">
                    <p style="color:#999;font-size:13px;text-align:center;margin:0;">Belum ada alamat pengiriman.</p>
                    <button style="background:#1976D2; color:white; border:none; padding:10px 20px; border-radius:12px; font-weight:600; font-size:14px; cursor:pointer; display:flex; align-items:center; gap:8px;" onclick="window.location.href='/profile?tab=alamat'">
                        <i class="fas fa-plus"></i> Tambah Alamat
                    </button>
                </div>`;
            }else{
                const kecamatan = selectedAddr.kecamatan || '-';
                const kota = selectedAddr.kota || '-';
                const provinsi = selectedAddr.provinsi || '-';
                const kodePos = selectedAddr.kode_pos || '-';
                const alamatWilayah = `${kecamatan}, ${kota}, ${provinsi} ${kodePos}`;

                html+=`
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">
                    <span style="font-size:14px;font-weight:600;color:#0D47A1">Alamat Tujuan</span>
                    <button style="background:none;border:none;color:#1976D2;font-weight:600;font-size:14px;cursor:pointer" onclick="openAddressModal()">Ubah Alamat</button>
                </div>
                <div style="padding:16px;border:1px solid #1976D2;border-radius:12px;background:rgba(25,118,210,0.05)">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">
                        <span style="font-weight:700;font-size:14px;color:#0D47A1">${selectedAddr.nama_penerima||selectedAddr.label||'Nama Penerima'}</span>
                        ${selectedAddr.alamat_utama?'<span style="background:#4CAF50;color:white;padding:4px 8px;border-radius:8px;font-size:10px;font-weight:bold">Utama</span>':''}
                    </div>
                    <div style="font-size:12px;color:#333;margin-bottom:4px">${selectedAddr.no_telepon||selectedAddr.telepon||'-'}</div>
                    <div style="font-size:12px;color:#333;margin-bottom:4px">${selectedAddr.alamat_lengkap||selectedAddr.alamat||'-'}</div>
                    <div style="font-size:11px;color:#666">${alamatWilayah}</div>
                </div>`;
            }
            html+=`</div></div>`;

            // Order Summary
            html+=`<div class="card" style="animation-delay:100ms"><div class="card-header"><i class="fas fa-receipt"></i><span>Ringkasan Pesanan</span></div><div class="card-body">`;
            html+=`<div style="display:flex;justify-content:space-between;margin-bottom:12px"><span style="font-weight:600;color:#0D47A1;font-size:14px">${checkoutItems.length} item dipilih</span><span style="font-weight:700;color:#4CAF50;font-size:14px">${formatRupiah(getTotalPrice())}</span></div><hr style="border:none;border-top:1px solid #eee;margin-bottom:12px">`;
            checkoutItems.forEach(item=>{
                const p=item.product||{};const q=getQty(item);const price=getUnitPrice(item);const v=item.variant;
                html+=`<div class="order-row"><img src="${getImageUrl(p)||'/images/placeholder-fish.png'}" onerror="this.src='/images/placeholder-fish.png'"><div class="info"><div class="name">${p.nama||'Produk'} (${q} kg)</div>${v?.nama?`<div class="variant">Varian: ${v.nama}</div>`:''}<div class="unit">${formatRupiah(price)}/kg</div></div><div class="subtotal">${formatRupiah(price*q)}</div></div>`;
            });
            html+=`</div></div>`;

            // Shipping
            html+=`<div class="card" style="animation-delay:200ms"><div class="card-header"><i class="fas fa-truck" style="color:#9C27B0"></i><span style="color:#9C27B0">Metode Pengiriman</span></div><div class="card-body">
                <div class="shipping-option selected" style="border-width:2px;background:rgba(25,118,210,0.05)"><i class="fas fa-motorcycle"></i><div style="flex:1"><div class="ship-name" style="color:#0D47A1">Cak Ed Delivery</div><div class="ship-desc">Hubungi: +62 813-3519-0701</div></div><div class="radio-btn" style="width:20px;height:20px;border-radius:50%;border:2px solid #1976D2;display:flex;align-items:center;justify-content:center"><div style="width:10px;height:10px;border-radius:50%;background:#1976D2"></div></div></div></div></div>`;

            // Payment
            const selectedPaymentText = selectedPaymentName || 'Pilih metode pembayaran';
            html+=`<div style="background:#fff;border-radius:20px;box-shadow:0 4px 12px rgba(0,0,0,0.08);margin-bottom:24px;overflow:hidden;animation-delay:300ms;animation-name:slideUp;animation-fill-mode:both;animation-duration:0.6s">
                <div style="padding:20px;display:flex;align-items:center;cursor:pointer" onclick="isPaymentExpanded=!isPaymentExpanded;render()">
                    <div style="padding:12px;background:rgba(25,118,210,0.1);border-radius:12px;margin-right:16px">
                        <i class="fas fa-credit-card" style="color:#1976D2;font-size:20px"></i>
                    </div>
                    <div style="flex:1">
                        <div style="font-size:16px;font-weight:700;color:#333;font-family:'Inter', sans-serif">Metode Pembayaran</div>
                        <div style="font-size:13px;color:#1976D2;font-weight:600;margin-top:2px" id="paymentSubtitleText">${selectedPaymentText}</div>
                    </div>
                    <i class="fas fa-chevron-${isPaymentExpanded?'up':'down'}" style="color:#999"></i>
                </div>
                <div style="display:${isPaymentExpanded ? 'block' : 'none'};padding:0 20px 20px;border-top:1px solid #eee">`;

            if(paymentMethods.length===0)html+=`<p style="color:#999;font-size:13px;margin-top:20px">Tidak ada metode pembayaran tersedia</p>`;
            else paymentMethods.forEach(method=>{
                let iconClass = 'university';
                let iconColor = '#1976D2';
                let groupName = method.name;
                
                if(method.type==='bank_transfer'){ iconClass='university'; iconColor='#1976D2'; }
                else if(method.type==='e_wallet'){ iconClass='wallet'; iconColor='#FF9800'; }
                else if(method.type==='retail'){ iconClass='store'; iconColor='#4CAF50'; }
                else if(method.type==='qris'){ iconClass='qrcode'; iconColor='#00BCD4'; }
                
                html+=`<div style="background:#F8FBFF;border-radius:12px;border:1px solid rgba(25,118,210,0.2);margin-top:16px;overflow:hidden">
                    <div style="padding:12px 14px;display:flex;align-items:center;cursor:pointer" onclick="const b=this.nextElementSibling;const i=this.querySelector('.fa-chevron-down, .fa-chevron-up');if(b.style.display==='none'){b.style.display='block';i.classList.replace('fa-chevron-down','fa-chevron-up');}else{b.style.display='none';i.classList.replace('fa-chevron-up','fa-chevron-down');}">
                        <i class="fas fa-${iconClass}" style="color:${iconColor};font-size:18px;margin-right:12px;width:24px;text-align:center"></i>
                        <span style="font-size:14px;font-weight:600;color:#333;flex:1">${groupName}</span>
                        <i class="fas fa-chevron-down" style="font-size:12px;color:#0D47A1"></i>
                    </div>
                    <div style="display:${selectedPaymentMethod===method.id?'block':'none'};padding:0 10px 12px">`;
                
                if(method.channels&&method.channels.length>0){
                    method.channels.forEach(ch=>{
                        const sel=selectedPaymentMethod===method.id&&selectedPaymentChannel===ch.code;
                        html+=`<div class="payment-channel" style="border:none;margin-bottom:4px;padding:12px 8px;border-radius:8px;display:flex;align-items:center;cursor:pointer;${sel?'background:rgba(25,118,210,0.05)':''}" onclick="selectPayment('${method.id}','${ch.code}', '${ch.name}')">
                            <div class="radio-btn" style="width:20px;height:20px;border-radius:50%;border:2px solid ${sel?'#1976D2':'#ccc'};display:flex;align-items:center;justify-content:center;margin-right:12px;flex-shrink:0">
                                ${sel?'<div style="width:10px;height:10px;border-radius:50%;background:#1976D2"></div>':''}
                            </div>
                            <div style="flex:1;font-size:14px;font-weight:${sel?'600':'500'};color:#333">${ch.name}</div>
                        </div>`;
                    });
                } else {
                    const sel=selectedPaymentMethod===method.id&&selectedPaymentChannel===method.id;
                    html+=`<div class="payment-channel" style="border:none;margin-bottom:4px;padding:12px 8px;border-radius:8px;display:flex;align-items:center;cursor:pointer;${sel?'background:rgba(25,118,210,0.05)':''}" onclick="selectPayment('${method.id}','${method.id}', '${method.name}')">
                        <div class="radio-btn" style="width:20px;height:20px;border-radius:50%;border:2px solid ${sel?'#1976D2':'#ccc'};display:flex;align-items:center;justify-content:center;margin-right:12px;flex-shrink:0">
                            ${sel?'<div style="width:10px;height:10px;border-radius:50%;background:#1976D2"></div>':''}
                        </div>
                        <div style="flex:1;font-size:14px;font-weight:${sel?'600':'500'};color:#333">${method.name}</div>
                    </div>`;
                }
                html+=`</div></div>`;
            });
            html+=`</div></div>`;

            // Notes
            html+=`<div class="card" style="animation-delay:400ms"><div class="card-header"><i class="fas fa-sticky-note" style="color:#FF9800"></i><span style="color:#FF9800">Catatan (Opsional)</span></div><div class="card-body"><textarea class="notes" id="orderNotes" placeholder="Tambahkan catatan untuk penjual..."></textarea></div></div>`;

            // Price Summary
            html+=`<div style="animation-delay:500ms;margin-bottom:120px;border-radius:20px;background:linear-gradient(180deg, #E8F5E8, #C8E6C9);border:2px solid rgba(76, 175, 80, 0.3);box-shadow:0 4px 12px rgba(76, 175, 80, 0.1);padding:20px">
                <div style="display:flex;align-items:center;gap:16px;margin-bottom:20px">
                    <div style="padding:12px;background:rgba(76, 175, 80, 0.2);border-radius:12px">
                        <i class="fas fa-receipt" style="color:#2E7D32;font-size:20px"></i>
                    </div>
                    <span style="font-size:16px;font-weight:700;color:#2E7D32;font-family:'Inter', sans-serif">Ringkasan Pembayaran</span>
                </div>
                <div style="display:flex;justify-content:space-between;font-size:14px;color:#666;margin-bottom:12px">
                    <span>Subtotal</span>
                    <span style="font-weight:600">${formatRupiah(getTotalPrice())}</span>
                </div>
                <hr style="border:none;border-top:2px solid rgba(76, 175, 80, 0.3);margin:12px 0">
                <div style="display:flex;justify-content:space-between;font-size:16px;color:#2E7D32;font-weight:800;margin-top:12px">
                    <span>Total</span>
                    <span>${formatRupiah(getGrandTotal())}</span>
                </div>
            </div>`;

            c.innerHTML=html;
            document.getElementById('grandTotalFooter').textContent=formatRupiah(getGrandTotal());
            document.getElementById('payBtn').disabled=!selectedAddressId||!selectedPaymentChannel;
        }

        function openAddressModal(){
            let html='';
            addresses.forEach(a=>{
                html+=`<div class="address-item ${a.id===selectedAddressId?'selected':''}" onclick="selectAddress(${a.id})">
                    <div class="addr-name">${a.label||a.nama_penerima||'Alamat'} ${a.alamat_utama?'<span style="color:#4CAF50;font-size:11px;background:#E8F5E9;padding:2px 6px;border-radius:4px;margin-left:4px">Utama</span>':''}</div>
                    <div class="addr-detail">${a.alamat_lengkap||a.alamat||'-'}</div>
                    <div class="addr-phone">${a.no_telepon||''}</div></div>`;
            });
            
            html+=`
            <div style="margin-top: 16px;">
                <button style="width:100%; background:transparent; color:#1976D2; border:2px dashed #1976D2; padding:12px; border-radius:12px; font-weight:600; font-size:14px; cursor:pointer; display:flex; align-items:center; justify-content:center; gap:8px;" onclick="window.location.href='/profile?tab=alamat'">
                    <i class="fas fa-plus"></i> Tambah Alamat Baru
                </button>
            </div>`;
            
            document.getElementById('addressListModal').innerHTML = html;
            document.getElementById('addressModal').classList.add('active');
        }
        function closeAddressModal(){ document.getElementById('addressModal').classList.remove('active'); }

        function selectAddress(id){selectedAddressId=id;closeAddressModal();render()}
        function selectPayment(method, channel, name) {
            selectedPaymentMethod = method;
            selectedPaymentChannel = channel;
            if(name) selectedPaymentName = name;
            isPaymentExpanded = false;
            render();
        }

        async function processCheckout(){
            if(isProcessing)return;
            if(!selectedAddressId){showToast('Pilih alamat pengiriman','error');return}
            if(!selectedPaymentChannel){showToast('Pilih metode pembayaran','error');return}
            isProcessing=true;
            document.getElementById('payBtn').disabled=true;
            document.getElementById('payBtn').innerHTML='<i class="fas fa-spinner fa-spin"></i> Memproses...';

            try{
                const items=checkoutItems.map(item=>{
                    const vId=item.product_variant_id||item.variant?.id||null;
                    return{product_id:item.product.id,jumlah:getQty(item),...(vId?{product_variant_id:parseInt(vId)}:{})};
                });
                const body={alamat_id:selectedAddressId,metode_pengiriman:shippingMethod,biaya_kirim:shippingCost,metode_pembayaran:'doku',payment_method:selectedPaymentMethod,payment_channel:selectedPaymentChannel,items};
                const notes=document.getElementById('orderNotes')?.value;
                if(notes)body.catatan=notes;

                const res=await authenticatedFetch('/api/orders/checkout',{method:'POST',body:JSON.stringify(body)});
                if(!res)return;
                const data=await res.json();

                if(res.ok&&(data.success||data.data)){
                    const orderData=data.data||data;
                    showToast('Pesanan berhasil dibuat!','success');
                    sessionStorage.removeItem('checkout_items');
                    sessionStorage.removeItem('checkout_count');
                    // Process payment
                    await processPayment(orderData);
                }else{
                    const msg=data.message||'Checkout gagal';
                    showToast(msg,'error');
                }
            }catch(e){showToast('Terjadi kesalahan: '+e.message,'error')}
            finally{isProcessing=false;document.getElementById('payBtn').disabled=false;document.getElementById('payBtn').innerHTML='<i class="fas fa-credit-card"></i>Proses Checkout'}
        }

        async function processPayment(orderData){
            try{
                const order=orderData.order||orderData;
                const orderId=order.id?.toString()||'';
                const res=await authenticatedFetch('/api/payments',{method:'POST',body:JSON.stringify({order_id:orderId,payment_method:selectedPaymentMethod,payment_channel:selectedPaymentChannel,amount:getGrandTotal()})});
                if(!res)return;
                const data=await res.json();
                if(data.data?.payment_url){window.location.href=data.data.payment_url}
                else if(data.data?.virtual_account||data.data?.payment_code){
                    sessionStorage.setItem('payment_data',JSON.stringify(data.data));
                    sessionStorage.setItem('order_data',JSON.stringify(order));
                    window.location.href='/payment/instruction';
                }else{window.location.href='/fishmarket'}
            }catch(e){showToast('Gagal memproses pembayaran','error');setTimeout(()=>window.location.href='/fishmarket',2000)}
        }

        function showToast(message,type='info'){
            const c=document.getElementById('toast-container');
            const icons={success:'fas fa-check-circle',error:'fas fa-exclamation-circle',info:'fas fa-info-circle'};
            const titles={success:'Berhasil',error:'Oops!',info:'Info'};
            const t=document.createElement('div');t.className=`iwak-toast ${type}`;
            t.innerHTML=`<div class="toast-icon"><i class="${icons[type]||icons.info}"></i></div><div class="toast-content"><div class="toast-title">${titles[type]||titles.info}</div><div class="toast-message">${message}</div></div>`;
            c.appendChild(t);void t.offsetWidth;t.classList.add('show');
            setTimeout(()=>{t.classList.remove('show');setTimeout(()=>t.remove(),400)},3000);
        }

        document.addEventListener('DOMContentLoaded',init);
        window.addEventListener('pageshow', function(event) {
            if (event.persisted) {
                init();
            }
        });
    </script>
</body>
</html>
