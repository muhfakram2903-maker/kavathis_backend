# KavaThis Backend API 🏨

KavaThis adalah platform pemesanan hotel modern. Repositori ini berisi _source code_ untuk **Backend API** yang dibangun menggunakan kerangka kerja (framework) **Laravel**. API ini menyediakan seluruh fungsionalitas inti, mulai dari autentikasi, pencarian kamar, pembuatan reservasi, hingga panel manajemen bagi Admin.

---

## 🚀 Fitur Utama

### 1. Customer Area (Frontend Integration)
- **Autentikasi Aman:** Menggunakan **Laravel Sanctum** untuk sistem login berbasis Token (Bearer Auth).
- **Katalog Hotel & Kamar:** Endpoint RESTful untuk memuat daftar hotel dan spesifikasi kamar yang tersedia.
- **Reservasi Cerdas (Pessimistic Locking):** Sistem pemesanan kamar yang canggih dengan perlindungan dari masalah _double-booking_ (kamar terpesan dua kali di tanggal yang sama) menggunakan algoritma _Availability Check_.
- **Guest Snapshot:** Detail nama tamu, nomor telepon, dan alamat akan disimpan secara "snapshot" pada saat pesanan dibuat, sehingga _invoice_ tetap utuh meskipun profil _user_ berubah.

### 2. Admin Area (Dashboard)
- **Otorisasi Berbasis Role:** Perlindungan _middleware_ tingkat tinggi (`role:admin`) untuk memastikan hanya staf yang berwenang yang dapat mengakses data sensitif.
- **Manajemen Reservasi:** Admin memiliki kendali penuh untuk meninjau pesanan yang masuk, serta fungsi satu-klik untuk Menerima (`Confirmed`) atau Menolak (`Rejected`) reservasi.

---

## 🛠️ Prasyarat (Requirements)

Sebelum menjalankan aplikasi ini di komputer lokal Anda, pastikan perangkat lunak berikut telah terinstal:
- **PHP** >= 8.2
- **Composer** (Dependency Manager untuk PHP)
- **MySQL** / MariaDB (bisa melalui XAMPP/MAMP)
- **Git**

---

## ⚙️ Instalasi & Persiapan Menjalankan Lokal

Ikuti langkah-langkah di bawah ini untuk menjalankan backend KavaThis di komputer Anda:

1. **Clone Repositori**
   ```bash
   git clone https://github.com/username-anda/kavathis_backend.git
   cd kavathis_backend
   ```

2. **Instal Dependencies**
   ```bash
   composer install
   ```

3. **Atur Environment Variables**
   Gandakan file konfigurasi `.env.example` dan ubah namanya menjadi `.env`:
   ```bash
   cp .env.example .env
   ```
   Buka file `.env` di teks editor, dan sesuaikan konfigurasi database Anda (biasanya bawaan XAMPP adalah seperti ini):
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=kavathis_backend
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Generate App Key**
   ```bash
   php artisan key:generate
   ```

5. **Migrasi Database & Seeding (PENTING)**
   Buat tabel-tabel database beserta pengisian data _dummy_ awal (termasuk akun testing, data 1 Hotel, dan 3 Tipe Kamar). Pastikan MySQL Anda (XAMPP) dalam keadaan **Start**:
   ```bash
   php artisan migrate:fresh --seed
   ```

6. **Jalankan Server Lokal**
   ```bash
   php artisan serve
   ```
   _Aplikasi backend sekarang berjalan di `http://127.0.0.1:8000`._

---

## 🧪 Akun Testing (Dummy Data)

Gunakan kredensial berikut pada endpoint `POST /api/auth/login` untuk mendapatkan Token Akses saat pengembangan:

| Role | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@kavathis.com` | `password123` |
| **Customer** | `customer@gmail.com` | `password123` |

---

## 📖 Dokumentasi Endpoint Utama (Core API)

Gunakan header `Accept: application/json` untuk seluruh _request_. Untuk endpoint yang dilindungi, tambahkan header `Authorization: Bearer {token}`.

| Method | Endpoint | Keterangan | Akses |
| :--- | :--- | :--- | :--- |
| `POST` | `/api/auth/login` | Mendapatkan Token Autentikasi | Publik |
| `GET` | `/api/hotels` | Mendapatkan daftar hotel dan kamarnya | Publik |
| `POST` | `/api/customer/bookings` | Membuat reservasi baru (Checkout) | Customer |
| `GET` | `/api/admin/bookings` | Melihat seluruh pesanan masuk | Admin |
| `PUT` | `/api/admin/bookings/{id}/accept`| Konfirmasi status reservasi menjadi Diterima | Admin |
| `PUT` | `/api/admin/bookings/{id}/reject`| Menolak status reservasi | Admin |

_Catatan: Seluruh data masukan (seperti `guest_name`, `hotel_id`, `check_in_date`) wajib disertakan di dalam Body berformat JSON._

---
_Dibuat dengan ❤️ untuk proyek KavaThis._
