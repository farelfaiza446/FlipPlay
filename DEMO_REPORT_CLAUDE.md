# FlipPlay REST API – Laravel 12 Backend Engine
## Technical Context & Demo Report for Claude

Dokumen ini berisi konteks arsitektur lengkap, pemenuhan kriteria rubrik praktikum, struktur kode, dan panduan pengujian proyek **FlipPlay REST API** yang dibangun menggunakan **Laravel 12** dan database **MySQL** (XAMPP).

---

## 1. Project Background & Case Study
* **Case Study**: **FlipPlay** – *"Watch the episode. Read the next chapter."* (Platform kurasi anime, drama, manga, dan light novel dalam satu aplikasi dengan fitur kurasi emosi *The Vibe Grid*).
* **Evolution**:
  * **Module 3**: Simulasi backend engine berbasis terminal/CLI menggunakan PHP murni dengan paradigma OOP (Class `Media`, `Anime`, `Manga`, `User`, `Library`, *inheritance*, *polymorphism*, *encapsulation*, dan *type hinting*).
  * **Module 4 (Current Demo)**: Melanjutkan logika bisnis Module 3 menjadi **RESTful API** berbasis framework **Laravel 12** yang terhubung langsung ke database relasional nyata (**MySQL** via XAMPP) dan dapat diakses oleh client seperti **Postman** atau frontend.

---

## 2. Grading Rubric Compliance Matrix (Demo Total 80%)

| Komponen Rubrik | Bobot | Status | Bukti Implementasi & File Terkait |
|---|:---:|:---:|---|
| **1. Complete CRUD API with appropriate status codes** | 20% | ✅ **100% Selesai** | `MediaController` mengimplementasikan method lengkap:<br>• `index` (200 OK + filter query `?title=...` & `?vibe=...`)<br>• `show` (200 OK via Route Model Binding + eager loaded `users`)<br>• `store` (201 Created via `StoreMediaRequest`)<br>• `update` (200 OK via `UpdateMediaRequest`)<br>• `destroy` (200 OK / JSON message sukses). |
| **2. Eloquent Relationships** | 20% | ✅ **100% Selesai** | Relasi *Many-to-Many* (`belongsToMany`) antara entitas `Media` dan `User` melalui tabel pivot `media_user` (kolom: `status`, `notes`, timestamps). Dilengkapi eager loading (`$media->load('users')`, `$user->load('media.users')`) untuk mencegah masalah N+1 query. |
| **3. Form Request Validation & 422 Handling** | 15% | ✅ **100% Selesai** | Pemisahan logika validasi di `StoreMediaRequest` dan `UpdateMediaRequest` (aturan: `required`, `unique:media,title`, enum `in:anime,manga,light_novel`, numeric rating 0-10, digit tahun) dengan pesan error kustom dalam bahasa Indonesia dan otomatis menghasilkan status HTTP **422 Unprocessable Content**. |
| **4. API Resources** | 10% | ✅ **100% Selesai** | Format respons JSON konsisten menggunakan `MediaResource` dan `UserResource`. Memanfaatkan kondisional `$this->whenLoaded('users')`, `$this->whenLoaded('media')`, dan `$this->whenPivotLoaded('media_user')`. |
| **5. Custom Actions beyond standard CRUD** | 10% | ✅ **100% Selesai** | `UserCollectionController` mengelola relasi tabel di luar CRUD standar:<br>• `GET /api/users/{user}/collection`: Menampilkan koleksi user.<br>• `POST /api/users/{user}/collection`: Menambahkan media ke koleksi (*attach*) dengan proteksi duplikasi (422 jika media sudah ada).<br>• `DELETE /api/users/{user}/collection/{media}`: Menghapus media dari koleksi (*detach* dengan validasi 404 jika media tidak ditemukan di koleksi). |
| **6. Endpoint Testing: Happy & Failure Path (Postman)** | 5% | ✅ **100% Selesai** | Disediakan file `FlipPlay_API.postman_collection.json` (16 skenario siap import: Happy Path 200/201 dan Failure Path 404/422). Diverifikasi pula dengan automated test `php artisan test` (**17 passed, 167 assertions** 100% hijau). |

