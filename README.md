# I0T_K4

Kelompok ini radak stress

## Dashboard Monitoring Kualitas Air — IoT

Aplikasi Laravel untuk memantau kualitas air (sampel Air A) dari alat IoT dengan 4 sensor: pH, TDS, kekeruhan, dan suhu. Setiap pembacaan dicatat sebagai satu percobaan, lalu dievaluasi otomatis sebagai **Baik** atau **Buruk**.

Fitur:

- Dashboard: status terkini, kartu sensor dengan tren, grafik riwayat (satu sensor atau 2×2)
- Evaluasi: tabel semua percobaan, saringan Baik/Buruk, pencarian, detail per percobaan
- Status perangkat: online/offline mengikuti data yang dikirim ESP32 (diperbarui otomatis tiap 5 detik)
- Sync: mulai sampel baru, sinkronisasi, dan beri nama data yang masuk saat tidak ada sampel aktif
- Tema terang/gelap, sidebar yang bisa diciutkan, dan menu bawah yang bisa digeser di HP
- Notifikasi percobaan yang buruk atau mendekati batas

## Menjalankan

Kebutuhan: PHP 8.3+ dan Composer (misalnya lewat Laragon).

```bash
composer install
cp .env.example .env        # Windows: copy .env.example .env
php artisan key:generate
php artisan migrate --seed  # membuat tabel + 5 percobaan contoh
php artisan serve
```

Buka <http://localhost:8000>.

Seeder menyiapkan satu perangkat online dan 13 pembacaan dalam rentang 13 hari.
Data mencakup kondisi normal, mendekati batas, dan di luar batas untuk setiap
sensor, sehingga grafik, evaluasi baik/buruk, detail percobaan, dan notifikasi
bisa langsung dicoba. Percobaan terakhir sengaja memuat nilai di luar batas.
Jalankan `php artisan db:seed` lagi untuk memperbarui data contoh; pembacaan
lain yang sudah tersimpan tidak dihapus.

## API untuk alat IoT

| Metode | Endpoint | Isi | Fungsi |
| --- | --- | --- | --- |
| POST | `/api/percobaan` | `{"ph":7.2,"tds":320,"kekeruhan":3.1,"suhu":27.5}` | Menyimpan satu pembacaan sensor |
| POST | `/api/perangkat/ping` | – | Menandai alat online; balasan `{"menyala":true}` memberi tahu alat harus menyala atau mati |
| GET | `/api/perangkat/status` | – | Status perangkat untuk dashboard |
| GET | `/api/percobaan/tanpa-nama` | – | Pembacaan yang belum bernama |
| POST | `/api/trial/define` | `{"name":"Air Mineral","ids":[1,2]}` | Menamai pembacaan menjadi satu trial selesai |

Contoh:

```bash
curl -X POST http://localhost:8000/api/percobaan \
  -H "Content-Type: application/json" -H "Accept: application/json" \
  -d '{"ph":7.2,"tds":320,"kekeruhan":3.1,"suhu":27.5}'
```

Pengaturan di `.env`:

- `IOT_API_KEY=...` — bila diisi, alat wajib mengirim header `X-Api-Key` dengan nilai yang sama.
- `IOT_BATAS_OFFLINE_MENIT=1` — alat dianggap offline bila tidak mengirim ping/data selama 1 menit (nilai di `.env.example`). `0` berarti deteksi offline mati.

Ambang batas sensor ada di [`config/kualitas_air.php`](config/kualitas_air.php).

## Struktur utama

- `resources/views/dashboard.blade.php` — kerangka halaman
- `resources/views/dashboard/` — bagian halaman: topbar, sidebar, dock, dialog, dan satu berkas per tampilan di `views/`
- `public/js/dashboard.js` — logika interaktif (Alpine.js)
- `public/css/dashboard.css` — gaya tampilan
- `app/Http/Controllers/` — controller halaman dan API
- `app/Models/Perangkat.php`, `app/Models/Percobaan.php` — model data
