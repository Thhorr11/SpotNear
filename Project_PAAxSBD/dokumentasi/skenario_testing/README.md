# Skenario Testing SportNear

Dokumen ini menjelaskan behavior pengguna yang perlu diuji setelah backend dan frontend berjalan.

## 1. Guest Melihat Data Public

Tujuan: memastikan pengguna tanpa login bisa melihat data public.

Langkah:

1. Buka aplikasi frontend.
2. Buka halaman beranda.
3. Frontend memanggil `GET /api/places`.
4. Frontend memanggil `GET /api/categories`.
5. Buka halaman peta.
6. Frontend memanggil `GET /api/areas/sumbersari`.

Ekspektasi:

- Daftar fasilitas tampil.
- Kategori tampil.
- Marker fasilitas tampil di map.
- Polygon Sumbersari tampil dan bisa di-toggle.

## 2. Guest Mencari Rekomendasi

Tujuan: memastikan rekomendasi berbasis jarak berjalan.

Langkah:

1. Buka halaman rekomendasi.
2. Klik gunakan lokasi atau gunakan koordinat contoh.
3. Frontend memanggil `GET /api/recommendations?latitude=-8.1647&longitude=113.7156&radius=3000`.

Ekspektasi:

- Data rekomendasi tampil.
- Setiap item memiliki `distance`.
- Urutan mempertimbangkan `recommendation_score`.
- Backend menggunakan `ST_Distance` dan `ST_DWithin`.

## 3. Customer Login, Favorite, dan Review

Tujuan: memastikan fitur user berjalan dengan token JWT.

Credential:

```txt
customer@sportnear.test / password
```

Langkah:

1. Login customer.
2. Buka detail fasilitas.
3. Tambahkan fasilitas ke favorite.
4. Buka halaman favorite.
5. Kirim review rating 1-5.

Ekspektasi:

- Login mengembalikan token.
- Favorite tersimpan dan tampil di `/favorites`.
- Review tampil di detail fasilitas.
- Rating dan `review_count` fasilitas berubah.

## 4. Admin CRUD Kategori

Tujuan: memastikan admin bisa mengelola master kategori.

Credential:

```txt
admin@sportnear.test / password
```

Langkah:

1. Login admin.
2. Buka dashboard admin.
3. Tambah kategori.
4. Edit kategori.
5. Hapus kategori yang tidak digunakan.

Ekspektasi:

- Admin bisa melihat dashboard.
- Kategori baru tampil.
- Kategori bisa diupdate.
- Kategori yang masih digunakan fasilitas tidak bisa dihapus.

## 5. Admin CRUD Fasilitas dan Upload Gambar

Tujuan: memastikan admin bisa mengelola fasilitas dan upload gambar.

Langkah:

1. Login admin.
2. Buka halaman tambah fasilitas.
3. Isi nama, kategori, alamat.
4. Pilih titik pada map picker.
5. Upload `image_file`.
6. Simpan fasilitas.
7. Edit fasilitas dan upload gambar baru.

Ekspektasi:

- Latitude dan longitude otomatis mengikuti marker.
- Jika marker di luar polygon, frontend menampilkan peringatan.
- Backend menyimpan file ke `storage/app/public/places`.
- Database menyimpan path seperti `places/nama-file.png`.
- Response mengembalikan `image_url` yang bisa di-load frontend.

## 6. Admin Analisis Spasial

Tujuan: memastikan fitur spatial query bisa didemokan.

Langkah:

1. Login admin.
2. Buka dashboard admin.
3. Lihat panel Analisis Spasial.
4. Ubah latitude, longitude, dan radius.
5. Klik Analisis.

Ekspektasi:

- Metrik luas Sumbersari tampil dari `GET /api/spatial/metrics`.
- Total jalan dan panjang jalan tampil.
- Tabel buffer menampilkan fasilitas dalam radius.
- Backend menggunakan `ST_Buffer`, `ST_Intersects`, `ST_Area`, dan `ST_Length`.

## 7. Authorization

Tujuan: memastikan role dan token bekerja.

Langkah:

1. Akses `/api/favorites` tanpa token.
2. Akses `/api/admin/dashboard` dengan token customer.
3. Akses `/api/admin/dashboard` dengan token admin.

Ekspektasi:

- Tanpa token mendapat `401`.
- Customer ke endpoint admin mendapat `403`.
- Admin bisa mengakses dashboard.
