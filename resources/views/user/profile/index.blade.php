<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>IwakMart - Profil Saya</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">

<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
        font-family: 'Inter', sans-serif;
        background: #f5f5f5;
        min-height: 100vh;
        line-height: 1.6;
    }

    /* ── Header ── */
    .header {
        background: linear-gradient(135deg, #1565C0 0%, #0D47A1 50%, #002171 100%);
        color: white;
        padding: 16px 0;
        box-shadow: 0 2px 8px rgba(0,0,0,.15);
        position: relative;
    }
    .header-content {
        max-width: 1200px;
        margin: 0 auto;
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 0 24px;
        position: relative;
        z-index: 1;
    }
    .back-btn {
        background: rgba(255,255,255,.15);
        border: none;
        color: white;
        width: 38px; height: 38px;
        border-radius: 10px;
        cursor: pointer;
        transition: background .2s;
        display: flex; align-items: center; justify-content: center;
    }
    .back-btn:hover { background: rgba(255,255,255,.25); }
    .header-icon {
        background: rgba(255,255,255,.15);
        padding: 10px;
        border-radius: 12px;
        font-size: 18px;
    }
    .header-info h1 { font-size: 18px; font-weight: 600; }

    /* ── Layout ── */
    .page-wrapper {
        max-width: 1200px;
        margin: 24px auto;
        padding: 0 24px 80px;
    }

    /* ── Sidebar ── */
    .sidebar-card {
        background: #fff;
        border-radius: 12px;
        padding: 24px 20px;
        box-shadow: 0 1px 4px rgba(0,0,0,.06);
    }
    .sidebar-avatar {
        width: 50px; height: 50px;
        border-radius: 50%;
        background: #e3f2fd;
        display: flex; align-items: center; justify-content: center;
        overflow: hidden;
        flex-shrink: 0;
    }
    .sidebar-avatar i { font-size: 22px; color: #90caf9; }
    .sidebar-avatar img { width: 100%; height: 100%; object-fit: cover; }

    .sidebar-menu a {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 12px;
        border-radius: 8px;
        text-decoration: none;
        color: #444;
        font-size: 14px;
        font-weight: 500;
        transition: all .2s;
    }
    .sidebar-menu a:hover {
        background: #f0f7ff;
        color: #1565C0;
    }
    .sidebar-menu a.active {
        background: #e3f2fd;
        color: #1565C0;
        font-weight: 600;
    }
    .sidebar-menu a i {
        width: 20px;
        text-align: center;
        font-size: 15px;
    }
    .sidebar-menu .divider {
        height: 1px;
        background: #eee;
        margin: 8px 0;
    }
    .sidebar-menu a.logout-link { color: #d32f2f; }
    .sidebar-menu a.logout-link:hover { background: #fce4ec; color: #c62828; }

    /* ── Main Card ── */
    .main-card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 1px 4px rgba(0,0,0,.06);
        min-height: 480px;
    }
    .main-card-header {
        padding: 24px 32px 16px;
        border-bottom: 1px solid #eee;
    }
    .main-card-header h4 {
        font-size: 18px;
        font-weight: 600;
        color: #222;
        margin-bottom: 4px;
    }
    .main-card-header p {
        font-size: 13px;
        color: #888;
        margin: 0;
    }
    .main-card-body { padding: 28px 32px; }

    /* ── Form rows ── */
    .form-row {
        display: flex;
        align-items: center;
        margin-bottom: 24px;
    }
    .form-label-col {
        width: 130px;
        flex-shrink: 0;
        text-align: right;
        padding-right: 20px;
        font-size: 14px;
        color: #888;
    }
    .form-value-col {
        flex: 1;
        font-size: 14px;
        color: #333;
    }
    .form-value-col input[type="text"] {
        width: 100%;
        max-width: 360px;
        padding: 8px 12px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 14px;
        font-family: inherit;
        transition: border-color .2s;
    }
    .form-value-col input[type="text"]:focus {
        outline: none;
        border-color: #1976D2;
        box-shadow: 0 0 0 3px rgba(25,118,210,.1);
    }
    .link-change {
        color: #1976D2;
        text-decoration: underline;
        font-size: 13px;
        margin-left: 8px;
        cursor: pointer;
    }
    .link-change:hover { color: #0d47a1; }

    /* ── Avatar column ── */
    .avatar-upload-area {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding-top: 8px;
    }
    .avatar-upload-circle {
        width: 110px; height: 110px;
        border-radius: 50%;
        background: #fafafa;
        border: 1px solid #eee;
        display: flex; align-items: center; justify-content: center;
        overflow: hidden;
        margin-bottom: 16px;
    }
    .avatar-upload-circle i { font-size: 48px; color: #ccc; }
    .avatar-upload-circle img { width: 100%; height: 100%; object-fit: cover; }
    .btn-pick-image {
        padding: 7px 20px;
        border: 1px solid #ddd;
        border-radius: 6px;
        background: #fff;
        font-size: 13px;
        color: #555;
        cursor: pointer;
        transition: all .2s;
        font-family: inherit;
    }
    .btn-pick-image:hover { border-color: #bbb; background: #fafafa; }
    .avatar-hint {
        margin-top: 12px;
        font-size: 12px;
        color: #999;
        line-height: 1.5;
        text-align: center;
    }

    /* ── Save button ── */
    .btn-save {
        padding: 9px 28px;
        background: #1976D2;
        color: #fff;
        border: none;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: background .2s;
        font-family: inherit;
    }
    .btn-save:hover { background: #1565C0; }
    .btn-save:disabled { background: #90caf9; cursor: not-allowed; }

    /* ── Responsive ── */
    @media (max-width: 991px) {
        .profile-sidebar { margin-bottom: 20px; }
    }
    @media (max-width: 768px) {
        .page-wrapper { padding: 16px 12px 80px; }
        .main-card-body { padding: 20px 16px; }
        .form-row { flex-direction: column; align-items: flex-start; }
        .form-label-col { text-align: left; padding: 0 0 6px; width: auto; }
    }

    /* ── Setting items ── */
    .setting-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px 0;
        border-bottom: 1px solid #f0f0f0;
    }
    .setting-item:hover { background: #fafafa; margin: 0 -16px; padding: 16px; border-radius: 8px; }
    .setting-title { font-size: 14px; font-weight: 600; color: #333; margin-bottom: 4px; }
    .setting-desc { font-size: 13px; color: #888; line-height: 1.4; }

    /* ── FAQ accordion ── */
    .faq-item {
        border: 1px solid #eee;
        border-radius: 10px;
        margin-bottom: 12px;
        overflow: hidden;
        transition: all .2s;
    }
    .faq-item:hover { border-color: #ccc; }
    .faq-q {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 18px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 500;
        color: #333;
    }
    .faq-q i { transition: transform .3s; color: #999; font-size: 12px; }
    .faq-item.open .faq-q i { transform: rotate(180deg); }
    .faq-a {
        max-height: 0;
        overflow: hidden;
        padding: 0 18px;
        font-size: 13px;
        color: #666;
        line-height: 1.6;
        transition: max-height .3s, padding .3s;
    }
    .faq-item.open .faq-a { max-height: 200px; padding: 0 18px 16px; }

    /* ── Address card ── */
    .address-card {
        padding: 20px 0;
        border-bottom: 1px solid #eee;
        background: #fff;
    }
    .address-card:last-child { border-bottom: none; }
    .address-card .addr-header { margin-bottom: 8px; display: flex; align-items: center; }
    .address-card .addr-name { font-size: 15px; font-weight: 700; color: #222; }
    .address-card .addr-separator { font-size: 14px; color: #ccc; margin: 0 8px; }
    .address-card .addr-phone { font-size: 14px; color: #666; }
    .address-card .addr-text { font-size: 14px; color: #555; margin-bottom: 4px; line-height: 1.5; }
    .address-card .addr-region { font-size: 14px; color: #555; text-transform: uppercase; margin-bottom: 16px; }
    
    .addr-bottom { display: flex; justify-content: space-between; align-items: center; margin-top: 12px; }
    .badge-utama {
        display: inline-block;
        font-size: 13px;
        font-weight: 500;
        color: #d32f2f;
        border: 1px solid #d32f2f;
        padding: 4px 10px;
        border-radius: 4px;
    }
    .addr-actions-inline { display: flex; align-items: center; justify-content: flex-end; flex-grow: 1; }
    .addr-actions-inline .action-btn {
        background: none; border: none; font-size: 14px; font-weight: 600; color: #555; padding: 4px 8px; cursor: pointer;
    }
    .addr-actions-inline .action-btn:hover { color: #1976D2; }
    .addr-actions-inline .action-btn.text-primary { color: #0D47A1; }
    .addr-actions-inline .action-sep { color: #ddd; margin: 0 4px; font-size: 14px; }
</style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="header-content">
            <button class="back-btn" onclick="if(document.referrer && document.referrer.includes(window.location.host)) { window.history.back(); } else { window.location.href='/fishmarket'; }">
                <i class="fas fa-arrow-left"></i>
            </button>
            <div class="header-icon">
                <i class="fas fa-user-circle"></i>
            </div>
            <div class="header-info">
                <h1>Profil Saya</h1>
            </div>
        </div>
    </div>

    <!-- Page Content -->
    <div class="page-wrapper">
        <!-- Loading State -->
        <div id="loadingState" class="text-center py-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-3" style="color:#888;">Memuat profil...</p>
        </div>

        <!-- Profile Content -->
        <div id="profileContent" style="display: none;">
            <div class="row g-4">
                <!-- Sidebar -->
                <div class="col-lg-3 col-md-4 profile-sidebar">
                    <div class="sidebar-card">
                        <!-- User info -->
                        <div class="d-flex align-items-center gap-3 mb-4 pb-3" style="border-bottom:1px solid #eee;">
                            <div class="sidebar-avatar">
                                <i class="fas fa-user" id="sidebarAvatarPlaceholder"></i>
                                <img id="sidebarAvatarImage" src="" alt="Avatar" style="display:none;">
                            </div>
                            <div style="min-width:0;">
                                <div class="fw-semibold text-truncate" id="sidebarUsername" style="font-size:14px;color:#222;">username</div>
                                <div style="font-size:12px;color:#999;margin-top:2px;"><i class="fas fa-pen" style="font-size:9px;margin-right:4px;"></i>Ubah Profil</div>
                            </div>
                        </div>

                        <!-- Menu links -->
                        <div class="sidebar-menu">
                            <a href="#" class="active" data-tab="profil" onclick="switchTab('profil',this)"><i class="fas fa-user" style="color:#1976D2;"></i> Profil Saya</a>
                            <a href="#" data-tab="pesanan" onclick="switchTab('pesanan',this)"><i class="fas fa-receipt" style="color:#1976D2;"></i> Riwayat Pesanan</a>
                            <a href="#" data-tab="alamat" onclick="switchTab('alamat',this)"><i class="fas fa-map-marker-alt" style="color:#4CAF50;"></i> Kelola Alamat</a>

                            <div class="divider"></div>

                            <a href="#" data-tab="notifikasi" onclick="switchTab('notifikasi',this)"><i class="far fa-bell" style="color:#FF5722;"></i> Pengaturan Notifikasi</a>
                            <a href="#" data-tab="keamanan" onclick="switchTab('keamanan',this)"><i class="fas fa-shield-alt" style="color:#795548;"></i> Keamanan</a>
                            <a href="#" data-tab="bantuan" onclick="switchTab('bantuan',this)"><i class="far fa-question-circle" style="color:#FF9800;"></i> Pusat Bantuan</a>
                            <a href="#" data-tab="tentang" onclick="switchTab('tentang',this)"><i class="fas fa-info-circle" style="color:#9C27B0;"></i> Tentang Aplikasi</a>

                            <div class="divider"></div>

                            <a href="#" onclick="confirmLogout()" class="logout-link"><i class="fas fa-sign-out-alt"></i> Keluar dari Akun</a>
                        </div>
                    </div>
                </div>

                <!-- Main Area -->
                <div class="col-lg-9 col-md-8">

                    <!-- TAB: Profil -->
                    <div class="tab-panel" id="tab-profil">
                        
                        <!-- Order Stats Area -->
                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                <a href="/orders?status=menunggu" style="text-decoration:none; display:block;">
                                <div class="stat-card" style="padding:16px 20px; background:#fff; border-radius:16px; border:1px solid #eee; display:flex; align-items:center; gap:16px; box-shadow: 0 2px 8px rgba(0,0,0,0.02);">
                                    <div style="width:48px; height:48px; border-radius:12px; background:rgba(255,152,0,0.1); display:flex; align-items:center; justify-content:center;">
                                        <i class="fas fa-clock text-warning" style="font-size:24px;"></i>
                                    </div>
                                    <div>
                                        <h3 id="pendingOrders" style="margin:0; font-weight:700; color:#333; font-size:20px;">0</h3>
                                        <div style="font-size:13px; color:#666; font-weight:500;">Menunggu Bayar</div>
                                    </div>
                                </div>
                                </a>
                            </div>
                            <div class="col-md-4">
                                <a href="/orders?status=dibayar" style="text-decoration:none; display:block;">
                                <div class="stat-card" style="padding:16px 20px; background:#fff; border-radius:16px; border:1px solid #eee; display:flex; align-items:center; gap:16px; box-shadow: 0 2px 8px rgba(0,0,0,0.02);">
                                    <div style="width:48px; height:48px; border-radius:12px; background:rgba(46,125,50,0.1); display:flex; align-items:center; justify-content:center;">
                                        <i class="fas fa-box text-success" style="font-size:24px;"></i>
                                    </div>
                                    <div>
                                        <h3 id="paidOrders" style="margin:0; font-weight:700; color:#333; font-size:20px;">0</h3>
                                        <div style="font-size:13px; color:#666; font-weight:500;">Sudah Bayar</div>
                                    </div>
                                </div>
                                </a>
                            </div>
                            <div class="col-md-4">
                                <a href="/orders?status=selesai" style="text-decoration:none; display:block;">
                                <div class="stat-card" style="padding:16px 20px; background:#fff; border-radius:16px; border:1px solid #eee; display:flex; align-items:center; gap:16px; box-shadow: 0 2px 8px rgba(0,0,0,0.02);">
                                    <div style="width:48px; height:48px; border-radius:12px; background:rgba(25,118,210,0.1); display:flex; align-items:center; justify-content:center;">
                                        <i class="fas fa-star text-primary" style="font-size:24px;"></i>
                                    </div>
                                    <div>
                                        <h3 id="unratedOrders" style="margin:0; font-weight:700; color:#333; font-size:20px;">0</h3>
                                        <div style="font-size:13px; color:#666; font-weight:500;">Beri Penilaian</div>
                                    </div>
                                </div>
                                </a>
                            </div>
                        </div>

                        <!-- Personal Info Form -->
                        <div class="main-card" style="margin-bottom:24px;">
                            <div class="main-card-header" style="border-bottom:1px solid #eee;">
                                <h5 style="margin:0; font-weight:700; color:#0D47A1; font-family:'Inter', sans-serif;">Pengaturan Profil</h5>
                                <p style="margin:4px 0 0;">Kelola informasi profil Anda untuk mengontrol, melindungi dan mengamankan akun</p>
                            </div>
                            <div class="main-card-body">
                                <div class="row">
                                    <div class="col-md-8" style="border-right:1px solid #eee; padding-right:32px;">
                                        <form id="profileForm">
                                            <div class="form-row">
                                                <div class="form-label-col">Nama Lengkap</div>
                                                <div class="form-value-col">
                                                    <input type="text" id="profileNameInput" value="" placeholder="Masukkan Nama Lengkap">
                                                    <div id="profileName" style="display:none;"></div>
                                                </div>
                                            </div>
                                            <div class="form-row">
                                                <div class="form-label-col">Email</div>
                                                <div class="form-value-col">
                                                    <input type="email" id="profileEmailInput" value="" disabled style="background:#f8f9fa; color:#6c757d; cursor:not-allowed;" title="Email tidak dapat diubah">
                                                    <span id="profileEmail" style="display:none;"></span>
                                                </div>
                                            </div>
                                            <div class="form-row">
                                                <div class="form-label-col">No. Telepon</div>
                                                <div class="form-value-col">
                                                    <input type="tel" id="profilePhoneInput" value="" placeholder="Masukkan No. Telepon">
                                                    <span id="profilePhone" style="display:none;"></span>
                                                </div>
                                            </div>
                                            <div class="form-row" style="margin-top:16px;">
                                                <div class="form-label-col"></div>
                                                <div class="form-value-col">
                                                    <button type="button" class="btn-save" id="saveProfileBtn" onclick="saveProfile()" style="border-radius:12px;">Simpan Perubahan</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="avatar-upload-area">
                                            <div class="avatar-upload-circle">
                                                <i class="fas fa-user" id="avatarPlaceholder"></i>
                                                <img id="avatarImage" src="" alt="Avatar" style="display:none;">
                                            </div>
                                            <button class="btn-pick-image" onclick="changeAvatar()" style="border-radius:12px;">Pilih Gambar</button>
                                            <div class="avatar-hint">

                                            Ukuran gambar: maks. 1 MB<br>
                                            Format gambar: .JPEG, .PNG
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </div>

                        <!-- Recent Orders -->
                        <div id="recentOrdersSection" class="main-card" style="display:none;">
                            <div class="main-card-header d-flex justify-content-between align-items-center" style="border-bottom:1px solid #eee;">
                                <h5 style="margin:0; font-weight:700; color:#0D47A1; font-family:'Inter', sans-serif;">Pesanan Terbaru</h5>
                                <a href="#" onclick="switchTab('pesanan', document.querySelector('[data-tab=pesanan]'))" style="font-size:13px; color:#1976D2; font-weight:600; text-decoration:none;">Lihat Semua</a>
                            </div>
                            <div class="main-card-body" id="recentOrdersContainer" style="padding:24px;">
                                <!-- Orders injected via JS -->
                            </div>
                        </div>
                    </div>

                    <!-- TAB: Pesanan -->
                    <div class="tab-panel" id="tab-pesanan" style="display:none;">
                        <div class="main-card">
                            <div class="main-card-header d-flex justify-content-between align-items-center">
                                <div>
                                    <h4>Riwayat Pesanan</h4>
                                    <p>Lacak semua pesanan ikan Anda</p>
                                </div>
                            </div>
                            
                            <!-- Filter Tabs -->
                            <div style="padding: 0 24px; border-bottom: 1px solid #eee; display:flex; overflow-x:auto; gap:24px; margin-bottom:16px;">
                                <a href="javascript:void(0)" onclick="filterFullOrders(null, this)" class="order-filter-link active" style="padding-bottom:12px; font-weight:600; color:#1976D2; border-bottom:3px solid #1976D2; text-decoration:none; white-space:nowrap;">Semua</a>
                                <a href="javascript:void(0)" onclick="filterFullOrders('menunggu', this)" class="order-filter-link" style="padding-bottom:12px; font-weight:600; color:#666; border-bottom:3px solid transparent; text-decoration:none; white-space:nowrap;">Menunggu</a>
                                <a href="javascript:void(0)" onclick="filterFullOrders('dibayar', this)" class="order-filter-link" style="padding-bottom:12px; font-weight:600; color:#666; border-bottom:3px solid transparent; text-decoration:none; white-space:nowrap;">Dibayar</a>
                                <a href="javascript:void(0)" onclick="filterFullOrders('selesai', this)" class="order-filter-link" style="padding-bottom:12px; font-weight:600; color:#666; border-bottom:3px solid transparent; text-decoration:none; white-space:nowrap;">Selesai</a>
                                <a href="javascript:void(0)" onclick="filterFullOrders('dibatalkan', this)" class="order-filter-link" style="padding-bottom:12px; font-weight:600; color:#666; border-bottom:3px solid transparent; text-decoration:none; white-space:nowrap;">Dibatalkan</a>
                            </div>

                            <div class="main-card-body" id="fullOrdersContainer" style="padding:0 24px 24px;">
                                <div class="text-center p-4">
                                    <div class="spinner-border text-primary" role="status"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- TAB: Kelola Alamat -->
                    <div class="tab-panel" id="tab-alamat" style="display:none;">
                    <div class="main-card">
                        <div class="main-card-header" style="display:flex;align-items:center;justify-content:space-between;">
                            <div>
                                <h4>Kelola Alamat</h4>
                                <p>Atur alamat pengiriman Anda</p>
                            </div>
                            <button class="btn-save" onclick="showAddAddressModal()" style="white-space:nowrap;"><i class="fas fa-plus me-1"></i> Tambah Alamat</button>
                        </div>
                        <div class="main-card-body" id="addressListContainer">
                            <div class="text-center py-4" id="addressLoading">
                                <div class="spinner-border spinner-border-sm text-primary"></div>
                                <p class="mt-2" style="color:#888;font-size:13px;">Memuat alamat...</p>
                            </div>
                            <div id="addressList"></div>
                            <div id="addressEmpty" style="display:none;" class="text-center py-5">
                                <i class="fas fa-map-marker-alt" style="font-size:48px;color:#ddd;"></i>
                                <p class="mt-3" style="color:#999;font-size:14px;">Belum ada alamat tersimpan</p>
                                <button class="btn-save mt-2" onclick="showAddAddressModal()"><i class="fas fa-plus me-1"></i> Tambah Alamat Baru</button>
                            </div>
                        </div>
                    </div>
                    </div>

                    <!-- TAB: Pengaturan Notifikasi -->
                    <div class="tab-panel" id="tab-notifikasi" style="display:none;">
                    <div class="main-card">
                        <div class="main-card-header">
                            <h4>Pengaturan Notifikasi</h4>
                            <p>Atur preferensi notifikasi aplikasi Anda</p>
                        </div>
                        <div class="main-card-body">
                            <div class="setting-item">
                                <div><div class="setting-title">Notifikasi Pesanan</div><div class="setting-desc">Terima pemberitahuan ketika ada update status pesanan</div></div>
                                <div class="form-check form-switch"><input class="form-check-input" type="checkbox" checked style="width:42px;height:22px;cursor:pointer;"></div>
                            </div>
                            <div class="setting-item">
                                <div><div class="setting-title">Notifikasi Promo</div><div class="setting-desc">Terima info promo dan diskon terbaru</div></div>
                                <div class="form-check form-switch"><input class="form-check-input" type="checkbox" checked style="width:42px;height:22px;cursor:pointer;"></div>
                            </div>
                            <div class="setting-item">
                                <div><div class="setting-title">Notifikasi Chat</div><div class="setting-desc">Terima pemberitahuan pesan baru dari penjual</div></div>
                                <div class="form-check form-switch"><input class="form-check-input" type="checkbox" checked style="width:42px;height:22px;cursor:pointer;"></div>
                            </div>
                            <div class="setting-item" style="border:none;">
                                <div><div class="setting-title">Notifikasi Email</div><div class="setting-desc">Terima ringkasan notifikasi via email</div></div>
                                <div class="form-check form-switch"><input class="form-check-input" type="checkbox" style="width:42px;height:22px;cursor:pointer;"></div>
                            </div>
                        </div>
                    </div>
                    </div>

                    <!-- TAB: Keamanan -->
                    <div class="tab-panel" id="tab-keamanan" style="display:none;">
                    <div class="main-card">
                        <div class="main-card-header">
                            <h4>Keamanan</h4>
                            <p>Kelola keamanan akun Anda</p>
                        </div>
                        <div class="main-card-body">
                            <div class="setting-item" onclick="showChangePasswordDialog()" style="cursor:pointer;">
                                <div>
                                    <div class="setting-title">Ubah Password</div>
                                    <div class="setting-desc">Perbarui password akun Anda secara berkala untuk keamanan</div>
                                </div>
                                <i class="fas fa-chevron-right" style="color:#ccc;"></i>
                            </div>
                            <div class="setting-item" style="cursor:pointer;">
                                <div>
                                    <div class="setting-title">Verifikasi 2 Langkah</div>
                                    <div class="setting-desc">Tambahkan lapisan keamanan ekstra untuk akun Anda</div>
                                </div>
                                <span style="font-size:12px;color:#999;background:#f5f5f5;padding:4px 10px;border-radius:4px;">Segera Hadir</span>
                            </div>
                            <div class="setting-item" style="border:none;cursor:pointer;">
                                <div>
                                    <div class="setting-title">Riwayat Login</div>
                                    <div class="setting-desc">Lihat aktivitas login terakhir di akun Anda</div>
                                </div>
                                <span style="font-size:12px;color:#999;background:#f5f5f5;padding:4px 10px;border-radius:4px;">Segera Hadir</span>
                            </div>
                        </div>
                    </div>
                    </div>

                    <!-- TAB: Pusat Bantuan -->
                    <div class="tab-panel" id="tab-bantuan" style="display:none;">
                    <div class="main-card">
                        <div class="main-card-header">
                            <h4>Pusat Bantuan</h4>
                            <p>Temukan jawaban atas pertanyaan Anda</p>
                        </div>
                        <div class="main-card-body">
                            <div class="faq-item" onclick="this.classList.toggle('open')">
                                <div class="faq-q"><span>Bagaimana cara memesan ikan?</span><i class="fas fa-chevron-down"></i></div>
                                <div class="faq-a">Pilih produk ikan yang Anda inginkan, tambahkan ke keranjang, kemudian lanjutkan ke halaman checkout untuk menyelesaikan pesanan.</div>
                            </div>
                            <div class="faq-item" onclick="this.classList.toggle('open')">
                                <div class="faq-q"><span>Bagaimana cara melacak pesanan saya?</span><i class="fas fa-chevron-down"></i></div>
                                <div class="faq-a">Buka menu Riwayat Pesanan di halaman profil Anda. Anda dapat melihat status terkini dari setiap pesanan.</div>
                            </div>
                            <div class="faq-item" onclick="this.classList.toggle('open')">
                                <div class="faq-q"><span>Bagaimana cara menghubungi penjual?</span><i class="fas fa-chevron-down"></i></div>
                                <div class="faq-a">Anda dapat menghubungi penjual melalui fitur chat yang tersedia di halaman detail produk atau halaman toko penjual.</div>
                            </div>
                            <div class="faq-item" onclick="this.classList.toggle('open')">
                                <div class="faq-q"><span>Apakah bisa membatalkan pesanan?</span><i class="fas fa-chevron-down"></i></div>
                                <div class="faq-a">Pesanan dapat dibatalkan selama status masih "Menunggu Pembayaran". Setelah pembayaran dikonfirmasi, pesanan tidak dapat dibatalkan.</div>
                            </div>
                            
                            <div style="margin-top:32px; padding:24px; background:rgba(25,118,210,0.04); border-radius:16px; border:1px solid rgba(25,118,210,0.1);">
                                <div style="display:flex; align-items:center; margin-bottom:16px;">
                                    <i class="fas fa-headset" style="font-size:24px; color:#1976D2; margin-right:12px;"></i>
                                    <h5 style="margin:0; font-weight:700; color:#1976D2; font-family:'Inter', sans-serif;">Kontak Customer Service</h5>
                                </div>
                                <div style="display:flex; flex-direction:column; gap:12px;">
                                    <div style="display:flex; align-items:center; gap:12px; color:#555;">
                                        <i class="fas fa-envelope" style="width:20px; text-align:center; color:#888;"></i>
                                        <span style="font-size:14px; font-weight:500;">support@iwakmart.com</span>
                                    </div>
                                    <div style="display:flex; align-items:center; gap:12px; color:#555;">
                                        <i class="fas fa-clock" style="width:20px; text-align:center; color:#888;"></i>
                                        <span style="font-size:14px; font-weight:500;">08:00 - 22:00 WIB (Setiap Hari)</span>
                                    </div>
                                </div>
                                <div style="margin-top:20px;">
                                    <button onclick="contactCS()" style="width:100%; padding:12px; background:#1976D2; color:white; border:none; border-radius:12px; font-weight:700; font-size:14px; cursor:pointer; display:flex; align-items:center; justify-content:center; gap:8px;">
                                        <i class="fas fa-comments"></i> Hubungi Customer Service
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    </div>

                    <!-- TAB: Tentang Aplikasi -->
                    <div class="tab-panel" id="tab-tentang" style="display:none;">
                    <div class="main-card">
                        <div class="main-card-header">
                            <h4>Tentang Aplikasi</h4>
                            <p>Informasi mengenai IwakMart</p>
                        </div>
                        <div class="main-card-body">
                            <div class="text-center py-3">
                                <div style="width:80px;height:80px;border-radius:20px;background:linear-gradient(135deg,#1976D2,#0D47A1);display:inline-flex;align-items:center;justify-content:center;margin-bottom:16px;">
                                    <i class="fas fa-fish" style="font-size:36px;color:white;"></i>
                                </div>
                                <h5 style="color:#0D47A1;font-weight:700;">IwakMart</h5>
                                <p style="color:#888;font-size:13px;">Versi 1.0.0</p>
                            </div>
                            <div class="setting-item">
                                <div><div class="setting-title">Marketplace Ikan Segar Terpercaya</div><div class="setting-desc">Platform jual-beli ikan segar langsung dari petani dan pengepul terpercaya di seluruh Indonesia.</div></div>
                            </div>
                            <div class="setting-item">
                                <div><div class="setting-title">Kontak</div><div class="setting-desc">support@iwakmart.com</div></div>
                            </div>
                            <div class="setting-item" style="border:none;">
                                <div><div class="setting-title">Hak Cipta</div><div class="setting-desc">© 2026 IwakMart. Seluruh hak dilindungi.</div></div>
                            </div>
                        </div>
                    </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Floating CS Button -->
    <button onclick="contactCS()" style="position:fixed; bottom:24px; right:24px; z-index:999; padding:12px 24px; border-radius:30px; background:linear-gradient(135deg, #1976D2, #1565C0); color:white; border:none; box-shadow:0 6px 16px rgba(25,118,210,0.4); display:flex; align-items:center; justify-content:center; gap:10px; cursor:pointer; transition:transform 0.2s, box-shadow 0.2s;" onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 8px 24px rgba(25,118,210,0.5)';" onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 6px 16px rgba(25,118,210,0.4)';">
        <i class="fas fa-headset" style="font-size:20px;"></i>
        <span style="font-family:'Inter', sans-serif; font-size:14px; font-weight:600; white-space:nowrap;">Customer Service</span>
    </button>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="/js/auth.js"></script>
<script src="/js/realtime-chat.js"></script>
<script>
    let user = null;
    let orderStats = { total: 0, pending: 0, cancelled: 0 };

    // Load profile data on page load
    document.addEventListener('DOMContentLoaded', function() {
        if (window.IwakMartRealtimeChat) {
            window.IwakMartRealtimeChat.initialize({
                panelTitle: 'Customer Service',
                primaryColor: '#1976D2',
                bottomOffset: '100px'
            });
        }
        
        fetchProfile();
        fetchOrderStats();
        
        // Handle direct tab navigation via query string
        const params = new URLSearchParams(window.location.search);
        const tab = params.get('tab');
        if (tab) {
            const linkEl = document.querySelector(`[data-tab="${tab}"]`);
            if (linkEl) {
                switchTab(tab, linkEl);
            }
        }
    });


    function normalizeUserFromPayload(payload) {
        if (!payload) return null;

        const baseUser = payload.user ? { ...payload.user } : { ...payload };

        // Normalize role relation objects into plain role-name array.
        if (Array.isArray(baseUser.roles)) {
            baseUser.roles = baseUser.roles
                .map(role => {
                    if (typeof role === 'string') return role;
                    if (role && typeof role === 'object' && role.name) return role.name;
                    return null;
                })
                .filter(Boolean);
        }

        if (Array.isArray(payload.roles)) {
            const payloadRoles = payload.roles
                .map(role => {
                    if (typeof role === 'string') return role;
                    if (role && typeof role === 'object' && role.name) return role.name;
                    return null;
                })
                .filter(Boolean);

            if (Array.isArray(baseUser.roles)) {
                const merged = [...baseUser.roles, ...payloadRoles];
                baseUser.roles = [...new Set(merged)];
            } else {
                baseUser.roles = [...new Set(payloadRoles)];
            }
        }

        if (!baseUser.primary_role && payload.primary_role) {
            baseUser.primary_role = payload.primary_role;
        }

        if (typeof baseUser.is_seller === 'undefined' && typeof payload.is_seller !== 'undefined') {
            baseUser.is_seller = payload.is_seller;
        }

        return baseUser;
    }

    function getNormalizedRoleNames(user) {
        if (!user) return [];

        const roleNames = [];

        if (Array.isArray(user.roles)) {
            for (const role of user.roles) {
                if (typeof role === 'string') {
                    roleNames.push(role);
                    continue;
                }

                if (role && typeof role === 'object' && role.name) {
                    roleNames.push(role.name);
                }
            }
        }

        if (user.primary_role && typeof user.primary_role === 'string') {
            roleNames.push(user.primary_role);
        }

        if (user.role && typeof user.role === 'string') {
            roleNames.push(user.role);
        }

        return [...new Set(roleNames)];
    }

    function showNotification(type, title, text) {
        if (window.Swal && typeof window.Swal.fire === 'function') {
            return window.Swal.fire({
                icon: type,
                title,
                text
            });
        }

        alert(text || title);
        return Promise.resolve();
    }



    // Fetch user profile
    async function fetchProfile() {
        try {
            // Prefer API profile endpoint so role flags stay in sync with backend
            const profileResponse = await authenticatedFetch('/api/user');
            if (profileResponse && profileResponse.ok) {
                const profileData = await profileResponse.json();
                if (profileData.success) {
                    user = normalizeUserFromPayload(profileData.data);
                    displayProfile();
                    return;
                }
            }

            // Fallback auth status check for session-only environments
            const authResponse = await fetch('/auth-test');
            const authData = await authResponse.json();
            if (!authData.authenticated) {
                window.location.href = '/login';
                return;
            }

            user = normalizeUserFromPayload(authData);
            displayProfile();

        } catch (error) {
            console.error('Error fetching profile:', error);
            showError('Gagal memuat profil');
        }
    }

    // Utility functions for safe DOM access
    function safeGetElement(id) {
        const element = document.getElementById(id);
        if (!element) {
            console.warn(`Element with ID '${id}' not found`);
        }
        return element;
    }

    function safeSetText(id, text) {
        const element = safeGetElement(id);
        if (element) {
            element.textContent = text;
        }
        return element;
    }

    function safeSetDisplay(id, displayValue) {
        const element = safeGetElement(id);
        if (element) {
            element.style.display = displayValue;
        }
        return element;
    }

    // Display profile data
    function displayProfile() {
        if (!user) return;

        // Form fields
        const nameInput = document.getElementById('profileNameInput');
        if (nameInput) nameInput.value = user.name || '';
        
        const emailInput = document.getElementById('profileEmailInput');
        if (emailInput) emailInput.value = user.email || '';
        
        const phoneInput = document.getElementById('profilePhoneInput');
        if (phoneInput) phoneInput.value = user.phone || '';
        
        const storeNameInput = document.getElementById('profileStoreName');
        if (storeNameInput) storeNameInput.value = user.store_name || '';

        // Texts
        safeSetText('sidebarUsername', user.name || '-');

        // Avatars
        if (user.avatar) {
            const avatarUrl = user.avatar.startsWith('http') ? user.avatar : '/storage/' + user.avatar;
            
            safeSetDisplay('sidebarAvatarPlaceholder', 'none');
            const sidebarImg = safeGetElement('sidebarAvatarImage');
            if (sidebarImg) {
                sidebarImg.src = avatarUrl;
                sidebarImg.style.display = 'block';
            }
            
            safeSetDisplay('avatarPlaceholder', 'none');
            const mainImg = safeGetElement('avatarImage');
            if (mainImg) {
                mainImg.src = avatarUrl;
                mainImg.style.display = 'block';
            }
        }


        // Hide loading and show content
        safeSetDisplay('loadingState', 'none');
        safeSetDisplay('profileContent', 'block');
    }

    // Save profile from the main form
    function saveProfile() {
        const nameInput = document.getElementById('profileNameInput');
        const phoneInput = document.getElementById('profilePhoneInput');
        if (!nameInput) return;
        
        const name = nameInput.value;
        const phone = phoneInput ? phoneInput.value : user.phone;
        const btn = document.getElementById('saveProfileBtn');
        const oldText = btn.innerHTML;
        
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';
        btn.disabled = true;

        // In a real app, this should be an API call
        // Mock success
        setTimeout(() => {
            user.name = name;
            user.phone = phone;
            displayProfile();
            showSuccess('Profil berhasil diperbarui');
            
            btn.innerHTML = oldText;
            btn.disabled = false;
        }, 800);
    }



    /**
     * Cek apakah user memiliki role penjual (multi-role aware)
     * Mendukung format API baru dengan array roles
     */
    function hasSellerPermissions(user) {
        if (!user) return false;

        // Check dalam array roles (format baru dari API)
        const sellerRoles = ['penjual_biasa', 'pengepul', 'pemilik_tambak', 'seller', 'penjual'];
        const roleNames = getNormalizedRoleNames(user);

        if (roleNames.length > 0) {
            return sellerRoles.some(role => roleNames.includes(role));
        }

        // Backward compatibility: check role singular
        if (user.role && sellerRoles.includes(user.role)) {
            return true;
        }

        // New normalized field from auth-test/api payload
        if (user.primary_role && sellerRoles.includes(user.primary_role)) {
            return true;
        }

        // Check is_seller flag
        if (user.is_seller === true) {
            return true;
        }

        // Check permissions array
        if (Array.isArray(user.permissions) && user.permissions.includes('sell')) {
            return true;
        }

        return false;
    }

    /**
     * Cek apakah user memiliki role tertentu (multi-role aware)
     */
    function hasRole(user, roleName) {
        if (!user) return false;
        return getNormalizedRoleNames(user).includes(roleName);
    }

    function hasPenjualBiasaRole(user) {
        return hasRole(user, 'penjual_biasa');
    }

    // Fetch order statistics
    async function fetchOrderStats() {
        try {
            const response = await authenticatedFetch('/api/orders?per_page=100');

            if (response && response.ok) {
                const data = await response.json();
                let orders = [];
                if (data.success === true && data.data) {
                    orders = data.data.data ? data.data.data : (Array.isArray(data.data) ? data.data : []);
                } else if (data.data) {
                    orders = Array.isArray(data.data) ? data.data : [];
                }

                let pending = 0;
                let paid = 0;
                let unrated = 0;

                orders.forEach(order => {
                    const status = (order.status || '').toLowerCase();
                    if (status === 'pending' || status === 'menunggu') {
                        pending++;
                    } else if (['dibayar', 'paid', 'selesai', 'completed'].includes(status)) {
                        paid++;
                    }

                    if (['dibayar', 'selesai'].includes(status)) {
                        if (order.order_items && Array.isArray(order.order_items)) {
                            order.order_items.forEach(item => {
                                if (item.has_review !== true) {
                                    unrated++;
                                }
                            });
                        }
                    }
                });

                safeSetText('pendingOrders', pending);
                safeSetText('paidOrders', paid);
                safeSetText('unratedOrders', unrated);
                
                currentOrdersList = orders;

                // Render Pesanan Terbaru
                const recentOrders = orders.slice(0, 3);
                const recentContainer = document.getElementById('recentOrdersContainer');
                if (recentContainer && recentOrders.length > 0) {
                    recentContainer.innerHTML = recentOrders.map(order => renderOrderCard(order)).join('');
                    document.getElementById('recentOrdersSection').style.display = 'block';
                }
                
                renderFullOrders(null);

                console.log('Order Stats Synced from API');
            }
        } catch (error) {
            console.error('Error fetching order stats:', error);
            safeSetText('pendingOrders', '0');
            safeSetText('paidOrders', '0');
            safeSetText('unratedOrders', '0');
        }
    }

    let currentOrdersList = [];

    function renderOrderCard(order) {
        let statusColor = '#FF9800';
        let statusIcon = 'fa-clock';
        let statusText = 'Menunggu';
        const rawStatus = (order.status || '').toLowerCase();
        
        let hasUnreviewed = false;
        const orderItems = order.items || order.order_items || [];
        if (orderItems && Array.isArray(orderItems)) {
            hasUnreviewed = orderItems.some(item => item.has_review !== true);
        }

        let displayStatus = rawStatus;
        if (['dibayar', 'selesai'].includes(rawStatus)) {
            displayStatus = hasUnreviewed ? 'dibayar' : 'selesai';
        }

        if (displayStatus === 'selesai' || rawStatus === 'selesai' || rawStatus === 'completed') {
            statusColor = '#4CAF50';
            statusIcon = 'fa-check-circle';
            statusText = 'Selesai';
        } else if (displayStatus === 'dibatalkan' || displayStatus === 'cancelled') {
            statusColor = '#F44336';
            statusIcon = 'fa-times-circle';
            statusText = 'Dibatalkan';
        } else if (displayStatus === 'dibayar') {
            statusColor = '#1976D2';
            statusIcon = 'fa-box';
            statusText = hasUnreviewed ? 'Beri Penilaian' : 'Diproses';
        } else {
            statusText = 'Menunggu Pembayaran';
        }

        // Render items
        let itemsHtml = '';
        if (orderItems && Array.isArray(orderItems) && orderItems.length > 0) {
            itemsHtml = orderItems.map(item => {
                let imageUrl = '';
                try {
                    let rawGambar = item.product ? item.product.gambar : null;
                    if (rawGambar) {
                        if (Array.isArray(rawGambar)) {
                            if (rawGambar.length > 0) imageUrl = rawGambar[0];
                        } else if (typeof rawGambar === 'string') {
                            if (rawGambar.startsWith('[')) {
                                let arr = JSON.parse(rawGambar);
                                if (Array.isArray(arr) && arr.length > 0) imageUrl = arr[0];
                            } else {
                                imageUrl = rawGambar;
                            }
                        }
                    }
                } catch(e) {}
                
                // Ensure imageUrl is a string to prevent startsWith error
                imageUrl = (typeof imageUrl === 'string') ? imageUrl.trim() : '';
                
                let imgTag = imageUrl ? `<img src="${imageUrl.startsWith('http') ? imageUrl : '/storage/' + imageUrl}" style="width:100%;height:100%;object-fit:cover;border-radius:8px;">` : `<i class="fas fa-image" style="color:#ccc; font-size:24px;"></i>`;
                
                return `
                <div style="display:flex; gap:12px; margin-bottom:12px;">
                    <div style="width:52px; height:52px; border-radius:8px; background:rgba(25,118,210,0.08); display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                        ${imgTag}
                    </div>
                    <div style="flex-grow:1;">
                        <div style="font-weight:600; color:#333; font-size:13px; line-height:1.4; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;">${item.nama_produk || 'Produk Ikan'}</div>
                        ${item.nama_varian ? `<div style="font-size:12px; color:#666;">Varian: ${item.nama_varian}</div>` : ''}
                        <div style="font-size:12px; color:#888;">${item.jumlah || 0} kg x Rp ${parseInt(item.harga || 0).toLocaleString('id-ID')}</div>
                    </div>
                </div>
                `;
            }).join('');
        } else {
            itemsHtml = `<div style="font-size:13px; color:#888; font-style:italic;">Detail produk tidak tersedia</div>`;
        }

        let dateStr = '';
        try {
            const d = new Date(order.created_at || order.tanggal_pesan || new Date());
            dateStr = d.toLocaleDateString('id-ID', {day:'numeric', month:'short', year:'numeric'});
        } catch(e) {}

        return `
        <div style="border:1px solid #eee; border-radius:20px; margin-bottom:16px; box-shadow:0 4px 15px rgba(0,0,0,0.04); background:#fff; overflow:hidden;">
            <!-- Header -->
            <div style="display:flex; justify-content:space-between; align-items:center; background:#fdfdfd; border-bottom:1px solid #eee; padding:12px 20px;">
                <div style="display:flex; align-items:center; gap:8px;">
                    <i class="fas fa-shopping-bag" style="color:#666; font-size:14px;"></i>
                    <span style="font-size:12px; color:#555; font-weight:600;">${dateStr}</span>
                </div>
                <div style="display:flex; align-items:center; gap:6px; padding:4px 10px; background:${statusColor}15; color:${statusColor}; border-radius:8px; border:1px solid ${statusColor}30;">
                    <i class="fas ${statusIcon}" style="font-size:11px;"></i>
                    <span style="font-size:11px; font-weight:700;">${statusText}</span>
                </div>
            </div>
            
            <!-- Body -->
            <div style="padding:20px;">
                <div style="font-weight:700; color:#222; font-size:15px; margin-bottom:16px; font-family:'Inter', sans-serif;">${order.nomor_pesanan || order.invoice_number || 'Pesanan #' + order.id}</div>
                ${itemsHtml}
            </div>

            <!-- Footer -->
            <div style="border-top:1px solid #eee; padding:16px 20px; display:flex; justify-content:space-between; align-items:center;">
                <div>
                    <div style="font-size:12px; color:#666; margin-bottom:2px;">Total Belanja</div>
                    <div style="font-weight:800; color:#1976D2; font-size:15px;">Rp ${parseInt(order.total || order.total_amount || 0).toLocaleString('id-ID')}</div>
                </div>
                <div>
                    <a href="/orders/${order.id}" style="display:inline-block; text-decoration:none; background:${statusText==='Beri Penilaian' ? '#fff' : '#1976D2'}; border:${statusText==='Beri Penilaian' ? '1px solid #1976D2' : '1px solid #1976D2'}; color:${statusText==='Beri Penilaian' ? '#1976D2' : '#fff'}; padding:8px 16px; border-radius:10px; font-size:13px; font-weight:600;">Lihat Detail</a>
                </div>
            </div>
        </div>
        `;
    }

    async function filterFullOrders(status, el) {
        if (el) {
            document.querySelectorAll('.order-filter-link').forEach(link => {
                link.style.color = '#666';
                link.style.borderBottomColor = 'transparent';
                link.classList.remove('active');
            });
            el.style.color = '#1976D2';
            el.style.borderBottomColor = '#1976D2';
            el.classList.add('active');
        }

        const container = document.getElementById('fullOrdersContainer');
        if (container) {
            container.innerHTML = `
                <div style="text-align:center; padding:40px 20px;">
                    <i class="fas fa-spinner fa-spin" style="font-size:32px; color:#1976D2; margin-bottom:16px;"></i>
                    <div style="color:#666; font-size:14px; font-weight:500;">Memperbarui status pesanan...</div>
                </div>
            `;
        }

        try {
            const response = await authenticatedFetch('/api/orders?per_page=100');
            if (response && response.ok) {
                const data = await response.json();
                let orders = [];
                if (data.success === true && data.data) {
                    orders = data.data.data ? data.data.data : (Array.isArray(data.data) ? data.data : []);
                } else if (data.data) {
                    orders = Array.isArray(data.data) ? data.data : [];
                }
                currentOrdersList = orders;
            }
        } catch(e) {
            console.error("Gagal memperbarui riwayat pesanan", e);
        }

        currentDisplayedCount = ITEMS_PER_PAGE;
        renderFullOrders(status);
    }

    let currentDisplayedCount = 5;
    const ITEMS_PER_PAGE = 5;

    function renderFullOrders(statusFilter, isLoadMore = false) {
        const container = document.getElementById('fullOrdersContainer');
        if (!container) return;

        let filtered = currentOrdersList;
        if (statusFilter) {
            filtered = currentOrdersList.filter(order => {
                const rawStatus = (order.status || '').toLowerCase();
                
                let hasUnreviewed = false;
                const orderItems = order.items || order.order_items || [];
                if (orderItems && Array.isArray(orderItems)) {
                    hasUnreviewed = orderItems.some(item => item.has_review !== true);
                }

                let displayStatus = rawStatus;
                if (['dibayar', 'paid', 'selesai', 'completed'].includes(rawStatus)) {
                    displayStatus = hasUnreviewed ? 'dibayar' : 'selesai';
                }

                if (statusFilter === 'menunggu') return ['pending', 'menunggu'].includes(displayStatus);
                if (statusFilter === 'dibayar') return ['dibayar'].includes(displayStatus);
                if (statusFilter === 'selesai') return ['selesai'].includes(displayStatus);
                if (statusFilter === 'dibatalkan') return ['dibatalkan', 'cancelled'].includes(displayStatus);
                
                return true;
            });
        }

        if (filtered.length === 0) {
            container.innerHTML = `
                <div class="text-center" style="padding:48px 0;">
                    <i class="fas fa-receipt" style="font-size:48px; color:#ddd; margin-bottom:16px;"></i>
                    <h5 style="color:#555; font-weight:600;">Belum ada pesanan</h5>
                    <p style="color:#888; font-size:14px;">Pesanan Anda dengan status ini akan muncul di sini</p>
                </div>
            `;
            return;
        }

        if (!isLoadMore) {
            currentDisplayedCount = ITEMS_PER_PAGE;
        }

        const itemsToShow = filtered.slice(0, currentDisplayedCount);
        let html = itemsToShow.map(order => renderOrderCard(order)).join('');

        if (currentDisplayedCount < filtered.length) {
            html += `
                <div class="text-center mt-3 mb-2">
                    <button class="btn btn-outline-primary" style="border-radius:20px; padding:8px 24px; font-weight:600; font-size:13px;" onclick="loadMoreOrders('${statusFilter || ''}')">
                        <i class="fas fa-chevron-down me-1"></i> Tampilkan Lebih Banyak
                    </button>
                </div>
            `;
        }

        container.innerHTML = html;
    }

    function loadMoreOrders(statusFilter) {
        currentDisplayedCount += ITEMS_PER_PAGE;
        renderFullOrders(statusFilter, true);
    }



    // Handle dashboard penjual access - check role only when clicked
    async function handleBuyerDashboardAccess() {
        if (!user) {
            showError('Silakan login terlebih dahulu');
            return;
        }

        // Refresh lightweight user auth payload before checking seller permission
        try {
            const profileResponse = await authenticatedFetch('/api/user');
            if (profileResponse && profileResponse.ok) {
                const profileData = await profileResponse.json();
                if (profileData.success) {
                    user = normalizeUserFromPayload(profileData.data);
                }
            }
        } catch (error) {
            console.warn('Unable to refresh user role before seller check:', error);
        }

        // Requirement: direct access only when user has penjual_biasa role
        if (hasPenjualBiasaRole(user)) {
            console.log('User has penjual_biasa role, redirecting to dashboard');
            window.location.href = '/seller/dashboard';
            return;
        }

        // User does not have penjual_biasa role, show registration modal
        console.log('User does not have penjual_biasa role, showing registration modal');
        showSellerRegistrationModal();
    }

    // Show seller registration modal
    function showSellerRegistrationModal() {
        // Create beautiful registration modal
        const modal = document.createElement('div');
        modal.className = 'modal fade';
        modal.innerHTML = `
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-warning text-white">
                        <h5 class="modal-title">
                            <i class="fas fa-store me-2"></i>Daftar Sebagai Penjual
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="text-center mb-4">
                            <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                <i class="fas fa-store text-warning fa-2x"></i>
                            </div>
                            <h4 class="mt-3 text-warning">Mulai Berjualan di IwakMart!</h4>
                            <p class="text-muted">Bergabunglah dengan ribuan penjual lainnya dan raih kesuksesan dalam bisnis ikan Anda.</p>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="card border-0 bg-light h-100">
                                    <div class="card-body text-center">
                                        <i class="fas fa-chart-line text-success fa-2x mb-3"></i>
                                        <h6>Tingkatkan Penjualan</h6>
                                        <small class="text-muted">Jangkauan lebih luas untuk produk ikan Anda</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card border-0 bg-light h-100">
                                    <div class="card-body text-center">
                                        <i class="fas fa-users text-info fa-2x mb-3"></i>
                                        <h6>Komunitas Besar</h6>
                                        <small class="text-muted">Bergabung dengan ribuan pembeli aktif</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="card border-0 bg-light h-100">
                                    <div class="card-body text-center">
                                        <i class="fas fa-tools text-primary fa-2x mb-3"></i>
                                        <h6>Tools Lengkap</h6>
                                        <small class="text-muted">Dashboard dan tools untuk mengelola toko</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card border-0 bg-light h-100">
                                    <div class="card-body text-center">
                                        <i class="fas fa-shield-alt text-success fa-2x mb-3"></i>
                                        <h6>Aman & Terpercaya</h6>
                                        <small class="text-muted">Platform yang aman untuk bertransaksi</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Gratis!</strong> Tidak ada biaya pendaftaran. Anda dapat langsung mulai berjualan setelah mendaftar.
                        </div>

                        <div class="text-muted small">
                            <p><strong>Dengan mendaftar sebagai penjual, Anda menyetujui:</strong></p>
                            <ul class="mb-0">
                                <li>Menjual produk ikan yang berkualitas dan segar</li>
                                <li>Memberikan informasi produk yang akurat</li>
                                <li>Melayani pembeli dengan baik dan responsif</li>
                                <li>Mengikuti kebijakan dan aturan platform IwakMart</li>
                            </ul>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times me-1"></i>Batal
                        </button>
                        <button type="button" class="btn btn-warning" onclick="registerAsSeller()" id="registerSellerBtn">
                            <i class="fas fa-store me-1"></i>Daftar Sebagai Penjual
                        </button>
                    </div>
                </div>
            </div>
        `;

        document.body.appendChild(modal);
        const bootstrapModal = new bootstrap.Modal(modal);
        bootstrapModal.show();

        // Remove modal from DOM when hidden
        modal.addEventListener('hidden.bs.modal', function () {
            modal.remove();
        });
    }

    // Handle seller registration
    function registerAsSeller() {
        const registerBtn = document.getElementById('registerSellerBtn');
        const originalText = registerBtn.innerHTML;

        // Show loading state
        registerBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Mendaftar...';
        registerBtn.disabled = true;

        // Make API call to register as seller using authenticatedFetch
        authenticatedFetch('/api/register-seller', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({})
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Close modal
                const modal = bootstrap.Modal.getInstance(document.querySelector('.modal'));
                modal.hide();

                // Update user object dengan multi-role aware
                if (user) {
                    // Tambahkan role baru ke array roles
                    if (Array.isArray(user.roles)) {
                        if (!user.roles.includes('penjual_biasa')) {
                            user.roles.push('penjual_biasa');
                        }
                    } else {
                        user.roles = [user.role || 'pembeli', 'penjual_biasa'];
                    }
                    // Keep backward compatibility
                    user.role = 'penjual_biasa';

                    // Update role badge immediately
                    const roleElement = document.getElementById('profileRole');
                    if (roleElement) {
                        roleElement.textContent = 'Penjual';
                        roleElement.className = 'badge bg-warning';
                    }
                }

                // Show success message and redirect to seller dashboard
                if (window.Swal && typeof window.Swal.fire === 'function') {
                    window.Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: 'Anda berhasil terdaftar sebagai penjual. Mengarahkan ke dashboard penjual...',
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        // Redirect to seller dashboard
                        window.location.href = '/seller/dashboard';
                    });
                } else {
                    alert('Anda berhasil terdaftar sebagai penjual. Mengarahkan ke dashboard penjual...');
                    // Redirect to seller dashboard
                    window.location.href = '/seller/dashboard';
                }
            } else {
                if ((data.message || '').toLowerCase().includes('sudah terdaftar sebagai penjual')) {
                    window.location.href = '/seller/dashboard';
                    return;
                }
                
                let errorMessage = 'Gagal mendaftar sebagai penjual';
                if (data.errors && Object.keys(data.errors).length > 0) {
                    errorMessage = Object.values(data.errors)[0][0];
                } else if (data.message) {
                    errorMessage = data.message;
                }
                throw new Error(errorMessage);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('error', 'Error!', error.message || 'Terjadi kesalahan saat mendaftar sebagai penjual');
        })
        .finally(() => {
            // Reset button state
            registerBtn.innerHTML = originalText;
            registerBtn.disabled = false;
        });
    }

    // Show edit profile dialog
    function showEditDialog() {
        // Create modal for edit profile
        const modal = document.createElement('div');
        modal.className = 'modal fade';
        modal.innerHTML = `
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Profil</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nama</label>
                            <input type="text" class="form-control" id="editName" value="${user.name || ''}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" id="editEmail" value="${user.email || ''}" disabled>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">No. Telepon</label>
                            <input type="text" class="form-control" id="editPhone" value="${user.phone || ''}">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="button" class="btn btn-primary" onclick="updateProfile()">Simpan</button>
                    </div>
                </div>
            </div>
        `;
        document.body.appendChild(modal);
        const bootstrapModal = new bootstrap.Modal(modal);
        bootstrapModal.show();
    }

    // Update profile
    async function updateProfile() {
        const name = safeGetElement('editName')?.value || '';
        const phone = safeGetElement('editPhone')?.value || '';

        try {
            // Mock update - in real app, send to API
            user.name = name;
            user.phone = phone;

            displayProfile();

            // Close modal
            const modal = document.querySelector('.modal');
            if (modal) {
                const bootstrapModal = bootstrap.Modal.getInstance(modal);
                bootstrapModal.hide();
                modal.remove();
            }

            showSuccess('Profil berhasil diperbarui');
        } catch (error) {
            console.error('Error updating profile:', error);
            showError('Gagal memperbarui profil');
        }
    }

    // Menu functions
    function showOrderHistory() {
        window.location.href = '/orders';
    }

    function showNotificationSettings() { switchTab('notifikasi', document.querySelector('[data-tab="notifikasi"]')); }
    function showSecuritySettings() { switchTab('keamanan', document.querySelector('[data-tab="keamanan"]')); }
    function showHelpCenter() { switchTab('bantuan', document.querySelector('[data-tab="bantuan"]')); }
    function showAboutApp() { switchTab('tentang', document.querySelector('[data-tab="tentang"]')); }

    // ── Tab switching ──
    let addressesLoaded = false;
    function switchTab(tabName, linkEl) {
        // Hide all tab panels
        document.querySelectorAll('.tab-panel').forEach(p => p.style.display = 'none');
        // Show target
        const target = document.getElementById('tab-' + tabName);
        if (target) target.style.display = 'block';

        // Update active sidebar link
        document.querySelectorAll('.sidebar-menu a[data-tab]').forEach(a => a.classList.remove('active'));
        if (linkEl) linkEl.classList.add('active');

        // Lazy-load addresses
        if (tabName === 'alamat' && !addressesLoaded) {
            addressesLoaded = true;
            fetchAddresses();
        }
    }

    // ── Address management ──
    async function fetchAddresses() {
        try {
            const response = await authenticatedFetch('/api/addresses');
            if (response && response.ok) {
                const data = await response.json();
                const list = data.data || [];
                renderAddresses(list);
            } else {
                document.getElementById('addressLoading').style.display = 'none';
                document.getElementById('addressEmpty').style.display = 'block';
            }
        } catch (e) {
            console.error('Error fetching addresses:', e);
            document.getElementById('addressLoading').style.display = 'none';
            document.getElementById('addressEmpty').style.display = 'block';
        }
    }

    let currentAddresses = [];
    
    function renderAddresses(list) {
        document.getElementById('addressLoading').style.display = 'none';
        const container = document.getElementById('addressList');
        const empty = document.getElementById('addressEmpty');
        
        currentAddresses = list; // store for editing

        if (!list || list.length === 0) {
            container.innerHTML = '';
            empty.style.display = 'block';
            return;
        }
        empty.style.display = 'none';

        container.innerHTML = list.map(addr => {
            const isMain = addr.utama || addr.is_main || addr.is_default || addr.is_primary;
            const regionParts = [addr.kecamatan, addr.kota, addr.provinsi].filter(Boolean).join(', ');
            const regionText = regionParts + (addr.kode_pos ? ', ' + addr.kode_pos : '');

            return `
            <div class="address-card">
                <div class="addr-header">
                    <span class="addr-name">${addr.nama_penerima || addr.name || '-'}</span>
                    <span class="addr-separator"> | </span>
                    <span class="addr-phone">${addr.telepon || addr.phone || ''}</span>
                </div>
                <div class="addr-text">${addr.alamat_lengkap || addr.address || '-'}</div>
                <div class="addr-region">${regionText.toUpperCase()}</div>
                
                <div class="addr-bottom">
                    <div class="addr-badge-container">
                        ${isMain ? '<span class="badge-utama">Utama</span>' : ''}
                    </div>
                    <div class="addr-actions-inline">
                        ${!isMain ? `<button class="action-btn text-primary" onclick="setMainAddress(${addr.id})">Jadikan Utama</button><span class="action-sep">|</span>` : ''}
                        <button class="action-btn" onclick="editAddress(${addr.id})">Ubah</button>
                        <span class="action-sep">|</span>
                        <button class="action-btn" onclick="deleteAddress(${addr.id})">Hapus</button>
                    </div>
                </div>
            </div>`;
        }).join('');
    }
    async function setMainAddress(id) {
        try {
            const response = await authenticatedFetch('/api/addresses/' + id + '/set-as-main', { method: 'PUT' });
            if (response && response.ok) {
                showSuccess('Alamat utama berhasil diubah');
                fetchAddresses();
            } else { showError('Gagal mengubah alamat utama'); }
        } catch (e) { showError('Error: ' + e.message); }
    }

    async function deleteAddress(id) {
        if (!confirm('Yakin ingin menghapus alamat ini?')) return;
        try {
            const response = await authenticatedFetch('/api/addresses/' + id, { method: 'DELETE' });
            if (response && response.ok) {
                showSuccess('Alamat berhasil dihapus');
                fetchAddresses();
            } else { showError('Gagal menghapus alamat'); }
        } catch (e) { showError('Error: ' + e.message); }
    }

    function editAddress(id) {
        const addr = currentAddresses.find(a => a.id === id);
        if (addr) showAddAddressModal(addr);
    }

    function showAddAddressModal(address = null) {
        const modal = document.createElement('div');
        modal.className = 'modal fade';
        const title = address ? 'Ubah Alamat' : 'Tambah Alamat Baru';
        const btnText = address ? 'Simpan Perubahan' : 'Simpan Alamat';
        
        const inputStyle = 'border-radius:12px; padding:12px 16px; border:1px solid #ddd; background:#fff; font-size:14px;';
        const labelStyle = 'font-size:13px; color:#666; margin-bottom:8px; display:block; font-weight:500;';
        
        modal.innerHTML = `
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content" style="border:none;border-radius:20px; overflow:hidden;">
                    <div class="modal-header" style="border-bottom:1px solid #eee;padding:20px 24px; background:#fff;">
                        <div class="d-flex align-items-center">
                            <h5 class="modal-title" style="font-weight:700;color:#0D47A1; margin:0; font-family:'Inter', sans-serif;">${title}</h5>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body" style="padding:24px; background:#fafafa;">
                        <input type="hidden" id="addrId" value="${address ? address.id : ''}">
                        
                        <div class="mb-4">
                            <label style="${labelStyle}">Nama Penerima</label>
                            <input type="text" class="form-control" id="addrName" style="${inputStyle}" value="${address?.nama_penerima || address?.name || ''}" placeholder="Masukkan nama penerima">
                        </div>
                        
                        <div class="mb-4">
                            <label style="${labelStyle}">No. Telepon</label>
                            <input type="text" class="form-control" id="addrPhone" style="${inputStyle}" value="${address?.telepon || address?.phone || ''}" placeholder="Contoh: 081234567890">
                        </div>
                        
                        <div class="mb-4">
                            <label style="${labelStyle}">Provinsi, Kota, Kecamatan, Kode Pos</label>
                            
                            <button type="button" id="btnCurrentLocation" class="btn w-100 mb-2" onclick="useCurrentLocation()" style="border-radius:12px; font-weight:600; font-size:13px; padding:10px; background-color:#f0f7ff; color:#1976D2; border:1px solid #cce4ff;">
                                <i class="fas fa-location-arrow me-2"></i>Gunakan Lokasi Saat Ini
                            </button>
                            
                            <!-- Hidden inputs to store values -->
                            <input type="hidden" id="addrProvince" value="${address?.provinsi || ''}">
                            <input type="hidden" id="addrCity" value="${address?.kota || ''}">
                            <input type="hidden" id="addrDistrict" value="${address?.kecamatan || ''}">
                            <input type="hidden" id="addrPostal" value="${address?.kode_pos || ''}">

                            <!-- Fake input box to trigger modal -->
                            <div id="regionSelectorBtn" onclick="toggleRegionSelector()" style="${inputStyle} cursor:pointer; display:flex; justify-content:space-between; align-items:center;">
                                <div id="regionSelectorText" style="color: ${address?.provinsi ? '#333' : '#999'}">
                                    ${address?.provinsi ? 
                                        `<strong>${address.provinsi}</strong><br>${address.kota}<br>${address.kecamatan}<br>${address.kode_pos}` 
                                        : 'Pilih Lokasi'}
                                </div>
                                <i class="fas fa-chevron-down" id="regionChevron" style="color:#ccc; transition:transform 0.2s;"></i>
                            </div>

                            <!-- INLINE DROPDOWN -->
                            <div id="regionDropdown" style="display:none; margin-top:8px; border:1px solid #ddd; border-radius:12px; background:#fff; overflow:hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
                                <div style="display:flex; align-items:center; border-bottom:1px solid #eee; padding:12px 16px; background:#f8f9fa;">
                                    <button class="btn btn-sm" id="btnBackRegion" style="display:none; padding:0 8px 0 0;" onclick="goBackRegion()"><i class="fas fa-arrow-left text-primary"></i></button>
                                    <h6 id="regionModalTitle" style="margin:0; font-weight:600; font-size:13px; color:#555;">Pilih Provinsi</h6>
                                </div>
                                <div id="regionSearchArea" style="padding: 10px 16px; border-bottom: 1px solid #eee; background:#fff;">
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text" style="background:#fff; border-right:none; border-radius:8px 0 0 8px;"><i class="fas fa-search text-muted"></i></span>
                                        <input type="text" id="regionSearchInput" class="form-control" placeholder="Cari..." style="border-left:none; border-radius:0 8px 8px 0; font-size:13px;" onkeyup="filterRegionList()">
                                    </div>
                                </div>
                                <div style="max-height:250px; overflow-y:auto; padding:0;">
                                    <div id="regionLoading" class="text-center p-3" style="display:none;">
                                        <div class="spinner-border spinner-border-sm text-primary" role="status"></div>
                                        <div class="mt-2 text-muted" style="font-size:12px;">Memuat...</div>
                                    </div>
                                    <ul class="list-group list-group-flush" id="regionList" style="margin:0;"></ul>
                                    
                                    <div id="postalInputArea" style="display:none; padding: 16px;">
                                        <label style="font-size:12px; color:#666; margin-bottom:6px; display:block; font-weight:500;">Masukkan Kode Pos</label>
                                        <input type="number" id="manualPostalCode" class="form-control" style="border-radius:8px; padding:10px 12px; border:1px solid #ddd; font-size:13px;" placeholder="Contoh: 62281">
                                        <button class="btn text-white w-100 mt-3" onclick="confirmRegionSelection()" style="background: linear-gradient(135deg, #1976D2, #0D47A1); border-radius:8px; padding:10px; font-weight:600; font-size:13px;">Selesai</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-2">
                            <label style="${labelStyle}">Alamat Lengkap</label>
                            <textarea class="form-control" id="addrFull" rows="3" style="${inputStyle}" placeholder="Nama jalan, gedung, no. rumah, dll">${address?.alamat_lengkap || address?.address || ''}</textarea>
                        </div>
                    </div>
                    <div class="modal-footer" style="border-top:1px solid #eee;padding:16px 24px; display:flex; gap:12px; background:#fff;">
                        <button type="button" class="btn btn-outline-secondary flex-grow-1" data-bs-dismiss="modal" style="border-radius:12px; padding:12px; font-weight:600;">Batal</button>
                        <button type="button" class="btn text-white flex-grow-1" onclick="submitAddress()" style="background: linear-gradient(135deg, #1976D2, #0D47A1); border-radius:12px; padding:12px; font-weight:600;">${btnText}</button>
                    </div>
                </div>
            </div>
        `;
        document.body.appendChild(modal);
        const bsModal = new bootstrap.Modal(modal);
        bsModal.show();
        modal.addEventListener('hidden.bs.modal', () => modal.remove());
    }

    // ── Region Selector Logic ──
    let regionState = { prov: {id:'', name:''}, city: {id:'', name:''}, dist: {id:'', name:''}, postal: '' };
    
    function useCurrentLocation() {
        if (!navigator.geolocation) {
            alert('Geolokasi tidak didukung oleh browser Anda');
            return;
        }

        const btn = document.getElementById('btnCurrentLocation');
        const originalHtml = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Mencari lokasi...';
        btn.disabled = true;

        navigator.geolocation.getCurrentPosition(async (position) => {
            try {
                const lat = position.coords.latitude;
                const lon = position.coords.longitude;
                // Fetch reverse geocoding from OpenStreetMap (Nominatim)
                const res = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lon}&zoom=18&addressdetails=1`, {
                    headers: { 'Accept-Language': 'id' }
                });
                const data = await res.json();
                
                if (data && data.address) {
                    const addr = data.address;
                    const prov = addr.state || addr.region || '';
                    let city = addr.city || addr.town || addr.county || addr.municipality || '';
                    const dist = addr.village || addr.suburb || addr.city_district || addr.quarter || '';
                    const postal = addr.postcode || '';
                    
                    // Clean up "Kabupaten" from city name if present
                    if(city.toLowerCase().startsWith('kabupaten')) {
                        city = city.replace(/kabupaten/i, '').trim();
                    }
                    
                    const road = [addr.road, (addr.house_number ? 'No. ' + addr.house_number : '')].filter(Boolean).join(' ');
                    
                    regionState = {
                        prov: {id:'', name: prov},
                        city: {id:'', name: city},
                        dist: {id:'', name: dist},
                        postal: postal
                    };
                    
                    document.getElementById('addrProvince').value = prov;
                    document.getElementById('addrCity').value = city;
                    document.getElementById('addrDistrict').value = dist;
                    document.getElementById('addrPostal').value = postal;
                    
                    if(road && !document.getElementById('addrFull').value) {
                        document.getElementById('addrFull').value = road;
                    }
                    
                    const regionText = [prov, city, dist, postal ? postal : ''].filter(Boolean).join('<br>');
                    
                    document.getElementById('regionSelectorText').innerHTML = `<strong>${prov || 'Provinsi'}</strong><br>${city || 'Kota'}<br>${dist || 'Kecamatan'}<br>${postal}`;
                    document.getElementById('regionSelectorText').style.color = '#333';
                    
                } else {
                    alert('Detail alamat tidak ditemukan dari lokasi Anda.');
                }
            } catch (e) {
                alert('Gagal mengambil detail alamat.');
                console.error(e);
            } finally {
                btn.innerHTML = originalHtml;
                btn.disabled = false;
            }
        }, (error) => {
            alert('Akses lokasi ditolak atau gagal: ' + error.message);
            btn.innerHTML = originalHtml;
            btn.disabled = false;
        }, { enableHighAccuracy: true });
    }

    function toggleRegionSelector() {
        const drop = document.getElementById('regionDropdown');
        const chevron = document.getElementById('regionChevron');
        if (drop.style.display === 'none') {
            drop.style.display = 'block';
            chevron.style.transform = 'rotate(180deg)';
            if (document.getElementById('regionList').innerHTML === '') {
                loadProvinces();
            }
        } else {
            drop.style.display = 'none';
            chevron.style.transform = 'rotate(0deg)';
        }
    }

    function filterRegionList() {
        const query = document.getElementById('regionSearchInput').value.toLowerCase();
        const items = document.querySelectorAll('#regionList li');
        items.forEach(li => {
            const text = li.innerText.toLowerCase();
            li.style.display = text.includes(query) ? '' : 'none';
        });
    }

    function resetRegionSearch() {
        document.getElementById('regionSearchInput').value = '';
        document.getElementById('regionSearchArea').style.display = 'block';
        filterRegionList();
    }

    async function loadProvinces() {
        resetRegionSearch();
        document.getElementById('btnBackRegion').style.display = 'none';
        document.getElementById('regionModalTitle').innerText = 'Pilih Provinsi';
        document.getElementById('postalInputArea').style.display = 'none';
        const list = document.getElementById('regionList');
        const loading = document.getElementById('regionLoading');
        list.style.display = 'none';
        loading.style.display = 'block';

        try {
            const res = await fetch('https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json');
            const data = await res.json();
            list.innerHTML = data.map(item => `
                <li class="list-group-item list-group-item-action" style="cursor:pointer; padding:12px 16px; font-size:13px;" onclick="selectProvince('${item.id}', '${item.name}')">
                    ${item.name} <i class="fas fa-chevron-right float-end text-muted mt-1" style="font-size:10px;"></i>
                </li>
            `).join('');
            loading.style.display = 'none';
            list.style.display = 'block';
        } catch (e) {
            loading.innerHTML = '<p class="text-danger">Gagal memuat data provinsi.</p>';
        }
    }

    async function selectProvince(id, name) {
        regionState.prov = {id, name};
        resetRegionSearch();
        document.getElementById('btnBackRegion').style.display = 'inline-block';
        document.getElementById('btnBackRegion').onclick = loadProvinces;
        document.getElementById('regionModalTitle').innerText = 'Pilih Kota/Kabupaten';
        
        const list = document.getElementById('regionList');
        const loading = document.getElementById('regionLoading');
        list.style.display = 'none';
        loading.style.display = 'block';

        try {
            const res = await fetch('https://www.emsifa.com/api-wilayah-indonesia/api/regencies/' + id + '.json');
            const data = await res.json();
            list.innerHTML = data.map(item => `
                <li class="list-group-item list-group-item-action" style="cursor:pointer; padding:12px 16px; font-size:13px;" onclick="selectCity('${item.id}', '${item.name}')">
                    ${item.name} <i class="fas fa-chevron-right float-end text-muted mt-1" style="font-size:10px;"></i>
                </li>
            `).join('');
            loading.style.display = 'none';
            list.style.display = 'block';
        } catch (e) { loading.innerHTML = '<p class="text-danger">Gagal memuat data.</p>'; }
    }

    async function selectCity(id, name) {
        regionState.city = {id, name};
        resetRegionSearch();
        document.getElementById('btnBackRegion').onclick = () => selectProvince(regionState.prov.id, regionState.prov.name);
        document.getElementById('regionModalTitle').innerText = 'Pilih Kecamatan';
        
        const list = document.getElementById('regionList');
        const loading = document.getElementById('regionLoading');
        list.style.display = 'none';
        loading.style.display = 'block';

        try {
            const res = await fetch('https://www.emsifa.com/api-wilayah-indonesia/api/districts/' + id + '.json');
            const data = await res.json();
            list.innerHTML = data.map(item => `
                <li class="list-group-item list-group-item-action" style="cursor:pointer; padding:12px 16px; font-size:13px;" onclick="selectDistrict('${item.id}', '${item.name}')">
                    ${item.name} <i class="fas fa-chevron-right float-end text-muted mt-1" style="font-size:10px;"></i>
                </li>
            `).join('');
            loading.style.display = 'none';
            list.style.display = 'block';
        } catch (e) { loading.innerHTML = '<p class="text-danger">Gagal memuat data.</p>'; }
    }

    function selectDistrict(id, name) {
        regionState.dist = {id, name};
        document.getElementById('btnBackRegion').onclick = () => selectCity(regionState.city.id, regionState.city.name);
        document.getElementById('regionModalTitle').innerText = 'Masukkan Kode Pos';
        
        document.getElementById('regionSearchArea').style.display = 'none';
        document.getElementById('regionList').style.display = 'none';
        document.getElementById('postalInputArea').style.display = 'block';
    }

    function confirmRegionSelection() {
        const postal = document.getElementById('manualPostalCode').value;
        if (!postal) return alert('Silakan masukkan kode pos');
        
        regionState.postal = postal;
        
        // Update main form
        document.getElementById('addrProvince').value = regionState.prov.name;
        document.getElementById('addrCity').value = regionState.city.name;
        document.getElementById('addrDistrict').value = regionState.dist.name;
        document.getElementById('addrPostal').value = postal;
        
        document.getElementById('regionSelectorText').innerHTML = `<strong>${regionState.prov.name}</strong><br>${regionState.city.name}<br>${regionState.dist.name}<br>${postal}`;
        document.getElementById('regionSelectorText').style.color = '#333';

        // Close dropdown
        toggleRegionSelector();
    }

    // Function to contact Customer Service
    function contactCS() {
        if (!window.IwakMartRealtimeChat) {
            if (window.Swal && typeof window.Swal.fire === 'function') {
                window.Swal.fire({
                    title: 'Customer Service',
                    text: 'Sistem Chat sedang tidak tersedia saat ini. Silakan hubungi kami melalui email: support@iwakmart.com',
                    icon: 'warning',
                    confirmButtonText: 'Tutup',
                    confirmButtonColor: '#1976D2'
                });
            } else {
                alert('Sistem Chat sedang tidak tersedia saat ini.');
            }
            return;
        }

        const csUser = {
            id: 2,
            name: 'Customer Service',
            role: 'admin',
            avatar: null
        };
        
        // Ensure chat is initialized before opening
        window.IwakMartRealtimeChat.initialize({
            panelTitle: 'Customer Service',
            primaryColor: '#1976D2',
            bottomOffset: '100px'
        });
        
        window.IwakMartRealtimeChat.openWithUser(csUser);
    }

    async function submitAddress() {
        const id = document.getElementById('addrId').value;
        const data = new URLSearchParams({
            nama_penerima: document.getElementById('addrName')?.value || '',
            telepon: document.getElementById('addrPhone')?.value || '',
            provinsi: document.getElementById('addrProvince')?.value || '',
            kota: document.getElementById('addrCity')?.value || '',
            kecamatan: document.getElementById('addrDistrict')?.value || '',
            kode_pos: document.getElementById('addrPostal')?.value || '',
            alamat_lengkap: document.getElementById('addrFull')?.value || '',
        });
        
        const url = id ? '/api/addresses/' + id : '/api/addresses';
        const method = id ? 'PUT' : 'POST';
        
        try {
            const response = await authenticatedFetch(url, {
                method: method,
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: data.toString(),
            });
            if (response && (response.ok || response.status === 201)) {
                showSuccess(id ? 'Alamat berhasil diperbarui' : 'Alamat berhasil ditambahkan');
                const modal = document.querySelector('.modal');
                if (modal) bootstrap.Modal.getInstance(modal)?.hide();
                fetchAddresses();
            } else {
                showError(id ? 'Gagal memperbarui alamat' : 'Gagal menambahkan alamat');
            }
        } catch (e) { showError('Error: ' + e.message); }
    }

    // Logout function
    function confirmLogout() {
        if (confirm('Apakah Anda yakin ingin keluar dari akun?')) {
            // Use the logout route defined in web.php
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '/logout';
            form.style.display = 'none';

            // Add CSRF token
            const csrfToken = document.querySelector('meta[name="csrf-token"]');
            if (csrfToken) {
                const tokenInput = document.createElement('input');
                tokenInput.type = 'hidden';
                tokenInput.name = '_token';
                tokenInput.value = csrfToken.getAttribute('content');
                form.appendChild(tokenInput);
            }

            // Add to page and submit
            document.body.appendChild(form);
            form.submit();
        }
    }

    // Helper functions
    function showSuccess(message) {
        // Create a simple toast notification
        const toast = document.createElement('div');
        toast.className = 'toast align-items-center text-white bg-success border-0 position-fixed';
        toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999;';
        toast.innerHTML = `
            <div class="d-flex">
                <div class="toast-body">
                    <i class="fas fa-check-circle me-2"></i>${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        `;
        document.body.appendChild(toast);

        const bsToast = new bootstrap.Toast(toast);
        bsToast.show();

        setTimeout(() => toast.remove(), 5000);
    }

    function showError(message) {
        // Create a simple toast notification
        const toast = document.createElement('div');
        toast.className = 'toast align-items-center text-white bg-danger border-0 position-fixed';
        toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999;';
        toast.innerHTML = `
            <div class="d-flex">
                <div class="toast-body">
                    <i class="fas fa-exclamation-circle me-2"></i>${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        `;
        document.body.appendChild(toast);

        const bsToast = new bootstrap.Toast(toast);
        bsToast.show();

        setTimeout(() => toast.remove(), 5000);
    }

    // Change avatar function
    function changeAvatar() {
        // Create file input
        const input = document.createElement('input');
        input.type = 'file';
        input.accept = 'image/*';

        input.onchange = function(e) {
            const file = e.target.files[0];
            if (!file) return;

            // Validate file size (max 2MB)
            if (file.size > 2 * 1024 * 1024) {
                showError('Ukuran file maksimal 2MB');
                return;
            }

            // Validate file type
            if (!file.type.startsWith('image/')) {
                showError('File harus berupa gambar');
                return;
            }

            // Create FormData
            const formData = new FormData();
            formData.append('avatar', file);

            // Upload avatar
            authenticatedFetch('/api/user/avatar', {
                method: 'POST',
                body: formData
            })
            .then(async response => {
                let data = null;
                try {
                    data = await response.json();
                } catch(e) {}
                
                if (!response || !response.ok) {
                    let errorMessage = 'Gagal mengupload avatar';
                    if (data) {
                        if (data.errors && Object.keys(data.errors).length > 0) {
                            errorMessage = Object.values(data.errors)[0][0];
                        } else if (data.message) {
                            errorMessage = data.message;
                        }
                    }
                    throw new Error(errorMessage);
                }
                return data;
            })
            .then(data => {
                if (data && data.success) {
                    showSuccess('Avatar berhasil diperbarui');
                    fetchProfile(); // Reload to show new avatar
                } else {
                    throw new Error(data ? data.message : 'Gagal mengupload avatar');
                }
            })
            .catch(error => {
                console.error('Error uploading avatar:', error);
                showError('Gagal mengupload avatar: ' + error.message);
            });
        };

        input.click();
    }

    // Show change password dialog
    function showChangePasswordDialog() {
        const modal = document.createElement('div');
        modal.className = 'modal fade';
        modal.innerHTML = `
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-key text-primary me-2"></i>Ubah Password
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <form id="changePasswordForm">
                            <div class="mb-3">
                                <label for="currentPassword" class="form-label">Password Saat Ini</label>
                                <input type="password" class="form-control" id="currentPassword" required>
                            </div>
                            <div class="mb-3">
                                <label for="newPassword" class="form-label">Password Baru</label>
                                <input type="password" class="form-control" id="newPassword" required>
                            </div>
                            <div class="mb-3">
                                <label for="confirmPassword" class="form-label">Konfirmasi Password Baru</label>
                                <input type="password" class="form-control" id="confirmPassword" required>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="button" class="btn btn-primary" onclick="changePassword()">
                            <i class="fas fa-save me-1"></i>Ubah Password
                        </button>
                    </div>
                </div>
            </div>
        `;

        document.body.appendChild(modal);
        const bsModal = new bootstrap.Modal(modal);
        bsModal.show();

        modal.addEventListener('hidden.bs.modal', () => modal.remove());
    }

    // Change password function
    function changePassword() {
        const currentPassword = safeGetElement('currentPassword')?.value || '';
        const newPassword = safeGetElement('newPassword')?.value || '';
        const confirmPassword = safeGetElement('confirmPassword')?.value || '';

        if (!currentPassword || !newPassword || !confirmPassword) {
            showError('Semua field password wajib diisi');
            return;
        }

        if (newPassword !== confirmPassword) {
            showError('Konfirmasi password tidak sesuai');
            return;
        }

        if (newPassword.length < 6) {
            showError('Password baru minimal 6 karakter');
            return;
        }

        authenticatedFetch('/api/user/change-password', {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                current_password: currentPassword,
                new_password: newPassword,
                new_password_confirmation: confirmPassword
            })
        })
        .then(async response => {
            let data = null;
            try {
                data = await response.json();
            } catch(e) {}
            
            if (!response || !response.ok) {
                let errorMessage = 'Gagal mengubah password';
                if (data) {
                    if (data.errors && Object.keys(data.errors).length > 0) {
                        errorMessage = Object.values(data.errors)[0][0];
                    } else if (data.message) {
                        errorMessage = data.message;
                    }
                }
                throw new Error(errorMessage);
            }
            return data;
        })
        .then(data => {
            if (data && data.success) {
                showSuccess('Password berhasil diubah');
                bootstrap.Modal.getInstance(document.querySelector('.modal')).hide();
            } else {
                throw new Error(data ? data.message : 'Gagal mengubah password');
            }
        })
        .catch(error => {
            console.error('Error changing password:', error);
            showError('Gagal mengubah password: ' + error.message);
        });
    }
</script>

<style>
    .card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1) !important;
    }

    .list-group-item {
        transition: background-color 0.2s ease, transform 0.2s ease;
    }

    .list-group-item:hover {
        background-color: rgba(13, 110, 253, 0.05) !important;
        transform: translateX(5px);
    }

    .seller-badge {
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% { opacity: 1; }
        50% { opacity: 0.7; }
        100% { opacity: 1; }
    }


</script>
</body>
</html>
