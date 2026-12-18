# Kebijakan Keamanan (Security Policy)

Proyek **SIMRS** ini dibuka secara publik untuk mendukung kolaborasi, transparansi, dan audit keamanan bersama guna memenuhi standar Elektronik Rekam Medis (ERM) di Indonesia.

## Pelaporan Kerentanan (Responsible Disclosure)

Jika Anda menemukan celah keamanan, **mohon jangan membuka Issue publik** atau mempublikasikan detail eksploitasi sebelum perbaikan tersedia.

Laporkan temuan Anda secara privat melalui:
- **GitHub Security Advisories**: Buka tab **Security** > **Advisories** > **Report a vulnerability** pada repository ini.

Sertakan informasi berikut agar tim dapat memverifikasi dan menindaklanjuti dengan cepat:
1. Deskripsi kerentanan dan potensi dampaknya (misalnya kebocoran PII/ERM, bypass otorisasi, SQLi, XSS, SSRF).
2. Langkah reproduksi (*Proof of Concept*) pada lingkungan lokal/testing.
3. Lokasi file, endpoint, atau komponen yang terdampak.
4. Rekomendasi mitigasi (opsional).

## Ruang Lingkup & Etika Audit Bersama

- Pengujian keamanan **hanya boleh dilakukan pada instalasi lokal/sandbox** dengan data dummy/sintetis.
- **Dilarang keras** melakukan pemindaian otomatis, *brute-force*, atau pengujian eksploitasi terhadap server produksi fasilitas kesehatan mana pun yang menggunakan aplikasi ini.
- **Dilarang keras** menyertakan data pasien asli (NIK, No. RM, SEP, diagnosa, atau dokumen klinis nyata) di dalam laporan, screenshot, issue, maupun Pull Request.

## Target Standar Keamanan & Kepatuhan

Audit keamanan proyek ini mengacu pada:
- **OWASP Top 10** & **OWASP ASVS** untuk keamanan aplikasi web.
- **Permenkes No. 24 Tahun 2022** tentang Rekam Medis (kerahasiaan, integritas, ketersediaan, dan rekam jejak audit).
- **UU No. 27 Tahun 2022** tentang Pelindungan Data Pribadi (UU PDP).
- Keamanan integrasi **BPJS Kesehatan** & **SATUSEHAT Kemenkes RI**.
