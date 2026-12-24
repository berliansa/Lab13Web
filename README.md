# Laporan Praktikum 13: Testing, Debugging, Evaluasi Performa dan Usability
Repositori ini dibuat untuk memenuhi tugas mata kuliah Pemrograman Web - Praktikum 13 yang berfokus pada pengujian kualitas perangkat lunak (Software Testing), pelacakan dan perbaikan bug (Debugging), audit serta optimasi performa halaman web (Performance Audit), dan evaluasi kemudahan penggunaan (Usability Evaluation) pada aplikasi modular PHP OOP (Lab10Web / lab10_php_oop).

## Identitas Mahasiswa
* Nama: Berliansa
* NIM: 312510324
* Mata Kuliah: Pemrograman Web
* Kelas: I251D

---

## Perangkat dan Cara Menjalankan Server Lokal

Perangkat dan software:
- Laptop/PC dengan Windows 11.
- Visual Studio Code.
- Web Browser (Google Chrome & DevTools / Lighthouse).
- PHP dan MySQL/MariaDB melalui XAMPP.
- phpMyAdmin.

Cara Menjalankan:
1. Buka XAMPP Control Panel.
2. Jalankan layanan Apache dan MySQL.
3. Pastikan folder project berada di C:\xampp\htdocs\lab10_php_oop.
4. Buka http://localhost/phpmyadmin/ dan pastikan database latihan_oop tersedia beserta tabel artikel, users, data_barang, dan kategori.
5. Pastikan konfigurasi koneksi database pada config.php mengarah ke database latihan_oop.
6. Buka halaman utama aplikasi melalui http://localhost/lab10_php_oop/.
7. Lakukan login terlebih dahulu untuk menguji halaman Dashboard, modul artikel, dan endpoint REST API.

---

# Daftar Skenario Pengujian (Test Case)

Pengujian fungsional dan keamanan dilakukan berdasarkan sepuluh skenario utama pada modul Praktikum 13:

| ID | Fitur | Skenario Pengujian | Hasil Aktual | Status |
|---|---|---|---|---|
| TC-01 | Login valid | Masuk menggunakan akun pengguna yang terdaftar | Berhasil masuk ke halaman Dashboard | PASS |
| TC-02 | Login tidak valid | Masuk menggunakan password yang salah | Login ditolak dengan pesan kesalahan | PASS |
| TC-03 | Akses tanpa sesi | Membuka URL Dashboard secara langsung tanpa login | Akses ditolak dan diarahkan ke halaman login | PASS |
| TC-04 | Logout | Menekan tombol keluar dari aplikasi | Sesi dihapus dan pengguna kembali ke halaman login | PASS |
| TC-05 | Validasi form | Mengirim form tambah artikel dalam keadaan kosong | Browser menampilkan peringatan Please fill out this field | PASS |
| TC-06 | Create artikel | Mengisi form tambah artikel lalu menekan tombol simpan | Artikel baru tidak muncul pada halaman daftar | FAIL |
| TC-07 | Update artikel | Mengubah data artikel yang sudah ada | Belum diuji penuh karena proses simpan artikel terkendala | BELUM DIUJI |
| TC-08 | Delete artikel | Menghapus data artikel dari daftar | Belum diuji penuh karena proses simpan artikel terkendala | BELUM DIUJI |
| TC-09 | API berhasil | Mengirim data artikel valid via Fetch API (POST) | Server merespons 403 Forbidden (Token CSRF tidak valid) | FAIL |
| TC-10 | API gagal | Mengirim payload kosong via Fetch API (POST) | Server merespons 403 Forbidden karena pemeriksaan CSRF | FAIL |

---

## Langkah-Langkah Praktikum dan Penjelasan

### Tahap 1: Penyusunan Test Case dan Pengujian Fungsional (Praktik A & B)
Pada tahap ini dilakukan pengujian terhadap alur autentikasi pengguna, pembatasan hak akses berbasis sesi, validasi input form di sisi browser, serta pengiriman data melalui endpoint API.

