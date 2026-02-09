# Sistem Pakar WBC (Backward Chaining) — PHP + MySQL + Bootstrap

## Cara Menjalankan (Lokal)
1) Buat database MySQL bernama `sp_wbc`.
2) Import **sql/schema.sql** ke database.
3) Edit kredensial di **config/db.php** (user/password MySQL Anda).
4) Jalankan via web server (Apache/Nginx) dengan document root ke folder **public/**.
   - Untuk PHP built-in server (dev): dari folder `public` jalankan `php -S localhost:8000`
5) Akses:
   - Beranda: `http://localhost:8000/`
   - Diagnosa: `http://localhost:8000/diagnosa.php`
   - Riwayat: `http://localhost:8000/riwayat.php`
   - Admin:   `http://localhost:8000/admin/dashboard.php` (CRUD gejala, aturan, rekomendasi sederhana)

## Catatan
- Login admin sengaja disederhanakan (tanpa auth), agar cepat dicoba. Tambahkan sesi/auth sesuai kebutuhan.
- Contoh **Backward Chaining** ada di **lib/inference.php**.
- Aturan dapat diatur di menu Admin → Aturan (premis disimpan JSON).
- Cakupan data default: Kelompok Tani Tirto Sari II, Bakalan, Purwantoro, Wonogiri.

## Batasan (sesuai kebutuhan Anda)
1. Fokus hama: Wereng Batang Coklat (WBC) saja.
2. Metode inferensi: Backward Chaining.
3. Aplikasi web (bukan mobile/desktop).
4. Area: Kelompok Tani Tirto Sari II, Desa Bakalan, Purwantoro, Wonogiri, Jateng.
