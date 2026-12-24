# Laporan Praktikum 12: Integrasi API dan Web Dinamis (REST API, JSON, HTTP Method, & Fetch/AJAX)
Repositori ini dibuat untuk memenuhi tugas mata kuliah Pemrograman Web - Praktikum 12 yang berfokus pada pengembangan lanjutan aplikasi modular PHP OOP (Lab10Web / lab10_php_oop) dari Praktikum 10 dan 11 dengan mengintegrasikan pertukaran data melalui REST API, membaca dan menghasilkan format JSON, serta menggunakan Fetch API (AJAX) untuk mengambil dan mengirim data tanpa memuat ulang seluruh halaman.

## Identitas Mahasiswa
* Nama: Berliansa
* NIM: 312510324
* Mata Kuliah: Pemrograman Web

---

## Perangkat dan Cara Menjalankan Server Lokal

Perangkat dan software:
- Laptop/PC dengan Windows 11.
- Visual Studio Code.
- Web Browser (Google Chrome & DevTools).
- PHP dan MySQL/MariaDB melalui XAMPP.
- phpMyAdmin.

*Cara Menjalankan:*
1. Buka XAMPP Control Panel.
2. Jalankan Apache dan MySQL.
3. Pastikan folder project berada di C:\xampp\htdocs\lab10_php_oop (atau sesuaikan prefix folder pada konfigurasi routing dan JavaScript).
4. Buka http://localhost/phpmyadmin/ dan pastikan database latihan_oop tersedia beserta tabel artikel, users, data_barang, dan kategori.
5. Pastikan konfigurasi koneksi database pada config.php mengarah ke database latihan_oop.
6. Buka halaman utama aplikasi melalui http://localhost/lab10_php_oop/.
7. Lakukan login terlebih dahulu untuk mengakses fitur penambahan, pembaruan, dan penghapusan artikel melalui API.
8. Buka halaman demo API melalui http://localhost/lab10_php_oop/artikel/api-demo.

---

# Daftar Route & Endpoint API

### 1. Route Halaman Aplikasi

| Route | Fungsi |
|---|---|
| /artikel/api-demo | Halaman antarmuka demo integrasi Fetch API (menampilkan & menambah artikel tanpa reload) |

Catatan: Seluruh route CRUD dan autentikasi dari Praktikum 10 dan 11 (/auth/login, /auth/register, /dashboard/index, dll.) tetap dipertahankan dan berjalan normal.

### 2. Endpoint REST API
* *URL Endpoint Utama:* http://localhost/lab10_php_oop/api/artikel.php
* *Header Wajib:* Content-Type: application/json; charset=utf-8

| HTTP Method | Endpoint | Autentikasi & Keamanan | Fungsi |
|---|---|---|---|
| GET | /api/artikel.php | Publik (Tanpa Login) | Mengambil seluruh daftar artikel dari database dalam format JSON |
| POST | /api/artikel.php | Wajib Login (Session) + Token CSRF | Menambahkan artikel baru berdasarkan payload JSON |
| PUT / PATCH | /api/artikel.php?id={id} | Wajib Login (Session) + Token CSRF | Memperbarui keseluruhan atau sebagian data artikel berdasarkan ID |
| DELETE | /api/artikel.php?id={id} | Wajib Login (Session) + Token CSRF | Menghapus data artikel berdasarkan ID |

### 3. Format Request & Response JSON
* *Contoh Request (POST / PUT):*
  json
  {
    "judul": "Artikel Pengujian API",
    "isi": "Pengujian pengiriman data menggunakan Fetch API."
  }
  

* *Contoh Response Berhasil (201 Created):*
  json
  {
    "success": true,
    "message": "Artikel berhasil ditambahkan",
    "id": 12
  }
  

* *Contoh Response Gagal Validasi (400 Bad Request) / Belum Login (401 Unauthorized):*
  json
  {
    "success": false,
    "message": "Silakan login terlebih dahulu"
  }
  

---

## Langkah-Langkah Praktikum dan Penjelasan

### Tahap 1: Penyesuaian Struktur Direktori Project
Pada tahap ini dilakukan penambahan direktori baru untuk memisahkan logika endpoint API mandiri dan skrip JavaScript sisi klien tanpa mengubah struktur class, modul CRUD, template, maupun fitur autentikasi dari Praktikum 10 dan 11.

#### 1. Penambahan Folder dan File Baru
Menambahkan direktori api/ dan assets/js/ serta file demo pada modul artikel:
* api/artikel.php: Endpoint REST API mandiri yang mengembalikan respons JSON murni tanpa template HTML.
* assets/js/artikel-api.js: Skrip JavaScript yang menggunakan Fetch API untuk mengambil dan mengirim data secara asynchronous.
* module/artikel/api-demo.php: Halaman tampilan frontend untuk menguji pengambilan daftar artikel dan pengiriman formulir secara dinamis.

