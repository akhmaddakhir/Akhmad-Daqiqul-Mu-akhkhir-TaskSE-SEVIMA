# AI Notes - Absen Sek

## Bagian yang saya kerjakan bersama AI

- **Menyusun struktur tabel dan data awal:** Berdiskusi dengan AI untuk memastikan hubungan antar 4 tabel (`subject`, `students`, `meetings`, `attendances`) sudah sesuai kebutuhan, serta membuat data awal (_seeder_) agar aplikasi dapat langsung diuji.
- **Membuat kerangka Controller dan tampilan Blade:** Meminta bantuan AI untuk menyusun alur dasar penyimpanan pertemuan, penyimpanan absensi secara massal menggunakan `updateOrCreate`, serta kerangka tabel menggunakan Tailwind CSS.

## Satu contoh saran AI yang saya tolak atau perbaiki, dan alasannya

- **Menolak logika perhitungan `@php` di dalam tampilan Blade:** Awalnya AI menaruh perhitungan akumulasi kehadiran dan rumus persentase langsung di dalam file `recap.blade.php` menggunakan blok kode `@php`. Saya menolak saran ini dan meminta agar seluruh perhitungan diselesaikan di dalam `AttendanceController`. Alasannya agar kode mematuhi prinsip MVC yang bersih, tampilan Blade murni hanya menampilkan data (`{{ $student->persentase }}%`), dan kodenya jauh lebih mudah saya pahami serta jelaskan saat sesi *live coding*.
- **Memisahkan form tambah data dari halaman tabel (Dashboard):** AI sempat menyarankan untuk menaruh form input tambah data secara *inline* langsung di bawah tabel dashboard beserta beberapa card statistik ringkasan. Saya menolaknya dan meminta agar halaman utama hanya fokus menampilkan tabel data, sedangkan form penambahan kelas dan mahasiswa dipisahkan ke halaman tersendiri (`create`) dengan tombol aksi di bagian atas agar alur navigasinya *to-the-point* dan RESTful.
- **Menyederhanakan validasi dan gaya penulisan kode:** AI sempat memberikan validasi berlapis dan sintaks penulisan yang rumit. Saya menyederhanakannya menjadi validasi dasar (`required`) dan struktur kontrol standar (`if / else` dan `foreach`) yang ramah pemula, sehingga alur penyimpanan data mudah ditelusuri baris demi baris dan siap dipertanggungjawabkan saat wawancara teknis.

## Bagian yang saya kerjakan tanpa AI, dan alasannya

- **Pengaturan PostgreSQL 18 di perangkat lokal:** Proses instalasi PostgreSQL, pembuatan database `absen_sek`, serta mengaktifkan ekstensi `pdo_pgsql` pada file `php.ini` saya kerjakan secara mandiri karena berkaitan langsung dengan pengaturan lokal pada sistem operasi Windows saya.
- **Menentukan alur dan jumlah halaman aplikasi:** Saya memutuskan sendiri bahwa aplikasi cukup terdiri dari 4 halaman utama dengan 2 menu pada sidebar (_Mata Kuliah_ dan _Rekap Kehadiran_) agar tetap sederhana dan fokus pada fungsi inti pencatatan absensi.
- **Pengujian fitur dan pemeriksaan data di pgAdmin 4:** Saya menguji secara langsung alur penambahan pertemuan baru, pengubahan status kehadiran mahasiswa, serta memeriksa hasil datanya di pgAdmin 4 untuk memastikan tidak ada kesalahan penyimpanan.

## Kalau mengulang dari awal, apa yang akan saya ubah

- **Menetapkan aturan gaya penulisan kode sejak awal:** Saya akan langsung menyampaikan batasan gaya kode di awal pengerjaan (seperti wajib menggunakan `<x-app-layout>`, serta memakai `if / else` dan `foreach` standar) agar tidak perlu melakukan penyesuaian ulang di tengah proses.
- **Menambahkan fitur pencarian dan filter sejak awal:** Pada halaman _Rekap Kehadiran_, saya akan langsung menambahkan filter berdasarkan mata kuliah atau kelas sejak awal perancangan agar data tetap mudah dicari ketika jumlah mahasiswa bertambah banyak.
