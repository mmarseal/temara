# TEMARA — TODO / Project Tracker

> **Dokumen hidup:** perbarui setiap kali satu task selesai, direview, atau tertahan. Status implementasi dan QA owner-reported diperbarui pada 29 November 2026; item deployment tetap pending sampai diverifikasi.

**Repository:** https://github.com/mmarseal/temara  
**Branch utama:** `main`  
**Branch integrasi:** `dev`  
**Tech stack:** Laravel 13 · PHP 8.5 · Blade · Tailwind CSS 4 · Vanilla JavaScript · Vite · MySQL · Eloquent
**Team:** Marseal (Project Lead + Backend), Teman 1 (UI/UX), Teman 2 (Frontend)

## Status Legend

- `[x]` Selesai dan sudah dikonfirmasi.
- `[ ]` Belum dikerjakan atau belum dikonfirmasi.
- `WAITING` Menunggu output/dependensi anggota lain.
- `BLOCKED` Terhambat oleh masalah yang harus diselesaikan.

---

## 1. Product & Technical Planning

- [x] PRD TEMARA Revisi 1.1 disepakati sebagai baseline kebutuhan.
- [x] Scope MVP P0 dan P1 ditetapkan.
- [x] Tech stack implementasi: Laravel 13, PHP 8.5, Blade, Tailwind CSS 4, Vanilla JavaScript, Vite, MySQL, Eloquent.
- [x] Arsitektur Laravel Monolith dengan session-based authentication dipilih.
- [x] Rancangan ERD / schema inti disetujui sebagai baseline.
- [x] Pembagian peran tim disepakati.

## 2. Project Initialization & Environment

- [x] Project Laravel berhasil dibuat di lingkungan lokal.
- [x] PHP, Composer, dan Laravel version telah diverifikasi.
- [x] Database `temara_db` dibuat dan koneksi Laravel ke MySQL berhasil.
- [x] Tiga migration bawaan Laravel (`users`, `cache`, `jobs`) berhasil dijalankan.
- [x] Lima file migration TEMARA dibuat.
- [x] Lima migration TEMARA lulus `php -l` dan `migrate --pretend` menurut laporan Codex.
- [x] Lima migration TEMARA direview dengan verdict **PASS WITH WARNINGS**.
- [x] Database lokal `temara_db`; pemilik sebelumnya melaporkan seluruh 8 migration berstatus `Ran` (bukti lingkungan lokal, bukan verifikasi production).

## 3. GitHub & Team Setup

- [x] Git repository lokal diinisialisasi pada branch `main`.
- [x] Git `safe.directory` dikonfigurasi untuk folder project.
- [x] `.env` terverifikasi di-ignore.
- [x] `.env.example` tidak di-ignore.
- [x] `.npmrc` diperiksa dan tidak ditemukan pola kredensial oleh pemeriksaan awal.
- [x] Staging review selesai; `git diff --cached --check` bersih.
- [x] Initial commit dibuat dan branch `main` berhasil di-push ke GitHub.
- [x] Remote `origin` menunjuk ke repository TEMARA.
- [x] Branch `dev` dilaporkan berhasil dibuat dan di-push.
- [x] Undangan collaborator GitHub dilaporkan sudah diterima anggota.
- [ ] Verifikasi akhir branch lokal dan remote dengan `git branch -vv`.
- [ ] Semua anggota berhasil clone repository.
- [ ] Semua anggota berhasil menyiapkan `.env` lokal dan menjalankan Laravel.
- [ ] Semua anggota memahami `docs/TEAM_DEVELOPMENT_GUIDELINES.md`.
- [ ] Team Development Guidelines disimpan di repository.

## 4. Backend — Marseal (Project Lead + Backend)

### Database Foundation

- [x] DB-001: implementasi lima migration TEMARA.
- [x] DB-001 Review: audit migration selesai, **PASS WITH WARNINGS**.
- [x] DB-001A: jalankan migration aktual.
- [x] DB-001A: `migrate:status` menunjukkan seluruh 8 migration berstatus `Ran`, termasuk lima migration TEMARA.
- [x] DB-002: buat Eloquent Models (`Elder`, `Caregiver`, `Booking`, `Control`, `Medication`) dan update model `User` bila diperlukan.
- [x] DB-002: definisikan seluruh Eloquent relationships.
- [x] DB-002: audit statis deklarasi relasi terhadap migration, pemeriksaan sintaks PHP, dan `git diff --check` berhasil; `php artisan test` menghasilkan 2 tests passed (2 assertions). Pengujian query relationships secara fungsional belum dilakukan.
- [x] DB-003: buat `CaregiverSeeder` dengan 7 data caregiver fiktif.
- [x] DB-003: daftarkan pemanggilan `CaregiverSeeder` di `DatabaseSeeder` tanpa mengubah seeding User Factory yang sudah ada.
- [x] DB-003: verifikasi sintaks PHP, `git diff --check`, dan idempotency dengan menjalankan seeder dua kali; jumlah caregiver tetap 7.

