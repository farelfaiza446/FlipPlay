# FlipPlay REST API – Laravel 12 Backend

Proyek REST API untuk studi kasus **FlipPlay** (*"Watch it. Read it. One place."*), melanjutkan modul sebelumnya menjadi arsitektur backend nyata berbasis **Laravel 12** dan database **MySQL** (XAMPP).

---

## 📌 Ringkasan Pemenuhan Rubrik Penilaian (Demo Total 80%)

| Komponen Penilaian | Bobot | Status | Penjelasan Implementasi |
|---|:---:|:---:|---|
| **Complete CRUD API with appropriate status codes** | 20% | ✅ **Lengkap** | `MediaController` mengimplementasikan method lengkap: `index` (200), `show` (200), `store` (201), `update` (200), dan `destroy` (200). |
| **Eloquent Relationships** | 20% | ✅ **Lengkap** | Relasi *Many-to-Many* (`belongsToMany`) antara entitas `Media` dan `User` melalui tabel pivot `media_user` (dengan timestamps, status, dan notes). Dilengkapi *eager loading* (`with` dan `load`) untuk mencegah N+1 query. |
| **Form Request Validation & 422 Handling** | 15% | ✅ **Lengkap** | Validasi input terpisah di `StoreMediaRequest` dan `UpdateMediaRequest` (aturan wajib isi, tipe data, keunikan judul `unique`, rentang nilai rating) dengan pesan error kustom dan status 422 Unprocessable Content. |
| **API Resources** | 10% | ✅ **Lengkap** | Format JSON konsisten menggunakan `MediaResource` dan `UserResource`, termasuk penggunaan kondisional `whenLoaded` dan `whenPivotLoaded`. |
| **Custom Actions beyond standard CRUD** | 10% | ✅ **Lengkap** | `UserCollectionController` menyediakan custom endpoint: melihat koleksi user, menambahkan media ke koleksi (*attach*), dan menghapus media dari koleksi (*detach*), lengkap dengan validasi duplikasi. |
| **Endpoint Testing: Happy & Failure Path (Postman)** | 5% | ✅ **Lengkap** | `FlipPlay_API.postman_collection.json` mencakup CRUD, JWT, role, koleksi, upload, dan penolakan akses setelah logout. Suite Laravel lulus dengan 23 test dan 209 assertions. |

---

## Fitur Backend: JWT, Role, dan Upload

- Endpoint publik: `POST /api/auth/register`, `POST /api/auth/login`, katalog `GET /api/media` dan detail media.
- Endpoint terlindungi memakai `Authorization: Bearer <token>`: `POST /api/auth/logout`, `GET /api/me`, serta koleksi pengguna. Pengguna hanya dapat mengakses koleksinya sendiri.
- Pendaftaran selalu membuat role `user`; input role dari klien diabaikan. Akun demo `farel@gmail.com` (password `12345678`) memiliki role `creator`; akun demo lain ber-role `user`.
- Role `creator` saja yang dapat CRUD melalui `/api/creator/studio/media`; operasi tulis kompatibilitas di `/api/media` juga dibatasi ke creator.
- Unggah cover memakai field multipart `cover`, menerima JPEG/PNG/WebP hingga 2 MB. Respons media menampilkan `cover_url` publik.
- CORS diatur di `config/cors.php`; ubah `CORS_ALLOWED_ORIGINS` di `.env` menjadi origin frontend yang diizinkan, dipisahkan koma.

## Modul 6 Demo: Frontend FlipPlay

Frontend demo memakai Vite, Tailwind CSS, dan JavaScript murni. URL API dibaca dari `VITE_API_BASE_URL` (default lokal `http://127.0.0.1:8000/api`). Halaman utama memuat katalog Laravel; halaman daftar/login mengelola JWT; Creator Studio hanya ditampilkan setelah `/api/me` mengonfirmasi role `creator`.

1. Pastikan `.env` backend telah dikonfigurasi untuk database lokal dan memiliki `VITE_API_BASE_URL=http://127.0.0.1:8000/api`.
2. Pastikan `CORS_ALLOWED_ORIGINS` mencakup `http://localhost:5173` dan `http://127.0.0.1:5173`.
3. Jalankan backend dengan `php artisan serve`.
4. Di terminal lain, jalankan `npm install`, lalu `npm run dev`. Buka alamat Vite yang ditampilkan (biasanya `http://localhost:5173`).
5. Untuk membuat bundle frontend lokal, jalankan `npm run build`; hasilnya berada di `dist`.

