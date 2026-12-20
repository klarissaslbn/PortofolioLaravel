# Personal Portfolio

Repository ini merupakan proyek individu untuk memenuhi Ujian Akhir Semester (UAS) mata kuliah Praktikum Pemrograman Web Lanjut.

## Identitas Mahasiswa

| Keterangan | Informasi |
|---|---|
| Nama | Klarissa Dyta Silaban |
| NIM | 25/562109/SV/26741 |
| Program Studi | Teknologi Rekayasa Perangkat Lunak |
| Departemen | Teknik Elektro dan Informatika |
| Fakultas | Sekolah Vokasi |
| Universitas | Universitas Gadjah Mada |
| Mata Kuliah | Praktikum Pemrograman Web Lanjut |
| Jenis Proyek | Individu |
| Nama Aplikasi | Personal Portfolio |

---

## 1. Deskripsi Aplikasi

Personal Portfolio merupakan aplikasi berbasis web yang dikembangkan menggunakan framework Laravel 12 untuk menampilkan informasi profil, keterampilan, serta dokumentasi berbagai project yang telah dikerjakan.

Aplikasi ini memungkinkan administrator untuk mengelola data project, termasuk judul, deskripsi, kategori, keterampilan, status publikasi, thumbnail, dan galeri gambar.

Selain itu, aplikasi menyediakan fitur autentikasi, pembatasan hak akses, formulir kontak, REST API, caching, queue, serta automated testing.

Aplikasi telah berhasil di-deploy menggunakan Docker pada server praktikum.

### Link Aplikasi

