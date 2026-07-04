# Migration Decision Matrix

Tujuan dokumen ini adalah mempercepat keputusan saat maintenance:
- Keep: dipertahankan apa adanya.
- Fix via New Migration: tidak diubah file lama, tapi diperbaiki lewat migration baru.
- Legacy No-Op: file ada tapi tidak melakukan perubahan schema.

## Core Laravel
- 0001_01_01_000000_create_users_table.php: Keep
- 0001_01_01_000001_create_cache_table.php: Keep
- 0001_01_01_000002_create_jobs_table.php: Keep
- 2025_05_13_122214_create_personal_access_tokens_table.php: Keep

## Authorization
- 2025_05_13_122319_create_permission_tables.php: Keep

## Catalog dan Commerce
- 2025_04_29_131852_create_categories_table.php: Keep
- 2025_04_29_131913_create_products_table.php: Keep
- 2025_04_29_131926_create_carts_table.php: Keep
- 2025_04_29_131937_create_cart_items_table.php: Keep
- 2025_04_29_131956_create_addresses_table.php: Keep
- 2025_04_29_132006_create_orders_table.php: Keep
- 2025_04_29_132158_create_order_items_table.php: Keep
- 2025_07_24_084848_create_payments_table.php: Fix via New Migration (opsional FK internal ke orders)
- 2025_09_19_210737_add_payment_timeout_to_orders_table.php: Keep (legacy, sudah terpasang)
- 2025_09_20_074857_add_verification_fields_to_orders_table.php: Keep

## Appointment dan Communication
- 2025_04_29_132500_create_appointments_table.php: Keep (opsional tambah FK via migration baru)
- 2025_04_29_132606_create_messages_table.php: Keep
- 2025_04_29_132630_create_notifications_table.php: Keep

## Review
- 2025_04_29_132703_create_reviews_table.php: Keep
- 2025_05_04_193004_create_review_replies_table.php: Keep

## Profile Domain
- 2025_09_15_153629_create_fish_farms_table.php: Keep
- 2025_09_15_153654_create_collectors_table.php: Keep

## Perubahan Konsolidasi Fresh Start
- 2025_09_16_140000_add_role_and_coordinates_to_users_table.php: Removed (digabung ke migration users dasar)
- 2025_09_17_065652_add_store_info_to_users_table.php: Removed (digabung ke migration users dasar)
- 2025_09_17_163350_add_collector_appointment_fields_to_appointments_table.php: Removed (sudah tercakup di create_appointments)
- 2025_09_18_154551_drop_unused_fields_from_appointments_table.php: Removed (schema final langsung tanpa kolom legacy)
- 2025_09_19_210728_add_bank_account_to_users_table.php: Removed (digabung ke migration users dasar)
- 2025_09_19_222616_update_status_pembayaran_enum_in_orders_table.php: Removed (legacy no-op)
- 2025_10_07_204709_add_payment_deadline_fields_safe.php: Removed (redundant setelah baseline clean)
- 2026_01_18_013048_remove_role_column_from_users_table.php: Removed (fresh start langsung pakai Spatie + roles_display di users dasar)

## Prioritas Eksekusi Perbaikan
1. Buat migration baru untuk normalisasi kolom payment orders agar tidak ada kebingungan overlap.
2. Buat migration baru untuk memastikan rollback verified_by aman dari error FK.
3. Buat migration baru untuk hardening rollback appointment fields yang terkait seller_locations.
4. Buat migration baru opsional untuk menambah relasi internal payment ke order.
