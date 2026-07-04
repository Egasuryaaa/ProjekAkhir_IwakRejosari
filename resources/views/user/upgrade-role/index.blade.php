<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Jadi Penjual - IwakMart</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: #F0F8FF;
            color: #333;
            line-height: 1.6;
        }
        
        .header {
            background: linear-gradient(135deg, #1565C0 0%, #0D47A1 50%, #002171 100%);
            color: white;
            padding: 16px 20px;
            display: flex;
            align-items: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .back-btn {
            background: rgba(255,255,255,0.15);
            border: none;
            color: white;
            width: 36px;
            height: 36px;
            border-radius: 12px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            transition: all 0.2s;
        }
        .back-btn:hover { background: rgba(255,255,255,0.25); }
        .header-title { font-size: 18px; font-weight: 600; }
        
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 24px 20px;
        }
        
        .card {
            background: white;
            border-radius: 20px;
            padding: 24px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }
        
        .status-card {
            background: linear-gradient(135deg, #FFB300, #FF9800);
            color: white;
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 24px;
            display: none;
        }
        .status-card h4 { margin-bottom: 8px; font-size: 18px; display: flex; align-items: center; gap: 8px; }
        .status-card p { font-size: 14px; opacity: 0.9; margin: 0; }
        
        .form-group { margin-bottom: 16px; }
        .form-label {
            display: block;
            font-size: 13px;
            color: #666;
            font-weight: 500;
            margin-bottom: 8px;
        }
        .form-control {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #E0E0E0;
            border-radius: 12px;
            font-family: inherit;
            font-size: 14px;
            transition: all 0.2s;
        }
        .form-control:focus {
            border-color: #1976D2;
            outline: none;
            box-shadow: 0 0 0 3px rgba(25,118,210,0.1);
        }
        
        .image-upload-box {
            border: 2px dashed #BBDEFB;
            border-radius: 16px;
            padding: 24px;
            text-align: center;
            background: #F8FBFF;
            cursor: pointer;
            transition: all 0.2s;
            position: relative;
            overflow: hidden;
        }
        .image-upload-box:hover { border-color: #1976D2; background: #F0F8FF; }
        .upload-icon { font-size: 32px; color: #1976D2; margin-bottom: 12px; }
        .upload-text { font-size: 14px; color: #1976D2; font-weight: 500; }
        .upload-hint { font-size: 12px; color: #666; margin-top: 4px; }
        
        .preview-img {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            object-fit: cover;
            display: none;
        }
        
        .submit-btn {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #1976D2, #1565C0);
            color: white;
            border: none;
            border-radius: 14px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 8px 16px rgba(25,118,210,0.2);
            transition: all 0.2s;
            margin-top: 24px;
        }
        .submit-btn:hover { transform: translateY(-2px); box-shadow: 0 10px 20px rgba(25,118,210,0.3); }
        .submit-btn:disabled { background: #90CAF9; cursor: not-allowed; transform: none; box-shadow: none; }
        
        .loading-overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(255,255,255,0.8);
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            z-index: 1000;
            display: none;
        }
        .spinner {
            width: 40px; height: 40px;
            border: 4px solid #F0F8FF;
            border-top: 4px solid #1976D2;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-bottom: 16px;
        }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
    </style>
</head>
<body>

    <div class="header">
        <button class="back-btn" onclick="window.history.back()">
            <i class="fas fa-arrow-left"></i>
        </button>
        <div class="header-title">Daftar Jadi Penjual</div>
    </div>

    <div class="container" id="mainContainer" style="display:none;">
        <div class="status-card" id="pendingCard">
            <h4><i class="fas fa-clock"></i> Pengajuan Sedang Diproses</h4>
            <p>Pengajuan Anda sebagai penjual sedang diperiksa oleh tim admin kami. Mohon tunggu proses verifikasi selesai.</p>
        </div>

        <form id="upgradeForm" onsubmit="submitUpgrade(event)">
            <div class="card">
                <h3 style="margin-bottom:20px; color:#0D47A1; font-size:16px;">Informasi Pribadi</h3>
                
                <div class="form-group">
                    <label class="form-label">Nama Lengkap Sesuai KTP</label>
                    <input type="text" id="namaLengkap" class="form-control" placeholder="Masukkan nama lengkap" required>
                </div>
                <div class="form-group">
                    <label class="form-label">NIK (Nomor Induk Kependudukan)</label>
                    <input type="number" id="nik" class="form-control" placeholder="Masukkan 16 digit NIK" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Nomor Telepon / WhatsApp</label>
                    <input type="tel" id="noTelepon" class="form-control" placeholder="Contoh: 081234567890" required>
                </div>
            </div>

            <div class="card">
                <h3 style="margin-bottom:20px; color:#0D47A1; font-size:16px;">Informasi Toko</h3>
                
                <div class="form-group">
                    <label class="form-label">Nama Toko</label>
                    <input type="text" id="namaToko" class="form-control" placeholder="Nama toko Anda di IwakMart" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Provinsi</label>
                    <input type="text" id="provinsi" class="form-control" placeholder="Masukkan provinsi" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Kota / Kabupaten</label>
                    <input type="text" id="kota" class="form-control" placeholder="Masukkan kota/kabupaten" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Kecamatan</label>
                    <input type="text" id="kecamatan" class="form-control" placeholder="Masukkan kecamatan" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Kode Pos</label>
                    <input type="number" id="kodePos" class="form-control" placeholder="Contoh: 12345" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Alamat Lengkap</label>
                    <textarea id="alamat" class="form-control" rows="3" placeholder="Nama jalan, gedung, nomor rumah, RT/RW" required></textarea>
                </div>
            </div>

            <div class="card">
                <h3 style="margin-bottom:20px; color:#0D47A1; font-size:16px;">Verifikasi Identitas</h3>
                
                <div class="form-group">
                    <label class="form-label">Foto KTP</label>
                    <div class="image-upload-box" onclick="document.getElementById('fotoKtp').click()">
                        <i class="fas fa-id-card upload-icon"></i>
                        <div class="upload-text">Klik untuk Upload KTP</div>
                        <div class="upload-hint">Pastikan foto KTP terlihat jelas dan terbaca</div>
                        <img id="ktpPreview" class="preview-img">
                        <input type="file" id="fotoKtp" accept="image/*" style="display:none;" onchange="previewImage(this, 'ktpPreview')" required>
                    </div>
                </div>

                <div class="form-group" style="margin-top: 24px;">
                    <label class="form-label">Foto Wajah Selfie (Beserta KTP)</label>
                    <div class="image-upload-box" onclick="document.getElementById('fotoWajah').click()">
                        <i class="fas fa-camera upload-icon"></i>
                        <div class="upload-text">Klik untuk Upload Selfie</div>
                        <div class="upload-hint">Pastikan wajah dan KTP terlihat jelas</div>
                        <img id="wajahPreview" class="preview-img">
                        <input type="file" id="fotoWajah" accept="image/*" style="display:none;" onchange="previewImage(this, 'wajahPreview')" required>
                    </div>
                </div>
            </div>

            <button type="submit" class="submit-btn" id="submitBtn">Kirim Pengajuan</button>
        </form>
    </div>

    <div class="loading-overlay" id="loadingOverlay">
        <div class="spinner"></div>
        <div style="color:#1976D2; font-weight:600;">Memproses...</div>
    </div>

    <script>
        function getToken() { return localStorage.getItem('auth_token') || sessionStorage.getItem('auth_token'); }

        document.addEventListener('DOMContentLoaded', () => {
            if(!getToken()) {
                window.location.href = '/login';
                return;
            }
            checkStatus();
        });

        async function checkStatus() {
            try {
                const res = await fetch('/api/role-upgrade-requests/status', {
                    headers: { 'Authorization': 'Bearer ' + getToken(), 'Accept': 'application/json' }
                });
                
                if(res.ok) {
                    const data = await res.json();
                    document.getElementById('mainContainer').style.display = 'block';
                    
                    if(data.has_pending) {
                        document.getElementById('pendingCard').style.display = 'block';
                        document.getElementById('upgradeForm').style.display = 'none';
                    }
                }
            } catch(e) {
                console.error(e);
            }
        }

        function previewImage(input, previewId) {
            if(input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = document.getElementById(previewId);
                    img.src = e.target.result;
                    img.style.display = 'block';
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        async function submitUpgrade(e) {
            e.preventDefault();
            
            const fotoKtp = document.getElementById('fotoKtp').files[0];
            const fotoWajah = document.getElementById('fotoWajah').files[0];
            
            if(!fotoKtp || !fotoWajah) {
                alert('Mohon upload foto KTP dan wajah Anda');
                return;
            }

            document.getElementById('loadingOverlay').style.display = 'flex';
            
            try {
                const formData = new FormData();
                formData.append('requested_role', 'penjual_biasa');
                formData.append('nama_lengkap', document.getElementById('namaLengkap').value);
                formData.append('nik', document.getElementById('nik').value);
                formData.append('nama_toko', document.getElementById('namaToko').value);
                formData.append('alamat', document.getElementById('alamat').value);
                
                let kotaStr = document.getElementById('kota').value;
                if(document.getElementById('kecamatan').value) kotaStr += ', Kec. ' + document.getElementById('kecamatan').value;
                if(document.getElementById('kodePos').value) kotaStr += ' ' + document.getElementById('kodePos').value;
                formData.append('kota', kotaStr);
                
                formData.append('provinsi', document.getElementById('provinsi').value);
                formData.append('no_telepon', document.getElementById('noTelepon').value);
                
                formData.append('foto_ktp', fotoKtp);
                formData.append('foto_wajah', fotoWajah);

                const res = await fetch('/api/role-upgrade-requests', {
                    method: 'POST',
                    headers: { 'Authorization': 'Bearer ' + getToken(), 'Accept': 'application/json' },
                    body: formData
                });
                
                if(res.ok) {
                    alert('Pengajuan berhasil dikirim! Silakan tunggu verifikasi admin.');
                    window.location.reload();
                } else {
                    const data = await res.json();
                    alert(data.message || 'Gagal mengirim pengajuan');
                }
            } catch(e) {
                alert('Terjadi kesalahan koneksi');
            } finally {
                document.getElementById('loadingOverlay').style.display = 'none';
            }
        }
    </script>
</body>
</html>
