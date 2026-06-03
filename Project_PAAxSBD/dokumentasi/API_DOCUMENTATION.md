# Dokumentasi API SportNear

## Daftar Isi

- [Base URL dan Format Response](#base-url-dan-format-response)
- [Ringkasan Endpoint per Fitur](#ringkasan-endpoint-per-fitur)
- [1. Health](#1-health)
  - [GET `/health`](#get-health)
- [2. Authentication](#2-authentication)
  - [POST `/register`](#post-register)
  - [POST `/login`](#post-login)
  - [GET `/me`](#get-me)
  - [POST `/logout`](#post-logout)
- [3. Kategori](#3-kategori)
  - [GET `/categories`](#get-categories)
  - [GET `/categories/{id}`](#get-categoriesid)
- [4. Fasilitas Public](#4-fasilitas-public)
  - [GET `/places`](#get-places)
  - [GET `/places/{id}`](#get-placesid)
- [5. Rekomendasi](#5-rekomendasi)
  - [GET `/recommendations`](#get-recommendations)
- [6. Area dan Spatial Analysis](#6-area-dan-spatial-analysis)
  - [GET `/areas/sumbersari`](#get-areassumbersari)
  - [GET `/spatial/buffer`](#get-spatialbuffer)
  - [GET `/spatial/metrics`](#get-spatialmetrics)
- [7. Favorites](#7-favorites)
  - [GET `/favorites`](#get-favorites)
  - [POST `/favorites`](#post-favorites)
  - [DELETE `/favorites/{placeId}`](#delete-favoritesplaceid)
- [8. Reviews](#8-reviews)
  - [GET `/places/{placeId}/reviews`](#get-placesplaceidreviews)
  - [POST `/places/{placeId}/reviews`](#post-placesplaceidreviews)
- [9. Admin Dashboard](#9-admin-dashboard)
  - [GET `/admin/dashboard`](#get-admindashboard)
- [10. Admin CRUD Fasilitas](#10-admin-crud-fasilitas)
  - [GET `/admin/places`](#get-adminplaces)
  - [GET `/admin/places/{id}`](#get-adminplacesid)
  - [POST `/admin/places`](#post-adminplaces)
  - [POST `/admin/places/{id}` atau PUT `/admin/places/{id}`](#post-adminplacesid-atau-put-adminplacesid)
  - [DELETE `/admin/places/{id}`](#delete-adminplacesid)
- [11. Admin CRUD Kategori](#11-admin-crud-kategori)
  - [GET `/admin/categories`](#get-admincategories)
  - [POST `/admin/categories`](#post-admincategories)
  - [PUT `/admin/categories/{id}`](#put-admincategoriesid)
  - [DELETE `/admin/categories/{id}`](#delete-admincategoriesid)
- [12. Role Matrix](#12-role-matrix)

## Base URL dan Format Response

Base URL lokal:

```txt
http://127.0.0.1:8000/api
```

Header umum:

```txt
Accept: application/json
Authorization: Bearer {token}   // untuk endpoint login/admin
```

Format sukses:

```json
{
  "success": true,
  "message": "Berhasil",
  "data": {},
  "errors": null,
  "meta": null
}
```

Format error:

```json
{
  "success": false,
  "message": "Terjadi kesalahan",
  "data": null,
  "errors": {},
  "meta": null
}
```

## Ringkasan Endpoint per Fitur

| Fitur | Method | Endpoint | Role |
| --- | --- | --- | --- |
| Health | GET | `/health` | Guest |
| Register | POST | `/register` | Guest |
| Login | POST | `/login` | Guest |
| Me | GET | `/me` | Customer/Admin |
| Logout | POST | `/logout` | Customer/Admin |
| Kategori Public | GET | `/categories` | Guest |
| Detail Kategori | GET | `/categories/{id}` | Guest |
| Fasilitas Public | GET | `/places` | Guest |
| Detail Fasilitas | GET | `/places/{id}` | Guest |
| Rekomendasi | GET | `/recommendations` | Guest/Customer/Admin |
| Polygon Sumbersari | GET | `/areas/sumbersari` | Guest |
| Spatial Buffer | GET | `/spatial/buffer` | Guest/Admin UI |
| Spatial Metrics | GET | `/spatial/metrics` | Guest/Admin UI |
| Favorite List | GET | `/favorites` | Customer/Admin |
| Favorite Create | POST | `/favorites` | Customer/Admin |
| Favorite Delete | DELETE | `/favorites/{placeId}` | Customer/Admin |
| Review List | GET | `/places/{placeId}/reviews` | Guest |
| Review Create | POST | `/places/{placeId}/reviews` | Customer/Admin |
| Admin Dashboard | GET | `/admin/dashboard` | Admin |
| Admin Places List | GET | `/admin/places` | Admin |
| Admin Places Create | POST | `/admin/places` | Admin |
| Admin Places Detail | GET | `/admin/places/{id}` | Admin |
| Admin Places Update | POST/PUT | `/admin/places/{id}` | Admin |
| Admin Places Delete | DELETE | `/admin/places/{id}` | Admin |
| Admin Categories CRUD | GET/POST/PUT/DELETE | `/admin/categories` | Admin |

## 1. Health

### GET `/health`

Role: Guest

Return:

```json
{
  "status": "ok",
  "service": "sportnear-api",
  "timestamp": "2026-06-02T10:00:00.000000Z"
}
```

## 2. Authentication

### POST `/register`

Role: Guest

Required:

| Field | Tipe |
| --- | --- |
| `name` | string |
| `email` | email unique |
| `password` | string min 6 |
| `password_confirmation` | sama dengan password |

Body:

```json
{
  "name": "Customer Baru",
  "email": "customerbaru@sportnear.test",
  "password": "password",
  "password_confirmation": "password"
}
```

Return:

```json
{
  "user": {
    "id": 4,
    "name": "Customer Baru",
    "email": "customerbaru@sportnear.test",
    "role": "customer"
  },
  "token": "jwt-token",
  "token_type": "Bearer",
  "expires_in": 86400
}
```

### POST `/login`

Role: Guest

Required:

| Field | Tipe |
| --- | --- |
| `email` | email |
| `password` | string |

Body:

```json
{
  "email": "admin@sportnear.test",
  "password": "password"
}
```

Return sama seperti register.

### GET `/me`

Role: Customer/Admin

Return:

```json
{
  "id": 1,
  "name": "Admin SportNear",
  "email": "admin@sportnear.test",
  "role": "admin"
}
```

### POST `/logout`

Role: Customer/Admin

Return:

```json
null
```

## 3. Kategori

### GET `/categories`

Role: Guest

Return:

```json
[
  {
    "id": 1,
    "name": "Badminton",
    "slug": "badminton",
    "description": "Kategori tempat olahraga Badminton di Sumbersari, Jember.",
    "icon": "badminton.png"
  }
]
```

### GET `/categories/{id}`

Role: Guest

Return: object kategori.

## 4. Fasilitas Public

### GET `/places`

Role: Guest

Query opsional:

| Parameter | Tipe | Keterangan |
| --- | --- | --- |
| `category_id` | integer | Filter kategori |
| `latitude` | number | Titik latitude user |
| `longitude` | number | Titik longitude user |
| `radius` | number | Radius meter |

Contoh:

```txt
GET /places?latitude=-8.1647&longitude=113.7156&radius=3000&category_id=1
```

Return item:

```json
{
  "id": 1,
  "category_id": 1,
  "category": {
    "id": 1,
    "name": "Badminton",
    "slug": "badminton"
  },
  "name": "DMG Badminton Club",
  "address": "jl simpang karimata no 236...",
  "description": "Tempat Fitness",
  "image_url": "http://127.0.0.1:8000/storage/places/file.png",
  "phone": "0877-5566-2007",
  "rating": 4.9,
  "review_count": 9,
  "opening_hours": "Selasa:[14.00-20.00]",
  "price_range": null,
  "google_maps_url": "https://www.google.com/maps?cid=...",
  "latitude": -8.1782955,
  "longitude": 113.715858,
  "distance": 1512.34,
  "recommendation_score": null,
  "is_favorite": false
}
```

### GET `/places/{id}`

Role: Guest

Return: object fasilitas.

## 5. Rekomendasi

### GET `/recommendations`

Role: Guest/Customer/Admin

Required:

| Parameter | Tipe |
| --- | --- |
| `latitude` | number |
| `longitude` | number |

Opsional:

| Parameter | Tipe | Default |
| --- | --- | --- |
| `radius` | number meter | `3000` |
| `category_id` | integer | null |
| `limit` | integer | `20` |

Contoh:

```txt
GET /recommendations?latitude=-8.1647&longitude=113.7156&radius=3000&limit=10
```

Return: array fasilitas dengan `distance` dan `recommendation_score`.

## 6. Area dan Spatial Analysis

### GET `/areas/sumbersari`

Role: Guest

Return:

```json
{
  "type": "Feature",
  "geometry": {
    "type": "Polygon",
    "coordinates": []
  },
  "properties": {
    "id": 1,
    "name": "Sumbersari",
    "type": "Kecamatan",
    "city": "Jember",
    "province": "Jawa Timur"
  }
}
```

### GET `/spatial/buffer`

Role: Guest/Admin UI

Required:

| Parameter | Tipe |
| --- | --- |
| `latitude` | number |
| `longitude` | number |

Opsional:

| Parameter | Tipe | Default |
| --- | --- | --- |
| `radius` | number meter | `1000` |

Return:

```json
{
  "radius_meter": 1000,
  "places": []
}
```

### GET `/spatial/metrics`

Role: Guest/Admin UI

Return:

```json
{
  "sumbersari_area_meter_square": 46920664.39,
  "total_roads": 2534,
  "total_road_length_meter": 386109.89
}
```

## 7. Favorites

### GET `/favorites`

Role: Customer/Admin

Return: array fasilitas favorite milik user login.

### POST `/favorites`

Role: Customer/Admin

Required:

| Field | Tipe |
| --- | --- |
| `place_id` | integer existing `sport_places.id` |

Body:

```json
{
  "place_id": 1
}
```

Return: object fasilitas yang berhasil difavoritkan.

### DELETE `/favorites/{placeId}`

Role: Customer/Admin

Return:

```json
null
```

## 8. Reviews

### GET `/places/{placeId}/reviews`

Role: Guest

Return:

```json
[
  {
    "id": 1,
    "place_id": 1,
    "user_name": "Customer SportNear",
    "rating": 5,
    "comment": "Tempat nyaman."
  }
]
```

### POST `/places/{placeId}/reviews`

Role: Customer/Admin

Required:

| Field | Tipe |
| --- | --- |
| `rating` | number 1-5 |

Opsional:

| Field | Tipe |
| --- | --- |
| `comment` | string nullable |

Body:

```json
{
  "rating": 5,
  "comment": "Tempat nyaman dan bersih."
}
```

Return: object review. Backend otomatis update `rating` dan `review_count` fasilitas.

## 9. Admin Dashboard

### GET `/admin/dashboard`

Role: Admin

Return:

```json
{
  "total_places": 41,
  "total_categories": 4,
  "total_reviews": 4,
  "average_rating": 4.5
}
```

## 10. Admin CRUD Fasilitas

Semua endpoint butuh token role `admin`.

### GET `/admin/places`

Return: array fasilitas.

### GET `/admin/places/{id}`

Return: object fasilitas.

### POST `/admin/places`

Content-Type: `multipart/form-data`

Required:

| Field | Tipe |
| --- | --- |
| `category_id` | integer |
| `name` | string |
| `address` | string |
| `latitude` | number |
| `longitude` | number |

Opsional:

| Field | Tipe |
| --- | --- |
| `description` | string |
| `image_file` | file image `jpg/jpeg/png/webp`, max 2MB |
| `phone` | string |
| `rating` | number 0-5 |
| `review_count` | integer |
| `opening_hours` | string |
| `price_range` | string |
| `google_maps_url` | string |

Return: object fasilitas. Field `image_url` berisi URL publik file upload.

### POST `/admin/places/{id}` atau PUT `/admin/places/{id}`

Role: Admin

Input sama seperti create. Gunakan `POST` multipart saat update dengan file gambar.

### DELETE `/admin/places/{id}`

Role: Admin

Menghapus fasilitas dan file gambar lokal jika ada.

## 11. Admin CRUD Kategori

### GET `/admin/categories`

Role: Admin

Return: array kategori.

### POST `/admin/categories`

Role: Admin

Required:

| Field | Tipe |
| --- | --- |
| `name` | string unique |

Opsional:

| Field | Tipe |
| --- | --- |
| `description` | string |
| `icon` | string |

### PUT `/admin/categories/{id}`

Input sama seperti create.

### DELETE `/admin/categories/{id}`

Kategori tidak bisa dihapus jika masih digunakan oleh fasilitas.

## 12. Role Matrix

| Endpoint Group | Guest | Customer | Admin |
| --- | --- | --- | --- |
| Health | Ya | Ya | Ya |
| Register/Login | Ya | Ya | Ya |
| Public places/categories/recommendations | Ya | Ya | Ya |
| Area/spatial public | Ya | Ya | Ya |
| Favorite | Tidak | Ya | Ya |
| Create review | Tidak | Ya | Ya |
| Admin dashboard | Tidak | Tidak | Ya |
| CRUD places/categories | Tidak | Tidak | Ya |
