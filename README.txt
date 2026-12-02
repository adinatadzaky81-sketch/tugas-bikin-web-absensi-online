SISTEM PRESENSI DAN PENGAJUAN IZIN/SAKIT SISWA
Dibuat dengan PHP procedural, MySQL, HTML, dan CSS sederhana.

CARA MENJALANKAN DI XAMPP
1. Ekstrak folder presensi_siswa ke C:\xampp\htdocs\
   Jika ingin alamat localhost/perpustakaan, ubah nama folder menjadi perpustakaan.
2. Jalankan Apache dan MySQL dari XAMPP Control Panel.
3. Buka http://localhost/phpmyadmin
4. Pilih menu Import, lalu pilih file database.sql dari folder proyek ini.
5. Klik Go/Import dan tunggu sampai database berhasil dibuat.
6. Buka http://localhost/presensi_siswa
   Jika folder diganti menjadi perpustakaan, buka http://localhost/perpustakaan

AKUN CONTOH
Admin  : admin / password
Guru   : guru / password
Siswa  : siswa / password

FITUR
- Login dan logout berdasarkan role Admin, Guru, dan Siswa.
- Admin mengelola akun, kelas, jadwal, serta rekap presensi.
- Guru menginput presensi harian dan memproses pengajuan izin/sakit.
- Siswa mengajukan izin/sakit dengan foto surat JPG/PNG maksimal 2 MB.
- Siswa melihat riwayat presensi dan status pengajuan.
- Pengajuan yang disetujui otomatis mengisi status presensi Izin atau Sakit.
- Rekap bulanan dan ekspor CSV yang bisa dibuka di Microsoft Excel.

CATATAN
- Akun contoh hanya untuk uji coba lokal. Ganti password sebelum digunakan sungguhan.
- Data contoh: satu admin, satu guru, satu siswa, dan satu kelas.
- Fitur impor Excel, ekspor PDF, notifikasi WhatsApp/SMS, dan presensi biometrik belum dibuat karena tidak termasuk fitur inti yang disediakan dalam versi ini.
- Untuk penggunaan nyata, perlu pengujian lebih lanjut, perlindungan CSRF, pengaturan akses yang lebih ketat, serta backup database.
