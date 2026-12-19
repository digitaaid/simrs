# Roadmap Pengembangan SIMRS

Dokumen ini menjadi daftar rencana pengembangan SIMRS yang hidup (*living document*). Gunakan tanda ceklis `- [x]` untuk item yang sudah tercapai dan `- [ ]` untuk item yang belum/sedang dikerjakan. Item dapat ditambah, diubah, atau dikurangi seiring perkembangan proyek.

Referensi regulasi & standar utama:
1. **Permenkes No. 24 Tahun 2022** tentang Rekam Medis (penyelenggaraan RME, keamanan, integritas, kerahasiaan, ketersediaan, retensi 25 tahun, dan interoperabilitas).
2. **UU No. 27 Tahun 2022** tentang Pelindungan Data Pribadi (UU PDP).
3. **Standar Interoperabilitas SATUSEHAT** (Kemenkes RI — HL7 FHIR R4, ICD-10, ICD-9-CM, KFA, SNOMED-CT, LOINC).

---

## Ringkasan Status Saat Ini

| Fase | Fokus Utama | Status |
| :--- | :--- | :--- |
| **Fase 1** | Integritas, Audit Trail & Kontrol Akses | Sebagian tercapai (fondasi aktif) |
| **Fase 2** | Persetujuan Pasien (*Consent*) & UU PDP | Belum dimulai |
| **Fase 3** | Interoperabilitas SATUSEHAT & Terminologi | Sebagian tercapai (Rajal, IGD, Farmasi) |
| **Fase 4** | Retensi, Pemusnahan & Keandalan Dokumen | Sebagian tercapai (QR dasar & skrip backup) |
| **Fase 5** | Kesiapan Asesmen Keamanan SATUSEHAT (Vendor On-Premises & SaaS) | Sebagian tercapai (paket awal On-Premises tersedia) |
| **Tambahan** | Modernisasi Frontend RILT (React + Inertia) | Fondasi awal terpasang |

---

## Fase 1 — Integritas, Audit Trail & Kontrol Akses

*Target: memastikan setiap akses dan perubahan data medis dapat dipertanggungjawabkan serta tidak bisa dimanipulasi pasca-finalisasi.*

### 1.1 Audit Trail Komprehensif
- [x] Audit trail mutasi database (`create`, `update`, `delete`, `restore`) menggunakan `spatie/laravel-activitylog` dan trait `App\Models\Concerns\LogsSimrsActivity`.
- [x] Pengecualian atribut sensitif pasien/kredensial di `config/activitylog.php` agar tidak bocor ke log teks.
- [x] Monitoring akses path sensitif melalui `MonitorSensitiveAccessMiddleware` dan `SecurityMonitorService`.
- [ ] Audit trail terstruktur untuk akses lihat (*read/view*) per subjek pasien, cetak dokumen medis, dan ekspor laporan pasien.
- [ ] Penegakan log audit yang bersifat *append-only / immutable* (tidak dapat diubah/dihapus oleh pengguna biasa maupun admin aplikasi).

### 1.2 Penguncian Rekam Medis & Mekanisme *Addendum*
- [ ] Mekanisme penguncian episode klinis (*Locked / Final*) setelah kunjungan difinalisasi atau melewati batas waktu pasca-pulang.
- [ ] Proteksi agar data rekam medis yang sudah terkunci tidak dapat ditimpa atau dihapus.
- [ ] Fitur *Addendum / Koreksi* yang menyimpan versi sebelumnya, alasan perubahan, timestamp, dan identitas user pembuat addendum.

### 1.3 Penguatan Otorisasi & Autentikasi
- [x] Otorisasi berbasis role & permission menggunakan `spatie/laravel-permission`.
- [x] Dukungan TOTP 2FA (`EnsureTwoFactorVerified`), IP allowlist (`IpAllowlistMiddleware`), dan deteksi anomali di `config/security.php`.
- [ ] Kewajiban 2FA/MFA aktif di production (`SECURITY_MFA_ENFORCE_ADMIN=true`) untuk role administratif dan akses ekspor data massal.
- [x] Penerapan *session idle timeout* / kunci layar otomatis pada workstation klinis (IGD, Rajal, Ranap, Farmasi) melalui `EnforceIdleTimeout` dan `IdleTimeoutService`.
- [ ] Peninjauan berkala pembatasan akses RM lintas unit (*least privilege*).