#### 1. Pengujian Validasi Form dan Autentikasi
Pengujian login valid, login tidak valid, akses tanpa sesi, dan logout berjalan sesuai harapan (PASS). Pada pengujian validasi form kosong (TC-05), atribut HTML5 required berhasil menahan pengiriman form sebelum diisi.

* Validasi Form Tambah Artikel dalam Keadaan Kosong (TC-05):
  ![Validasi Kosong](screenshots/49_validasi_kosong.png)

#### 2. Pengujian Request API POST
Pengujian pengiriman data artikel melalui antarmuka Fetch API (TC-09 dan TC-10) mendapatkan respons status 403 Forbidden dari server karena pemeriksaan token CSRF belum terpenuhi.

* Pengujian API POST Ditolak Server dengan Status 403 Forbidden (TC-09 & TC-10):
  ![API Post 403](screenshots/50_api_post_403.png)

---

### Tahap 2: Debugging, Perbaikan CSRF, dan Regression Testing (Praktik C)
Tahap ini berfokus pada pelacakan akar penyebab penolakan request POST pada API, pemeriksaan log error server, perbaikan sinkronisasi token CSRF, serta pengujian ulang (regression testing).

#### 3. Pemeriksaan Log dan Perbaikan Sinkronisasi Token CSRF
Pemeriksaan pada log PHP dan Apache menunjukkan tidak terjadi PHP fatal error, melainkan ketidaksesuaian token CSRF antara sesi server dan sisi klien. Perbaikan dilakukan pada tiga bagian:
* index.php: Menginisialisasi $_SESSION['csrf_token'] menggunakan bin2hex(random_bytes(32)) tepat setelah session_start().
* template/header.php: Menyematkan tag <meta name="csrf-token" content="..."> di dalam bagian <head>.
* assets/js/artikel-api.js: Memvalidasi keberadaan tag meta CSRF dan mengirimkan nilainya melalui header X-CSRF-Token.

* Kode Perbaikan Sinkronisasi Token CSRF pada Project:
  ![Perbaikan CSRF](screenshots/57_perbaikan_csrf.png)

#### 4. Pengujian Ulang (Regression Testing)
Setelah perubahan kode disimpan, dilakukan pengujian ulang pada formulir tambah artikel. Pengujian ulang menunjukkan pengiriman form masih merespons status 200 tanpa menambahkan artikel baru ke daftar, sehingga status tercatat secara objektif sebagai FAIL.

* Hasil Pengujian Ulang Form Tambah Artikel pada Tab Network DevTools:
  ![Regression Test](screenshots/58_regression_test.png)

---

### Tahap 3: Audit dan Optimasi Performa Halaman (Praktik D)
Pengukuran performa dilakukan menggunakan tab *Network* pada Chrome DevTools dan *Lighthouse* untuk halaman *Dashboard* dan *Login* sebelum dan sesudah optimasi.

#### 5. Pengukuran Performa Sebelum Optimasi
Pada kondisi awal sebelum optimasi cache, kedua halaman diukur jumlah request, ukuran data yang ditransfer, dan skor Lighthouse Performance.

* Pengukuran Tab Network Halaman Dashboard Sebelum Optimasi (2 requests, 1.4 kB transferred):
  ![Network Dashboard Before](screenshots/51_network_dashboard_before.png)

* Hasil Audit Lighthouse Halaman Dashboard Sebelum Optimasi (Performance: 100):
  ![Lighthouse Dashboard Before](screenshots/52_lighthouse_dashboard_before.png)

* Pengukuran Tab Network Halaman Login Sebelum Optimasi (2 requests, 32.5 kB transferred):
  ![Network Login Before](screenshots/53_network_login_before.png)

* Hasil Audit Lighthouse Halaman Login Sebelum Optimasi (Performance: 100):
  ![Lighthouse Login Before](screenshots/54_lighthouse_login_before.png)

#### 6. Optimasi Browser Cache (.htaccess) dan Pengukuran Ulang
Optimasi dilakukan dengan menambahkan aturan modul mod_expires pada berkas .htaccess di root direktori lab10_php_oop agar browser menyimpan aset statis (text/css, application/javascript, image/png, image/jpeg) selama 7 hari:

apache
# Optimasi cache untuk aset statis
<IfModule mod_expires.c>
    ExpiresActive On
    ExpiresByType text/css "access plus 7 days"
    ExpiresByType application/javascript "access plus 7 days"
    ExpiresByType image/png "access plus 7 days"
    ExpiresByType image/jpeg "access plus 7 days"
</IfModule>


Setelah aturan disimpan dan halaman Dashboard dimuat ulang dua kali dengan opsi Disable cache tidak dicentang, aset ikon (favicon.ico) berhasil dimuat langsung dari (disk cache) dengan total transfer 1.4 kB.

| Indikator | Dashboard Before | Dashboard After | Login Before |
|---|---:|---:|---:|
| Jumlah Request | 2 | 2 | 2 |
| Transferred Size | 1.4 kB | 1.4 kB | 32.5 kB |
| Lighthouse Performance | 100 | 100 | 100 |
| Status Cache Aset | Sebelum optimasi | favicon.ico dimuat dari (disk cache) | Sebelum optimasi |

* Hasil Tab Network Halaman Dashboard Setelah Optimasi Cache:
  ![Performa After](screenshots/59_performa_after.png)

---

### Tahap 4: Evaluasi Usability (Praktik E)
Evaluasi kemudahan penggunaan dilakukan terhadap *3 responden* (R1, R2, dan R3) menggunakan *5 skenario tugas* (U-01 Login, U-02 Melihat daftar artikel, U-03 Menambahkan artikel, U-04 Mengedit artikel, dan U-05 Logout) serta kuesioner 6 pernyataan berskala 1–5.

#### 7. Rekapitulasi Skenario Tugas dan Kuesioner Responden
* Skenario U-01, U-02, dan U-05 berhasil diselesaikan oleh seluruh responden, sedangkan U-03 dan U-04 mengalami hambatan karena data artikel gagal tersimpan.
* Dari total 18 item penilaian kuesioner (3 responden × 6 pernyataan), diperoleh total skor *68* dengan nilai rata-rata *68 / 18 = 3,78 dari 5*.

* Hasil Pengujian Lima Skenario Tugas pada Tiga Responden:
  ![Usability Responden](screenshots/55_usability_responden.png)

* Rekapitulasi Hasil Kuesioner Usability Responden:
  ![Usability Kuesioner](screenshots/56_usability_kuesioner.png)

---

## Materi Tambahan: Pagination dan AJAX

Materi tambahan membahas penerapan paginasi berbasis LIMIT dan OFFSET pada query SQL serta fitur pencarian langsung menggunakan Fetch API dengan teknik debounce (AJ-01 hingga AJ-08).

* *Status Implementasi:* Fitur artikel-list.php untuk paginasi dan pencarian AJAX belum diimplementasikan pada proyek sehingga delapan skenario pengujian tambahan (AJ-01 s.d. AJ-08) belum diuji.

---

## Kendala dan Solusi

#### 1. Request API POST Ditolak dengan Status 403 Forbidden
* *Kendala:* Pengiriman data artikel melalui Fetch API ditolak oleh endpoint api/artikel.php karena token CSRF dianggap tidak valid.
* *Solusi:* Menginisialisasi $_SESSION['csrf_token'] pada index.php, menambahkan tag <meta name="csrf-token"> pada template/header.php, dan mengirimkan token melalui header X-CSRF-Token pada assets/js/artikel-api.js.

#### 2. Artikel Baru Tidak Muncul Setelah Form Disimpan
* *Kendala:* Saat pengguna menekan tombol simpan pada form tambah artikel, halaman merespons status 200 namun data tidak masuk ke daftar artikel.
* *Solusi:* Melakukan pemeriksaan alur request pada tab Network DevTools dan log server untuk mengidentifikasi titik henti pemrosesan input POST agar dapat diperbaiki pada iterasi pengembangan berikutnya.

#### 3. Pengunduhan Ulang Aset Statis Saat Pemuatan Halaman
* *Kendala:* Browser mengunduh ulang file aset statis setiap kali halaman dimuat ulang.
* *Solusi:* Menambahkan konfigurasi mod_expires pada berkas .htaccess untuk mengaktifkan browser caching selama 7 hari dan memverifikasinya melalui tab Network DevTools.

