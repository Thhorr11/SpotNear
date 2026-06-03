# Dokumentasi Aplikasi SportNear

## Daftar Isi

- [1. Ringkasan Aplikasi](#1-ringkasan-aplikasi)
- [2. Urutan Fitur, Endpoint, Input, dan Kode](#2-urutan-fitur-endpoint-input-dan-kode)
  - [Input POST/PUT Utama](#input-postput-utama)
- [3. Kode yang Dipakai](#3-kode-yang-dipakai)
  - [Controller API](#controller-api)
  - [Model dan Tabel](#model-dan-tabel)
  - [Spatial Query PostGIS](#spatial-query-postgis)
- [4. Class Diagram](#4-class-diagram)
- [5. Flowchart Aplikasi](#5-flowchart-aplikasi)
  - [Flow Guest Melihat dan Mencari Fasilitas](#flow-guest-melihat-dan-mencari-fasilitas)
  - [Flow Customer Favorite dan Review](#flow-customer-favorite-dan-review)
  - [Flow Admin CRUD Fasilitas](#flow-admin-crud-fasilitas)
  - [Flow Analisis Spasial Admin](#flow-analisis-spasial-admin)
- [6. Cara Menjalankan](#6-cara-menjalankan)

## 1. Ringkasan Aplikasi

SportNear adalah aplikasi rekomendasi tempat olahraga di wilayah Sumbersari, Jember. Aplikasi menyediakan daftar fasilitas olahraga, peta lokasi, rekomendasi berdasarkan jarak, fitur favorit, review, CRUD admin, upload gambar fasilitas, polygon wilayah Sumbersari, dan analisis spasial PostGIS.

Backend menggunakan Laravel, PostgreSQL + PostGIS, JWT stateless authentication, dan response JSON standar melalui `App\Helpers\ApiResponse`.

Seeder utama fasilitas menggunakan file:

```txt
tempat_olahraga_sumbersari.json
```

Credential seeder:

```txt
Admin    : admin@sportnear.test / password
Customer : customer@sportnear.test / password
Customer : rani@sportnear.test / password
```

## 2. Urutan Fitur, Endpoint, Input, dan Kode

| Urutan | Fitur | Endpoint Utama | Role | Kode Backend |
| --- | --- | --- | --- | --- |
| 1 | Health Check | `GET /api/health` | Guest | `routes/api.php` |
| 2 | Register | `POST /api/register` | Guest | `AuthController::register` |
| 3 | Login | `POST /api/login` | Guest | `AuthController::login`, `AuthService`, `JwtService` |
| 4 | Profil User | `GET /api/me` | Customer/Admin | `AuthController::me`, `JwtAuthMiddleware` |
| 5 | Logout | `POST /api/logout` | Customer/Admin | `AuthController::logout` |
| 6 | Kategori Public | `GET /api/categories` | Guest | `CategoryController::index` |
| 7 | Detail Kategori | `GET /api/categories/{id}` | Guest | `CategoryController::show` |
| 8 | Daftar Fasilitas | `GET /api/places` | Guest | `PlaceController::index` |
| 9 | Detail Fasilitas | `GET /api/places/{id}` | Guest | `PlaceController::show` |
| 10 | Rekomendasi | `GET /api/recommendations` | Guest/Customer/Admin | `RecommendationController::index` |
| 11 | Polygon Sumbersari | `GET /api/areas/sumbersari` | Guest | `AreaController::sumbersari` |
| 12 | Analisis Buffer | `GET /api/spatial/buffer` | Guest/Admin UI | `SpatialAnalysisController::buffer` |
| 13 | Metrik Spasial | `GET /api/spatial/metrics` | Guest/Admin UI | `SpatialAnalysisController::metrics` |
| 14 | Favorite | `GET/POST/DELETE /api/favorites` | Customer/Admin | `FavoriteController` |
| 15 | Review | `GET/POST /api/places/{id}/reviews` | GET Guest, POST Customer/Admin | `ReviewController` |
| 16 | Dashboard Admin | `GET /api/admin/dashboard` | Admin | `AdminDashboardController` |
| 17 | CRUD Fasilitas | `/api/admin/places` | Admin | `PlaceController::store/update/destroy` |
| 18 | CRUD Kategori | `/api/admin/categories` | Admin | `CategoryController::store/update/destroy` |

### Input POST/PUT Utama

Register:

```json
{
  "name": "Nama User",
  "email": "user@example.com",
  "password": "password",
  "password_confirmation": "password"
}
```

Login:

```json
{
  "email": "admin@sportnear.test",
  "password": "password"
}
```

Tambah/edit fasilitas menggunakan `multipart/form-data`:

| Field | Wajib | Keterangan |
| --- | --- | --- |
| `category_id` | Ya | ID kategori olahraga |
| `name` | Ya | Nama fasilitas |
| `address` | Ya | Alamat fasilitas |
| `latitude` | Ya | Latitude hasil pointing map |
| `longitude` | Ya | Longitude hasil pointing map |
| `description` | Tidak | Deskripsi fasilitas |
| `phone` | Tidak | Nomor telepon |
| `opening_hours` | Tidak | Jam operasional |
| `google_maps_url` | Tidak | URL Google Maps |
| `rating` | Tidak | Rating awal 0-5 |
| `review_count` | Tidak | Jumlah review awal |
| `price_range` | Tidak | Rentang harga |
| `image_file` | Tidak | File gambar `jpg`, `jpeg`, `png`, `webp`, max 2MB |

Tambah/edit kategori:

```json
{
  "name": "Badminton",
  "description": "Kategori tempat badminton",
  "icon": "badminton.png"
}
```

Tambah favorite:

```json
{
  "place_id": 1
}
```

Tambah review:

```json
{
  "rating": 5,
  "comment": "Tempat nyaman dan bersih."
}
```

## 3. Kode yang Dipakai

### Controller API

| Controller | Fungsi |
| --- | --- |
| `AuthController` | Register, login, profil user, logout |
| `CategoryController` | Public kategori dan CRUD kategori admin |
| `PlaceController` | Public fasilitas dan CRUD fasilitas admin |
| `RecommendationController` | Rekomendasi fasilitas berbasis jarak PostGIS |
| `AreaController` | GeoJSON polygon wilayah Sumbersari |
| `SpatialAnalysisController` | Buffer analysis, luas wilayah, panjang jalan |
| `FavoriteController` | List, tambah, hapus favorite user |
| `ReviewController` | List dan tambah review |
| `AdminDashboardController` | Ringkasan dashboard admin |

### Model dan Tabel

| Model | Tabel |
| --- | --- |
| `User` | `users` |
| `SportCategory` | `sport_categories` |
| `SportPlace` | `sport_places` |
| `Favorite` | `favorites` |
| `Review` | `reviews` |
| `SumbersariArea` | `sumbersari_areas` |
| `Road` | `roads` |
| `UserLocation` | `user_locations` |
| `RecommendationLog` | `recommendation_logs` |

### Spatial Query PostGIS

| Fungsi PostGIS | Lokasi Kode | Kegunaan |
| --- | --- | --- |
| `ST_Distance` | `RecommendationController`, `PlaceController`, `SpatialAnalysisController` | Menghitung jarak titik user ke fasilitas |
| `ST_DWithin` | `RecommendationController`, `PlaceController` | Filter fasilitas dalam radius |
| `ST_Contains` | `PlaceController` | Menentukan titik fasilitas berada dalam polygon Sumbersari |
| `ST_Buffer` | `SpatialAnalysisController` | Membuat area radius dari titik |
| `ST_Intersects` | `SpatialAnalysisController` | Mencari fasilitas yang masuk buffer |
| `ST_Area` | `SpatialAnalysisController` | Menghitung luas polygon Sumbersari |
| `ST_Length` | `SpatialAnalysisController` | Menghitung total panjang jalan |
| `ST_AsGeoJSON` | `AreaController` | Mengirim polygon ke frontend sebagai GeoJSON |

## 4. Class Diagram

```mermaid
classDiagram
    class User {
      id
      name
      email
      password
      role
    }

    class SportCategory {
      id
      name
      slug
      description
      icon
    }

    class SportPlace {
      id
      sport_category_id
      sumbersari_area_id
      road_id
      created_by
      name
      address
      rating
      review_count
      latitude
      longitude
      geom
    }

    class Favorite {
      id
      user_id
      sport_place_id
    }

    class Review {
      id
      user_id
      sport_place_id
      rating
      comment
    }

    class SumbersariArea {
      id
      name
      type
      city
      province
      geom
    }

    class Road {
      id
      name
      type
      geom
    }

    class RecommendationLog {
      id
      user_id
      sport_place_id
      distance_meter
      recommendation_score
      searched_at
    }

    User "1" --> "many" Favorite
    User "1" --> "many" Review
    User "1" --> "many" SportPlace : created_by
    SportCategory "1" --> "many" SportPlace
    SportPlace "1" --> "many" Favorite
    SportPlace "1" --> "many" Review
    SportPlace "1" --> "many" RecommendationLog
    SumbersariArea "1" --> "many" SportPlace
    Road "1" --> "many" SportPlace
```

## 5. Flowchart Aplikasi

### Flow Guest Melihat dan Mencari Fasilitas

```mermaid
flowchart TD
    A[Guest membuka aplikasi] --> B[GET categories dan places]
    B --> C[Frontend tampilkan list dan map]
    C --> D{User pakai lokasi?}
    D -- Ya --> E[GET recommendations dengan latitude longitude radius]
    E --> F[Backend hitung ST_Distance dan ST_DWithin]
    F --> G[Frontend tampilkan rekomendasi terdekat]
    D -- Tidak --> H[Frontend tampilkan daftar fasilitas umum]
```

### Flow Customer Favorite dan Review

```mermaid
flowchart TD
    A[Customer login] --> B[Backend kirim JWT]
    B --> C[Customer buka detail fasilitas]
    C --> D{Aksi user}
    D -- Simpan favorite --> E[POST /api/favorites]
    D -- Kirim review --> F[POST /api/places/{id}/reviews]
    F --> G[Backend update rating dan review_count]
    E --> H[Frontend refresh data]
    G --> H
```

### Flow Admin CRUD Fasilitas

```mermaid
flowchart TD
    A[Admin login] --> B[Masuk dashboard admin]
    B --> C[Tambah/Edit fasilitas]
    C --> D[Admin pilih titik pada map]
    D --> E[Latitude longitude otomatis terisi]
    E --> F[Backend cek ST_Contains polygon Sumbersari]
    F --> G[Upload image_file jika ada]
    G --> H[Simpan path gambar di database]
    H --> I[Update geom fasilitas dengan ST_MakePoint]
```

### Flow Analisis Spasial Admin

```mermaid
flowchart TD
    A[Admin buka dashboard] --> B[GET /api/spatial/metrics]
    B --> C[Tampilkan ST_Area dan ST_Length]
    A --> D[Input titik dan radius buffer]
    D --> E[GET /api/spatial/buffer]
    E --> F[Backend pakai ST_Buffer dan ST_Intersects]
    F --> G[Tampilkan fasilitas dalam radius]
```

## 6. Cara Menjalankan

```bash
composer install
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve
```

Frontend:

```bash
cd ../FE_PAAXSBD
npm install
npm run dev
```

Base URL API:

```txt
http://127.0.0.1:8000/api
```
