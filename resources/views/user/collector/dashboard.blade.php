<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard Pengepul - IwakMart</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; font-family: 'Inter', sans-serif; -webkit-tap-highlight-color: transparent; }
        body { background-color: #F7F9FC; margin: 0; padding-bottom: 70px; color: #333; }
        
        /* App Bar */
        .app-bar {
            background: linear-gradient(135deg, #0D47A1, #1976D2);
            color: white; padding: 16px 20px;
            display: flex; align-items: center; justify-content: space-between;
            box-shadow: 0 4px 12px rgba(13, 71, 161, 0.15);
            position: sticky; top: 0; z-index: 100;
        }
        .app-bar-title { font-size: 18px; font-weight: 700; letter-spacing: 0.2px; }
        .back-btn { color: white; text-decoration: none; font-size: 20px; }

        .container { padding: 16px; max-width: 800px; margin: 0 auto; }

        /* Profile Card */
        .profile-card {
            background: linear-gradient(135deg, #0D47A1, #1565C0, #1976D2);
            border-radius: 24px; padding: 20px; color: white;
            box-shadow: 0 8px 20px rgba(13, 71, 161, 0.3);
            display: flex; align-items: center; gap: 16px; margin-bottom: 20px;
        }
        .profile-icon {
            background: rgba(255,255,255,0.18); border: 1.5px solid rgba(255,255,255,0.25);
            width: 66px; height: 66px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center; font-size: 30px;
        }
        .profile-info h2 { margin: 0; font-size: 19px; font-weight: 800; letter-spacing: 0.2px; }
        .profile-info p { margin: 3px 0 10px 0; font-size: 13px; opacity: 0.85; }
        .badge-active {
            background: white; color: #0D47A1; font-size: 10.5px; font-weight: 800;
            padding: 4px 12px; border-radius: 30px; display: inline-block;
            box-shadow: 0 2px 4px rgba(0,0,0,0.08);
        }

        /* Stats Grid */
        .stats-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 24px; }
        .stat-card {
            background: white; border-radius: 20px; padding: 16px;
            display: flex; align-items: center; gap: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03); border: 1px solid rgba(0,0,0,0.03);
        }
        .stat-icon {
            width: 44px; height: 44px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center; font-size: 20px;
        }
        .stat-icon.blue { background: rgba(21, 101, 192, 0.1); color: #1565C0; }
        .stat-icon.orange { background: rgba(255, 152, 0, 0.1); color: #FF9800; }
        .stat-icon.green { background: rgba(76, 175, 80, 0.1); color: #4CAF50; }
        .stat-icon.light-blue { background: rgba(33, 150, 243, 0.1); color: #2196F3; }
        .stat-info h3 { margin: 0; font-size: 18px; font-weight: 800; color: #1E293B; }
        .stat-info p { margin: 2px 0 0 0; font-size: 11px; color: #64748B; font-weight: 600; }

        /* Section Title */
        .section-title { font-size: 16px; font-weight: 800; color: #37474F; margin: 0 0 12px 0; }

        /* Business Card */
        .business-card {
            background: white; border-radius: 18px; padding: 16px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.03); border: 1px solid #F1F5F9;
            margin-bottom: 24px;
        }
        .bus-header { display: flex; align-items: center; gap: 12px; margin-bottom: 12px; }
        .bus-icon {
            width: 40px; height: 40px; border-radius: 10px;
            background: rgba(21, 101, 192, 0.08); color: #1565C0;
            display: flex; align-items: center; justify-content: center; font-size: 18px;
        }
        .bus-info h4 { margin: 0; font-size: 14.5px; font-weight: 800; color: #1E293B; }
        .bus-info p { margin: 2px 0 0 0; font-size: 12px; color: #64748B; font-weight: 500; }
        .bus-status {
            padding: 4px 10px; border-radius: 20px; font-size: 10.5px; font-weight: 700;
            background: rgba(76, 175, 80, 0.12); color: #4CAF50;
        }
        .bus-address { display: flex; gap: 6px; color: #64748B; font-size: 12px; padding-top: 12px; border-top: 1px solid #F1F5F9; }

        /* Warning Card */
        .warning-card {
            background: rgba(255, 248, 225, 0.6); border: 1px solid #FFE082;
            border-radius: 16px; padding: 16px; margin-bottom: 24px;
        }
        .warning-title { display: flex; align-items: center; gap: 10px; color: #E65100; font-size: 14px; font-weight: 800; margin-bottom: 8px; }
        .warning-desc { font-size: 12.5px; color: #E65100; opacity: 0.85; line-height: 1.4; margin: 0 0 14px 0; }
        .btn-warning {
            background: #F57C00; color: white; border: none; border-radius: 10px;
            padding: 10px 16px; font-size: 12px; font-weight: 700; width: 100%;
            display: flex; justify-content: center; align-items: center; gap: 8px; cursor: pointer;
        }

        /* Appointment Cards */
        .appt-card {
            background: white; border-radius: 20px; padding: 16px; margin-bottom: 14px;
            box-shadow: 0 4px 10px rgba(21, 101, 192, 0.05); border: 1px solid rgba(21, 101, 192, 0.1);
        }
        .appt-header { display: flex; gap: 12px; margin-bottom: 14px; }
        .appt-icon {
            width: 44px; height: 44px; border-radius: 12px;
            background: linear-gradient(135deg, #EDF5FF, #DCEBFF); color: #1565C0;
            display: flex; align-items: center; justify-content: center; font-size: 22px;
        }
        .appt-info { flex: 1; }
        .appt-info h4 { margin: 0; font-size: 15.5px; font-weight: 800; color: #1E293B; }
        .appt-info p.role { margin: 2px 0 6px 0; font-size: 12px; color: #64748B; font-weight: 600; }
        .appt-info p.loc { margin: 0; font-size: 11.5px; color: #64748B; display: flex; gap: 4px; }
        .appt-status {
            padding: 6px 10px; border-radius: 20px; font-size: 11px; font-weight: 800; height: fit-content;
        }
        .appt-status.menunggu { background: rgba(255, 152, 0, 0.12); color: #FF9800; }
        .appt-status.dikonfirmasi { background: rgba(33, 150, 243, 0.12); color: #2196F3; }
        .appt-status.selesai { background: rgba(76, 175, 80, 0.12); color: #4CAF50; }
        .appt-status.dibatalkan { background: rgba(244, 67, 54, 0.12); color: #F44336; }
        
        .appt-metrics { display: flex; flex-wrap: wrap; gap: 8px; border-top: 1px solid #F1F5F9; padding-top: 14px; }
        .metric-chip {
            background: #F8FAFC; border: 1px solid #F1F5F9; border-radius: 8px; padding: 8px 10px;
            display: flex; align-items: center; gap: 8px;
        }
        .metric-chip i { font-size: 14px; }
        .metric-text { display: flex; flex-direction: column; }
        .metric-text span.label { font-size: 9px; color: #94A3B8; font-weight: 700; text-transform: uppercase; }
        .metric-text span.val { font-size: 11px; font-weight: 700; color: #334155; }

        /* Appointment Filter Chips */
        .filter-chips { display: flex; gap: 8px; margin-bottom: 16px; overflow-x: auto; padding-bottom: 4px; }
        .filter-chip {
            padding: 8px 16px; border-radius: 20px; font-size: 12px; font-weight: 600;
            background: white; border: 1px solid #E2E8F0; color: #64748B; cursor: pointer; white-space: nowrap;
        }
        .filter-chip.active { background: #1565C0; color: white; border-color: #1565C0; }

        /* Action Buttons */
        .appt-actions { margin-top: 14px; padding-top: 14px; border-top: 1px solid #F1F5F9; display: flex; flex-direction: column; gap: 8px; }
        .row-btns { display: flex; gap: 8px; }
        .btn-outline {
            flex: 1; padding: 10px; border-radius: 10px; background: transparent; font-size: 12px; font-weight: 700;
            display: flex; align-items: center; justify-content: center; gap: 6px; cursor: pointer;
        }
        .btn-wa { border: 1.2px solid #2E7D32; color: #2E7D32; }
        .btn-loc { border: 1.2px solid #1565C0; color: #1565C0; }
        .btn-reject { border: 1.2px solid #F44336; color: #F44336; }
        
        .btn-fill {
            flex: 1; padding: 10px; border-radius: 10px; color: white; font-size: 12px; font-weight: 700;
            display: flex; align-items: center; justify-content: center; gap: 6px; cursor: pointer; border: none;
        }
        .btn-accept { background: #2E7D32; }
        .btn-complete { background: #1565C0; }

        /* Empty State */
        .empty-state { text-align: center; padding: 40px 20px; }
        .empty-icon {
            width: 80px; height: 80px; border-radius: 50%; background: #E3F2FD; color: #1976D2;
            display: flex; align-items: center; justify-content: center; font-size: 32px; margin: 0 auto 16px;
        }
        .empty-state h3 { margin: 0 0 8px 0; font-size: 16px; font-weight: 800; color: #1E293B; }
        .empty-state p { margin: 0; font-size: 13px; color: #64748B; line-height: 1.5; }

        /* Top Nav Tabs */
        .top-nav-tabs {
            background: white; border-radius: 20px;
            display: flex; overflow-x: auto; white-space: nowrap;
            padding: 6px 4px; box-shadow: 0 4px 12px rgba(0,0,0,0.06);
            border: 1px solid #F1F5F9;
            margin-bottom: 16px;
        }
        .top-nav-tabs::-webkit-scrollbar { display: none; }
        .nav-item {
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            color: #90A4AE; cursor: pointer; transition: 0.2s; flex: 1; min-width: 72px;
            padding: 8px 4px; border-radius: 14px;
        }
        .nav-icon { font-size: 18px; color: #B0BEC5; transition: 0.2s; margin-bottom: 4px; }
        .nav-item span { font-size: 10.5px; font-weight: 500; transition: 0.2s; text-align: center; }
        .nav-indicator {
            height: 3px; width: 0; background: #1565C0; border-radius: 99px;
            transition: 0.22s ease-in-out; margin-top: 3px;
        }
        
        .nav-item.active { background: rgba(21, 101, 192, 0.1); }
        .nav-item.active .nav-icon { color: #1565C0; }
        .nav-item.active span { color: #1565C0; font-weight: 700; }
        .nav-item.active .nav-indicator { width: 22px; }
        
        .tab-content { display: none; }
        .tab-content.active { display: block; animation: fadeIn 0.3s ease; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

        /* Generic List item for Petani & Usaha */
        .list-card {
            background: white; border-radius: 16px; padding: 16px; margin-bottom: 14px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04); border: 1px solid #F1F5F9;
            display: flex; gap: 14px; align-items: center;
        }
        .list-card-icon {
            width: 48px; height: 48px; border-radius: 12px; background: #F8FAFC; color: #64748B;
            display: flex; align-items: center; justify-content: center; font-size: 22px;
        }
        .list-card-info { flex: 1; }
        .list-card-info h4 { margin: 0 0 4px 0; font-size: 15px; font-weight: 800; color: #1E293B; }
        .list-card-info p { margin: 0; font-size: 12px; color: #64748B; display: flex; gap: 6px; align-items: center; }

        .search-container {
            margin-bottom: 16px; position: relative;
        }
        .search-container input {
            width: 100%; padding: 12px 16px 12px 40px; border-radius: 12px;
            border: 1px solid #E2E8F0; background: white; font-size: 14px; outline: none;
        }
        .search-container i { position: absolute; left: 14px; top: 14px; color: #94A3B8; }


        
        .bs-content { overflow-y: auto; padding: 0 0 24px 0; }
        
        .bs-header-img { width: 100%; height: 200px; object-fit: cover; }
        .bs-header-gradient { 
            width: 100%; height: 130px; display: flex; align-items: center; justify-content: center;
            background: linear-gradient(to right, #E8F5E9, #C8E6C9);
        }
        
        .bs-body { padding: 18px; }
        .bs-title-row { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 16px; }
        .bs-title { font-size: 20px; font-weight: 800; color: #1A1A2E; margin: 0 0 4px 0; }
        .bs-badge { padding: 6px 12px; border-radius: 999px; font-size: 11px; font-weight: 700; }
        
        .bs-info-row { display: flex; gap: 8px; margin-bottom: 12px; align-items: flex-start; }
        .bs-info-icon { width: 32px; height: 32px; border-radius: 8px; background: #F1F5F9; display: flex; align-items: center; justify-content: center; color: #64748B; flex-shrink: 0; }
        .bs-info-text { flex: 1; }
        .bs-info-text h5 { margin: 0 0 2px 0; font-size: 13px; color: #1E293B; }
        .bs-info-text p { margin: 0; font-size: 12.5px; color: #64748B; line-height: 1.4; }
        
        .bs-section { margin-top: 24px; }
        .bs-section-title { font-size: 14.5px; font-weight: 800; color: #1E293B; margin-bottom: 12px; }
        
        .bs-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .bs-grid-item { padding: 12px; border-radius: 12px; border: 1px solid #F1F5F9; display: flex; gap: 10px; align-items: center; }
        .bs-grid-icon { width: 36px; height: 36px; border-radius: 10px; display: flex; align-items: center; justify-content: center; }
        
        .bs-close-btn { 
            width: 100%; padding: 14px; border-radius: 12px; background: #1565C0;
            color: white; border: none; font-weight: 700; font-size: 14px; margin-top: 24px; cursor: pointer;
        }

        /* Form Styles */
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-size: 13px; font-weight: 700; color: #1E293B; margin-bottom: 6px; }
        .form-control { 
            width: 100%; padding: 12px 14px; border-radius: 10px; border: 1px solid #E2E8F0;
            font-family: inherit; font-size: 14px; color: #1E293B; background: #F8FAFC; transition: all 0.2s; box-sizing: border-box;
        }
        .form-control:focus { outline: none; border-color: #1565C0; background: white; box-shadow: 0 0 0 3px rgba(21, 101, 192, 0.1); }
        .form-row { display: flex; gap: 12px; }
        .form-row .form-group { flex: 1; }
        .form-text { font-size: 11px; color: #64748B; margin-top: 4px; display: block; }
        
        .form-section-card {
            background: white; border-radius: 16px; border: 1px solid #E3ECFA;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05); padding: 16px; margin-bottom: 14px;
        }
        .form-section-header {
            display: flex; align-items: center; gap: 10px; margin-bottom: 14px;
        }
        .form-section-header .icon-box {
            padding: 8px; border-radius: 10px; display: flex; align-items: center; justify-content: center;
        }
        .form-section-header h4 {
            margin: 0; font-size: 14px; font-weight: 700;
        }
        .form-field-label {
            display: flex; align-items: center; gap: 5px; margin-bottom: 5px; font-size: 12px; font-weight: 600; color: #37474F;
        }
        .form-field-label i { font-size: 13px; color: #37474F; }

        .btn-submit { 
            width: 100%; padding: 14px; border-radius: 12px; background: #2E7D32;
            color: white; border: none; font-weight: 800; font-size: 14.5px; margin-top: 10px; cursor: pointer; display: flex; justify-content: center; align-items: center; gap: 8px;
        }
        

    </style>
</head>
<body>
    <div class="app-bar">
        <a href="/fishmarket" class="back-btn"><i class="fas fa-arrow-left"></i></a>
        <div class="app-bar-title" id="app-bar-title">Dashboard Pengepul</div>
        <div style="width: 20px;"></div>
    </div>

    <div class="container">
        <!-- Top Navigation Tabs (Flutter Style) -->
        <div class="top-nav-tabs">
            <div class="nav-item active" data-target="dashboard" data-title="Dashboard Pengepul">
                <i class="fas fa-dashboard nav-icon"></i>
                <span>Dashboard</span>
                <div class="nav-indicator"></div>
            </div>

            <div class="nav-item" data-target="appointments" data-title="Janji Temu Pengepul">
                <i class="fas fa-calendar-alt nav-icon"></i>
                <span>Janji</span>
                <div class="nav-indicator"></div>
            </div>
            <div class="nav-item" data-target="business" data-title="Usaha Pengepul">
                <i class="fas fa-store nav-icon"></i>
                <span>Usaha Saya</span>
                <div class="nav-indicator"></div>
            </div>
            <div class="nav-item" data-target="farmers" data-title="Petani Tambak">
                <i class="fas fa-users nav-icon"></i>
                <span>Petani</span>
                <div class="nav-indicator"></div>
            </div>
            <div class="nav-item" data-target="wallet" data-title="Dompet Pengepul">
                <i class="fas fa-wallet nav-icon"></i>
                <span>Dompet</span>
                <div class="nav-indicator"></div>
            </div>
        </div>

        <!-- TAB: DASHBOARD -->
        <div id="tab-dashboard" class="tab-content active">
            <div class="profile-card">
                <div class="profile-icon"><i class="fas fa-store"></i></div>
                <div class="profile-info">
                    <h2 id="prof-name">Memuat...</h2>
                    <p id="prof-email">-</p>
                    <div class="badge-active">Pengepul Aktif</div>
                </div>
            </div>



            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon blue"><i class="fas fa-clipboard-list"></i></div>
                    <div class="stat-info"><h3 id="st-total">0</h3><p>Total Janji</p></div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon orange"><i class="fas fa-clock"></i></div>
                    <div class="stat-info"><h3 id="st-menunggu">0</h3><p>Menunggu</p></div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
                    <div class="stat-info"><h3 id="st-dikonfirmasi">0</h3><p>Dikonfirmasi</p></div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon light-blue"><i class="fas fa-check-double"></i></div>
                    <div class="stat-info"><h3 id="st-selesai">0</h3><p>Selesai</p></div>
                </div>
            </div>

            <h3 class="section-title">Informasi Usaha Pengepul</h3>
            <div id="dashboard-business-area">
                <div class="warning-card">
                    <div class="warning-title"><i class="fas fa-exclamation-triangle"></i> Usaha Pengepul Belum Terdaftar</div>
                    <p class="warning-desc">Daftarkan usaha Anda sekarang agar dapat ditemukan oleh petani tambak dan mulai melakukan janji temu.</p>
                    <button class="btn-warning"><i class="fas fa-plus"></i> Daftarkan Usaha Sekarang</button>
                </div>
            </div>

            <h3 class="section-title" style="margin-top:24px;">Janji Temu Terdekat</h3>
            <div id="dashboard-appointments-area">
                <div class="empty-state">
                    <div class="empty-icon"><i class="fas fa-calendar-times"></i></div>
                    <h3>Belum Ada Janji</h3>
                    <p>Permintaan janji dari petani tambak akan muncul di sini.</p>
                </div>
            </div>
        </div>

        <!-- TAB: JANJI TEMU -->
        <div id="tab-appointments" class="tab-content">
            <div class="search-container">
                <i class="fas fa-search"></i>
                <input type="text" id="search-appt" placeholder="Cari janji temu...">
            </div>
            <div class="filter-chips">
                <div class="filter-chip active" data-filter="semua">Semua</div>
                <div class="filter-chip" data-filter="menunggu">Menunggu</div>
                <div class="filter-chip" data-filter="dikonfirmasi">Berjalan</div>
                <div class="filter-chip" data-filter="selesai">Selesai</div>
                <div class="filter-chip" data-filter="dibatalkan">Dibatalkan</div>
            </div>
            <div id="all-appointments-area"></div>
        </div>

        <!-- TAB: PETANI -->
        <div id="tab-farmers" class="tab-content">
            <div class="search-container">
                <i class="fas fa-search"></i>
                <input type="text" id="search-farmer" placeholder="Cari nama petani, tambak, alamat...">
            </div>
            <div id="all-farmers-area"></div>
        </div>

        <!-- TAB: USAHA SAYA -->
        <div id="tab-business" class="tab-content">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 16px;">
                <div class="search-container" style="flex:1; margin-bottom:0; margin-right:12px;">
                    <i class="fas fa-search"></i>
                    <input type="text" id="search-business" placeholder="Cari nama usaha, alamat...">
                </div>
                <button onclick="window.openAddBusinessDetail()" style="background:#1976D2; color:white; border:none; padding:12px 16px; border-radius:12px; font-weight:700; cursor:pointer; white-space:nowrap; display:flex; align-items:center; gap:8px; box-shadow: 0 4px 6px rgba(25,118,210,0.2);">
                    <i class="fas fa-plus"></i> Tambah
                </button>
            </div>
            <div id="all-businesses-area"></div>
        </div>

        <!-- TAB: DOMPET -->
        <div id="tab-wallet" class="tab-content">
            <!-- Wallet Card -->
            <div class="wallet-card" style="background: linear-gradient(135deg, #1565C0, #0D47A1); border-radius: 20px; padding: 24px; color: white; margin-bottom: 24px; box-shadow: 0 8px 24px rgba(13, 71, 161, 0.25);">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px;">
                    <div>
                        <div style="font-size: 14px; opacity: 0.8; margin-bottom: 6px; display: flex; align-items: center; gap: 8px;"><i class="fas fa-wallet"></i> Saldo Bisa Ditarik</div>
                        <div id="wallet-tab-balance" style="font-size: 32px; font-weight: 800; font-family: 'Inter';">Rp 0</div>
                        <div id="wallet-tab-locked" style="font-size: 12px; opacity: 0.8; margin-top: 6px; display: none;"><i class="fas fa-lock"></i> <span id="wallet-tab-locked-amount"></span> ditahan sbg jaminan aktif</div>
                    </div>
                </div>
                <button onclick="window.showWithdrawModal()" style="width: 100%; background: white; color: #0D47A1; border: none; padding: 14px; border-radius: 12px; font-weight: 800; font-size: 15px; cursor: pointer; display: flex; justify-content: center; align-items: center; gap: 8px;"><i class="fas fa-arrow-up"></i> Tarik Saldo</button>
            </div>

            <h3 style="margin: 0 0 16px 0; font-size: 18px; font-weight: 800; color: #1E293B;">Riwayat Penarikan</h3>
            <div id="wallet-history-area">
                <div class="empty-state" style="padding: 30px 20px;">
                    <div class="empty-icon" style="width: 64px; height: 64px; background: #F1F5F9; color: #94A3B8; margin: 0 auto 16px; font-size: 28px;"><i class="fas fa-history"></i></div>
                    <h3 style="margin:0 0 8px 0; font-size:15px; color:#1E293B;">Belum Ada Riwayat</h3>
                    <p style="margin:0; font-size:13px; color:#64748B;">Anda belum pernah melakukan penarikan saldo.</p>
                </div>
            </div>
        </div>
    </div>


    <!-- Withdraw Modal -->
    <div class="modal-overlay" id="withdraw-modal" onclick="window.closeWithdrawModal(event)">
        <div class="modal-content" onclick="event.stopPropagation()">
            <div class="modal-header">
                <h3>Tarik Saldo DP</h3>
                <button class="modal-close" onclick="window.closeWithdrawModal()"><i class="fas fa-times"></i></button>
            </div>
            <div class="modal-body">
                <form id="withdraw-form" onsubmit="window.submitWithdrawal(event)">
                    <div style="margin-bottom: 16px; padding:16px; background:#1976D214; border:1px solid #1976D233; border-radius:12px; display:flex; align-items:center; gap:12px;">
                        <i class="fas fa-account-balance-wallet" style="color:#1976D2; font-size:24px;"></i>
                        <div>
                            <div style="font-size:12px; color:#64748B;">Saldo Bisa Ditarik</div>
                            <div id="withdraw-modal-balance" style="font-size:16px; font-weight:800; color:#1976D2;">Rp 0</div>
                        </div>
                    </div>
                    
                    <div style="margin-bottom: 16px;">
                        <label style="display:block; font-size:12px; font-weight:700; margin-bottom:4px; color:#37474F;">Nominal Penarikan *</label>
                        <input type="text" id="withdraw-amount-display" readonly style="width:100%; padding:14px; border:1px solid #CBD5E1; border-radius:10px; background:#F8FAFC; font-weight:800; font-size:20px; color:#1E293B; outline:none;">
                    </div>

                    <h4 style="margin:24px 0 12px 0; font-size:14px; font-weight:800; color:#1E293B;">Tujuan Pencairan</h4>
                    
                    <div style="margin-bottom: 12px;">
                        <label style="display:block; font-size:12px; font-weight:700; margin-bottom:4px; color:#37474F;">Nama Pemilik Rekening *</label>
                        <input type="text" id="withdraw-name" required placeholder="Contoh: Budi Santoso" style="width:100%; padding:12px; border:1px solid #CBD5E1; border-radius:10px; background:white; font-size:13.5px; outline:none;">
                    </div>

                    <div style="margin-bottom: 12px;">
                        <label style="display:block; font-size:12px; font-weight:700; margin-bottom:4px; color:#37474F;">Nama Bank / E-Wallet *</label>
                        <input type="text" id="withdraw-bank" required placeholder="Contoh: BCA, Mandiri, DANA" style="width:100%; padding:12px; border:1px solid #CBD5E1; border-radius:10px; background:white; font-size:13.5px; outline:none;">
                    </div>

                    <div style="margin-bottom: 16px;">
                        <label style="display:block; font-size:12px; font-weight:700; margin-bottom:4px; color:#37474F;">Nomor Rekening / No. HP *</label>
                        <input type="number" id="withdraw-account" required placeholder="Contoh: 1234567890" style="width:100%; padding:12px; border:1px solid #CBD5E1; border-radius:10px; background:white; font-size:13.5px; outline:none;">
                    </div>

                    <div style="margin-bottom: 24px; padding:12px; background:#FFF3E0; border:1px solid #FFE0B2; border-radius:8px; display:flex; gap:8px;">
                        <i class="fas fa-info-circle" style="color:#E65100; font-size:16px;"></i>
                        <span style="font-size:12px; color:#E65100;">Pastikan data rekening benar. Proses penarikan membutuhkan waktu 1-2 hari kerja setelah disetujui admin.</span>
                    </div>

                    <button id="btn-submit-withdraw" type="submit" style="width:100%; padding:14px; background:#1976D2; color:white; border:none; border-radius:12px; font-weight:800; font-size:15px; cursor:pointer; display:flex; justify-content:center; align-items:center; gap:8px;"><i class="fas fa-paper-plane"></i> Tarik Saldo</button>
                </form>
            </div>
        </div>
    </div>

    <script src="/js/auth.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });

        const showMessage = (title, text, icon = 'info') => {
            Swal.fire({
                title: title,
                text: text,
                icon: icon,
                confirmButtonColor: '#0D47A1',
                confirmButtonText: 'Oke',
                backdrop: `rgba(0,0,0,0.4)`
            });
        };

        // Override native browser alert to use SweetAlert2 instantly everywhere
        window.alert = function(msg) {
            const lowerMsg = msg.toLowerCase();
            if (lowerMsg.includes('berhasil')) {
                Toast.fire({ icon: 'success', title: msg });
            } else if (lowerMsg.includes('gagal') || lowerMsg.includes('kesalahan') || lowerMsg.includes('harap') || lowerMsg.includes('tidak')) {
                showMessage('Perhatian', msg, 'warning');
            } else {
                showMessage('Informasi', msg, 'info');
            }
        };

        document.addEventListener('DOMContentLoaded', async () => {
            if (!window.isAuthenticated()) { window.location.href = '/login'; return; }

            const navItems = document.querySelectorAll('.nav-item');
            const tabContents = document.querySelectorAll('.tab-content');
            const appBarTitle = document.getElementById('app-bar-title');
            const filterChips = document.querySelectorAll('.filter-chip');
            
            const searchAppt = document.getElementById('search-appt');
            const searchFarmer = document.getElementById('search-farmer');
            const searchBusiness = document.getElementById('search-business');

            let appointments = [];
            let businesses = [];
            let farmers = [];
            let userProfile = {};
            let currentApptFilter = 'semua';

            filterChips.forEach(chip => {
                chip.addEventListener('click', () => {
                    filterChips.forEach(c => c.classList.remove('active'));
                    chip.classList.add('active');
                    currentApptFilter = chip.getAttribute('data-filter');
                    renderAppointments();
                });
            });

            searchAppt.addEventListener('input', renderAppointments);
            searchFarmer.addEventListener('input', renderFarmers);
            searchBusiness.addEventListener('input', renderBusinesses);

            navItems.forEach(item => {
                item.addEventListener('click', () => {
                    navItems.forEach(n => n.classList.remove('active'));
                    tabContents.forEach(tc => tc.classList.remove('active'));
                    item.classList.add('active');
                    const target = item.getAttribute('data-target');
                    document.getElementById('tab-' + target).classList.add('active');
                    appBarTitle.innerText = item.getAttribute('data-title');
                });
            });

            async function fetchData() {
                try {
                    const [userRes, apptRes, busRes, farmRes] = await Promise.all([
                        window.authenticatedFetch('/api/user'),
                        window.authenticatedFetch('/api/appointments/collector?role_context=pengepul'),
                        window.authenticatedFetch('/api/collectors?user_only=true'),
                        window.authenticatedFetch('/api/fish-farms')
                    ]);

                    if(userRes && userRes.ok) {
                        const userData = await userRes.json();
                        userProfile = userData.data || userData.user || userData;
                        document.getElementById('prof-name').innerText = userProfile.name || userProfile.nama || 'Pengepul';
                        document.getElementById('prof-email').innerText = userProfile.email || '-';
                    }

                    if(apptRes && apptRes.ok) {
                        const apptData = await apptRes.json();
                        appointments = apptData.data?.data || apptData.data || [];
                        window._appointmentsData = appointments;
                    }

                    if(busRes && busRes.ok) {
                        const busData = await busRes.json();
                        businesses = busData.data?.data || busData.data || [];
                        window._businessesData = businesses;
                    }

                    if(farmRes && farmRes.ok) {
                        const farmData = await farmRes.json();
                        farmers = farmData.data?.data || farmData.data || [];
                        window._farmersData = farmers;
                    }

                    fetchWalletData();

                    renderDashboard();
                    renderAppointments();
                    renderFarmers();
                    renderBusinesses();
                } catch(e) { console.error(e); }
            }

            function formatRupiah(number) {
                return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(number);
            }

            let walletData = { saldo: 0, locked_saldo: 0, bank_account: null, history: [] };

            async function fetchWalletData() {
                try {
                    const res = await window.authenticatedFetch('/api/collector/wallet');
                    if (res && res.ok) {
                        const json = await res.json();
                        if (json.success && json.data) {
                            walletData = json.data;
                            walletData.history = walletData.withdrawals_history || [];
                            const saldo = walletData.saldo || 0;
                            const locked = walletData.locked_saldo || 0;
                            
                            const tabBalance = document.getElementById('wallet-tab-balance');
                            const tabLocked = document.getElementById('wallet-tab-locked');
                            const tabLockedAmt = document.getElementById('wallet-tab-locked-amount');

                            if (tabBalance) tabBalance.innerText = formatRupiah(saldo);
                            if (tabLocked) {
                                if (locked > 0) {
                                    tabLocked.style.display = 'block';
                                    tabLockedAmt.innerText = formatRupiah(locked);
                                } else {
                                    tabLocked.style.display = 'none';
                                }
                            }
                            renderWalletHistory();
                        }
                    }
                } catch (e) {
                    console.error('fetchWallet error:', e);
                }
            }

            function renderWalletHistory() {
                const container = document.getElementById('wallet-history-area');
                if (!container) return;
                
                if (!walletData.history || walletData.history.length === 0) {
                    container.innerHTML = `
                        <div class="empty-state" style="padding: 30px 20px;">
                            <div class="empty-icon" style="width: 64px; height: 64px; background: #F1F5F9; color: #94A3B8; margin: 0 auto 16px; font-size: 28px;"><i class="fas fa-history"></i></div>
                            <h3 style="margin:0 0 8px 0; font-size:15px; color:#1E293B;">Belum Ada Riwayat</h3>
                            <p style="margin:0; font-size:13px; color:#64748B;">Anda belum pernah melakukan penarikan saldo.</p>
                        </div>
                    `;
                    return;
                }
                
                let html = '';
                walletData.history.forEach(item => {
                    const status = item.status || 'pending';
                    let statusColor = '#F57C00', statusText = 'Diproses', statusIcon = 'fa-clock';
                    let statusBg = '#FFF3E0';
                    
                    if (status === 'approved') {
                        statusColor = '#388E3C'; statusText = 'Selesai'; statusIcon = 'fa-check-circle'; statusBg = '#E8F5E9';
                    } else if (status === 'rejected') {
                        statusColor = '#D32F2F'; statusText = 'Ditolak'; statusIcon = 'fa-times-circle'; statusBg = '#FFEBEE';
                    }
                    
                    const date = new Date(item.created_at).toLocaleDateString('id-ID', {day: 'numeric', month: 'short', year: 'numeric'});
                    const time = new Date(item.created_at).toLocaleTimeString('id-ID', {hour: '2-digit', minute: '2-digit'});
                    const amount = item.amount || 0;
                    
                    html += `
                        <div style="background: white; border-radius: 16px; padding: 16px; margin-bottom: 12px; border: 1px solid #E2E8F0; display: flex; align-items: center; gap: 16px;">
                            <div style="width: 48px; height: 48px; border-radius: 12px; background: ${statusBg}; color: ${statusColor}; display: flex; align-items: center; justify-content: center; font-size: 20px;">
                                <i class="fas ${statusIcon}"></i>
                            </div>
                            <div style="flex: 1;">
                                <div style="font-weight: 800; font-size: 14.5px; color: #1E293B; margin-bottom: 4px;">Penarikan DP</div>
                                <div style="font-size: 12px; color: #64748B;">${date} \u2022 ${time} WIB</div>
                            </div>
                            <div style="text-align: right;">
                                <div style="font-weight: 800; font-size: 14.5px; color: #D32F2F; margin-bottom: 4px;">- ${formatRupiah(amount)}</div>
                                <div style="font-size: 11px; font-weight: 800; color: ${statusColor}; text-transform: uppercase;">${statusText}</div>
                            </div>
                        </div>
                    `;
                });
                container.innerHTML = html;
            }

            window.showWithdrawModal = function() {
                if (walletData.saldo < 10000) {
                    window.alert('Minimal penarikan Rp 10.000');
                    return;
                }
                document.getElementById('withdraw-modal-balance').innerText = formatRupiah(walletData.saldo);
                document.getElementById('withdraw-amount-display').value = formatRupiah(walletData.saldo);
                
                if (walletData.bank_account) {
                    document.getElementById('withdraw-name').value = walletData.bank_account.account_holder_name || '';
                    document.getElementById('withdraw-bank').value = walletData.bank_account.bank_name || '';
                    document.getElementById('withdraw-account').value = walletData.bank_account.account_number || '';
                } else {
                    document.getElementById('withdraw-name').value = '';
                    document.getElementById('withdraw-bank').value = '';
                    document.getElementById('withdraw-account').value = '';
                }
                document.getElementById('withdraw-modal').classList.add('active');
            };

            window.closeWithdrawModal = function(e) {
                if(e && e.target !== e.currentTarget) return;
                document.getElementById('withdraw-modal').classList.remove('active');
            };

            window.submitWithdrawal = async function(e) {
                e.preventDefault();
                const btn = document.getElementById('btn-submit-withdraw');
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
                
                const payload = {
                    amount: walletData.saldo,
                    bank_name: document.getElementById('withdraw-bank').value,
                    account_number: document.getElementById('withdraw-account').value,
                    account_name: document.getElementById('withdraw-name').value
                };

                try {
                    const res = await window.authenticatedFetch('/api/collector/wallet/withdraw', {
                        method: 'POST',
                        body: JSON.stringify(payload)
                    });
                    const data = await res.json();
                    if (res.ok && data.success) {
                        window.alert('Permintaan penarikan berhasil dikirim');
                        window.closeWithdrawModal();
                        fetchWalletData();
                    } else {
                        window.alert(data.message || 'Gagal memproses penarikan');
                    }
                } catch (err) {
                    window.alert('Terjadi kesalahan koneksi');
                } finally {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fas fa-paper-plane"></i> Tarik Saldo';
                }
            };

            function getStatusColor(status) {
                if(status === 'menunggu') return 'menunggu';
                if(status === 'dikonfirmasi') return 'dikonfirmasi';
                if(status === 'selesai') return 'selesai';
                if(status === 'dibatalkan' || status === 'selesai_dibatalkan') return 'dibatalkan';
                return 'menunggu';
            }

            function getStatusText(status) {
                if(status === 'menunggu') return 'MENUNGGU KONFIRMASI';
                if(status === 'dikonfirmasi') return 'SEDANG BERJALAN';
                if(status === 'selesai') return 'SELESAI';
                if(status === 'dibatalkan' || status === 'selesai_dibatalkan') return 'DIBATALKAN';
                return status.toUpperCase();
            }

            function _parseFishType(val) {
                if(!val) return '-';
                try {
                    if(typeof val === 'string') {
                        if(val.startsWith('[')) {
                            const arr = JSON.parse(val);
                            return arr.map(i => i.name || i.nama || i).join(', ');
                        }
                        return val;
                    }
                    if(Array.isArray(val)) return val.map(i => i.name || i.nama || i).join(', ');
                } catch(e) {}
                return val.toString();
            }

            function renderAppointmentCard(a) {
                const dateRaw = a.tanggal_janji || '';
                const timeRaw = a.waktu_janji || '';
                let dateTimeText = '-';
                if(dateRaw) {
                    const date = new Date(dateRaw).toLocaleDateString('id-ID', {day: 'numeric', month: 'short', year: 'numeric'});
                    const time = timeRaw.length >= 5 ? timeRaw.substring(0,5) : timeRaw;
                    dateTimeText = date + (time ? ' \u2022 ' + time + ' WIB' : '');
                }

                const statusClass = getStatusColor(a.status);
                const statusText = getStatusText(a.status);
                
                const farm = a.fish_farm || {};
                const owner = a.pemilik_tambak || farm.user || {};
                
                const estimasiBerat = a.perkiraan_berat || a.estimasi_berat || a.estimated_weight || 0;
                const estimasi = estimasiBerat ? parseFloat(estimasiBerat) + ' Kg' : '0 Kg';
                const ikan = _parseFishType(farm.jenis_ikan || farm.fish_type) || 'Campuran';
                const alamat = farm.alamat || farm.address || a.lokasi || '-';
                const ownerName = owner.name || owner.nama || 'Petani Tambak';
                const phone = owner.phone || owner.no_telepon || '-';
                
                const rawFoto = farm.foto;
                const farmPhoto = rawFoto ? (rawFoto.startsWith('http') ? rawFoto : '/storage/' + rawFoto) : null;
                
                let actionButtons = `
                    <div class="row-btns">
                        <button class="btn-outline btn-wa" onclick="window.open('https://wa.me/${phone.replace(/[^0-9]/g, '')}?text=' + encodeURIComponent('Halo, saya menghubungi dari IwakMart terkait janji temu kita.'), '_blank')"><i class="fab fa-whatsapp"></i> WhatsApp</button>
                        <button class="btn-outline btn-loc" onclick="window.open('https://www.google.com/maps/search/?api=1&query=' + encodeURIComponent('${alamat}'), '_blank')"><i class="fas fa-directions"></i> Peta</button>
                    </div>
                `;

                if (a.status === 'menunggu') {
                    actionButtons += `
                        <div class="row-btns" style="margin-top:8px;">
                            <button class="btn-outline btn-reject" onclick="handleAction(${a.id}, 'tolak')">Tolak</button>
                            <button class="btn-fill btn-accept" onclick="handleAction(${a.id}, 'terima')">Terima</button>
                        </div>
                    `;
                } else if (a.status === 'dikonfirmasi') {
                    actionButtons += `
                        <div class="row-btns" style="margin-top:8px;">
                            <button class="btn-fill btn-complete" onclick="handleAction(${a.id}, 'selesai')"><i class="fas fa-check-circle"></i> Tandai Selesai Pengambilan</button>
                        </div>
                    `;
                }
                
                let imageHtml = '';
                if(farmPhoto) {
                    imageHtml = `
                        <div style="width: 100%; height: 150px; border-radius: 20px 20px 0 0; overflow: hidden;">
                            <img src="${farmPhoto}" style="width: 100%; height: 100%; object-fit: cover;" onerror="this.parentElement.style.display='none'">
                        </div>
                    `;
                } else {
                    imageHtml = `
                        <div style="width: 100%; height: 110px; background: linear-gradient(to right, #E3F2FD, #BBDEFB); border-radius: 20px 20px 0 0; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-water" style="font-size: 48px; color: rgba(21, 101, 192, 0.3);"></i>
                        </div>
                    `;
                }
                
                return `
                    <div class="appt-card" style="padding: 0; border: 1px solid rgba(21, 101, 192, 0.1);">
                        ${imageHtml}
                        <div style="padding: 16px;">
                            <div class="appt-header" style="margin-bottom: 12px; align-items: flex-start; display: flex;">
                                <div class="appt-info" style="flex: 1;">
                                    <h4 style="margin: 0 0 4px 0; font-size: 15.5px; font-weight: 800; color: #1E293B;">Tambak \u2022 ${ownerName}</h4>
                                    <p class="role" style="margin: 0 0 8px 0; font-size: 12px; color: #64748B; font-weight: 600;">Petani Tambak</p>
                                    <p class="loc" style="margin: 0; font-size: 11.5px; color: #64748B; display: flex; gap: 6px;">
                                        <i class="fas fa-map-marker-alt" style="margin-top: 2px;"></i> 
                                        <span style="display: block; overflow: hidden; text-overflow: ellipsis; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;">${alamat}</span>
                                    </p>
                                </div>
                                <div class="appt-status ${statusClass}" style="margin-left: 12px;">${statusText}</div>
                            </div>
                            
                            <hr style="border: none; border-top: 1px solid #F1F5F9; margin: 14px 0;">
                            
                            <div class="appt-metrics" style="padding-top: 0; border-top: none; display: flex; flex-wrap: wrap; gap: 8px;">
                                <div class="metric-chip">
                                    <i class="fas fa-calendar" style="color:#1565C0;"></i>
                                    <div class="metric-text"><span class="label">Jadwal</span><span class="val">${dateTimeText}</span></div>
                                </div>
                                <div class="metric-chip">
                                    <i class="fas fa-fish" style="color:#FF9800;"></i>
                                    <div class="metric-text"><span class="label">Jenis Ikan</span><span class="val">${ikan}</span></div>
                                </div>
                                <div class="metric-chip">
                                    <i class="fas fa-weight-hanging" style="color:#4CAF50;"></i>
                                    <div class="metric-text"><span class="label">Estimasi</span><span class="val">${estimasi}</span></div>
                                </div>
                            </div>
                            
                            <div class="appt-actions" style="margin-top: 14px; padding-top: 14px; border-top: 1px solid #F1F5F9;">
                                ${actionButtons}
                            </div>
                        </div>
                    </div>
                `;
            }

            async function sendActionRequest(endpoint, method, body) {
                try {
                    const res = await window.authenticatedFetch(endpoint, {
                        method: method,
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(body)
                    });
                    if(res && res.ok) {
                        alert('Berhasil memperbarui janji temu!');
                        fetchData();
                    } else {
                        const data = res ? await res.json() : {};
                        alert('Gagal: ' + (data.message || 'Terjadi kesalahan sistem.'));
                    }
                } catch(e) {
                    console.error(e);
                    alert('Terjadi kesalahan koneksi.');
                }
            }

            window.handleAction = async function(id, action) {
                if(action === 'terima') {
                    showDPModal(id);
                } else if(action === 'tolak') {
                    showRejectModal(id);
                } else if(action === 'selesai') {
                    showCompleteModal(id);
                }
            }

            function showRejectModal(id) {
                const modalId = `rejectModal-${id}`;
                if(document.getElementById(modalId)) return;

                const modalHtml = `
                    <div id="${modalId}" style="position:fixed; top:0; left:0; right:0; bottom:0; background:rgba(0,0,0,0.6); display:flex; align-items:center; justify-content:center; z-index:9999; padding:20px;">
                        <div style="background:#fff; border-radius:28px; padding:28px; width:100%; max-width:400px; box-shadow:0 10px 20px rgba(0,0,0,0.15); animation: dpFadeIn 0.3s ease;">
                            <div style="text-align:center;">
                                <div style="display:inline-flex; padding:20px; background:#FEF2F2; border-radius:50%; margin-bottom:16px; box-shadow: 0 5px 15px rgba(220,38,38,0.2);">
                                    <i class="fas fa-times" style="font-size:36px; color:#DC2626;"></i>
                                </div>
                                <h3 style="margin:0 0 12px 0; font-size:22px; font-weight:900; color:#1E293B; letter-spacing:-0.5px;">Tolak Jadwal</h3>
                                <p style="font-size:15px; color:#64748B; line-height:1.4; margin-bottom:28px;">Apakah Anda yakin ingin menolak jadwal ini?</p>
                                
                                <div style="text-align:left; margin-bottom:28px;">
                                    <textarea id="rejectCatatan-${id}" rows="3" placeholder="Catatan (Opsional)" style="width:100%; padding:16px 20px; border-radius:16px; border:1.5px solid #E2E8F0; outline:none; font-size:15px; background:#F8FAFC; color:#334155; resize:none; font-family:inherit;" onfocus="this.style.borderColor='#DC2626'" onblur="this.style.borderColor='#E2E8F0'"></textarea>
                                </div>
                                
                                <div style="display:flex; gap:16px;">
                                    <button onclick="document.getElementById('${modalId}').remove()" style="flex:1; padding:16px; border-radius:16px; border:none; background:#F1F5F9; color:#64748B; font-weight:700; font-size:16px; cursor:pointer;">Tutup</button>
                                    <button onclick="processReject(${id}, this)" style="flex:1; padding:16px; border-radius:16px; border:none; background:#DC2626; color:white; font-weight:700; font-size:16px; cursor:pointer;">Tolak</button>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                document.body.insertAdjacentHTML('beforeend', modalHtml);
            }

            window.processReject = async function(id, btn) {
                const catatan = document.getElementById(`rejectCatatan-${id}`).value;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                btn.disabled = true;
                const endpoint = `/api/appointments/collector/${id}/respond`;
                await sendActionRequest(endpoint, 'PUT', { status: 'dibatalkan', catatan: catatan });
                const modal = document.getElementById(`rejectModal-${id}`);
                if(modal) modal.remove();
            }

            function showCompleteModal(id) {
                const modalId = `completeModal-${id}`;
                if(document.getElementById(modalId)) return;

                const modalHtml = `
                    <div id="${modalId}" style="position:fixed; top:0; left:0; right:0; bottom:0; background:rgba(0,0,0,0.6); display:flex; align-items:center; justify-content:center; z-index:9999; padding:20px;">
                        <div style="background:#fff; border-radius:24px; padding:28px; width:100%; max-width:400px; box-shadow:0 12px 24px rgba(0,0,0,0.15); animation: dpFadeIn 0.3s ease; max-height: 90vh; overflow-y: auto;">
                            <div style="text-align:center;">
                                <div style="display:inline-block; padding:16px; background:#EFF6FF; border-radius:50%; margin-bottom:16px;">
                                    <i class="fas fa-clipboard-check" style="font-size:32px; color:#2563EB;"></i>
                                </div>
                                <h3 style="margin:0 0 8px 0; font-size:20px; font-weight:800; color:#1E293B;">Selesaikan Jadwal</h3>
                                
                                <p style="font-size:14px; color:#64748B; line-height:1.4; margin-bottom:24px;">
                                    Mohon isi rincian akhir dari janji temu ini.
                                </p>
                                
                                <div style="text-align:left; margin-bottom:12px;">
                                    <div style="position:relative;">
                                        <i class="fas fa-weight-hanging" style="position:absolute; top:16px; left:16px; color:#94A3B8;"></i>
                                        <input type="number" id="compBerat-${id}" placeholder="Berat Aktual (Kg)*" style="width:100%; padding:14px 16px 14px 44px; border-radius:12px; border:none; outline:none; font-size:14px; background:#F8FAFC; color:#334155;">
                                    </div>
                                </div>
                                
                                <div style="text-align:left; margin-bottom:12px;">
                                    <input type="text" id="compKualitas-${id}" placeholder="Kualitas Ikan" style="width:100%; padding:14px 16px; border-radius:12px; border:none; outline:none; font-size:14px; background:#F8FAFC; color:#334155;">
                                </div>
                                
                                <div style="text-align:left; margin-bottom:24px;">
                                    <input type="text" id="compCatatan-${id}" placeholder="Catatan Kelengkapan" style="width:100%; padding:14px 16px; border-radius:12px; border:none; outline:none; font-size:14px; background:#F8FAFC; color:#334155;">
                                </div>
                                
                                <div style="display:flex; gap:12px;">
                                    <button onclick="document.getElementById('${modalId}').remove()" style="flex:1; padding:14px; border-radius:12px; border:none; background:transparent; color:#64748B; font-weight:600; font-size:15px; cursor:pointer; transition:0.2s;">Batal</button>
                                    <button onclick="processComplete(${id}, this)" style="flex:1; padding:14px; border-radius:12px; border:none; background:#1565C0; color:white; font-weight:700; font-size:15px; cursor:pointer; transition:0.2s;">Selesai</button>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                document.body.insertAdjacentHTML('beforeend', modalHtml);
            }

            window.processComplete = async function(id, btn) {
                const beratStr = document.getElementById(`compBerat-${id}`).value;
                const berat = parseFloat(beratStr) || 0;
                
                if(berat <= 0) { 
                    alert('Berat aktual harus lebih dari 0'); 
                    return; 
                }

                const kualitas = document.getElementById(`compKualitas-${id}`).value;
                const catatan = document.getElementById(`compCatatan-${id}`).value;

                const originalText = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                btn.disabled = true;

                const endpoint = `/api/appointments/collector/${id}/complete`;
                await sendActionRequest(endpoint, 'PUT', { 
                    berat_aktual: berat, 
                    kualitas_ikan: kualitas, 
                    catatan_selesai: catatan 
                });
                
                document.getElementById(`completeModal-${id}`).remove();
            }

            async function showDPModal(id) {
                const modalId = 'dpModal-' + id;
                if(document.getElementById(modalId)) return;

                var html = '';
                html += '<div id="' + modalId + '" style="position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,0.6);display:flex;align-items:center;justify-content:center;z-index:9999;padding:20px;">';
                html += '<div style="background:#fff;border-radius:24px;padding:24px;width:100%;max-width:400px;box-shadow:0 12px 24px rgba(0,0,0,0.15);animation:dpFadeIn 0.3s ease;">';
                html += '<div style="text-align:center;">';
                html += '<div style="display:inline-block;padding:16px;background:#EFF6FF;border-radius:50%;margin-bottom:20px;"><i class="fas fa-money-bill-wave" style="font-size:40px;color:#1976D2;"></i></div>';
                html += '<h3 style="margin:0 0 12px 0;font-size:20px;font-weight:bold;color:#1E293B;">Uang Muka (DP) Wajib</h3>';
                html += '<div style="background:#F8FAFC;border:1.5px solid #BBDEFB;border-radius:16px;padding:16px;margin-bottom:16px;">';
                html += '<p style="margin:0 0 4px 0;font-size:13px;color:#64748B;font-weight:600;">Total Pembayaran</p>';
                html += '<p style="margin:0;font-size:26px;font-weight:900;color:#1976D2;">Rp 300.000</p>';
                html += '</div>';
                html += '<p style="font-size:13.5px;color:#475569;line-height:1.5;margin-bottom:28px;">Untuk menerima janji temu ini, Anda diwajibkan membayar uang muka.<br><br>Dana ini akan otomatis diteruskan ke saldo Petani Tambak sebagai jaminan keseriusan dan bersifat hangus apabila Anda membatalkan pesanan.</p>';
                html += '<div style="display:flex;gap:12px;">';
                html += '<button onclick="document.getElementById(\'' + modalId + '\').remove()" style="flex:1;padding:14px;border-radius:12px;border:none;background:transparent;color:#64748B;font-weight:700;font-size:15px;cursor:pointer;">Nanti Saja</button>';
                html += '<button onclick="document.getElementById(\'' + modalId + '\').remove();showDPPaymentPage(' + id + ')" style="flex:2;padding:14px;border-radius:12px;border:none;background:#1976D2;color:white;font-weight:bold;font-size:15px;cursor:pointer;">Lanjut Bayar</button>';
                html += '</div>';
                html += '</div></div></div>';
                html += '<style>@keyframes dpFadeIn{from{opacity:0;transform:scale(0.95)}to{opacity:1;transform:scale(1)}}</style>';

                document.body.insertAdjacentHTML('beforeend', html);
            }

            window.showDPPaymentPage = async function(id) {
                var selectedChannel = '';
                var channels = [];
                var pageId = 'dpPayPage-' + id;

                var html = '';
                html += '<div id="' + pageId + '" style="position:fixed;top:0;left:0;right:0;bottom:0;background:#F5F9FF;z-index:10000;display:flex;flex-direction:column;overflow:hidden;">';
                // AppBar
                html += '<div style="background:linear-gradient(135deg,#1976D2,#1565C0);padding:16px 20px;display:flex;align-items:center;gap:12px;flex-shrink:0;">';
                html += '<button onclick="document.getElementById(\'' + pageId + '\').remove()" style="width:36px;height:36px;border-radius:12px;border:1px solid rgba(255,255,255,0.3);background:rgba(255,255,255,0.15);color:white;cursor:pointer;display:flex;align-items:center;justify-content:center;"><i class="fas fa-arrow-left" style="font-size:14px;"></i></button>';
                html += '<span style="font-size:18px;font-weight:bold;color:white;">Pembayaran</span>';
                html += '</div>';
                // Summary card
                html += '<div style="margin:16px;padding:20px;background:linear-gradient(135deg,#1976D2,#1565C0);border-radius:20px;box-shadow:0 8px 15px rgba(25,118,210,0.3);flex-shrink:0;">';
                html += '<p style="margin:0 0 8px 0;font-size:14px;font-weight:500;color:rgba(255,255,255,0.7);">Ringkasan Pesanan</p>';
                html += '<div style="display:flex;justify-content:space-between;align-items:flex-end;">';
                html += '<span style="font-size:16px;font-weight:bold;color:white;">Total Pembayaran</span>';
                html += '<span style="font-size:24px;font-weight:900;color:white;">Rp 300.000</span>';
                html += '</div></div>';
                // Payment methods area
                html += '<div style="flex:1;overflow-y:auto;padding:0 16px;">';
                html += '<p style="font-size:18px;font-weight:bold;color:#1E293B;margin:0 0 16px 0;">Metode Pembayaran</p>';
                html += '<div id="dpChannelList-' + id + '" style="background:white;border-radius:16px;border:1px solid #E2E8F0;padding:8px;"><p style="text-align:center;padding:20px;color:#94A3B8;"><i class="fas fa-spinner fa-spin"></i> Memuat...</p></div>';
                html += '</div>';
                // Pay button
                html += '<div style="padding:20px;background:white;box-shadow:0 -5px 20px rgba(0,0,0,0.05);flex-shrink:0;">';
                html += '<button id="dpPayBtn-' + id + '" onclick="submitDPPayment(' + id + ', this)" style="width:100%;height:54px;border-radius:16px;border:none;background:#1976D2;color:white;font-size:16px;font-weight:bold;cursor:pointer;">Lanjutkan Pembayaran</button>';
                html += '</div>';
                html += '</div>';

                document.body.insertAdjacentHTML('beforeend', html);

                // Fetch bank_transfer channels only
                try {
                    var res = await window.authenticatedFetch('/api/payment/methods');
                    if(res && res.ok) {
                        var data = await res.json();
                        var methods = (data.data || []).filter(function(m) { return m.is_active && m.id === 'bank_transfer'; });
                        var listEl = document.getElementById('dpChannelList-' + id);
                        
                        if(methods.length > 0 && methods[0].channels) {
                            channels = methods[0].channels;
                        }

                        if(channels.length === 0) {
                            listEl.innerHTML = '<p style="text-align:center;padding:20px;color:#94A3B8;">Tidak ada metode pembayaran tersedia</p>';
                            return;
                        }

                        var chHtml = '';
                        channels.forEach(function(ch) {
                            chHtml += '<div onclick="selectDPChannel(\'' + id + '\', \'' + ch.code + '\', this)" style="padding:16px;border-radius:12px;border:1px solid #E2E8F0;margin-bottom:8px;display:flex;align-items:center;cursor:pointer;transition:0.2s;" data-channel="' + ch.code + '">';
                            chHtml += '<div style="width:20px;height:20px;border-radius:50%;border:2px solid #CBD5E1;display:flex;align-items:center;justify-content:center;margin-right:16px;flex-shrink:0;" id="dpRadio-' + id + '-' + ch.code + '"></div>';
                            chHtml += '<i class="fas fa-university" style="color:#64748B;margin-right:12px;"></i>';
                            chHtml += '<span style="flex:1;font-size:15px;font-weight:600;color:#334155;">' + ch.name + '</span>';
                            chHtml += '</div>';
                        });
                        listEl.innerHTML = chHtml;
                    }
                } catch(e) {
                    console.error('Failed to load payment methods', e);
                    document.getElementById('dpChannelList-' + id).innerHTML = '<p style="text-align:center;padding:20px;color:#DC2626;">Gagal memuat metode pembayaran</p>';
                }

                // Store channel selection on window
                window['_dpSelectedChannel_' + id] = '';
            }

            window.selectDPChannel = function(id, code, el) {
                window['_dpSelectedChannel_' + id] = code;
                var container = document.getElementById('dpChannelList-' + id);
                var items = container.querySelectorAll('[data-channel]');
                items.forEach(function(item) {
                    var ch = item.getAttribute('data-channel');
                    var radio = document.getElementById('dpRadio-' + id + '-' + ch);
                    if(ch === code) {
                        item.style.background = 'rgba(25,118,210,0.05)';
                        item.style.borderColor = '#1976D2';
                        radio.style.borderColor = '#1976D2';
                        radio.innerHTML = '<div style="width:10px;height:10px;border-radius:50%;background:#1976D2;"></div>';
                    } else {
                        item.style.background = 'white';
                        item.style.borderColor = '#E2E8F0';
                        radio.style.borderColor = '#CBD5E1';
                        radio.innerHTML = '';
                    }
                });
            }

            window.submitDPPayment = async function(id, btn) {
                var channel = window['_dpSelectedChannel_' + id];
                if(!channel) {
                    alert('Pilih bank terlebih dahulu');
                    return;
                }

                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
                btn.disabled = true;

                try {
                    var payload = {
                        order_id: 'APPT_' + id,
                        payment_method: 'bank_transfer',
                        payment_channel: channel,
                        amount: 300000
                    };

                    var res = await window.authenticatedFetch('/api/payments', {
                        method: 'POST',
                        body: JSON.stringify(payload)
                    });

                    if(res && res.ok) {
                        var data = await res.json();
                        if(data.data && data.data.payment_url) {
                            window.location.href = data.data.payment_url;
                        } else if(data.data && (data.data.virtual_account || data.data.payment_code)) {
                            sessionStorage.setItem('payment_data', JSON.stringify(data.data));
                            window.location.href = '/payment/instruction';
                        } else {
                            alert('Tagihan berhasil dibuat. Silakan cek halaman pembayaran.');
                            document.getElementById('dpPayPage-' + id).remove();
                            fetchData();
                        }
                    } else {
                        var errData = res ? await res.json() : {};
                        alert('Gagal: ' + (errData.message || 'Terjadi kesalahan sistem.'));
                        btn.innerHTML = 'Lanjutkan Pembayaran';
                        btn.disabled = false;
                    }
                } catch(e) {
                    console.error(e);
                    alert('Terjadi kesalahan koneksi.');
                    btn.innerHTML = 'Lanjutkan Pembayaran';
                    btn.disabled = false;
                }
            }

            function renderDashboard() {
                // Stats
                document.getElementById('st-total').innerText = appointments.length;
                document.getElementById('st-menunggu').innerText = appointments.filter(a => a.status === 'menunggu').length;
                document.getElementById('st-dikonfirmasi').innerText = appointments.filter(a => a.status === 'dikonfirmasi').length;
                document.getElementById('st-selesai').innerText = appointments.filter(a => a.status === 'selesai').length;

                // Business Info
                const busArea = document.getElementById('dashboard-business-area');
                if(businesses.length === 0) {
                    busArea.innerHTML = `
                        <div class="warning-card">
                            <div class="warning-title"><i class="fas fa-exclamation-triangle"></i> Usaha Pengepul Belum Terdaftar</div>
                            <p class="warning-desc">Daftarkan usaha Anda sekarang agar dapat ditemukan oleh petani tambak dan mulai melakukan janji temu.</p>
                            <button class="btn-warning" onclick="alert('Fitur tambah segera hadir')"><i class="fas fa-plus"></i> Daftarkan Usaha Sekarang</button>
                        </div>
                    `;
                } else {
                    const b = businesses[0];
                    busArea.innerHTML = renderBusinessCardHtml(b);
                }

                // Recent Appts
                const apptsArea = document.getElementById('dashboard-appointments-area');
                const recent = appointments.slice(0, 3);
                if(recent.length === 0) {
                    apptsArea.innerHTML = `<div class="empty-state"><div class="empty-icon"><i class="fas fa-calendar-times"></i></div><h3>Belum Ada Janji</h3><p>Permintaan janji dari petani tambak akan muncul di sini.</p></div>`;
                } else {
                    apptsArea.innerHTML = recent.map(renderAppointmentCard).join('');
                }
            }

            function renderAppointments() {
                const area = document.getElementById('all-appointments-area');
                const query = searchAppt.value.toLowerCase();
                
                let filtered = appointments;
                if(currentApptFilter !== 'semua') {
                    if(currentApptFilter === 'dibatalkan') {
                        filtered = appointments.filter(a => a.status === 'dibatalkan' || a.status === 'selesai_dibatalkan');
                    } else {
                        filtered = appointments.filter(a => a.status === currentApptFilter);
                    }
                }
                
                if(query) {
                    filtered = filtered.filter(a => {
                        const name = (a.pemilik_tambak?.name || '').toLowerCase();
                        const loc = (a.lokasi || '').toLowerCase();
                        return name.includes(query) || loc.includes(query) || a.id.toString().includes(query);
                    });
                }

                if(filtered.length === 0) {
                    area.innerHTML = `<div class="empty-state"><div class="empty-icon"><i class="fas fa-calendar-times"></i></div><h3>Belum Ada Janji Temu</h3><p>Tidak ada janji temu yang sesuai dengan filter.</p></div>`;
                } else {
                    area.innerHTML = filtered.map(renderAppointmentCard).join('');
                }
            }

            function renderFarmerCardHtml(f) {
                const farmName = f.nama || f.name || 'Tambak Ikan';
                const ownerUser = f.user || f.pemilik_tambak || {};
                const ownerName = ownerUser.name || ownerUser.nama || 'Petani Tambak';
                const phone = ownerUser.phone || ownerUser.no_telepon || '-';
                const address = f.alamat || f.address || '-';
                
                const fishType = _parseFishType(f.jenis_ikan || f.fish_type) || 'Campuran';
                
                const luasRaw = f.luas_tambak;
                const luasText = luasRaw ? parseFloat(luasRaw) + ' m²' : '-';
                
                const bibitRaw = f.banyak_bibit;
                const bibitText = bibitRaw ? parseFloat(bibitRaw) + ' ekor' : '-';
                
                const estimasiPanen = (bibitRaw && (fishType.toLowerCase().includes('nila') || fishType.toLowerCase().includes('mas'))) 
                    ? (parseFloat(bibitRaw) * 0.25).toFixed(0) + ' kg'
                    : (bibitRaw ? (parseFloat(bibitRaw) * 0.3).toFixed(0) + ' kg' : '-');

                const statusColorClass = (f.status === 'aktif' || !f.status) ? 'selesai' : 'menunggu';
                const statusText = (f.status === 'aktif' || !f.status) ? 'AKTIF' : 'MENUNGGU';
                const statusHex = (f.status === 'aktif' || !f.status) ? '#4CAF50' : '#FF9800';
                
                const rawFoto = f.foto;
                const fotoUrl = rawFoto ? (rawFoto.startsWith('http') ? rawFoto : '/storage/' + rawFoto) : null;
                
                let imageHtml = '';
                if(fotoUrl) {
                    imageHtml = `
                        <div style="width: 100%; height: 150px; border-radius: 20px 20px 0 0; overflow: hidden;">
                            <img src="${fotoUrl}" style="width: 100%; height: 100%; object-fit: cover;" onerror="this.parentElement.style.display='none'">
                        </div>
                    `;
                } else {
                    imageHtml = `
                        <div style="width: 100%; height: 110px; background: linear-gradient(to right, #2E7D32, #1B5E20); border-radius: 20px 20px 0 0; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-water" style="font-size: 48px; color: rgba(255, 255, 255, 0.3);"></i>
                        </div>
                    `;
                }
                
                return `
                    <div class="appt-card" style="padding: 0; border: 1px solid rgba(21, 101, 192, 0.1); margin-bottom: 16px; background: white;">
                        ${imageHtml}
                        <div style="padding: 14px;">
                            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px;">
                                <div style="flex: 1; padding-right: 12px;">
                                    <h4 style="margin: 0 0 4px 0; font-size: 15.5px; font-weight: 800; color: #1A1A2E;">${farmName}</h4>
                                    <p style="margin: 0 0 4px 0; font-size: 12px; color: #64748B; display: flex; gap: 4px; align-items: center;">
                                        <i class="fas fa-user" style="font-size: 12px;"></i> 
                                        <span style="display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">${ownerName}</span>
                                    </p>
                                    <p style="margin: 0; font-size: 12px; color: #64748B; display: flex; gap: 4px; align-items: flex-start;">
                                        <i class="fas fa-map-marker-alt" style="margin-top: 2px; font-size: 13px;"></i> 
                                        <span style="display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">${address}</span>
                                    </p>
                                </div>
                                <div style="padding: 5px 10px; border-radius: 999px; background: ${statusHex}1A; border: 1px solid ${statusHex}4D;">
                                    <span style="color: ${statusHex}; font-size: 11px; font-weight: 700;">${statusText}</span>
                                </div>
                            </div>
                            
                            <hr style="border: none; border-top: 1px solid rgba(21, 101, 192, 0.1); margin: 14px 0;">
                            
                            <div class="appt-metrics" style="padding-top: 0; border-top: none; display: flex; flex-wrap: wrap; gap: 8px;">
                                <div class="metric-chip" style="background: rgba(21, 101, 192, 0.05); border-color: rgba(21, 101, 192, 0.1);">
                                    <i class="fas fa-fish" style="color:#1565C0;"></i>
                                    <div class="metric-text"><span class="label">Jenis Ikan</span><span class="val" style="color: #1565C0;">${fishType}</span></div>
                                </div>
                                <div class="metric-chip" style="background: rgba(46, 125, 50, 0.05); border-color: rgba(46, 125, 50, 0.1);">
                                    <i class="fas fa-ruler-combined" style="color:#2E7D32;"></i>
                                    <div class="metric-text"><span class="label">Luas</span><span class="val">${luasText}</span></div>
                                </div>
                                <div class="metric-chip" style="background: rgba(239, 108, 0, 0.05); border-color: rgba(239, 108, 0, 0.1);">
                                    <i class="fas fa-seedling" style="color:#EF6C00;"></i>
                                    <div class="metric-text"><span class="label">Bibit</span><span class="val">${bibitText}</span></div>
                                </div>
                                <div class="metric-chip" style="background: rgba(106, 27, 154, 0.05); border-color: rgba(106, 27, 154, 0.1);">
                                    <i class="fas fa-boxes" style="color:#6A1B9A;"></i>
                                    <div class="metric-text"><span class="label">Est. Panen</span><span class="val">${estimasiPanen}</span></div>
                                </div>
                            </div>
                            
                            <div class="appt-actions" style="margin-top: 14px; padding-top: 14px; border-top: 1px solid rgba(21, 101, 192, 0.1); display: flex; gap: 8px;">
                                <button class="btn-fill" style="flex: 2; padding: 11px; border-radius: 10px; background: #1565C0; color: white; border: none; font-weight: 700; font-size: 13px; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 6px; box-shadow: none;" onclick="window.openFarmerDetail(${f.id})">
                                    <i class="fas fa-eye" style="font-size: 14px;"></i> Detail
                                </button>
                                <button class="btn-outline" style="flex: 1; padding: 11px; border-radius: 10px; background: transparent; color: #4CAF50; border: 1px solid #4CAF50; font-weight: 700; font-size: 13px; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 6px;" onclick="window.open('https://wa.me/${phone.replace(/[^0-9]/g, '')}?text=' + encodeURIComponent('Halo ${ownerName}, saya menghubungi dari aplikasi IwakMart.'), '_blank')">
                                    <i class="fab fa-whatsapp" style="font-size: 14px;"></i> Chat
                                </button>
                                <button class="btn-outline" style="padding: 11px 14px; border-radius: 10px; background: transparent; color: #3F51B5; border: 1px solid #3F51B5; cursor: pointer; display: flex; align-items: center; justify-content: center;" onclick="window.open('https://www.google.com/maps/search/?api=1&query=' + encodeURIComponent('${address}'), '_blank')">
                                    <i class="fas fa-map-marked-alt" style="font-size: 14px;"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                `;
            }

            function renderFarmers() {
                const area = document.getElementById('all-farmers-area');
                const query = searchFarmer.value.toLowerCase();
                
                let filtered = farmers;
                if(query) {
                    filtered = farmers.filter(f => {
                        const name = (f.nama || f.name || '').toLowerCase();
                        const addr = (f.alamat || f.address || '').toLowerCase();
                        const owner = (f.user?.name || f.user?.nama || f.pemilik_tambak?.name || '').toLowerCase();
                        return name.includes(query) || addr.includes(query) || owner.includes(query);
                    });
                }

                if(filtered.length === 0) {
                    area.innerHTML = `<div class="empty-state"><div class="empty-icon"><i class="fas fa-users"></i></div><h3>Belum Ada Petani</h3><p>Belum ada data petani tambak yang bisa ditampilkan saat ini.</p></div>`;
                } else {
                    area.innerHTML = filtered.map(f => renderFarmerCardHtml(f)).join('');
                }
            }

            function renderBusinessCardHtml(b) {
                const name = b.nama_usaha || b.nama || 'Usaha Pengepul';
                const address = b.alamat || b.address || '-';
                const fishTypes = _parseFishType(b.jenis_ikan_diterima || b.jenis_ikan) || 'Campuran';
                const jamOperasional = (b.jam_buka && b.jam_tutup) ? `${b.jam_buka.substring(0,5)} - ${b.jam_tutup.substring(0,5)} WIB` : '08:00 - 17:00 WIB';
                const totalJanji = b.appointments_count || b.total_janji || 0;
                const rating = parseFloat(b.rating || 0).toFixed(1);
                const rawFoto = b.foto || b.photo;
                const fotoUrl = rawFoto ? (rawFoto.startsWith('http') ? rawFoto : '/storage/' + rawFoto) : null;
                
                let imageHtml = '';
                if(fotoUrl) {
                    imageHtml = `
                        <div style="width: 100%; height: 150px; border-radius: 20px 20px 0 0; overflow: hidden;">
                            <img src="${fotoUrl}" style="width: 100%; height: 100%; object-fit: cover;" onerror="this.parentElement.style.display='none'">
                        </div>
                    `;
                } else {
                    imageHtml = `
                        <div style="width: 100%; height: 110px; background: linear-gradient(to right, #1565C0, #0D47A1); border-radius: 20px 20px 0 0; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-store" style="font-size: 48px; color: rgba(255, 255, 255, 0.3);"></i>
                        </div>
                    `;
                }

                return `
                    <div class="appt-card" style="padding: 0; border: 1px solid rgba(21, 101, 192, 0.1); margin-bottom: 16px; background: white;">
                        ${imageHtml}
                        <div style="padding: 14px;">
                            <h4 style="margin: 0 0 4px 0; font-size: 15.5px; font-weight: 800; color: #1A1A2E;">${name}</h4>
                            <p style="margin: 0; font-size: 12px; color: #64748B; display: flex; gap: 4px; align-items: flex-start;">
                                <i class="fas fa-map-marker-alt" style="margin-top: 2px; font-size: 13px;"></i> 
                                <span style="display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">${address}</span>
                            </p>
                            
                            <hr style="border: none; border-top: 1px solid rgba(21, 101, 192, 0.1); margin: 14px 0;">
                            
                            <div class="appt-metrics" style="padding-top: 0; border-top: none; display: flex; flex-wrap: wrap; gap: 8px;">
                                <div class="metric-chip" style="background: rgba(255, 152, 0, 0.05); border-color: rgba(255, 152, 0, 0.1);">
                                    <i class="fas fa-star" style="color:#FB8C00;"></i>
                                    <div class="metric-text"><span class="label">Rating</span><span class="val" style="color: #FB8C00;">${rating == '0.0' ? 'Belum ada' : rating}</span></div>
                                </div>
                                <div class="metric-chip" style="background: rgba(94, 53, 177, 0.05); border-color: rgba(94, 53, 177, 0.1);">
                                    <i class="fas fa-clock" style="color:#5E35B1;"></i>
                                    <div class="metric-text"><span class="label">Jam Buka</span><span class="val">${jamOperasional}</span></div>
                                </div>
                                <div class="metric-chip" style="background: rgba(230, 81, 0, 0.05); border-color: rgba(230, 81, 0, 0.1);">
                                    <i class="fas fa-clipboard-list" style="color:#E65100;"></i>
                                    <div class="metric-text"><span class="label">Total Janji</span><span class="val">${totalJanji} Janji</span></div>
                                </div>
                                <div class="metric-chip" style="background: rgba(25, 118, 210, 0.05); border-color: rgba(25, 118, 210, 0.1);">
                                    <i class="fas fa-fish" style="color:#1976D2;"></i>
                                    <div class="metric-text"><span class="label">Jenis Ikan</span><span class="val">${fishTypes}</span></div>
                                </div>
                            </div>
                            
                            <div class="appt-actions" style="margin-top: 14px; padding-top: 14px; border-top: 1px solid rgba(21, 101, 192, 0.1); display: flex; gap: 8px;">
                                <button class="btn-fill" style="flex: 2; padding: 11px; border-radius: 10px; background: #1565C0; color: white; border: none; font-weight: 700; font-size: 13px; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 6px; box-shadow: none;" onclick="window.openBusinessDetail(${b.id})">
                                    <i class="fas fa-eye" style="font-size: 14px;"></i> Detail
                                </button>
                                <button class="btn-outline" style="flex: 1; padding: 11px; border-radius: 10px; background: transparent; color: #1565C0; border: 1px solid #1565C0; font-weight: 700; font-size: 13px; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 6px;" onclick="window.openEditBusinessDetail(${b.id})">
                                    <i class="fas fa-edit" style="font-size: 14px;"></i> Edit
                                </button>
                                <button class="btn-outline" style="padding: 11px 14px; border-radius: 10px; background: transparent; color: #F44336; border: 1px solid #F44336; cursor: pointer; display: flex; align-items: center; justify-content: center;" onclick="window.confirmDeleteBusiness(${b.id})">
                                    <i class="fas fa-trash-alt" style="font-size: 14px;"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                `;
            }

            function renderBusinesses() {
                const area = document.getElementById('all-businesses-area');
                const query = searchBusiness.value.toLowerCase();
                
                let filtered = businesses;
                if(query) {
                    filtered = businesses.filter(b => {
                        const name = (b.nama_usaha || b.nama || '').toLowerCase();
                        const addr = (b.alamat || '').toLowerCase();
                        return name.includes(query) || addr.includes(query);
                    });
                }

                if(filtered.length === 0) {
                    area.innerHTML = `
                        <div class="empty-state">
                            <div class="empty-icon" style="background:#FFF8E1; color:#FF9800;"><i class="fas fa-store-slash"></i></div>
                            <h3>Belum Ada Usaha</h3>
                            <p>Anda belum menambahkan profil usaha pengepul Anda.</p>
                        </div>
                    `;
                } else {
                    area.innerHTML = filtered.map(b => renderBusinessCardHtml(b)).join('');
                }
            }



            window.openFarmerDetail = async function(id) {
                const f = window._farmersData?.find(x => x.id == id);
                if(!f) return alert('Data tidak ditemukan');

                const farmName = f.nama || f.name || 'Tambak Ikan';
                const ownerUser = f.user || f.pemilik_tambak || {};
                const ownerName = ownerUser.name || ownerUser.nama || 'Petani Tambak';
                const phone = ownerUser.phone || ownerUser.no_telepon || '-';
                const address = f.alamat || f.address || '-';
                const fishType = _parseFishType(f.jenis_ikan || f.fish_type) || 'Campuran';
                const desc = f.deskripsi || f.description || '-';
            
            const luasRaw = f.luas_tambak;
            const luasText = luasRaw ? parseFloat(luasRaw) + ' m²' : '-';
            const bibitRaw = f.banyak_bibit;
            const bibitText = bibitRaw ? parseFloat(bibitRaw) + ' ekor' : '-';
            const estimasiPanen = (bibitRaw && (fishType.toLowerCase().includes('nila') || fishType.toLowerCase().includes('mas'))) 
                ? (parseFloat(bibitRaw) * 0.25).toFixed(0) + ' kg'
                : (bibitRaw ? (parseFloat(bibitRaw) * 0.3).toFixed(0) + ' kg' : '-');

            const statusText = (f.status === 'aktif' || !f.status) ? 'AKTIF' : 'MENUNGGU';
            const statusHex = (f.status === 'aktif' || !f.status) ? '#4CAF50' : '#FF9800';
            
            const rawFoto = f.foto;
            const fotoUrl = rawFoto ? (rawFoto.startsWith('http') ? rawFoto : '/storage/' + rawFoto) : null;
            
            let imageHtml = fotoUrl 
                ? `<img src="${fotoUrl}" class="bs-header-img" onerror="this.style.display='none'">`
                : `<div class="bs-header-gradient"><i class="fas fa-water" style="font-size: 56px; color: rgba(0,0,0,0.1);"></i></div>`;

            let coordHtml = '';
            const lat = f.lokasi_koordinat?.lat || f.latitude || f.lat;
            const lng = f.lokasi_koordinat?.lng || f.longitude || f.lng;
            if(lat && lng) {
                coordHtml = `
                    <div class="bs-section">
                        <div class="bs-section-title">Lokasi Koordinat</div>
                        <div style="padding: 14px; border-radius: 12px; border: 1px solid #E2E8F0; display: flex; gap: 12px; align-items: center;">
                            <div style="width: 40px; height: 40px; border-radius: 50%; background: #E8EAF6; display: flex; justify-content: center; align-items: center; color: #3F51B5;">
                                <i class="fas fa-map-pin"></i>
                            </div>
                            <div style="flex: 1;">
                                <p style="margin: 0; font-size: 13px; font-weight: 700; color: #1E293B;">Latitude: ${lat}</p>
                                <p style="margin: 2px 0 0 0; font-size: 13px; font-weight: 700; color: #1E293B;">Longitude: ${lng}</p>
                            </div>
                            <button onclick="window.open('https://www.google.com/maps/search/?api=1&query=${lat},${lng}', '_blank')" style="border: none; background: #3F51B5; color: white; border-radius: 8px; padding: 8px 12px; cursor: pointer; font-weight: 700; font-size: 12px;">Buka Peta</button>
                        </div>
                    </div>
                `;
            }

            const html = `
                <div id="farmerDetailModal-${f.id}" style="position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,0.6);display:flex;align-items:center;justify-content:center;z-index:9999;padding:20px;">
                    <div style="background:#fff;border-radius:24px;width:100%;max-width:500px;max-height:90vh;overflow-y:auto;box-shadow:0 12px 24px rgba(0,0,0,0.15);animation:dpFadeIn 0.3s ease; position:relative;">
                        <button onclick="document.getElementById('farmerDetailModal-${f.id}').remove()" style="position:absolute; top:12px; right:12px; width:32px; height:32px; border-radius:50%; background:rgba(0,0,0,0.5); color:white; border:none; display:flex; align-items:center; justify-content:center; cursor:pointer; z-index:10;"><i class="fas fa-times"></i></button>
                        ${imageHtml}
                        <div class="bs-body">
                            <div class="bs-title-row">
                                <h3 class="bs-title">${farmName}</h3>
                                <div class="bs-badge" style="background: ${statusHex}1A; color: ${statusHex}; border: 1px solid ${statusHex}4D;">${statusText}</div>
                            </div>
                            
                            <div class="bs-info-row">
                                <div class="bs-info-icon"><i class="fas fa-user"></i></div>
                                <div class="bs-info-text">
                                    <h5>Pemilik Tambak</h5>
                                    <p>${ownerName}</p>
                                </div>
                            </div>
                            
                            <div class="bs-info-row">
                                <div class="bs-info-icon"><i class="fas fa-map-marker-alt"></i></div>
                                <div class="bs-info-text">
                                    <h5>Alamat</h5>
                                    <p>${address}</p>
                                </div>
                            </div>
                            
                            <div class="bs-section">
                                <div class="bs-section-title">Deskripsi Tambak</div>
                                <p style="margin: 0; font-size: 13.5px; color: #475569; line-height: 1.5;">${desc}</p>
                            </div>

                            <div class="bs-section">
                                <div class="bs-section-title">Metrik & Hasil</div>
                                <div class="bs-grid">
                                    <div class="bs-grid-item">
                                        <div class="bs-grid-icon" style="background: #E8F5E9; color: #2E7D32;"><i class="fas fa-ruler-combined"></i></div>
                                        <div><div style="font-size: 11px; color: #64748B;">Luas</div><div style="font-size: 13px; font-weight: 700; color: #1E293B;">${luasText}</div></div>
                                    </div>
                                    <div class="bs-grid-item">
                                        <div class="bs-grid-icon" style="background: #FFF3E0; color: #EF6C00;"><i class="fas fa-seedling"></i></div>
                                        <div><div style="font-size: 11px; color: #64748B;">Bibit</div><div style="font-size: 13px; font-weight: 700; color: #1E293B;">${bibitText}</div></div>
                                    </div>
                                    <div class="bs-grid-item">
                                        <div class="bs-grid-icon" style="background: #F3E5F5; color: #6A1B9A;"><i class="fas fa-boxes"></i></div>
                                        <div><div style="font-size: 11px; color: #64748B;">Est. Panen</div><div style="font-size: 13px; font-weight: 700; color: #1E293B;">${estimasiPanen}</div></div>
                                    </div>
                                    <div class="bs-grid-item">
                                        <div class="bs-grid-icon" style="background: #E3F2FD; color: #1565C0;"><i class="fas fa-fish"></i></div>
                                        <div><div style="font-size: 11px; color: #64748B;">Jenis Ikan</div><div style="font-size: 13px; font-weight: 700; color: #1E293B; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 90px;">${fishType}</div></div>
                                    </div>
                                </div>
                            </div>

                            <div class="bs-section">
                                <div class="bs-section-title">Informasi Kontak</div>
                                <div style="padding: 14px; border-radius: 12px; border: 1px solid #E2E8F0; display: flex; justify-content: space-between; align-items: center;">
                                    <div style="display: flex; gap: 12px; align-items: center;">
                                        <div style="width: 40px; height: 40px; border-radius: 50%; background: #E8F5E9; display: flex; justify-content: center; align-items: center; color: #4CAF50;">
                                            <i class="fas fa-phone-alt"></i>
                                        </div>
                                        <div style="font-size: 14px; font-weight: 700; color: #1E293B;">${phone}</div>
                                    </div>
                                    <button onclick="window.open('https://wa.me/${phone.replace(/[^0-9]/g, '')}?text=Halo', '_blank')" style="border: none; background: transparent; color: #4CAF50; cursor: pointer; font-size: 20px;"><i class="fab fa-whatsapp"></i></button>
                                </div>
                            </div>
                            
                            ${coordHtml}

                            <button onclick="document.getElementById('farmerDetailModal-${f.id}').remove()" style="width:100%; padding:14px; margin-top:20px; border-radius:12px; border:none; background:#1565C0; color:white; font-weight:bold; font-size:15px; cursor:pointer;">Tutup</button>
                        </div>
                    </div>
                </div>
            `;
            document.body.insertAdjacentHTML('beforeend', html);
        };

        window.openBusinessDetail = async function(id) {
            const b = window._businessesData?.find(x => x.id == id);
            if(!b) return alert('Data tidak ditemukan');

            const name = b.nama_usaha || b.nama || 'Usaha Pengepul';
            const address = b.alamat || b.address || '-';
            const phone = b.no_telepon || b.phone || '-';
            const desc = b.deskripsi || b.description || '-';
            const rating = parseFloat(b.rating || 0).toFixed(1);
            const rawFoto = b.foto || b.photo;
            const fotoUrl = rawFoto ? (rawFoto.startsWith('http') ? rawFoto : '/storage/' + rawFoto) : null;
            const jamOperasional = (b.jam_buka && b.jam_tutup) ? `${b.jam_buka.substring(0,5)} - ${b.jam_tutup.substring(0,5)} WIB` : '08:00 - 17:00 WIB';
            const fishTypes = b.jenis_ikan_diterima || b.jenis_ikan || 'Campuran';
            const totalJanji = b.appointments_count || b.total_janji || 0;

            let imageHtml = fotoUrl 
                ? `<img src="${fotoUrl}" class="bs-header-img" onerror="this.style.display='none'">`
                : `<div class="bs-header-gradient" style="background: linear-gradient(to right, #1565C0, #0D47A1);"><i class="fas fa-storefront" style="font-size: 56px; color: rgba(255,255,255,0.2);"></i></div>`;

            let coordHtml = '';
            const lat = b.lokasi_koordinat?.lat || b.latitude || b.lat;
            const lng = b.lokasi_koordinat?.lng || b.longitude || b.lng;
            if(lat && lng) {
                coordHtml = `
                    <div class="bs-section">
                        <div class="bs-section-title">Lokasi Koordinat</div>
                        <div style="padding: 14px; border-radius: 12px; border: 1px solid #E2E8F0; display: flex; gap: 12px; align-items: center;">
                            <div style="width: 40px; height: 40px; border-radius: 50%; background: #E8EAF6; display: flex; justify-content: center; align-items: center; color: #3F51B5;">
                                <i class="fas fa-map-pin"></i>
                            </div>
                            <div style="flex: 1;">
                                <p style="margin: 0; font-size: 13px; font-weight: 700; color: #1E293B;">Latitude: ${lat}</p>
                                <p style="margin: 2px 0 0 0; font-size: 13px; font-weight: 700; color: #1E293B;">Longitude: ${lng}</p>
                            </div>
                            <button onclick="window.open('https://www.google.com/maps/search/?api=1&query=${lat},${lng}', '_blank')" style="border: none; background: #3F51B5; color: white; border-radius: 8px; padding: 8px 12px; cursor: pointer; font-weight: 700; font-size: 12px;">Buka Peta</button>
                        </div>
                    </div>
                `;
            }

            const html = `
                <div id="businessDetailModal-${b.id}" style="position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,0.6);display:flex;align-items:center;justify-content:center;z-index:9999;padding:20px;">
                    <div style="background:#fff;border-radius:24px;width:100%;max-width:500px;max-height:90vh;overflow-y:auto;box-shadow:0 12px 24px rgba(0,0,0,0.15);animation:dpFadeIn 0.3s ease; position:relative;">
                        <button onclick="document.getElementById('businessDetailModal-${b.id}').remove()" style="position:absolute; top:12px; right:12px; width:32px; height:32px; border-radius:50%; background:rgba(0,0,0,0.5); color:white; border:none; display:flex; align-items:center; justify-content:center; cursor:pointer; z-index:10;"><i class="fas fa-times"></i></button>
                        ${imageHtml}
                        <div class="bs-body">
                            <div class="bs-title-row">
                                <h3 class="bs-title">${name}</h3>
                                <div class="bs-badge" style="background: rgba(255, 152, 0, 0.1); color: #FB8C00; border: 1px solid rgba(255, 152, 0, 0.3); display: flex; gap: 4px; align-items: center;">
                                    <i class="fas fa-star"></i> ${rating == '0.0' ? 'Belum ada' : rating}
                                </div>
                            </div>
                            
                            <div class="bs-info-row">
                                <div class="bs-info-icon"><i class="fas fa-map-marker-alt"></i></div>
                                <div class="bs-info-text">
                                    <h5>Alamat</h5>
                                    <p>${address}</p>
                                </div>
                            </div>
                            
                            <div class="bs-section">
                                <div class="bs-section-title">Deskripsi Usaha</div>
                                <p style="margin: 0; font-size: 13.5px; color: #475569; line-height: 1.5;">${desc}</p>
                            </div>

                            <div class="bs-section">
                                <div class="bs-section-title">Informasi Operasional</div>
                                <div class="bs-grid">
                                    <div class="bs-grid-item">
                                        <div class="bs-grid-icon" style="background: rgba(94, 53, 177, 0.1); color: #5E35B1;"><i class="fas fa-clock"></i></div>
                                        <div><div style="font-size: 11px; color: #64748B;">Jam Buka</div><div style="font-size: 13px; font-weight: 700; color: #1E293B;">${jamOperasional}</div></div>
                                    </div>
                                    <div class="bs-grid-item">
                                        <div class="bs-grid-icon" style="background: rgba(230, 81, 0, 0.1); color: #E65100;"><i class="fas fa-clipboard-list"></i></div>
                                        <div><div style="font-size: 11px; color: #64748B;">Total Janji</div><div style="font-size: 13px; font-weight: 700; color: #1E293B;">${totalJanji} janji</div></div>
                                    </div>
                                    <div class="bs-grid-item" style="grid-column: 1 / -1;">
                                        <div class="bs-grid-icon" style="background: rgba(25, 118, 210, 0.1); color: #1565C0;"><i class="fas fa-fish"></i></div>
                                        <div><div style="font-size: 11px; color: #64748B;">Jenis Ikan Diterima</div><div style="font-size: 13px; font-weight: 700; color: #1E293B;">${fishTypes}</div></div>
                                    </div>
                                </div>
                            </div>

                            <div class="bs-section">
                                <div class="bs-section-title">Informasi Kontak</div>
                                <div style="padding: 14px; border-radius: 12px; border: 1px solid #E2E8F0; display: flex; justify-content: space-between; align-items: center;">
                                    <div style="display: flex; gap: 12px; align-items: center;">
                                        <div style="width: 40px; height: 40px; border-radius: 50%; background: #E8F5E9; display: flex; justify-content: center; align-items: center; color: #4CAF50;">
                                            <i class="fas fa-phone-alt"></i>
                                        </div>
                                        <div style="font-size: 14px; font-weight: 700; color: #1E293B;">${phone}</div>
                                    </div>
                                    <button onclick="window.open('https://wa.me/${phone.replace(/[^0-9]/g, '')}?text=Halo', '_blank')" style="border: none; background: transparent; color: #4CAF50; cursor: pointer; font-size: 20px;"><i class="fab fa-whatsapp"></i></button>
                                </div>
                            </div>
                            
                            ${coordHtml}

                            <button onclick="document.getElementById('businessDetailModal-${b.id}').remove()" style="width:100%; padding:14px; margin-top:20px; border-radius:12px; border:none; background:#1565C0; color:white; font-weight:bold; font-size:15px; cursor:pointer;">Tutup</button>
                        </div>
                    </div>
                </div>
            `;
            document.body.insertAdjacentHTML('beforeend', html);
        };

        window.openEditBusinessDetail = async function(id) {
            const b = window._businessesData?.find(x => x.id == id);
            if(!b) return alert('Data tidak ditemukan');

            const name = b.nama_usaha || b.nama || '';
            const address = b.alamat || b.address || '';
            const phone = b.no_telepon || b.phone || '';
            const desc = b.deskripsi || b.description || '';
            
            const lat = b.lokasi_koordinat?.lat || b.latitude || b.lat || '';
            const lng = b.lokasi_koordinat?.lng || b.longitude || b.lng || '';
            
            const jamBuka = b.jam_buka || b.jam_operasional_mulai || '08:00';
            const jamTutup = b.jam_tutup || b.jam_operasional_selesai || '17:00';
            
            const rate = b.rate_harga_per_kg || b.rate_per_kg || b.rate || '';
            const capacity = b.kapasitas_maksimal || b.kapasitas_maximum || '';
            
            // Handle fish type parsing to a comma separated string for the input field
            const fishTypesArray = _extractFishTypes(b.jenis_ikan_diterima || b.jenis_ikan || b.fish_type);
            const fishTypesStr = fishTypesArray.join(', ');

            const html = `
                <div id="editBusinessModal-${id}" style="position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,0.6);display:flex;align-items:center;justify-content:center;z-index:9999;padding:20px;">
                    <div style="background:#F5F7FA;border-radius:24px;width:100%;max-width:600px;max-height:90vh;overflow-y:auto;box-shadow:0 12px 24px rgba(0,0,0,0.15);animation:dpFadeIn 0.3s ease; position:relative;">
                        <div style="padding: 24px;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
                                <h3 class="bs-title" style="margin: 0; font-size: 18px;">Edit Usaha Pengepul</h3>
                                <button onclick="document.getElementById('editBusinessModal-${id}').remove()" style="background: transparent; border: none; font-size: 24px; color: #94A3B8; cursor: pointer;">&times;</button>
                            </div>
                            
                            <form id="editBusinessForm" onsubmit="event.preventDefault(); window.submitEditBusinessDetail(${id});">
                                
                                <!-- 1. Foto Usaha -->
                                <div class="form-section-card">
                                    <div class="form-section-header">
                                        <div class="icon-box" style="background: rgba(25, 118, 210, 0.12); color: #1976D2;"><i class="fas fa-image"></i></div>
                                        <h4 style="color: #0D47A1;">Foto Usaha</h4>
                                    </div>
                                    <div class="form-field-label"><i class="fas fa-camera"></i> Foto Usaha (Opsional)</div>
                                    <input type="file" id="edit_foto" class="form-control" accept="image/*">
                                    <span class="form-text">Biarkan kosong jika tidak ingin mengubah foto.</span>
                                </div>

                                <!-- 2. Informasi Usaha -->
                                <div class="form-section-card">
                                    <div class="form-section-header">
                                        <div class="icon-box" style="background: rgba(21, 101, 192, 0.12); color: #1565C0;"><i class="fas fa-id-badge"></i></div>
                                        <h4 style="color: #0D47A1;">Informasi Usaha</h4>
                                    </div>
                                    <div class="form-group">
                                        <div class="form-field-label"><i class="fas fa-store"></i> Nama Usaha *</div>
                                        <input type="text" id="edit_nama" class="form-control" value="${name}" required placeholder="Contoh: UD Maju Jaya">
                                    </div>
                                    <div class="form-group">
                                        <div class="form-field-label"><i class="fas fa-phone"></i> No. Telepon *</div>
                                        <input type="text" id="edit_phone" class="form-control" value="${phone}" required placeholder="Contoh: 08123456789">
                                    </div>
                                    <div class="form-group">
                                        <div class="form-field-label"><i class="fas fa-map"></i> Alamat Lengkap *</div>
                                        <textarea id="edit_address" class="form-control" required rows="2" placeholder="Jl. Contoh No. 1">${address}</textarea>
                                    </div>
                                    <div class="form-field-label"><i class="fas fa-clock"></i> Jam Operasional *</div>
                                    <div class="form-row">
                                        <div class="form-group">
                                            <input type="time" id="edit_open" class="form-control" value="${jamBuka}" required>
                                        </div>
                                        <div style="display:flex; align-items:center; font-weight:bold; color:#64748B;">-</div>
                                        <div class="form-group">
                                            <input type="time" id="edit_close" class="form-control" value="${jamTutup}" required>
                                        </div>
                                    </div>
                                </div>

                                <!-- 3. Harga Bertingkat -->
                                <div class="form-section-card">
                                    <div class="form-section-header">
                                        <div class="icon-box" style="background: rgba(106, 27, 154, 0.12); color: #6A1B9A;"><i class="fas fa-layer-group"></i></div>
                                        <h4 style="color: #0D47A1;">Jenis Ikan Diterima & Harga</h4>
                                    </div>
                                    
                                    <div id="pricing-rows-edit-container"></div>
                                    <button type="button" onclick="window.addPricingRow('pricing-rows-edit-container')" style="width:100%; padding:12px; border-radius:10px; border:1px solid #6A1B9A; color:#6A1B9A; background:transparent; font-weight:700; cursor:pointer; margin-bottom:4px;">
                                        <i class="fas fa-plus"></i> Tambah Jenis Ikan
                                    </button>
                                </div>

                                <!-- 4. Lokasi Usaha -->
                                <div class="form-section-card">
                                    <div class="form-section-header">
                                        <div class="icon-box" style="background: rgba(230, 81, 0, 0.12); color: #E65100;"><i class="fas fa-map-marker-alt"></i></div>
                                        <h4 style="color: #0D47A1;">Lokasi Usaha</h4>
                                    </div>
                                    
                                    <div style="background: #FFF3E0; padding: 10px; border-radius: 10px; display: flex; align-items: start; gap: 8px; margin-bottom: 12px;">
                                        <i class="fas fa-info-circle" style="color: #F57C00; margin-top: 2px;"></i>
                                        <span style="font-size: 11px; color: #E65100; line-height: 1.4;">Koordinat akurat memudahkan petani menemukan lokasi usaha.</span>
                                    </div>

                                    <button type="button" onclick="window.getLocationEdit()" style="width:100%; padding:10px; border-radius:10px; border:1px solid #E65100; color:#E65100; background:transparent; font-weight:700; cursor:pointer; margin-bottom:12px; display:flex; align-items:center; justify-content:center; gap:8px;">
                                        <i class="fas fa-crosshairs"></i> Deteksi Lokasi GPS
                                    </button>

                                    <div class="form-row">
                                        <div class="form-group">
                                            <div class="form-field-label"><i class="fas fa-crosshairs"></i> Latitude *</div>
                                            <input type="number" step="any" id="edit_lat" class="form-control" value="${lat}" required placeholder="-7.xxxx">
                                        </div>
                                        <div class="form-group">
                                            <div class="form-field-label"><i class="fas fa-compass"></i> Longitude *</div>
                                            <input type="number" step="any" id="edit_lng" class="form-control" value="${lng}" required placeholder="110.xxxx">
                                        </div>
                                    </div>
                                </div>

                                <!-- 5. Deskripsi Usaha -->
                                <div class="form-section-card">
                                    <div class="form-section-header">
                                        <div class="icon-box" style="background: rgba(25, 118, 210, 0.12); color: #1976D2;"><i class="fas fa-file-alt"></i></div>
                                        <h4 style="color: #0D47A1;">Deskripsi Usaha</h4>
                                    </div>
                                    <div class="form-group">
                                        <div class="form-field-label"><i class="fas fa-align-left"></i> Deskripsi Singkat *</div>
                                        <textarea id="edit_desc" class="form-control" rows="3" required placeholder="Ceritakan usaha Anda...">${desc}</textarea>
                                    </div>
                                </div>

                                <button type="submit" class="btn-submit" id="btnSubmitEdit">
                                    <i class="fas fa-save"></i> Simpan Perubahan Usaha
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            `;
            document.body.insertAdjacentHTML('beforeend', html);
            
            // Populasikan pricing yang ada
            if (b.pricings && b.pricings.length > 0) {
                b.pricings.forEach(p => window.addPricingRow('pricing-rows-edit-container', p.jenis_ikan, p.harga_per_kg, p.ukuran, p.keterangan, p.id));
            } else {
                window.addPricingRow('pricing-rows-edit-container', '', rate, 'sedang', '', '');
            }
        };

        window.addPricingRow = function(containerId, jenis = '', harga = '', ukuran = 'sedang', ket = '', pricingId = '') {
            const container = document.getElementById(containerId);
            if(!container) return;
            const idx = Date.now() + Math.floor(Math.random() * 1000);
            const div = document.createElement('div');
            div.className = 'pricing-row';
            div.id = 'prow_' + idx;
            div.style = 'border: 1px solid #E2E8F0; border-radius: 12px; padding: 12px; margin-bottom: 12px; background: white; box-shadow: 0 2px 4px rgba(0,0,0,0.02);';
            div.innerHTML = `
                <input type="hidden" name="prow_id[]" value="${pricingId}">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
                    <strong style="font-size:13px; color:#1E293B;"><i class="fas fa-tag"></i> Data Harga Ikan</strong>
                    <button type="button" onclick="document.getElementById('prow_${idx}').remove()" style="color:#F44336; background:transparent; border:none; cursor:pointer; font-size:14px;"><i class="fas fa-trash"></i></button>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Jenis Ikan *</label>
                        <input type="text" name="prow_jenis[]" class="form-control" value="${jenis}" required placeholder="Misal: Nila">
                    </div>
                    <div class="form-group">
                        <label>Harga/Kg (Rp) *</label>
                        <input type="number" name="prow_harga[]" class="form-control" value="${harga}" required placeholder="Misal: 30000">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Ukuran</label>
                        <select name="prow_ukuran[]" class="form-control">
                            <option value="kecil" ${ukuran==='kecil'?'selected':''}>Kecil</option>
                            <option value="sedang" ${ukuran==='sedang'?'selected':''}>Sedang</option>
                            <option value="besar" ${ukuran==='besar'?'selected':''}>Besar</option>
                            <option value="jumbo" ${ukuran==='jumbo'?'selected':''}>Jumbo</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Keterangan</label>
                        <input type="text" name="prow_ket[]" class="form-control" value="${ket}" placeholder="Opsional...">
                    </div>
                </div>
            `;
            container.appendChild(div);
        };

        function _extractFishTypes(raw) {
            if (Array.isArray(raw)) return raw.map(e => (e.name || e.nama || e).toString().trim()).filter(e => e);
            if (typeof raw === 'string') {
                const text = raw.trim();
                if (text.startsWith('[') && text.endsWith(']')) {
                    try {
                        const decoded = JSON.parse(text);
                        if (Array.isArray(decoded)) return decoded.map(e => (e.name || e.nama || e).toString().trim()).filter(e => e);
                    } catch(e) {}
                }
                return text.split(',').map(e => e.trim()).filter(e => e);
            }
            return [];
        }

        window.confirmDeleteBusiness = function(id) {
            Swal.fire({
                title: 'Hapus Usaha?',
                text: "Data usaha pengepul beserta riwayatnya akan dihapus permanen dan tidak dapat dikembalikan.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#94A3B8',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                backdrop: `rgba(0,0,0,0.5)`
            }).then(async (result) => {
                if (result.isConfirmed) {
                    try {
                        const res = await window.authenticatedFetch('/api/collectors/' + id, {
                            method: 'DELETE'
                        });

                        if (res && res.ok) {
                            Toast.fire({ icon: 'success', title: 'Usaha berhasil dihapus!' });
                            fetchData(); // reload dashboard data
                        } else {
                            const err = res ? await res.json() : { message: 'Gagal mengautentikasi sesi (CSRF Token).' };
                            console.error("Server error:", err);
                            let detail = '';
                            if (err.errors) detail = typeof err.errors === 'string' ? err.errors : JSON.stringify(err.errors);
                            else if (err.error) detail = err.error;
                            showMessage('Gagal Dihapus', (err.message || 'Terjadi kesalahan') + (detail ? '\\nDetail: ' + detail : ''), 'error');
                        }
                    } catch(e) {
                        console.error(e);
                        showMessage('Gagal Dihapus', 'Terjadi kesalahan koneksi jaringan.', 'error');
                    }
                }
            });
        };

        window.submitEditBusinessDetail = async function(id) {
            const btn = document.getElementById('btnSubmitEdit');
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';
            btn.disabled = true;

            try {
                const formData = new FormData();
                formData.append('_method', 'PUT'); // Laravel requirement for FormData PUT
                
                // Matches "update" validation rules in CollectorController
                formData.append('nama_usaha', document.getElementById('edit_nama').value);
                formData.append('no_telepon', document.getElementById('edit_phone').value);
                formData.append('alamat', document.getElementById('edit_address').value);
                formData.append('deskripsi', document.getElementById('edit_desc').value);
                
                const openTime = document.getElementById('edit_open').value;
                const closeTime = document.getElementById('edit_close').value;
                formData.append('jam_operasional', `${openTime} - ${closeTime}`);
                
                formData.append('lokasi_koordinat[lat]', document.getElementById('edit_lat').value);
                formData.append('lokasi_koordinat[lng]', document.getElementById('edit_lng').value);

                const fileInput = document.getElementById('edit_foto');
                if (fileInput.files.length > 0) {
                    formData.append('foto', fileInput.files[0]);
                }
                
                const p_id = document.getElementById('editBusinessForm').querySelectorAll('input[name="prow_id[]"]');
                const p_jenis = document.getElementById('editBusinessForm').querySelectorAll('input[name="prow_jenis[]"]');
                const p_harga = document.getElementById('editBusinessForm').querySelectorAll('input[name="prow_harga[]"]');
                const p_ukuran = document.getElementById('editBusinessForm').querySelectorAll('select[name="prow_ukuran[]"]');
                const p_ket = document.getElementById('editBusinessForm').querySelectorAll('input[name="prow_ket[]"]');

                const fishTypesSet = new Set();
                let hasPricing = false;
                p_jenis.forEach((el, idx) => {
                    const jenis = el.value.trim();
                    if (jenis) {
                        hasPricing = true;
                        fishTypesSet.add(jenis);
                        if (p_id[idx] && p_id[idx].value) {
                            formData.append('pricings['+idx+'][id]', p_id[idx].value);
                        }
                        formData.append('pricings['+idx+'][jenis_ikan]', jenis);
                        formData.append('pricings['+idx+'][harga_per_kg]', p_harga[idx].value);
                        formData.append('pricings['+idx+'][ukuran]', p_ukuran[idx].value);
                        formData.append('pricings['+idx+'][keterangan]', p_ket[idx].value);
                    }
                });

                if(!hasPricing) {
                    alert('Harap isi minimal satu jenis ikan yang diterima beserta harganya.');
                    btn.innerHTML = '<i class="fas fa-save"></i> Simpan Perubahan';
                    btn.disabled = false;
                    return;
                }

                Array.from(fishTypesSet).forEach((f, i) => {
                    formData.append('jenis_ikan_diterima['+i+']', f);
                });
                
                // update method uses rate_per_kg and kapasitas_maximum
                formData.append('rate_per_kg', p_harga.length > 0 ? p_harga[0].value : 0);
                formData.append('kapasitas_maximum', 9999); 

                const res = await window.authenticatedFetch('/api/collectors/' + id, {
                    method: 'POST', // must use POST with _method=PUT for FormData
                    body: formData // DO NOT stringify or set Content-Type
                });

                if (res && res.ok) {
                    alert('Data usaha berhasil diperbarui!');
                    const modal = document.getElementById('editBusinessModal-' + id);
                    if (modal) modal.remove();
                    fetchData(); // reload dashboard data
                } else {
                    const err = res ? await res.json() : { message: 'Gagal mengautentikasi sesi (CSRF Token).' };
                    console.error("Server error:", err);
                    let detail = '';
                    if (err.errors) detail = typeof err.errors === 'string' ? err.errors : JSON.stringify(err.errors);
                    else if (err.error) detail = err.error;
                    alert('Gagal menyimpan: ' + (err.message || 'Kesalahan validasi') + (detail ? '\\nDetail: ' + detail : ''));
                }
            } catch(e) {
                console.error(e);
                alert('Terjadi kesalahan koneksi.');
            } finally {
                btn.innerHTML = '<i class="fas fa-save"></i> Simpan Perubahan';
                btn.disabled = false;
            }
        };

        window.openAddBusinessDetail = async function() {
            const html = `
                <div id="addBusinessModal" style="position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,0.6);display:flex;align-items:center;justify-content:center;z-index:9999;padding:20px;">
                    <div style="background:#F5F7FA;border-radius:24px;width:100%;max-width:600px;max-height:90vh;overflow-y:auto;box-shadow:0 12px 24px rgba(0,0,0,0.15);animation:dpFadeIn 0.3s ease; position:relative;">
                        <div style="padding: 24px;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
                                <h3 class="bs-title" style="margin: 0; font-size: 18px;">Daftarkan Usaha Pengepul</h3>
                                <button onclick="document.getElementById('addBusinessModal').remove()" style="background: transparent; border: none; font-size: 24px; color: #94A3B8; cursor: pointer;">&times;</button>
                            </div>
                            
                            <form id="addBusinessForm" onsubmit="event.preventDefault(); window.submitAddBusinessDetail();">
                                
                                <!-- 1. Foto Usaha -->
                                <div class="form-section-card">
                                    <div class="form-section-header">
                                        <div class="icon-box" style="background: rgba(25, 118, 210, 0.12); color: #1976D2;"><i class="fas fa-image"></i></div>
                                        <h4 style="color: #0D47A1;">Foto Usaha</h4>
                                    </div>
                                    <div class="form-field-label"><i class="fas fa-camera"></i> Foto Usaha * (Wajib)</div>
                                    <input type="file" id="add_foto" class="form-control" accept="image/*" required>
                                </div>

                                <!-- 2. Informasi Usaha -->
                                <div class="form-section-card">
                                    <div class="form-section-header">
                                        <div class="icon-box" style="background: rgba(21, 101, 192, 0.12); color: #1565C0;"><i class="fas fa-id-badge"></i></div>
                                        <h4 style="color: #0D47A1;">Informasi Usaha</h4>
                                    </div>
                                    <div class="form-group">
                                        <div class="form-field-label"><i class="fas fa-store"></i> Nama Usaha *</div>
                                        <input type="text" id="add_nama" class="form-control" required placeholder="Contoh: UD Maju Jaya">
                                    </div>
                                    <div class="form-group">
                                        <div class="form-field-label"><i class="fas fa-phone"></i> No. Telepon *</div>
                                        <input type="text" id="add_phone" class="form-control" required placeholder="Contoh: 08123456789">
                                    </div>
                                    <div class="form-group">
                                        <div class="form-field-label"><i class="fas fa-map"></i> Alamat Lengkap *</div>
                                        <textarea id="add_address" class="form-control" required rows="2" placeholder="Jl. Contoh No. 1"></textarea>
                                    </div>
                                    <div class="form-field-label"><i class="fas fa-clock"></i> Jam Operasional *</div>
                                    <div class="form-row">
                                        <div class="form-group">
                                            <input type="time" id="add_open" class="form-control" value="08:00" required>
                                        </div>
                                        <div style="display:flex; align-items:center; font-weight:bold; color:#64748B;">-</div>
                                        <div class="form-group">
                                            <input type="time" id="add_close" class="form-control" value="17:00" required>
                                        </div>
                                    </div>
                                </div>

                                <!-- 3. Harga Bertingkat -->
                                <div class="form-section-card">
                                    <div class="form-section-header">
                                        <div class="icon-box" style="background: rgba(106, 27, 154, 0.12); color: #6A1B9A;"><i class="fas fa-layer-group"></i></div>
                                        <h4 style="color: #0D47A1;">Jenis Ikan Diterima & Harga</h4>
                                    </div>
                                    
                                    <div id="pricing-rows-add-container"></div>
                                    <button type="button" onclick="window.addPricingRow('pricing-rows-add-container')" style="width:100%; padding:12px; border-radius:10px; border:1px solid #6A1B9A; color:#6A1B9A; background:transparent; font-weight:700; cursor:pointer; margin-bottom:4px;">
                                        <i class="fas fa-plus"></i> Tambah Jenis Ikan
                                    </button>
                                </div>

                                <!-- 4. Lokasi Usaha -->
                                <div class="form-section-card">
                                    <div class="form-section-header">
                                        <div class="icon-box" style="background: rgba(230, 81, 0, 0.12); color: #E65100;"><i class="fas fa-map-marker-alt"></i></div>
                                        <h4 style="color: #0D47A1;">Lokasi Usaha</h4>
                                    </div>
                                    
                                    <div style="background: #FFF3E0; padding: 10px; border-radius: 10px; display: flex; align-items: start; gap: 8px; margin-bottom: 12px;">
                                        <i class="fas fa-info-circle" style="color: #F57C00; margin-top: 2px;"></i>
                                        <span style="font-size: 11px; color: #E65100; line-height: 1.4;">Koordinat akurat memudahkan petani menemukan lokasi usaha.</span>
                                    </div>

                                    <button type="button" onclick="window.getLocationAdd()" style="width:100%; padding:10px; border-radius:10px; border:1px solid #E65100; color:#E65100; background:transparent; font-weight:700; cursor:pointer; margin-bottom:12px; display:flex; align-items:center; justify-content:center; gap:8px;">
                                        <i class="fas fa-crosshairs"></i> Deteksi Lokasi GPS
                                    </button>

                                    <div class="form-row">
                                        <div class="form-group">
                                            <div class="form-field-label"><i class="fas fa-crosshairs"></i> Latitude *</div>
                                            <input type="number" step="any" id="add_lat" class="form-control" required placeholder="-7.xxxx">
                                        </div>
                                        <div class="form-group">
                                            <div class="form-field-label"><i class="fas fa-compass"></i> Longitude *</div>
                                            <input type="number" step="any" id="add_lng" class="form-control" required placeholder="110.xxxx">
                                        </div>
                                    </div>
                                </div>

                                <!-- 5. Deskripsi Usaha -->
                                <div class="form-section-card">
                                    <div class="form-section-header">
                                        <div class="icon-box" style="background: rgba(25, 118, 210, 0.12); color: #1976D2;"><i class="fas fa-file-alt"></i></div>
                                        <h4 style="color: #0D47A1;">Deskripsi Usaha</h4>
                                    </div>
                                    <div class="form-group">
                                        <div class="form-field-label"><i class="fas fa-align-left"></i> Deskripsi Singkat *</div>
                                        <textarea id="add_desc" class="form-control" rows="3" required placeholder="Ceritakan usaha Anda..."></textarea>
                                    </div>
                                </div>

                                <button type="submit" class="btn-submit" id="btnSubmitAdd">
                                    <i class="fas fa-save"></i> Daftarkan Usaha Pengepul
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            `;
            document.body.insertAdjacentHTML('beforeend', html);
            // Tambah satu row kosong default
            window.addPricingRow('pricing-rows-add-container');
        };

        window.getLocationAdd = function() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition((pos) => {
                    document.getElementById('add_lat').value = pos.coords.latitude.toFixed(6);
                    document.getElementById('add_lng').value = pos.coords.longitude.toFixed(6);
                    alert('Lokasi berhasil diambil!');
                }, (err) => {
                    alert('Gagal mengambil lokasi. Pastikan izin lokasi aktif.');
                });
            } else {
                alert('Browser Anda tidak mendukung Geolokasi.');
            }
        };

        window.getLocationEdit = function() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition((pos) => {
                    document.getElementById('edit_lat').value = pos.coords.latitude.toFixed(6);
                    document.getElementById('edit_lng').value = pos.coords.longitude.toFixed(6);
                    alert('Lokasi berhasil diperbarui!');
                }, (err) => {
                    alert('Gagal mengambil lokasi. Pastikan izin lokasi aktif.');
                });
            } else {
                alert('Browser Anda tidak mendukung Geolokasi.');
            }
        };

        window.submitAddBusinessDetail = async function() {
            const btn = document.getElementById('btnSubmitAdd');
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';
            btn.disabled = true;

            try {
                const formData = new FormData();
                formData.append('nama', document.getElementById('add_nama').value);
                formData.append('no_telepon', document.getElementById('add_phone').value);
                formData.append('alamat', document.getElementById('add_address').value);
                formData.append('deskripsi', document.getElementById('add_desc').value);
                
                formData.append('jam_operasional_mulai', document.getElementById('add_open').value);
                formData.append('jam_operasional_selesai', document.getElementById('add_close').value);
                
                formData.append('lokasi_koordinat[lat]', document.getElementById('add_lat').value);
                formData.append('lokasi_koordinat[lng]', document.getElementById('add_lng').value);

                const fileInput = document.getElementById('add_foto');
                if (fileInput.files.length > 0) {
                    formData.append('foto', fileInput.files[0]);
                }
                
                const p_jenis = document.getElementById('addBusinessForm').querySelectorAll('input[name="prow_jenis[]"]');
                const p_harga = document.getElementById('addBusinessForm').querySelectorAll('input[name="prow_harga[]"]');
                const p_ukuran = document.getElementById('addBusinessForm').querySelectorAll('select[name="prow_ukuran[]"]');
                const p_ket = document.getElementById('addBusinessForm').querySelectorAll('input[name="prow_ket[]"]');

                const fishTypesSet = new Set();
                let hasPricing = false;
                p_jenis.forEach((el, idx) => {
                    const jenis = el.value.trim();
                    if (jenis) {
                        hasPricing = true;
                        fishTypesSet.add(jenis);
                        formData.append('pricings['+idx+'][jenis_ikan]', jenis);
                        formData.append('pricings['+idx+'][harga_per_kg]', p_harga[idx].value);
                        formData.append('pricings['+idx+'][ukuran]', p_ukuran[idx].value);
                        formData.append('pricings['+idx+'][keterangan]', p_ket[idx].value);
                    }
                });

                if(!hasPricing) {
                    alert('Harap isi minimal satu jenis ikan yang diterima beserta harganya.');
                    btn.innerHTML = '<i class="fas fa-save"></i> Daftarkan Usaha';
                    btn.disabled = false;
                    return;
                }

                Array.from(fishTypesSet).forEach((f, i) => {
                    formData.append('jenis_ikan_diterima['+i+']', f);
                });
                // Fallback untuk rate & capacity
                formData.append('rate_harga_per_kg', p_harga.length > 0 ? p_harga[0].value : 0);
                formData.append('kapasitas_maksimal', 9999);

                const res = await window.authenticatedFetch('/api/collectors', {
                    method: 'POST',
                    body: formData // DO NOT stringify or set Content-Type
                });

                if (res && res.ok) {
                    alert('Usaha Pengepul berhasil didaftarkan!');
                    const modal = document.getElementById('addBusinessModal');
                    if (modal) modal.remove();
                    fetchData(); // reload dashboard data
                } else {
                    const err = res ? await res.json() : { message: 'Gagal mengautentikasi sesi (CSRF Token).' };
                    console.error("Server error:", err);
                    let detail = '';
                    if (err.errors) detail = typeof err.errors === 'string' ? err.errors : JSON.stringify(err.errors);
                    else if (err.error) detail = err.error;
                    alert('Gagal mendaftar: ' + (err.message || 'Kesalahan validasi') + (detail ? '\\nDetail: ' + detail : ''));
                }
            } catch(e) {
                console.error(e);
                alert('Terjadi kesalahan koneksi.');
            } finally {
                btn.innerHTML = '<i class="fas fa-save"></i> Daftarkan Usaha';
                btn.disabled = false;
            }
        };

        fetchData();
    });
    </script>
</body>
</html>
