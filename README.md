# FlipPlay

FlipPlay adalah aplikasi untuk melihat katalog anime dan manga dalam satu tempat. Proyek ini dikembangkan bertahap dari Modul 1 sampai Modul 6, mulai dari halaman HTML sederhana hingga aplikasi lengkap yang menggunakan Laravel REST API, database, autentikasi JWT, dan frontend JavaScript.

## Fitur Utama

- Menampilkan katalog anime dan manga.
- Memfilter dan mencari media.
- Membuat, masuk, dan keluar dari akun.
- Menyimpan media ke koleksi pengguna.
- Mengunggah cover media.
- Mengelola media melalui Creator Studio untuk akun dengan role `creator`.

## Cara Menggunakan Fitur

Jalankan backend dan frontend mengikuti bagian [Menjalankan Aplikasi](#menjalankan-aplikasi), lalu buka alamat frontend yang ditampilkan Vite.

### Menjelajahi Katalog

1. Pada halaman utama, lihat daftar media yang dimuat dari API.
2. Ketik judul pada kotak pencarian untuk mencari media. Gunakan tombol **Clear** untuk menghapus pencarian.
3. Pilih tombol vibe seperti **High Energy**, **Melancholy**, **Binge Mode**, atau **Cozy Escapism** untuk menyaring katalog. Pilih **All Vibes** untuk menampilkan semuanya.
4. Klik kartu media untuk melihat cover, tipe, vibe, tahun rilis, rating, dan sinopsis.

### Membuat Akun, Login, dan Logout

1. Klik **Daftar**, isi nama, email, password minimal 8 karakter, dan konfirmasi password, lalu pilih **Buat akun**. Akun baru otomatis memiliki role `user`.
2. Untuk akun yang sudah terdaftar, klik **Masuk**, isi email dan password, lalu pilih **Masuk**.
3. Setelah berhasil login, kamu akan kembali ke halaman katalog. Pilih **Keluar** di navigasi untuk mengakhiri sesi.

### Menambahkan Media ke Koleksi

1. Login ke akun FlipPlay.
2. Buka detail media dari kartu katalog, lalu pilih **Tambahkan ke FlipShelf**.
3. Pesan konfirmasi akan muncul saat media berhasil ditambahkan ke koleksi akun.

Frontend saat ini menyediakan aksi untuk menambahkan media ke koleksi. Endpoint API untuk melihat dan menghapus koleksi tersedia pada tabel endpoint di bawah.

### Mengelola Katalog sebagai Creator

1. Login menggunakan akun dengan role `creator`. Akun demo yang tersedia:

   - Email: `farel@gmail.com`
   - Password: `12345678`

2. Pilih **Creator Studio** dari navigasi. Link ini muncul untuk akun creator yang sudah login.
3. Untuk menambahkan media, isi judul, format, dan vibe. Rating, tahun rilis, dan sinopsis bersifat opsional. Pilih file cover JPEG, PNG, atau WebP dengan ukuran maksimal 2 MB, lalu klik **Tambah media**.
4. Pada daftar media, pilih **Edit** untuk mengubah data. Cover baru bersifat opsional saat mengedit. Klik **Simpan perubahan** untuk menyimpan, atau **Batal edit** untuk membatalkan.
5. Pilih **Hapus** pada media yang ingin dihapus, lalu konfirmasi tindakan tersebut.
6. Jika tersedia, klik **Tampilkan lainnya** untuk memuat item katalog berikutnya.

## Perjalanan Pengembangan Modul 1-6

### Modul 1: Dasar Struktur Web

Pada modul ini dibuat fondasi tampilan FlipPlay menggunakan HTML. Halaman awal meliputi:

- Struktur katalog media.
- Navigasi antarhalaman.
- Form login dan registrasi.
- Halaman Creator Studio.
- Elemen dasar untuk menampilkan judul, tipe media, rating, dan deskripsi.

Fokus modul ini adalah memahami struktur HTML, penggunaan elemen semantik, link antarhalaman, dan form.

### Modul 2: Tampilan dan Styling

Pada modul ini tampilan FlipPlay dikembangkan menggunakan CSS dan Tailwind CSS. Komponen yang dibuat meliputi:

- Navigasi.
- Kartu katalog media.
- Form login dan registrasi.
- Tombol dan status akun.
- Tampilan Creator Studio.
- Tata letak yang responsif untuk berbagai ukuran layar.

Fokus modul ini adalah membangun antarmuka yang konsisten, mudah digunakan, dan responsif.

### Modul 3: Pemrograman Berorientasi Objek dengan PHP

Pada modul ini logika FlipPlay dibuat sebagai prototipe backend CLI menggunakan PHP murni. Simulasi ini menggunakan konsep Object-Oriented Programming, seperti:

- Class `Media` sebagai class dasar.
- Class `Anime` dan `Manga` sebagai class turunan.
- Class `User` untuk data pengguna.
- Class `Library` untuk mengelola katalog dan koleksi.
- Constructor, property, dan method.
- Encapsulation dengan akses `public`, `protected`, dan `private`.
- Inheritance dan polymorphism.
- Namespace dan PSR-4 autoloading.
- Type hinting dan return type.

Prototipe dapat dijalankan melalui terminal sebagai simulasi backend.

### Modul 4: REST API dengan Laravel

Pada modul ini backend prototipe dikembangkan menjadi REST API menggunakan Laravel 12. API menyediakan operasi dasar untuk media:

- Menampilkan seluruh katalog media.
- Menampilkan detail satu media.
- Menambahkan media baru.
- Mengubah data media.
- Menghapus media.

Modul ini juga memperkenalkan penggunaan route API, controller, request validation, resource response, dan status HTTP.

### Modul 5: Database, Relasi, Autentikasi, dan Upload

Pada modul ini FlipPlay terhubung dengan database SQLite atau MySQL. Data pengguna, media, dan koleksi disimpan secara permanen menggunakan Eloquent ORM.

Konsep utama modul ini meliputi:

- Migrasi dan seeder database.
- Relasi many-to-many antara pengguna dan media.
- Tabel pivot untuk menyimpan koleksi pengguna.
- Validasi data melalui Form Request.
- Autentikasi JWT.
- Registrasi, login, profil pengguna, dan logout.
- Pembatasan aksi berdasarkan role `user` dan `creator`.
- Upload cover media menggunakan `FormData`.
- Penyimpanan dan akses file cover melalui Laravel storage.

Akun demo creator yang disediakan adalah:

- Email: `farel@gmail.com`
- Password: `12345678`

### Modul 6: Integrasi Frontend dan Backend

Pada modul ini frontend Vite dan JavaScript dihubungkan dengan Laravel REST API. Alur aplikasi mencakup:

- Frontend mengambil katalog media dari API.
- Pengguna dapat melakukan registrasi dan login.
- Token JWT disimpan di `localStorage`.
- Frontend mengambil profil pengguna melalui endpoint `/api/me`.
- Role `creator` membuka akses ke Creator Studio.
- Pengguna dapat menambah atau menghapus media dari koleksi.
- Creator dapat membuat, mengubah, menghapus, dan mengunggah cover media.
- Kartu media dibuat menggunakan DOM dan `textContent` agar konten dari API ditampilkan dengan aman.

## Teknologi yang Digunakan

- HTML5
- CSS dan Tailwind CSS
- JavaScript
- Vite
- PHP 8.2 atau lebih baru
- Laravel 12
- Eloquent ORM
- JWT Auth
- SQLite atau MySQL
- Composer
- npm
- Postman

## Struktur Utama Project

```text
FlipPlay/
├── app/
│   ├── Http/
│   │   ├── Controllers/       # Controller API dan autentikasi
│   │   ├── Requests/          # Validasi request
│   │   └── Resources/         # Format respons JSON
│   └── Models/                # Model Eloquent
├── database/
│   ├── migrations/            # Struktur tabel database
│   └── seeders/               # Data awal aplikasi
├── module3_backup/            # Versi PHP OOP Modul 3
├── routes/api.php             # Route REST API
├── src/
│   ├── api.js                 # Konfigurasi dan helper API
│   ├── auth-page.js           # Login dan registrasi
│   ├── catalog.js             # Katalog media
│   ├── creator-studio.js      # Pengelolaan media creator
│   ├── home.js                # Navigasi dan halaman utama
│   └── session.js             # Pengelolaan token dan sesi
├── index.html                 # Halaman katalog
├── login.html                 # Halaman login
├── register.html              # Halaman registrasi
├── creator-studio.html        # Halaman creator
└── tests/                     # Pengujian fitur backend
```

## Persyaratan

Pastikan perangkat telah memiliki:

- PHP 8.2 atau lebih baru
- Composer
- Node.js
- npm
- SQLite atau XAMPP/MySQL
- Git

## Instalasi

Buka terminal di folder project, kemudian jalankan:

```powershell
composer install
npm install
Copy-Item .env.example .env
php artisan key:generate
```

Konfigurasi database di `.env`. Untuk SQLite, pastikan file `database/database.sqlite` tersedia.

Jika menggunakan SQLite:

```powershell
New-Item database/database.sqlite -ItemType File -Force
```

Kemudian jalankan migrasi dan seeder:

```powershell
php artisan migrate --seed
php artisan jwt:secret
php artisan storage:link
```

Gunakan `php artisan migrate:fresh --seed` hanya jika ingin menghapus seluruh isi database lokal dan mengisinya kembali dari awal.

## Menjalankan Aplikasi

Backend Laravel:

```powershell
php artisan serve
```

Backend dapat diakses melalui `http://127.0.0.1:8000`.

Frontend Vite dijalankan pada terminal terpisah:

```powershell
npm run dev
```

Buka alamat Vite yang ditampilkan, biasanya `http://localhost:5173`.

Pastikan `.env` berisi konfigurasi berikut:

```env
VITE_API_BASE_URL=http://127.0.0.1:8000/api
CORS_ALLOWED_ORIGINS=http://localhost:5173,http://127.0.0.1:5173
```

## Menjalankan Versi OOP Modul 3

Versi prototipe PHP CLI dapat dijalankan dengan:

```powershell
php simulation.php
```

## Menjalankan Pengujian Backend

Jalankan seluruh pengujian Laravel melalui:

```powershell
php artisan test
```

## Membuat Build Frontend

Untuk membuat hasil build production frontend:

```powershell
npm run build
```

Hasil build akan tersimpan di folder `dist`.

## Endpoint Utama

| Method | Endpoint | Keterangan |
|---|---|---|
| `POST` | `/api/auth/register` | Membuat akun baru |
| `POST` | `/api/auth/login` | Login dan mendapatkan token JWT |
| `POST` | `/api/auth/logout` | Logout pengguna |
| `GET` | `/api/me` | Melihat profil pengguna |
| `GET` | `/api/media` | Menampilkan katalog media |
| `GET` | `/api/media/{id}` | Menampilkan detail media |
| `POST` | `/api/media` | Menambahkan media sebagai creator |
| `PUT/PATCH` | `/api/media/{id}` | Mengubah media sebagai creator |
| `DELETE` | `/api/media/{id}` | Menghapus media sebagai creator |
| `GET` | `/api/users/{id}/collection` | Melihat koleksi pengguna |
| `POST` | `/api/users/{id}/collection` | Menambahkan media ke koleksi |
| `DELETE` | `/api/users/{id}/collection/{media}` | Menghapus media dari koleksi |
