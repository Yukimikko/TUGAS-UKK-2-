# Setup Database MySQL

## Konfigurasi Database

Aplikasi ini menggunakan MySQL dengan nama database **eskul_wellah**.

### Langkah-langkah Setup:

1. **Pastikan MySQL sudah terinstall dan berjalan**

2. **Buat database MySQL:**
   ```sql
   CREATE DATABASE eskul_wellah CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

3. **Konfigurasi file .env:**
   
   File `.env` sudah dikonfigurasi dengan:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=eskul_wellah
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   
   **Sesuaikan** `DB_USERNAME` dan `DB_PASSWORD` sesuai dengan konfigurasi MySQL Anda.

4. **Jalankan Migration:**
   ```bash
   php artisan migrate
   ```
   
   Perintah ini akan membuat semua tabel yang diperlukan:
   - users (dengan kolom role)
   - kelas
   - jurusan
   - rombel
   - siswa
   - guru
   - ekskul
   - jadwal_ekskul
   - pilih_ekskul
   - absensi
   - nilai

5. **Buat User Admin (Opsional):**
   ```bash
   php artisan tinker
   ```
   
   Lalu jalankan:
   ```php
   use App\Models\User;
   use Illuminate\Support\Facades\Hash;
   
   User::create([
       'name' => 'Admin',
       'email' => 'admin@example.com',
       'password' => Hash::make('password'),
       'role' => 'admin'
   ]);
   ```

### Struktur Database

Database menggunakan relasi berikut:
- **kelas** → **jurusan** → **rombel** → **siswa** → **guru**
- **ekskul** → **jadwal_ekskul**
- **pilih_ekskul** menghubungkan: **siswa**, **guru**, **ekskul**, **jadwal_ekskul**
- **rombel** terhubung dengan **guru** dan **siswa**

### Catatan Penting

- Pastikan MySQL service berjalan sebelum menjalankan aplikasi
- Jika menggunakan password untuk MySQL, update `DB_PASSWORD` di file `.env`
- Database akan otomatis dibuat saat migration jika user MySQL memiliki hak CREATE DATABASE
