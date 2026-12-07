<div align="center">

<img src="public/favicon.svg" width="72" alt="Logo AquaSense">

# AquaSense

**Dashboard pemantauan kualitas air berbasis IoT**

Baca sensor dari ESP32, nilai otomatis, lalu lihat hasilnya dari laptop atau HP.

![PHP](https://img.shields.io/badge/PHP-8.4-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![Alpine.js](https://img.shields.io/badge/Alpine.js-3-8BC0D0?logo=alpinedotjs&logoColor=white)
![SQLite](https://img.shields.io/badge/SQLite-003B57?logo=sqlite&logoColor=white)
![ESP32](https://img.shields.io/badge/ESP32-IoT-E7352C?logo=espressif&logoColor=white)

[Tampilan](#-tampilan) · [Fitur](#-fitur) · [Menjalankan](#-menjalankan) · [API](#-api-untuk-alat) · [Batas sensor](#-batas-sensor)

<br>

<img src="docs/screenshots/dashboard.png" width="900" alt="Dashboard AquaSense">

</div>

---

## 📸 Tampilan

| Grafik real-time | Evaluasi trial |
| :---: | :---: |
| <img src="docs/screenshots/chart.png" alt="Halaman grafik real-time"> | <img src="docs/screenshots/evaluation.png" alt="Halaman evaluasi trial"> |

| Tema gelap | Tampilan HP |
| :---: | :---: |
| <img src="docs/screenshots/dashboard-dark.png" width="620" alt="Dashboard dengan tema gelap"> | <img src="docs/screenshots/mobile.png" width="230" alt="Dashboard di layar HP"> |

<sub>Semua angka pada gambar adalah data contoh.</sub>

## ✨ Fitur

| | |
| --- | --- |
| 💧 **Status air** | Setiap pembacaan dinilai otomatis **Good** atau **Poor**, lengkap dengan peringatan saat mendekati batas |
| 📊 **Sensor** | pH, TDS, kekeruhan, dan suhu air; ditambah suhu ruang dan kelembapan dari DHT11 |
| 📈 **Grafik** | Satu sensor atau keempatnya sekaligus, dengan rentang normal sebagai latar |
| 🧪 **Trial** | Pembacaan dikelompokkan per sampel, dirata-rata, lalu dibandingkan di halaman Evaluation |
| 🔄 **Sync** | Memberi nama pembacaan yang masuk sebelum trial dimulai |
| 📡 **Status alat** | Online atau offline mengikuti data terakhir dari ESP32 |
| 📱 **Responsif** | Tata letak laptop dan HP, dengan tema terang, gelap, atau mengikuti sistem |

## 🧭 Cara kerja

```mermaid
flowchart LR
    S["Sensor<br>pH · TDS · kekeruhan<br>suhu · DHT11"] --> E["ESP32"]
    E -- "HTTP JSON" --> A["API Laravel"]
    A --> D[("SQLite")]
    D --> W["Dashboard<br>laptop & HP"]
```

## 🚀 Menjalankan

**Kebutuhan:** PHP **8.4.1** atau lebih baru (dengan ekstensi SQLite) dan Composer.

```bash
git clone https://github.com/tenebz/I0T_K4.git
cd I0T_K4

composer install
cp .env.example .env        # Windows: copy .env.example .env
php artisan key:generate
php artisan migrate --seed  # buat tabel + data contoh
php artisan serve
```

Buka <http://localhost:8000>.

Ingin langsung melihat trial yang sedang berjalan beserta grafiknya?

```bash
php artisan db:seed --class=AquadesSeeder
```

> Tidak perlu Node.js: CSS dan JavaScript sudah siap pakai di folder `public/`.

## 📡 API untuk alat

| Metode | Endpoint | Fungsi |
| --- | --- | --- |
| `POST` | `/api/percobaan` | Menyimpan satu pembacaan sensor |
| `POST` | `/api/perangkat/ping` | Menandai alat online; balasannya memberi tahu alat harus menyala atau mati |

**Isi `POST /api/percobaan`**

| Field | Wajib | Rentang | Keterangan |
| --- | :---: | --- | --- |
| `ph` | ✅ | 0 – 14 | pH air |
| `suhu` | ✅ | -10 – 100 | Suhu air (°C) |
| `tds` | – | ≥ 0 | Zat terlarut (ppm) |
| `kekeruhan` | – | ≥ 0 | Kekeruhan (NTU) |
| `suhu_ruang` | – | -40 – 80 | Suhu udara dari DHT11 (°C) |
| `kelembapan` | – | 0 – 100 | Kelembapan udara (%) |
| `diukur_pada` | – | tanggal & jam | Bila kosong, dipakai waktu server |

> Alat yang belum punya sensor TDS atau kekeruhan cukup tidak mengirim field-nya. Jangan mengirim angka palsu.

**Contoh**

```bash
curl -X POST http://localhost:8000/api/percobaan \
  -H "Content-Type: application/json" -H "Accept: application/json" \
  -d '{"ph":7.2,"tds":142,"kekeruhan":1.2,"suhu":28.1,"suhu_ruang":28.4,"kelembapan":68}'
```

## 🎯 Batas sensor

| Sensor | Normal | Mendekati batas |
| --- | --- | --- |
| pH | 6,5 – 8,5 | di bawah 6,8 atau di atas 8,2 |
| TDS | di bawah 300 ppm | mulai 270 ppm |
| Kekeruhan | di bawah 3 NTU | mulai 2,5 NTU |
| Suhu air (tanpa DHT11) | 25 – 30 °C | di bawah 25,5 atau di atas 29,5 |
| Suhu air (dengan DHT11) | selisih maksimal 3 °C dari suhu ruang | |

Semua angka ini diatur di [`config/kualitas_air.php`](config/kualitas_air.php).

## ⚙️ Pengaturan

Diisi di file `.env`:

| Variabel | Fungsi |
| --- | --- |
| `IOT_API_KEY` | Bila diisi, alat wajib mengirim header `X-Api-Key` dengan nilai yang sama |
| `IOT_BATAS_OFFLINE_MENIT` | Alat dianggap offline bila diam selama sekian menit (`0` = deteksi offline mati) |

> [!WARNING]
> Dashboard ini **tidak memakai login**. Sebelum dibuka ke internet: pasang pelindung di depannya (misalnya autentikasi di web server), isi `IOT_API_KEY`, dan set `APP_ENV=production` serta `APP_DEBUG=false`.

## 🗂️ Struktur

```
app/Http/Controllers/     controller halaman dan API
app/Models/               Perangkat, Percobaan, Trial
config/kualitas_air.php   batas sensor
resources/views/          tampilan Blade (dashboard/ dipecah per bagian)
public/css, public/js     gaya dan logika (Alpine.js)
database/                 migrasi dan data contoh
tests/                    pengujian otomatis
```

## 🧪 Pengujian

```bash
php artisan test
```

---

<div align="center">
<sub>I0T_K4 · Proyek IoT pemantauan kualitas air</sub>
</div>