---

## Fase 2 — Persetujuan Pasien (*Consent*) & Pelindungan Data Pribadi (UU PDP)

*Target: memenuhi hak subjek data dan legalitas pemrosesan informasi medis.*

### 2.1 *General Consent* & *Informed Consent* Elektronik
- [ ] Modul pencatatan *General Consent* saat registrasi pasien baru/kunjungan (termasuk persetujuan pelepasan informasi ke penjamin/BPJS/SATUSEHAT dan keluarga yang ditunjuk).
- [ ] Modul pencatatan *Informed Consent* tindakan medis (persetujuan maupun penolakan tindakan) beserta identitas pemberi persetujuan, saksi, dokter pelaksana, timestamp, dan bukti tanda tangan/verifikasi.

### 2.2 Klasifikasi, *Masking*, & Enkripsi Data Sensitif (PII/PHI)
- [ ] Enkripsi kolom sensitif pada database untuk data berisiko tinggi (seperti NIK) atau mekanisme *blind index* agar tetap dapat dicari tanpa menyimpan plaintext.
- [ ] Penerapan *data masking* pada tampilan non-klinis, ekspor non-medis, dan pesan error/notifikasi.

### 2.3 Hak Subjek Data (UU PDP)
- [ ] Alur permintaan salinan/riwayat rekam medis oleh pasien (*right of access* sesuai Permenkes 24/2022).
- [ ] Alur koreksi data demografis pasien yang tercatat lengkap di audit log.

---

## Fase 3 — Interoperabilitas SATUSEHAT & Terminologi Standar

*Target: cakupan penuh pengiriman data klinis sesuai standar Kemenkes RI.*

### 3.1 Cakupan Resource HL7 FHIR
- [x] Manajemen token OAuth2 & master resource SATUSEHAT (`Patient`, `Practitioner`, `Organization`, `Location`, `Encounter`, `Condition`).
- [x] Layanan pengiriman bundle **Rawat Jalan** (`SatusehatRajalBundleService`), **IGD** (`SatusehatIgdBundleService`), dan **Farmasi** (`SatusehatFarmasiService`).
- [ ] Alur pengiriman FHIR untuk **Rawat Inap** (masuk, observasi/CPPT ringkas, diagnosa, pulang/resume).
- [ ] Alur pengiriman FHIR untuk **Penunjang Medis** (`ServiceRequest`, `Observation`, `DiagnosticReport` untuk Laboratorium & Radiologi).
- [ ] Manajemen antrean sinkronisasi (*retry queue*, *dead-letter monitoring*, dan dashboard status pengiriman per kunjungan).

### 3.2 Standarisasi Terminologi Medis
- [x] Layanan dasar terminologi (`TerminologiService`).
- [ ] Konsistensi penuh penggunaan kode standar: **ICD-10** (diagnosa), **ICD-9-CM** (tindakan/prosedur), **KFA** (obat/alkes), **SNOMED-CT**, dan **LOINC** (keluhan, pemeriksaan fisik/vital sign, lab).

---

## Fase 4 — Retensi, Pemusnahan, & Keandalan Dokumen Klinis

*Target: kepatuhan jangka panjang terhadap siklus hidup dokumen rekam medis.*

### 4.1 Kebijakan Retensi & Pemusnahan / Anonimisasi
- [ ] Implementasi penandaan status rekam medis (aktif / inaktif / arsip) berdasarkan tanggal kunjungan terakhir untuk kepatuhan retensi minimal **25 tahun** (Permenkes 24/2022).
- [ ] Mekanisme berita acara pemusnahan atau anonimisasi untuk data yang melewati masa retensi dan tidak memiliki nilai guna/kasus hukum.

### 4.2 Keaslian & Integritas Dokumen Cetakan (TTE / QR Verification)
- [x] Penggunaan QR Code dasar pada beberapa cetakan dokumen (`FarmasiController`, `KasirController`, `KeuanganController`, `RekamMedisController`, `SepController`).
- [ ] Standar verifikasi integritas dokumen klinis (hash dokumen + timestamp + identitas penanda tangan pada Resume Medis, Surat Keterangan, dan Resep).
- [ ] *(Opsional lanjutan)* Integrasi Tanda Tangan Elektronik (TTE) tersertifikasi (BSrE / PSrE Kominfo).