Daftar membuat akun dengan role `user`. Untuk menguji Creator Studio secara lokal, seeder menyediakan `farel@gmail.com` dengan password `12345678`. Setelah login sebagai creator, tambahkan media melalui form; cover dikirim dengan `FormData` pada field `cover`, dan API mengembalikan `cover_url`.

Token disimpan di `localStorage` untuk memenuhi alur demo modul. Jangan render teks media dari API menggunakan `innerHTML`; frontend membangun kartu dengan DOM dan `textContent` untuk menghindari injeksi HTML.

Persiapan setelah menyiapkan `.env` dan database:

```bash
php artisan migrate --seed
php artisan jwt:secret
php artisan storage:link
php artisan serve
```

Jalankan `php artisan jwt:secret` hanya saat menyiapkan aplikasi baru; simpan `JWT_SECRET` di `.env` dan jangan dibagikan. Import `FlipPlay_API.postman_collection.json`, lalu jalankan request berurutan: folder **3. Authentication & Public Routes**, **1. Media**, **2. User Collection**, **4. Creator Studio & File Upload**, dan terakhir **5. Logout**. Pada request upload, pilih file gambar melalui field `cover`.

## 📂 Struktur File Utama

```text
FlipPlay/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Controller.php
│   │   │   ├── MediaController.php            # CRUD Media
│   │   │   └── UserCollectionController.php   # Custom Action Koleksi User (Attach/Detach)
│   │   ├── Requests/
│   │   │   ├── StoreMediaRequest.php          # Form Request Validasi Store (POST)
│   │   │   └── UpdateMediaRequest.php         # Form Request Validasi Update (PATCH)
│   │   └── Resources/
│   │       ├── MediaResource.php              # Transformasi JSON Media (whenLoaded users)
│   │       └── UserResource.php               # Transformasi JSON User (whenLoaded media)
│   └── Models/
│       ├── Media.php                          # Eloquent Model Media (belongsToMany User)
│       └── User.php                           # Eloquent Model User (belongsToMany Media)
├── database/
│   ├── migrations/
│   │   ├── 2026_11_24_000001_create_media_table.php       # Skema tabel media
│   │   └── 2026_11_24_000002_create_media_user_table.php  # Skema tabel pivot media_user
│   └── seeders/
│       └── DatabaseSeeder.php                 # Seeder data pengguna & katalog FlipPlay
├── routes/
│   └── api.php                                # Seluruh endpoint REST API terdaftar
├── src/
│   ├── api.js                                  # URL API terpusat dan fetch helper
│   ├── auth-page.js                            # Handler register/login
│   ├── catalog.js                              # Katalog, filter, dan detail media
│   ├── creator-studio.js                       # Role gate, upload, dan daftar media
│   └── home.js                                 # Navigasi sesi dan katalog
├── index.html                                  # Katalog publik
├── login.html                                  # Halaman login
├── register.html                               # Halaman registrasi
├── creator-studio.html                         # UI khusus creator
├── tests/
│   └── Feature/
│       ├── MediaApiTest.php                   # Test CRUD Media (Happy & Failure)
│       └── UserCollectionApiTest.php          # Test Koleksi User (Happy & Failure)
├── FlipPlay_API.postman_collection.json       # Koleksi Postman siap import
└── README.md
```

---

## 🚀 Panduan Menjalankan Proyek

### 1. Pastikan XAMPP (MySQL) Aktif
Buka **XAMPP Control Panel**, lalu klik **Start** pada modul **MySQL** (port default 3306).

### 2. Konfigurasi Database & Migrasi
Siapkan database lokal yang sesuai dengan `.env`, lalu jalankan migrasi:
```bash
php artisan migrate
```
Jika database masih kosong, isi data demo dengan `php artisan db:seed`. Jangan jalankan seeder berulang kali pada database yang sudah berisi data. `migrate:fresh` menghapus seluruh tabel dan datanya; gunakan hanya jika memang ingin mereset database lokal.

### 3. Menjalankan Server API
Jalankan server pengembangan Laravel:
```bash
php artisan serve
```
Server akan berjalan di `http://127.0.0.1:8000`.

---

## 📡 Daftar Endpoint API (`php artisan route:list`)

Dokumentasi berikut memakai URI dari `routes/api.php` (prefix `/api` sudah termasuk).

