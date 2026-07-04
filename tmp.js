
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
                        window.authenticatedFetch('/api/appointments/collector?role_context=petani_tambak'),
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

                    renderDashboard();
                    renderAppointments();
                    renderCollectors();
                    renderBusinesses();
                } catch(e) { console.error(e); }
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
                
                const berat = a.perkiraan_berat || a.estimasi_berat;
                const estimasi = berat ? berat + ' kg' : '-';
                
                const ikan = a.fish_farm?.jenis_ikan || a.jenis_ikan || 'Sesuai Tambak';
                const alamat = a.fish_farm?.alamat || a.lokasi || '-';
                const collectorName = a.collector?.business_name || a.collector?.nama_usaha || a.pengepul?.business_name || a.pengepul?.name || a.pengepul?.nama || 'Pengepul';
                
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
                if(!confirm('Apakah Anda yakin ingin melakukan aksi ini?')) return;
                
                let endpoint = '';
                let method = 'POST';
                let body = {};

                if(action === 'terima') {
                    endpoint = `/api/appointments/${id}/respond`;
                    body = { accept: true };
                } else if(action === 'tolak') {
                    endpoint = `/api/appointments/${id}/respond`;
                    body = { accept: false, note: 'Ditolak oleh Petani Tambak' };
                } else if(action === 'selesai') {
                    endpoint = `/api/appointments/${id}/complete`;
                }

                try {
                    const res = await window.authenticatedFetch(endpoint, {
                        method: method,
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(body)
                    });
                    if(res.ok) {
                        alert('Berhasil memperbarui janji temu!');
                        fetchData();
                    } else {
                        alert('Gagal memperbarui janji temu.');
                    }
                } catch(e) {
                    console.error(e);
                    alert('Terjadi kesalahan koneksi.');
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
                    busArea.innerHTML = `
                        <div class="business-card">
                            <div class="bus-header">
                                <div class="bus-icon" style="background:#E8F5E9; color:#2E7D32;"><i class="fas fa-water"></i></div>
                                <div class="bus-info">
                                    <h4>${b.nama || 'Tambak'}</h4>
                                    <p>${b.deskripsi || 'Tambak Ikan'}</p>
                                </div>
                                <div class="bus-status" style="background:#2E7D32; color:white; padding:4px 10px; border-radius:20px; font-size:11px; font-weight:800;">AKTIF</div>
                            </div>
                            <div class="bus-address"><i class="fas fa-map-marker-alt"></i> ${b.alamat || '-'}</div>
                            <div style="display:flex; gap:12px; margin-top:12px; font-size:12px; color:#64748B;">
                                <div><i class="fas fa-fish"></i> ${b.jenis_ikan || '-'}</div>
                                <div><i class="fas fa-expand-arrows-alt"></i> ${b.luas_tambak ? b.luas_tambak+' m²' : '-'}</div>
                            </div>
                        </div>
                    `;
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
                    let imgUrl = f.foto.startsWith('http') ? f.foto : '/storage/api/images/' + f.foto;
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
                <div class="appt-card" style="padding:0; border-radius:20px; overflow:hidden; border: 1px solid rgba(21, 101, 192, 0.1); box-shadow: 0 5px 14px rgba(21, 101, 192, 0.04); background:white; margin-bottom:16px;">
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
                            <button style="flex:2; background:#1565C0; color:white; border:none; border-radius:10px; padding:11px; font-weight:700; font-size:13px; cursor:pointer; display:flex; justify-content:center; align-items:center; gap:6px;" onclick="showDetail(${f.id})">
                                <i class="fas fa-calendar-alt"></i> Buat Janji
                            </button>
                            ${isNearest ? `
                                <button style="flex:1; background:white; color:#303F9F; border:1px solid #303F9F; border-radius:10px; padding:11px; font-weight:700; cursor:pointer; display:flex; justify-content:center; align-items:center;" onclick="window.triggerDrawRoute(${f.id})" title="Rute Lokasi">
                                    <i class="fas fa-directions" style="font-size:15px;"></i>
                                </button>
                            ` : ''}
                            <button style="flex:1; background:white; color:#2E7D32; border:1px solid #2E7D32; border-radius:10px; padding:11px; font-weight:700; cursor:pointer; display:flex; justify-content:center; align-items:center;" onclick="window.open('${waUrl}', '_blank')" title="Hubungi WA">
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

                        markersArray.forEach(m => m.remove());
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
                                const marker = new mapboxgl.Marker({ color: '#1565C0' }).setLngLat([cLng, cLat]).setPopup(popup).addTo(mapInstance);
                                markersArray.push(marker);
                                bounds.extend([cLng, cLat]);
                                hasMarkers = true;
                            }
                        });

                        if (userProfile?.latitude && userProfile?.longitude) {
                            const userEl = document.createElement('div');
                            userEl.style.cssText = 'width:20px;height:20px;background:#1976D2;border:3px solid white;border-radius:50%;box-shadow:0 0 10px rgba(0,0,0,0.5);';
                            userEl.title = 'Lokasi Anda';
                            globalUserMarker = new mapboxgl.Marker(userEl).setLngLat([userProfile.longitude, userProfile.latitude]).setPopup(new mapboxgl.Popup({ offset: 25 }).setHTML('<b>Lokasi Anda</b>')).addTo(mapInstance);
                            markersArray.push(globalUserMarker);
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

                let modalHtml = `
                    <div style="display:flex; align-items:center; gap:16px; margin-bottom:20px;">
                        <div style="width:60px; height:60px; background:#E3F2FD; color:#1976D2; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:24px;">
                            <i class="fas fa-store"></i>
                        </div>
                        <div>
                            <h4 style="margin:0; font-size:16px; font-weight:700;">${collector.business_name || collector.nama_usaha || collector.nama || 'Pengepul'}</h4>
                            <p style="margin:4px 0 0; font-size:13px; color:#64748B;"><i class="fas fa-map-marker-alt"></i> ${collector.address || collector.alamat || '-'}</p>
                            <p style="margin:4px 0 0; font-size:12px; color:#F57C00; font-weight:600;"><i class="fas fa-star"></i> ${collector.rating_count && collector.rating_count > 0 ? Number(collector.appointments_avg_rating || 0).toFixed(1) + ' (' + collector.rating_count + ' Ulasan)' : 'Belum ada rating'}</p>
                        </div>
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
            }

            window.triggerDrawRoute = function(id) {
                let c = collectors.find(c => c.id == id);
                if(!c) c = nearestCollectors.find(c => c.id == id);
                if(c && window.drawRouteTo) window.drawRouteTo(c);
            }

            window.drawRouteTo = async function(collector, isSilentUpdate = false) {
                if(!mapInstance || !mapboxToken || !userProfile?.latitude || !userProfile?.longitude) return;
                
                window.activeRouteCollector = collector;
                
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
                        } else {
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

                    if (res.ok) {
                        Toast.fire({ icon: 'success', title: 'Janji Temu berhasil dibuat!' });
                        window.closeAppointmentModal();
                        fetchAppointments();
                        document.querySelector('[data-tab="appointments"]').click();
                    } else {
                        const err = await res.json();
                        showMessage('Gagal', err.message || 'Gagal membuat janji temu.', 'error');
                    }
                } catch(err) {
                    console.error(err);
                    showMessage('Kesalahan', 'Terjadi kesalahan sistem.', 'error');
                } finally {
                    btn.innerHTML = 'Kirim Pengajuan';
                    btn.disabled = false;
                }
            };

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
                    area.innerHTML = filtered.map(b => `
                        <div class="business-card" style="border:1px solid #E2E8F0; box-shadow: 0 4px 6px rgba(0,0,0,0.02); transition: transform 0.2s, box-shadow 0.2s;" onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 8px 15px rgba(0,0,0,0.05)';" onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 4px 6px rgba(0,0,0,0.02)';">
                            <div class="bus-header" style="border-bottom: 1px solid #F1F5F9; padding-bottom:12px; margin-bottom:12px;">
                                <div class="bus-icon" style="background:#E8F5E9; color:#2E7D32;"><i class="fas fa-water"></i></div>
                                <div class="bus-info">
                                    <h4 style="color:#1E293B; font-weight:800;">${b.nama || 'Tambak'}</h4>
                                    <p style="color:#64748B;"><i class="fas fa-map-marker-alt" style="margin-right:4px;"></i> ${b.alamat || '-'}</p>
                                </div>
                                <div class="bus-status" style="background:#E8F5E9; color:#2E7D32; padding:4px 10px; border-radius:20px; font-size:11px; font-weight:800;">AKTIF</div>
                            </div>
                            <div style="display:flex; justify-content:space-between; gap:12px; margin-bottom:16px;">
                                <div style="flex:1; background:#F8FAFC; padding:10px; border-radius:10px; text-align:center;">
                                    <div style="font-size:11px; color:#64748B; margin-bottom:4px; font-weight:600;">Jenis Ikan</div>
                                    <div style="font-size:13px; color:#2E7D32; font-weight:700;">${b.jenis_ikan || '-'}</div>
                                </div>
                                <div style="flex:1; background:#F8FAFC; padding:10px; border-radius:10px; text-align:center;">
                                    <div style="font-size:11px; color:#64748B; margin-bottom:4px; font-weight:600;">Luas (m²)</div>
                                    <div style="font-size:13px; color:#1E88E5; font-weight:700;">${b.luas_tambak || '-'}</div>
                                </div>
                                <div style="flex:1; background:#F8FAFC; padding:10px; border-radius:10px; text-align:center;">
                                    <div style="font-size:11px; color:#64748B; margin-bottom:4px; font-weight:600;">Bibit</div>
                                    <div style="font-size:13px; color:#7CB342; font-weight:700;">${b.banyak_bibit || '-'}</div>
                                </div>
                            </div>
                            <div style="display:flex; gap:8px;">
                                <button class="btn-outline" style="flex:1; color:#1E293B; border-color:#CBD5E1; display:flex; align-items:center; justify-content:center; gap:6px; font-weight:600;" onclick="window.showFishFarmModal(${b.id})"><i class="fas fa-edit"></i> Edit</button>
                                <button class="btn-outline" style="flex:1; color:#DC2626; border-color:#FECACA; background:#FEF2F2; display:flex; align-items:center; justify-content:center; gap:6px; font-weight:600;" onclick="window.confirmDeleteFishFarm(${b.id})"><i class="fas fa-trash"></i> Hapus</button>
                            </div>
                        </div>
                    `).join('');
                }
            }

            fetchData();
        });
    