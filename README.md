# Website Portfolio PHP

Project ini dibuat untuk UTS Pemrograman Web. Website menampilkan portfolio pribadi berbasis PHP multi-page, berisi biodata, identitas, foto profil, riwayat pendidikan, riwayat pekerjaan, riwayat organisasi, skill, dan kontak.

## Struktur Halaman

- `index.php` untuk beranda dan biodata.
- `pendidikan.php` untuk riwayat pendidikan.
- `pekerjaan.php` untuk riwayat pekerjaan.
- `organisasi.php` untuk riwayat organisasi.
- `kontak.php` untuk informasi kontak.
- `data.php` untuk data yang dipakai semua halaman.
- `partials/header.php` dan `partials/footer.php` untuk layout bersama.

## Cara Menjalankan

```bash
php -S localhost:8000
```

Lalu buka:

```text
http://localhost:8000
```

## Mengganti Foto

Simpan foto profil dengan nama:

```text
assets/profile.jpg
```

Jika file tersebut belum ada, website otomatis menampilkan placeholder inisial.
