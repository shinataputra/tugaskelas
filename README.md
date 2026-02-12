## Manajemen Progres Belajar Siswa (PHP MVC + MySQL + Tailwind)

### Stack
- Backend: PHP 8+ (MVC sederhana, front controller)
- Database: MySQL (PDO)
- Frontend: Tailwind CSS (CDN)
- Auth: Session-based login

### Akun default
- **Guru**
  - Username: `guru`
  - Password: `guru123`
- **Siswa**
  - Username: **NISN**
  - Password default: `siswa123`

### Cara instal & menjalankan (XAMPP/Apache)

#### 1. Persiapan PHP & ekstensi
- Pastikan menggunakan **PHP 8+** (XAMPP sudah menyertakan).
- Aktifkan ekstensi **GD** (dibutuhkan PhpSpreadsheet):
  - Buka file `C:\xampp\php\php.ini`
  - Cari baris `;extension=gd`
  - Hapus titik koma menjadi: `extension=gd`
  - Restart **Apache** dan (jika perlu) **MySQL** dari XAMPP Control Panel.

#### 2. Setup database
1. Buka `phpMyAdmin` / client MySQL lain.
2. Buat database baru, contoh nama: `progress_belajar`.
3. Import file:
   - `database/schema.sql`
   (sudah termasuk struktur tabel dan akun guru `guru/guru123`).

#### 3. Konfigurasi koneksi DB
Edit file:
- `app/config/config.php`

Isi sesuai environment lokal, misal:
- `DB_HOST` = `127.0.0.1`
- `DB_NAME` = `progress_belajar`
- `DB_USER` = `root`
- `DB_PASS` = `` (kosong, default XAMPP)

#### 4. Install dependency Composer
Di root project (folder yang berisi `composer.json`), jalankan di terminal:
- `composer install`

Ini akan meng-install library **PhpSpreadsheet** untuk export ke Excel.

#### 5. Atur Document Root / folder project
Opsi 1 (paling simpel):
- Copy/pindahkan folder project ini ke `C:\xampp\htdocs\progress-belajar`
- Pastikan akses utama mengarah ke folder `public/`:
  - URL: `http://localhost/progress-belajar/public/`

Opsi 2 (VirtualHost):
- Buat VirtualHost Apache yang DocumentRoot-nya langsung ke folder `public/`.
- Contoh akses: `http://progress-belajar.test/`

#### 6. Akses aplikasi
- Buka browser:
  - `http://localhost/progress-belajar/public/`
- Akan diarahkan ke halaman **login**.
- Gunakan:
  - Guru: `guru` / `guru123`
  - Siswa: `NISN` / `siswa123` (setelah siswa ditambahkan oleh guru).

### Struktur folder
- `public/` front controller (`index.php`) + `.htaccess`
- `app/` core MVC (router, controller, model, middleware)
- `app/views/` tampilan Tailwind
- `database/` schema & seed