### Authentication & Core Backend

- [x] AUTH-001: register, login, logout berbasis session, proteksi halaman privat, validasi, hashing, dan rate limiting.
- [x] ELDER-001: profil lansia create/read/update sesuai pemilik akun.
- [x] HOME-001: dashboard dinamis dengan ringkasan profil, obat, kontrol, dan booking sesuai ownership.
- [x] MED-001: CRUD jadwal obat terhubung ke database dan dibatasi melalui elder milik user terautentikasi.
- [x] MED-001: aksi tandai diminum menyimpan `last_taken_date` sesuai tanggal aplikasi; status harian ditampilkan pada halaman obat dan dashboard.
- [x] CTL-001: CRUD jadwal kontrol dengan ownership melalui user → elder → controls; aksi selesai ditentukan server-side dan idempotent.
- [x] BKG-001: daftar dan detail caregiver.
- [x] BKG-001: buat permintaan booking, batalkan, tandai selesai, dan riwayat.
- [x] Validasi kepemilikan `bookings.user_id` terhadap `bookings.elder_id`.
- [x] Validasi status booking dan periode obat pada application layer.
- [x] Feature tests menguji isolasi data antar akun pada modul terkait.

## 5. UI/UX — Teman 1

- [ ] User flow P0 difinalisasi.
- [ ] Design system dan komponen visual disiapkan.
- [ ] Wireframe/prototype halaman P0 diserahkan.
- [ ] Design handoff untuk Frontend diselesaikan.
- [ ] Review UX pada integrasi setiap fitur.
- [ ] Usability dan konsistensi desain direview saat QA.

## 6. Frontend — Teman 2

- [x] Setup Tailwind CSS 4 pada Laravel/Vite.
- [x] Master Blade layout, navigasi utama dan grup INFORMASI.
- [ ] Komponen reusable: form, alert, modal, card, table, badge.
- [x] View login/register (Option C; form terpisah per URL).
- [x] Dashboard, profil lansia, pengingat obat, jadwal kontrol, direktori/detail pendamping, booking dan riwayat views.
- [ ] Responsive layout pada lebar 360 px dan 1280 px.
- [x] Integrasi view P0 dengan route dan data Controller.

## 7. Integration & Quality Assurance — Bersama

- [ ] Kontrak route, field form, dan data Controller–Blade disepakati.
- [ ] Integrasi bertahap per modul selesai.
- [x] Register/login/logout, profil lansia, obat, kontrol, booking dan riwayat memiliki feature tests.
- [x] Authorization, isolasi data antarakun, validasi form dan pesan error tercakup dalam feature tests.
- [ ] Responsive testing dilakukan.
- [ ] Regression testing seluruh alur P0 selesai.
- [ ] Tidak ada bug blocker untuk demo.

## 8. Release & Submission — Bersama

- [ ] README instalasi, konfigurasi, dan cara menjalankan aplikasi diperbarui.
- [ ] Data demo sintetis disiapkan.
- [ ] Dokumentasi dan screenshot aplikasi disiapkan bila dibutuhkan.
- [ ] Seluruh perubahan integrasi direview dan dimasukkan ke `dev`.
- [ ] `dev` direview dan dirilis ke `main`.
- [ ] Demo/rehearsal dilakukan.
- [ ] Final submission selesai.

---

## Current Checkpoint

**Task berikutnya:** `FINAL MVP QA`
**Owner:** Marseal (Project Lead + Backend)
**Status:** P0 implementation selesai berdasarkan kode; QA dan deployment readiness masih memerlukan konfirmasi akhir.
**Effort:** Medium.

### Deployment readiness — pending

- [ ] Tentukan hosting provider dan domain.
- [ ] Siapkan production environment variables; verifikasi `APP_KEY` dan `APP_DEBUG=false`.
- [ ] Siapkan production database, backup, dan migration plan.
- [ ] Tentukan caregiver seeding plan untuk production.
- [ ] Konfigurasi HTTPS dan secure session.
- [ ] Pastikan storage dan `bootstrap/cache` writable.
- [ ] Build dan verifikasi Vite production assets.
- [ ] Tentukan cache, session, queue, dan mail drivers.
- [ ] Jalankan production smoke tests.
- [ ] Final GitHub integration dan release process.