* Struktur Project dengan Folder api dan assets/js:
  ![Struktur Project API](screenshots/31_struktur_project_api.png)

---

### Tahap 2: Pembuatan Endpoint GET dan Pengambilan Data dengan Fetch API
Tahap ini berfokus pada penyediaan data artikel dalam format JSON dari sisi server serta menampilkannya ke halaman web secara dinamis tanpa reload menggunakan JavaScript.

#### 2. Pembuatan Endpoint GET (api/artikel.php)
Membuat file api/artikel.php yang mengatur header Content-Type: application/json; charset=utf-8, memeriksa metode request, mengambil data dari tabel artikel melalui class Database, dan mengembalikannya menggunakan json_encode() dengan status HTTP 200 OK (atau array kosong [] jika tabel belum memiliki data).

* Tampilan Respons JSON dari Endpoint artikel.php (Method GET):
  ![JSON Endpoint GET](screenshots/32_json_endpoint_get.png)

#### 3. Pengambilan Data dengan Fetch (assets/js/artikel-api.js) dan Halaman Demo (module/artikel/api-demo.php)
Mendaftarkan rute artikel/api-demo pada whitelist index.php. Pada file artikel-api.js, fungsi loadArtikel() memanggil endpoint menggunakan fetch(), memeriksa response.ok, serta merender elemen DOM (article), (h3), (p) menggunakan textContent untuk menampilkan status loading, daftar artikel, maupun pesan error.

* Daftar Artikel Berhasil Ditampilkan Menggunakan Fetch API:
  ![Hasil Fetch Artikel](screenshots/33_hasil_fetch_artikel.png)

* Pengujian Request GET pada Tab Network DevTools (Status 200 OK):
  ![Network GET](screenshots/34_network_get.png)

---

### Tahap 3: Pengiriman Data Menggunakan Method POST dan Fetch API
Mengembangkan endpoint dan antarmuka formulir agar pengguna yang sudah login dapat menambahkan artikel baru secara real-time tanpa memuat ulang halaman.

#### 4. Pengembangan Endpoint POST (api/artikel.php) dan Form Submit (assets/js/artikel-api.js)
* *Backend (api/artikel.php):* Membaca raw JSON body melalui php://input menggunakan json_decode(), memvalidasi sesi login ($_SESSION['user']), memvalidasi kelengkapan input judul dan isi, lalu menyimpan data menggunakan MySQLi prepared statement (INSERT INTO artikel) dengan respons status 201 Created.
* *Frontend (artikel-api.js):* Menangani event submit pada #form-artikel dengan event.preventDefault(), mengubah input menjadi string JSON melalui JSON.stringify(), mengirimkannya via fetch() dengan method POST, mereset form, dan memanggil ulang loadArtikel().

* Form Tambah Artikel dan Pesan Berhasil Disimpan Tanpa Reload:
  ![Hasil Post Artikel](screenshots/35_hasil_post_artikel.png)

* Pengujian Request POST pada Tab Network DevTools (Status 201 Created):
  ![Network Post](screenshots/36_network_post.png)

* Bukti Data Artikel Berhasil Tersimpan pada Tabel artikel di phpMyAdmin:
  ![Database Post](screenshots/37_database_post.png)

---

### Tahap 4: Pengayaan Method PUT/PATCH dan DELETE serta Keamanan API
Melengkapi operasi pengelolaan data pada endpoint API serta menerapkan lapisan validasi, autentikasi, sanitasi output, dan perlindungan CSRF.

#### 5. Implementasi Method PUT/PATCH & DELETE serta Penerapan Keamanan Dasar
* *Pengayaan Method:* Menambahkan dukungan method PUT/PATCH untuk pembaruan artikel dan DELETE untuk penghapusan artikel berdasarkan parameter query ?id= yang divalidasi dengan FILTER_VALIDATE_INT serta dieksekusi menggunakan prepared statement.
* *Keamanan API:* Menerapkan pemeriksaan sesi login (401 Unauthorized), validasi token CSRF untuk mencegah permintaan lintas situs pada sesi berbasis cookie, menolak method yang tidak diizinkan (405 Method Not Allowed), serta menampilkan teks menggunakan textContent untuk mencegah eksekusi skrip XSS.

---

### Tahap 5: Pengujian Skenario API, Validasi, Keamanan, dan Error Handling
Melakukan pengujian menyeluruh terhadap berbagai skenario respons HTTP, validasi data, keamanan, dan penanganan kesalahan jaringan menggunakan Browser, DevTools (Network & Console), dan phpMyAdmin.

