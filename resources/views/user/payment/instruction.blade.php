<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menunggu Pembayaran - IwakMart</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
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
        .page-header .bg-icon{
            position:absolute;
            right:-20px;
            top:-20px;
            font-size:120px;
            color:rgba(255,255,255,0.1);
            pointer-events:none;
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
            text-decoration:none;
            transition:all .2s;
            z-index:1;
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
        }
        
        .timer-card, .main-card, .instructions-card{
            background:white;
            border-radius:24px;
            margin-bottom:20px;
            box-shadow:0 4px 16px rgba(0,0,0,0.04);
            border:1px solid rgba(0,0,0,0.05);
            padding:24px 20px;
            display:flex;
            flex-direction:column;
            align-items:center;
            animation:slideUp .4s ease forwards;
            opacity:0;
        }
        
        @keyframes slideUp{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}
        
        /* Timer Card */
        .pill-badge{
            background:#FFF3E0;
            color:#E65100;
            padding:6px 16px;
            border-radius:20px;
            font-size:13px;
            font-weight:700;
            display:flex;
            align-items:center;
            gap:8px;
            margin-bottom:20px;
        }
        .pill-badge.expired{
            background:rgba(239,83,80,0.1);
            color:#D32F2F;
        }
        .timer-blocks{
            display:flex;
            align-items:center;
            gap:12px;
            margin-bottom:16px;
        }
        .time-block{
            display:flex;
            flex-direction:column;
            align-items:center;
            gap:4px;
        }
        .time-box{
            background:linear-gradient(135deg,#FFF3E0,#FFE0B2);
            color:#E65100;
            font-size:24px;
            font-weight:800;
            width:48px;
            height:48px;
            border-radius:12px;
            display:flex;
            align-items:center;
            justify-content:center;
            box-shadow:0 4px 8px rgba(230,81,0,0.1);
            border:1px solid rgba(230,81,0,0.15);
        }
        .time-block.expired .time-box{
            background:linear-gradient(135deg,#FFEBEE,#FFCDD2);
            color:#D32F2F;
            box-shadow:0 4px 8px rgba(211,47,47,0.1);
            border-color:rgba(211,47,47,0.15);
        }
        .time-label{font-size:11px;color:#888;font-weight:600}
        .time-sep{font-size:24px;font-weight:800;color:#E65100;margin-top:-16px}
        .timer-footer{font-size:12px;color:#888;text-align:center;line-height:1.5}
        
        /* Main Payment Card */
        .main-card{padding:24px 0 0 0}
        .bank-logo-box{
            width:72px;
            height:72px;
            background:white;
            border-radius:50%;
            box-shadow:0 8px 20px rgba(25,118,210,0.15);
            border:1px solid rgba(25,118,210,0.1);
            display:flex;
            align-items:center;
            justify-content:center;
            margin:0 auto 16px;
            font-size:36px;
            color:#1976D2;
        }
        .channel-name{
            font-size:22px;
            font-weight:700;
            color:#0D47A1;
            text-align:center;
            margin-bottom:4px;
            padding:0 20px;
        }
        .instruction-subtitle{
            font-size:14px;
            color:#888;
            font-weight:500;
            text-align:center;
            margin-bottom:24px;
            padding:0 20px;
        }
        .premium-box{
            background:linear-gradient(135deg,#1565C0,#1976D2);
            border-radius:24px;
            padding:24px;
            margin:0 20px 24px;
            box-shadow:0 8px 16px rgba(25,118,210,0.4);
            color:white;
            width:calc(100% - 40px);
        }
        .premium-box.retail{
            background:linear-gradient(135deg,#00B4DB,#0083B0);
            box-shadow:0 8px 16px rgba(0,131,176,0.4);
        }
        .pb-label{
            font-size:12px;
            font-weight:700;
            color:rgba(255,255,255,0.8);
            letter-spacing:1.5px;
            margin-bottom:12px;
        }
        .pb-number-row{
            display:flex;
            align-items:center;
            justify-content:space-between;
        }
        .pb-number{
            font-size:26px;
            font-weight:700;
            letter-spacing:3px;
        }
        .pb-copy{
            background:rgba(255,255,255,0.2);
            width:40px;
            height:40px;
            border-radius:12px;
            display:flex;
            align-items:center;
            justify-content:center;
            cursor:pointer;
            color:white;
            font-size:20px;
            border:none;
        }
        
        /* Dashed Divider */
        .ticket-divider{
            display:flex;
            align-items:center;
            width:100%;
            height:28px;
            position:relative;
        }
        .td-hole-left{
            width:14px;
            height:28px;
            background:#F4F7FB;
            border-radius:0 30px 30px 0;
        }
        .td-hole-right{
            width:14px;
            height:28px;
            background:#F4F7FB;
            border-radius:30px 0 0 30px;
        }
        .td-dash{
            flex:1;
            height:2px;
            background-image:linear-gradient(to right,#E0E0E0 50%,transparent 50%);
            background-size:12px 2px;
            background-repeat:repeat-x;
        }
        
        .total-section{
            padding:24px;
            width:100%;
        }
        .total-label{
            font-size:14px;
            color:#888;
            font-weight:500;
            margin-bottom:4px;
        }
        .total-amount{
            font-size:22px;
            font-weight:900;
            color:#2E7D32;
        }
        
        /* Instructions Card */
        .instructions-card{
            padding:0;
            align-items:stretch;
        }
        .ic-header{
            background:#F8FBFF;
            padding:20px;
            border-radius:24px 24px 0 0;
            border-bottom:1px solid rgba(25,118,210,0.05);
            display:flex;
            align-items:center;
            gap:16px;
        }
        .ic-icon{
            width:40px;
            height:40px;
            background:white;
            border-radius:50%;
            display:flex;
            align-items:center;
            justify-content:center;
            color:#1976D2;
            box-shadow:0 2px 8px rgba(25,118,210,0.1);
        }
        .ic-title{
            font-size:16px;
            font-weight:700;
            color:#0D47A1;
        }
        .ic-body{
            padding:20px;
        }
        .instruction-step{
            display:flex;
            gap:12px;
            margin-bottom:16px;
            align-items:flex-start;
        }
        .step-num{
            width:22px;
            height:22px;
            background:rgba(25,118,210,0.1);
            color:#1976D2;
            border-radius:50%;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:12px;
            font-weight:700;
            flex-shrink:0;
            margin-top:2px;
        }
        .step-text{
            font-size:14px;
            color:#444;
            line-height:1.4;
        }
        
        .action-footer{
            background:white;
            padding:16px 20px;
            box-shadow:0 -5px 15px rgba(0,0,0,0.04);
            border-radius:24px 24px 0 0;
            display:flex;
            gap:12px;
        }
        .btn-outline{
            flex:1;
            padding:16px 0;
            border:1.5px solid #1976D2;
            border-radius:16px;
            background:transparent;
            color:#1976D2;
            font-weight:700;
            font-size:14px;
            cursor:pointer;
            text-align:center;
        }
        .btn-primary{
            flex:1;
            padding:16px 0;
            border:none;
            border-radius:16px;
            background:linear-gradient(135deg,#1976D2,#1565C0);
            color:white;
            font-weight:700;
            font-size:14px;
            box-shadow:0 8px 16px rgba(25,118,210,0.3);
            cursor:pointer;
            text-align:center;
        }
        
        /* Toast */
        .toast-container{position:fixed;top:20px;right:20px;z-index:9999;display:flex;flex-direction:column;gap:12px}
        .iwak-toast{min-width:300px;background:white;border-radius:12px;padding:14px;box-shadow:0 10px 25px rgba(0,0,0,0.1);display:flex;align-items:flex-start;gap:12px;transform:translateX(120%);opacity:0;transition:all .4s cubic-bezier(0.175,0.885,0.32,1.275);border-left:4px solid #10B981}
        .iwak-toast.show{transform:translateX(0);opacity:1}
        .toast-icon{font-size:18px;color:#10B981}.toast-content{flex:1}.toast-title{font-weight:700;font-size:14px;color:#1e293b;margin-bottom:2px}.toast-message{font-size:12px;color:#64748b}
    </style>
</head>
<body>
    <div class="page-header">
        <button class="back-btn" onclick="goBack()"><i class="fas fa-arrow-left"></i></button>
        <div class="header-title">Menunggu Pembayaran</div>
        <i class="fas fa-wallet bg-icon"></i>
    </div>
    <div class="content" id="payContent"></div>
    <div class="action-footer" id="actionFooter">
        <button class="btn-outline" onclick="window.location.href='/fishmarket'">Ke Beranda</button>
        <button class="btn-primary" onclick="goToOrder()">Detail Pesanan</button>
    </div>
    <div class="toast-container" id="toast-container"></div>

    <script>
        let paymentData=null, orderData=null, countdown=null;
        function getToken(){return localStorage.getItem('auth_token')||sessionStorage.getItem('auth_token')}
        function formatRupiah(n){return 'Rp '+Math.round(n).toString().replace(/\B(?=(\d{3})+(?!\d))/g,'.')}
        
        function goBack(){
            const orderId = paymentData && paymentData.order_id ? paymentData.order_id : '';
            if(orderId.startsWith('APPT_')) {
                window.location.href='/collector/dashboard';
                return;
            }
            if(document.referrer) window.history.back();
            else window.location.href='/fishmarket';
        }

        function goToOrder(){
            const orderId=orderData.id||paymentData.order_id||'';
            if(orderId.startsWith('APPT_')){
                window.location.href='/collector/dashboard';
            }else if(orderId) {
                window.location.href=`/orders/${orderId}`;
            }else {
                window.location.href='/orders';
            }
        }

        function init(){
            const pd=sessionStorage.getItem('payment_data');
            const od=sessionStorage.getItem('order_data');
            if(!pd){window.location.href='/fishmarket';return}
            paymentData=JSON.parse(pd);
            orderData=od?JSON.parse(od):{};
            
            const orderId = paymentData.order_id || '';
            if(orderId.startsWith('APPT_')){
                const footer = document.getElementById('actionFooter');
                if(footer) {
                    footer.innerHTML = `<button class="btn-primary" style="width:100%" onclick="goBack()">Kembali ke Dashboard</button>`;
                }
            }

            render();
            startCountdown();
            startStatusPolling();
        }

        function getDynamicInstructions(channelName, isVirtualAccount){
            channelName = channelName.toUpperCase();
            if(isVirtualAccount){
                if(channelName.includes('BRI')) return ['Buka aplikasi BRImo atau mesin ATM BRI.','Pilih menu "Pembayaran" > "Briva".','Masukkan Nomor Virtual Account (BRIVA) di atas.','Periksa kembali nominal tagihan dan nama toko IwakMart.','Masukkan PIN Anda untuk menyelesaikan transaksi.'];
                if(channelName.includes('BNI')) return ['Buka aplikasi BNI Mobile atau mesin ATM BNI.','Pilih menu "Transfer" > "Virtual Account Billing".','Masukkan Nomor Virtual Account di atas.','Pastikan total tagihan sesuai.','Masukkan Password Transaksi / PIN untuk mengonfirmasi.'];
                if(channelName.includes('CIMB')) return ['Buka aplikasi OCTO Mobile atau mesin ATM CIMB Niaga.','Pilih menu "Transfer" > "Rekening CIMB Niaga/Rekening Ponsel Lain".','Masukkan Nomor Virtual Account di atas.','Masukkan nominal pembayaran yang tertera.','Konfirmasi dengan PIN/Passcode Anda.'];
                return ['Buka aplikasi Mobile Banking atau ATM terdekat.','Pilih menu Transfer > Virtual Account.','Masukkan Nomor VA yang tertera di atas.','Pastikan nama toko dan nominal tagihan sesuai.','Selesaikan pembayaran Anda.'];
            }else{
                if(channelName.includes('ALFAMART')) return ['Kunjungi gerai Alfamart terdekat.','Sampaikan ke kasir ingin membayar pesanan e-commerce (Plasamall/DOKU).','Tunjukkan Kode Pembayaran di atas kepada kasir.','Bayar tagihan sesuai nominal dengan uang tunai atau non-tunai.','Simpan struk dari Alfamart sebagai bukti sah.'];
                if(channelName.includes('INDOMARET')) return ['Kunjungi gerai Indomaret terdekat.','Sampaikan ke kasir ingin melakukan pembayaran e-commerce.','Berikan Kode Pembayaran di atas kepada kasir.','Bayar sesuai tagihan yang disebutkan oleh kasir.','Terima dan simpan struk bukti pembayaran.'];
                return ['Kunjungi gerai pembayaran terdekat.','Sampaikan ke kasir ingin membayar pesanan IwakMart.','Tunjukkan Kode Pembayaran di atas.','Bayar sesuai nominal yang disebutkan oleh kasir.','Simpan struk sebagai bukti pembayaran sah.'];
            }
        }

        function render(){
            const c=document.getElementById('payContent');
            const isVA = paymentData.virtual_account ? true : false;
            const number = paymentData.virtual_account || paymentData.payment_code || '-';
            const rawChannel = paymentData.payment_channel || paymentData.payment_method || orderData.payment_channel || 'Pembayaran';
            const channelName = rawChannel.replace(/_/g, ' ').toUpperCase();
            const amount = paymentData.amount || orderData.total_amount || orderData.total_harga || 0;
            const instructions = getDynamicInstructions(channelName, isVA);
            const premiumClass = isVA ? '' : 'retail';
            
            let html=`
                <div class="timer-card">
                    <div class="pill-badge" id="timerBadge">
                        <i class="fas fa-clock"></i>
                        <span>Selesaikan Pembayaran Dalam</span>
                    </div>
                    <div class="timer-blocks">
                        <div class="time-block" id="tb-h">
                            <div class="time-box" id="t-h">00</div>
                            <div class="time-label">Jam</div>
                        </div>
                        <div class="time-sep">:</div>
                        <div class="time-block" id="tb-m">
                            <div class="time-box" id="t-m">00</div>
                            <div class="time-label">Menit</div>
                        </div>
                        <div class="time-sep">:</div>
                        <div class="time-block" id="tb-s">
                            <div class="time-box" id="t-s">00</div>
                            <div class="time-label">Detik</div>
                        </div>
                    </div>
                    <div class="timer-footer">Pesanan akan dibatalkan otomatis jika batas waktu habis.</div>
                </div>

                <div class="main-card">
                    <div class="bank-logo-box">
                        <i class="fas fa-${isVA?'university':'store'}"></i>
                    </div>
                    <div class="channel-name">${channelName}</div>
                    <div class="instruction-subtitle">${isVA?'Lakukan pembayaran ke nomor ini':'Tunjukkan kode ini di kasir'}</div>
                    
                    <div class="premium-box ${premiumClass}">
                        <div class="pb-label">${isVA?'VIRTUAL ACCOUNT':'KODE PEMBAYARAN'}</div>
                        <div class="pb-number-row">
                            <div class="pb-number">${number}</div>
                            <button class="pb-copy" onclick="copyNum('${number}')"><i class="fas fa-copy"></i></button>
                        </div>
                    </div>
                    
                    <div class="ticket-divider">
                        <div class="td-hole-left"></div>
                        <div class="td-dash"></div>
                        <div class="td-hole-right"></div>
                    </div>
                    
                    <div class="total-section">
                        <div class="total-label">Total Pembayaran</div>
                        <div class="total-amount">${formatRupiah(amount)}</div>
                    </div>
                </div>

                <div class="instructions-card">
                    <div class="ic-header">
                        <div class="ic-icon"><i class="fas fa-question"></i></div>
                        <div class="ic-title">Cara Pembayaran via ${channelName}</div>
                    </div>
                    <div class="ic-body">
                        ${instructions.map((step, idx)=>`
                            <div class="instruction-step">
                                <div class="step-num">${idx+1}</div>
                                <div class="step-text">${step}</div>
                            </div>
                        `).join('')}
                    </div>
                </div>
            `;

            c.innerHTML=html;
        }

        function copyNum(num){
            navigator.clipboard.writeText(num).then(()=>{
                showToast('Berhasil disalin!');
            });
        }

        function updateTimerUI(diff){
            if(diff<=0){
                clearInterval(countdown);
                document.getElementById('timerBadge').className = 'pill-badge expired';
                document.getElementById('timerBadge').innerHTML = '<i class="fas fa-times-circle"></i><span>Waktu Pembayaran Habis</span>';
                document.getElementById('tb-h').classList.add('expired');
                document.getElementById('tb-m').classList.add('expired');
                document.getElementById('tb-s').classList.add('expired');
                document.getElementById('t-h').textContent = '00';
                document.getElementById('t-m').textContent = '00';
                document.getElementById('t-s').textContent = '00';
                return;
            }
            const h=Math.floor(diff/3600000).toString().padStart(2,'0');
            const m=Math.floor((diff%3600000)/60000).toString().padStart(2,'0');
            const s=Math.floor((diff%60000)/1000).toString().padStart(2,'0');
            document.getElementById('t-h').textContent = h;
            document.getElementById('t-m').textContent = m;
            document.getElementById('t-s').textContent = s;
        }

        function startCountdown(){
            const expiry = paymentData.expires_at || paymentData.expiry_time;
            let end;
            if(!expiry){
                const created = paymentData.created_at ? new Date(paymentData.created_at.replace(' ', 'T')).getTime() : Date.now();
                end = created + (24 * 60 * 60 * 1000);
            } else {
                end = new Date(expiry.replace(' ', 'T')).getTime();
            }
            updateTimerUI(end - Date.now());
            countdown=setInterval(()=>{
                const now=Date.now();
                updateTimerUI(end - now);
            },1000);
        }

        let pollTimer=null;
        function startStatusPolling(){
            const paymentId=paymentData.payment_id||paymentData.id;
            if(!paymentId)return;
            pollTimer=setInterval(async()=>{
                try{
                    const res=await fetch(`/api/payments/${paymentId}/status`,{headers:{'Authorization':'Bearer '+getToken(),'Accept':'application/json'}});
                    const data=await res.json();
                    const status=(data.data?.status||'').toUpperCase();
                    if(status==='PAID'||status==='SETTLED'){clearInterval(pollTimer);showToast('Pembayaran berhasil!');setTimeout(()=>window.location.href='/orders',2000)}
                }catch(e){}
            },10000);
        }

        async function checkStatus(){
            const btn = document.querySelector('.btn-cek');
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengecek...';
            const paymentId=paymentData.payment_id||paymentData.id;
            if(!paymentId){showToast('ID pembayaran tidak ditemukan'); btn.innerHTML='Cek Status Pembayaran'; return;}
            try{
                const res=await fetch(`/api/payments/${paymentId}/status`,{headers:{'Authorization':'Bearer '+getToken(),'Accept':'application/json'}});
                const data=await res.json();
                const status=(data.data?.status||'PENDING').toUpperCase();
                if(status==='PAID'||status==='SETTLED'){
                    showToast('Pembayaran berhasil!');
                    setTimeout(()=>window.location.href='/orders', 1500);
                } else {
                    showToast('Status: Menunggu Pembayaran');
                }
            }catch(e){showToast('Gagal mengecek status')}
            btn.innerHTML = 'Cek Status Pembayaran';
        }

        function showToast(msg){
            const c=document.getElementById('toast-container');
            const t=document.createElement('div');t.className='iwak-toast';
            t.innerHTML=`<div class="toast-icon"><i class="fas fa-check-circle"></i></div><div class="toast-content"><div class="toast-title">Berhasil</div><div class="toast-message">${msg}</div></div>`;
            c.appendChild(t);void t.offsetWidth;t.classList.add('show');
            setTimeout(()=>{t.classList.remove('show');setTimeout(()=>t.remove(),400)},3000);
        }

        document.addEventListener('DOMContentLoaded',init);
    </script>
</body>
</html>