---

## 3. Directory & Code Architecture

```text
FlipPlay/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Controller.php                 # Base Controller
│   │   │   ├── MediaController.php            # CRUD Media & Query Filter
│   │   │   └── UserCollectionController.php   # Custom Action Koleksi User (Attach/Detach)
│   │   ├── Requests/
│   │   │   ├── StoreMediaRequest.php          # Form Request POST Media
│   │   │   └── UpdateMediaRequest.php         # Form Request PATCH Media
│   │   └── Resources/
│   │       ├── MediaResource.php              # JSON Resource Media (whenLoaded users)
│   │       └── UserResource.php               # JSON Resource User (whenLoaded media & pivot)
│   └── Models/
│       ├── Media.php                          # Model Media (belongsToMany User)
│       └── User.php                           # Model User (belongsToMany Media)
├── database/
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 2026_11_24_000001_create_media_table.php       # Skema tabel media
│   │   └── 2026_11_24_000002_create_media_user_table.php  # Skema pivot media_user
│   └── seeders/
│       └── DatabaseSeeder.php                 # Seed 3 Users, 8 Media, & 8 Pivot records
├── routes/
│   └── api.php                                # Seluruh rute REST API
├── tests/
│   └── Feature/
│       ├── MediaApiTest.php                   # 9 Automated Feature Tests CRUD
│       └── UserCollectionApiTest.php          # 6 Automated Feature Tests Koleksi
├── FlipPlay_API.postman_collection.json       # Postman Collection v2.1 siap import
└── .env                                       # Konfigurasi MySQL XAMPP (flipplay_db)
```

---

## 4. Database Schema

### Tabel `media`
* `id`: BIGINT (Auto Increment, Primary Key)
* `title`: VARCHAR (Unique, Not Null)
* `type`: VARCHAR (e.g. `anime`, `manga`, `light_novel`)
* `vibe`: VARCHAR (e.g. `High-Energy`, `Melancholy`, `Cozy-Escapism`, `Binge-Mode`)
* `rating`: DECIMAL(3, 1), Nullable
* `synopsis`: TEXT, Nullable
* `release_year`: INT, Nullable
* `created_at`, `updated_at`: TIMESTAMP

### Tabel `users`
* `id`: BIGINT (Auto Increment, Primary Key)
* `name`: VARCHAR (Not Null)
* `email`: VARCHAR (Unique, Not Null)
* `password`: VARCHAR (Hashed, Not Null)
* `created_at`, `updated_at`: TIMESTAMP

### Tabel Pivot `media_user`
* `id`: BIGINT (Auto Increment, Primary Key)
* `user_id`: BIGINT (Foreign Key -> `users.id`, `cascadeOnDelete`)
* `media_id`: BIGINT (Foreign Key -> `media.id`, `cascadeOnDelete`)
* `status`: VARCHAR (Default: `plan_to_consume`, opsi: `watching`, `reading`, `completed`)
* `notes`: VARCHAR, Nullable
* `created_at`, `updated_at`: TIMESTAMP
* `UNIQUE(user_id, media_id)`: Memastikan 1 media tidak dapat ditambahkan lebih dari sekali ke koleksi pengguna yang sama.

---

## 5. API Endpoints Map (`php artisan route:list`)

```text
+-----------+-------------------------------------+-----------------------------+-----------------------------------+
| Method    | URI                                 | Name                        | Action                            |
+-----------+-------------------------------------+-----------------------------+-----------------------------------+
| GET|HEAD  | api/media                           | media.index                 | MediaController@index             |
| POST      | api/media                           | media.store                 | MediaController@store             |
| GET|HEAD  | api/media/{media}                   | media.show                  | MediaController@show              |
| PUT|PATCH | api/media/{media}                   | media.update                | MediaController@update            |
| DELETE    | api/media/{media}                   | media.destroy               | MediaController@destroy           |
| GET|HEAD  | api/users/{user}/collection         | -                           | UserCollectionController@index    |
| POST      | api/users/{user}/collection         | -                           | UserCollectionController@store    |
| DELETE    | api/users/{user}/collection/{media} | -                           | UserCollectionController@destroy  |
+-----------+-------------------------------------+-----------------------------+-----------------------------------+
```