#### 6. Pengujian Validasi Input Klien & Server (400 Bad Request)
* *Validasi Input Kosong pada Form (Client-Side):*
  ![Validasi Input](screenshots/38_validasi_input.png)

* *Validasi Server dengan Data Kosong (Status 400 Bad Request):*
  ![Validasi Server 400](screenshots/40_validasi_server_400.png)

#### 7. Pengujian Autentikasi (401), Method (405), Keamanan HTML, dan CSRF
* *Pengujian POST Tanpa Login (Status 401 Unauthorized & Respons JSON):*
  ![POST Tanpa Login](screenshots/39_post_tanpa_login.png)

* *Pengujian HTTP Method Tidak Didukung (Status 405 Method Not Allowed):*
  ![Method Tidak Didukung 405](screenshots/41_method_tidak_didukung_405.png)

* *Pengujian Keamanan Karakter HTML (Ditampilkan Sebagai Teks Biasa via textContent):*
  ![Pengujian Keamanan HTML](screenshots/42_pengujian_keamanan_html.png)

* *Pengujian Pengiriman Artikel dengan Perlindungan Token CSRF:*
  ![Pengujian CSRF](screenshots/43_pengujian_csrf.png)

#### 8. Pengujian Kondisi Data Kosong, Error Server (500), dan Error Jaringan
* *Pengujian GET Saat Tabel Artikel Kosong (Respons Array Kosong []):*
  ![GET Data Kosong](screenshots/44_get_data_kosong.png)

* *Pengujian Database Tidak Tersedia (Status 500 Internal Server Error dengan Pesan Umum):*
  ![Database Error 500](screenshots/45_database_error_500.png)

* *Pengujian Fetch Saat Jaringan Offline (Menampilkan Pesan Error Jaringan di Halaman):*
  ![Fetch Network Error](screenshots/46_fetch_network_error.png)

---

## Kendala dan Solusi

#### 1. Koneksi Database Gagal
* Kendala: Endpoint mengembalikan error karena layanan MySQL belum aktif atau konfigurasi database belum sesuai.
* Solusi: Memastikan Apache dan MySQL aktif pada XAMPP Control Panel serta memeriksa konfigurasi koneksi pada config.php.

#### 2. Artikel Tidak Tampil pada Halaman Demo API
* Kendala: Daftar artikel tidak muncul saat halaman api-demo dibuka.
* Solusi: Memeriksa respons endpoint GET melalui tab Network DevTools, mengecek path URL pada fetch(), dan memastikan tabel artikel di phpMyAdmin berisi data.

#### 3. Data Tidak Dapat Dikirim Menggunakan Method POST
* Kendala: Permintaan POST ditolak oleh endpoint saat mengirimkan formulir.
* Solusi: Memastikan pengguna sudah dalam keadaan login (sesi aktif), header Content-Type: application/json terkirim, input tervalidasi, dan token CSRF sesuai.

#### 4. Terjadi Error 500 Internal Server Error pada API
* Kendala: Kesalahan pada query atau koneksi database menyebabkan server mengalami exception.
* Solusi: Memperbaiki penanganan koneksi dan query di sisi server menggunakan blok try-catch, serta memastikan respons ke client tetap berupa JSON dengan pesan error umum tanpa membocorkan detail exception database.

#### 5. Fetch Gagal Ketika Jaringan Offline
* Kendala: Saat mode Offline diaktifkan pada DevTools untuk pengujian, proses fetch() gagal terhubung ke server.
* Solusi: Memastikan blok catch (error) pada JavaScript menangkap kegagalan jaringan dan menampilkan pesan error yang informatif pada elemen #daftar-artikel / #pesan-api, lalu mengembalikan jaringan ke kondisi normal.

#### 6. Import Database Menampilkan Pesan Tabel Sudah Tersedia
* Kendala: Saat memulihkan data tabel untuk pengujian, proses import gagal karena struktur tabel sudah ada.
* Solusi: Menghindari pembuatan ulang tabel (CREATE TABLE) yang sudah ada dan hanya menjalankan query INSERT atau mengosongkan isi tabel (TRUNCATE) sesuai kebutuhan pengujian.

---

## Jawaban Pertanyaan Pemahaman

1. *Apa perbedaan API dan REST API?*
   API adalah antarmuka yang memungkinkan dua aplikasi saling berkomunikasi. REST API adalah API yang menerapkan prinsip REST dan menggunakan HTTP method untuk mengakses atau mengelola resource.

