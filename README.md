# MindSpace (PHP prosedural)

Sistem informasi konseling kesehatan mental kampus. PHP native, tanpa framework, tanpa class, tanpa fungsi buatan sendiri, dan tanpa file helpers atau controller. Satu file PHP = satu bagian aplikasi.

## Kebutuhan
- PHP 8.2 atau lebih baru (memakai `mysqli_execute_query`), ekstensi mysqli aktif
- MySQL atau MariaDB (XAMPP sudah cukup)
- Internet untuk memuat Tailwind CDN dan Google Fonts

## Cara menjalankan
1. Salin folder `mindspace` ke `htdocs`.
2. Import `database/mindspace.sql` (membuat database `mindspace` dan seluruh tabel sesuai skema Anda).
3. Opsional: import `database/data_awal.sql` untuk akun dan data contoh.
4. Sesuaikan user/password database di `koneksi.php` bila perlu.
5. Buka `http://localhost/mindspace/`.

| Peran | Login | Password |
|---|---|---|
| Admin | `admin` | `admin123` |
| Konselor | `SIPP-001` (nomor izin praktik) | `konselor123` |
| Mahasiswa | `2310001` (NIM) | `mahasiswa123` |

Alamat pendek (butuh mod_rewrite): `/login`, `/daftar`, `/konselor`, `/admin`.

## Struktur
```
index.php  login.php  daftar.php  logout.php   halaman publik
koneksi.php                                     koneksi DB + sesi + CSRF (di-include semua halaman)
layout/  tailwind.php  atas.php  bawah.php      kerangka tampilan (bukan fungsi)
admin/     dashboard  mahasiswa  konselor  layanan  instrumen  soal  janji  hasil_asesmen
konselor/  dashboard  jadwal  janji  sesi  catatan
mahasiswa/ dashboard  asesmen  riwayat  jadwal  janji
database/  mindspace.sql  data_awal.sql
```

## Pola di setiap file CRUD
Urutan selalu sama: cek login/peran -> proses hapus -> proses tambah/ubah -> ambil daftar -> tampilan HTML.
Aksi dipilih lewat `?aksi=tambah|ubah|hapus`.

## Catatan penyesuaian dengan skema
- `Pengguna` tidak punya username. Login mahasiswa memakai NIM, konselor memakai nomor izin praktik, admin memakai `Admin.username_admin` + `Admin.password_admin`.
- Tidak ada kolom status. Status janji dihitung dari data: ada catatan = selesai, ada sesi = berlangsung, selain itu = dijadwalkan. Jadwal "tersedia" bila belum ada janji yang memesannya.
- `Jawaban_Asesmen` hanya menyimpan skor total dan interpretasi (skala jawaban 0-3, interpretasi dari persentase skor).
- Foreign key bersifat NO ACTION, jadi data yang masih dipakai tabel lain tidak bisa dihapus dan aplikasi menampilkan pesan.
- `Konselor.nomor_izin_praktik` dan `Admin.username_admin` tidak ber-UNIQUE di skema; keunikannya dicek lewat PHP.