### 4.3 Backup, Pemulihan Bencana (*Disaster Recovery*), & Uji Berkala
- [x] Skrip backup terenkripsi (`scripts/backup-simkita-encrypted.sh`) dan dokumentasi keamanan/keandalan di `docs/security/`.
- [ ] Otomatisasi penyimpanan backup terpisah (*offsite*) dan penjadwalan uji *restore* berkala beserta log hasilnya.

---

## Fase 5 — Kesiapan Asesmen Keamanan SATUSEHAT (Vendor On-Premises & Vendor SaaS)

*Target: memastikan proyek SIMRS memenuhi seluruh kontrol **SATUSEHAT – Security Self-Assessment Scoring Matrix** (22 kontrol untuk **Vendor On-Premises** dan 24 kontrol untuk **Vendor SaaS**) secara teknis, operasional, dan terdokumentasi untuk audit eksternal.*

### 5.1 Governance & Legal (On-Premises #1–3 | SaaS #1–3)
- [x] Dokumen induk kebijakan keamanan informasi, privasi (UU PDP), NDA, dan penunjukan PIC Keamanan/DPO versi awal untuk implementasi klinik di `docs/security/`.
- [ ] Generalisasi dokumen tata kelola menjadi paket standar **Vendor** (mencakup SLA layanan SaaS, prosedur manajemen insiden siber & pelaporan ke SATUSEHAT/Kemenkes, serta NDA seluruh tim pengembang dan pihak ketiga).
- [ ] Penetapan jadwal review tahunan kebijakan keamanan, daftar kontak resmi PIC insiden, dan pembaruan berkala paket evidence audit.

