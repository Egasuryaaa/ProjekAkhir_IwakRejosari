<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard Petani Tambak - IwakMart</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://api.mapbox.com/mapbox-gl-js/v2.15.0/mapbox-gl.css" rel="stylesheet">
    <script src="https://api.mapbox.com/mapbox-gl-js/v2.15.0/mapbox-gl.js"></script>
    <style>
        * { box-sizing: border-box; font-family: 'Inter', sans-serif; -webkit-tap-highlight-color: transparent; }
        body { background-color: #F7F9FC; margin: 0; padding-bottom: 70px; color: #333; }
        
        /* App Bar */
        .app-bar {
            background: linear-gradient(135deg, #1B5E20, #388E3C);
            color: white; padding: 16px 20px;
            display: flex; align-items: center; justify-content: space-between;
            box-shadow: 0 4px 12px rgba(27, 94, 32, 0.15);
            position: sticky; top: 0; z-index: 100;
        }
        .app-bar-title { font-size: 18px; font-weight: 700; letter-spacing: 0.2px; }
        .back-btn { color: white; text-decoration: none; font-size: 20px; }

        .container { padding: 16px; max-width: 800px; margin: 0 auto; }

        /* Profile Card */
        .profile-card {
            background: linear-gradient(135deg, #1B5E20, #2E7D32, #388E3C);
            border-radius: 24px; padding: 20px; color: white;
            box-shadow: 0 8px 20px rgba(27, 94, 32, 0.3);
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
            background: white; color: #1B5E20; font-size: 10.5px; font-weight: 800;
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
        .stat-icon.blue { background: rgba(46, 125, 50, 0.1); color: #2E7D32; }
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
            background: rgba(46, 125, 50, 0.08); color: #2E7D32;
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
            box-shadow: 0 4px 10px rgba(46, 125, 50, 0.05); border: 1px solid rgba(46, 125, 50, 0.1);
        }
        .appt-header { display: flex; gap: 12px; margin-bottom: 14px; }
        .appt-icon {
            width: 44px; height: 44px; border-radius: 12px;
            background: linear-gradient(135deg, #E8F5E9, #C8E6C9); color: #2E7D32;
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
        .filter-chip.active { background: #2E7D32; color: white; border-color: #2E7D32; }

        /* Action Buttons */
        .appt-actions { margin-top: 14px; padding-top: 14px; border-top: 1px solid #F1F5F9; display: flex; flex-direction: column; gap: 8px; }
        .row-btns { display: flex; gap: 8px; }
        .btn-outline {
            flex: 1; padding: 10px; border-radius: 10px; background: transparent; font-size: 12px; font-weight: 700;
            display: flex; align-items: center; justify-content: center; gap: 6px; cursor: pointer;
        }
        .btn-wa { border: 1.2px solid #2E7D32; color: #2E7D32; }
        .btn-loc { border: 1.2px solid #2E7D32; color: #2E7D32; }
        .btn-reject { border: 1.2px solid #F44336; color: #F44336; }
        
        .btn-fill {
            flex: 1; padding: 10px; border-radius: 10px; color: white; font-size: 12px; font-weight: 700;
            display: flex; align-items: center; justify-content: center; gap: 6px; cursor: pointer; border: none;
        }
        .btn-accept { background: #2E7D32; }
        .btn-complete { background: #2E7D32; }

        /* Empty State */
        .empty-state { text-align: center; padding: 40px 20px; }
        .empty-icon {
            width: 80px; height: 80px; border-radius: 50%; background: #E3F2FD; color: #388E3C;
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
            height: 3px; width: 0; background: #2E7D32; border-radius: 99px;
            transition: 0.22s ease-in-out; margin-top: 3px;
        }
        
        .nav-item.active { background: rgba(46, 125, 50, 0.1); }
        .nav-item.active .nav-icon { color: #2E7D32; }
        .nav-item.active span { color: #2E7D32; font-weight: 700; }
        .nav-item.active .nav-indicator { width: 22px; }
        
        .tab-content { display: none; }
        .tab-content.active { display: block; animation: fadeIn 0.3s ease; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

        /* Modal Style */
        .modal-overlay {
            position: fixed; top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.6); display: none;
            z-index: 9999; align-items: center; justify-content: center; padding: 20px;
        }
        .modal-overlay.active { display: flex; }
        .modal-content {
            background: #fff; width: 100%; max-width: 600px; max-height: 90vh; overflow-y: auto;
            border-radius: 24px; padding: 0; position: relative;
            box-shadow: 0 12px 24px rgba(0,0,0,0.15); animation: dpFadeIn 0.3s ease;
        }
        @keyframes dpFadeIn { from { opacity: 0; transform: scale(0.95); } to { opacity: 1; transform: scale(1); } }
        .modal-header { display: flex; justify-content: space-between; align-items: center; padding: 20px 24px; border-bottom: 1px solid #E2E8F0; }
        .modal-header h3 { margin: 0; font-size: 18px; font-weight: 800; color: #1E293B; }
        .modal-close { background: rgba(0,0,0,0.05); border: none; width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #64748B; cursor: pointer; transition: 0.2s; }
        .modal-close:hover { background: rgba(0,0,0,0.1); color: #1E293B; }
        .modal-body { padding: 24px; }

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
            background: white; border-radius: 16px;
            box-shadow: 0 4px 12px rgba(96,125,139,0.08);
            border: 1px solid rgba(226, 232, 240, 0.4);
            display: flex; align-items: center;
        }
        .search-container input {
            width: 100%; padding: 14px 16px 14px 44px; border-radius: 16px;
            border: none; background: transparent; font-size: 14px; outline: none;
            color: #1E293B;
        }
        .search-container input::placeholder { color: #94A3B8; font-size: 13.5px; }
        .search-container i { 
            position: absolute; left: 16px; top: 50%; transform: translateY(-50%); 
            color: #94A3B8; font-size: 16px; 
        }
    </style>
</head>
<body>
    <div class="app-bar">
        <a href="/fishmarket" class="back-btn"><i class="fas fa-arrow-left"></i></a>
        <div class="app-bar-title" id="app-bar-title">Dashboard Petani Tambak</div>
        <div style="width: 20px;"></div>
    </div>

    <div class="container">
        <!-- Top Navigation Tabs (Flutter Style) -->
        <div class="top-nav-tabs">
            <div class="nav-item active" data-target="dashboard" data-title="Dashboard Petani Tambak">
                <i class="fas fa-dashboard nav-icon"></i>
                <span>Dashboard</span>
                <div class="nav-indicator"></div>
            </div>

            <div class="nav-item" data-target="appointments" data-title="Janji Temu">
                <i class="fas fa-calendar-alt nav-icon"></i>
                <span>Janji</span>
                <div class="nav-indicator"></div>
            </div>
            <div class="nav-item" data-target="business" data-title="Tambak Saya">
                <i class="fas fa-water nav-icon"></i>
                <span>Tambak</span>
                <div class="nav-indicator"></div>
            </div>
            <div class="nav-item" data-target="collectors" data-title="Cari Pengepul">
                <i class="fas fa-search nav-icon"></i>
                <span>Cari</span>
                <div class="nav-indicator"></div>
            </div>
            <div class="nav-item" data-target="nearest" data-title="Pengepul Terdekat">
                <i class="fas fa-location-arrow nav-icon"></i>
                <span>Terdekat</span>
                <div class="nav-indicator"></div>
            </div>
            <div class="nav-item" data-target="wallet" data-title="Dompet Petani">
                <i class="fas fa-wallet nav-icon"></i>
                <span>Dompet</span>
                <div class="nav-indicator"></div>
            </div>
        </div>

        <!-- TAB: DASHBOARD -->
        <div id="tab-dashboard" class="tab-content active">
            <div class="profile-card">
                <div class="profile-icon"><i class="fas fa-water"></i></div>
                <div class="profile-info">
                    <h2 id="prof-name">Memuat...</h2>
                    <p id="prof-email">-</p>
                    <div class="badge-active">Petani Aktif</div>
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

            <h3 class="section-title">Informasi Tambak Saya</h3>
            <div id="dashboard-business-area">
                <div class="warning-card">
                    <div class="warning-title"><i class="fas fa-exclamation-triangle"></i> Tambak Saya Belum Terdaftar</div>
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

        <!-- TAB: CARI PENGEPUL -->
        <div id="tab-collectors" class="tab-content">
            <div class="search-container">
                <i class="fas fa-search"></i>
                <input type="text" id="search-collector" placeholder="Cari nama atau lokasi pengepul...">
            </div>
            <h3 style="margin: 0 0 16px 0; font-size: 18px; font-weight: 800; color: #1E293B;">Semua Pengepul</h3>
            <div id="all-collectors-area"></div>
        </div>

        <!-- TAB: TERDEKAT -->
        <div id="tab-nearest" class="tab-content">
            <!-- Radar Card -->
            <div style="background: white; border-radius: 16px; padding: 16px; margin-bottom: 16px; border: 1px solid #E3F2FD; box-shadow: 0 4px 12px rgba(0,0,0,0.04);">
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
                    <div style="background: rgba(21,101,192,0.1); width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center;"><i class="fas fa-broadcast-tower" style="font-size: 20px; color: #1565C0;"></i></div>
                    <div style="flex:1;">
                        <div style="font-weight: 800; font-size: 15px; color: #1A1A2E;">Radar Pengepul</div>
                        <div id="nearest-location-status" style="font-size: 11.5px; color: #F57C00; font-weight: 600; margin-top: 4px;"><i class="fas fa-exclamation-circle" style="font-size: 12px;"></i> Lokasi belum aktif</div>
                    </div>
                    <button id="btn-detect-location" onclick="window.detectNearestLocation()" style="background: #1565C0; color: white; border: none; border-radius: 10px; padding: 9px 14px; font-size: 12.5px; font-weight: 700; cursor: pointer; display: flex; align-items: center; gap: 6px;"><i class="fas fa-sync-alt"></i> Perbarui</button>
                </div>
                
                <hr style="border:0; border-top:1px solid #E3F2FD; margin:12px 0;">
                
                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <div style="background: rgba(96,125,139,0.08); padding: 8px; border-radius: 8px;">
                            <i class="fas fa-street-view" style="font-size: 16px; color: #455A64;"></i>
                        </div>
                        <div>
                            <div style="font-size: 13px; font-weight: 700; color: #263238;">Jarak Maksimal</div>
                            <div style="font-size: 11.5px; color: #78909C;">Radius pencarian dari lokasi Anda</div>
                        </div>
                    </div>
                    
                    <select id="nearest-radius-slider" onchange="window.updateRadius()" style="appearance: none; padding: 8px 32px 8px 12px; background: white url('data:image/svg+xml;charset=US-ASCII,%3Csvg%20width%3D%2212%22%20height%3D%228%22%20viewBox%3D%220%200%2012%208%22%20fill%3D%22none%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%3E%3Cpath%20d%3D%22M1%201.5L6%206.5L11%201.5%22%20stroke%3D%22%231565C0%22%20stroke-width%3D%222%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%2F%3E%3C%2Fsvg%3E') no-repeat right 12px center; border: 1px solid rgba(21,101,192,0.3); border-radius: 10px; font-size: 13px; font-weight: 700; color: #1565C0; cursor: pointer; outline: none;">
                        <option value="10">10 km</option>
                        <option value="25">25 km</option>
                        <option value="50">50 km</option>
                        <option value="75">75 km</option>
                        <option value="100" selected>100 km</option>
                    </select>
                </div>
            </div>

            <div style="position: relative;">
                <div id="map-container" style="height: 350px; width: 100%; border-radius: 16px; margin-bottom: 16px; border: 1px solid #E2E8F0; z-index: 1;"></div>
                <div id="route-estimation" style="display: none; position: absolute; top: 10px; left: 10px; background: white; padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 700; color: #1565C0; box-shadow: 0 2px 6px rgba(0,0,0,0.2); z-index: 2;"></div>
                <button id="btn-recenter" onclick="window.recenterMapOnUser()" style="display: none; position: absolute; bottom: 30px; left: 50%; transform: translateX(-50%); background: #1565C0; color: white; border: none; padding: 10px 18px; border-radius: 30px; font-weight: 700; font-size: 13px; box-shadow: 0 4px 10px rgba(0,0,0,0.25); z-index: 2; cursor: pointer; align-items: center; gap: 8px;">
                    <i class="fas fa-crosshairs"></i> Fokuskan
                </button>
            </div>

            <div class="search-container" style="margin-bottom: 16px;">
                <i class="fas fa-search"></i>
                <input type="text" id="search-nearest" placeholder="Cari nama pengepul, alamat, kontak..." onkeyup="renderNearestCollectors()">
            </div>
            
            <h3 style="margin: 0 0 16px 0; font-size: 18px; font-weight: 800; color: #1E293B;">Pengepul Terdekat</h3>
            <div id="nearest-collectors-area"></div>
        </div>

        <!-- TAB: TAMBAK SAYA -->
        <div id="tab-business" class="tab-content">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 16px;">
                <div class="search-container" style="flex:1; margin-bottom:0; margin-right:12px;">
                    <i class="fas fa-search"></i>
                    <input type="text" id="search-business" placeholder="Cari nama tambak, alamat...">
                </div>
                <button onclick="window.showFishFarmModal()" style="background:#2E7D32; color:white; border:none; padding:12px 16px; border-radius:12px; font-weight:700; cursor:pointer; white-space:nowrap; display:flex; align-items:center; gap:8px; box-shadow: 0 4px 6px rgba(46,125,50,0.2);">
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

    <!-- Detail Modal -->
    <div class="modal-overlay" id="detail-modal" onclick="closeModal(event)">
        <div class="modal-content" onclick="event.stopPropagation()">
            <div class="modal-header">
                <h3>Detail Pengepul</h3>
                <button class="modal-close" onclick="closeModal()"><i class="fas fa-times"></i></button>
            </div>
            <div id="modal-body" class="modal-body"></div>
        </div>
    </div>

    <!-- Fish Farm Modal -->
    <div class="modal-overlay" id="fish-farm-modal" onclick="closeFishFarmModal(event)">
        <div class="modal-content" onclick="event.stopPropagation()">
            <div class="modal-header">
                <h3 id="fish-farm-modal-title">Tambah Tambak</h3>
                <button class="modal-close" onclick="closeFishFarmModal()"><i class="fas fa-times"></i></button>
            </div>
            <div id="fish-farm-modal-body" class="modal-body">
                <form id="fish-farm-form" onsubmit="window.saveFishFarm(event)">
                    <input type="hidden" id="farm-id" name="id">
                    
                    <div style="margin-bottom: 16px; padding:14px; border:1px solid #E2E8F0; border-radius:12px; background:#F8FAFC;">
                        <h4 style="margin:0 0 10px 0; font-size:14px; font-weight:800; color:#2E7D32;"><i class="fas fa-camera"></i> Foto Tambak</h4>
                        <input type="file" id="farm-foto" name="foto" accept="image/*" style="width:100%; padding:10px; border:1px solid #CBD5E1; border-radius:8px; background:white;">
                    </div>

                    <div style="margin-bottom: 16px; padding:14px; border:1px solid #E2E8F0; border-radius:12px; background:#F8FAFC;">
                        <h4 style="margin:0 0 10px 0; font-size:14px; font-weight:800; color:#2E7D32;"><i class="fas fa-info-circle"></i> Informasi Tambak</h4>
                        <div style="margin-bottom: 12px;">
                            <label style="display:block; font-size:12px; font-weight:700; margin-bottom:4px; color:#37474F;">Nama Tambak *</label>
                            <input type="text" id="farm-nama" name="nama" required style="width:100%; padding:12px; border:1px solid #CBD5E1; border-radius:10px; background:white;">
                        </div>
                        <div>
                            <label style="display:block; font-size:12px; font-weight:700; margin-bottom:4px; color:#37474F;">No Telepon *</label>
                            <input type="text" id="farm-telepon" name="no_telepon" required placeholder="Misal: 081234567890" style="width:100%; padding:12px; border:1px solid #CBD5E1; border-radius:10px; background:white;">
                        </div>
                    </div>

                    <div style="margin-bottom: 16px; padding:14px; border:1px solid #E2E8F0; border-radius:12px; background:#F8FAFC;">
                        <h4 style="margin:0 0 10px 0; font-size:14px; font-weight:800; color:#2E7D32;"><i class="fas fa-expand-arrows-alt"></i> Detail Tambak</h4>
                        <div style="display:flex; gap:12px; margin-bottom: 12px;">
                            <div style="flex:1;">
                                <label style="display:block; font-size:12px; font-weight:700; margin-bottom:4px; color:#37474F;">Luas (m²) *</label>
                                <input type="number" id="farm-luas" name="luas_tambak" required style="width:100%; padding:12px; border:1px solid #CBD5E1; border-radius:10px; background:white;">
                            </div>
                            <div style="flex:1;">
                                <label style="display:block; font-size:12px; font-weight:700; margin-bottom:4px; color:#37474F;">Bibit Keseluruhan *</label>
                                <input type="number" id="farm-bibit" name="banyak_bibit" required style="width:100%; padding:12px; border:1px solid #CBD5E1; border-radius:10px; background:white;">
                            </div>
                        </div>
                        <div>
                            <label style="display:block; font-size:12px; font-weight:700; margin-bottom:4px; color:#37474F;">Jenis Ikan Dipelihara *</label>
                            <input type="text" id="farm-jenis" name="jenis_ikan" required placeholder="Misal: Bandeng: 1000, Nila: 500" style="width:100%; padding:12px; border:1px solid #CBD5E1; border-radius:10px; background:white;">
                            <small style="color:#64748B; font-size:11px;">Format: Nama Ikan: Jumlah, pisahkan dengan koma.</small>
                        </div>
                    </div>

                    <div style="margin-bottom: 16px; padding:14px; border:1px solid #E2E8F0; border-radius:12px; background:#F8FAFC;">
                        <h4 style="margin:0 0 10px 0; font-size:14px; font-weight:800; color:#2E7D32;"><i class="fas fa-map-marker-alt"></i> Lokasi Tambak</h4>
                        <div style="margin-bottom: 12px;">
                            <label style="display:block; font-size:12px; font-weight:700; margin-bottom:4px; color:#37474F;">Alamat Lengkap *</label>
                            <textarea id="farm-alamat" name="alamat" required style="width:100%; padding:12px; border:1px solid #CBD5E1; border-radius:10px; background:white;" rows="2"></textarea>
                        </div>
                        <div style="display:flex; gap:12px; margin-bottom: 12px;">
                            <div style="flex:1;">
                                <label style="display:block; font-size:12px; font-weight:700; margin-bottom:4px; color:#37474F;">Latitude *</label>
                                <input type="text" id="farm-lat" name="lat" required style="width:100%; padding:12px; border:1px solid #CBD5E1; border-radius:10px; background:white;">
                            </div>
                            <div style="flex:1;">
                                <label style="display:block; font-size:12px; font-weight:700; margin-bottom:4px; color:#37474F;">Longitude *</label>
                                <input type="text" id="farm-lng" name="lng" required style="width:100%; padding:12px; border:1px solid #CBD5E1; border-radius:10px; background:white;">
                            </div>
                        </div>
                        <button type="button" onclick="window.detectLocationForm()" style="width:100%; padding:12px; background:white; color:#1565C0; border:1px solid #1565C0; border-radius:10px; font-weight:700; cursor:pointer;"><i class="fas fa-crosshairs"></i> Deteksi Lokasi Saat Ini</button>
                        <div id="form-map-container" style="display:none; height:180px; width:100%; border-radius:10px; border:1px solid #CBD5E1; margin-top:12px; overflow:hidden;"></div>
                    </div>

                    <div style="margin-bottom: 16px; padding:14px; border:1px solid #E2E8F0; border-radius:12px; background:#F8FAFC;">
                        <h4 style="margin:0 0 10px 0; font-size:14px; font-weight:800; color:#2E7D32;"><i class="fas fa-sticky-note"></i> Catatan Tambahan</h4>
                        <textarea id="farm-deskripsi" name="deskripsi" placeholder="Deskripsi atau catatan (opsional)" style="width:100%; padding:12px; border:1px solid #CBD5E1; border-radius:10px; background:white;" rows="2"></textarea>
                    </div>

                    <button id="btn-save-farm" type="submit" style="width:100%; padding:14px; background:#2E7D32; color:white; border:none; border-radius:12px; font-weight:800; font-size:15px; cursor:pointer; display:flex; justify-content:center; align-items:center; gap:8px; margin-top:8px;"><i class="fas fa-save"></i> Simpan Tambak</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Appointment Modal -->
    <div class="modal-overlay" id="appointment-modal" onclick="closeAppointmentModal(event)">
        <div class="modal-content" onclick="event.stopPropagation()">
            <div class="modal-header" style="background: linear-gradient(135deg, #1976D2, #1565C0); color: white;">
                <h3 id="appointment-modal-title" style="color: white; margin: 0; font-size: 16px;"><i class="fas fa-handshake" style="margin-right: 8px;"></i> Buat Janji Pengepulan</h3>
                <button class="modal-close" onclick="closeAppointmentModal()" style="color: white;"><i class="fas fa-times"></i></button>
            </div>
            <div id="appointment-modal-body" class="modal-body">
                <form id="appointment-form" onsubmit="window.submitAppointment(event)">
                    <input type="hidden" id="appt-collector-id" name="collector_id">
                    
                    <div style="margin-bottom: 16px; padding:14px; border:1px solid #E2E8F0; border-radius:12px; background:#F8FAFC;">
                        <h4 style="margin:0 0 10px 0; font-size:14px; font-weight:800; color:#1565C0;"><i class="fas fa-storefront" style="margin-right: 6px;"></i> Mitra Janji</h4>
                        
                        <div style="margin-bottom: 12px;">
                            <label style="display:block; font-size:12px; font-weight:700; margin-bottom:4px; color:#37474F;">Pilih Tambak Anda *</label>
                            <select id="appt-farm-id" name="fish_farm_id" required style="width:100%; padding:12px; border:1px solid #CBD5E1; border-radius:10px; background:white; font-size: 13.5px; outline: none;">
                                <option value="">Pilih Tambak</option>
                            </select>
                        </div>
                        
                        <div>
                            <label style="display:block; font-size:12px; font-weight:700; margin-bottom:4px; color:#37474F;">Pengepul Terpilih</label>
                            <input type="text" id="appt-collector-name" readonly style="width:100%; padding:12px; border:1px solid #E2E8F0; border-radius:10px; background:#F1F5F9; font-weight:700; color:#475569; font-size: 13.5px; outline: none;">
                        </div>
                    </div>

                    <div style="margin-bottom: 16px; padding:14px; border:1px solid #E2E8F0; border-radius:12px; background:#F8FAFC;">
                        <h4 style="margin:0 0 10px 0; font-size:14px; font-weight:800; color:#1565C0;"><i class="fas fa-clock" style="margin-right: 6px;"></i> Jadwal & Muatan</h4>
                        
                        <div style="display:flex; gap:12px; margin-bottom: 12px;">
                            <div style="flex:1;">
                                <label style="display:block; font-size:12px; font-weight:700; margin-bottom:4px; color:#37474F;">Tanggal *</label>
                                <input type="date" id="appt-tanggal" name="tanggal_janji" required style="width:100%; padding:12px; border:1px solid #CBD5E1; border-radius:10px; background:white; font-size: 13.5px; outline: none;">
                            </div>
                            <div style="flex:1;">
                                <label style="display:block; font-size:12px; font-weight:700; margin-bottom:4px; color:#37474F;">Waktu (opsi)</label>
                                <input type="time" id="appt-waktu" name="waktu_janji" value="08:00" style="width:100%; padding:12px; border:1px solid #CBD5E1; border-radius:10px; background:white; font-size: 13.5px; outline: none;">
                            </div>
                        </div>
                        
                        <div style="margin-bottom: 12px;">
                            <label style="display:block; font-size:12px; font-weight:700; margin-bottom:4px; color:#37474F;">Perkiraan Berat Ikan (kg) *</label>
                            <input type="number" id="appt-berat" name="perkiraan_berat" min="1" step="0.1" required placeholder="Misal: 100" style="width:100%; padding:12px; border:1px solid #CBD5E1; border-radius:10px; background:white; font-size: 13.5px; outline: none;">
                        </div>
                        
                        <div>
                            <label style="display:block; font-size:12px; font-weight:700; margin-bottom:4px; color:#37474F;">Pesan Pemilik (opsional)</label>
                            <textarea id="appt-pesan" name="pesan_pemilik" placeholder="Tambahkan pesan..." rows="2" style="width:100%; padding:12px; border:1px solid #CBD5E1; border-radius:10px; background:white; font-size: 13.5px; outline: none;"></textarea>
                        </div>
                    </div>

                    <button id="btn-submit-appt" type="submit" style="width:100%; padding:14px; background:#1565C0; color:white; border:none; border-radius:12px; font-weight:800; font-size:15px; cursor:pointer; display:flex; justify-content:center; align-items:center; gap:8px; margin-top:8px;">Kirim Pengajuan</button>
                </form>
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
        const Toast = Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 3000, timerProgressBar: true, didOpen: (t) => { t.addEventListener('mouseenter', Swal.stopTimer); t.addEventListener('mouseleave', Swal.resumeTimer); } });
        const showMessage = (title, text, icon = 'info') => Swal.fire({ title, text, icon, confirmButtonColor: '#1B5E20', confirmButtonText: 'Oke', backdrop: 'rgba(0,0,0,0.4)' });
        window.alert = function(msg) { const m = msg.toLowerCase(); if (m.includes('berhasil')) { Toast.fire({ icon: 'success', title: msg }); } else if (m.includes('gagal') || m.includes('kesalahan') || m.includes('harap') || m.includes('tidak')) { showMessage('Perhatian', msg, 'warning'); } else { showMessage('Informasi', msg, 'info'); } };

        document.addEventListener('DOMContentLoaded', async () => {
            if (!window.isAuthenticated()) { window.location.href = '/login'; return; }

            const navItems = document.querySelectorAll('.nav-item');
            const tabContents = document.querySelectorAll('.tab-content');
            const appBarTitle = document.getElementById('app-bar-title');
            const filterChips = document.querySelectorAll('.filter-chip');
            
            const searchAppt = document.getElementById('search-appt');
            const searchCollector = document.getElementById('search-collector');
            const searchBusiness = document.getElementById('search-business');

            let appointments = [];
            let businesses = [];
            let collectors = [];
            let nearestCollectors = [];
            let userProfile = {};
            let currentApptFilter = 'semua';
            let currentTab = 'dashboard';
            
            let mapboxToken = '{{ config("services.mapbox.token") }}';
            let mapInstance = null;
            let markersArray = [];
            let globalUserMarker = null;
            let locationUpdateInterval = null;
            let isMapFocused = true;

            function formatRupiah(number) {
                return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(number);
            }

            let walletData = { saldo: 0, locked_saldo: 0, bank_account: null, history: [] };

            async function fetchWalletData() {
                try {
                    const res = await window.authenticatedFetch('/api/farmer/wallet');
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
                    const res = await window.authenticatedFetch('/api/farmer/wallet/withdraw', {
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

            function updateRecenterButtonVisibility() {
                const btn = document.getElementById('btn-recenter');
                if (btn) {
                    if (!isMapFocused) {
                        btn.style.display = 'flex';
                    } else {
                        btn.style.display = 'none';
                    }
                }
            }

            window.recenterMapOnUser = function() {
                isMapFocused = true;
                updateRecenterButtonVisibility();
                if (mapInstance && userProfile?.latitude && userProfile?.longitude) {
                    mapInstance.flyTo({
                        center: [userProfile.longitude, userProfile.latitude],
                        zoom: 15,
                        essential: true
                    });
                }
            };

            filterChips.forEach(chip => {
                chip.addEventListener('click', () => {
                    filterChips.forEach(c => c.classList.remove('active'));
                    chip.classList.add('active');
                    currentApptFilter = chip.getAttribute('data-filter');
                    renderAppointments();
                });
            });

            searchAppt.addEventListener('input', renderAppointments);
            searchCollector.addEventListener('input', renderCollectors);
            searchBusiness.addEventListener('input', renderBusinesses);

            navItems.forEach(item => {
                item.addEventListener('click', () => {
                    navItems.forEach(n => n.classList.remove('active'));
                    tabContents.forEach(tc => tc.classList.remove('active'));
                    item.classList.add('active');
                    const target = item.getAttribute('data-target');
                    currentTab = target;
                    document.getElementById('tab-' + target).classList.add('active');
                    appBarTitle.innerText = item.getAttribute('data-title');
                    if (target === 'collectors') {
                        renderCollectors();
                    }
                    if (target === 'nearest') {
                        setTimeout(() => { if (mapInstance) mapInstance.resize(); }, 200);
                        renderNearestCollectors();
                    }
                });
            });

            async function fetchData() {
                try {
                    const [userRes, apptRes, busRes] = await Promise.all([
                        window.authenticatedFetch('/api/user'),
                        window.authenticatedFetch('/api/appointments/collector?role_context=pemilik_tambak'),
                        window.authenticatedFetch('/api/fish-farms?user_only=true')
                    ]);

                    if(userRes && userRes.ok) {
                        const userData = await userRes.json();
                        userProfile = userData.data || userData.user || userData;
                        document.getElementById('prof-name').innerText = userProfile.name || userProfile.nama || 'Petani';
                        document.getElementById('prof-email').innerText = userProfile.email || '-';
                    }

                    if(apptRes && apptRes.ok) {
                        const apptData = await apptRes.json();
                        appointments = apptData.data?.data || apptData.data || [];
                    }

                    if(busRes && busRes.ok) {
                        const busData = await busRes.json();
                        businesses = busData.data?.data || busData.data || [];
                    }

                    // Fetch ALL collectors for "Cari" tab
                    const collRes = await window.authenticatedFetch('/api/collectors');
                    if(collRes && collRes.ok) {
                        const collData = await collRes.json();
                        collectors = collData.data?.data || collData.data || [];
                        if (!mapboxToken) {
                            if (collData.data?.mapbox?.access_token) mapboxToken = collData.data.mapbox.access_token;
                            else if (collData.mapbox?.access_token) mapboxToken = collData.mapbox.access_token;
                        }
                    }

                    // Fetch nearest collectors silently (don't block if no location)
                    fetchNearestCollectors();
                    fetchWalletData();
                    startRealtimeLocationTracking();

                    renderDashboard();
                    renderAppointments();
                    renderCollectors();
                    renderBusinesses();
                } catch(e) { console.error(e); }
            }

            async function fetchAppointments() {
                try {
                    const apptRes = await window.authenticatedFetch('/api/appointments/collector?role_context=pemilik_tambak');
                    if(apptRes && apptRes.ok) {
                        const apptData = await apptRes.json();
                        appointments = apptData.data?.data || apptData.data || [];
                    }
                    renderDashboard();
                    renderAppointments();
                } catch(e) { console.error('fetchAppointments error:', e); }
            }

            async function fetchNearestCollectors() {
                let lat = userProfile?.latitude;
                let lng = userProfile?.longitude;

                if(!lat || !lng) {
                    try {
                        const pos = await new Promise((resolve, reject) => navigator.geolocation.getCurrentPosition(resolve, reject, { timeout: 6000 }));
                        lat = pos.coords.latitude;
                        lng = pos.coords.longitude;
                        userProfile.latitude = lat;
                        userProfile.longitude = lng;
                    } catch(e) {
                        console.warn("Location permission denied or timeout");
                        return;
                    }
                }

                if(!lat || !lng) return;

                document.getElementById('nearest-location-status').innerHTML = '<i class="fas fa-check-circle" style="font-size: 12px; color: #2E7D32;"></i> Lokasi aktif';
                document.getElementById('nearest-location-status').style.color = '#2E7D32';

                let radius = document.getElementById('nearest-radius-slider') ? document.getElementById('nearest-radius-slider').value : 100;
                const nearestRes = await window.authenticatedFetch(`/api/collectors/nearest?max_distance=${radius}&lat=${lat}&lng=${lng}`);
                if(nearestRes && nearestRes.ok) {
                    const nearData = await nearestRes.json();
                    nearestCollectors = nearData.data?.data || nearData.data || [];
                    if (!mapboxToken) {
                        if (nearData.data?.mapbox?.access_token) mapboxToken = nearData.data.mapbox.access_token;
                        else if (nearData.mapbox?.access_token) mapboxToken = nearData.mapbox.access_token;
                    }
                }
                renderNearestCollectors();
            }

            function startRealtimeLocationTracking() {
                if (locationUpdateInterval) return;
                
                locationUpdateInterval = setInterval(() => {
                    if (navigator.geolocation) {
                        navigator.geolocation.getCurrentPosition(
                            async (pos) => {
                                const lat = pos.coords.latitude;
                                const lng = pos.coords.longitude;

                                const wasEmpty = !userProfile.latitude || !userProfile.longitude;

                                userProfile.latitude = lat;
                                userProfile.longitude = lng;

                                if (wasEmpty) {
                                    const statusEl = document.getElementById('nearest-location-status');
                                    if (statusEl) {
                                        statusEl.innerHTML = '<i class="fas fa-check-circle" style="font-size: 12px; color: #2E7D32;"></i> Lokasi aktif';
                                        statusEl.style.color = '#2E7D32';
                                    }
                                    fetchNearestCollectors();
                                }

                                if (mapInstance) {
                                    if (globalUserMarker) {
                                        globalUserMarker.setLngLat([lng, lat]);
                                    } else {
                                        const userEl = document.createElement('div');
                                        userEl.style.cssText = 'width:20px;height:20px;background:#1976D2;border:3px solid white;border-radius:50%;box-shadow:0 0 10px rgba(0,0,0,0.5);';
                                        userEl.title = 'Lokasi Anda';
                                        globalUserMarker = new mapboxgl.Marker(userEl)
                                            .setLngLat([lng, lat])
                                            .setPopup(new mapboxgl.Popup({ offset: 25 }).setHTML('<b>Lokasi Anda</b>'))
                                            .addTo(mapInstance);
                                        markersArray.push({ id: 'user', marker: globalUserMarker });
                                    }
                                }

                                if (window.activeRouteCollector && typeof window.drawRouteTo === 'function') {
                                    await window.drawRouteTo(window.activeRouteCollector, true);
                                }
                            },
                            (err) => {
                                console.warn("Realtime tracking error:", err);
                            },
                            { enableHighAccuracy: true, timeout: 5000, maximumAge: 0 }
                        );
                    }
                }, 2000);
            }

            window.detectNearestLocation = async function() {
                const btn = document.getElementById('btn-detect-location');
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mencari...';
                btn.disabled = true;
                try {
                    const pos = await new Promise((resolve, reject) => navigator.geolocation.getCurrentPosition(resolve, reject, { timeout: 10000, enableHighAccuracy: true }));
                    userProfile.latitude = pos.coords.latitude;
                    userProfile.longitude = pos.coords.longitude;
                    await fetchNearestCollectors();
                    Toast.fire({ icon: 'success', title: 'Lokasi berhasil diperbarui!' });
                } catch(e) {
                    showMessage('Gagal', 'Tidak dapat mengambil lokasi GPS. Pastikan izin lokasi diaktifkan.', 'error');
                } finally {
                    btn.innerHTML = '<i class="fas fa-sync-alt"></i> Perbarui';
                    btn.disabled = false;
                }
            };

            window.updateRadius = function() {
                if(userProfile?.latitude && userProfile?.longitude) {
                    fetchNearestCollectors();
                }
            };

            window.detectLocationForm = async function() {
                try {
                    const pos = await new Promise((resolve, reject) => navigator.geolocation.getCurrentPosition(resolve, reject, { timeout: 10000, enableHighAccuracy: true }));
                    document.getElementById('farm-lat').value = pos.coords.latitude.toFixed(6);
                    document.getElementById('farm-lng').value = pos.coords.longitude.toFixed(6);
                    Toast.fire({ icon: 'success', title: 'Lokasi berhasil dideteksi!' });
                    if (window.farmMapInstance) {
                        window.farmMapMarker.setLngLat([pos.coords.longitude, pos.coords.latitude]);
                        window.farmMapInstance.flyTo({ center: [pos.coords.longitude, pos.coords.latitude], zoom: 15 });
                    }
                } catch(e) {
                    showMessage('Gagal', 'Tidak dapat mendeteksi lokasi otomatis.', 'error');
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

            function renderAppointmentCard(a) {
                const dateObj = new Date(a.tanggal_janji);
                const dateFormatted = isNaN(dateObj) ? a.tanggal_janji : dateObj.toLocaleDateString('id-ID', {day: 'numeric', month: 'short', year: 'numeric'});
                const timeStr = a.waktu_janji && a.waktu_janji !== '00:00:00' ? a.waktu_janji.substring(0, 5) : '';
                const dateTimeStr = timeStr ? `${dateFormatted} • ${timeStr}` : dateFormatted;
                
                const statusClass = getStatusColor(a.status);
                const statusText = getStatusText(a.status);
                
                const berat = a.perkiraan_berat || a.estimasi_berat || a.estimated_weight;
                const estimasi = berat ? parseFloat(berat) + ' kg' : '-';
                
                const ikan = a.fish_farm?.jenis_ikan || a.jenis_ikan || 'Sesuai Tambak';
                const alamat = a.collector?.alamat || a.collector?.business_address || a.collector?.address || a.fish_farm?.alamat || a.lokasi || '-';
                const collectorName = a.collector?.nama || a.collector?.business_name || a.collector?.nama_usaha || a.pengepul?.nama || a.pengepul?.business_name || a.pengepul?.name || 'Pengepul';
                
                let actionButtons = `
                    <div class="row-btns">
                        <button class="btn-outline btn-wa" onclick="window.open('https://wa.me/?text=' + encodeURIComponent('Halo, saya menghubungi dari IwakMart terkait janji temu kita.'), '_blank')"><i class="fab fa-whatsapp"></i> WhatsApp</button>
                        <button class="btn-outline btn-loc" onclick="window.open('https://www.google.com/maps/search/?api=1&query=' + encodeURIComponent('${alamat}'), '_blank')"><i class="fas fa-directions"></i> Peta</button>
                    </div>
                `;

                if (a.status === 'menunggu') {
                    actionButtons += `
                        <div class="row-btns" style="margin-top:8px;">
                            <button class="btn-outline btn-reject" style="width:100%; border:1px solid #F44336; color:#F44336;" onclick="handleAction(${a.id}, 'dibatalkan')"><i class="fas fa-times-circle" style="margin-right:6px;"></i>Batalkan Pengajuan</button>
                        </div>
                    `;
                } else if (a.status === 'selesai' && !a.rating) {
                    // Rating feature is not fully implemented in web dashboard yet
                }
                
                return `
                    <div class="appt-card">
                        <div class="appt-header">
                            <div class="appt-icon"><i class="fas fa-store"></i></div>
                            <div class="appt-info">
                                <h4>Usaha \u2022 ${collectorName}</h4>
                                <p class="role">Pengepul</p>
                                <p class="loc"><i class="fas fa-map-marker-alt"></i> <span style="white-space:nowrap; overflow:hidden; text-overflow:ellipsis; max-width: 150px;">${alamat}</span></p>
                            </div>
                            <div class="appt-status ${statusClass}">${statusText}</div>
                        </div>
                        <div class="appt-metrics">
                            <div class="metric-chip">
                                <i class="fas fa-calendar" style="color:#2E7D32;"></i>
                                <div class="metric-text"><span class="label">Jadwal</span><span class="val">${dateTimeStr}</span></div>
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
                        <div class="appt-actions">
                            ${actionButtons}
                        </div>
                    </div>
                `;
            }

            window.handleAction = async function(id, action) {
                const actionText = action === 'dibatalkan' ? 'membatalkan pengajuan' : action;
                if(!confirm(`Apakah Anda yakin ingin ${actionText} janji temu ini?`)) return;
                
                let endpoint = '';
                let method = 'PUT';
                let body = {};

                if (action === 'dibatalkan') {
                    endpoint = `/api/appointments/collector/${id}/cancel`;
                    body = { alasan_pembatalan: 'Dibatalkan melalui Web Dashboard' };
                } else if(action === 'terima') {
                    endpoint = `/api/appointments/collector/${id}/respond`;
                    body = { status: 'dikonfirmasi' };
                } else if(action === 'tolak') {
                    endpoint = `/api/appointments/collector/${id}/respond`;
                    body = { status: 'dibatalkan', catatan: 'Ditolak oleh Petani Tambak' };
                } else if(action === 'selesai') {
                    endpoint = `/api/appointments/collector/${id}/complete`;
                }

                try {
                    const res = await window.authenticatedFetch(endpoint, {
                        method: method,
                        body: JSON.stringify(body)
                    });
                    if(res.ok) {
                        Swal.fire('Berhasil', `Berhasil ${actionText} janji temu!`, 'success');
                        fetchAppointments();
                    } else {
                        const err = await res.json();
                        let detail = '';
                        if (err.errors) detail = Object.values(err.errors).map(e => e.join(', ')).join('\n');
                        showMessage('Gagal', (err.message || 'Gagal mengubah status') + (detail ? '\n\n' + detail : ''), 'error');
                    }
                } catch(e) {
                    console.error(e);
                    showMessage('Kesalahan', 'Terjadi kesalahan jaringan', 'error');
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
                            <div class="warning-title"><i class="fas fa-exclamation-triangle"></i> Tambak Saya Belum Terdaftar</div>
                            <p class="warning-desc">Daftarkan tambak Anda sekarang agar dapat ditemukan oleh pengepul dan mulai melakukan janji temu.</p>
                            <button class="btn-warning" onclick="window.showFishFarmModal()"><i class="fas fa-plus"></i> Daftarkan Tambak Sekarang</button>
                        </div>
                    `;
                } else {
                    const b = businesses[0];
                    busArea.innerHTML = renderFishFarmCardHtml(b);
                }

                // Recent Appts
                const apptsArea = document.getElementById('dashboard-appointments-area');
                const recent = appointments.slice(0, 3);
                if(recent.length === 0) {
                    apptsArea.innerHTML = `<div class="empty-state"><div class="empty-icon"><i class="fas fa-calendar-times"></i></div><h3>Belum Ada Janji</h3><p>Permintaan janji dari pengepul akan muncul di sini.</p></div>`;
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
                        const name = (a.pengepul?.name || a.pengepul?.nama || '').toLowerCase();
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
            function initMap() {
                if (!mapInstance && mapboxToken) {
                    mapboxgl.accessToken = mapboxToken;
                    mapInstance = new mapboxgl.Map({
                        container: 'map-container',
                        style: 'mapbox://styles/mapbox/streets-v12',
                        center: [112.415, -7.118], // Lamongan default
                        zoom: 10
                    });
                    mapInstance.addControl(new mapboxgl.NavigationControl());

                    mapInstance.on('dragstart', () => {
                        isMapFocused = false;
                        updateRecenterButtonVisibility();
                    });

                    mapInstance.on('zoomstart', () => {
                        isMapFocused = false;
                        updateRecenterButtonVisibility();
                    });
                }
            }

            function generateCollectorCardHTML(f, isNearest, index) {
                let rangeHarga = '-';
                if(f.pricings && f.pricings.length > 0) {
                    const min = Math.min(...f.pricings.map(p => Number(p.harga_per_kg)));
                    const max = Math.max(...f.pricings.map(p => Number(p.harga_per_kg)));
                    rangeHarga = min === max ? `Rp ${min.toLocaleString('id-ID')}` : `Rp ${min.toLocaleString('id-ID')} - Rp ${max.toLocaleString('id-ID')}`;
                }
                
                let ikanDiterimaStr = 'Semua Ikan';
                let rawIkan = f.jenis_ikan_diterima || f.jenis_ikan;
                if(rawIkan) {
                    try {
                        const parsed = typeof rawIkan === 'string' ? JSON.parse(rawIkan) : rawIkan;
                        if(Array.isArray(parsed)) ikanDiterimaStr = parsed.join(', ');
                        else ikanDiterimaStr = String(parsed);
                    } catch(e) {
                        ikanDiterimaStr = rawIkan;
                    }
                    if(ikanDiterimaStr.length > 30) ikanDiterimaStr = ikanDiterimaStr.substring(0,30) + '...';
                }

                let phone = f.no_telepon || f.phone || '-';

                let fotoHtml = `
                <div style="width:100%; height:110px; background:linear-gradient(135deg, #1565C0, #0D47A1); display:flex; justify-content:center; align-items:center;">
                    <i class="fas fa-store" style="font-size:48px; color:rgba(255,255,255,0.3);"></i>
                </div>`;
                if(f.foto) {
                    let imgUrl = f.foto.startsWith('http') ? f.foto : '/storage/' + f.foto;
                    fotoHtml = `<img src="${imgUrl}" style="width:100%; height:150px; object-fit:cover;" onerror="this.outerHTML='<div style=\\'width:100%; height:110px; background:linear-gradient(135deg, #1565C0, #0D47A1); display:flex; justify-content:center; align-items:center;\\'><i class=\\'fas fa-store\\' style=\\'font-size:48px; color:rgba(255,255,255,0.3);\\'></i></div>'">`;
                }

                let distanceHtml = '';
                if(isNearest) {
                    const distanceStr = f.distance ? (f.distance_formatted || f.distance + ' km') : '-';
                    distanceHtml = `
                    <div style="display:flex; align-items:center; margin-bottom:4px;">
                        <i class="fas fa-location-arrow" style="color:#5C6BC0; font-size:12px; margin-right:6px;"></i>
                        <span style="font-size:12px; font-weight:700; color:#303F9F;">${distanceStr}</span>
                    </div>`;
                }
                
                let waUrl = `https://wa.me/${phone.replace(/[^0-9]/g, '')}?text=` + encodeURIComponent('Halo, saya melihat info pengepul Anda di IwakMart.');

                return `
                <div class="appt-card" style="padding:0; border-radius:20px; overflow:hidden; border: 1px solid rgba(21, 101, 192, 0.1); box-shadow: 0 5px 14px rgba(21, 101, 192, 0.04); background:white; margin-bottom:16px; cursor:pointer; transition: transform 0.2s, box-shadow 0.2s;" onclick="showDetail(${f.id})" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 24px rgba(21,101,192,0.1)';" onmouseout="this.style.transform='none'; this.style.boxShadow='0 5px 14px rgba(21,101,192,0.04)';">
                    ${fotoHtml}
                    <div style="padding:14px;">
                        <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:4px;">
                            <h4 style="margin:0; font-weight:800; font-size:15.5px; color:#1A1A2E; flex:1; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">${f.business_name || f.nama_usaha || f.nama || 'Pengepul'}</h4>
                            ${isNearest && index < 3 ? `<div style="background:#FFF3D6; color:#9A6700; padding:4px 8px; border-radius:8px; font-size:10px; font-weight:800; white-space:nowrap; margin-left:8px;">#${index+1}</div>` : ''}
                        </div>
                        
                        <div style="display:flex; align-items:center; margin-bottom:6px;">
                            <i class="fas fa-star" style="color:#FFC107; font-size:14px; margin-right:4px;"></i>
                            <span style="font-size:12px; color:#64748B; font-weight:600;">Belum ada ulasan</span>
                        </div>
                        
                        <div style="display:flex; align-items:flex-start; margin-bottom:6px;">
                            <i class="fas fa-map-marker-alt" style="color:#78909C; font-size:13px; margin-right:6px; margin-top:2px;"></i>
                            <span style="font-size:12px; color:#546E7A; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; line-height:1.4;">${f.address || f.alamat || '-'}</span>
                        </div>
                        
                        ${distanceHtml}
                        
                        <hr style="border:0; border-top:1px solid #E3F2FD; margin:12px 0;">
                        
                        <div style="display:flex; flex-wrap:wrap; gap:8px; margin-bottom:16px;">
                            <div style="background:#F8FAFC; border:1px solid #E2E8F0; padding:6px 10px; border-radius:8px; display:flex; align-items:center; gap:8px; flex:1; min-width:120px;">
                                <div style="background:#E3F2FD; padding:4px; border-radius:6px; width:24px; height:24px; display:flex; justify-content:center; align-items:center;"><i class="fas fa-fish" style="color:#1565C0; font-size:12px;"></i></div>
                                <div style="display:flex; flex-direction:column; overflow:hidden;">
                                    <span style="font-size:9px; font-weight:700; color:#64748B; text-transform:uppercase;">Jenis Ikan</span>
                                    <span style="font-size:11px; font-weight:800; color:#0F172A; white-space:nowrap; text-overflow:ellipsis; overflow:hidden;">${ikanDiterimaStr}</span>
                                </div>
                            </div>
                            
                            <div style="background:#F8FAFC; border:1px solid #E2E8F0; padding:6px 10px; border-radius:8px; display:flex; align-items:center; gap:8px; flex:1; min-width:120px;">
                                <div style="background:#E0F2F1; padding:4px; border-radius:6px; width:24px; height:24px; display:flex; justify-content:center; align-items:center;"><i class="fas fa-phone" style="color:#00897B; font-size:12px;"></i></div>
                                <div style="display:flex; flex-direction:column; overflow:hidden;">
                                    <span style="font-size:9px; font-weight:700; color:#64748B; text-transform:uppercase;">Kontak</span>
                                    <span style="font-size:11px; font-weight:800; color:#0F172A; white-space:nowrap; text-overflow:ellipsis; overflow:hidden;">${phone}</span>
                                </div>
                            </div>
                        </div>
                        
                        <div style="display:flex; gap:8px;">
                            <button style="flex:2; background:#1565C0; color:white; border:none; border-radius:10px; padding:11px; font-weight:700; font-size:13px; cursor:pointer; display:flex; justify-content:center; align-items:center; gap:6px;" onclick="event.stopPropagation(); window.openAppointmentModal(${f.id}, '${(f.business_name || f.nama_usaha || f.nama || '').replace(/'/g, "\\'")}')">
                                <i class="fas fa-calendar-alt"></i> Buat Janji
                            </button>
                            ${isNearest ? `
                                <button style="flex:1; background:white; color:#303F9F; border:1px solid #303F9F; border-radius:10px; padding:11px; font-weight:700; cursor:pointer; display:flex; justify-content:center; align-items:center;" onclick="event.stopPropagation(); window.triggerDrawRoute(${f.id})" title="Rute Lokasi">
                                    <i class="fas fa-directions" style="font-size:15px;"></i>
                                </button>
                            ` : ''}
                            <button style="flex:1; background:white; color:#2E7D32; border:1px solid #2E7D32; border-radius:10px; padding:11px; font-weight:700; cursor:pointer; display:flex; justify-content:center; align-items:center;" onclick="event.stopPropagation(); window.open('${waUrl}', '_blank')" title="Hubungi WA">
                                <i class="fab fa-whatsapp" style="font-size:16px;"></i>
                            </button>
                        </div>
                    </div>
                </div>
                `;
            }

            function renderCollectors() {
                const area = document.getElementById('all-collectors-area');
                const query = searchCollector.value.toLowerCase();
                
                let filtered = collectors;
                if(query) {
                    filtered = collectors.filter(f => {
                        const name = (f.business_name || f.nama_usaha || f.nama || '').toLowerCase();
                        const addr = (f.address || f.alamat || '').toLowerCase();
                        return name.includes(query) || addr.includes(query);
                    });
                }

                if(filtered.length === 0) {
                    area.innerHTML = `
                        <div class="empty-state">
                            <div class="empty-icon" style="background:#E3F2FD; color:#1976D2;"><i class="fas fa-store"></i></div>
                            <h3>Belum Ada Pengepul</h3>
                            <p>Belum ada data usaha pengepul yang bisa ditampilkan.</p>
                        </div>
                    `;
                } else {
                    area.innerHTML = filtered.map((f, index) => generateCollectorCardHTML(f, false, index)).join('');
                }
            }

            function renderNearestCollectors() {
                const area = document.getElementById('nearest-collectors-area');
                const query = document.getElementById('search-nearest') ? document.getElementById('search-nearest').value.toLowerCase() : '';
                
                let dataList = nearestCollectors;
                if(query) {
                    dataList = dataList.filter(f => {
                        const name = (f.business_name || f.nama_usaha || f.nama || '').toLowerCase();
                        const addr = (f.address || f.alamat || '').toLowerCase();
                        const phone = (f.no_telepon || f.phone || '').toLowerCase();
                        return name.includes(query) || addr.includes(query) || phone.includes(query);
                    });
                }

                // Render Map
                if(currentTab === 'nearest') {
                    if (mapboxToken) {
                        document.getElementById('map-container').style.display = 'block';
                        initMap();

                        markersArray.forEach(item => {
                            if (item.marker) item.marker.remove();
                        });
                        markersArray = [];

                        let bounds = new mapboxgl.LngLatBounds();
                        let hasMarkers = false;
                        
                        dataList.forEach(f => {
                            let cLat = null, cLng = null;
                            if(f.lokasi_koordinat) {
                                if(typeof f.lokasi_koordinat === 'string') {
                                    try { const parsed = JSON.parse(f.lokasi_koordinat); cLat = parsed.lat; cLng = parsed.lng; } catch(e){}
                                } else { cLat = f.lokasi_koordinat.lat; cLng = f.lokasi_koordinat.lng; }
                            } else if(f.collector_coordinates) { cLat = f.collector_coordinates.lat; cLng = f.collector_coordinates.lng; }
                            else if(f.user && f.user.latitude && f.user.longitude) { cLat = f.user.latitude; cLng = f.user.longitude; }
                            
                            if(cLat && cLng) {
                                const distanceStr = f.distance ? (f.distance_formatted || f.distance + ' km') : '-';
                                const popupHtml = `
                                    <div style="min-width: 200px; padding: 2px;">
                                        <h4 style="margin:0 0 6px 0; font-size:14px; font-weight:800; color:#1E293B;">${f.business_name || f.nama_usaha || f.nama || 'Pengepul'}</h4>
                                        <p style="margin:0 0 4px 0; font-size:12px; color:#F57C00; font-weight:600;"><i class="fas fa-location-arrow" style="width:14px;"></i> ${distanceStr}</p>
                                        <div style="display:flex; gap:6px; margin-top:8px;">
                                            <button style="flex:1; padding:6px; font-size:11px; background:#1E88E5; color:white; border:none; border-radius:6px; cursor:pointer; font-weight:600;" onclick="showDetail(${f.id})"><i class="fas fa-info-circle"></i> Detail</button>
                                            <button style="flex:1; padding:6px; font-size:11px; background:#1565C0; color:white; border:none; border-radius:6px; cursor:pointer; font-weight:600;" onclick="window.triggerDrawRoute(${f.id})"><i class="fas fa-directions"></i> Rute</button>
                                        </div>
                                    </div>
                                `;
                                const popup = new mapboxgl.Popup({ offset: 25 }).setHTML(popupHtml);
                                const isRouted = window.activeRouteCollector && window.activeRouteCollector.id === f.id;
                                const markerColor = isRouted ? '#E53935' : '#1565C0';
                                const marker = new mapboxgl.Marker({ color: markerColor }).setLngLat([cLng, cLat]).setPopup(popup).addTo(mapInstance);
                                markersArray.push({ id: f.id, marker: marker, cLng: cLng, cLat: cLat, popup: popup, popupHtml: popupHtml });
                                bounds.extend([cLng, cLat]);
                                hasMarkers = true;
                            }
                        });

                        if (userProfile?.latitude && userProfile?.longitude) {
                            const userEl = document.createElement('div');
                            userEl.style.cssText = 'width:20px;height:20px;background:#1976D2;border:3px solid white;border-radius:50%;box-shadow:0 0 10px rgba(0,0,0,0.5);';
                            userEl.title = 'Lokasi Anda';
                            globalUserMarker = new mapboxgl.Marker(userEl).setLngLat([userProfile.longitude, userProfile.latitude]).setPopup(new mapboxgl.Popup({ offset: 25 }).setHTML('<b>Lokasi Anda</b>')).addTo(mapInstance);
                            markersArray.push({ id: 'user', marker: globalUserMarker });
                            bounds.extend([userProfile.longitude, userProfile.latitude]);
                            hasMarkers = true;
                        }

                        if (userProfile?.latitude && userProfile?.longitude) {
                            const lat = Number(userProfile.latitude), lng = Number(userProfile.longitude);
                            const latDelta = 12 / 111.32, lngDelta = 12 / (111.32 * Math.cos(lat * Math.PI / 180));
                            mapInstance.fitBounds(new mapboxgl.LngLatBounds([lng - lngDelta, lat - latDelta], [lng + lngDelta, lat + latDelta]), { padding: 20, duration: 1000 });
                        } else if (hasMarkers) {
                            mapInstance.fitBounds(bounds, { padding: 40, duration: 1000 });
                        }
                        
                        isMapFocused = true;
                        updateRecenterButtonVisibility();

                        setTimeout(() => mapInstance.resize(), 300);
                    } else {
                        document.getElementById('map-container').style.display = 'none';
                    }
                }

                if(dataList.length === 0) {
                    area.innerHTML = `
                        <div class="empty-state">
                            <div class="empty-icon" style="background:#E3F2FD; color:#1976D2;"><i class="fas fa-location-arrow"></i></div>
                            <h3>Belum Ada Pengepul Terdekat</h3>
                            <p>Tekan tombol "Cari" di atas untuk mendeteksi lokasi Anda dan menemukan pengepul terdekat.</p>
                        </div>
                    `;
                } else {
                    area.innerHTML = dataList.map((f, index) => generateCollectorCardHTML(f, true, index)).join('');
                }
            }

            window.showDetail = function(id) {
                document.querySelector('#detail-modal .modal-header h3').innerText = 'Detail Pengepul';
                let collector = collectors.find(c => c.id == id);
                if(!collector) collector = nearestCollectors.find(c => c.id == id);
                if(!collector) {
                    console.error("Collector not found for id:", id);
                    return;
                }
                
                let ikanDiterimaStr = 'Semua Ikan';
                if(collector.jenis_ikan_diterima) {
                    try {
                        const parsed = typeof collector.jenis_ikan_diterima === 'string' ? JSON.parse(collector.jenis_ikan_diterima) : collector.jenis_ikan_diterima;
                        if(Array.isArray(parsed)) ikanDiterimaStr = parsed.join(', ');
                        else ikanDiterimaStr = String(parsed);
                    } catch(e) {
                        ikanDiterimaStr = collector.jenis_ikan_diterima;
                    }
                }
                
                let priceHtml = '';
                if(collector.pricings && collector.pricings.length > 0) {
                    priceHtml = `
                    <div style="margin-bottom:20px;">
                        <h5 style="margin:0 0 12px 0; font-size:14px; font-weight:700; color:#1E293B;">Daftar Harga Beli Ikan (per kg)</h5>
                        ${collector.pricings.map(p => `
                            <div style="display:flex; justify-content:space-between; padding:10px 14px; background:#F8FAFC; border-radius:10px; margin-bottom:8px;">
                                <span style="font-weight:600; font-size:13px;">${p.jenis_ikan}${p.ukuran ? ` (${p.ukuran})` : ''}</span>
                                <span style="color:#059669; font-weight:700; font-size:13px;">Rp ${Number(p.harga_per_kg).toLocaleString('id-ID')}</span>
                            </div>
                        `).join('')}
                    </div>
                    `;
                }

                let fotoDetailHtml = `
                    <div style="width:calc(100% + 48px); height:180px; margin:-24px -24px 20px -24px; background:linear-gradient(135deg, #1565C0, #0D47A1); display:flex; justify-content:center; align-items:center;">
                        <i class="fas fa-store" style="font-size:64px; color:rgba(255,255,255,0.3);"></i>
                    </div>
                `;
                if(collector.foto) {
                    let imgUrl = collector.foto.startsWith('http') ? collector.foto : '/storage/' + collector.foto;
                    fotoDetailHtml = `<img src="${imgUrl}" style="width:calc(100% + 48px); height:180px; margin:-24px -24px 20px -24px; object-fit:cover;" onerror="this.outerHTML='<div style=\\'width:calc(100% + 48px); height:180px; margin:-24px -24px 20px -24px; background:linear-gradient(135deg, #1565C0, #0D47A1); display:flex; justify-content:center; align-items:center;\\'><i class=\\'fas fa-store\\' style=\\'font-size:64px; color:rgba(255,255,255,0.3);\\'></i></div>'">`;
                }

                let modalHtml = `
                    ${fotoDetailHtml}
                    <div style="margin-bottom:20px;">
                        <h4 style="margin:0; font-size:18px; font-weight:800;">${collector.business_name || collector.nama_usaha || collector.nama || 'Pengepul'}</h4>
                        <p style="margin:6px 0 0; font-size:13px; color:#64748B;"><i class="fas fa-map-marker-alt" style="width: 16px;"></i> ${collector.address || collector.alamat || '-'}</p>
                        <p style="margin:6px 0 0; font-size:13px; color:#F57C00; font-weight:600;"><i class="fas fa-star" style="width: 16px;"></i> ${collector.rating_count && collector.rating_count > 0 ? Number(collector.appointments_avg_rating || 0).toFixed(1) + ' (' + collector.rating_count + ' Ulasan)' : 'Belum ada ulasan'}</p>
                    </div>
                    
                    <div style="background:#F8FAFC; border-radius:12px; padding:16px; margin-bottom:20px;">
                        <div style="display:flex; justify-content:space-between; margin-bottom:12px; font-size:13px;">
                            <span style="color:#64748B;">Ikan Diterima</span>
                            <span style="font-weight:600; text-align:right;">${ikanDiterimaStr}</span>
                        </div>
                        <div style="display:flex; justify-content:space-between; margin-bottom:12px; font-size:13px;">
                            <span style="color:#64748B;">Kapasitas Maks.</span>
                            <span style="font-weight:600;">${collector.kapasitas_maksimal || '-'} kg</span>
                        </div>
                        <div style="display:flex; justify-content:space-between; font-size:13px;">
                            <span style="color:#64748B;">Jam Operasional</span>
                            <span style="font-weight:600;">${collector.jam_operasional_mulai || '-'} - ${collector.jam_operasional_selesai || '-'}</span>
                        </div>
                    </div>
                    
                    ${priceHtml}
                    
                    <div style="display:flex; gap:12px;">
                        <button class="btn-fill" style="flex:1; background:#1565C0; border-radius:10px;" onclick="window.openAppointmentModal(${collector.id}, '${(collector.business_name || collector.nama_usaha || collector.nama || '').replace(/'/g, "\\'")}')">Buat Janji</button>
                        <button class="btn-outline btn-wa" style="padding:10px 16px; border-radius:10px;" onclick="window.open('https://wa.me/?text=' + encodeURIComponent('Halo, saya ingin menanyakan layanan penjemputan ikan.'), '_blank')"><i class="fab fa-whatsapp"></i></button>
                        <button class="btn-outline btn-loc" style="padding:10px 16px; border-radius:10px;" onclick="window.open('https://www.google.com/maps/search/?api=1&query=' + encodeURIComponent('${collector.address || collector.alamat || ''}'), '_blank')"><i class="fas fa-directions"></i></button>
                    </div>
                `;
                
                document.getElementById('modal-body').innerHTML = modalHtml;
                document.getElementById('detail-modal').classList.add('active');

                // Draw route on map
                if (window.drawRouteTo) window.drawRouteTo(collector);
            }

            window.activeRouteCollector = null;

            window.stopNavigation = function() {
                window.activeRouteCollector = null;
                document.getElementById('route-estimation').style.display = 'none';
                if(mapInstance && mapInstance.getSource('route')) {
                    mapInstance.removeLayer('route');
                    mapInstance.removeSource('route');
                }
                
                isMapFocused = true;
                updateRecenterButtonVisibility();
                
                // Reset marker colors back to original (#1565C0)
                markersArray.forEach(item => {
                    if (item.id && item.id !== 'user') {
                        item.marker.remove();
                        const newPopup = new mapboxgl.Popup({ offset: 25 }).setHTML(item.popupHtml);
                        item.marker = new mapboxgl.Marker({ color: '#1565C0' })
                            .setLngLat([item.cLng, item.cLat])
                            .setPopup(newPopup)
                            .addTo(mapInstance);
                    }
                });
            }

            window.triggerDrawRoute = function(id) {
                let c = collectors.find(c => c.id == id);
                if(!c) c = nearestCollectors.find(c => c.id == id);
                if(c && window.drawRouteTo) window.drawRouteTo(c);
            }

            window.drawRouteTo = async function(collector, isSilentUpdate = false) {
                if(!mapInstance || !mapboxToken || !userProfile?.latitude || !userProfile?.longitude) return;
                
                window.activeRouteCollector = collector;
                if (!isSilentUpdate) {
                    isMapFocused = true;
                    updateRecenterButtonVisibility();
                }
                
                let cLat = null, cLng = null;
                if(collector.lokasi_koordinat) {
                    if(typeof collector.lokasi_koordinat === 'string') {
                        try {
                            const parsed = JSON.parse(collector.lokasi_koordinat);
                            cLat = parsed.lat; cLng = parsed.lng;
                        } catch(e){}
                    } else {
                        cLat = collector.lokasi_koordinat.lat; cLng = collector.lokasi_koordinat.lng;
                    }
                } else if(collector.collector_coordinates) {
                    cLat = collector.collector_coordinates.lat; cLng = collector.collector_coordinates.lng;
                } else if(collector.user && collector.user.latitude && collector.user.longitude) {
                    cLat = collector.user.latitude; cLng = collector.user.longitude;
                }

                if(!cLat || !cLng) return;

                // Update marker colors: make the routed collector Red (#E53935), others Blue (#1565C0)
                markersArray.forEach(item => {
                    if (item.id && item.id !== 'user') {
                        const isRouted = item.id === collector.id;
                        const targetColor = isRouted ? '#E53935' : '#1565C0';
                        
                        item.marker.remove();
                        const newPopup = new mapboxgl.Popup({ offset: 25 }).setHTML(item.popupHtml);
                        item.marker = new mapboxgl.Marker({ color: targetColor })
                            .setLngLat([item.cLng, item.cLat])
                            .setPopup(newPopup)
                            .addTo(mapInstance);
                    }
                });

                try {
                    const url = `https://api.mapbox.com/directions/v5/mapbox/driving/${userProfile.longitude},${userProfile.latitude};${cLng},${cLat}?geometries=geojson&access_token=${mapboxToken}`;
                    const res = await fetch(url);
                    const data = await res.json();

                    if(data.routes && data.routes.length > 0) {
                        const route = data.routes[0].geometry;
                        const duration = Math.round(data.routes[0].duration / 60); // minutes
                        const distance = (data.routes[0].distance / 1000).toFixed(1); // km
                        
                        if(mapInstance.getSource('route')) {
                            mapInstance.getSource('route').setData(route);
                        } else {
                            mapInstance.addSource('route', { type: 'geojson', data: route });
                            mapInstance.addLayer({
                                id: 'route',
                                type: 'line',
                                source: 'route',
                                layout: { 'line-join': 'round', 'line-cap': 'round' },
                                paint: { 'line-color': '#1976D2', 'line-width': 6 }
                            });
                        }
                        
                        document.getElementById('route-estimation').innerHTML = `
                            <div style="display:flex; align-items:center; gap:8px;">
                                <span><i class="fas fa-car"></i> ${distance} km (${duration} mnt)</span>
                                <button onclick="window.stopNavigation()" style="background:#F44336; color:white; border:none; border-radius:50%; width:24px; height:24px; cursor:pointer; display:flex; align-items:center; justify-content:center;" title="Hentikan Navigasi"><i class="fas fa-times"></i></button>
                            </div>
                        `;
                        document.getElementById('route-estimation').style.display = 'block';

                        if (!isSilentUpdate) {
                            const bounds = new mapboxgl.LngLatBounds();
                            route.coordinates.forEach(c => bounds.extend(c));
                            mapInstance.fitBounds(bounds, { padding: 40 });
                        } else if (isMapFocused) {
                            mapInstance.setCenter([userProfile.longitude, userProfile.latitude]);
                        }
                    }
                } catch(e) {
                    console.error('Error fetching route', e);
                }
            }

            window.closeModal = function(e) {
                if(e && e.target !== document.getElementById('detail-modal') && !e.target.closest('.modal-close')) return;
                document.getElementById('detail-modal').classList.remove('active');
            }

            window.closeFishFarmModal = function(e) {
                if(e && e.target !== document.getElementById('fish-farm-modal') && !e.target.closest('.modal-close')) return;
                document.getElementById('fish-farm-modal').classList.remove('active');
            }

            window.showFishFarmModal = function(id = null) {
                const form = document.getElementById('fish-farm-form');
                form.reset();
                document.getElementById('farm-id').value = '';
                document.getElementById('fish-farm-modal-title').innerText = 'Tambah Tambak';
                
                if (id) {
                    const b = businesses.find(x => x.id == id);
                    if (b) {
                        document.getElementById('fish-farm-modal-title').innerText = 'Edit Tambak';
                        document.getElementById('farm-id').value = b.id;
                        document.getElementById('farm-nama').value = b.nama || '';
                        document.getElementById('farm-alamat').value = b.alamat || '';
                        document.getElementById('farm-jenis').value = b.jenis_ikan || '';
                        document.getElementById('farm-luas').value = b.luas_tambak || '';
                        document.getElementById('farm-bibit').value = b.banyak_bibit || '';
                        document.getElementById('farm-deskripsi').value = b.deskripsi || '';
                        document.getElementById('farm-telepon').value = b.no_telepon || '';
                        
                        let latVal = '', lngVal = '';
                        if(b.lokasi_koordinat) {
                            if(typeof b.lokasi_koordinat === 'string') {
                                try { const p = JSON.parse(b.lokasi_koordinat); latVal = p.lat; lngVal = p.lng; } catch(e){}
                            } else {
                                latVal = b.lokasi_koordinat.lat; lngVal = b.lokasi_koordinat.lng;
                            }
                        }
                        document.getElementById('farm-lat').value = latVal;
                        document.getElementById('farm-lng').value = lngVal;
                    }
                } else {
                    if (userProfile.latitude && userProfile.longitude) {
                        document.getElementById('farm-lat').value = userProfile.latitude.toFixed(6);
                        document.getElementById('farm-lng').value = userProfile.longitude.toFixed(6);
                    }
                }
                
                document.getElementById('fish-farm-modal').classList.add('active');
                
                setTimeout(() => {
                    const latVal = document.getElementById('farm-lat').value;
                    const lngVal = document.getElementById('farm-lng').value;
                    document.getElementById('form-map-container').style.display = 'block';

                    if (!window.farmMapInstance && typeof mapboxToken !== 'undefined' && mapboxToken) {
                        mapboxgl.accessToken = mapboxToken;
                        window.farmMapInstance = new mapboxgl.Map({
                            container: 'form-map-container',
                            style: 'mapbox://styles/mapbox/streets-v12',
                            center: [lngVal || 112.7521, latVal || -7.2575],
                            zoom: (latVal && lngVal) ? 15 : 5
                        });
                        window.farmMapMarker = new mapboxgl.Marker({ color: '#E53935' })
                            .setLngLat([lngVal || 112.7521, latVal || -7.2575])
                            .addTo(window.farmMapInstance);
                    } else if (window.farmMapInstance) {
                        window.farmMapInstance.resize();
                        if (latVal && lngVal) {
                            window.farmMapMarker.setLngLat([lngVal, latVal]);
                            window.farmMapInstance.flyTo({ center: [lngVal, latVal], zoom: 15 });
                        }
                    }
                }, 300);
            }

            window.saveFishFarm = async function(e) {
                e.preventDefault();
                const btn = document.getElementById('btn-save-farm');
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';
                btn.disabled = true;

                const form = document.getElementById('fish-farm-form');
                const formData = new FormData(form);
                const id = formData.get('id');
                formData.delete('id');
                
                const lat = formData.get('lat');
                const lng = formData.get('lng');
                formData.delete('lat');
                formData.delete('lng');
                formData.append('lokasi_koordinat[lat]', lat);
                formData.append('lokasi_koordinat[lng]', lng);

                if (id) {
                    formData.append('_method', 'PUT');
                }

                if (formData.get('foto') && formData.get('foto').size === 0) {
                    formData.delete('foto');
                }

                const endpoint = id ? `/api/fish-farms/${id}` : '/api/fish-farms';

                try {
                    const res = await window.authenticatedFetch(endpoint, {
                        method: 'POST',
                        body: formData
                    });

                    if(res.ok) {
                        Toast.fire({ icon: 'success', title: 'Data tambak berhasil disimpan!' });
                        window.closeFishFarmModal();
                        fetchData();
                    } else {
                        const err = await res.json();
                        showMessage('Gagal', err.message || 'Gagal menyimpan data tambak', 'error');
                    }
                } catch(error) {
                    showMessage('Error', 'Terjadi kesalahan jaringan', 'error');
                } finally {
                    btn.innerHTML = '<i class="fas fa-save"></i> Simpan Tambak';
                    btn.disabled = false;
                }
            }

            window.confirmDeleteFishFarm = function(id) {
                Swal.fire({
                    title: 'Hapus Tambak?',
                    text: "Data tambak yang dihapus tidak dapat dikembalikan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#64748B',
                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal'
                }).then(async (result) => {
                    if (result.isConfirmed) {
                        try {
                            const res = await window.authenticatedFetch(`/api/fish-farms/${id}`, { method: 'DELETE' });
                            if(res.ok) {
                                Toast.fire({ icon: 'success', title: 'Tambak berhasil dihapus!' });
                                fetchData();
                            } else {
                                const err = await res.json();
                                showMessage('Gagal', err.message || 'Gagal menghapus tambak', 'error');
                            }
                        } catch(e) {
                            showMessage('Error', 'Terjadi kesalahan jaringan', 'error');
                        }
                    }
                });
            }

            window.closeAppointmentModal = function(e) {
                if(e && e.target !== document.getElementById('appointment-modal') && !e.target.closest('.modal-close')) return;
                document.getElementById('appointment-modal').classList.remove('active');
            };

            window.openAppointmentModal = function(collectorId, collectorName) {
                if(!businesses || businesses.length === 0) {
                    showMessage('Perhatian', 'Silakan tambahkan data tambak Anda terlebih dahulu di tab Tambak Saya sebelum membuat janji temu.', 'warning');
                    return;
                }
                
                const form = document.getElementById('appointment-form');
                form.reset();
                
                const farmSelect = document.getElementById('appt-farm-id');
                farmSelect.innerHTML = '<option value="">Pilih Tambak</option>';
                businesses.forEach(b => {
                    const opt = document.createElement('option');
                    opt.value = b.id;
                    opt.innerText = b.nama || 'Tambak';
                    farmSelect.appendChild(opt);
                });
                
                const tomorrow = new Date();
                tomorrow.setDate(tomorrow.getDate() + 1);
                document.getElementById('appt-tanggal').valueAsDate = tomorrow;
                
                document.getElementById('appt-collector-id').value = collectorId;
                document.getElementById('appt-collector-name').value = collectorName || `Pengepul #${collectorId}`;
                
                document.getElementById('appointment-modal').classList.add('active');
            };

            window.submitAppointment = async function(e) {
                e.preventDefault();
                const btn = document.getElementById('btn-submit-appt');
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
                btn.disabled = true;

                const payload = {
                    fish_farm_id: document.getElementById('appt-farm-id').value,
                    collector_id: document.getElementById('appt-collector-id').value,
                    tanggal_janji: document.getElementById('appt-tanggal').value,
                    waktu_janji: document.getElementById('appt-waktu').value || '08:00',
                    perkiraan_berat: parseFloat(document.getElementById('appt-berat').value) || 0,
                    pesan_pemilik: document.getElementById('appt-pesan').value
                };

                try {
                    const res = await window.authenticatedFetch('/api/appointments/collector', {
                        method: 'POST',
                        body: JSON.stringify(payload)
                    });

                    if (!res) {
                        showMessage('Kesalahan', 'Sesi login Anda mungkin telah berakhir. Silakan refresh halaman dan login kembali.', 'error');
                        btn.innerHTML = 'Kirim Pengajuan';
                        btn.disabled = false;
                        return;
                    }

                    if (res.ok) {
                        Toast.fire({ icon: 'success', title: 'Janji Temu berhasil dibuat!' });
                        window.closeAppointmentModal();
                        fetchAppointments();
                        const tabBtn = document.querySelector('[data-target="appointments"]');
                        if (tabBtn) tabBtn.click();
                    } else {
                        const err = await res.json();
                        let detail = '';
                        if (err.errors) detail = Object.values(err.errors).map(e => e.join(', ')).join('\\n');
                        showMessage('Gagal', (err.message || 'Gagal membuat janji temu.') + (detail ? '\\n\\n' + detail : ''), 'error');
                    }
                } catch(err) {
                    console.error('submitAppointment error:', err);
                    showMessage('Kesalahan', 'Terjadi kesalahan sistem: ' + (err.message || 'Unknown error'), 'error');
                } finally {
                    btn.innerHTML = 'Kirim Pengajuan';
                    btn.disabled = false;
                }
            };

            window.showFishFarmDetail = function(id) {
                const b = businesses.find(x => x.id == id);
                if(!b) return;

                let fotoDetailHtml = `
                    <div style="width:calc(100% + 48px); height:180px; margin:-24px -24px 20px -24px; background:linear-gradient(135deg, #2E7D32, #1B5E20); display:flex; justify-content:center; align-items:center;">
                        <i class="fas fa-water" style="font-size:64px; color:rgba(255,255,255,0.3);"></i>
                    </div>
                `;
                if(b.foto) {
                    let imgUrl = b.foto.startsWith('http') ? b.foto : '/storage/' + b.foto;
                    fotoDetailHtml = `<img src="${imgUrl}" style="width:calc(100% + 48px); height:180px; margin:-24px -24px 20px -24px; object-fit:cover;" onerror="this.outerHTML='<div style=\\'width:calc(100% + 48px); height:180px; margin:-24px -24px 20px -24px; background:linear-gradient(135deg, #2E7D32, #1B5E20); display:flex; justify-content:center; align-items:center;\\'><i class=\\'fas fa-water\\' style=\\'font-size:64px; color:rgba(255,255,255,0.3);\\'></i></div>'">`;
                }

                let modalHtml = `
                    ${fotoDetailHtml}
                    <div style="margin-bottom:20px;">
                        <h4 style="margin:0; font-size:18px; font-weight:800;">${b.nama || 'Tambak'}</h4>
                        <p style="margin:6px 0 0; font-size:13px; color:#64748B;"><i class="fas fa-map-marker-alt" style="width: 16px;"></i> ${b.alamat || '-'}</p>
                        <p style="margin:6px 0 0; font-size:13px; color:#64748B;"><i class="fas fa-phone" style="width: 16px;"></i> ${b.no_telepon || '-'}</p>
                    </div>
                    
                    <div style="background:#F8FAFC; border-radius:12px; padding:16px; margin-bottom:20px;">
                        <div style="display:flex; justify-content:space-between; margin-bottom:12px; font-size:13px;">
                            <span style="color:#64748B;">Jenis Ikan</span>
                            <span style="font-weight:600; text-align:right;">${b.jenis_ikan || '-'}</span>
                        </div>
                        <div style="display:flex; justify-content:space-between; margin-bottom:12px; font-size:13px;">
                            <span style="color:#64748B;">Luas Tambak</span>
                            <span style="font-weight:600;">${b.luas_tambak ? b.luas_tambak + ' m²' : '-'}</span>
                        </div>
                        <div style="display:flex; justify-content:space-between; margin-bottom:12px; font-size:13px;">
                            <span style="color:#64748B;">Total Bibit</span>
                            <span style="font-weight:600;">${b.banyak_bibit || '-'} ekor</span>
                        </div>
                        <div style="font-size:13px;">
                            <span style="color:#64748B; display:block; margin-bottom:4px;">Deskripsi</span>
                            <p style="margin:0; font-weight:600;">${b.deskripsi || '-'}</p>
                        </div>
                    </div>
                    
                    <div style="display:flex; gap:12px;">
                        <button class="btn-fill" style="flex:1; background:#2E7D32; border-radius:10px;" onclick="document.getElementById('detail-modal').classList.remove('active'); window.showFishFarmModal(${b.id})"><i class="fas fa-edit"></i> Edit Tambak</button>
                    </div>
                `;
                
                document.querySelector('#detail-modal .modal-header h3').innerText = 'Detail Tambak';
                document.getElementById('modal-body').innerHTML = modalHtml;
                document.getElementById('detail-modal').classList.add('active');
            }

            function renderFishFarmCardHtml(b) {
                const name = b.nama || 'Tambak Ikan';
                const address = b.alamat || '-';
                const fishTypes = b.jenis_ikan || 'Campuran';
                const luas = b.luas_tambak ? b.luas_tambak + ' m²' : '-';
                const bibit = b.banyak_bibit ? b.banyak_bibit + ' ekor' : '-';
                const rawFoto = b.foto;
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
                    <div class="appt-card" style="padding: 0; border: 1px solid rgba(46, 125, 50, 0.1); margin-bottom: 16px; background: white; cursor: pointer;" onclick="window.showFishFarmDetail(${b.id})">
                        ${imageHtml}
                        <div style="padding: 14px;">
                            <h4 style="margin: 0 0 4px 0; font-size: 15.5px; font-weight: 800; color: #1A1A2E;">${name}</h4>
                            <p style="margin: 0; font-size: 12px; color: #64748B; display: flex; gap: 4px; align-items: flex-start;">
                                <i class="fas fa-map-marker-alt" style="margin-top: 2px; font-size: 13px;"></i> 
                                <span style="display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">${address}</span>
                            </p>
                            
                            <hr style="border: none; border-top: 1px solid rgba(46, 125, 50, 0.1); margin: 14px 0;">
                            
                            <div class="appt-metrics" style="padding-top: 0; border-top: none; display: flex; flex-wrap: wrap; gap: 8px;">
                                <div class="metric-chip" style="background: rgba(25, 118, 210, 0.05); border-color: rgba(25, 118, 210, 0.1);">
                                    <i class="fas fa-fish" style="color:#1976D2;"></i>
                                    <div class="metric-text"><span class="label">Jenis Ikan</span><span class="val" style="color: #1976D2;">${fishTypes}</span></div>
                                </div>
                                <div class="metric-chip" style="background: rgba(46, 125, 50, 0.05); border-color: rgba(46, 125, 50, 0.1);">
                                    <i class="fas fa-expand-arrows-alt" style="color:#2E7D32;"></i>
                                    <div class="metric-text"><span class="label">Luas</span><span class="val">${luas}</span></div>
                                </div>
                                <div class="metric-chip" style="background: rgba(239, 108, 0, 0.05); border-color: rgba(239, 108, 0, 0.1);">
                                    <i class="fas fa-seedling" style="color:#EF6C00;"></i>
                                    <div class="metric-text"><span class="label">Total Bibit</span><span class="val">${bibit}</span></div>
                                </div>
                            </div>
                            
                            <div class="appt-actions" style="margin-top: 14px; padding-top: 14px; border-top: 1px solid rgba(46, 125, 50, 0.1); display: flex; gap: 8px;">
                                <button class="btn-fill" style="flex: 2; padding: 11px; border-radius: 10px; background: #2E7D32; color: white; border: none; font-weight: 700; font-size: 13px; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 6px; box-shadow: none;" onclick="event.stopPropagation(); window.showFishFarmDetail(${b.id})">
                                    <i class="fas fa-eye" style="font-size: 14px;"></i> Detail
                                </button>
                                <button class="btn-outline" style="flex: 1; padding: 11px; border-radius: 10px; background: transparent; color: #2E7D32; border: 1px solid #2E7D32; font-weight: 700; font-size: 13px; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 6px;" onclick="event.stopPropagation(); window.showFishFarmModal(${b.id})">
                                    <i class="fas fa-edit" style="font-size: 14px;"></i> Edit
                                </button>
                                <button class="btn-outline" style="padding: 11px 14px; border-radius: 10px; background: transparent; color: #F44336; border: 1px solid #F44336; cursor: pointer; display: flex; align-items: center; justify-content: center;" onclick="event.stopPropagation(); window.confirmDeleteFishFarm(${b.id})">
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
                        const name = (b.nama || '').toLowerCase();
                        const addr = (b.alamat || '').toLowerCase();
                        return name.includes(query) || addr.includes(query);
                    });
                }

                if(filtered.length === 0) {
                    area.innerHTML = `
                        <div class="empty-state">
                            <div class="empty-icon" style="background:#E8F5E9; color:#2E7D32;"><i class="fas fa-water"></i></div>
                            <h3>Belum Ada Tambak</h3>
                            <p>Anda belum menambahkan data tambak Anda.</p>
                            <button class="btn-warning" onclick="window.showFishFarmModal()"><i class="fas fa-plus"></i> Tambah Tambak</button>
                        </div>
                    `;
                } else {
                    area.innerHTML = filtered.map(b => renderFishFarmCardHtml(b)).join('');
                }
            }

            fetchData();
        });
    </script>
</body>
</html>