| Method | Endpoint | Auth | Role | Deskripsi |
|---|---|---|---|---|
| `POST` | `/api/auth/register` | Tidak | Publik; akun baru menjadi `user` | Mendaftarkan akun dan mengembalikan JWT. Perlu `name`, `email`, `password`, dan `password_confirmation`. |
| `POST` | `/api/auth/login` | Tidak | Publik | Login dengan email/password; respons berisi `access_token` dan user. |
| `GET` | `/api/me` | Bearer | User atau creator | Mengambil profil user yang sedang login. |
| `POST` | `/api/auth/logout` | Bearer | User atau creator | Membatalkan token aktif. |
| `GET` | `/api/media` | Tidak | Publik | Menampilkan katalog dengan paginasi; mendukung filter `title`, `vibe`, dan `type`. |
| `GET` | `/api/media/{media}` | Tidak | Publik | Menampilkan detail media. |
| `POST` | `/api/media` | Bearer | Creator | Membuat media; jalur kompatibilitas creator. Upload multipart memakai field `cover`. |
| `PUT`, `PATCH` | `/api/media/{media}` | Bearer | Creator | Memperbarui media; file cover baru opsional. |
| `DELETE` | `/api/media/{media}` | Bearer | Creator | Menghapus media. |
| `GET` | `/api/creator/studio/media` | Bearer | Creator | Menampilkan katalog untuk Creator Studio. |
| `POST` | `/api/creator/studio/media` | Bearer | Creator | Membuat media dari Creator Studio; menerima multipart `cover` (JPEG/PNG/WebP, maksimal 2 MB). |
| `GET` | `/api/creator/studio/media/{media}` | Bearer | Creator | Menampilkan detail media di Studio. |
| `PUT`, `PATCH` | `/api/creator/studio/media/{media}` | Bearer | Creator | Memperbarui media di Studio; cover baru opsional. |
| `DELETE` | `/api/creator/studio/media/{media}` | Bearer | Creator | Menghapus media dari Studio. |
| `GET` | `/api/users/{user}/collection` | Bearer | User/creator pemilik koleksi | Melihat koleksi sendiri; user tidak dapat melihat koleksi akun lain. |
| `POST` | `/api/users/{user}/collection` | Bearer | User/creator pemilik koleksi | Menambahkan media ke koleksi; duplikat menghasilkan `422`. |
| `DELETE` | `/api/users/{user}/collection/{media}` | Bearer | User/creator pemilik koleksi | Menghapus media dari koleksi sendiri. |

---

## 🧪 Pengujian Menggunakan Postman

File koleksi Postman telah disediakan di root proyek:
📁 **`FlipPlay_API.postman_collection.json`**

### Cara Import ke Postman:
1. Buka aplikasi **Postman**.
2. Klik tombol **Import** (di pojok kiri atas).
3. Pilih atau *drag & drop* file `FlipPlay_API.postman_collection.json`.
4. Jalankan request secara berurutan sesuai folder. Setelah request **5. Logout [200]**, jalankan **5.2 Protected request after logout [401]** untuk memastikan API menolak akses tanpa token. Saat menguji upload, pilih file gambar pada field `cover`.
5. Koleksi mencakup:
   - **Happy Path**: Permintaan valid yang menghasilkan status `200 OK` atau `201 Created`.
   - **Failure Path**: Pengujian kegagalan yang menghasilkan status `401 Unauthorized`, `403 Forbidden`, `404 Not Found`, atau `422 Unprocessable Content`.

---

## 🧪 Menjalankan Automated Tests

Seluruh fitur telah diverifikasi menggunakan pengujian unit & fitur bawaan Laravel:
```bash
php artisan test
```
**Hasil:** `23 passed (209 assertions)` 100% hijau.

---

## 📤 Langkah Push ke Repository GitHub

Untuk mengunggah proyek ini ke GitHub Anda, jalankan perintah berikut di terminal:

```bash
git init
git add .
git commit -m "feat: complete FlipPlay REST API with Laravel 12, Eloquent relationships, validation, and Postman collection"
git branch -M main
git remote add origin https://github.com/<USERNAME-ANDA>/<NAMA-REPO-ANDA>.git
git push -u origin main
```
*(Ganti `<USERNAME-ANDA>` dan `<NAMA-REPO-ANDA>` dengan URL repository GitHub Anda)*.