---

## 6. Testing Scenarios in Postman Collection

File: **`FlipPlay_API.postman_collection.json`**

### Folder 1: Media (Standard CRUD)
1. **List All Media** (`GET /api/media`): Status 200 OK, paginated list.
2. **Search Media by Title** (`GET /api/media?title=Frieren`): Status 200 OK, query filter substring match.
3. **Filter Media by Vibe** (`GET /api/media?vibe=High-Energy`): Status 200 OK, filter genre/mood *The Vibe Grid*.
4. **Get Media Details with Users** (`GET /api/media/1`): Status 200 OK, eager loading data user yang mengoleksi.
5. **Get Non-Existent Media [Failure]** (`GET /api/media/99999`): Status 404 Not Found.
6. **Create Media [Happy Path]** (`POST /api/media`): Status 201 Created dengan body JSON lengkap.
7. **Create Media - Empty Title [Failure]** (`POST /api/media`): Status 422 Unprocessable Content (`Judul media wajib diisi.`).
8. **Create Media - Duplicate Title [Failure]** (`POST /api/media`): Status 422 Unprocessable Content (`Judul media sudah terdaftar di sistem.`).
9. **Update Media [Happy Path]** (`PATCH /api/media/1`): Status 200 OK, update parsial rating & vibe.
10. **Delete Media [Happy Path]** (`DELETE /api/media/8`): Status 200 OK dengan pesan sukses.

### Folder 2: User Collection (Custom Actions / Relationships)
1. **Get User Collection** (`GET /api/users/1/collection`): Status 200 OK, daftar media koleksi User #1 (*Arima Kousei*) beserta data pivot (`status`, `notes`, `added_at`).
2. **Add Media to Collection [Happy Path]** (`POST /api/users/1/collection`): Status 201 Created, melampirkan (*attach*) Media #5 ke koleksi User #1.
3. **Add Duplicate Media [Failure]** (`POST /api/users/1/collection`): Status 422 Unprocessable Content (`Media ini sudah ada dalam koleksi pengguna.`).
4. **Add Non-Existent Media [Failure]** (`POST /api/users/1/collection`): Status 422 Unprocessable Content (`media_id` tidak ada di database).
5. **Remove Media from Collection [Happy Path]** (`DELETE /api/users/1/collection/1`): Status 200 OK, melepaskan (*detach*) relasi.
6. **Remove Media Not in Collection [Failure]** (`DELETE /api/users/1/collection/99`): Status 404 Not Found (`Media tidak ditemukan di dalam koleksi pengguna ini.`).

---

## 7. How to Run & Verify

1. **Start MySQL di XAMPP**:
   Buka XAMPP Control Panel, pastikan service **MySQL** dalam status running (port 3306).

2. **Migrate & Seed Database**:
   ```bash
   php artisan migrate:fresh --seed
   ```
   *(Akan membuat tabel `users`, `media`, `media_user` dan mengisikan data awal 3 users, 8 media, dan 8 relasi koleksi).*

3. **Jalankan Server Development**:
   ```bash
   php artisan serve
   ```
   API aktif di `http://127.0.0.1:8000`.

4. **Jalankan Automated Tests**:
   ```bash
   php artisan test
   ```
   Hasil: `17 passed (167 assertions)` 100% green.

5. **Import & Jalankan Postman**:
   * Buka Postman -> Klik **Import** -> Pilih `FlipPlay_API.postman_collection.json`.
   * Klik tombol **Send** pada request yang diinginkan untuk memvalidasi respon JSON, status code, dan validasi error 422/404.
