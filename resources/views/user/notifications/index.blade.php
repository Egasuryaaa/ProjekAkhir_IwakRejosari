<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Notifikasi - IwakMart</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: #F0F8FF;
            min-height: 100vh;
        }

        /* Header Styling */
        .header {
            background: linear-gradient(135deg, #1565C0 0%, #0D47A1 50%, #002171 100%);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
            padding: 24px;
            position: relative;
            z-index: 10;
        }

        .header-content {
            max-width: 800px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .back-btn, .action-btn {
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.3);
            width: 36px;
            height: 36px;
            border-radius: 12px;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
        }

        .back-btn:hover, .action-btn:hover {
            background: rgba(255, 255, 255, 0.25);
            color: white;
        }

        .header-title-wrapper {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .header-title {
            color: white;
            font-size: 24px;
            font-weight: 700;
            margin: 0;
        }

        .unread-badge {
            background-color: #FF5722;
            color: white;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 700;
            box-shadow: 0 2px 8px rgba(255, 87, 34, 0.4);
            display: none;
        }

        /* Content Area */
        .content-container {
            max-width: 800px;
            margin: 0 auto;
            padding-bottom: 40px;
        }

        /* Empty State */
        .empty-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 60px 20px;
            text-align: center;
            display: none;
            animation: fadeIn 0.5s ease;
        }

        .empty-icon-wrapper {
            background: rgba(25, 118, 210, 0.1);
            padding: 32px;
            border-radius: 50%;
            margin-bottom: 24px;
        }

        .empty-icon {
            font-size: 64px;
            color: #1976D2;
        }

        .empty-title {
            font-size: 20px;
            font-weight: 700;
            color: #0D47A1;
            margin-bottom: 12px;
        }

        .empty-desc {
            font-size: 14px;
            color: #666;
            line-height: 1.5;
        }

        /* Sections */
        .notification-section {
            background: white;
            border-radius: 16px;
            margin: 20px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            animation: slideUp 0.5s ease;
            display: none;
        }

        .section-header {
            background: rgba(25, 118, 210, 0.05);
            padding: 12px 20px;
            border-bottom: 1px solid rgba(25, 118, 210, 0.1);
        }

        .section-title {
            color: #0D47A1;
            font-size: 16px;
            font-weight: 700;
            margin: 0;
        }

        /* Notification Item */
        .notification-item {
            padding: 20px;
            border-bottom: 1px solid rgba(0,0,0,0.05);
            display: flex;
            gap: 16px;
            cursor: pointer;
            transition: background 0.2s;
            position: relative;
        }

        .notification-item:last-child {
            border-bottom: none;
        }

        .notification-item:hover {
            background: #F8FBFF;
        }

        .notification-item.unread {
            background: #F0F8FF;
        }

        .notification-icon-wrapper {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .notification-icon-wrapper i {
            color: white;
            font-size: 20px;
        }

        .notification-content {
            flex: 1;
        }

        .notification-title-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 6px;
        }

        .notification-title {
            color: #0D47A1;
            font-size: 15px;
            margin: 0;
            padding-right: 12px;
        }

        .notification-item.unread .notification-title {
            font-weight: 700;
        }

        .notification-item.read .notification-title {
            font-weight: 600;
        }

        .unread-dot {
            width: 8px;
            height: 8px;
            background: #1976D2;
            border-radius: 50%;
            margin-top: 6px;
            flex-shrink: 0;
        }

        .notification-text {
            color: #555;
            font-size: 14px;
            line-height: 1.5;
            margin-bottom: 10px;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .notification-meta {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .notification-type-badge {
            background: rgba(25, 118, 210, 0.1);
            color: #1976D2;
            padding: 4px 8px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 600;
        }

        .notification-time {
            display: flex;
            align-items: center;
            gap: 4px;
            color: #888;
            font-size: 12px;
        }

        /* Type Colors */
        .type-pesanan { background-color: #4CAF50; }
        .type-pembayaran { background-color: #2196F3; }
        .type-pengiriman { background-color: #FF9800; }
        .type-janji_temu { background-color: #9C27B0; }
        .type-promo { background-color: #E91E63; }
        .type-default { background-color: #1976D2; }

        /* Loader */
        .loader-container {
            display: flex;
            justify-content: center;
            padding: 60px 0;
        }

        .spinner {
            width: 40px;
            height: 40px;
            border: 4px solid rgba(25, 118, 210, 0.2);
            border-left-color: #1976D2;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin { 100% { transform: rotate(360deg); } }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes slideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

        @media (max-width: 600px) {
            .header { padding: 16px; }
            .header-title { font-size: 20px; }
            .notification-section { margin: 16px; border-radius: 12px; }
            .notification-item { padding: 16px; }
        }
    </style>
</head>
<body>

    <div class="header">
        <div class="header-content">
            <div class="header-left">
                <a href="/fishmarket" class="back-btn">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <div class="header-title-wrapper">
                    <h1 class="header-title">Notifikasi</h1>
                    <span class="unread-badge" id="unreadBadge">0</span>
                </div>
            </div>
            <button class="action-btn" id="markAllReadBtn" title="Tandai semua sudah dibaca" style="display: none;" onclick="markAllAsRead()">
                <i class="fas fa-check-double"></i>
            </button>
        </div>
    </div>

    <div class="content-container">
        <!-- Loader -->
        <div class="loader-container" id="loader">
            <div class="spinner"></div>
        </div>

        <!-- Empty State -->
        <div class="empty-state" id="emptyState">
            <div class="empty-icon-wrapper">
                <i class="far fa-bell empty-icon"></i>
            </div>
            <h2 class="empty-title">Belum ada notifikasi</h2>
            <p class="empty-desc">Notifikasi Anda akan muncul di sini<br>ketika ada update terbaru</p>
        </div>

        <!-- Notifications Content -->
        <div id="notificationsContent">
            <!-- Hari Ini Section -->
            <div class="notification-section" id="sectionToday">
                <div class="section-header">
                    <h3 class="section-title">Hari Ini</h3>
                </div>
                <div class="section-list" id="listToday"></div>
            </div>

            <!-- Kemarin Section -->
            <div class="notification-section" id="sectionYesterday">
                <div class="section-header">
                    <h3 class="section-title">Kemarin</h3>
                </div>
                <div class="section-list" id="listYesterday"></div>
            </div>

            <!-- Lebih Lama Section -->
            <div class="notification-section" id="sectionOlder">
                <div class="section-header">
                    <h3 class="section-title">Lebih Lama</h3>
                </div>
                <div class="section-list" id="listOlder"></div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="/js/auth.js"></script>
    <script>
        let notifications = [];
        let unreadCount = 0;

        document.addEventListener('DOMContentLoaded', () => {
            fetchNotifications();
        });

        async function fetchNotifications() {
            showLoader(true);
            
            try {
                // Assuming standard authenticated fetch utility
                const response = await authenticatedFetch('/api/notifications');
                if (response && response.ok) {
                    const data = await response.json();
                    if (data.success && data.data) {
                        // Support different response structures depending on pagination
                        const rawNotifs = data.data.notifications?.data || data.data.notifications || [];
                        notifications = Array.isArray(rawNotifs) ? rawNotifs : [];
                        unreadCount = data.data.unread_count || 0;
                        renderNotifications();
                    } else {
                        throw new Error(data.message || 'Format data tidak valid');
                    }
                } else {
                    throw new Error('Gagal mengambil data dari server');
                }
            } catch (error) {
                console.error('Fetch error:', error);
                // For development/demo if API fails, render empty or mock data
                renderNotifications();
            } finally {
                showLoader(false);
            }
        }

        async function markAsRead(id) {
            const notif = notifications.find(n => n.id === id);
            if (notif && notif.is_read) return; // Already read
            
            try {
                const response = await authenticatedFetch(`/api/notifications/${id}`, {
                    method: 'PUT'
                });
                if (response && response.ok) {
                    if (notif) {
                        notif.is_read = true;
                        if (unreadCount > 0) unreadCount--;
                        renderNotifications();
                    }
                }
            } catch (e) {
                console.error('Error mark as read:', e);
            }
        }

        async function markAllAsRead() {
            try {
                const response = await authenticatedFetch('/api/notifications/mark-all-as-read', {
                    method: 'PUT'
                });
                if (response && response.ok) {
                    notifications.forEach(n => n.is_read = true);
                    unreadCount = 0;
                    renderNotifications();
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000,
                        icon: 'success',
                        title: 'Semua notifikasi telah dibaca'
                    });
                }
            } catch (e) {
                console.error('Error mark all read:', e);
            }
        }

        function renderNotifications() {
            // Update Header Badges
            const badge = document.getElementById('unreadBadge');
            const markAllBtn = document.getElementById('markAllReadBtn');
            const emptyState = document.getElementById('emptyState');
            
            if (unreadCount > 0) {
                badge.textContent = unreadCount;
                badge.style.display = 'inline-block';
                markAllBtn.style.display = 'flex';
            } else {
                badge.style.display = 'none';
                markAllBtn.style.display = 'none';
            }

            if (notifications.length === 0) {
                emptyState.style.display = 'flex';
                document.getElementById('sectionToday').style.display = 'none';
                document.getElementById('sectionYesterday').style.display = 'none';
                document.getElementById('sectionOlder').style.display = 'none';
                return;
            } else {
                emptyState.style.display = 'none';
            }

            // Categorize by date
            const today = [];
            const yesterday = [];
            const older = [];
            
            const now = new Date();
            const todayStr = `${now.getFullYear()}-${now.getMonth()}-${now.getDate()}`;
            
            const yDate = new Date(now);
            yDate.setDate(yDate.getDate() - 1);
            const yestStr = `${yDate.getFullYear()}-${yDate.getMonth()}-${yDate.getDate()}`;

            notifications.forEach(n => {
                const date = new Date(n.created_at);
                const dateStr = `${date.getFullYear()}-${date.getMonth()}-${date.getDate()}`;
                
                if (dateStr === todayStr) today.push(n);
                else if (dateStr === yestStr) yesterday.push(n);
                else older.push(n);
            });

            // Render Today
            renderList('Today', today);
            // Render Yesterday
            renderList('Yesterday', yesterday);
            // Render Older
            renderList('Older', older);
        }

        function renderList(sectionSuffix, list) {
            const sectionEl = document.getElementById(`section${sectionSuffix}`);
            const listEl = document.getElementById(`list${sectionSuffix}`);
            
            if (list.length === 0) {
                sectionEl.style.display = 'none';
                return;
            }
            
            sectionEl.style.display = 'block';
            let html = '';
            
            list.forEach(n => {
                const isReadClass = n.is_read ? 'read' : 'unread';
                const typeInfo = getTypeInfo(n.jenis);
                const timeAgoStr = n.time_ago || formatTimeAgo(n.created_at);
                const titleText = n.judul || 'Notifikasi';
                const bodyText = n.isi || '';
                
                html += `
                    <div class="notification-item ${isReadClass}" onclick="markAsRead(${n.id})">
                        <div class="notification-icon-wrapper ${typeInfo.colorClass}">
                            <i class="fas ${typeInfo.icon}"></i>
                        </div>
                        <div class="notification-content">
                            <div class="notification-title-row">
                                <h4 class="notification-title">${titleText}</h4>
                                ${n.is_read ? '' : '<div class="unread-dot"></div>'}
                            </div>
                            <div class="notification-text">${bodyText}</div>
                            <div class="notification-meta">
                                <span class="notification-type-badge">${n.type_text || typeInfo.label}</span>
                                <div class="notification-time">
                                    <i class="far fa-clock"></i>
                                    <span>${timeAgoStr}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            });
            
            listEl.innerHTML = html;
        }

        function getTypeInfo(type) {
            const t = (type || '').toLowerCase();
            switch (t) {
                case 'pesanan': return { icon: 'fa-shopping-bag', colorClass: 'type-pesanan', label: 'Pesanan' };
                case 'pembayaran': return { icon: 'fa-credit-card', colorClass: 'type-pembayaran', label: 'Pembayaran' };
                case 'pengiriman': return { icon: 'fa-truck', colorClass: 'type-pengiriman', label: 'Pengiriman' };
                case 'janji_temu': return { icon: 'fa-calendar-alt', colorClass: 'type-janji_temu', label: 'Janji Temu' };
                case 'promo': return { icon: 'fa-tag', colorClass: 'type-promo', label: 'Promo' };
                default: return { icon: 'fa-bell', colorClass: 'type-default', label: 'Sistem' };
            }
        }

        function formatTimeAgo(dateStr) {
            if (!dateStr) return '';
            try {
                const date = new Date(dateStr);
                const now = new Date();
                const diffMs = now - date;
                const diffMins = Math.floor(diffMs / 60000);
                const diffHrs = Math.floor(diffMins / 60);
                const diffDays = Math.floor(diffHrs / 24);

                if (diffDays > 0) {
                    if (diffDays === 1) return 'Kemarin';
                    if (diffDays < 7) return `${diffDays} hari yang lalu`;
                    return date.toLocaleDateString('id-ID');
                }
                if (diffHrs > 0) return `${diffHrs}j yang lalu`;
                if (diffMins > 0) return `${diffMins}m yang lalu`;
                return 'Baru saja';
            } catch (e) {
                return '';
            }
        }

        function showLoader(show) {
            document.getElementById('loader').style.display = show ? 'flex' : 'none';
        }
    </script>
</body>
</html>
