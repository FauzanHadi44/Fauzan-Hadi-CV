# Panduan Icon Kontak - Bootstrap Icons

## Cara Menggunakan Icon Bootstrap

Untuk menambahkan icon pada kontak, gunakan class Bootstrap Icons. Berikut adalah beberapa contoh icon yang umum digunakan:

### Icon Media Sosial
- **Instagram**: `bi bi-instagram`
- **LinkedIn**: `bi bi-linkedin`
- **GitHub**: `bi bi-github`
- **Twitter/X**: `bi bi-twitter-x`
- **Facebook**: `bi bi-facebook`
- **YouTube**: `bi bi-youtube`
- **TikTok**: `bi bi-tiktok`

### Icon Komunikasi
- **Email**: `bi bi-envelope`
- **WhatsApp**: `bi bi-whatsapp`
- **Telegram**: `bi bi-telegram`
- **Phone**: `bi bi-telephone`
- **SMS**: `bi bi-chat-dots`

### Icon Website & Portfolio
- **Website**: `bi bi-globe`
- **Portfolio**: `bi bi-briefcase`
- **Blog**: `bi bi-journal-text`
- **Link**: `bi bi-link-45deg`

### Icon Lainnya
- **Download CV**: `bi bi-download`
- **Location**: `bi bi-geo-alt`
- **Calendar**: `bi bi-calendar-event`

## Cara Menambahkan Icon Baru

1. Buka halaman admin kontak: `/admin/kontak`
2. Klik "Tambah Kontak"
3. Isi form dengan data kontak:
   - **Judul Kotak**: Nama platform (contoh: Instagram)
   - **Icon Bootstrap**: Class icon (contoh: `bi bi-instagram`)
   - **Deskripsi**: Deskripsi singkat
   - **URL**: Link ke profil/akun Anda
   - **Status**: Centang untuk mengaktifkan

## Preview Icon

Saat mengetik class icon di form, Anda akan melihat preview icon secara real-time di sebelah kanan form.

## Referensi Lengkap

Untuk melihat semua icon yang tersedia, kunjungi:
[Bootstrap Icons Official](https://icons.getbootstrap.com/)

## Tips

1. Gunakan icon yang sesuai dengan platform
2. Pastikan URL yang dimasukkan valid dan dapat diakses
3. Tulis deskripsi yang jelas dan menarik
4. Aktifkan status agar icon muncul di halaman kontak

## Struktur Database

Tabel `kontak` memiliki struktur:
- `id`: Primary key
- `judul_kotak`: Nama/judul kontak
- `icon_kotak`: Class Bootstrap Icons
- `description_kotak`: Deskripsi kontak
- `url_kotak`: URL tujuan (nullable)
- `is_active`: Status aktif/tidak aktif
- `created_at` & `updated_at`: Timestamp

## Seeder Data

Untuk mengisi data awal, jalankan:
```bash
php artisan db:seed --class=KontakSeeder
```

Atau untuk reset dan isi ulang semua data:
```bash
php artisan migrate:fresh --seed
```