# webupload — Sistem Unggah Lampiran

## Struktur Folder

```
webupload/
├── uploads/          ← folder penyimpanan gambar (otomatis dibuat)
├── index.html        ← halaman unggah gambar
├── lihat_file.php    ← halaman daftar & kelola berkas
├── upload.php        ← backend: proses upload, list, delete
├── styles.css        ← stylesheet bersama
└── README.md         ← dokumentasi ini
```

## Cara Pakai

1. **Ekstrak** folder `webupload` ke dalam direktori server PHP Anda:
   - XAMPP → `C:/xampp/htdocs/webupload/`
   - WAMP  → `C:/wamp/www/webupload/`
   - Linux → `/var/www/html/webupload/`

2. **Pastikan** folder `uploads/` ada dan bisa ditulis (permission 755).
   Jika belum ada, buat manual atau biarkan PHP membuatnya otomatis.

3. **Akses** lewat browser:
   - Upload : `http://localhost/webupload/index.html`
   - Daftar : `http://localhost/webupload/lihat_file.php`

## Fitur

| Fitur              | Keterangan                                          |
|--------------------|-----------------------------------------------------|
| Upload gambar      | Drag & drop atau klik pilih file                    |
| Validasi format    | Hanya JPG, JPEG, PNG, GIF                           |
| Validasi ukuran    | Maksimal 500KB                                      |
| Pratinjau gambar   | Tampil sebelum diunggah                             |
| Progress bar       | Animasi progress saat upload                        |
| Daftar berkas      | Tabel dengan thumbnail, tipe, ukuran, tanggal       |
| Statistik          | Total berkas, ukuran, dan format                    |
| Unduh              | Modal konfirmasi sebelum download                   |
| Hapus              | Konfirmasi sebelum menghapus file                   |
| Notifikasi         | Toast notification sukses / error                   |

## Persyaratan Server

- PHP 7.4 atau lebih baru
- Ekstensi `fileinfo` aktif (default di XAMPP/WAMP)
- Folder `uploads/` writable

![Tampilan Unggahan Lampiran/Website](image.png)

![Menggungah Gambar](image-1.png)

![Gambar Berhasil Terunggah](image-2.png)

![Daftar Berkas Terunggah](image-3.png)

![Menghapus Gambar Unggahan](image-4.png)

![Mengunduh Gambar](image-5.png)

![Berhasil Terunduh](image-6.png)

