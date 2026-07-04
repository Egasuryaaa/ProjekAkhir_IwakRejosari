# Migration Maintenance Guide

Dokumen ini dipakai sebagai panduan cepat agar migration mudah dibaca, mudah dirapikan, dan mudah ditelusuri saat ada masalah.

## 1) Peta Migration Per Domain

### A. Core Laravel
- 0001_01_01_000000_create_users_table.php
- 0001_01_01_000001_create_cache_table.php
- 0001_01_01_000002_create_jobs_table.php
- 2025_05_13_122214_create_personal_access_tokens_table.php

Fungsi: tabel dasar user, session, cache, queue, token API.

### B. Catalog dan Commerce
- 2025_04_29_131852_create_categories_table.php
- 2025_04_29_131913_create_products_table.php
- 2025_04_29_131926_create_carts_table.php
- 2025_04_29_131937_create_cart_items_table.php
- 2025_04_29_131956_create_addresses_table.php
- 2025_04_29_132006_create_orders_table.php
- 2025_04_29_132158_create_order_items_table.php
- 2025_07_24_084848_create_payments_table.php
- 2025_09_19_210737_add_payment_timeout_to_orders_table.php
- 2025_09_20_074857_add_verification_fields_to_orders_table.php

Fungsi: alur katalog sampai checkout, order, dan pembayaran.

### C. Appointment dan Communication
- 2025_04_29_132500_create_appointments_table.php
- 2025_04_29_132606_create_messages_table.php
- 2025_04_29_132630_create_notifications_table.php

Fungsi: janji penjemputan, chat, notifikasi.

### D. Review
- 2025_04_29_132703_create_reviews_table.php
- 2025_05_04_193004_create_review_replies_table.php

Fungsi: ulasan produk dan balasan.

### E. Profile Domain
- 2025_09_15_153629_create_fish_farms_table.php
- 2025_09_15_153654_create_collectors_table.php

Fungsi: profil tambak, profil pengepul, data toko dan rekening.

### F. Authorization
- 2025_05_13_122319_create_permission_tables.php

Fungsi: sistem role dan permission berbasis Spatie.

## 1.1) Konsolidasi Baseline Fresh Start

Konsolidasi yang sudah dilakukan:
1. Struktur final users dipindah ke migration dasar:
	- 0001_01_01_000000_create_users_table.php
2. Struktur final appointments dipertahankan di migration create awal:
	- 2025_04_29_132500_create_appointments_table.php
3. Migration transisi berikut sudah dihapus dari baseline fresh start:
	- 2025_09_16_140000_add_role_and_coordinates_to_users_table.php
	- 2025_09_17_065652_add_store_info_to_users_table.php
	- 2025_09_17_163350_add_collector_appointment_fields_to_appointments_table.php
	- 2025_09_18_154551_drop_unused_fields_from_appointments_table.php
	- 2025_09_19_210728_add_bank_account_to_users_table.php
	- 2025_09_19_222616_update_status_pembayaran_enum_in_orders_table.php
	- 2025_10_07_204709_add_payment_deadline_fields_safe.php
	- 2026_01_18_013048_remove_role_column_from_users_table.php

## 2) Prioritas Rapikan (Urutan Kerja)

### P0 (Paling penting, kerjakan dulu)
1. Pastikan kolom payment orders hanya ditambah sekali di baseline:
	- 2025_09_19_210737_add_payment_timeout_to_orders_table.php
2. Pastikan verifikasi pembayaran tetap konsisten:
	- 2025_09_20_074857_add_verification_fields_to_orders_table.php

### P1
1. Tabel payments belum memiliki relasi FK langsung ke orders (hanya order_id string).

### P2
1. Penamaan kolom campur bahasa Indonesia dan Inggris.
2. Komentar sementara di migration (contoh: "nyoba") perlu dibersihkan.

## 3) Aturan Aman Perbaikan

1. Jangan edit migration lama yang sudah pernah berjalan di production.
2. Semua perbaikan lakukan lewat migration baru tambahan.
3. Untuk development-only reset, boleh rapikan histori lama, tetapi branch terpisah.
4. Setiap migration baru wajib punya up dan down yang konsisten.
5. Jika migration menambah FK, down harus drop FK dulu sebelum drop kolom.

## 4) Template Checklist Sebelum Merge

1. php artisan migrate:fresh --seed berhasil di lokal.
2. php artisan migrate:rollback --step=1 berhasil untuk migration baru.
3. php artisan test hijau untuk fitur order, pembayaran, appointment.
4. Tidak ada migration kosong tanpa alasan.
5. Tidak ada ketergantungan ke model aplikasi yang berisiko berubah.

## 5) Playbook Saat Error Migration

### Kasus A: Duplicate column
1. Cek apakah kolom ditambah oleh migration lama dan migration safe.
2. Solusi: buat migration baru untuk normalisasi, jangan ubah file lama.

### Kasus B: Cannot drop column because foreign key exists
1. Di down migration, drop foreign key dulu.
2. Baru drop kolom.

### Kasus C: Rollback gagal karena tabel referensi tidak ada
1. Cek referensi FK pada down migration.
2. Gunakan Schema::hasTable sebelum membuat FK di rollback.

## 6) Rekomendasi Implementasi Bertahap

Tahap 1:
- Tambah migration normalisasi orders payment fields.
- Tambah migration perbaikan rollback-safe foreign key verified_by.

Tahap 2:
- Tambah migration hardening appointments rollback compatibility.

Tahap 3:
- Tambah migration opsional relasi internal payments ke orders.

Tahap 4:
- Dokumentasikan status migration kosong sebagai legacy no-op atau hapus jika belum pernah dipakai production.

## 7) Catatan Praktis untuk Tim

1. Simpan keputusan migration di PR description agar histori jelas.
2. Setelah struktur stabil, pertimbangkan schema dump untuk bootstrap environment baru.
3. Selalu uji skenario install baru dan skenario upgrade dari database lama.
