# Laporan UAS Praktikum Interoperabilitas — Katalog UMKM API

- **Nama**: Muhammad Endra Gustin
- **NIM**: 362558302145
- **Kelas / Prodi**: TRPL 2E — D4 Teknologi Rekayasa Perangkat Lunak
- **Institusi**: Politeknik Negeri Banyuwangi
- **Mata Kuliah**: Praktikum Interoperabilitas (UAS)
- **Repositori**: https://github.com/EndraKunn/uas_praktikum_api.git

---

## 1. Ringkasan Proyek

**Katalog UMKM API** adalah RESTful API berbasis **Laravel 13** yang mengelola data kategori dan produk UMKM. Proyek ini dibangun di atas struktur dasar repositori praktikum (`Laravel Sanctum`, `Pest 4`, dan `dedoc/scramble` untuk dokumentasi OpenAPI di `/docs/api`) dengan menerapkan enam komponen utama: **Authentikasi**, **Otorisasi**, **CRUD**, **Validation**, **Integration Testing**, dan **Unit Testing**.

---

## 2. Cara Menjalankan Proyek

```bash
git clone [https://github.com/EndraKunn/uas_praktikum_api.git](https://github.com/EndraKunn/uas_praktikum_api.git)
cd uas_praktikum_api
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

Dokumentasi API interaktif (OpenAPI/Scramble) dapat diakses melalui `http://localhost:8000/docs/api`, dan antarmuka dashboard Liquid Glass melalui `http://localhost:8000`.

### Akun Demo (Hasil Seeder)
| Role | Email | Password | Akses Utama |
| :--- | :--- | :--- | :--- |
| `admin` | `admin@umkm.id` | `password123` | Kelola kategori & seluruh produk |
| `umkm` | `umkm@umkm.id` | `password123` | Kelola produk milik sendiri |
| `umkm` | `umkm2@umkm.id` | `password123` | Uji penolakan otorisasi (`403`) antar pemilik |

---

## 3. Implementasi Komponen Wajib UAS

### 3.1 Authentikasi
Implementasi terdapat pada `app/Http/Controllers/Api/AuthController.php` menggunakan **Laravel Sanctum** (`HasApiTokens` pada `app/Models/User.php`):
- `POST /api/register`: Mendaftarkan pengguna baru (otomatis diberi `role = 'umkm'`) dengan hashing password (`Hash::make`).
- `POST /api/login`: Memverifikasi kredensial dan menerbitkan Bearer Token dengan daftar `abilities` sesuai parameter `mode` (`read`, `edit`, `delete`, `manage`).
- `GET /api/profile`: Mengembalikan profil pengguna yang sedang terautentikasi.
- `POST /api/logout`: Menghapus token akses yang sedang digunakan (`currentAccessToken()->delete()`).

### 3.2 Otorisasi
Otorisasi diterapkan secara berlapis pada `routes/api.php`, `bootstrap/app.php`, `app/Support/ProductOwnership.php`, dan `app/Trait/EnsureProductOwnerTrait.php`:
1. **Middleware `auth:sanctum`**: Melindungi seluruh endpoint privat agar menolak request tanpa token valid (`401 Unauthorized`).
2. **Token Abilities (`abilities:...`)**: Membatasi izin token per operasi (`products:read`, `products:create`, `products:update`, `products:delete`, dan `categories:manage`).
3. **Role-Based Access (`users.role`)**: Hanya pengguna dengan `role === 'admin'` yang memiliki ability `categories:manage` yang diizinkan membuat, mengubah, atau menghapus kategori (`403 Forbidden` jika bukan admin).
4. **Resource Ownership (`products.user_id`)**: Produk terikat pada pemiliknya (`user_id`). Operasi `PUT`/`PATCH`/`DELETE` pada `/api/products/{product}` memeriksa kepemilikan melalui `ProductOwnership::allows()`, di mana hanya pemilik produk atau `admin` yang diizinkan (`403 Forbidden` untuk pengguna lain).

### 3.3 CRUD & Relasi Data
- **Kategori (`CategoryController`)**:
  - `GET /api/categories` — Menampilkan daftar kategori beserta jumlah produk (`withCount('products')`).
  - `GET /api/categories/{category}` — Menampilkan detail kategori beserta relasi produknya.
  - `POST /api/categories`, `PUT/PATCH /api/categories/{category}`, `DELETE /api/categories/{category}` — Mengelola data kategori (khusus `admin`).
- **Produk (`ProductController`)**:
  - `GET /api/products` — Menampilkan daftar produk lengkap dengan relasi `category`, `user`, dan atribut `stock_status`.
  - `GET /api/products/{product}` — Menampilkan detail produk.
  - `POST /api/products` — Menambahkan produk baru dengan `user_id` otomatis dari pengguna yang login.
  - `PUT/PATCH /api/products/{product}` — Memperbarui data produk milik sendiri (atau oleh `admin`).
  - `DELETE /api/products/{product}` — Menghapus produk milik sendiri (atau oleh `admin`).

### 3.4 Validation
Validasi input diterapkan di setiap endpoint input untuk memastikan integritas data (`422 Unprocessable Entity` jika gagal):
- **Auth**: `name`, `email` (`unique:users,email`), `password` (`min:8`, `confirmed`), serta `mode` (`Rule::in(['read', 'edit', 'delete', 'manage'])`).
- **Category**: `name` wajib diisi dan unik pada tabel `categories` (mengabaikan ID sendiri saat update), `description` opsional.
- **Product**: `category_id` wajib ada di tabel `categories` (`exists:categories,id`), `name` wajib string maks 255 karakter, `price` numerik minimal `0`, dan `stock` bilangan bulat minimal `0`.

### 3.5 Integration Testing
Integration testing ditulis menggunakan **Pest 4** (`LazilyRefreshDatabase`) untuk menguji alur endpoint API secara menyeluruh:
- `tests/Feature/Api/AuthTest.php`: Menguji registrasi sukses & gagal validasi, login dengan `mode` dan `role` berbeda, penolakan kredensial salah, akses `/api/profile`, dan `/api/logout`.
- `tests/Feature/Api/CategoryCrudTest.php`: Menguji akses publik, penolakan `401`/`403` untuk non-admin atau tanpa ability, CRUD penuh oleh admin, serta validasi nama kosong & duplikat.
- `tests/Feature/Api/ProductCrudTest.php`: Menguji penolakan `401`/`403` token abilities, validasi input produk, CRUD oleh pemilik UMKM, penolakan modifikasi produk milik pengguna lain (`403`), dan izin akses oleh `admin`.

### 3.6 Unit Testing
Unit testing menguji logika bisnis murni tanpa ketergantungan HTTP atau database pada `app/Support/ProductOwnership.php`:
- `tests/Unit/ProductOwnershipTest.php`:
  - `ProductOwnership::allows()` — Menguji skenario pemilik sah (`true`), pengguna lain (`false`), `ownerId` bernilai `null` (`false`), dan `admin` (`true`).
  - `ProductOwnership::stockStatus()` — Menguji klasifikasi status stok (`0` -> `habis`, `1-5` -> `menipis`, `>5` -> `tersedia`).

---

## 4. Hasil Pengujian

Pengujian dijalankan dengan perintah:

```bash
php artisan test --compact
```

Hasil: **29 tests passed (96 assertions)** — mencakup Unit Tests (`ExampleTest`, `BlogOwnershipTest`, `ProductOwnershipTest`) dan Feature/Integration Tests (`ExampleTest`, `BlogCrudTest`, `AuthTest`, `CategoryCrudTest`, `ProductCrudTest`).