# Mobile Appointment Contract (Pengepul & Petani Tambak)

Dokumen ini adalah kontrak data untuk tampilan Flutter agar sinkron dengan backend endpoint appointment.

## Endpoint Utama

- `GET /api/appointments/collector`
- `POST /api/appointments/collector`
- `PUT /api/appointments/collector/{id}/cancel`
- `PUT /api/appointments/collector/{id}/respond`
- `PUT /api/appointments/collector/{id}/complete`

## Role Context (Multi-role)

Untuk akun multi-role, kirim query ini saat mode pengepul:

- `GET /api/appointments/collector?role_context=pengepul`

Nilai lain yang didukung:

- `role_context=collector`
- `role_context=farmer`
- `role_context=pemilik_tambak`

## Struktur Data Appointment (Response List)

Item `appointment` dari `GET /api/appointments/collector` berisi field utama:

- `id`
- `user_id` (pemilik tambak pembuat janji)
- `fish_farm_id`
- `collector_id`
- `appointment_type` (umumnya `pengepulan_ikan`)
- `tanggal_janji`
- `waktu_janji`
- `status` (`menunggu|dikonfirmasi|selesai|dibatalkan`)
- `estimated_weight`
- `price_per_kg`
- `pesan_pemilik`
- `catatan`
- `berat_aktual`
- `total_aktual`
- `kualitas_ikan`
- `catatan_selesai`
- `tanggal_selesai`
- `formatted_date`
- `formatted_time`
- `status_text`

Relasi yang disertakan:

- `fish_farm` (`id`, `nama`, `alamat`, `luas_tambak`, `jenis_ikan`, `foto`)
- `fish_farm.user` (`id`, `name`, `phone`, `email`)
- `collector` + `collector.user`
- `pemilik_tambak` (`id`, `name`, `phone`, `email`) pada konteks pengepul

## Mapping Aman untuk Flutter

Gunakan fallback key berikut agar kompatibel lintas versi data:

- Nama pengepul: `collector.business_name ?? collector.nama_usaha ?? collector.nama`
- Alamat pengepul: `collector.address ?? collector.alamat`
- Estimasi berat: `estimated_weight ?? perkiraan_berat`
- Nama tambak: `fish_farm.nama ?? fish_farm.name`
- Alamat tambak: `fish_farm.alamat ?? fish_farm.address`

## Request Payload

### 1) Buat Janji (Petani Tambak)

`POST /api/appointments/collector`

```json
{
  "fish_farm_id": 12,
  "collector_id": 7,
  "tanggal_janji": "2026-04-09",
  "waktu_janji": "09:00",
  "perkiraan_berat": 120,
  "pesan_pemilik": "Mohon datang pagi"
}
```

### 2) Batalkan (Petani Tambak)

`PUT /api/appointments/collector/{id}/cancel`

```json
{
  "alasan_pembatalan": "Cuaca buruk"
}
```

### 3) Respon (Pengepul)

`PUT /api/appointments/collector/{id}/respond`

```json
{
  "status": "dikonfirmasi",
  "catatan": "Siap dijemput"
}
```

atau

```json
{
  "status": "dibatalkan",
  "catatan": "Jadwal penuh"
}
```

### 4) Selesaikan (Pengepul)

`PUT /api/appointments/collector/{id}/complete`

```json
{
  "berat_aktual": 118.5,
  "kualitas_ikan": "Baik",
  "catatan_selesai": "Sesuai estimasi"
}
```

## Catatan Implementasi Mobile

- `POST /api/appointments/collector` hanya untuk role `pemilik_tambak`.
- Mode pengepul wajib menampilkan data berdasarkan `collector_id` milik user pengepul.
- Jika list kosong dan backend mengirim pesan `No collector businesses found`, tampilkan CTA pendaftaran usaha pengepul.
- Untuk data lama, backend juga mengizinkan `appointment_type = null` saat list agar legacy tetap terbaca.