| Keterangan | Link |
|---|---|
| Website | [Personal Portfolio](http://43.173.28.249:8012) |
| Login | [Halaman Login](http://43.173.28.249:8012/login) |
| Contact | [Halaman Contact](http://43.173.28.249:8012/contact) |
| REST API Projects | [API Projects](http://43.173.28.249:8012/api/projects) |
| REST API Categories | [API Categories](http://43.173.28.249:8012/api/categories) |

---

## 2. Teknologi yang Digunakan

| Teknologi | Keterangan |
|---|---|
| PHP 8.2 | Bahasa pemrograman backend |
| Laravel 12 | Framework pengembangan aplikasi |
| Laravel Breeze | Autentikasi pengguna |
| Laravel Sanctum | Autentikasi API |
| Blade | Template engine |
| Tailwind CSS | Styling antarmuka |
| JavaScript | Interaktivitas aplikasi |
| Vite | Frontend asset bundling |
| MySQL | Database lokal |
| MariaDB 11.4 | Database production |
| SQLite | Database pengujian |
| PHPUnit | Automated testing |
| Docker | Containerization |
| Docker Compose | Manajemen container |
| Git | Version control |

---

## 3. Fitur Aplikasi

### 3.1 Pengunjung

- Menampilkan halaman utama portfolio.
- Melihat informasi profil.
- Mengirim pesan melalui Contact Form.
- Mengakses data project berstatus published melalui REST API.
- Mengakses data kategori melalui REST API.

### 3.2 Autentikasi

- Registrasi pengguna.
- Login dan logout.
- Pengelolaan profil.
- Perubahan password.
- Reset password.
- Pembatasan hak akses berdasarkan role.

### 3.3 Administrator

- Dashboard statistik.
- Menambahkan project.
- Menampilkan detail project.
- Memperbarui project.
- Menghapus project sementara (Soft Delete).
- Memulihkan project (Restore).
- Menghapus project secara permanen (Force Delete).
- Upload dan mengganti thumbnail.
- Mengelola galeri gambar.
- Menentukan kategori dan skill project.
- Mengatur status draft dan published.
- Pencarian berdasarkan judul project.
- Filter berdasarkan skill.
- Sorting berdasarkan judul dan waktu pembuatan.
- Pagination.
- Melihat pesan masuk.
- Membersihkan cache melalui dashboard.

### 3.4 Fitur Pendukung

- Database migration.
- Database seeder dan factory.
- Eloquent ORM.
- Relasi database.
- Validasi input.
- Middleware.
- REST API.
- Rate limiting.
- Caching.
- Queue dan background job.
- Automated testing.
- Deployment menggunakan Docker Compose.

---

## 4. Struktur Hak Akses

Aplikasi memiliki dua role pengguna, yaitu admin dan user, serta dapat diakses oleh pengunjung yang belum melakukan autentikasi.

| Fitur | Guest | User | Admin |
|---|:---:|:---:|:---:|
| Beranda | ✅ | ✅ | ✅ |
| Contact Form | ✅ | ✅ | ✅ |
| REST API Publik | ✅ | ✅ | ✅ |
| Pengaturan Profil | ❌ | ✅ | ✅ |
| Dashboard Admin | ❌ | ❌ | ✅ |
| CRUD Project | ❌ | ❌ | ✅ |
| Upload Gambar | ❌ | ❌ | ✅ |
| Pengelolaan Galeri | ❌ | ❌ | ✅ |
| Trash dan Restore | ❌ | ❌ | ✅ |
| Pesan Masuk | ❌ | ❌ | ✅ |
| Clear Cache | ❌ | ❌ | ✅ |

Pembatasan hak akses diimplementasikan menggunakan middleware `auth` dan `admin`.

Middleware khusus administrator terdapat pada:

```text
app/Http/Middleware/EnsureAdmin.php
```

---

## 5. Cara Instalasi dan Menjalankan Aplikasi

### 5.1 Prasyarat

Pastikan perangkat telah memiliki:

- PHP versi 8.2 atau yang kompatibel.
- Composer.
- Node.js dan npm.
- MySQL.
- Git.
- Ekstensi PHP PDO MySQL dan PDO SQLite.

### 5.2 Clone Repository

```bash
git clone -b pertemuan14 https://github.com/klarissaslbn/PortofolioLaravel.git
```

Masuk ke direktori project.

```bash
cd PortofolioLaravel
```

### 5.3 Instalasi Dependency Backend

```bash
composer install
```

### 5.4 Instalasi Dependency Frontend

```bash
npm install
```

### 5.5 Konfigurasi Environment

Salin file `.env.example` menjadi `.env`.

Untuk Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

Untuk Linux atau macOS:

```bash
cp .env.example .env
```

Generate application key.

```bash
php artisan key:generate
```

Sesuaikan konfigurasi database pada file `.env`.

```env
APP_NAME="Personal Portfolio"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=portfolio_klarissa
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
```

Sesuaikan username dan password dengan konfigurasi MySQL masing-masing.

### 5.6 Membuat Database

Buat database melalui phpMyAdmin atau MySQL.

```sql
CREATE DATABASE portfolio_klarissa;
```

### 5.7 Menjalankan Migration

```bash
php artisan migrate
```

### 5.8 Menjalankan Seeder

Untuk menambahkan data contoh project, kategori, dan skill pada lingkungan lokal, jalankan:

```bash
php artisan db:seed --class=ProjectSeeder
```

### 5.9 Membuat Storage Link

```bash
php artisan storage:link
```

Perintah ini digunakan agar gambar thumbnail dan galeri yang tersimpan pada public disk dapat diakses melalui browser.

### 5.10 Build Frontend

```bash
npm run build
```

Jika PowerShell membatasi eksekusi npm, gunakan:

```powershell
npm.cmd run build
```

### 5.11 Menjalankan Aplikasi

```bash
php artisan serve
```

Aplikasi dapat diakses melalui:

http://127.0.0.1:8000

### 5.12 Menjalankan Queue Worker

Buka terminal baru pada direktori project.

```bash
php artisan queue:work
```

Queue worker digunakan untuk menjalankan background job pemrosesan notifikasi Contact Form.

---

## 6. Akun Admin Contoh

Untuk melakukan pengujian pada lingkungan lokal, akun administrator dapat dibuat melalui halaman registrasi.

| Keterangan | Informasi |
|---|---|
| Nama | Admin Demo |
| Email | admin.demo@example.test |
| Password | Ditentukan saat registrasi |
| Role | admin |

Setelah melakukan registrasi, jalankan Laravel Tinker pada database lokal.

```bash
php artisan tinker
```

Kemudian jalankan:

```php
$user = App\Models\User::where('email', 'admin.demo@example.test')->firstOrFail();

$user->role = 'admin';

$user->save();

exit
```

Login kembali menggunakan akun tersebut.

Halaman administrator dapat diakses melalui:

http://127.0.0.1:8000/post/dashboard

Kredensial administrator pada server production tidak dicantumkan dalam repository untuk menjaga keamanan aplikasi.

---

## 7. Database dan Entity Relationship Diagram (ERD)

Aplikasi menggunakan database relasional untuk menyimpan data pengguna, project, kategori, skill, gambar, dan pesan kontak.

### 7.1 Struktur Tabel Utama

| Nama Tabel | Fungsi |
|---|---|
| users | Menyimpan data pengguna dan role |
| projects | Menyimpan informasi project |
| categories | Menyimpan kategori project |
| skills | Menyimpan keterampilan atau teknologi |
| project_skill | Menyimpan relasi antara project dan skill |
| project_images | Menyimpan dokumentasi gambar project |
| contacts | Menyimpan pesan dari pengunjung |

### 7.2 Entity Relationship Diagram

```mermaid
erDiagram
    CATEGORIES |o--o{ PROJECTS : memiliki
    PROJECTS ||--o{ PROJECT_IMAGES : memiliki
    PROJECTS ||--o{ PROJECT_SKILL : menggunakan
    SKILLS ||--o{ PROJECT_SKILL : digunakan

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        string role
        timestamp email_verified_at
        timestamp created_at
        timestamp updated_at
    }

    PROJECTS {
        bigint id PK
        string title
        text description
        string status
        string thumbnail
        bigint category_id FK
        timestamp created_at
        timestamp updated_at
        timestamp deleted_at
    }

    CATEGORIES {
        bigint id PK
        string name
        timestamp created_at
        timestamp updated_at
    }

    SKILLS {
        bigint id PK
        string name
        timestamp created_at
        timestamp updated_at
    }

    PROJECT_SKILL {
        bigint id PK
        bigint project_id FK
        bigint skill_id FK
        timestamp created_at
        timestamp updated_at
    }

    PROJECT_IMAGES {
        bigint id PK
        bigint project_id FK
        string image
        string caption
        int sort_order
        timestamp created_at
        timestamp updated_at
    }

    CONTACTS {
        bigint id PK
        string name
        string email
        string subject
        text message
        boolean is_read
        timestamp created_at
        timestamp updated_at
    }
```

### 7.3 Relasi Database

| Model | Relasi | Model Tujuan |
|---|---|---|
| Category | One to Many | Project |
| Project | Belongs To | Category |
| Project | One to Many | ProjectImage |
| ProjectImage | Belongs To | Project |
| Project | Many to Many | Skill |
| Skill | Many to Many | Project |

Relasi Many to Many antara Project dan Skill diimplementasikan menggunakan tabel pivot `project_skill`.

Kombinasi `project_id` dan `skill_id` memiliki unique constraint untuk mencegah duplikasi relasi.

Model Project juga menggunakan Soft Deletes sehingga project yang dihapus sementara masih dapat dipulihkan.

Tabel users dan contacts berdiri sendiri karena pengunjung dapat mengirim pesan tanpa melakukan autentikasi.

---

## 8. Daftar Route Aplikasi

### 8.1 Route Publik

| Method | URL | Fungsi |
|---|---|---|
| GET | `/` | Halaman utama |
| GET | `/contact` | Menampilkan formulir kontak |
| POST | `/contact` | Mengirim pesan |
| GET | `/login` | Halaman login |
| GET | `/register` | Halaman registrasi |

### 8.2 Route Administrator

| Method | URL | Fungsi |
|---|---|---|
| GET | `/post/dashboard` | Dashboard administrator |
| GET | `/post/projects` | Daftar project |
| GET | `/post/projects/create` | Form tambah project |
| POST | `/post/projects` | Menyimpan project |
| GET | `/post/projects/{project}` | Detail project |
| GET | `/post/projects/{project}/edit` | Form edit project |
| PUT/PATCH | `/post/projects/{project}` | Memperbarui project |
| DELETE | `/post/projects/{project}` | Soft delete project |
| GET | `/post/projects-trash` | Daftar project yang dihapus |
| PATCH | `/post/projects/{id}/restore` | Memulihkan project |
| DELETE | `/post/projects/{id}/force-delete` | Menghapus project permanen |
| POST | `/post/projects/{project}/gallery` | Upload gambar galeri |
| DELETE | `/post/projects/{project}/gallery/{image}` | Menghapus gambar galeri |
| GET | `/post/contacts` | Menampilkan pesan masuk |
| POST | `/post/dashboard/clear-cache` | Membersihkan cache |

Daftar route lengkap dapat dilihat menggunakan perintah:

```bash
php artisan route:list --except-vendor
```

---

## 9. Dokumentasi REST API

REST API digunakan untuk menyediakan data portfolio dalam format JSON.

### 9.1 Base URL

**Local**

```text
http://127.0.0.1:8000/api
```

**Production**

```text
http://43.173.28.249:8012/api
```

### 9.2 Daftar Endpoint

| Method | Endpoint | Fungsi | Autentikasi |
|---|---|---|---|
| GET | `/api/projects` | Menampilkan daftar project published | Tidak |
| GET | `/api/projects/{project}` | Menampilkan detail project | Tidak |
| GET | `/api/categories` | Menampilkan daftar kategori | Tidak |
| GET | `/api/user` | Menampilkan pengguna terautentikasi | Sanctum |

### 9.3 Contoh Request

Menampilkan seluruh project yang telah dipublikasikan:

```http
GET /api/projects
```

Menampilkan detail project berdasarkan ID:

```http
GET /api/projects/2
```

Menampilkan daftar kategori:

```http
GET /api/categories
```

Menampilkan halaman kedua:

```http
GET /api/projects?page=2
```

ID project disesuaikan dengan data yang tersedia pada database.

### 9.4 Fitur REST API

- Respons dalam format JSON.
- Pencarian berdasarkan judul project.
- Filter berdasarkan kategori.
- Pagination.
- Pembatasan akses terhadap project berstatus draft.
- Rate limiting.

### 9.5 HTTP Response Status

| HTTP Status | Keterangan |
|---|---|
| 200 OK | Request berhasil |
| 401 Unauthorized | Autentikasi diperlukan |
| 403 Forbidden | Pengguna tidak memiliki hak akses |
| 404 Not Found | Data tidak ditemukan atau project masih draft |
| 422 Unprocessable Content | Validasi data gagal pada request JSON |
| 429 Too Many Requests | Request melebihi batas yang ditentukan |

---

## 10. Rate Limiting

Rate limiting diterapkan untuk membatasi jumlah request dalam periode waktu tertentu.

Konfigurasi terdapat pada:

```text
app/Providers/AppServiceProvider.php
```

| Fitur | Batas Request | Periode |
|---|---:|---|
| Portfolio API | 60 request per IP | 1 menit |
| Contact Form | 3 request per IP | 1 menit |

Apabila jumlah request melebihi batas yang ditentukan, sistem akan memberikan respons HTTP 429 Too Many Requests.

---

## 11. File Upload

Aplikasi menyediakan fitur upload thumbnail dan galeri gambar project.

### Ketentuan Thumbnail

| Ketentuan | Keterangan |
|---|---|
| Format | JPG, JPEG, PNG, WEBP |
| Ukuran maksimal | 2 MB |
| Lebar minimal | 400 piksel |
| Tinggi minimal | 300 piksel |
| Storage disk | Public |

Lokasi penyimpanan thumbnail:

```text
storage/app/public/projects/thumbnails/
```

File gambar disimpan pada storage Laravel, sedangkan lokasi file disimpan dalam database.

---

## 12. Implementasi Cache

Cache digunakan untuk menyimpan data sementara, mengurangi query database yang berulang, dan membantu meningkatkan performa aplikasi.

Aplikasi menggunakan database sebagai cache store.

```env
CACHE_STORE=database
```

### Cache yang Digunakan

| Cache Key | Fungsi |
|---|---|
| `portfolio.skills` | Menyimpan daftar skill |
| `dashboard.latest_projects` | Menyimpan data project terbaru |
| `api.categories` | Menyimpan data kategori API |

Cache daftar skill memiliki durasi penyimpanan selama 3.600 detik atau satu jam.

Aplikasi menggunakan `Cache::remember()` untuk menyimpan data dan `Cache::forget()` untuk menghapus cache tertentu ketika terjadi perubahan data.

Untuk membersihkan cache aplikasi pada lingkungan lokal:

```bash
php artisan cache:clear
```

---

## 13. Implementasi Queue

Queue digunakan untuk menjalankan pekerjaan secara asynchronous sehingga proses tambahan dapat dilakukan di background.

Pada aplikasi ini, queue digunakan untuk memproses notifikasi ketika pengunjung mengirimkan pesan melalui Contact Form.

File job terdapat pada:

```text
app/Jobs/SendContactNotification.php
```

Konfigurasi queue:

```env
QUEUE_CONNECTION=database
```

### Menjalankan Queue Worker

```bash
php artisan queue:work
```

### Memeriksa Failed Jobs

```bash
php artisan queue:failed
```

Pada lingkungan production, queue worker dijalankan melalui container Docker terpisah.

Hasil pengujian pada server menunjukkan bahwa notifikasi kontak berhasil diproses dan tidak terdapat failed jobs pada saat pemeriksaan.

---

## 14. Automated Testing

Pengujian otomatis dilakukan menggunakan PHPUnit dan Laravel Testing untuk memastikan fitur aplikasi berjalan sesuai dengan kebutuhan.

Database pengujian menggunakan SQLite in-memory agar proses testing terpisah dari database utama.

### Konfigurasi Testing

| Konfigurasi | Nilai |
|---|---|
| APP_ENV | testing |
| DB_CONNECTION | sqlite |
| DB_DATABASE | :memory: |
| CACHE_STORE | array |
| QUEUE_CONNECTION | sync |
| SESSION_DRIVER | array |

### Cakupan Pengujian

- Authentication.
- Registration.
- Email verification.
- Password management.
- Authorization dan admin access.
- REST API.
- Contact Form.
- Database configuration.
- Model factory.
- Relasi database.
- Portfolio page.
- Profile management.

### Menjalankan Pengujian

Memeriksa konfigurasi database testing:

```bash
php artisan test --filter=DatabaseConfigTest
```

Menjalankan seluruh pengujian:

```bash
php artisan test
```

### Hasil Pengujian

Berdasarkan hasil automated testing pada lingkungan lokal:

| Keterangan | Hasil |
|---|---:|
| Total Tests | 62 |
| Passed | 62 |
| Failed | 0 |
| Assertions | 187 |
| Durasi | 6,11 detik |
| Persentase Kelulusan | 100% |

---

## 15. Deployment Menggunakan Docker

Aplikasi telah berhasil di-deploy menggunakan Docker dan Docker Compose pada server praktikum.

### 15.1 Informasi Server

| Keterangan | Informasi |
|---|---|
| Sistem Operasi | Ubuntu 24.04.4 LTS |
| IP Server | 43.173.28.249 |
| Port Aplikasi | 8012 |
| Laravel | 12.69.1 |
| PHP | 8.2.37 |
| Database | MariaDB 11.4 |
| Docker | 29.10.2 |
| Docker Compose | 5.8.1 |
| Environment | Production |
| Debug Mode | OFF |

### 15.2 Struktur Container

| Service | Fungsi |
|---|---|
| app | Menjalankan aplikasi Laravel |
| db | Menjalankan database MariaDB |
| queue | Menjalankan queue worker |

### 15.3 File Konfigurasi Docker

| File | Fungsi |
|---|---|
| Dockerfile | Membangun image aplikasi Laravel |
| docker-compose.yml | Mengatur service, port, volume, dan dependency |
| .dockerignore | Mengecualikan file yang tidak diperlukan saat build |

### 15.4 Docker Volume

| Volume | Fungsi |
|---|---|
| db-data | Menyimpan data MariaDB |
| storage-data | Menyimpan berkas storage Laravel |

Volume digunakan untuk mempertahankan data ketika container dibuat ulang.

### 15.5 Konfigurasi Production

Berikut merupakan konfigurasi utama yang digunakan pada server.

```env
APP_NAME="Personal Portfolio"
APP_ENV=production
APP_DEBUG=false
APP_URL=http://43.173.28.249:8012
APP_PORT=8012

DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
```

Nilai APP_KEY, DB_DATABASE, DB_USERNAME, DB_PASSWORD, dan DB_ROOT_PASSWORD dikonfigurasi secara terpisah pada server.

File environment yang berisi kredensial tidak disertakan dalam repository.

### 15.6 Tahapan Deployment

1. Mengunggah source code ke repository.
2. Mengakses server menggunakan SSH.
3. Melakukan clone repository.
4. Mengatur konfigurasi environment production.
5. Membangun Docker image.
6. Menjalankan container aplikasi dan database.
7. Menjalankan database migration.
8. Menjalankan queue worker.
9. Melakukan optimasi Laravel.
10. Memeriksa akses website dan REST API.

Pada server praktikum digunakan konfigurasi tambahan `.env.docker.yml` dan `.env.app` yang dikelola secara lokal di server untuk memisahkan konfigurasi aplikasi dari kredensial root database.

Perintah berikut digunakan pada server yang sudah memiliki konfigurasi tersebut.

```bash
cd ~/portfolio-klarissa
```

```bash
export COMPOSE_FILE=docker-compose.yml:.env.docker.yml
```

Validasi konfigurasi Docker Compose:

```bash
docker compose config --quiet
```

Build Docker image:

```bash
docker compose build
```

Menjalankan container aplikasi dan database:

```bash
docker compose up -d db app
```

Menjalankan migration:

```bash
docker compose exec -u www-data app php artisan migrate --force
```

Menjalankan queue worker:

```bash
docker compose up -d queue
```

Optimasi aplikasi Laravel:

```bash
docker compose exec -u www-data app php artisan optimize
```

Memeriksa status container:

```bash
docker compose ps
```

Memeriksa konfigurasi aplikasi:

```bash
docker compose exec -u www-data app php artisan about
```

Memeriksa status migration:

```bash
docker compose exec -u www-data app php artisan migrate:status
```

Memeriksa failed jobs:

```bash
docker compose exec -u www-data app php artisan queue:failed
```

### 15.7 Hasil Deployment

Berdasarkan hasil pemeriksaan terakhir pada server praktikum:

| Komponen | Status |
|---|---|
| Application Container | Running |
| Database Container | Healthy |
| Queue Container | Running |
| Database Migration | 21/21 Ran |
| Environment | Production |
| Debug Mode | OFF |
| Maintenance Mode | OFF |
| Configuration Cache | Cached |
| Event Cache | Cached |
| Route Cache | Cached |
| View Cache | Cached |
| Storage Link | Linked |
| Failed Jobs | 0 |
| Production Error pada log | 0 |

### 15.8 Link Deployment

Aplikasi dapat diakses melalui:

**Website**

http://43.173.28.249:8012

**REST API**

http://43.173.28.249:8012/api/projects

http://43.173.28.249:8012/api/categories

---

## 16. Keamanan Aplikasi

Beberapa mekanisme keamanan yang diterapkan pada aplikasi meliputi:

- Autentikasi menggunakan Laravel Breeze.
- Pembatasan hak akses menggunakan middleware.
- CSRF protection.
- Password hashing.
- Validasi input.
- Validasi jenis, ukuran, dan dimensi thumbnail.
- Mass assignment protection menggunakan `$fillable`.
- Rate limiting pada REST API dan Contact Form.
- Pembatasan akses publik terhadap project draft.
- Penonaktifan debug mode pada lingkungan production.
- Penyimpanan kredensial melalui environment server.

---

## 17. Video UAS

Video demonstrasi aplikasi dan penjelasan implementasi kode dapat diakses melalui tautan berikut.

**Link Video UAS:** https://youtu.be/oQS9lohF9j4?is=fiyN2igKYCHd6g9c

Materi demonstrasi meliputi:

- Implementasi database seeder.
- Demonstrasi data sebelum dan sesudah seeding.
- Implementasi autentikasi login.
- Middleware dan pembatasan hak akses.
- Upload thumbnail dan galeri gambar.
- Search, filter, sorting, dan pagination.
- REST API dan rate limiting.
- Implementasi cache.
- Deployment aplikasi menggunakan Docker.

---

## 18. Pengembang

**Klarissa Dyta Silaban**

25/562109/SV/26741

Teknologi Rekayasa Perangkat Lunak  
Departemen Teknik Elektro dan Informatika  
Sekolah Vokasi  
Universitas Gadjah Mada

---

Proyek ini dikembangkan untuk memenuhi Ujian Akhir Semester Praktikum Pemrograman Web Lanjut Tahun Akademik 2026/2027.