### 5.2 Arsitektur, Network Security & Backup (On-Premises #4–7 | SaaS #4–8)
- [x] Middleware pembatasan IP (`IpAllowlistMiddleware`) dan konfigurasi dasar di `config/security.php`.
- [ ] **Mode On-Premises**: Menyediakan panduan hardening instalasi faskes (firewall/port *least privilege*, aktivasi `SECURITY_IP_ALLOWLIST_ENABLED`, serta pemisahan environment `production`, `staging`, `development`).
- [ ] **Mode SaaS**: Penerapan IP allowlist pada portal admin, API gateway/WAF, dan bastion; pembatasan Security Group/Network ACL berbasis *least privilege*; serta segregasi akun/project/tenant cloud antar-environment.
- [ ] **Mode SaaS (Kontrol #8)**: Penyimpanan backup produksi terenkripsi di *object storage* privat (non-publik) dengan kontrol akses IAM/RBAC + MFA, retensi otomatis, dan monitoring status backup (melengkapi `scripts/backup-simkita-encrypted.sh`).
- [ ] **Arsitektur Multi-Tenant SaaS** *(jika dioperasikan multi-faskes)*: Mekanisme isolasi data, cache, antrean, dan file storage antar-tenant beserta pengujian isolasi lintas tenant.

### 5.3 Application Security & OWASP Critical (On-Premises #8–10 | SaaS #9–11)
- [x] Hashing password standar Laravel (`bcrypt` / `Argon2`) dan pengujian keamanan dasar (`SecuritySelfAssessmentTest`).
- [ ] **Pentest Eksternal/Independen (Mandatory)**: Penjadwalan *penetration testing* berkala (minimal setiap 12 bulan atau pra-go-live) mencakup OWASP Top 10, API, dan keamanan jaringan/multi-tenant SaaS dengan target **0 temuan terbuka** (*Critical/High/Medium/Low*).
- [ ] **Secret Management (Vault / Secret Manager)**: Migrasi pengelolaan secret (`SATUSEHAT_CLIENT_SECRET`, kredensial BPJS, `APP_KEY`, kredensial DB) dari `.env` statis ke *Secret Manager* (GCP/AWS Secrets Manager atau HashiCorp Vault untuk SaaS; *encrypted secret store* untuk On-Premises).
- [ ] Integrasi **SAST** dan **Secret Scanning** otomatis pada pipeline CI (`.github/workflows/ci.yml`) untuk memblokir *hardcoded secret* dan kerentanan kode sebelum merge.

### 5.4 Secure Development & SBOM (On-Premises #11 | SaaS #12)
- [x] Inventaris awal dependensi (`docs/security/sbom-cyclonedx.json`) dan konfigurasi `.github/dependabot.yml`.
- [ ] Otomatisasi generasi **SBOM (CycloneDX/SPDX)** dan pemindaian kerentanan SCA (`composer audit`, `npm audit`, atau Trivy/Snyk) di setiap rilis CI/CD.
- [ ] Penetapan SLA *patching* dependensi berkala (misalnya Critical ≤ 7 hari, High ≤ 14 hari) beserta catatan *release note* / log pembaruan sebagai evidence audit.

### 5.5 API Security (On-Premises #12–14 | SaaS #13–15)
- [x] Pencatatan transaksi API SATUSEHAT tersanitasi (`timestamp`, `endpoint`, `client_id`, `status`) pada layanan integrasi.
- [ ] Standardisasi logging transaksi API tersanitasi di seluruh integrasi eksternal/internal (SATUSEHAT, BPJS, MJKN, API faskes) agar konsisten bebas dari payload PII/PHI dan kredensial.
- [ ] Audit berkala & CI check untuk memastikan nol *client secret* atau API key statis di repository maupun konfigurasi publik.

### 5.6 Data Protection & Access Control (On-Premises #15–19 | SaaS #16–20)
- [x] Dukungan TOTP 2FA (`TwoFactorAuthService`, `EnsureTwoFactorVerified`) dan pengecualian atribut sensitif di `config/activitylog.php`.
- [ ] **Encryption at Rest**: Enkripsi penuh pada level volume/storage dan database (TDE/KMS) di server produksi On-Premises maupun managed database/storage SaaS (selain enkripsi kolom PII pada Fase 2.2).
- [ ] **Enforcement MFA**: Mewajibkan `SECURITY_MFA_ENFORCE_ADMIN=true` untuk seluruh akun administratif aplikasi serta mewajibkan MFA pada akses cloud console, server, dan repository vendor.
- [ ] **Proteksi Lingkungan Non-Produksi**: SOP dan skrip *data masking/anonymization* atau *synthetic seeder* untuk memastikan environment `development` dan `staging` tidak pernah menggunakan data pasien produksi.

### 5.7 Monitoring, Centralized Logging & Disaster Recovery (On-Premises #20–22 | SaaS #21–24)
- [x] Deteksi anomali akses sensitif (`MonitorSensitiveAccessMiddleware`, `SecurityMonitorService`).
- [ ] **Centralized Logging & Retensi ≥ 90 Hari**: Mengonfigurasi `config/logging.php` ke sistem logging terpusat/SIEM (misalnya ELK, Grafana Loki, atau Cloud Logging) dengan format JSON terstruktur, tersanitasi, dan **retensi minimal 90 hari** (menggantikan default `daily` 14 hari).
- [ ] **Alerting Anomali Real-Time**: Menghubungkan alert dari `SecurityMonitorService` (akses massal data pasien, *brute-force* login, perubahan hak akses) ke kanal notifikasi tim insiden/SOC.
- [ ] **Uji Disaster Recovery (DR) Berkala (Mandatory SaaS #23)**: Pelaksanaan simulasi *Disaster Recovery* minimal **1 kali dalam 12 bulan** mencakup skenario kegagalan sistem, uji *restore* database/storage, validasi target RTO/RPO, dan dokumentasi laporan hasil uji DR.

---

## Pengembangan Tambahan — Modernisasi Frontend RILT (React + Inertia + Laravel + Tailwind)

*Area pengembangan bertahap untuk halaman baru berbasis React + Inertia v3 + Tailwind CSS v4 tanpa mengganggu modul operasional Livewire/AdminLTE yang sudah berjalan.*

- [x] Fondasi RILT (`resources/js/rilt.tsx`, `AppLayout`, `FormField`, `Modal`, `PageCard`, `ResponsiveTable`, serta rute `/rilt` dan `/rilt/check`).
- [ ] Penentuan modul prioritas yang akan dibangun atau dimigrasikan ke RILT (misalnya halaman laporan atau dashboard analitik).

---

## Catatan Perubahan Roadmap
- **2026-12-18**: Inisialisasi `ROADMAP.md` dari rancangan standarisasi ERM Indonesia beserta hasil review status implementasi awal di codebase.
- **2026-12-18**: Menambahkan **Fase 5** untuk pemenuhan asesmen keamanan SATUSEHAT baik sebagai **Vendor On-Premises** (22 kontrol) maupun **Vendor SaaS** (24 kontrol).
