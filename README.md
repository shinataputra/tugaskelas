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

### Cara menjalankan (XAMPP/Apache)
1. Buat database MySQL, misal: `progress_belajar`
2. Import file SQL:
   - `database/schema.sql`
3. Atur koneksi DB di:
   - `app/config/config.php`
4. Install dependency untuk export Excel:
   - Jalankan `composer install` di root project
5. Letakkan project di folder `htdocs` atau set document root ke folder `public/`
6. Akses di browser:
   - `http://localhost/` (akan redirect ke login)

### Struktur folder
- `public/` front controller (`index.php`) + `.htaccess`
- `app/` core MVC (router, controller, model, middleware)
- `app/views/` tampilan Tailwind
- `database/` schema & seed