## Waiting Gates

- **Gate A — Team environment:** Backend dapat melanjutkan database dan model tanpa menunggu UI/UX. Frontend dapat menyiapkan layout memakai mock data. Integrasi autentikasi menunggu form/view Frontend siap.
- **Gate B — Design handoff:** Frontend menunggu wireframe/komponen dari Teman 1 untuk menyelesaikan tampilan final; layout dasar tetap dapat dikerjakan lebih awal.
- **Gate C — Backend/Frontend integration:** Integrasi modul dilakukan setelah route, field form, dan bentuk data Controller tersedia; tidak harus menunggu semua modul selesai.
- **Gate D — Release:** `dev` hanya masuk `main` setelah QA P0 disetujui Project Lead.

## Update Log

| Tanggal | Update | Status |
|---|---|---|
| 2026-11-17 | Laravel project, koneksi MySQL, migration awal, review DB-001, GitHub main dan dev disiapkan. | Selesai sesuai laporan |
| 2026-11-23 | PRD Revisi 1.1 dijadikan basis dokumentasi repo; invitation collaborator dilaporkan diterima. | Selesai sesuai laporan |
| 2026-11-23 | Dokumen `PRD.md`, `TODO.md`, `IMPLEMENTATION_PLAN.md`, dan `ARCHITECTURE.md` disiapkan. | Siap ditambahkan ke repository |
| 2026-11-27 | DB-002: lima model TEMARA dan relasi ditambahkan; deklarasi diaudit terhadap migration. Pemeriksaan sintaks PHP dan `git diff --check` lulus. Percobaan awal menjalankan PHPUnit sempat gagal membuka `vendor/autoload.php`; kendala tersebut kemudian teratasi dan pengujian berhasil pada validasi berikutnya. | Kendala awal teratasi; validasi akhir lulus |
| 2026-11-28 | BOOKING-001: direktori/detail caregiver, pengajuan booking, lifecycle cancel/complete, riwayat, dashboard ownership, dan feature tests selesai. Verifikasi lokal yang dilaporkan: 53 tests passed, 309 assertions. | Selesai sesuai hasil lokal |
| 2026-11-27 | DB-001A selesai: migration aktual dijalankan dan seluruh 8 migration berstatus `Ran`. DB-002 diintegrasikan melalui PR #2 (merge commit `9a14ff8`); audit statis, pemeriksaan sintaks PHP, dan `git diff --check` berhasil; `php artisan test` menghasilkan 2 tests passed (2 assertions). Query relationships belum diuji secara fungsional. | Selesai |
| 2026-11-27 | DB-003: `CaregiverSeeder` berisi 7 data fiktif dan dipanggil dari `DatabaseSeeder`. Pemeriksaan sintaks PHP dan `git diff --check` lulus; seeder dijalankan dua kali dan jumlah caregiver tetap 7. | Selesai |
| 2026-11-28 | MEDICATION-001: CRUD, validasi schema, tracking status harian, ownership scope, dan feature tests selesai. Verifikasi lokal yang dilaporkan: 36 tests passed, 177 assertions. | Selesai sesuai hasil lokal |
| 2026-11-28 | CTL-001: daftar kontrol, tambah/edit/hapus, tandai selesai, ownership scope, validasi, empty states, dan dashboard integration direview. Verifikasi lokal yang dilaporkan: 41 tests passed, 216 assertions. | Selesai sesuai hasil lokal |
| 2026-11-29 | Final QA evidence (owner-reported): PHPUnit 53 tests/309 assertions, `npm run build`, dan `git diff --check` lulus. Manual QA dilaporkan untuk auth, dashboard, profil lansia, medication, control, caregiver, dan lifecycle booking; bukan browser automation atau klaim exhaustive responsive QA. | Dilaporkan pemilik; bukan dieksekusi ulang pada update dokumentasi ini |
| 2026-11-29 | BRAND-001/002/003, NAV-001, AUTH-UI refinements, dan PROFILE-UI-001 direkam berdasarkan implementasi. Database evidence lokal yang dilaporkan: 8 migrations Ran, 7 caregivers seeded, database `temara_db`; bukan production evidence. | Owner-reported |

> **Update rule:** setiap kali sebuah task selesai, ubah checkbox dan tambahkan satu baris pada Update Log. Jika task menunggu anggota lain, tuliskan nama role, artefak yang ditunggu, dan kondisi untuk melanjutkan.
