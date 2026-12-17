# Aplikasi Katalog Peralatan Kantor

Aplikasi web katalog peralatan kantor berbasis **Laravel** dan **MySQL** dengan lingkungan pengembangan **Docker** (Nginx + PHP-FPM 8.4 + MySQL 8.0 + Node.js/Vite + Tailwind CSS).

## Fitur Utama

- **Autentikasi & Hak Akses (Role-Based Access Control)**
  - **Admin**: dapat melihat, menambah, mengubah, dan menghapus data peralatan.
  - **Viewer**: hanya dapat melihat daftar peralatan. Pembatasan akses ditegakkan di backend melalui middleware (`EnsureUserIsAdmin`) dan `EquipmentPolicy`.
- **Manajemen Data Peralatan**
  - Atribut: `kode` (unik, wajib), `nama` (wajib), `kategori` (wajib, disiapkan melalui seeder), dan `status` (`aktif` / `nonaktif`).
  - Validasi backend menolak kode duplikat saat penambahan maupun pengubahan ke kode milik peralatan lain, namun mengizinkan penyimpanan saat mengubah data tanpa mengganti kode peralatan.
- **REST API Terautentikasi**
  - Endpoint `GET /api/equipments` mengembalikan daftar peralatan dalam format JSON dan menolak permintaan tanpa autentikasi dengan status `401 Unauthorized`.
  - Halaman daftar peralatan mengambil data secara langsung melalui HTTP request (`fetch`) ke endpoint `GET /api/equipments`.
- **UI/UX Responsif**
  - Tampilan tabel di desktop dan kartu di perangkat seluler, dilengkapi state memuat (loading skeleton), data kosong, kegagalan memuat data (dengan tombol coba lagi), pesan validasi, feedback hasil proses, serta modal konfirmasi sebelum menghapus.

---

## Prasyarat

- [Docker](https://www.docker.com/) & Docker Compose (`docker compose`)

---

## Cara Instalasi dan Menjalankan Aplikasi

1. **Salin file environment**
   ```bash
   cp .env.example .env
   ```
   *(Konfigurasi default `.env.example` sudah disesuaikan untuk Docker Compose dengan MySQL service `db`.)*

2. **Build dan jalankan container Docker**
   ```bash
   docker compose up -d --build
   ```
   Saat pertama kali dijalankan, entrypoint container otomatis memastikan:
   - dependensi Composer terpasang (`vendor/`),
   - `APP_KEY` ter-generate jika masih kosong,
   - aset frontend Vite/Tailwind ter-build (`public/build/`).

3. **Akses aplikasi di browser**
   ```
   http://localhost:8000
   ```
   *(Port host dapat diubah melalui variabel `APP_PORT` pada file `.env` jika port `8000` sudah digunakan.)*

---

## Cara Menyiapkan Database

Jalankan migrasi dan seeder melalui container `app`:

```bash
docker compose exec app php artisan migrate --seed
```

Untuk mereset ulang database dan mengisi ulang seluruh data awal:

```bash
docker compose exec app php artisan migrate:fresh --seed
```

Seeder akan menyiapkan:
- **2 akun uji** (`admin` dan `viewer`) melalui `UserSeeder`
- **5 kategori peralatan** melalui `CategorySeeder`
- **6 contoh data peralatan** melalui `EquipmentSeeder`

---

## Akun Uji (Admin & Viewer)

| Peran  | Email                 | Password   | Hak Akses                                      |
|--------|-----------------------|------------|------------------------------------------------|
| Admin  | `admin@katalog.test`  | `password` | Melihat, menambah, mengubah, dan menghapus     |
| Viewer | `viewer@katalog.test` | `password` | Hanya melihat daftar peralatan                 |

---

## Cara Mencoba REST API

Endpoint API dilindungi oleh Laravel Sanctum (mendukung cookie session untuk frontend Blade dan Bearer Token untuk klien API).

### 1. Uji akses tanpa autentikasi (harus ditolak `401 Unauthorized`)

```bash
curl -i http://localhost:8000/api/equipments
```

### 2. Login API untuk mendapatkan Bearer Token

```bash
curl -s -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"email":"admin@katalog.test","password":"password"}'
```

Salin nilai `token` dari respons JSON di atas.

### 3. Ambil daftar peralatan dengan Bearer Token

```bash
curl -i http://localhost:8000/api/equipments \
  -H "Accept: application/json" \
  -H "Authorization: Bearer <TOKEN_ANDA>"
```

### 4. Logout / cabut token (opsional)

```bash
curl -s -X POST http://localhost:8000/api/logout \
  -H "Accept: application/json" \
  -H "Authorization: Bearer <TOKEN_ANDA>"
```

---

## Perintah Menjalankan Tes Otomatis

Jalankan seluruh test suite PHPUnit di dalam container `app`:

```bash
docker compose exec app php artisan test
```

Untuk memeriksa formatting kode dengan Laravel Pint:

```bash
docker compose exec app ./vendor/bin/pint --test
```

Tes otomatis mencakup skenario:
- Viewer tidak dapat menambah, mengubah, atau menghapus data melalui backend (`403 Forbidden`).
- Penambahan peralatan dengan kode duplikat ditolak validasi backend.
- Pengubahan data peralatan tanpa mengganti kode berhasil disimpan.
- Pengubahan data ke kode milik peralatan lain ditolak.
- Permintaan API tanpa autentikasi ditolak dengan HTTP `401`, sedangkan pengguna terautentikasi mendapatkan daftar JSON peralatan.