2. *Apa fungsi endpoint?*
   Endpoint adalah alamat atau URL yang digunakan client untuk mengakses resource atau layanan tertentu pada server.

3. *Jelaskan perbedaan GET, POST, PUT/PATCH, dan DELETE.*
   * GET: mengambil atau membaca data.
   * POST: menambahkan data baru.
   * PUT: memperbarui keseluruhan resource.
   * PATCH: memperbarui sebagian resource.
   * DELETE: menghapus data.

4. *Mengapa API sering menggunakan JSON?*
   Karena JSON memiliki format sederhana, ringan, mudah dibaca, dan mudah diproses oleh berbagai bahasa pemrograman.

5. *Apa perbedaan request body JSON dengan form-urlencoded?*
   JSON mengirim data dalam format pasangan key-value berbentuk objek JSON ({"key":"value"}). Form-urlencoded mengirim data dalam format teks dengan pasangan key-value yang dipisahkan tanda & dan menggunakan encoding URL.

6. *Mengapa response.ok perlu diperiksa sebelum memproses Fetch?*
   Untuk memastikan respons HTTP berhasil (status 200–299). Jika status respons menunjukkan kegagalan (seperti 400, 401, atau 500), aplikasi dapat langsung melempar error dan menampilkan pesan yang sesuai.

7. *Apa fungsi JSON.stringify() dan response.json()?*
   JSON.stringify() mengubah objek JavaScript menjadi teks JSON untuk dikirim ke server. response.json() membaca respons server dan mengubah format JSON menjadi objek JavaScript.

8. *Mengapa POST harus divalidasi di server?*
   Karena validasi JavaScript di sisi klien dapat dilewati atau dimanipulasi pengguna. Validasi server memastikan data yang diterima tetap sesuai aturan sebelum disimpan ke database.

9. *Mengapa API berbasis session cookie perlu mempertimbangkan CSRF?*
   Karena browser mengirim cookie session secara otomatis pada setiap permintaan ke domain terkait. CSRF dapat memanfaatkan kondisi tersebut untuk mengirim permintaan perubahan data tanpa persetujuan pengguna, sehingga token CSRF diperlukan untuk memastikan permintaan berasal dari halaman aplikasi yang sah.

10. *Apa perbedaan status 401, 403, 404, dan 500?*
    * 401 Unauthorized: pengguna belum terautentikasi atau belum login.
    * 403 Forbidden: pengguna tidak memiliki izin akses atau token CSRF tidak valid.
    * 404 Not Found: resource atau endpoint yang diminta tidak ditemukan.
    * 500 Internal Server Error: terjadi kesalahan internal pada server.

---

## Struktur Direktori Proyek
* lab10_php_oop/
  * api/
    * artikel.php
  * assets/
    * js/
      * artikel-api.js
  * class/
    * Auth.php
    * Database.php
    * Form.php
  * module/
    * artikel/
      * api-demo.php
      * (file CRUD Praktikum 10 lainnya)
    * auth/
      * login.php
      * logout.php
      * register.php
    * dashboard/
      * index.php
    * kategori/
    * profile/
      * index.php
    * user/
  * screenshots/
    * 31_struktur_project_api.png
    * 32_json_endpoint_get.png
    * 33_hasil_fetch_artikel.png
    * 34_network_get.png
    * 35_hasil_post_artikel.png
    * 36_network_post.png
    * 37_database_post.png
    * 38_validasi_input.png
    * 39_post_tanpa_login.png
    * 40_validasi_server_400.png
    * 41_method_tidak_didukung_405.png
    * 42_pengujian_keamanan_html.png
    * 43_pengujian_csrf.png
    * 44_get_data_kosong.png
    * 45_database_error_500.png
    * 46_fetch_network_error.png
  * template/
    * footer.php
    * header.php
    * sidebar.php
  * .htaccess
  * config.php
  * index.php
  * README.md

---

## Kesimpulan Praktikum
Melalui Praktikum 12 ini, integrasi REST API dengan pertukaran data berformat JSON dan Fetch API (AJAX) berhasil diterapkan ke dalam kerangka aplikasi modular PHP OOP (Lab10Web) tanpa mengganggu fitur CRUD maupun autentikasi dari praktikum sebelumnya. Aplikasi mampu mengambil daftar artikel (GET) dan mengirimkan data artikel baru (POST), serta dilengkapi pengayaan operasi PUT/PATCH dan DELETE secara dinamis tanpa memuat ulang halaman. Penerapan validasi server, status HTTP yang sesuai, autentikasi berbasis session, perlindungan token CSRF, serta penggunaan textContent memastikan pertukaran data berjalan aman dan andal.
