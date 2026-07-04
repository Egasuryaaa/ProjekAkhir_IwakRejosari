<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Penjual - IwakMart</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #F0F8FF; color: #333; min-height: 100vh; }
        
        /* Seller Header */
        .seller-header {
            background: linear-gradient(135deg, #0D47A1 0%, #1565C0 25%, #1976D2 75%, #2196F3 100%);
            padding: 20px;
            color: white;
            position: relative;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }
        .header-top { display: flex; align-items: center; gap: 16px; margin-bottom: 20px; }
        .back-btn {
            background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.3); color: white;
            width: 36px; height: 36px; border-radius: 12px; cursor: pointer;
            display: flex; align-items: center; justify-content: center;
        }
        .header-title { font-size: 18px; font-weight: 700; }
        
        /* Tab Navigation */
        .tab-nav-wrapper {
            background: white; border-radius: 20px; margin: -20px 20px 20px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.08); position: relative; z-index: 10;
            display: flex; overflow-x: auto; padding: 6px 4px; gap: 4px;
        }
        .tab-nav-wrapper::-webkit-scrollbar { display: none; }
        .tab-item {
            flex: 1; min-width: 70px; padding: 12px 4px 16px; text-align: center;
            cursor: pointer; border-radius: 14px; transition: 0.2s; position: relative;
            display: flex; flex-direction: column; align-items: center; gap: 6px;
        }
        .tab-item:hover { background: rgba(0,0,0,0.02); }
        .tab-item.active { background: color-mix(in srgb, var(--accent-color) 10%, transparent); }
        .tab-icon { font-size: 24px; color: #94A3B8; transition: 0.2s; }
        .tab-item.active .tab-icon { color: var(--accent-color); }
        .tab-label { font-size: 11px; font-weight: 600; color: #64748B; display: block; margin-top: 4px; transition: 0.2s; }
        .tab-item.active .tab-label { color: var(--accent-color); }
        .tab-indicator {
            position: absolute; bottom: 6px; left: 50%; transform: translateX(-50%);
            height: 6px; width: 6px; border-radius: 3px; background: #E2E8F0; transition: width 0.3s ease, background 0.3s ease;
        }
        .tab-item.active .tab-indicator { width: 20px; background: var(--accent-color); }

        .main-content { padding: 0 20px 40px; max-width: 1200px; margin: 0 auto; }
        .tab-content { display: none; animation: fadeIn 0.3s ease; }
        .tab-content.active { display: block; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        
        /* Store Info Card */
        .store-info-card {
            background: white; border-radius: 24px; padding: 20px;
            border: 1px solid #F1F5F9;
            box-shadow: 0 8px 20px rgba(0,0,0,0.04);
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 24px;
        }
        .store-profile { display: flex; align-items: center; gap: 16px; }
        .store-avatar {
            width: 60px; height: 60px; background: #F0F9FF; border-radius: 50%;
            border: 2px solid #BAE6FD;
            display: flex; align-items: center; justify-content: center; color: #38BDF8; font-size: 26px;
        }
        .store-name { font-size: 18px; font-weight: 800; color: #0F172A; letter-spacing: -0.5px; margin-bottom: 2px; }
        .store-owner { font-size: 13px; color: #64748B; font-weight: 500; display: flex; align-items: center; gap: 4px; }
        
        /* Dashboard Stats Grid */
        .stats-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; margin-bottom: 24px; }
        .stat-card {
            background: white; border-radius: 20px; padding: 16px;
            border: 1px solid #F1F5F9;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03); 
            display: flex; flex-direction: column; justify-content: space-between;
        }
        .stat-icon-wrapper {
            width: 42px; height: 42px; border-radius: 12px; margin-bottom: 12px;
            display: flex; align-items: center; justify-content: center; font-size: 20px;
        }
        .stat-label { font-size: 12px; color: #64748B; font-weight: 500; margin-top: 2px; }
        .stat-value { font-size: 20px; font-weight: 800; color: #0F172A; letter-spacing: -0.5px; }
        
        /* Action Buttons */
        .action-row { display: flex; gap: 12px; margin-bottom: 32px; }
        .action-btn {
            flex: 1; display: flex; align-items: center; justify-content: center; gap: 8px;
            padding: 14px; border-radius: 12px; font-weight: 700; font-size: 14px; cursor: pointer; border: none;
            transition: all 0.2s ease;
        }
        .btn-edit-toko { 
            background: linear-gradient(135deg, #3B82F6, #2563EB); 
            color: white; 
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
        }
        .btn-edit-toko:hover { background: linear-gradient(135deg, #2563EB, #1D4ED8); box-shadow: 0 6px 16px rgba(37, 99, 235, 0.4); transform: translateY(-1px); }
        
        .btn-review { 
            background: white; 
            color: #334155; 
            border: 1.5px solid #E2E8F0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.02);
        }
        .btn-review:hover { background: #F8FAFC; transform: translateY(-1px); }
        
        .store-badges { display: flex; gap: 8px; margin-top: 8px; flex-wrap: wrap; }
        .store-badge { padding: 4px 8px; border-radius: 6px; font-size: 11px; font-weight: 700; display: inline-flex; align-items: center; gap: 4px; }
        .store-badge-revenue { background: #D1FAE5; color: #059669; }
        .store-badge-rating { background: #FEF3C7; color: #D97706; }
        
        /* Section Title */
        .section-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; }
        .section-title { font-size: 18px; font-weight: 800; color: #0F172A; }
        .section-link { color: #0EA5E9; font-size: 13px; font-weight: 600; cursor: pointer; background: none; border: none; }
        
        /* List Cards */
        .list-card {
            background: white; border-radius: 16px; padding: 16px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03); margin-bottom: 12px;
            display: flex; gap: 16px; align-items: center; border: 1px solid transparent;
        }
        .list-img { width: 72px; height: 72px; border-radius: 12px; object-fit: cover; background: #f1f5f9; }
        .list-info { flex: 1; }
        .list-title { font-size: 15px; font-weight: 700; color: #0F172A; margin-bottom: 4px; }
        .list-subtitle { font-size: 12px; color: #64748B; margin-bottom: 6px; }
        .list-price { font-size: 14px; font-weight: 800; color: #1976D2; }
        
        /* Badge */
        .badge { padding: 4px 10px; border-radius: 12px; font-size: 10px; font-weight: 700; display:inline-block; }
        .badge.info { background: #E0F2FE; color: #0284C7; }
        .badge.success { background: #DCFCE7; color: #16A34A; }
        .badge.warning { background: #FEF3C7; color: #D97706; }
        .badge.error { background: #FEE2E2; color: #DC2626; }
        
        .empty-state { text-align: center; padding: 40px 20px; }
        .empty-icon { font-size: 40px; color: #CBD5E1; margin-bottom: 12px; }
        .empty-text { font-size: 14px; font-weight: 600; color: #64748B; }

        /* Filter Pills */
        .filter-pills { display: flex; gap: 8px; overflow-x: auto; padding-bottom: 12px; margin-bottom: 12px; }
        .filter-pills::-webkit-scrollbar { display: none; }
        .filter-pill {
            padding: 8px 16px; border-radius: 20px; font-size: 13px; font-weight: 600;
            background: white; border: 1px solid #E2E8F0; color: #64748B; cursor: pointer; white-space: nowrap;
        }
        .filter-pill.active { background: #1976D2; border-color: #1976D2; color: white; }

        /* Sales Chart */
        .sales-bar-row { display: flex; align-items: center; gap: 12px; margin-bottom: 12px; }
        .sales-bar-bg { flex: 1; background: #F1F5F9; height: 24px; border-radius: 12px; position: relative; overflow: hidden; }
        .sales-bar-fill { background: #3B82F6; height: 100%; border-radius: 12px; }

        /* Reviews Box */
        .review-box {
            background: white; border-radius: 16px; padding: 16px; margin-bottom: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
        }
        
        /* Modal Base */
        .modal-overlay { display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(15,23,42,0.6); z-index: 1000; align-items: center; justify-content: center; padding: 20px; animation: fadeIn 0.2s; }
        .modal-container { background: white; border-radius: 24px; width: 100%; max-width: 500px; max-height: 90vh; display: flex; flex-direction: column; box-shadow: 0 20px 40px rgba(0,0,0,0.1); }
        .modal-header { padding: 20px 24px; border-bottom: 1px solid #F1F5F9; display: flex; justify-content: space-between; align-items: center; }
        .modal-title { font-size: 18px; font-weight: 800; color: #0F172A; }
        .modal-close { background: none; border: none; font-size: 20px; color: #94A3B8; cursor: pointer; padding: 4px; }
        .modal-body { padding: 24px; overflow-y: auto; }
        .modal-footer { padding: 16px 24px; border-top: 1px solid #F1F5F9; display: flex; justify-content: flex-end; gap: 12px; }
        
        .form-group { margin-bottom: 16px; }
        .form-label { display: block; font-size: 13px; font-weight: 700; color: #475569; margin-bottom: 8px; }
        .form-input, .form-select, .form-textarea { width: 100%; padding: 14px 16px; background: #F7F9FC; border: 1px solid transparent; border-radius: 12px; font-size: 14px; font-family: 'Inter', sans-serif; transition: 0.2s; color: #212121; box-sizing: border-box; }
        .form-input:focus, .form-select:focus, .form-textarea:focus { background: #FFFFFF; border-color: #1976D2; outline: none; box-shadow: 0 0 0 4px rgba(25,118,210,0.1); }
        
        .btn-outline { background: white; border: 1px solid #E2E8F0; color: #475569; padding: 12px 20px; border-radius: 12px; font-weight: 600; cursor: pointer; transition: 0.2s; font-family: 'Inter', sans-serif; }
        .btn-outline:hover { background: #F8FAFC; border-color: #CBD5E1; }
        .btn-primary { background: #0EA5E9; border: none; color: white; padding: 12px 24px; border-radius: 12px; font-weight: 700; cursor: pointer; transition: 0.2s; font-family: 'Inter', sans-serif; box-shadow: 0 4px 12px rgba(14,165,233,0.3); }
        .btn-primary:hover { background: #0284C7; }
        .btn-danger { background: #EF4444; border: none; color: white; padding: 12px 24px; border-radius: 12px; font-weight: 700; cursor: pointer; transition: 0.2s; font-family: 'Inter', sans-serif; box-shadow: 0 4px 12px rgba(239,68,68,0.3); }
        .btn-danger:hover { background: #DC2626; }

        @media(min-width: 768px) {
            .stats-grid { grid-template-columns: repeat(4, 1fr); }
            .action-row { max-width: 400px; }
        }
    </style>
</head>
<body>
    <!-- Toast Container -->
    <div id="toastContainer" style="position:fixed; top:20px; right:20px; z-index:9999; display:flex; flex-direction:column; gap:10px; pointer-events:none;"></div>

    <div class="seller-header">
        <div class="header-top">
            <button class="back-btn" onclick="window.location.href='/fishmarket'">
                <i class="fas fa-arrow-left"></i>
            </button>
            <div class="header-title">Dashboard Penjual</div>
        </div>
        <div style="height: 20px;"></div>
    </div>

    <!-- Tab Navigation -->
    <div class="tab-nav-wrapper" style="display: flex; gap: 8px; padding: 8px;">
        <div class="tab-item active" style="--accent-color: #1976D2;" onclick="switchTab('dashboard', this)">
            <i class="fas fa-dashboard tab-icon"></i>
            <span class="tab-label">Dashboard</span>
            <div class="tab-indicator"></div>
        </div>
        <div class="tab-item" style="--accent-color: #00897B;" onclick="switchTab('produk', this)">
            <i class="fas fa-box tab-icon"></i>
            <span class="tab-label">Produk</span>
            <div class="tab-indicator"></div>
        </div>
        <div class="tab-item" style="--accent-color: #E65100;" onclick="switchTab('pesanan', this)">
            <i class="fas fa-shopping-bag tab-icon"></i>
            <span class="tab-label">Pesanan</span>
            <div class="tab-indicator"></div>
        </div>
        <div class="tab-item" style="--accent-color: #6A1B9A;" onclick="switchTab('laporan', this)">
            <i class="fas fa-chart-bar tab-icon"></i>
            <span class="tab-label">Laporan</span>
            <div class="tab-indicator"></div>
        </div>
        <div class="tab-item" style="--accent-color: #F9A825;" onclick="switchTab('review', this)">
            <i class="fas fa-star tab-icon"></i>
            <span class="tab-label">Review</span>
            <div class="tab-indicator"></div>
        </div>
        <div class="tab-item" style="--accent-color: #009688;" onclick="switchTab('penarikan', this)">
            <i class="fas fa-wallet tab-icon"></i>
            <span class="tab-label">Penarikan</span>
            <div class="tab-indicator"></div>
        </div>
    </div>

    <div class="main-content">
        <!-- Dashboard Tab -->
        <div id="tab-dashboard" class="tab-content active">
            <div class="store-info-card">
                <div class="store-profile">
                    <div class="store-avatar" id="storeAvatarContainer"><i class="fas fa-store"></i></div>
                    <div>
                        <div class="store-name" id="storeName">Memuat Toko...</div>
                        <div class="store-owner"><i class="fas fa-user-circle"></i> <span id="storeOwner">-</span></div>
                        <div class="store-badges">
                            <span class="store-badge store-badge-revenue"><i class="fas fa-coins"></i> <span id="badgeRevenue">Rp 0</span></span>
                            <span class="store-badge store-badge-rating" id="badgeRatingWrap" style="display:none;"><i class="fas fa-star"></i> <span id="badgeRating">0</span></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="stats-grid">
                <div class="stat-card" style="box-shadow: 0 4px 15px rgba(14, 165, 233, 0.05);">
                    <div class="stat-icon-wrapper" style="background:rgba(14,165,233,0.1); color:#0EA5E9;"><i class="fas fa-shopping-bag"></i></div>
                    <div>
                        <div class="stat-value" id="statPesanan">0</div>
                        <div class="stat-label">Total Pesanan</div>
                    </div>
                </div>
                <div class="stat-card" style="box-shadow: 0 4px 15px rgba(245, 158, 11, 0.05);">
                    <div class="stat-icon-wrapper" style="background:rgba(245,158,11,0.1); color:#F59E0B;"><i class="fas fa-box-open"></i></div>
                    <div>
                        <div class="stat-value" id="statProduk">0</div>
                        <div class="stat-label">Produk Aktif</div>
                    </div>
                </div>
            </div>

            <div class="action-row">
                <button class="action-btn btn-edit-toko" onclick="showEditStoreModal()"><i class="fas fa-storefront"></i> Edit Toko</button>
                <button class="action-btn btn-review" onclick="switchTab('review', document.querySelectorAll('.tab-item')[4])"><i class="fas fa-star" style="color:#F59E0B;"></i> Ulasan</button>
            </div>

            <div class="section-header">
                <div class="section-title">Pesanan Terbaru</div>
                <button class="section-link" onclick="switchTab('pesanan', document.querySelectorAll('.tab-item')[2])">Lihat Semua</button>
            </div>
            <div id="recentOrdersContainer"></div>
        </div>

        <!-- Produk Tab -->
        <div id="tab-produk" class="tab-content" style="position:relative; min-height:60vh;">
            <div class="section-header">
                <div class="section-title">Daftar Produk</div>
            </div>
            <div id="produkContainer"></div>
            <button onclick="tambahProduk()" style="position:fixed; bottom:80px; right:20px; width:56px; height:56px; border-radius:16px; background:#1E293B; color:white; border:none; box-shadow:0 4px 12px rgba(0,0,0,0.15); font-size:28px; cursor:pointer; display:flex; align-items:center; justify-content:center; z-index:100; transition:0.2s;">
                <i class="fas fa-plus"></i>
            </button>
        </div>

        <!-- Pesanan Tab -->
        <div id="tab-pesanan" class="tab-content">
            <div style="background:white; border-radius:16px; border:1px solid #E8EEF8; padding:14px; margin-bottom:24px; box-shadow:0 2px 8px rgba(0,0,0,0.04);">
                <div style="display:flex; justify-content:space-between; margin-bottom:12px;">
                    <div style="font-size:13px; font-weight:700; color:#0D47A1;">Filter Pesanan</div>
                    <div style="font-size:11px; color:#64748B;">Ketuk untuk menyaring</div>
                </div>
                <div style="display:flex; gap:6px;">
                    <div class="order-filter-card active" onclick="filterOrders('all', this)" style="flex:1; cursor:pointer; padding:10px 2px; border-radius:12px; border:1px solid #1976D2; background:#1976D2; color:white; text-align:center; transition:0.2s;" data-c="#1976D2" data-bg="rgba(25,118,210,0.04)">
                        <i class="fas fa-receipt" style="font-size:16px; margin-bottom:4px;"></i>
                        <div style="font-size:16px; font-weight:800;" id="filterAllCount">0</div>
                        <div style="font-size:9px; font-weight:700;">Semua</div>
                    </div>
                    <div class="order-filter-card" onclick="filterOrders('menunggu', this)" style="flex:1; cursor:pointer; padding:10px 2px; border-radius:12px; border:1px solid transparent; background:rgba(255,152,0,0.04); color:#FF9800; text-align:center; transition:0.2s;" data-c="#FF9800" data-bg="rgba(255,152,0,0.04)">
                        <i class="fas fa-hourglass-half" style="font-size:16px; margin-bottom:4px;"></i>
                        <div style="font-size:16px; font-weight:800;" id="filterWaitCount">0</div>
                        <div style="font-size:9px; font-weight:700;">Menunggu</div>
                    </div>
                    <div class="order-filter-card" onclick="filterOrders('dibayar', this)" style="flex:1; cursor:pointer; padding:10px 2px; border-radius:12px; border:1px solid transparent; background:rgba(5,150,105,0.04); color:#059669; text-align:center; transition:0.2s;" data-c="#059669" data-bg="rgba(5,150,105,0.04)">
                        <i class="fas fa-money-bill-wave" style="font-size:16px; margin-bottom:4px;"></i>
                        <div style="font-size:16px; font-weight:800;" id="filterPaidCount">0</div>
                        <div style="font-size:9px; font-weight:700;">Dibayar</div>
                    </div>
                    <div class="order-filter-card" onclick="filterOrders('selesai', this)" style="flex:1; cursor:pointer; padding:10px 2px; border-radius:12px; border:1px solid transparent; background:rgba(76,175,80,0.04); color:#4CAF50; text-align:center; transition:0.2s;" data-c="#4CAF50" data-bg="rgba(76,175,80,0.04)">
                        <i class="fas fa-check-circle" style="font-size:16px; margin-bottom:4px;"></i>
                        <div style="font-size:16px; font-weight:800;" id="filterDoneCount">0</div>
                        <div style="font-size:9px; font-weight:700;">Selesai</div>
                    </div>
                    <div class="order-filter-card" onclick="filterOrders('batal', this)" style="flex:1; cursor:pointer; padding:10px 2px; border-radius:12px; border:1px solid transparent; background:rgba(211,47,47,0.04); color:#D32F2F; text-align:center; transition:0.2s;" data-c="#D32F2F" data-bg="rgba(211,47,47,0.04)">
                        <i class="fas fa-times-circle" style="font-size:16px; margin-bottom:4px;"></i>
                        <div style="font-size:16px; font-weight:800;" id="filterCancelCount">0</div>
                        <div style="font-size:9px; font-weight:700;">Batal</div>
                    </div>
                </div>
            </div>
            <div id="pesananContainer"></div>
        </div>

        <!-- Laporan Tab -->
        <div id="tab-laporan" class="tab-content">
            <div class="section-header">
                <div class="section-title">Ringkasan Performa</div>
            </div>
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon-wrapper" style="background:#E0F2FE; color:#0284C7;"><i class="fas fa-wallet"></i></div>
                    <div class="stat-label">Total Pendapatan</div>
                    <div class="stat-value" id="lapPendapatan">Rp 0</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon-wrapper" style="background:#DBEAFE; color:#2563EB;"><i class="fas fa-shopping-bag"></i></div>
                    <div class="stat-label">Total Pesanan</div>
                    <div class="stat-value" id="lapPesanan">0</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon-wrapper" style="background:#FEE2E2; color:#DC2626;"><i class="fas fa-box"></i></div>
                    <div class="stat-label">Produk Habis</div>
                    <div class="stat-value" id="lapHabis">0</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon-wrapper" style="background:#FEF3C7; color:#D97706;"><i class="fas fa-comment"></i></div>
                    <div class="stat-label">Belum Dibalas</div>
                    <div class="stat-value" id="lapReview">0</div>
                </div>
            </div>

            <div class="section-header" style="margin-top:32px;">
                <div class="section-title">Penjualan 7 Hari Terakhir</div>
            </div>
            <div id="salesDataContainer" style="background:white; padding:20px; border-radius:24px; box-shadow:0 4px 10px rgba(0,0,0,0.03); border:1px solid #F1F5F9;">
                <div class="empty-state">
                    <i class="fas fa-chart-line empty-icon"></i>
                    <div class="empty-text">Belum ada data penjualan</div>
                </div>
            </div>
        </div>

        <!-- Review Tab -->
        <div id="tab-review" class="tab-content">
            <div class="section-header">
                <div class="section-title">Ulasan Pembeli</div>
            </div>
            <div class="filter-pills" style="margin-bottom:20px;">
                <button class="filter-pill active" onclick="filterReviews('all', this)">Semua</button>
                <button class="filter-pill" onclick="filterReviews('unreplied', this)">Belum Dibalas</button>
                <button class="filter-pill" onclick="filterReviews('replied', this)">Sudah Dibalas</button>
            </div>
            <div id="reviewContainer">
                <div class="empty-state">
                    <i class="fas fa-star empty-icon"></i>
                    <div class="empty-text">Belum ada ulasan</div>
                </div>
            </div>
        </div>

        <!-- Penarikan Tab -->
        <div id="tab-penarikan" class="tab-content">
            <div style="background: linear-gradient(135deg, #009688 0%, #00796B 100%); border-radius: 20px; padding: 24px; color: white; margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 8px 20px rgba(0,150,136,0.3);">
                <div>
                    <div style="font-size:14px; opacity:0.9; margin-bottom:8px;">Saldo Bisa Ditarik</div>
                    <div style="font-size:28px; font-weight:800;" id="saldoPenarikan">Rp 0</div>
                </div>
                <button onclick="tarikDana()" style="background:white; color:#00796B; border:none; padding:12px 24px; border-radius:12px; font-weight:700; font-size:15px; cursor:pointer; box-shadow:0 4px 12px rgba(0,0,0,0.1);">
                    Tarik
                </button>
            </div>

            <div class="section-header">
                <div class="section-title">Riwayat Penarikan</div>
            </div>
            <div id="riwayatPenarikanContainer">
                <div class="empty-state">
                    <i class="fas fa-history empty-icon"></i>
                    <div class="empty-text">Belum ada riwayat penarikan</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Toko Modal -->
    <div class="modal-overlay" id="modalEditToko">
        <div class="modal-container" style="max-width:540px;">
            <div class="modal-header">
                <div class="modal-title"><i class="fas fa-store" style="color:#1976D2; margin-right:8px;"></i>Edit Informasi Toko</div>
                <button class="modal-close" onclick="closeModal('modalEditToko')"><i class="fas fa-times"></i></button>
            </div>
            <div class="modal-body">
                <div style="background:#F8FAFC; border:1px solid #E3ECFA; border-radius:14px; padding:16px; margin-bottom:16px;">
                    <div style="display:flex; align-items:center; gap:8px; margin-bottom:12px;">
                        <div style="padding:7px; background:rgba(25,118,210,0.12); border-radius:10px;"><i class="fas fa-store" style="color:#1976D2;"></i></div>
                        <span style="font-size:14px; font-weight:700; color:#0D47A1;">Informasi Dasar</span>
                    </div>
                    <div class="form-group"><label class="form-label"><i class="fas fa-tag" style="font-size:12px;"></i> Nama Toko *</label><input type="text" id="editNamaToko" class="form-input" placeholder="Contoh: Toko Ikan Segar"></div>
                    <div class="form-group"><label class="form-label"><i class="fas fa-phone" style="font-size:12px;"></i> Telepon *</label><input type="text" id="editTelepon" class="form-input" placeholder="Contoh: 08123456789"></div>
                    <div class="form-group"><label class="form-label"><i class="fas fa-map-marker-alt" style="font-size:12px;"></i> Alamat *</label><input type="text" id="editAlamat" class="form-input" placeholder="Contoh: Jl. Raya No. 10"></div>
                    <div style="display:flex; gap:12px;">
                        <div class="form-group" style="flex:1;"><label class="form-label"><i class="fas fa-city" style="font-size:12px;"></i> Kota *</label><input type="text" id="editKota" class="form-input" placeholder="Contoh: Lamongan"></div>
                        <div class="form-group" style="flex:1;"><label class="form-label"><i class="fas fa-globe" style="font-size:12px;"></i> Provinsi *</label><input type="text" id="editProvinsi" class="form-input" placeholder="Contoh: Jawa Timur"></div>
                    </div>
                    <div class="form-group"><label class="form-label"><i class="fas fa-align-left" style="font-size:12px;"></i> Deskripsi</label><textarea id="editDeskripsi" class="form-textarea" rows="3" placeholder="Deskripsi toko Anda..."></textarea></div>
                </div>
                <div style="background:#F8FAFC; border:1px solid #E3ECFA; border-radius:14px; padding:16px; margin-bottom:16px;">
                    <div style="display:flex; align-items:center; gap:8px; margin-bottom:12px;">
                        <div style="padding:7px; background:rgba(25,118,210,0.12); border-radius:10px;"><i class="fas fa-clock" style="color:#1976D2;"></i></div>
                        <span style="font-size:14px; font-weight:700; color:#0D47A1;">Jam Operasional</span>
                    </div>
                    <div style="display:flex; gap:12px;">
                        <div class="form-group" style="flex:1;"><label class="form-label"><i class="fas fa-sun" style="font-size:12px; color:#059669;"></i> Jam Buka</label><input type="time" id="editJamBuka" class="form-input"></div>
                        <div class="form-group" style="flex:1;"><label class="form-label"><i class="fas fa-moon" style="font-size:12px; color:#DC2626;"></i> Jam Tutup</label><input type="time" id="editJamTutup" class="form-input"></div>
                    </div>
                </div>
                <div style="background:#F8FAFC; border:1px solid #E3ECFA; border-radius:14px; padding:16px;">
                    <div style="display:flex; align-items:center; gap:8px; margin-bottom:4px;">
                        <div style="padding:7px; background:rgba(25,118,210,0.12); border-radius:10px;"><i class="fas fa-university" style="color:#1976D2;"></i></div>
                        <span style="font-size:14px; font-weight:700; color:#0D47A1;">Informasi Rekening</span>
                    </div>
                    <div style="font-size:11px; color:#94A3B8; margin-bottom:16px; margin-left:42px;">Rekening untuk menerima pencairan dana</div>
                    <div class="form-group"><label class="form-label"><i class="fas fa-user" style="font-size:12px;"></i> Nama Pemilik Rekening</label><input type="text" id="editAccountHolder" class="form-input" placeholder="Contoh: Budi Santoso"></div>
                    <div class="form-group"><label class="form-label"><i class="fas fa-wallet" style="font-size:12px;"></i> Nama Bank / E-Wallet</label><input type="text" id="editBankName" class="form-input" placeholder="Contoh: BCA, Mandiri, DANA"></div>
                    <div class="form-group"><label class="form-label"><i class="fas fa-hashtag" style="font-size:12px;"></i> Nomor Rekening</label><input type="text" id="editAccountNumber" class="form-input" placeholder="Contoh: 1234567890"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn-outline" onclick="closeModal('modalEditToko')">Batal</button>
                <button class="btn-primary" id="btnSaveToko" onclick="saveStoreInfo()"><i class="fas fa-save"></i> Simpan Perubahan</button>
            </div>
        </div>
    </div>

    <div class="modal-overlay" id="modalOrderDetail">
        <div class="modal-container" style="max-width: 500px; max-height: 85vh; padding: 0; background: #F8FAFC;">
            <div style="background: white; border-radius: 24px 24px 0 0; border-bottom: 1px solid #E2E8F0; padding: 12px 20px 16px;">
                <div style="display:flex; justify-content:center; margin-bottom:16px;">
                    <div style="width:48px; height:5px; background:#CBD5E1; border-radius:10px;"></div>
                </div>
                <div style="display:flex; justify-content:space-between; align-items:flex-start;">
                    <div style="display:flex; gap:12px; flex:1;">
                        <div style="padding:8px; background:#F1F5F9; border-radius:10px; display:flex; align-items:center; justify-content:center;">
                            <i class="fas fa-file-invoice" style="color:#0F172A; font-size:20px;"></i>
                        </div>
                        <div style="flex:1;">
                            <div style="font-family:'Inter', sans-serif; font-size:16px; font-weight:800; color:#0F172A; margin-bottom:2px;">Detail Pesanan</div>
                            <div id="detailOrderNo" style="font-family:'Inter', sans-serif; font-size:13px; font-weight:500; color:#64748B; margin-bottom:6px;">-</div>
                            <div id="detailStatusPill" style="display:inline-block; padding:4px 10px; border-radius:8px; font-size:10px; font-weight:800; letter-spacing:0.5px;">-</div>
                        </div>
                    </div>
                    <button class="modal-close" onclick="closeModal('modalOrderDetail')" style="margin-top:-4px;"><i class="fas fa-times"></i></button>
                </div>
            </div>
            <div class="modal-body" style="padding:20px; overflow-y:auto; background:#F8FAFC;">
                <div style="font-family:'Inter', sans-serif; font-weight:700; font-size:14px; margin-bottom:12px; color:#0F172A; padding-left:4px;">Informasi Pesanan</div>
                <div style="background:white; padding:16px; border-radius:16px; border:1px solid #E2E8F0; margin-bottom:20px; box-shadow:0 4px 10px rgba(0,0,0,0.02);">
                    <div style="display:flex; justify-content:space-between; margin-bottom:12px;">
                        <span style="color:#64748B; font-size:13px; font-weight:500;">Pembeli</span>
                        <span id="detailCustomerName" style="font-weight:600; font-size:13px; color:#1E293B;">-</span>
                    </div>
                    <div style="height:1px; background:#F1F5F9; margin-bottom:12px;"></div>
                    <div style="display:flex; justify-content:space-between; margin-bottom:12px;">
                        <span style="color:#64748B; font-size:13px; font-weight:500;">Tanggal</span>
                        <span id="detailDate" style="font-weight:600; font-size:13px; color:#1E293B;">-</span>
                    </div>
                    <div style="height:1px; background:#F1F5F9; margin-bottom:12px;"></div>
                    <div style="display:flex; justify-content:space-between; margin-bottom:12px;">
                        <span style="color:#64748B; font-size:13px; font-weight:500;">Metode Bayar</span>
                        <span id="detailPaymentMethod" style="font-weight:600; font-size:13px; color:#1E293B;">-</span>
                    </div>
                    <div style="height:1px; background:#F1F5F9; margin-bottom:12px;"></div>
                    <div style="display:flex; justify-content:space-between; margin-bottom:12px;">
                        <span style="color:#64748B; font-size:13px; font-weight:500;">Status Bayar</span>
                        <span id="detailPaymentStatus" style="font-weight:700; font-size:13px;">-</span>
                    </div>
                    <div id="detailNotesWrap" style="display:none;">
                        <div style="height:1px; background:#F1F5F9; margin-bottom:12px;"></div>
                        <div style="display:flex; justify-content:space-between;">
                            <span style="color:#64748B; font-size:13px; font-weight:500;">Catatan</span>
                            <span id="detailNotes" style="font-weight:600; font-size:13px; color:#1E293B; text-align:right; max-width:60%;"></span>
                        </div>
                    </div>
                </div>

                <div id="detailAddressWrap" style="display:none;">
                    <div style="font-family:'Inter', sans-serif; font-weight:700; font-size:14px; margin-bottom:12px; color:#0F172A; padding-left:4px;">Alamat Pengiriman</div>
                    <div style="background:white; padding:16px; border-radius:16px; border:1px solid #E2E8F0; margin-bottom:20px; display:flex; gap:12px; align-items:flex-start; box-shadow:0 4px 10px rgba(0,0,0,0.02);">
                        <div style="padding:8px; background:#F1F5F9; border-radius:8px;"><i class="fas fa-map-marker-alt" style="color:#475569; font-size:18px;"></i></div>
                        <div id="detailAddress" style="font-family:'Inter', sans-serif; font-size:13px; color:#334155; line-height:1.5; font-weight:500;">-</div>
                    </div>
                </div>

                <div style="font-family:'Inter', sans-serif; font-weight:700; font-size:14px; margin-bottom:12px; color:#0F172A; padding-left:4px;" id="detailItemsTitle">Daftar Produk</div>
                <div style="background:white; border-radius:16px; border:1px solid #E2E8F0; margin-bottom:20px; box-shadow:0 4px 10px rgba(0,0,0,0.02);" id="detailItemsList">
                </div>

                <div style="background:white; padding:16px; border-radius:16px; border:1px solid #E2E8F0; display:flex; justify-content:space-between; align-items:center; box-shadow:0 4px 10px rgba(0,0,0,0.02);">
                    <span style="font-family:'Inter', sans-serif; font-weight:700; font-size:14px; color:#0F172A;">Total Pembayaran</span>
                    <span id="detailTotal" style="font-weight:800; font-size:18px; color:#059669;">-</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Balas Ulasan -->
    <div class="modal-overlay" id="modalReplyReview">
        <div class="modal-container" style="max-width: 500px;">
            <div class="modal-header">
                <div class="modal-title"><i class="fas fa-reply" style="color:#1976D2; margin-right:8px;"></i>Balas Ulasan</div>
                <button class="modal-close" onclick="closeModal('modalReplyReview')"><i class="fas fa-times"></i></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="formReplyReviewId">
                <div style="background:#F1F5F9; border-radius:8px; padding:12px; margin-bottom:16px; font-size:13px; color:#334155; line-height:1.5;">
                    <strong style="display:block; margin-bottom:4px; color:#0F172A;">Ulasan Pembeli:</strong>
                    <span id="reviewTextPreview"></span>
                </div>
                <div class="form-group">
                    <label class="form-label">Balasan Anda</label>
                    <textarea class="form-control" id="inputReviewReply" rows="4" placeholder="Ketik balasan Anda di sini..." style="width: 100%; padding: 12px; border: 1px solid #E2E8F0; border-radius: 8px; font-family: 'Inter', sans-serif; font-size: 14px; resize: vertical;"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn-outline" onclick="closeModal('modalReplyReview')">Batal</button>
                <button class="btn-primary" id="btnSaveReply" onclick="submitReviewReply()"><i class="fas fa-paper-plane" style="margin-right:6px;"></i>Kirim Balasan</button>
            </div>
        </div>
    </div>

    <!-- Modals -->
    <div class="modal-overlay" id="modalTarikDana">
        <div class="modal-container" style="max-width:400px;">
            <div class="modal-header">
                <div class="modal-title"><i class="fas fa-account-balance-wallet" style="color:#1976D2; margin-right:8px;"></i>Tarik Dana</div>
                <button class="modal-close" onclick="closeModal('modalTarikDana')"><i class="fas fa-times"></i></button>
            </div>
            <div class="modal-body">
                <div style="font-size:13px; color:#64748B; margin-bottom:4px;">Saldo Tersedia:</div>
                <div id="wdAvailableBalance" style="font-size:24px; font-weight:800; color:#059669; margin-bottom:20px;">Rp 0</div>
                <div class="form-group">
                    <label class="form-label">Jumlah Penarikan (Rp)</label>
                    <input type="number" id="wdAmount" class="form-input" placeholder="Contoh: 50000">
                </div>
                <div style="font-size:11px; color:#64748B; margin-top:12px; background:#F8FAFC; padding:12px; border-radius:8px;">
                    <i class="fas fa-info-circle"></i> Penarikan akan diproses ke rekening yang terdaftar di informasi toko Anda.
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn-outline" onclick="closeModal('modalTarikDana')">Batal</button>
                <button class="btn-primary" id="btnSubmitWd" onclick="submitWithdrawal()"><i class="fas fa-check"></i> Ajukan Penarikan</button>
            </div>
        </div>
    </div>
    <div class="modal-overlay" id="modalDelete">
        <div class="modal-container" style="max-width: 400px;">
            <div class="modal-body" style="text-align: center; padding-top: 32px;">
                <div style="width:72px; height:72px; border-radius:50%; background:#FEF2F2; border:4px solid #FEE2E2; display:flex; align-items:center; justify-content:center; margin:0 auto 20px; color:#DC2626; font-size:32px;">
                    <i class="fas fa-trash-alt"></i>
                </div>
                <h3 style="font-size:20px; font-weight:800; color:#0F172A; margin-bottom:8px;">Hapus Produk?</h3>
                <p style="color:#64748B; font-size:14px; line-height:1.5; margin-bottom:24px;">Apakah Anda yakin ingin menghapus produk ini? Tindakan ini tidak dapat dibatalkan.</p>
                <div style="display:flex; gap:12px;">
                    <button class="btn-outline" style="flex:1;" onclick="closeModal('modalDelete')">Batal</button>
                    <button class="btn-danger" style="flex:1;" id="btnConfirmDelete">Hapus</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal-overlay" id="modalProductForm">
        <div class="modal-container" style="padding:0; overflow:hidden;">
            <div class="modal-header" style="background: linear-gradient(135deg, #1565C0 0%, #0D47A1 50%, #002171 100%); padding: 20px 24px; display: flex; justify-content: space-between; align-items: center; border-bottom: none;">
                <div>
                    <div class="modal-title" id="formProductTitle" style="color: white; font-size: 18px; font-weight: 800; margin-bottom: 4px;">Tambah Produk</div>
                    <div id="formProductSubtitle" style="color: rgba(255,255,255,0.8); font-size: 13px; font-family: 'Inter', sans-serif;">Masukkan detail produk baru</div>
                </div>
                <button class="modal-close" onclick="closeModal('modalProductForm')" style="background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.3); color: white; width: 32px; height: 32px; border-radius: 10px; font-size: 14px; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: 0.2s;"><i class="fas fa-times"></i></button>
            </div>
            <div class="modal-body" style="padding: 24px;">
                <input type="hidden" id="formProductId">
                
                <div class="form-group">
                    <label class="form-label"><i class="fas fa-image" style="color:#0D47A1; margin-right:6px;"></i> Gambar Produk (Opsional)</label>
                    <div id="existingImagesPreview" style="display:flex; gap:8px; flex-wrap:wrap; margin-bottom:12px;"></div>
                    <input type="file" id="formProductImage" class="form-input" accept="image/*" multiple>
                    <small style="color:#94A3B8; font-size:12px;">Pilih 1 atau beberapa gambar untuk memperbarui foto produk.</small>
                </div>

                <div class="form-group">
                    <label class="form-label"><i class="fas fa-box" style="color:#0D47A1; margin-right:6px;"></i> Nama Produk</label>
                    <input type="text" id="formProductNama" class="form-input" placeholder="Masukkan nama produk" required>
                </div>

                <div class="form-group">
                    <label class="form-label"><i class="fas fa-tags" style="color:#0D47A1; margin-right:6px;"></i> Kategori</label>
                    <select id="formProductKategori" class="form-select" required></select>
                </div>

                <div class="form-group" style="display:flex; align-items:center; gap:8px;">
                    <input type="checkbox" id="formProductUseVariants" style="width:18px; height:18px;" onchange="toggleVariants()">
                    <label for="formProductUseVariants" style="font-weight:600; color:#333; cursor:pointer;">Gunakan Varian</label>
                </div>

                <div id="simplePriceStock" style="display:flex; gap:12px;">
                    <div class="form-group" style="flex:1;">
                        <label class="form-label"><i class="fas fa-tag" style="color:#0D47A1; margin-right:6px;"></i> Harga (Rp)</label>
                        <input type="number" id="formProductHarga" class="form-input" placeholder="Contoh: 50000">
                    </div>
                    <div class="form-group" style="flex:1;">
                        <label class="form-label"><i class="fas fa-cubes" style="color:#0D47A1; margin-right:6px;"></i> Stok (kg/item)</label>
                        <input type="number" id="formProductStok" class="form-input" placeholder="Contoh: 10">
                    </div>
                </div>

                <div id="variantsContainer" style="display:none; background:#F8FAFC; padding:16px; border-radius:12px; margin-bottom:16px; border:1px solid #E2E8F0;">
                    <div style="font-weight:700; margin-bottom:12px; font-size:13px; color:#0F172A;">Daftar Varian</div>
                    <div id="variantsList"></div>
                    <button type="button" onclick="addVariant()" class="btn-outline" style="width:100%; padding:8px; font-size:13px; background:white;"><i class="fas fa-plus"></i> Tambah Varian</button>
                </div>

                <div style="display:flex; gap:12px;">
                    <div class="form-group" style="flex:1;">
                        <label class="form-label"><i class="fas fa-weight-hanging" style="color:#0D47A1; margin-right:6px;"></i> Berat (kg)</label>
                        <input type="number" id="formProductBerat" class="form-input" placeholder="Contoh: 1" step="0.1" required>
                    </div>
                    <div class="form-group" style="flex:1;">
                        <label class="form-label"><i class="fas fa-water" style="color:#0D47A1; margin-right:6px;"></i> Habitat Ikan</label>
                        <select id="formProductHabitat" class="form-select" required>
                            <option value="ikan air tawar">Ikan Air Tawar</option>
                            <option value="ikan air laut">Ikan Air Laut</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label"><i class="fas fa-align-left" style="color:#0D47A1; margin-right:6px;"></i> Deskripsi Produk</label>
                    <textarea id="formProductDeskripsi" class="form-textarea" rows="4" placeholder="Jelaskan detail produk Anda..." required></textarea>
                </div>

                <div class="form-group" style="display:flex; align-items:center; gap:8px;">
                    <input type="checkbox" id="formProductAktif" checked style="width:18px; height:18px;">
                    <label for="formProductAktif" style="font-weight:600; color:#333; cursor:pointer;">Produk Aktif</label>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn-outline" onclick="closeModal('modalProductForm')">Batal</button>
                <button class="btn-primary" id="btnSaveProduct" onclick="saveProduct()">Simpan Produk</button>
            </div>
        </div>
    </div>

    <script>
        function showToast(message, type = 'error') {
            let container = document.getElementById('toastContainer');
            if(!container) {
                container = document.createElement('div');
                container.id = 'toastContainer';
                container.style.cssText = 'position:fixed; top:20px; right:20px; z-index:9999; display:flex; flex-direction:column; gap:10px; pointer-events:none;';
                document.body.appendChild(container);
            }
            const toast = document.createElement('div');
            const isError = type === 'error';
            const bgColor = isError ? '#FEF2F2' : '#F0FDF4';
            const borderColor = isError ? '#FECACA' : '#BBF7D0';
            const iconColor = isError ? '#DC2626' : '#16A34A';
            const iconClass = isError ? 'fa-exclamation-circle' : 'fa-check-circle';
            const textColor = isError ? '#991B1B' : '#166534';
            
            toast.style.cssText = `background:${bgColor}; border:1px solid ${borderColor}; color:${textColor}; padding:14px 20px; border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.1); font-family:'Inter', sans-serif; font-size:14px; font-weight:600; display:flex; align-items:center; gap:12px; transform:translateX(120%); opacity:0; transition:0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); pointer-events:auto;`;
            toast.innerHTML = '<i class="fas ' + iconClass + '" style="color:' + iconColor + '; font-size:20px;"></i> <span style="line-height:1.4;">' + message + '</span>';
            
            container.appendChild(toast);
            setTimeout(() => { toast.style.transform = 'translateX(0)'; toast.style.opacity = '1'; }, 10);
            setTimeout(() => { 
                toast.style.transform = 'translateX(120%)'; toast.style.opacity = '0'; 
                setTimeout(() => { toast.remove(); }, 400);
            }, 3500);
        }
        let globalOrders = [];
        let globalReviews = [];
        let globalProducts = [];
        let globalCategories = [];
        let targetDeleteId = null;
        let imagesToDelete = [];

        function getToken() { return localStorage.getItem('auth_token') || sessionStorage.getItem('auth_token'); }
        
        function formatRupiah(number) {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);
        }

        document.addEventListener('DOMContentLoaded', () => {
            if(!getToken()) {
                window.location.href = '/login';
                return;
            }
            loadDashboardData();
            fetchCategories();
        });

        function closeModal(id) { document.getElementById(id).style.display = 'none'; }
        function openModal(id) { document.getElementById(id).style.display = 'flex'; }

        function showEditStoreModal() {
            if (!window.sellerStats) return;
            const stats = window.sellerStats;
            const storeInfo = stats.store_info || {};
            const storeAddr = storeInfo.store_address || {};
            const storeHours = storeInfo.opening_hours || {};
            
            document.getElementById('editNamaToko').value = stats.nama_toko || storeInfo.store_name || stats.name || '';
            document.getElementById('editTelepon').value = storeInfo.phone || stats.telepon || '';
            
            // Clean up placeholder text if they haven't been set
            document.getElementById('editAlamat').value = (storeAddr.full_address && storeAddr.full_address !== 'Belum diatur') ? storeAddr.full_address : '';
            document.getElementById('editKota').value = (storeAddr.city && storeAddr.city !== 'Belum diatur') ? storeAddr.city : '';
            document.getElementById('editProvinsi').value = (storeAddr.province && storeAddr.province !== 'Belum diatur') ? storeAddr.province : '';
            document.getElementById('editDeskripsi').value = (storeInfo.description && storeInfo.description !== 'Belum ada deskripsi') ? storeInfo.description : '';
            
            const openHour = storeHours.open && storeHours.open !== 'Belum diatur' ? storeHours.open : '';
            const closeHour = storeHours.close && storeHours.close !== 'Belum diatur' ? storeHours.close : '';
            document.getElementById('editJamBuka').value = openHour ? openHour.substring(0,5) : '';
            document.getElementById('editJamTutup').value = closeHour ? closeHour.substring(0,5) : '';
            
            document.getElementById('editAccountHolder').value = storeInfo.account_holder_name || '';
            document.getElementById('editBankName').value = storeInfo.bank_name || '';
            document.getElementById('editAccountNumber').value = storeInfo.account_number || '';

            openModal('modalEditToko');
        }

        async function saveStoreInfo() {
            const btn = document.getElementById('btnSaveToko');
            btn.disabled = true; btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';
            
            const payload = {
                nama_toko: document.getElementById('editNamaToko').value,
                telepon: document.getElementById('editTelepon').value,
                alamat: document.getElementById('editAlamat').value,
                kota: document.getElementById('editKota').value,
                provinsi: document.getElementById('editProvinsi').value,
                deskripsi: document.getElementById('editDeskripsi').value,
                jam_buka: document.getElementById('editJamBuka').value,
                jam_tutup: document.getElementById('editJamTutup').value,
                account_holder_name: document.getElementById('editAccountHolder').value,
                bank_name: document.getElementById('editBankName').value,
                account_number: document.getElementById('editAccountNumber').value,
            };

            try {
                const res = await fetch('/api/user/store-info', {
                    method: 'PUT',
                    headers: { 
                        'Authorization': 'Bearer ' + getToken(), 
                        'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(payload)
                });
                
                if (res.ok) {
                    closeModal('modalEditToko');
                    loadDashboardData(); // Refresh UI
                    showToast('Informasi toko berhasil disimpan', 'success');
                } else {
                    const err = await res.json();
                    showToast('Gagal menyimpan toko: ' + (err.message || 'Error'));
                }
            } catch(e) {
                showToast('Terjadi kesalahan jaringan.');
            } finally {
                btn.disabled = false; btn.innerHTML = '<i class="fas fa-save"></i> Simpan Perubahan';
            }
        }

        async function fetchCategories() {
            try {
                const res = await fetch('/api/categories', { headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' } });
                if(res.ok) {
                    const data = await res.json();
                    globalCategories = data.data || [];
                    const sel = document.getElementById('formProductKategori');
                    sel.innerHTML = globalCategories.map(c => `<option value="${c.id}">${c.nama || c.name}</option>`).join('');
                }
            } catch(e){}
        }

        function switchTab(tabId, el) {
            try {
                document.querySelectorAll('.tab-item').forEach(btn => btn.classList.remove('active'));
                document.querySelectorAll('.tab-content').forEach(content => {
                    content.classList.remove('active');
                    content.style.display = ''; 
                });
                
                if (el && el.classList) {
                    el.classList.add('active');
                }
                
                const targetContent = document.getElementById('tab-' + tabId);
                if (targetContent) {
                    targetContent.classList.add('active');
                    targetContent.style.display = 'block'; 
                }
                
                window.scrollTo({ top: 0, behavior: 'smooth' });
            } catch (err) {
                console.error('Error switching tab:', err);
            }
        }

        async function loadDashboardData() {
            try {
                // 1. Fetch Store Info & Dashboard Stats
                const dashRes = await fetch('/api/seller/dashboard', {
                    headers: { 'Authorization': 'Bearer ' + getToken(), 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                });
                if(dashRes.ok) {
                    const dashData = await dashRes.json();
                    const stats = dashData.data || dashData;
                    window.sellerStats = stats;
                    
                    document.getElementById('storeName').textContent = stats.nama_toko || stats.name || 'Toko Saya';
                    document.getElementById('storeOwner').textContent = stats.name || 'Pemilik Toko';

                    document.getElementById('badgeRevenue').textContent = stats.formatted_available_balance || stats.formatted_total_revenue || formatRupiah(stats.total_revenue || 0);

                    if (parseFloat(stats.avg_rating || 0) > 0) {
                        document.getElementById('badgeRating').textContent = parseFloat(stats.avg_rating).toFixed(1);
                        document.getElementById('badgeRatingWrap').style.display = 'inline-flex';
                    } else {
                        document.getElementById('badgeRatingWrap').style.display = 'none';
                    }

                    document.getElementById('statProduk').textContent = stats.product_count || stats.total_products || 0;
                    document.getElementById('statPesanan').textContent = stats.order_count || stats.total_orders || 0;
                    
                    document.getElementById('lapPendapatan').textContent = stats.formatted_total_revenue || formatRupiah(stats.total_revenue || 0);
                    document.getElementById('lapPesanan').textContent = stats.order_count || stats.total_orders || 0;
                    document.getElementById('lapHabis').textContent = stats.out_of_stock_count || 0;
                    document.getElementById('lapReview').textContent = stats.unreplied_reviews || 0;
                    
                    document.getElementById('saldoPenarikan').textContent = stats.formatted_available_balance || formatRupiah(stats.available_balance || 0);
                    
                    if(stats.latest_orders) renderRecentOrders(stats.latest_orders);
                    if(stats.withdrawals_history) renderWithdrawals(stats.withdrawals_history);
                    if(stats.sales_data) renderSales(stats.sales_data);
                }

                // 2. Fetch Products
                await refreshProducts();

                // 3. Fetch Orders (paginated to avoid blank/crash on large datasets)
                await fetchAllOrdersPaginated();

            } catch(e) { console.error(e); }
        }

        async function fetchAllOrdersPaginated() {
            try {
                let page = 1;
                const perPage = 20;
                let allOrders = [];
                let hasMore = true;

                while (hasMore) {
                    const orderRes = await fetch(`/api/seller/orders?per_page=${perPage}&page=${page}`, {
                        headers: { 'Authorization': 'Bearer ' + getToken(), 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                    });

                    if (!orderRes.ok) break;

                    const orderData = await orderRes.json();
                    let orders = [];
                    if (orderData.data && Array.isArray(orderData.data.data)) orders = orderData.data.data;
                    else if (Array.isArray(orderData.data)) orders = orderData.data;
                    else if (Array.isArray(orderData)) orders = orderData;

                    allOrders = allOrders.concat(orders);
                    globalOrders = allOrders;

                    // Update filter badges with current totals
                    updateOrderFilterBadges(allOrders);

                    // Render on first page immediately so user sees content right away
                    if (page === 1) {
                        renderOrders(allOrders);
                    }

                    // Check if there are more pages
                    const lastPage = orderData.data?.last_page || orderData.last_page || 1;
                    if (page >= lastPage || orders.length < perPage) {
                        hasMore = false;
                    } else {
                        page++;
                    }
                }

                // Final render with all orders
                if (globalOrders.length > 0) {
                    updateOrderFilterBadges(globalOrders);
                    // Re-apply active filter
                    const activeBtn = document.querySelector('#tab-pesanan .order-filter-card.active');
                    if (activeBtn) {
                        const onclickAttr = activeBtn.getAttribute('onclick') || '';
                        const match = onclickAttr.match(/filterOrders\('(\w+)'/);
                        if (match && match[1] !== 'all') {
                            filterOrders(match[1], activeBtn);
                        } else {
                            renderOrders(globalOrders);
                        }
                    } else {
                        renderOrders(globalOrders);
                    }
                }

            } catch(e) {
                console.error('Error fetching orders:', e);
            }
        }

        function updateOrderFilterBadges(orders) {
            document.getElementById('filterAllCount').textContent = orders.length;
            document.getElementById('filterWaitCount').textContent = orders.filter(o => {
                const st = (o.status || '').toLowerCase();
                return st === 'menunggu' || st === 'pending' || st === 'menunggu_pembayaran' || st === 'menunggu_verifikasi';
            }).length;
            document.getElementById('filterPaidCount').textContent = orders.filter(o => (o.status || '').toLowerCase() === 'dibayar').length;
            document.getElementById('filterDoneCount').textContent = orders.filter(o => (o.status || '').toLowerCase() === 'selesai').length;
            document.getElementById('filterCancelCount').textContent = orders.filter(o => {
                const st = (o.status || '').toLowerCase();
                return st === 'dibatalkan' || st === 'batal';
            }).length;
        }

        async function refreshProducts() {
            try {
                const prodRes = await fetch('/api/seller/products', {
                    headers: { 'Authorization': 'Bearer ' + getToken(), 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                });
                if(prodRes.ok) {
                    const prodData = await prodRes.json();
                    let prods = [];
                    if(Array.isArray(prodData.data)) prods = prodData.data;
                    else if(prodData.data && Array.isArray(prodData.data.data)) prods = prodData.data.data;
                    else if(Array.isArray(prodData)) prods = prodData;
                    globalProducts = prods;
                    renderProducts(globalProducts);
                    fetchReviewsFromProducts(globalProducts);
                }
            } catch(e){}
        }

        async function fetchReviewsFromProducts(products) {
            let allReviews = [];
            for (const p of products) {
                try {
                    const res = await fetch(`/api/products/${p.id}/reviews`, {
                        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                    });
                    if (res.ok) {
                        const json = await res.json();
                        let revs = [];
                        if (json.data && json.data.reviews && Array.isArray(json.data.reviews.data)) {
                            revs = json.data.reviews.data;
                        } else if (json.data && Array.isArray(json.data)) {
                            revs = json.data;
                        } else if (Array.isArray(json.data?.data)) {
                            revs = json.data.data;
                        }

                        revs.forEach(r => {
                            r.product = p;
                            allReviews.push(r);
                        });
                    }
                } catch(e) {}
            }
            allReviews.sort((a,b) => new Date(b.created_at) - new Date(a.created_at));
            globalReviews = allReviews;
            
            const activeBtn = document.querySelector('#tab-review .filter-pill.active');
            if(activeBtn) {
                const status = activeBtn.textContent.includes('Belum') ? 'unreplied' : activeBtn.textContent.includes('Sudah') ? 'replied' : 'all';
                filterReviews(status, activeBtn);
            } else {
                renderReviews(globalReviews);
            }
        }

        function filterOrders(status, btn) {
            document.querySelectorAll('#tab-pesanan .order-filter-card').forEach(b => {
                b.classList.remove('active');
                b.style.background = b.getAttribute('data-bg');
                b.style.color = b.getAttribute('data-c');
                b.style.borderColor = 'transparent';
            });
            btn.classList.add('active');
            const color = btn.getAttribute('data-c');
            btn.style.background = color;
            btn.style.color = 'white';
            btn.style.borderColor = color;
            
            if(status === 'all') {
                renderOrders(globalOrders);
                return;
            }
            
            const filtered = globalOrders.filter(o => {
                const st = (o.status || '').toLowerCase();
                if(status === 'menunggu') return st === 'menunggu' || st === 'pending' || st === 'menunggu_pembayaran' || st === 'menunggu_verifikasi';
                if(status === 'batal') return st === 'dibatalkan' || st === 'batal';
                return st === status;
            });
            renderOrders(filtered);
        }

        function filterReviews(status, btn) {
            document.querySelectorAll('#tab-review .filter-pill').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            
            if(status === 'all') {
                renderReviews(globalReviews);
                return;
            }
            
            const filtered = globalReviews.filter(r => {
                const hasReply = !!r.review_reply;
                if(status === 'replied') return hasReply;
                if(status === 'unreplied') return !hasReply;
                return true;
            });
            renderReviews(filtered);
        }

        function getProductPriceString(p) {
            if (p.use_variants === 1 || p.use_variants === true) {
                if (p.variants && p.variants.length > 0) {
                    const activeVariants = p.variants.filter(v => v.aktif === 1 || v.aktif === true);
                    if (activeVariants.length > 0) {
                        const prices = activeVariants.map(v => parseFloat(v.harga || 0)).sort((a,b) => a-b);
                        if (prices[0] === prices[prices.length-1]) return formatRupiah(prices[0]);
                        return `\${formatRupiah(prices[0])} - \${formatRupiah(prices[prices.length-1])}`;
                    }
                }
            }
            return formatRupiah(p.harga || 0);
        }

        function renderProducts(products) {
            const container = document.getElementById('produkContainer');
            if(!products || products.length === 0) {
                container.innerHTML = `
                <div style="display:flex; flex-direction:column; align-items:center; justify-content:center; padding: 60px 32px; text-align:center;">
                    <div style="width:120px; height:120px; border-radius:50%; background:#F1F5F9; display:flex; align-items:center; justify-content:center; margin-bottom:24px;">
                        <i class="fas fa-box-open" style="font-size:48px; color:#94A3B8;"></i>
                    </div>
                    <div style="font-size:20px; font-weight:800; color:#0F172A; margin-bottom:12px; font-family:'Inter', sans-serif;">Belum Ada Produk</div>
                    <div style="font-size:14px; color:#64748B; line-height:1.5; margin-bottom:32px; font-family:'Inter', sans-serif;">
                        Anda belum menambahkan produk apapun. Yuk, mulai jualan dengan menambahkan produk pertama Anda!
                    </div>
                    <button onclick="tambahProduk()" style="background:#0EA5E9; color:white; border:none; padding:14px 24px; border-radius:12px; font-size:14px; font-weight:700; cursor:pointer; display:inline-flex; align-items:center; gap:8px; font-family:'Inter', sans-serif;">
                        <i class="fas fa-plus"></i> Tambah Produk
                    </button>
                </div>`;
                return;
            }
            container.innerHTML = products.map(p => {
                let imgUrl = '';
                if(p.gambar) {
                    if(Array.isArray(p.gambar)) imgUrl = p.gambar[0];
                    else if(typeof p.gambar === 'string') {
                        if(p.gambar.startsWith('[')) { try { const arr = JSON.parse(p.gambar); if(arr.length) imgUrl = arr[0]; } catch(e){} }
                        else imgUrl = p.gambar;
                    }
                }
                if(imgUrl && !imgUrl.startsWith('http')) {
                    if(!imgUrl.startsWith('/storage/')) imgUrl = '/storage/' + imgUrl;
                }
                
                const stok = parseInt(p.stok || 0);
                const aktif = p.aktif === 1 || p.aktif === true;
                
                let totalStok = stok;
                if ((p.use_variants === 1 || p.use_variants === true) && p.variants) {
                    totalStok = p.variants.reduce((sum, v) => sum + (v.aktif ? parseInt(v.stok || 0) : 0), 0);
                }

                const outOfStock = totalStok === 0;
                const lowStock = totalStok > 0 && totalStok <= 5;
                
                const borderColor = outOfStock ? '#FECACA' : lowStock ? '#FDE68A' : '#E2E8F0';
                const chipBg = outOfStock ? '#FEF2F2' : lowStock ? '#FFFBEB' : '#F0FDF4';
                const chipBorder = outOfStock ? '#FECACA' : lowStock ? '#FDE68A' : '#A7F3D0';
                const chipColor = outOfStock ? '#DC2626' : lowStock ? '#D97706' : '#16A34A';
                const chipIcon = outOfStock ? 'fa-exclamation-triangle' : 'fa-box';
                const chipText = outOfStock ? 'Stok Habis' : 'Sisa stok: ' + totalStok + ' kg';

                const priceStr = getProductPriceString(p);

                return `
                <div style="background: white; border-radius: 16px; border: 1px solid ${borderColor}; box-shadow: 0 4px 10px rgba(0,0,0,0.03); margin-bottom: 16px; overflow: hidden; display: flex; flex-direction: column;">
                    <!-- Content Area -->
                    <div style="padding: 14px; display: flex; gap: 14px; cursor: pointer;" onclick="editProduk(${p.id})">
                        <!-- Image & Badge -->
                        <div style="position: relative; width: 86px; height: 86px; border-radius: 12px; border: 1px solid #E2E8F0; background: #F8FAFC; flex-shrink: 0;">
                            ${imgUrl ? `<img src="${imgUrl}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 11px;">` : `<div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center;"><i class="fas fa-image" style="color: #CBD5E1; font-size: 32px;"></i></div>`}
                            
                            <div style="position: absolute; top: 6px; left: 6px; padding: 2px 6px; background: ${aktif ? '#10B981' : '#94A3B8'}; border-radius: 6px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                                <span style="color: white; font-size: 9px; font-weight: 700; font-family: 'Inter', sans-serif;">${aktif ? 'Aktif' : 'Nonaktif'}</span>
                            </div>
                        </div>

                        <!-- Info -->
                        <div style="flex: 1; display: flex; flex-direction: column; justify-content: space-between;">
                            <div>
                                <div style="font-size: 15px; font-weight: 700; color: #0F172A; margin-bottom: 6px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; text-overflow: ellipsis; line-height: 1.3;">
                                    ${p.nama || 'Nama Produk'}
                                </div>
                                <div style="font-size: 16px; font-weight: 800; color: #059669; margin-bottom: 10px;">
                                    ${priceStr}
                                </div>
                            </div>
                            <!-- Stock Chip -->
                            <div style="align-self: flex-start; padding: 4px 8px; border-radius: 6px; background: ${chipBg}; border: 1px solid ${chipBorder}; display: inline-flex; align-items: center; gap: 4px;">
                                <i class="fas ${chipIcon}" style="font-size: 11px; color: ${chipColor};"></i>
                                <span style="font-size: 11px; font-weight: 600; color: ${chipColor};">${chipText}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Action Bar -->
                    <div style="background: #F8FAFC; border-top: 1px solid #E2E8F0; padding: 10px 14px; display: flex; gap: 12px; align-items: center;">
                        <button onclick="editProduk(${p.id})" style="flex: 1; height: 42px; background: white; border: 1px solid #E2E8F0; border-radius: 10px; color: #0F172A; font-size: 13px; font-weight: 700; display: flex; justify-content: center; align-items: center; gap: 8px; cursor: pointer; transition: 0.2s;">
                            <i class="fas fa-edit" style="color: #3B82F6;"></i> Edit Produk
                        </button>
                        <button onclick="hapusProduk(${p.id})" style="width: 42px; height: 42px; background: white; border: 1px solid #FECACA; border-radius: 10px; color: #DC2626; display: flex; justify-content: center; align-items: center; cursor: pointer; transition: 0.2s;">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </div>
                </div>`;
            }).join('');
        }

        function toggleVariants() {
            const useVariants = document.getElementById('formProductUseVariants').checked;
            document.getElementById('simplePriceStock').style.display = useVariants ? 'none' : 'flex';
            document.getElementById('variantsContainer').style.display = useVariants ? 'block' : 'none';
        }

        function addVariant(v = null) {
            const list = document.getElementById('variantsList');
            const div = document.createElement('div');
            div.className = 'variant-item';
            div.style = 'display:flex; gap:8px; margin-bottom:8px; align-items:flex-end;';
            div.innerHTML = `
                <div style="flex:2;">
                    <label style="font-size:11px; font-weight:600; color:#64748B;">Nama</label>
                    <select class="form-select var-nama" style="padding:8px; font-size:13px;">
                        <option value="besar" ${v && v.nama==='besar'?'selected':''}>Besar</option>
                        <option value="sedang" ${v && v.nama==='sedang'?'selected':''}>Sedang</option>
                        <option value="kecil" ${v && v.nama==='kecil'?'selected':''}>Kecil</option>
                    </select>
                </div>
                <div style="flex:2;">
                    <label style="font-size:11px; font-weight:600; color:#64748B;">Harga</label>
                    <input type="number" class="form-input var-harga" style="padding:8px; font-size:13px;" value="${v ? v.harga : ''}">
                </div>
                <div style="flex:1;">
                    <label style="font-size:11px; font-weight:600; color:#64748B;">Stok</label>
                    <input type="number" class="form-input var-stok" style="padding:8px; font-size:13px;" value="${v ? v.stok : ''}">
                    <input type="hidden" class="var-id" value="${v && v.id ? v.id : ''}">
                </div>
                <button type="button" onclick="this.parentElement.remove()" style="background:#FEE2E2; color:#DC2626; border:none; border-radius:8px; width:36px; height:36px; cursor:pointer;"><i class="fas fa-times"></i></button>
            `;
            list.appendChild(div);
        }

        function markDeleteImage(btn, path) {
            imagesToDelete.push(path);
            btn.parentElement.style.display = 'none';
        }

        function tambahProduk() {
            imagesToDelete = [];
            document.getElementById('existingImagesPreview').innerHTML = '';
            document.getElementById('formProductTitle').textContent = 'Tambah Produk'; document.getElementById('formProductSubtitle').textContent = 'Masukkan detail produk baru';
            document.getElementById('formProductId').value = '';
            document.getElementById('formProductNama').value = '';
            document.getElementById('formProductHarga').value = '';
            document.getElementById('formProductStok').value = '';
            document.getElementById('formProductBerat').value = '';
            document.getElementById('formProductDeskripsi').value = '';
            document.getElementById('formProductImage').value = '';
            document.getElementById('formProductAktif').checked = true;
            document.getElementById('formProductUseVariants').checked = false;
            document.getElementById('variantsList').innerHTML = '';
            toggleVariants();
            openModal('modalProductForm');
        }

        function editProduk(id) {
            imagesToDelete = [];
            document.getElementById('existingImagesPreview').innerHTML = '';
            const p = globalProducts.find(x => x.id === id);
            if(!p) return;
            document.getElementById('formProductTitle').textContent = 'Edit Produk'; document.getElementById('formProductSubtitle').textContent = 'Perbarui detail produk Anda';
            document.getElementById('formProductId').value = p.id;
            document.getElementById('formProductNama').value = p.nama || '';
            document.getElementById('formProductHarga').value = p.harga ? Math.round(p.harga) : '';
            document.getElementById('formProductStok').value = p.stok || '';
            document.getElementById('formProductBerat').value = p.berat || '';
            document.getElementById('formProductDeskripsi').value = p.deskripsi || '';
            document.getElementById('formProductKategori').value = p.kategori_id || '';
            document.getElementById('formProductHabitat').value = p.jenis_ikan || 'ikan air tawar';
            document.getElementById('formProductAktif').checked = (p.aktif === true || p.aktif === 1);
            document.getElementById('formProductImage').value = '';

            const previewContainer = document.getElementById('existingImagesPreview');
            if (p.gambar && Array.isArray(p.gambar)) {
                p.gambar.forEach(img => {
                    const wrap = document.createElement('div');
                    wrap.style = "position:relative; width:64px; height:64px;";
                    wrap.innerHTML = `
                        <img src="/storage/${img}" style="width:100%; height:100%; object-fit:cover; border-radius:8px; border:1px solid #E2E8F0;">
                        <button type="button" onclick="markDeleteImage(this, '${img}')" style="position:absolute; top:-6px; right:-6px; background:#DC2626; color:white; border:none; border-radius:50%; width:20px; height:20px; font-size:10px; cursor:pointer; display:flex; align-items:center; justify-content:center;">
                            <i class="fas fa-times"></i>
                        </button>
                    `;
                    previewContainer.appendChild(wrap);
                });
            }

            const hasVariants = p.variants && p.variants.length > 0;
            document.getElementById('formProductUseVariants').checked = hasVariants;
            document.getElementById('variantsList').innerHTML = '';
            toggleVariants();
            if(hasVariants) {
                p.variants.forEach(v => addVariant(v));
            }
            openModal('modalProductForm');
        }

        async function saveProduct() {
            const id = document.getElementById('formProductId').value;
            const nama = document.getElementById('formProductNama').value;
            const harga = document.getElementById('formProductHarga').value;
            const stok = document.getElementById('formProductStok').value;
            const berat = document.getElementById('formProductBerat').value;
            const kat = document.getElementById('formProductKategori').value;
            const hab = document.getElementById('formProductHabitat').value;
            const desc = document.getElementById('formProductDeskripsi').value;
            const aktif = document.getElementById('formProductAktif').checked ? 1 : 0;
            const useVariants = document.getElementById('formProductUseVariants').checked;
            const imageFiles = document.getElementById('formProductImage').files;

            if(!nama || !berat || !kat || !desc) {
                showToast('Mohon lengkapi semua bidang yang diwajibkan.'); return;
            }
            if(!useVariants && (!harga || !stok)) {
                showToast('Harga dan Stok wajib diisi jika tidak menggunakan varian.'); return;
            }

            const btn = document.getElementById('btnSaveProduct');
            btn.disabled = true; btn.textContent = 'Menyimpan...';

            try {
                const formData = new FormData();
                formData.append('nama', nama);
                formData.append('kategori_id', kat);
                formData.append('deskripsi', desc);
                formData.append('berat', berat);
                formData.append('jenis_ikan', hab);
                formData.append('aktif', aktif);
                formData.append('use_variants', useVariants ? 1 : 0);
                
                if(!useVariants) {
                    formData.append('harga', harga);
                    formData.append('stok', stok);
                } else {
                    const varItems = document.querySelectorAll('.variant-item');
                    if(varItems.length === 0) { showToast('Tambahkan minimal 1 varian'); btn.disabled=false; btn.textContent='Simpan Produk'; return; }
                    varItems.forEach((vi, i) => {
                        formData.append(`variants[${i}][nama]`, vi.querySelector('.var-nama').value);
                        formData.append(`variants[${i}][harga]`, vi.querySelector('.var-harga').value);
                        formData.append(`variants[${i}][stok]`, vi.querySelector('.var-stok').value);
                        if(vi.querySelector('.var-id').value) formData.append(`variants[${i}][id]`, vi.querySelector('.var-id').value);
                        formData.append(`variants[${i}][aktif]`, 1);
                    });
                }

                if(imageFiles.length > 0) {
                    for(let i=0; i<imageFiles.length; i++) {
                        if(id) {
                            formData.append('gambar_baru[]', imageFiles[i]);
                        } else {
                            formData.append('gambar[]', imageFiles[i]);
                        }
                    }
                }

                if(id && imagesToDelete.length > 0) {
                    imagesToDelete.forEach(img => {
                        formData.append('hapus_gambar[]', img);
                    });
                }

                let url = '/api/seller/products';
                if(id) {
                    url = '/api/seller/products/' + id;
                    formData.append('_method', 'PUT');
                }

                const res = await fetch(url, {
                    method: 'POST', 
                    headers: { 'Authorization': 'Bearer ' + getToken(), 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: formData
                });

                if(res.ok) {
                    closeModal('modalProductForm');
                    refreshProducts();
                    showToast('Produk berhasil disimpan', 'success');
                } else {
                    const err = await res.json();
                    showToast('Gagal menyimpan produk: ' + (err.message || 'Kesalahan server'));
                }
            } catch(e) {
                showToast('Terjadi kesalahan jaringan.');
            } finally {
                btn.disabled = false; btn.textContent = 'Simpan Produk';
            }
        }

        function hapusProduk(id) {
            targetDeleteId = id;
            openModal('modalDelete');
        }

        document.getElementById('btnConfirmDelete').addEventListener('click', async () => {
            if(!targetDeleteId) return;
            const btn = document.getElementById('btnConfirmDelete');
            btn.disabled = true; btn.textContent = 'Menghapus...';
            try {
                const res = await fetch('/api/seller/products/' + targetDeleteId, {
                    method: 'DELETE',
                    headers: { 'Authorization': 'Bearer ' + getToken(), 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                });
                if(res.ok) {
                    closeModal('modalDelete');
                    refreshProducts();
                    showToast('Produk berhasil dihapus', 'success');
                } else {
                    const err = await res.json();
                    showToast(err.message || 'Gagal menghapus produk.', 'error');
                }
            } catch(e) {
                showToast('Terjadi kesalahan.');
            } finally {
                btn.disabled = false; btn.textContent = 'Hapus';
                targetDeleteId = null;
            }
        });

                function getRecentOrderCardHTML(o) {
            const st = (o.status || 'pending').toLowerCase();
            let statusTextColor = '#D97706';
            let statusBgColor = '#FEF3C7';
            let statusText = 'Menunggu';
            
            if(['selesai', 'completed'].includes(st)) {
                statusBgColor = '#D1FAE5';
                statusTextColor = '#059669';
                statusText = 'Selesai';
            } else if(['dibayar', 'paid', 'diproses', 'dikemas', 'dikirim', 'shipped'].includes(st)) {
                statusBgColor = '#DBEAFE';
                statusTextColor = '#2563EB';
                statusText = 'Diproses';
            } else if(['batal', 'cancelled', 'dibatalkan'].includes(st)) {
                statusBgColor = '#FEE2E2';
                statusTextColor = '#DC2626';
                statusText = 'Batal';
            }
            
            const customerName = o.user?.name || o.pembeli?.name || o.customer_name || 'Pembeli';
            const nomorPesanan = o.nomor_pesanan || 'Order #' + o.id;
            const total = o.total_amount || o.subtotal || o.total || 0;
            const paymentMethod = o.metode_pembayaran_label || o.metode_pembayaran || o.payment_method || '-';
            const statusPembayaran = (o.status_pembayaran || '').toLowerCase();
            const isLunas = statusPembayaran === 'dibayar' || statusPembayaran === 'paid';

            return `
            <div style="margin-bottom:12px; padding:16px; background:white; border-radius:16px; border:1px solid #F1F5F9; box-shadow:0 4px 10px rgba(0,0,0,0.02); display:flex; align-items:center; cursor:pointer; transition:all 0.2s;" onmouseover="this.style.borderColor='#CBD5E1'; this.style.transform='translateY(-2px)';" onmouseout="this.style.borderColor='#F1F5F9'; this.style.transform='translateY(0)';" onclick="showOrderDetail('${o.id}')">
                <div style="padding:12px; background:#F8FAFC; border-radius:12px; display:flex; align-items:center; justify-content:center;">
                    <i class="fas fa-shopping-bag" style="color:#64748B; font-size:24px;"></i>
                </div>
                <div style="margin-left:14px; flex:1;">
                    <div style="display:flex; justify-content:space-between; margin-bottom:6px; align-items:center;">
                        <span style="font-family:'Inter', sans-serif; font-size:14px; font-weight:700; color:#0F172A;">${nomorPesanan}</span>
                        <span style="padding:4px 8px; background:${statusBgColor}; border-radius:6px; font-family:'Inter', sans-serif; font-size:10px; font-weight:700; color:${statusTextColor};">${statusText}</span>
                    </div>
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <span style="font-family:'Inter', sans-serif; font-size:13px; font-weight:500; color:#64748B; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; max-width:140px;">${customerName}</span>
                        <span style="font-family:'Inter', sans-serif; font-size:13px; font-weight:700; color:#10B981;">${formatRupiah(total)}</span>
                    </div>
                </div>
            </div>`;
        }

        function renderRecentOrders(orders) {
            const container = document.getElementById('recentOrdersContainer');
            if(!orders || orders.length === 0) {
                container.innerHTML = `<div class="empty-state" style="padding:32px 20px; background:#F8FAFC; border-radius:16px; border:1px solid #E2E8F0; text-align:center;"><div style="width:48px; height:48px; background:white; border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 16px;"><i class="fas fa-inbox" style="font-size:24px; color:#CBD5E1;"></i></div><div style="font-size:15px; font-weight:600; color:#475569; margin-bottom:4px;">Belum ada pesanan</div><div style="font-size:13px; color:#94A3B8;">Pesanan terbaru Anda akan muncul di sini</div></div>`;
                return;
            }
            container.innerHTML = orders.slice(0, 3).map(o => getOrderCardHTML(o)).join('');
        }


        let displayedOrdersCount = 0;
        const ORDERS_PER_PAGE = 10;
        let currentFilteredOrders = [];
        let orderObserver = null;

        function renderOrders(orders, append = false) {
            const container = document.getElementById('pesananContainer');
            if(!append) {
                currentFilteredOrders = orders;
                displayedOrdersCount = 0;
            }

            if(!currentFilteredOrders || currentFilteredOrders.length === 0) {
                container.innerHTML = `<div class="empty-state"><i class="fas fa-search empty-icon"></i><div class="empty-text">Tidak ada pesanan untuk filter ini</div></div>`;
                return;
            }

            const nextOrders = currentFilteredOrders.slice(displayedOrdersCount, displayedOrdersCount + ORDERS_PER_PAGE);
            if (nextOrders.length === 0 && append) return;

            const html = nextOrders.map(o => getOrderCardHTML(o)).join('');
            
            const oldTrigger = document.getElementById('orderLoadMoreTrigger');
            if (oldTrigger) {
                if(orderObserver) orderObserver.unobserve(oldTrigger);
                oldTrigger.remove();
            }

            if (!append || displayedOrdersCount === 0) {
                container.innerHTML = html;
            } else {
                container.insertAdjacentHTML('beforeend', html);
            }
            
            displayedOrdersCount += nextOrders.length;

            if (displayedOrdersCount < currentFilteredOrders.length) {
                container.insertAdjacentHTML('beforeend', `<div id="orderLoadMoreTrigger" style="padding:16px; text-align:center; color:#94A3B8; font-size:13px; font-weight:600;"><i class="fas fa-circle-notch fa-spin"></i> Memuat lebih banyak...</div>`);
                
                if(!orderObserver) {
                    orderObserver = new IntersectionObserver((entries) => {
                        if(entries[0].isIntersecting) {
                            renderOrders(currentFilteredOrders, true);
                        }
                    }, { rootMargin: '200px' });
                }
                
                const newTrigger = document.getElementById('orderLoadMoreTrigger');
                if(newTrigger) orderObserver.observe(newTrigger);
            }
        }

        function getOrderCardHTML(o) {
            const st = (o.status || 'pending').toLowerCase();
            let statusColorRGB = '245, 158, 11'; // warning (orange) #F59E0B
            let statusColorHEX = '#F59E0B';
            let statusName = o.status_label || o.status || 'Menunggu';
            
            if(['dibayar', 'paid', 'diproses'].includes(st)) { statusColorRGB = '14, 165, 233'; statusColorHEX = '#0EA5E9'; statusName = 'Diproses'; }
            else if(['dikirim', 'shipped'].includes(st)) { statusColorRGB = '14, 165, 233'; statusColorHEX = '#0EA5E9'; statusName = 'Dikirim'; }
            else if(['selesai', 'completed'].includes(st)) { statusColorRGB = '16, 185, 129'; statusColorHEX = '#10B981'; statusName = 'Selesai'; }
            else if(['batal', 'cancelled', 'dibatalkan'].includes(st)) { statusColorRGB = '239, 68, 68'; statusColorHEX = '#EF4444'; statusName = 'Dibatalkan'; }
            
            const customerName = o.user?.name || o.pembeli?.name || o.customer_name || 'Pembeli';
            const paymentMethod = o.metode_pembayaran_label || o.metode_pembayaran || o.payment_method || '-';
            const dateStr = o.tanggal_pesan_formatted || (o.created_at ? new Date(o.created_at).toLocaleString('id-ID', {day:'2-digit', month:'2-digit', year:'numeric', hour:'2-digit', minute:'2-digit'}) : '-');
            const nomorPesanan = o.nomor_pesanan || 'Order #' + o.id;
            const total = o.total_amount || o.subtotal || o.total || 0;
            const statusPembayaran = (o.status_pembayaran || '').toLowerCase();
            const isLunas = statusPembayaran === 'dibayar' || statusPembayaran === 'paid';

            let items = o.order_items || o.orderItems || o.items || [];
            let firstItem = items[0] || {};
            let firstItemName = firstItem.nama_produk || firstItem.nama || firstItem.product?.nama || 'Item';
            let qty = firstItem.jumlah || firstItem.quantity || 1;
            let hasMore = items.length > 1;
            let additionalCount = items.length - 1;

            let firstItemImage = null;
            if(firstItem.product && firstItem.product.gambar) {
                let img = firstItem.product.gambar;
                if(Array.isArray(img)) firstItemImage = img[0];
                else if(typeof img === 'string') {
                    if(img.startsWith('[')) { try { firstItemImage = JSON.parse(img)[0]; }catch(e){} }
                    else firstItemImage = img;
                }
            } else if(firstItem.gambar) {
                let img = firstItem.gambar;
                if(Array.isArray(img)) firstItemImage = img[0];
                else if(typeof img === 'string') {
                    if(img.startsWith('[')) { try { firstItemImage = JSON.parse(img)[0]; }catch(e){} }
                    else firstItemImage = img;
                }
            }
            if(firstItemImage && !firstItemImage.startsWith('http')) firstItemImage = '/storage/' + firstItemImage;

            return `
            <div style="margin-bottom:16px; background:white; border-radius:16px; border:1px solid #E2E8F0; box-shadow:0 5px 15px rgba(0,0,0,0.03); overflow:hidden;">
              <div style="padding:12px 16px; background:linear-gradient(to bottom right, rgba(${statusColorRGB},0.15), rgba(${statusColorRGB},0.05)); display:flex; justify-content:space-between; align-items:center;">
                <div style="padding:6px 10px; background:white; border-radius:20px; box-shadow:0 2px 6px rgba(${statusColorRGB},0.2); display:flex; align-items:center; gap:6px;">
                  <div style="width:6px; height:6px; background:${statusColorHEX}; border-radius:50%;"></div>
                  <span style="font-size:10px; font-weight:800; letter-spacing:0.5px; color:${statusColorHEX};">${statusName.toUpperCase()}</span>
                </div>
                <div style="display:flex; align-items:center; gap:4px; font-size:11px; font-weight:500; color:#475569;">
                  <i class="fas fa-clock" style="font-size:14px; color:#94A3B8;"></i>
                  ${dateStr.replace(',', '')}
                </div>
              </div>

              <div style="padding:16px;">
                <div style="display:flex; justify-content:space-between; margin-bottom:16px;">
                  <div style="flex:1;">
                    <div style="font-size:14px; font-weight:800; color:#1E293B; margin-bottom:6px;">${nomorPesanan}</div>
                    <div style="display:flex; align-items:center; gap:8px;">
                      <div style="padding:4px; background:#F1F5F9; border-radius:6px;"><i class="fas fa-user" style="font-size:12px; color:#475569;"></i></div>
                      <span style="font-size:13px; font-weight:500; color:#334155;">${customerName}</span>
                    </div>
                  </div>
                  <div style="text-align:right;">
                    <div style="font-size:16px; font-weight:800; color:#059669; margin-bottom:4px;">${formatRupiah(total)}</div>
                    <div style="padding:2px 6px; background:${isLunas ? '#ECFDF5' : '#FEF2F2'}; border-radius:4px; border:1px solid ${isLunas ? '#A7F3D0' : '#FECACA'}; display:inline-flex; align-items:center; gap:4px;">
                      <i class="fas ${isLunas ? 'fa-check-circle' : 'fa-clock'}" style="font-size:10px; color:${isLunas ? '#059669' : '#DC2626'};"></i>
                      <span style="font-size:9px; font-weight:700; color:${isLunas ? '#059669' : '#DC2626'};">${isLunas ? 'LUNAS' : 'Belum Bayar'} (${paymentMethod})</span>
                    </div>
                  </div>
                </div>

                <div style="height:1px; background:#F1F5F9; margin-bottom:16px;"></div>

                <div style="padding:12px; background:white; border-radius:12px; border:1px solid #E2E8F0; display:flex; align-items:center; gap:12px;">
                  <div style="width:48px; height:48px; border-radius:8px; overflow:hidden; background:#F8FAFC; border:1px solid #E2E8F0; display:flex; justify-content:center; align-items:center;">
                    ${firstItemImage ? `<img src="${firstItemImage}" style="width:100%; height:100%; object-fit:cover;">` : `<i class="fas fa-shopping-bag" style="color:#CBD5E1; font-size:24px;"></i>`}
                  </div>
                  <div style="flex:1;">
                    <div style="font-size:14px; font-weight:700; color:#1E293B; margin-bottom:6px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">${firstItemName}</div>
                    <div style="display:flex; align-items:center; gap:8px;">
                      <span style="font-size:12px; font-weight:500; color:#64748B;">${qty} Barang</span>
                      ${hasMore ? `<div style="padding:2px 6px; background:#F1F5F9; border-radius:4px; font-size:10px; font-weight:700; color:#475569;">+${additionalCount} Produk Lainnya</div>` : ''}
                    </div>
                  </div>
                </div>

                <div style="margin-top:16px;">
                  <button onclick="showOrderDetail('${o.id}')" style="width:100%; background:white; color:#0F172A; border:1.5px solid #CBD5E1; border-radius:12px; padding:12px; font-weight:700; font-size:13px; display:flex; justify-content:center; align-items:center; gap:6px; cursor:pointer; transition:all 0.2s;" onmouseover="this.style.background='#F8FAFC'" onmouseout="this.style.background='white'">
                    Cek Detail Pesanan <i class="fas fa-arrow-right"></i>
                  </button>
                </div>
              </div>
            </div>`;
        }

        function showOrderDetail(id) {
            try {
            const o = globalOrders.find(x => String(x.id) === String(id));
            if(!o) { showToast('Order not found'); return; }

            document.getElementById('detailOrderNo').textContent = o.nomor_pesanan || 'Order #' + o.id;
            
            const st = (o.status || 'pending').toLowerCase();
            let statusColorRGB = '245, 158, 11';
            let statusColorHEX = '#F59E0B';
            let statusName = o.status_label || o.status || 'Menunggu';
            if(['dibayar', 'paid', 'diproses'].includes(st)) { statusColorRGB = '14, 165, 233'; statusColorHEX = '#0EA5E9'; statusName = 'Diproses'; }
            else if(['dikirim', 'shipped'].includes(st)) { statusColorRGB = '14, 165, 233'; statusColorHEX = '#0EA5E9'; statusName = 'Dikirim'; }
            else if(['selesai', 'completed'].includes(st)) { statusColorRGB = '16, 185, 129'; statusColorHEX = '#10B981'; statusName = 'Selesai'; }
            else if(['batal', 'cancelled', 'dibatalkan'].includes(st)) { statusColorRGB = '239, 68, 68'; statusColorHEX = '#EF4444'; statusName = 'Dibatalkan'; }
            
            const pill = document.getElementById('detailStatusPill');
            pill.textContent = statusName.toUpperCase();
            pill.style.color = statusColorHEX;
            pill.style.backgroundColor = `rgba(${statusColorRGB}, 0.1)`;
            pill.style.border = `1px solid rgba(${statusColorRGB}, 0.2)`;

            document.getElementById('detailCustomerName').textContent = o.user?.name || o.pembeli?.name || o.customer_name || 'Pembeli';

            const dateStr = o.tanggal_pesan_formatted || (o.created_at ? new Date(o.created_at).toLocaleString('id-ID', {day:'2-digit', month:'2-digit', year:'numeric', hour:'2-digit', minute:'2-digit'}) : '-');
            document.getElementById('detailDate').textContent = dateStr;
            document.getElementById('detailPaymentMethod').textContent = o.metode_pembayaran_label || o.metode_pembayaran || '-';
            
            const isLunas = (o.status_pembayaran || '').toLowerCase() === 'dibayar';
            const statusEl = document.getElementById('detailPaymentStatus');
            statusEl.textContent = isLunas ? 'LUNAS (Terverifikasi)' : 'BELUM DIBAYAR';
            statusEl.style.color = isLunas ? '#059669' : '#DC2626';

            let catatan = o.catatan || '';
            if(typeof catatan === 'object') catatan = catatan.pesan || catatan.message || JSON.stringify(catatan);
            else catatan = String(catatan);

            if (catatan.trim() !== '' && catatan !== '{}' && catatan !== '[]') {
                document.getElementById('detailNotes').textContent = catatan;
                document.getElementById('detailNotesWrap').style.display = 'block';
            } else {
                document.getElementById('detailNotesWrap').style.display = 'none';
            }

            let address = o.alamat_pengiriman || o.address || '';
            let formattedAddress = '';

            if (typeof address === 'string' && address.startsWith('{')) {
                try { address = JSON.parse(address); } catch(e) {}
            }

            if (typeof address === 'object' && address !== null) {
                formattedAddress = `
                    <div style="margin-bottom: 4px; font-size: 14px;"><strong style="color:#0F172A;">${address.nama_penerima || address.nama || '-'}</strong></div>
                    ${(address.telepon || address.phone) ? `<div style="margin-bottom: 8px; font-size: 12px; color: #64748B;"><i class="fas fa-phone" style="font-size:10px; margin-right:4px;"></i>${address.telepon || address.phone}</div>` : ''}
                    <div style="line-height:1.5; color:#334155; margin-bottom: 4px;">${address.alamat_lengkap || address.alamat || address.full_address || '-'}</div>
                    <div style="font-size: 12px; color: #64748B;">${address.kecamatan || ''}${address.kecamatan ? ', ' : ''}${address.kota || ''}${address.kota ? ', ' : ''}${address.provinsi || ''} ${address.kode_pos || ''}</div>
                `;
            } else {
                formattedAddress = String(address);
            }

            if (formattedAddress.trim() !== '' && formattedAddress !== '{}' && formattedAddress !== '[]') {
                document.getElementById('detailAddress').innerHTML = formattedAddress;
                document.getElementById('detailAddressWrap').style.display = 'block';
            } else {
                document.getElementById('detailAddressWrap').style.display = 'none';
            }

            const total = o.total_amount || o.subtotal || o.total || 0;
            document.getElementById('detailTotal').textContent = formatRupiah(total);

            let items = o.order_items || o.orderItems || o.items || [];
            document.getElementById('detailItemsTitle').textContent = `Daftar Produk (${items.length})`;
            
            const listEl = document.getElementById('detailItemsList');
            if(items.length === 0) {
                listEl.innerHTML = '<div style="padding:16px; text-align:center; color:#94A3B8;">Item tidak tersedia</div>';
            } else {
                listEl.innerHTML = items.map((item, idx) => {
                    let firstItemName = item.nama_produk || item.nama || item.product?.nama || 'Item';
                    let qty = item.jumlah || item.quantity || 1;
                    let harga = item.harga || item.harga_satuan || item.price || 0;

                    let firstItemImage = null;
                    if(item.product && item.product.gambar) {
                        let img = item.product.gambar;
                        if(Array.isArray(img)) firstItemImage = img[0];
                        else if(typeof img === 'string') {
                            if(img.startsWith('[')) { try { firstItemImage = JSON.parse(img)[0]; }catch(e){} }
                            else firstItemImage = img;
                        }
                    } else if(item.gambar) {
                        let img = item.gambar;
                        if(Array.isArray(img)) firstItemImage = img[0];
                        else if(typeof img === 'string') {
                            if(img.startsWith('[')) { try { firstItemImage = JSON.parse(img)[0]; }catch(e){} }
                            else firstItemImage = img;
                        }
                    }
                    if(firstItemImage && !firstItemImage.startsWith('http')) firstItemImage = '/storage/' + firstItemImage;
                    
                    const borderBottom = idx < items.length - 1 ? 'border-bottom:1px solid #F1F5F9;' : '';

                    return `
                    <div style="padding:16px; display:flex; gap:12px; ${borderBottom}">
                        <div style="width:50px; height:50px; border-radius:8px; overflow:hidden; background:#F8FAFC; border:1px solid #E2E8F0; display:flex; justify-content:center; align-items:center;">
                            ${firstItemImage ? `<img src="${firstItemImage}" style="width:100%; height:100%; object-fit:cover;">` : `<i class="fas fa-shopping-bag" style="color:#CBD5E1; font-size:24px;"></i>`}
                        </div>
                        <div style="flex:1;">
                            <div style="font-family:'Inter', sans-serif; font-size:14px; font-weight:600; color:#1E293B; margin-bottom:6px; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;">${firstItemName}</div>
                            <div style="display:flex; justify-content:space-between; align-items:center;">
                                <div style="font-family:'Inter', sans-serif; font-size:13px; font-weight:500; color:#64748B;">${qty}x  ${formatRupiah(harga)}</div>
                            </div>
                        </div>
                    </div>`;
                }).join('');
            }

            openModal('modalOrderDetail');
            } catch(e) {
                showToast('Error: ' + e.message);
                console.error(e);
            }
        }

        function renderSales(sales) {
            const container = document.getElementById('salesDataContainer');
            if(!sales || sales.length === 0) {
                container.innerHTML = `<div class="empty-state"><i class="fas fa-chart-line empty-icon"></i><div class="empty-text">Belum ada data penjualan 7 hari terakhir</div></div>`;
                return;
            }
            let maxSales = 0;
            sales.forEach(s => { const val = parseFloat(s.sales || s.pendapatan || 0); if(val > maxSales) maxSales = val; });
            if(maxSales === 0) maxSales = 1;

            container.innerHTML = sales.map(s => {
                const val = parseFloat(s.sales || s.pendapatan || 0);
                const pct = (val / maxSales) * 100;
                return `
                <div class="sales-bar-row">
                    <div style="width:60px; font-size:12px; font-weight:600; color:#64748B;">${s.date || s.tanggal || '-'}</div>
                    <div class="sales-bar-bg">
                        <div class="sales-bar-fill" style="width:${pct}%;"></div>
                    </div>
                    <div style="width:80px; text-align:right; font-size:12px; font-weight:700; color:#1E293B;">${formatRupiah(val)}</div>
                </div>`;
            }).join('');
        }

        function renderReviews(reviews) {
            const container = document.getElementById('reviewContainer');
            if(!reviews || reviews.length === 0) {
                container.innerHTML = `<div class="empty-state"><i class="fas fa-star empty-icon"></i><div class="empty-text">Tidak ada ulasan untuk filter ini</div></div>`;
                return;
            }
            container.innerHTML = reviews.map(r => {
                const product = r.product || {};
                const user = r.user || {};
                const hasReply = !!r.review_reply;
                const stars = Array(5).fill(0).map((_, i) => `<i class="fas fa-star" style="color: ${i < (r.rating || 0) ? '#FFC107' : '#E0E0E0'}; font-size:16px;"></i>`).join('');
                
                let imgUrl = null;
                if(product.gambar) {
                    if(Array.isArray(product.gambar)) imgUrl = product.gambar[0];
                    else if(typeof product.gambar === 'string') {
                        if(product.gambar.startsWith('[')) { try { const arr = JSON.parse(product.gambar); if(arr.length) imgUrl = arr[0]; } catch(e){} }
                        else imgUrl = product.gambar;
                    }
                }
                if(imgUrl && !imgUrl.startsWith('http')) {
                    if(!imgUrl.startsWith('/storage/')) imgUrl = '/storage/' + imgUrl;
                }

                return `
                <div style="background:white; border-radius:16px; padding:16px; margin-bottom:16px; border:2px solid ${hasReply ? 'rgba(76,175,80,0.3)' : 'rgba(255,152,0,0.3)'}; box-shadow:0 2px 8px rgba(0,0,0,0.05);">
                    <div style="display:flex; gap:16px; margin-bottom:12px; align-items:center;">
                        <div style="width:60px; height:60px; border-radius:12px; background:#F8FAFC; border:1px solid #E2E8F0; display:flex; align-items:center; justify-content:center; overflow:hidden;">
                            ${imgUrl ? `<img src="${imgUrl}" style="width:100%; height:100%; object-fit:cover;">` : `<i class="fas fa-box" style="color:#94A3B8; font-size:24px;"></i>`}
                        </div>
                        <div style="flex:1;">
                            <div style="display:flex; align-items:center; gap:4px; margin-bottom:4px;">
                                <i class="fas ${hasReply ? 'fa-check-circle' : 'fa-clock'}" style="color:${hasReply ? '#4CAF50' : '#FF9800'}; font-size:14px;"></i>
                                <span style="font-size:10px; font-weight:700; color:${hasReply ? '#4CAF50' : '#FF9800'};">${hasReply ? 'Sudah Dibalas' : 'Belum Dibalas'}</span>
                            </div>
                            <div style="font-weight:700; font-size:16px; color:#0D47A1; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;">
                                ${product.nama || 'Unknown Product'}
                            </div>
                        </div>
                    </div>
                    
                    <div style="display:flex; align-items:center; margin-bottom:8px;">
                        <div style="display:flex; gap:2px; margin-right:8px;">${stars}</div>
                        <span style="font-size:12px; color:#757575;">oleh ${user.name || 'Unknown User'}</span>
                    </div>
                    
                    ${(r.komentar && r.komentar.trim() !== '') ? `<div style="font-size:14px; color:#616161; margin-bottom:12px; line-height:1.5;">${r.komentar}</div>` : ''}
                    
                    ${hasReply ? `
                    <div style="background:rgba(76,175,80,0.1); padding:12px; border-radius:8px; margin-bottom:12px;">
                        <div style="font-weight:700; font-size:12px; color:#4CAF50; margin-bottom:4px;">Balasan Anda:</div>
                        <div style="font-size:13px; color:#388E3C; line-height:1.5;">${r.review_reply.comment || r.review_reply.reply || r.review_reply.balasan || ''}</div>
                    </div>
                    ` : ''}

                    <div style="display:flex; justify-content:flex-end;">
                        <button onclick="balasReview(${r.id})" style="background:${hasReply ? 'white' : '#1976D2'}; border:1px solid #1976D2; color:${hasReply ? '#1976D2' : 'white'}; border-radius:8px; padding:8px 16px; font-size:13px; font-weight:600; cursor:pointer; transition:0.2s;">
                            ${hasReply ? 'Edit Balasan' : 'Balas Ulasan'}
                        </button>
                    </div>
                </div>`;
            }).join('');
        }

        function balasReview(id) {
            const review = globalReviews.find(r => r.id === id);
            if (!review) return;

            document.getElementById('formReplyReviewId').value = id;
            document.getElementById('reviewTextPreview').textContent = review.komentar || '(Tidak ada teks ulasan)';
            
            if (review.review_reply) {
                document.getElementById('inputReviewReply').value = review.review_reply.comment || review.review_reply.reply || review.review_reply.balasan || '';
            } else {
                document.getElementById('inputReviewReply').value = '';
            }
            
            openModal('modalReplyReview');
        }

        async function submitReviewReply() {
            const id = document.getElementById('formReplyReviewId').value;
            const comment = document.getElementById('inputReviewReply').value.trim();
            const btn = document.getElementById('btnSaveReply');

            if (!comment) {
                showToast('Balasan tidak boleh kosong', 'error');
                return;
            }

            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';

            try {
                const res = await fetch(`/api/seller/reviews/${id}/reply`, {
                    method: 'POST',
                    headers: {
                        'Authorization': 'Bearer ' + getToken(),
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ comment })
                });
                
                const json = await res.json();
                
                if (res.ok && json.success) {
                    showToast('Balasan berhasil disimpan', 'success');
                    closeModal('modalReplyReview');
                    // Perbarui globalReviews dengan merefresh dari produk
                    fetchReviewsFromProducts(globalProducts);
                } else {
                    showToast(json.message || 'Gagal menyimpan balasan', 'error');
                }
            } catch(e) {
                showToast('Error: ' + e.message, 'error');
            } finally {
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-paper-plane" style="margin-right:6px;"></i>Kirim Balasan';
            }
        }

        function renderWithdrawals(withdrawals) {
            const container = document.getElementById('riwayatPenarikanContainer');
            if(!withdrawals || withdrawals.length === 0) {
                container.innerHTML = `<div class="empty-state"><i class="fas fa-history empty-icon"></i><div class="empty-text">Belum ada riwayat penarikan</div></div>`;
                return;
            }
            container.innerHTML = withdrawals.map(w => {
                let badgeClass = 'warning'; let st = (w.status || '').toLowerCase();
                if(st === 'approved' || st === 'selesai' || st === 'success') badgeClass = 'success';
                else if(st === 'rejected' || st === 'failed') badgeClass = 'error';
                return `
                <div class="list-card">
                    <div class="list-info">
                        <div style="display:flex; justify-content:space-between; margin-bottom:8px;">
                            <span style="font-weight:700; font-size:15px; color:#0F172A;">${formatRupiah(w.amount || w.jumlah || 0)}</span>
                            <span class="badge ${badgeClass}">${w.status || 'Pending'}</span>
                        </div>
                        <div style="font-size:12px; color:#64748B; margin-bottom:4px;">Bank: ${w.bank_name || '-'} (${w.account_number || '-'})</div>
                        <div style="font-size:11px; color:#94A3B8;">${new Date(w.created_at).toLocaleDateString('id-ID', {day:'numeric', month:'long', year:'numeric'})}</div>
                    </div>
                </div>`;
            }).join('');
        }

        function tarikDana() { 
            const bal = window.sellerStats?.available_balance || 0;
            if (bal <= 0) { showToast('Saldo Anda 0.'); return; }
            document.getElementById('wdAvailableBalance').textContent = formatRupiah(bal);
            document.getElementById('wdAmount').value = '';
            openModal('modalTarikDana');
        }

        async function submitWithdrawal() {
            const amountStr = document.getElementById('wdAmount').value;
            const amount = parseFloat(amountStr);
            const bal = window.sellerStats?.available_balance || 0;

            if(!amount || amount < 10000) { 
                showToast('Minimal penarikan Rp 10.000', 'error'); 
                return; 
            }
            if(amount > bal) {
                showToast('Saldo tidak mencukupi untuk penarikan ini.', 'error');
                return;
            }

            if(!storeInfo || !storeInfo.bank_name || !storeInfo.account_number || !storeInfo.account_holder_name) {
                showToast('Lengkapi info Rekening Bank di Pengaturan Toko terlebih dahulu.', 'error');
                return;
            }
            
            const btn = document.getElementById('btnSubmitWd');
            btn.disabled = true; btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
            
            try {
                const res = await fetch('/api/seller/withdraw', {
                    method: 'POST',
                    headers: { 'Authorization': 'Bearer ' + getToken(), 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Content-Type': 'application/json' },
                    body: JSON.stringify({ 
                        amount: amount,
                        bank_name: storeInfo.bank_name,
                        account_number: storeInfo.account_number,
                        account_name: storeInfo.account_holder_name
                    })
                });
                const data = await res.json();
                if(res.ok && data.success) {
                    showToast('Penarikan dana berhasil diajukan', 'success');
                    closeModal('modalTarikDana');
                    loadDashboardData();
                } else {
                    showToast('Gagal: ' + (data.message || 'Error'), 'error');
                }
            } catch(e) {
                showToast('Gagal memproses permintaan', 'error');
            } finally {
                btn.disabled = false; btn.innerHTML = '<i class="fas fa-check"></i> Ajukan Penarikan';
            }
        }

    </script>
</body>
</html>
