---

## Jawaban Pertanyaan Refleksi

1. Apa perbedaan pengujian fungsional dan nonfungsional? Berikan contoh dari aplikasi Anda.
   Pengujian fungsional memverifikasi kesesuaian fitur aplikasi dengan spesifikasi kebutuhan (contoh: pengujian login, logout, dan tambah artikel). Pengujian nonfungsional mengevaluasi aspek kualitas operasional sistem (contoh: audit kecepatan pemuatan halaman dengan Lighthouse dan evaluasi usability oleh responden).

2. Mengapa test case perlu memiliki hasil yang diharapkan dan hasil aktual?
   Hasil yang diharapkan berfungsi sebagai tolok ukur keberhasilan pengujian, sedangkan hasil aktual mencatat perilaku nyata sistem saat diuji. Perbandingan keduanya menentukan status PASS atau FAIL secara objektif.

3. Bagaimana Anda membedakan masalah pada frontend, backend, database, dan API?
   Masalah frontend diperiksa melalui tampilan antarmuka dan tab Console browser; masalah backend diperiksa pada kode logika PHP dan log server; masalah database diperiksa melalui koneksi dan query SQL di phpMyAdmin; sedangkan masalah API diperiksa melalui tab Network untuk melihat status HTTP, header, payload, dan respons JSON.

4. Mengapa error detail tidak sebaiknya ditampilkan kepada pengguna pada lingkungan produksi?
   Karena detail error teknis dapat membocorkan struktur direktori, nama kolom database, atau celah konfigurasi server kepada pihak luar. Pengguna cukup menerima pesan peringatan umum, sementara detail error dicatat pada log server.

5. Apa indikator performa yang paling relevan untuk halaman yang Anda uji? Jelaskan alasannya.
   Indikator yang paling relevan adalah jumlah request, ukuran data yang ditransfer (transferred size), pemanfaatan cache, dan skor Lighthouse Performance karena secara langsung menggambarkan efisiensi pemuatan sumber daya halaman.

6. Temuan usability apa yang paling menghambat responden dan bagaimana Anda akan memperbaikinya?
   Hambatan utama terdapat pada fitur penambahan dan pengeditan artikel (U-03 dan U-04) yang gagal menyimpan data. Perbaikannya adalah menelusuri pemrosesan POST pada modul artikel serta menambahkan notifikasi status berhasil atau gagal yang jelas kepada pengguna.

7. Mengapa pengujian ulang diperlukan setelah perbaikan kode?
   Pengujian ulang (regression testing) diperlukan untuk memastikan perbaikan kode benar-benar menyelesaikan bug yang ditemukan sekaligus memastikan perubahan tersebut tidak merusak fitur lain yang sebelumnya sudah berjalan normal.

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
    * auth/
    * dashboard/
    * kategori/
    * profile/
    * user/
  * screenshots/
    * 49_validasi_kosong.png
    * 50_api_post_403.png
    * 51_network_dashboard_before.png
    * 52_lighthouse_dashboard_before.png
    * 53_network_login_before.png
    * 54_lighthouse_login_before.png
    * 55_usability_responden.png
    * 56_usability_kuesioner.png
    * 57_perbaikan_csrf.png
    * 58_regression_test.png
    * 59_performa_after.png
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
Melalui Praktikum 13 ini, serangkaian pengujian kualitas perangkat lunak telah dilakukan pada aplikasi modular PHP OOP (Lab10Web) meliputi pengujian fungsional berbasis 10 test case, debugging serta perbaikan sinkronisasi token CSRF, audit performa menggunakan Chrome DevTools dan Lighthouse, optimasi cache aset statis pada .htaccess, hingga evaluasi usability terhadap tiga responden dengan nilai rata-rata 3,78 dari 5. Dokumentasi seluruh temuan dan hasil pengukuran secara jujur memberikan gambaran menyeluruh mengenai kondisi aplikasi serta prioritas perbaikan yang diperlukan pada fitur pengelolaan artikel.
