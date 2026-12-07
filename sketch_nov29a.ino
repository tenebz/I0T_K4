/*
  ============================================================
   WaterSense - pH + Suhu + TDS + Kekeruhan + DHT11 - ESP32
   Data dikirim ke https://watersense.my.id lewat MQTT (TLS)
  ============================================================

  Alur data:  ESP32 --MQTT TLS:8883--> broker VPS --jembatan--> watersense.my.id
  Data yang dikirim: ph, suhu (air), tds, kekeruhan, suhu_ruang, kelembapan.
  Server hanya mewajibkan ph dan suhu; sisanya dikirim kalau bacaannya wajar.

  Library (Arduino IDE > Library Manager):
    - OneWire           (Paul Stoffregen)
    - DallasTemperature (Miles Burton)
    - PubSubClient      (Nick O'Leary)
    - DIYables LCD I2C  (DIYables.io)
    - DHT sensor library (Adafruit) + Adafruit Unified Sensor

  ---------------- WIRING ----------------
  DS18B20 : VDD->3V3, GND->GND, DATA->GPIO17, resistor 4.7k antara DATA dan 3V3
  pH 4502C: V+->5V, G->GND, Po->pembagi (10k seri, 20k + 104 ke GND)->GPIO32
  Keruh   : VCC->5V, GND->GND, OUT->pembagi (10k seri, 20k + 104 ke GND)->GPIO34
            saklar modul di posisi A
  TDS     : +->GPIO26, -->GND, A->GPIO35 langsung + kapasitor 104 ke GND
  LCD I2C : VCC->5V, GND->GND, SDA->GPIO21, SCL->GPIO22
            (layar ganti halaman tiap 5 detik: sensor -> MQTT -> WiFi -> suhu air vs ruang)
  LED     : merah->GPIO4 (tidak layak), kuning->GPIO13 (sensor error),
            hijau->GPIO27 (layak minum). Tiap LED pakai resistor 220-330 ohm ke GND
  Buzzer  : buzzer PASIF (+)->GPIO16, (-)->GND. Main melodi 5 detik saat alat menyala
  DHT11   : VCC->3V3, GND->GND, DATA->GPIO33 (suhu ruang, pembanding suhu air)
            sensor DHT11 tanpa modul: tambah resistor 10k antara DATA dan 3V3
  Semua GND harus jadi satu.

  ---------------- PERINTAH SERIAL ----------------
  (Serial Monitor 115200, ketik lalu Enter)
    n = kalibrasi pH buffer netral     a = kalibrasi pH buffer asam
    t 707 = kalibrasi TDS 707 ppm      k = kalibrasi air jernih
    c = lihat kalibrasi   r = hapus kalibrasi   h = bantuan

  PENTING: supaya data tampil di halaman utama web, tekan "Start a trial".
*/

#include <OneWire.h>
#include <DallasTemperature.h>
#include <Preferences.h>
#include <WiFi.h>
#include <WiFiClientSecure.h>
#include <PubSubClient.h>
#include <Wire.h>
#include <DIYables_LCD_I2C.h>
#include <DHT.h>

// ====== ISI 3 BARIS INI ======
#define WIFI_SSID  "15T"       // harus WiFi 2.4 GHz
#define WIFI_PASS  "ISI_PASSWORD_WIFI"
#define MQTT_PASS  "imitechjaya"   // password user aquasense-node-001
// =============================

// Sertifikat root Let's Encrypt (ISRG Root X1), jangan diubah
static const char SERTIFIKAT_ROOT[] = R"PEM(-----BEGIN CERTIFICATE-----
MIIFazCCA1OgAwIBAgIRAIIQz7DSQONZRGPgu2OCiwAwDQYJKoZIhvcNAQELBQAw
TzELMAkGA1UEBhMCVVMxKTAnBgNVBAoTIEludGVybmV0IFNlY3VyaXR5IFJlc2Vh
cmNoIEdyb3VwMRUwEwYDVQQDEwxJU1JHIFJvb3QgWDEwHhcNMTUwNjA0MTEwNDM4
WhcNMzUwNjA0MTEwNDM4WjBPMQswCQYDVQQGEwJVUzEpMCcGA1UEChMgSW50ZXJu
ZXQgU2VjdXJpdHkgUmVzZWFyY2ggR3JvdXAxFTATBgNVBAMTDElTUkcgUm9vdCBY
MTCCAiIwDQYJKoZIhvcNAQEBBQADggIPADCCAgoCggIBAK3oJHP0FDfzm54rVygc
h77ct984kIxuPOZXoHj3dcKi/vVqbvYATyjb3miGbESTtrFj/RQSa78f0uoxmyF+
0TM8ukj13Xnfs7j/EvEhmkvBioZxaUpmZmyPfjxwv60pIgbz5MDmgK7iS4+3mX6U
A5/TR5d8mUgjU+g4rk8Kb4Mu0UlXjIB0ttov0DiNewNwIRt18jA8+o+u3dpjq+sW
T8KOEUt+zwvo/7V3LvSye0rgTBIlDHCNAymg4VMk7BPZ7hm/ELNKjD+Jo2FR3qyH
B5T0Y3HsLuJvW5iB4YlcNHlsdu87kGJ55tukmi8mxdAQ4Q7e2RCOFvu396j3x+UC
B5iPNgiV5+I3lg02dZ77DnKxHZu8A/lJBdiB3QW0KtZB6awBdpUKD9jf1b0SHzUv
KBds0pjBqAlkd25HN7rOrFleaJ1/ctaJxQZBKT5ZPt0m9STJEadao0xAH0ahmbWn
OlFuhjuefXKnEgV4We0+UXgVCwOPjdAvBbI+e0ocS3MFEvzG6uBQE3xDk3SzynTn
jh8BCNAw1FtxNrQHusEwMFxIt4I7mKZ9YIqioymCzLq9gwQbooMDQaHWBfEbwrbw
qHyGO0aoSCqI3Haadr8faqU9GY/rOPNk3sgrDQoo//fb4hVC1CLQJ13hef4Y53CI
rU7m2Ys6xt0nUW7/vGT1M0NPAgMBAAGjQjBAMA4GA1UdDwEB/wQEAwIBBjAPBgNV
HRMBAf8EBTADAQH/MB0GA1UdDgQWBBR5tFnme7bl5AFzgAiIyBpY9umbbjANBgkq
hkiG9w0BAQsFAAOCAgEAVR9YqbyyqFDQDLHYGmkgJykIrGF1XIpu+ILlaS/V9lZL
ubhzEFnTIZd+50xx+7LSYK05qAvqFyFWhfFQDlnrzuBZ6brJFe+GnY+EgPbk6ZGQ
3BebYhtF8GaV0nxvwuo77x/Py9auJ/GpsMiu/X1+mvoiBOv/2X/qkSsisRcOj/KK
NFtY2PwByVS5uCbMiogziUwthDyC3+6WVwW6LLv3xLfHTjuCvjHIInNzktHCgKQ5
ORAzI4JMPJ+GslWYHb4phowim57iaztXOoJwTdwJx4nLCgdNbOhdjsnvzqvHu7Ur
TkXWStAmzOVyyghqpZXjFaH3pO3JLF+l+/+sKAIuvtd7u+Nxe5AW0wdeRlN8NwdC
jNPElpzVmbUq4JUagEiuTDkHzsxHpFKVK7q4+63SM1N95R1NbdWhscdCb+ZAJzVc
oyi3B43njTOQ5yOf+1CceWxG1bQVs5ZufpsMljq4Ui0/1lvh+wjChP4kqKOJ2qxq
4RgqsahDYVvTH9w7jXbyLeiNdd8XM2w9U/t7y0Ff/9yi0GE44Za4rF2LN9d11TPA
mRGunUHBcnWEvgJBQl9nJEiU0Zsnvgc/ubhPgXRR4Xq37Z0j4r7g1SgEEzwxA57d
emyPxgcYxn/eR44/KJ4EBs+lVDR3veyJm+kXQ99b21/+jh5Xos1AnX5iItreGCc=
-----END CERTIFICATE-----
)PEM";

// ================= PENGATURAN =================
#define PIN_DS18B20  17
#define PIN_PH       32      // pin analog harus ADC1 (32-39), ADC2 bentrok dengan WiFi
#define PIN_KERUH    34      // turbidity
#define PIN_TDS      35      // output A sensor TDS
#define PIN_TDS_VCC  26      // daya sensor TDS (output digital, boleh pin ADC2)

// ---------- LCD 16x2 I2C ----------
#define PIN_SDA      21      // SDA LCD
#define PIN_SCL      22      // SCL LCD
#define LCD_ALAMAT   0       // 0 = cari otomatis (0x27 / 0x3F). Atau isi manual, mis. 0x27
const unsigned long LCD_GANTI_HALAMAN = 5000; // ms, ganti halaman tiap 5 detik
const unsigned long LCD_REFRESH       = 1000; // ms, perbarui angka di layar

// ---------- Indikator LED & buzzer ----------
#define PIN_LED_MERAH   4     // tidak layak minum
#define PIN_LED_KUNING  13    // ada sensor yang error
#define PIN_LED_HIJAU   27    // layak minum
#define PIN_BUZZER      16    // buzzer PASIF (supaya bisa bernada)
const unsigned long LAMA_BUZZER_AWAL = 5000;   // ms, lama melodi startup (semua LED ikut nyala = tes lampu)

// Melodi startup: {frekuensi Hz, lama ms}. 0 Hz = jeda. Total 5000 ms.
const uint16_t MELODI[][2] = {
  {523, 200}, {659, 200}, {784, 200}, {1047, 400}, {0, 200},     // do mi sol do'
  {784, 150}, {1047, 600}, {0, 400},
  {659, 200}, {784, 200}, {880, 200}, {1047, 300}, {1175, 300},  // naik
  {1319, 900}, {0, 550}
};

// Batas layak minum (disamakan dengan batas di dashboard web)
const float BATAS_PH_MIN    = 6.5;
const float BATAS_PH_MAX    = 8.5;
const float BATAS_TDS_MAX   = 500;    // ppm
const float BATAS_KERUH_MAX = 5;      // NTU
const bool  CEK_SUHU        = true;   // false = suhu tidak ikut menentukan layak / tidak
// true  = suhu air dibandingkan dengan suhu ruang (DHT11): layak kalau selisihnya <= 3 °C
// false = pakai batas tetap BATAS_SUHU_MIN - BATAS_SUHU_MAX (DHT11 tidak dipakai untuk status)
const bool  PAKAI_SUHU_RUANG   = true;
const float BATAS_SELISIH_SUHU = 3.0;  // °C, suhu air = suhu udara +- 3 °C
const float BATAS_SUHU_MIN  = 25;     // °C (hanya dipakai kalau PAKAI_SUHU_RUANG = false)
const float BATAS_SUHU_MAX  = 30;     // °C

// ---------- DHT11 (suhu ruang) ----------
#define PIN_DHT      33
const unsigned long INTERVAL_DHT = 2000;   // ms, DHT11 paling cepat dibaca tiap 1-2 detik
const bool LCD_HALAMAN_SUHU = true;        // true = tambah halaman ke-4 di LCD: suhu air vs ruang

const float FAKTOR_PEMBAGI   = 1.5;   // pembagi 10k+20k (pH & kekeruhan). Kalau 10k+10k -> 2.0

// ---------- pH ----------
const float PH_BUFFER_NETRAL = 6.86;  // ganti 7.00 kalau buffer kamu pH 7
const float PH_BUFFER_ASAM   = 4.00;

// Kalibrasi perkiraan, dipakai selama belum kalibrasi buffer (perintah n / a)
const float V_PH7_DEFAULT    = 2.91;   // volt saat probe di air acuan
const float PH_AIR_ACUAN     = 7.0;    // pH air acuan tersebut
const float SUHU_ACUAN       = 26.7;   // suhu saat itu (°C)
const float SLOPE_DEFAULT    = -0.177; // volt per pH (makin asam, tegangan naik)

// ---------- TDS ----------
// true  = daya TDS dari GPIO26, dinyalakan hanya saat mengukur TDS
//         (WAJIB kalau probe TDS dan pH dicelup di air yang sama)
// false = daya TDS langsung dari 3V3, selalu nyala
const bool TDS_PAKAI_SAKLAR = true;
const unsigned long INTERVAL_TDS        = 5000; // ms, jeda antar pengukuran TDS
const unsigned long TDS_WAKTU_NYALA     = 1000; // ms, tunggu sensor TDS stabil
const unsigned long JEDA_PH_SETELAH_TDS = 2000; // ms, pH baru dibaca lagi setelah TDS mati

// ---------- Kekeruhan ----------
const float V_JERNIH_ACUAN = 4.2;     // volt di air jernih (sensor diberi 5V)
// Zona jernih: tegangan yang turun kurang dari ini (dari nilai air jernih) dianggap 0 NTU.
// Sensor murah naik-turun +-0.01 V (= +-35 NTU), jadi tanpa zona ini air bening
// terbaca 0-40 NTU acak. Akibatnya kekeruhan di bawah ~50 NTU tidak terdeteksi.
const float ZONA_JERNIH_V  = 0.015;   // volt. Perbesar kalau air bening masih belum 0
const float PENGHALUS_KERUH = 0.1;    // 0.1 = halus tapi lambat (~10 detik), 0.3 = cepat tapi loncat

// ---------- Umum ----------
const float SUHU_DEFAULT     = 25.0;   // dipakai kalau DS18B20 tidak terbaca
const float ADC_MIN_MV       = 200;    // di bawah ini = pin praktis 0 V (kabel lepas / modul mati)
const unsigned long INTERVAL_TAMPIL = 1000;  // ms
const unsigned long LAMA_KALIBRASI  = 10000; // ms (pH)

// ---------------- WaterSense (MQTT) ----------------
// JANGAN ganti host ini dengan "watersense.my.id": sertifikat TLS broker hanya
// berlaku untuk nama di bawah, jadi sambungan akan ditolak kalau namanya beda.
// Data tetap sampai ke watersense.my.id lewat jembatan di server.
const char* MQTT_HOST       = "monitoringiotkit.imitech.my.id";
const uint16_t MQTT_PORT    = 8883;
const char* MQTT_USER       = "aquasense-node-001";
const char* TOPIK_TELEMETRI = "aquasense/v1/node-001/telemetry";
const char* TOPIK_STATUS    = "aquasense/v1/node-001/status";
const char* TOPIK_ACK       = "aquasense/v1/node-001/ack";

const unsigned long INTERVAL_KIRIM  = 10000; // ms, jeda kirim data ke web
const unsigned long INTERVAL_SAMBUNG = 5000; // ms, jeda coba sambung ulang
const unsigned long BATAS_WIFI_PUTUS = 30000; // ms, WiFi putus selama ini -> mulai ulang WiFi
// ==============================================

OneWire oneWire(PIN_DS18B20);
DallasTemperature ds(&oneWire);
Preferences pref;
WiFiClientSecure klienTls;
PubSubClient mqtt(klienTls);
DHT dht(PIN_DHT, DHT11);

// Data kalibrasi pH
float vNetral = 0, vAsam = 0, tNetral = 25, tAsam = 25;
bool adaNetral = false, adaAsam = false;

// Data kalibrasi TDS & kekeruhan
float kTds = 1.0;
bool adaKalTds = false;
float vJernih = V_JERNIH_ACUAN;
bool adaKalKeruh = false;

// Status suhu
float suhuTerakhir = NAN;
bool dsAda = false;
bool menungguSuhu = false;
unsigned long waktuMintaSuhu = 0;
unsigned long waktuCariDs = 0;
bool sudahCariDs = false;
int gagalSuhu = 0;

// Status DHT11 (suhu ruang)
float suhuRuang = NAN;
float kelembapan = NAN;
bool dhtAda = false;
int gagalDht = 0;
unsigned long waktuBacaDht = 0;

// Pembacaan terakhir
float adcMvPh = 0, adcMvTds = 0, adcMvKeruh = 0;   // mV di pin ESP32
float vPhTerakhir = NAN;
float phTerakhir = NAN;
float vTdsTerakhir = NAN;
float tdsTerakhir = NAN;
float vKeruhHalus = NAN;
float ntuTerakhir = NAN;

// Status TDS
bool tdsNyala = false;
unsigned long waktuTdsNyala = 0;
unsigned long waktuTdsMati = 0;   // juga dipakai sebagai waktu baca terakhir kalau tanpa saklar

unsigned long waktuTampil = 0;
unsigned long waktuKirim = 0;
unsigned long waktuSambung = 0;
unsigned long waktuWifiOk = 0;    // terakhir kali WiFi baik / dimulai ulang

// LCD
DIYables_LCD_I2C* lcd = nullptr;  // tetap nullptr kalau LCD tidak ditemukan
int halamanLcd = 0;               // 0 = sensor, 1 = MQTT, 2 = WiFi, 3 = suhu air vs ruang
unsigned long waktuGantiHalaman = 0;
unsigned long waktuRefreshLcd = 0;
unsigned long waktuKirimOk = 0;   // terakhir kali data berhasil dikirim
bool pernahKirim = false;

// Indikator
const uint8_t ST_MULAI = 0, ST_ERROR = 1, ST_LAYAK = 2, ST_TIDAK_LAYAK = 3;
uint8_t statusAir = ST_MULAI;
char alasanStatus[32] = "";        // sensor yang error / di luar batas
unsigned long waktuMulai = 0;

// ---------- Tunggu tanpa memutus MQTT ----------
void tungguSambilMqtt(unsigned long ms) {
  unsigned long mulai = millis();
  while (millis() - mulai < ms) {
    mqtt.loop();
    delay(10);
  }
}

// ---------- LCD: dasar ----------
void lcdBaris(uint8_t baris, const char* teks) {
  if (!lcd) return;
  char buf[17];
  snprintf(buf, sizeof(buf), "%-16s", teks);   // pas 16 karakter, sisanya spasi (tanpa kedip)
  lcd->setCursor(0, baris);
  lcd->print(buf);
}

void lcdPesan(const char* b1, const char* b2) {
  lcdBaris(0, b1);
  lcdBaris(1, b2);
}

void mulaiLcd() {
  Wire.begin(PIN_SDA, PIN_SCL);
  uint8_t alamat = LCD_ALAMAT;
  if (alamat == 0) {
    const uint8_t calon[] = {0x27, 0x3F};
    for (uint8_t a : calon) {
      Wire.beginTransmission(a);
      if (Wire.endTransmission() == 0) { alamat = a; break; }
    }
  }
  if (alamat == 0) {
    Serial.println(">> LCD tidak ditemukan (cek SDA=21, SCL=22, VCC, GND)");
    return;
  }
  lcd = new DIYables_LCD_I2C(alamat, 16, 2);
  lcd->init();
  lcd->backlight();
  Serial.printf(">> LCD ditemukan di alamat 0x%02X\n", alamat);
  lcdPesan("WaterSense", "Memulai...");
  waktuGantiHalaman = millis();
}

// ---------- Baca ADC (difilter) ----------
float bacaAdcMv(int pin) {
  const int N = 40;
  int data[N];
  for (int i = 0; i < N; i++) {
    data[i] = analogReadMilliVolts(pin);
    delay(2);
  }
  // urutkan, buang 10 terendah & 10 tertinggi (anti noise)
  for (int i = 1; i < N; i++) {
    int k = data[i];
    int j = i - 1;
    while (j >= 0 && data[j] > k) { data[j + 1] = data[j]; j--; }
    data[j + 1] = k;
  }
  long total = 0;
  for (int i = 10; i < N - 10; i++) total += data[i];
  return total / (float)(N - 20);
}

float bacaTeganganPh() {
  adcMvPh = bacaAdcMv(PIN_PH);
  return adcMvPh / 1000.0 * FAKTOR_PEMBAGI;     // tegangan asli di pin Po
}

float bacaTeganganKeruh() {
  adcMvKeruh = bacaAdcMv(PIN_KERUH);
  return adcMvKeruh / 1000.0 * FAKTOR_PEMBAGI;  // tegangan asli di pin OUT
}

float bacaTeganganTds() {
  adcMvTds = bacaAdcMv(PIN_TDS);
  return adcMvTds / 1000.0;                     // tanpa pembagi tegangan
}

// ---------- Suhu yang dipakai untuk kompensasi ----------
bool suhuValid() { return dsAda && !isnan(suhuTerakhir); }
float suhuPakai() { return suhuValid() ? suhuTerakhir : SUHU_DEFAULT; }

// ---------- DHT11: suhu ruang ----------
bool dhtValid() { return dhtAda && !isnan(suhuRuang); }

// selisih suhu air - suhu ruang (NAN kalau salah satu tidak terbaca)
float selisihSuhu() {
  if (!suhuValid() || !dhtValid()) return NAN;
  return suhuTerakhir - suhuRuang;
}

void urusDht() {
  if (millis() - waktuBacaDht < INTERVAL_DHT) return;
  waktuBacaDht = millis();

  float t = dht.readTemperature();
  float h = dht.readHumidity();
  if (isnan(t) || isnan(h)) {
    // gangguan sesaat diabaikan, baru dianggap putus kalau gagal 3x berturut-turut
    gagalDht++;
    if (gagalDht >= 3 && dhtAda) {
      dhtAda = false;
      suhuRuang = NAN;
      kelembapan = NAN;
      Serial.println(">> DHT11 tidak terbaca (cek kabel DATA ke GPIO33, VCC, GND)");
    }
    return;
  }
  if (!dhtAda) Serial.println(">> DHT11 terdeteksi");
  dhtAda = true;
  gagalDht = 0;
  suhuRuang = t;
  kelembapan = h;
}

// ---------- Hitung pH ----------
float slopeKalibrasi() {
  if (adaNetral && adaAsam) return (vAsam - vNetral) / (PH_BUFFER_ASAM - PH_BUFFER_NETRAL);
  return SLOPE_DEFAULT;
}

float suhuKalibrasi() {
  if (adaNetral && adaAsam) return (tNetral + tAsam) / 2.0;
  if (adaNetral) return tNetral;
  if (adaAsam) return tAsam;
  return SUHU_ACUAN;
}

float hitungPh(float v, float suhu) {
  float vRef, phRef;
  if (adaNetral)     { vRef = vNetral;       phRef = PH_BUFFER_NETRAL; }
  else if (adaAsam)  { vRef = vAsam;         phRef = PH_BUFFER_ASAM; }
  else               { vRef = V_PH7_DEFAULT; phRef = PH_AIR_ACUAN; }

  // kompensasi suhu: kepekaan elektroda sebanding suhu mutlak (Nernst)
  float slope = slopeKalibrasi() * (suhu + 273.15) / (suhuKalibrasi() + 273.15);
  return phRef + (v - vRef) / slope;
}

// ---------- Hitung TDS ----------
float hitungTdsMentah(float v, float suhu) {
  // kompensasi suhu ke 25 °C (2% per °C), lalu rumus pabrik sensor TDS
  float koef = 1.0 + 0.02 * (suhu - 25.0);
  float vk = v / koef;
  float tds = (133.42 * vk * vk * vk - 255.86 * vk * vk + 857.39 * vk) * 0.5;
  return tds < 0 ? 0 : tds;
}

void ukurTds() {
  vTdsTerakhir = bacaTeganganTds();
  tdsTerakhir = hitungTdsMentah(vTdsTerakhir, suhuPakai()) * kTds;
}

void nyalakanTds() {
  digitalWrite(PIN_TDS_VCC, HIGH);
  tdsNyala = true;
  waktuTdsNyala = millis();
}

void matikanTds() {
  digitalWrite(PIN_TDS_VCC, LOW);
  tdsNyala = false;
  waktuTdsMati = millis();
}

// Jadwal TDS: nyala -> tunggu stabil -> baca -> mati -> jeda -> ulang
void urusTds() {
  unsigned long now = millis();

  if (!TDS_PAKAI_SAKLAR) {             // daya selalu nyala, cukup baca berkala
    if (now - waktuTdsMati >= INTERVAL_TDS) {
      waktuTdsMati = now;
      ukurTds();
    }
    return;
  }

  if (!tdsNyala) {
    if (now - waktuTdsMati >= INTERVAL_TDS) nyalakanTds();
  } else if (now - waktuTdsNyala >= TDS_WAKTU_NYALA) {
    ukurTds();
    matikanTds();
  }
}

// pH hanya dibaca saat TDS mati (dan sudah lewat jeda), supaya tidak terganggu
bool phBolehDibaca() {
  if (!TDS_PAKAI_SAKLAR) return true;
  return !tdsNyala && (millis() - waktuTdsMati >= JEDA_PH_SETELAH_TDS);
}

// ---------- Hitung kekeruhan ----------
float hitungNtu(float v) {
  // geser sesuai kalibrasi air jernih, lalu geser lagi selebar zona jernih
  // (supaya di luar zona angkanya naik mulus dari 0, tidak loncat)
  float vk = v + (V_JERNIH_ACUAN - vJernih) + ZONA_JERNIH_V;
  if (vk >= V_JERNIH_ACUAN) return 0;
  if (vk <= 2.5) return 3000;
  float ntu = -1120.4 * vk * vk + 5742.3 * vk - 4352.9;
  return constrain(ntu, 0.0f, 3000.0f);
}

void ukurKeruh() {
  float v = bacaTeganganKeruh();
  if (isnan(vKeruhHalus)) vKeruhHalus = v;
  else                    vKeruhHalus += PENGHALUS_KERUH * (v - vKeruhHalus);   // perhalus naik-turun
  ntuTerakhir = hitungNtu(vKeruhHalus);
}

// ---------- Simpan / muat kalibrasi ----------
void simpanKalibrasiPh() {
  pref.putBool("adaN", adaNetral);
  pref.putBool("adaA", adaAsam);
  pref.putFloat("vN", vNetral);
  pref.putFloat("vA", vAsam);
  pref.putFloat("tN", tNetral);
  pref.putFloat("tA", tAsam);
}

void muatKalibrasi() {
  adaNetral   = pref.getBool("adaN", false);
  adaAsam     = pref.getBool("adaA", false);
  vNetral     = pref.getFloat("vN", 0);
  vAsam       = pref.getFloat("vA", 0);
  tNetral     = pref.getFloat("tN", 25);
  tAsam       = pref.getFloat("tA", 25);
  adaKalTds   = pref.getBool("adaT", false);
  kTds        = pref.getFloat("kTds", 1.0);
  adaKalKeruh = pref.getBool("adaK", false);
  vJernih     = pref.getFloat("vJ", V_JERNIH_ACUAN);
}

void tampilkanKalibrasi() {
  Serial.println("\n----- DATA KALIBRASI -----");
  if (adaNetral) Serial.printf("pH netral %.2f : %.3f V (suhu %.1f °C)\n", PH_BUFFER_NETRAL, vNetral, tNetral);
  else           Serial.printf("pH netral %.2f : BELUM\n", PH_BUFFER_NETRAL);
  if (adaAsam)   Serial.printf("pH asam   %.2f : %.3f V (suhu %.1f °C)\n", PH_BUFFER_ASAM, vAsam, tAsam);
  else           Serial.printf("pH asam   %.2f : BELUM\n", PH_BUFFER_ASAM);

  float s = slopeKalibrasi();
  Serial.printf("pH kemiringan  : %.4f V/pH %s\n", s, (adaNetral && adaAsam) ? "" : "(default)");
  if (adaNetral && adaAsam) {
    float persen = fabs(s) / fabs(SLOPE_DEFAULT) * 100.0;
    Serial.printf("Kondisi probe  : %.0f %% dari normal", persen);
    if (persen < 80)       Serial.println("  -> lemah, probe mungkin sudah tua/kering");
    else if (persen > 120) Serial.println("  -> tidak wajar, ulangi kalibrasi");
    else                   Serial.println("  -> OK");
  }

  Serial.printf("TDS faktor     : %.3f %s\n", kTds, adaKalTds ? "" : "(default, belum kalibrasi)");
  Serial.printf("Air jernih     : %.3f V %s\n", vJernih, adaKalKeruh ? "" : "(default, belum kalibrasi)");
  Serial.println("--------------------------\n");
}

// ---------- Kalibrasi pH ----------
void kalibrasi(bool netral) {
  float phBuf = netral ? PH_BUFFER_NETRAL : PH_BUFFER_ASAM;
  lcdPesan(netral ? "Kalibrasi pH 7" : "Kalibrasi pH 4", "Jangan disentuh");

  // pastikan TDS mati dulu supaya tidak mengganggu
  if (TDS_PAKAI_SAKLAR) {
    if (tdsNyala) matikanTds();
    unsigned long sejak = millis() - waktuTdsMati;
    if (sejak < JEDA_PH_SETELAH_TDS) tungguSambilMqtt(JEDA_PH_SETELAH_TDS - sejak);
  }

  Serial.printf("\n>> Kalibrasi buffer pH %.2f: mengukur %lu detik, jangan sentuh probe...\n",
                phBuf, LAMA_KALIBRASI / 1000);

  float total = 0, vMin = 99, vMax = 0;
  int n = 0;
  unsigned long mulai = millis();
  while (millis() - mulai < LAMA_KALIBRASI) {
    float v = bacaTeganganPh();
    total += v; n++;
    if (v < vMin) vMin = v;
    if (v > vMax) vMax = v;
    mqtt.loop();   // jaga sambungan MQTT selama kalibrasi
  }
  float v = total / n;
  float suhu = suhuPakai();

  Serial.printf(">> Tegangan rata-rata: %.3f V (naik-turun %.3f V)\n", v, vMax - vMin);

  // jangan simpan kalibrasi dari sensor yang tidak tersambung / mentok
  if (adcMvPh < ADC_MIN_MV || adcMvPh > 3100) {
    Serial.println(">> GAGAL: tegangan pH tidak wajar. Cek kabel Po, daya modul, pembagi tegangan.");
    return;
  }
  if (vMax - vMin > 0.02) {
    Serial.println(">> PERINGATAN: bacaan belum stabil. Tunggu 1-2 menit lalu ulangi.");
  }
  if (!suhuValid()) {
    Serial.printf(">> Suhu tidak terbaca, dianggap %.1f °C\n", SUHU_DEFAULT);
  }

  if (netral) { vNetral = v; tNetral = suhu; adaNetral = true; }
  else        { vAsam = v;   tAsam = suhu;   adaAsam = true; }

  if (adaNetral && adaAsam && fabs(vAsam - vNetral) < 0.1) {
    Serial.println(">> PERINGATAN: tegangan netral & asam hampir sama.");
    Serial.println("   Cek: probe tercelup? buffer benar? pembagi tegangan benar?");
  }

  simpanKalibrasiPh();
  vPhTerakhir = v;
  Serial.println(">> Tersimpan.");
  tampilkanKalibrasi();
}

// ---------- Kalibrasi TDS ----------
void kalibrasiTds(float ppmAcuan) {
  if (ppmAcuan <= 0) {
    Serial.println(">> Format: t <nilai ppm larutan>, contoh: t 707");
    return;
  }
  Serial.printf("\n>> Kalibrasi TDS %.0f ppm: mengukur, jangan angkat probe...\n", ppmAcuan);
  lcdPesan("Kalibrasi TDS", "Jangan disentuh");

  if (TDS_PAKAI_SAKLAR) {
    nyalakanTds();
    tungguSambilMqtt(TDS_WAKTU_NYALA);
  }

  float total = 0;
  int n = 0;
  unsigned long mulai = millis();
  while (millis() - mulai < 5000) {
    total += bacaTeganganTds();
    n++;
    mqtt.loop();
  }
  if (TDS_PAKAI_SAKLAR) matikanTds();

  float v = total / n;
  float mentah = hitungTdsMentah(v, suhuPakai());
  Serial.printf(">> Tegangan TDS: %.3f V, TDS sebelum kalibrasi: %.0f ppm\n", v, mentah);

  if (mentah < 5) {
    Serial.println(">> GAGAL: nilai terlalu kecil. Probe tercelup? kabel +, -, A benar?");
    return;
  }

  kTds = ppmAcuan / mentah;
  adaKalTds = true;
  pref.putFloat("kTds", kTds);
  pref.putBool("adaT", true);
  vTdsTerakhir = v;
  tdsTerakhir = mentah * kTds;

  Serial.printf(">> Faktor TDS: %.3f, tersimpan.\n", kTds);
  if (kTds < 0.5 || kTds > 2.0) {
    Serial.println(">> PERINGATAN: faktor jauh dari 1. Cek nilai larutan / sensor, lalu ulangi.");
  }
  if (!suhuValid()) {
    Serial.printf(">> Suhu tidak terbaca, dianggap %.1f °C\n", SUHU_DEFAULT);
  }
}

// ---------- Kalibrasi kekeruhan (air jernih) ----------
void kalibrasiKeruh() {
  Serial.println("\n>> Kalibrasi kekeruhan (air jernih): mengukur 5 detik...");
  lcdPesan("Kalibrasi keruh", "Air jernih...");

  float total = 0;
  int n = 0;
  unsigned long mulai = millis();
  while (millis() - mulai < 5000) {
    total += bacaTeganganKeruh();
    n++;
    mqtt.loop();
  }
  float v = total / n;
  Serial.printf(">> Tegangan air jernih: %.3f V\n", v);

  if (adcMvKeruh > 3050) {
    Serial.println(">> GAGAL: ADC mentok. Cek pembagi tegangan 10k + 20k.");
    return;
  }
  if (v < 3.0) {
    Serial.println(">> GAGAL: terlalu rendah untuk air jernih.");
    Serial.println("   Cek: air benar-benar jernih? saklar A/D di A? sensor terkena cahaya?");
    return;
  }

  vJernih = v;
  adaKalKeruh = true;
  pref.putFloat("vJ", vJernih);
  pref.putBool("adaK", true);
  vKeruhHalus = NAN;
  Serial.println(">> Tersimpan. Air ini sekarang dianggap 0 NTU.");
}

void resetKalibrasi() {
  adaNetral = adaAsam = false;
  vNetral = vAsam = 0;
  tNetral = tAsam = 25;
  kTds = 1.0;
  adaKalTds = false;
  vJernih = V_JERNIH_ACUAN;
  adaKalKeruh = false;
  vKeruhHalus = NAN;
  pref.clear();
  Serial.println("\n>> Semua kalibrasi dihapus, kembali ke nilai default.\n");
}

void bantuan() {
  Serial.println("\n----- PERINTAH -----");
  Serial.printf("n      = kalibrasi pH buffer netral (pH %.2f)\n", PH_BUFFER_NETRAL);
  Serial.printf("a      = kalibrasi pH buffer asam   (pH %.2f)\n", PH_BUFFER_ASAM);
  Serial.println("t 707  = kalibrasi TDS di larutan 707 ppm (ganti angkanya)");
  Serial.println("k      = kalibrasi kekeruhan di air jernih");
  Serial.println("c      = lihat data kalibrasi");
  Serial.println("r      = hapus SEMUA kalibrasi");
  Serial.println("h      = bantuan");
  Serial.println("Tanda * di belakang pH = masih kalibrasi perkiraan");
  Serial.println("--------------------\n");
}

void cekPerintah() {
  if (!Serial.available()) return;

  String s = Serial.readStringUntil('\n');
  s.trim();
  s.toLowerCase();
  if (s.length() == 0) return;

  char c = s.charAt(0);
  String arg = s.substring(1);
  arg.trim();

  if      (c == 'n') kalibrasi(true);
  else if (c == 'a') kalibrasi(false);
  else if (c == 't') kalibrasiTds(arg.toFloat());
  else if (c == 'k') kalibrasiKeruh();
  else if (c == 'c') tampilkanKalibrasi();
  else if (c == 'r') resetKalibrasi();
  else if (c == 'h' || c == '?') bantuan();
  else Serial.println(">> Perintah tidak dikenal, ketik h untuk bantuan");
}

// ---------- Baca DS18B20 tanpa menghentikan program ----------
void urusSuhu() {
  unsigned long now = millis();

  if (!dsAda) {
    // cari sensor tiap 5 detik
    if (!sudahCariDs || now - waktuCariDs >= 5000) {
      sudahCariDs = true;
      waktuCariDs = now;
      ds.begin();
      ds.setWaitForConversion(false);
      if (ds.getDeviceCount() > 0) {
        ds.setResolution(12);
        dsAda = true;
        menungguSuhu = false;
        Serial.println(">> DS18B20 terdeteksi");
      }
    }
    return;
  }

  if (!menungguSuhu) {
    ds.requestTemperatures();
    waktuMintaSuhu = now;
    menungguSuhu = true;
  } else if (now - waktuMintaSuhu >= 800) {
    menungguSuhu = false;
    float t = ds.getTempCByIndex(0);
    if (t == DEVICE_DISCONNECTED_C) {
      // gangguan sesaat diabaikan, baru dianggap putus kalau gagal 3x berturut-turut
      gagalSuhu++;
      if (gagalSuhu >= 3) {
        dsAda = false;
        suhuTerakhir = NAN;
        gagalSuhu = 0;
        Serial.println(">> DS18B20 terputus (cek kabel)");
      }
    } else if (t != 85.0) {          // 85 = nilai awal/error, diabaikan
      suhuTerakhir = t;
      gagalSuhu = 0;
    }
  }
}

// ---------- Balasan dari server ----------
void terimaPesan(char* topik, byte* isi, unsigned int panjang) {
  String pesan;
  for (unsigned int i = 0; i < panjang; i++) pesan += (char)isi[i];
  pesan.replace(" ", "");   // server mengirim "kunci": nilai (pakai spasi)

  if (pesan.indexOf("\"menyala\":false") >= 0) {
    Serial.println(">> Web: saklar alat MATI, data tidak disimpan. Nyalakan di web.");
  } else if (pesan.indexOf("\"ok\":false") >= 0) {
    Serial.println(">> Web MENOLAK data: " + pesan);
  } else if (pesan.indexOf("\"nomor\":") >= 0) {
    Serial.println(">> Web: data TERSIMPAN " + pesan);
  } else {
    Serial.println(">> Web: terhubung");
  }
}

// ---------- Jaga sambungan WiFi + MQTT ----------
void urusKoneksi() {
  unsigned long now = millis();

  if (WiFi.status() == WL_CONNECTED) {
    waktuWifiOk = now;
    if (mqtt.connected()) {
      mqtt.loop();
      return;
    }
  }

  if (now - waktuSambung < INTERVAL_SAMBUNG) return;
  waktuSambung = now;

  if (WiFi.status() != WL_CONNECTED) {
    Serial.printf(">> Menunggu WiFi \"%s\"... (status %d)\n", WIFI_SSID, (int)WiFi.status());
    if (now - waktuWifiOk >= BATAS_WIFI_PUTUS) {
      Serial.println(">> Memulai ulang WiFi");
      waktuWifiOk = now;
      WiFi.disconnect();
      WiFi.begin(WIFI_SSID, WIFI_PASS);
    }
    return;
  }

  Serial.print(">> Menyambung MQTT... ");
  // Last Will: kalau alat putus, broker otomatis mengirim "offline"
  if (mqtt.connect(MQTT_USER, MQTT_USER, MQTT_PASS, TOPIK_STATUS, 1, true, "offline")) {
    Serial.println("tersambung");
    mqtt.subscribe(TOPIK_ACK, 1);           // berlangganan dulu supaya balasan tidak terlewat
    mqtt.publish(TOPIK_STATUS, "online", true);
  } else {
    // 4/5 = user atau password salah, -2 = jaringan/TLS gagal
    Serial.printf("gagal, kode %d\n", mqtt.state());
  }
}

// ---------- Kirim data ke WaterSense ----------
// Server mewajibkan ph dan suhu. tds, kekeruhan, suhu_ruang dan kelembapan
// hanya dikirim kalau bacaannya wajar.
void kirimData() {
  if (isnan(phTerakhir)) return;
  if (!mqtt.connected()) {
    Serial.println(">> Belum terkirim: MQTT belum tersambung");
    return;
  }

  bool phOk    = adcMvPh >= ADC_MIN_MV && adcMvPh <= 3100;
  bool tdsOk   = !isnan(tdsTerakhir) && adcMvTds <= 2500;
  bool keruhOk = !isnan(ntuTerakhir) && adcMvKeruh >= ADC_MIN_MV && adcMvKeruh <= 3100;
  bool dhtOk   = dhtValid() && !isnan(kelembapan);

  char json[256];
  int n = snprintf(json, sizeof(json), "{\"ph\":%.2f,\"suhu\":%.2f", phTerakhir, suhuPakai());
  if (tdsOk)   n += snprintf(json + n, sizeof(json) - n, ",\"tds\":%.1f", tdsTerakhir);
  if (keruhOk) n += snprintf(json + n, sizeof(json) - n, ",\"kekeruhan\":%.2f", ntuTerakhir);
  if (dhtOk)   n += snprintf(json + n, sizeof(json) - n, ",\"suhu_ruang\":%.1f,\"kelembapan\":%.0f",
                             suhuRuang, kelembapan);
  snprintf(json + n, sizeof(json) - n, "}");

  if (mqtt.publish(TOPIK_TELEMETRI, json)) {
    Serial.printf(">> Terkirim: %s\n", json);
    waktuKirimOk = millis();
    pernahKirim = true;
  } else {
    Serial.println(">> Gagal mengirim");
  }

  // beri tahu kalau ada angka yang tidak bisa dipercaya
  if (!phOk)
    Serial.println("   !! pH tidak terbaca, angka pH yang dikirim BUKAN nilai asli");
  else if (phTerakhir <= 0.0 || phTerakhir >= 14.0)
    Serial.println("   !! pH mentok 0/14: cek probe & kabel BNC, lalu kalibrasi (n dan a)");
  if (!suhuValid())
    Serial.printf("   !! Suhu tidak terbaca, yang dikirim angka pengganti %.1f\n", SUHU_DEFAULT);
  if (!tdsOk)   Serial.println("   !! TDS tidak dikirim (bacaan tidak wajar)");
  if (!keruhOk) Serial.println("   !! Kekeruhan tidak dikirim (bacaan tidak wajar)");
  if (!dhtOk)   Serial.println("   !! Suhu ruang & kelembapan tidak dikirim (DHT11 tidak terbaca)");
}

// ---------- Indikator: layak minum / tidak / sensor error ----------
bool phSensorOk() {
  return !isnan(phTerakhir) && adcMvPh >= ADC_MIN_MV && adcMvPh <= 3100
         && phTerakhir > 0.0 && phTerakhir < 14.0;          // mentok 0 / 14 = tidak wajar
}
bool tdsSensorOk()   { return !isnan(tdsTerakhir) && adcMvTds <= 2500; }
bool keruhSensorOk() { return !isnan(ntuTerakhir) && adcMvKeruh >= ADC_MIN_MV && adcMvKeruh <= 3100; }

void tambahAlasan(const char* nama) {
  if (alasanStatus[0]) strncat(alasanStatus, ",", sizeof(alasanStatus) - strlen(alasanStatus) - 1);
  strncat(alasanStatus, nama, sizeof(alasanStatus) - strlen(alasanStatus) - 1);
}

void hitungStatusAir() {
  alasanStatus[0] = '\0';

  // 1. ada sensor yang error? -> kuning (layak/tidak belum bisa dinilai)
  if (!suhuValid())     tambahAlasan("suhu");
  if (CEK_SUHU && PAKAI_SUHU_RUANG && !dhtValid()) tambahAlasan("ruang");
  if (!phSensorOk())    tambahAlasan("pH");
  if (!tdsSensorOk())   tambahAlasan("TDS");
  if (!keruhSensorOk()) tambahAlasan("TB");
  if (alasanStatus[0]) { statusAir = ST_ERROR; return; }

  // 2. semua sensor normal -> cek batas layak minum
  if (phTerakhir < BATAS_PH_MIN || phTerakhir > BATAS_PH_MAX) tambahAlasan("pH");
  if (tdsTerakhir > BATAS_TDS_MAX)                            tambahAlasan("TDS");
  if (ntuTerakhir > BATAS_KERUH_MAX)                          tambahAlasan("TB");
  if (CEK_SUHU) {
    if (PAKAI_SUHU_RUANG) {
      // air layak kalau suhunya tidak beda jauh dari suhu ruang
      if (fabs(selisihSuhu()) > BATAS_SELISIH_SUHU) tambahAlasan("suhu");
    } else {
      if (suhuTerakhir < BATAS_SUHU_MIN || suhuTerakhir > BATAS_SUHU_MAX) tambahAlasan("suhu");
    }
  }
  statusAir = alasanStatus[0] ? ST_TIDAK_LAYAK : ST_LAYAK;
}

void tulisLed(bool merah, bool kuning, bool hijau) {
  digitalWrite(PIN_LED_MERAH,  merah  ? HIGH : LOW);
  digitalWrite(PIN_LED_KUNING, kuning ? HIGH : LOW);
  digitalWrite(PIN_LED_HIJAU,  hijau  ? HIGH : LOW);
}

// Melodi dimainkan di tugas (task) terpisah, jadi program utama tetap jalan
// dan nadanya tidak tersendat oleh pembacaan sensor.
void tugasMelodi(void* param) {
  const int jumlah = sizeof(MELODI) / sizeof(MELODI[0]);
  for (int i = 0; i < jumlah; i++) {
    if (MELODI[i][0] > 0) tone(PIN_BUZZER, MELODI[i][0]);
    else                  noTone(PIN_BUZZER);
    vTaskDelay(pdMS_TO_TICKS(MELODI[i][1]));
  }
  noTone(PIN_BUZZER);
  vTaskDelete(NULL);
}

void mulaiIndikator() {
  pinMode(PIN_LED_MERAH, OUTPUT);
  pinMode(PIN_LED_KUNING, OUTPUT);
  pinMode(PIN_LED_HIJAU, OUTPUT);
  pinMode(PIN_BUZZER, OUTPUT);
  waktuMulai = millis();
  tulisLed(true, true, true);          // tes lampu selama melodi
  xTaskCreate(tugasMelodi, "melodi", 2048, NULL, 1, NULL);
}

void perbaruiIndikator() {
  if (millis() - waktuMulai < LAMA_BUZZER_AWAL) return;   // masih tes lampu
  hitungStatusAir();
  if      (statusAir == ST_ERROR) tulisLed(false, true, false);   // kuning
  else if (statusAir == ST_LAYAK) tulisLed(false, false, true);   // hijau
  else                            tulisLed(true, false, false);   // merah
}

// ---------- LCD: 4 halaman ----------
// Halaman 1: S:27.1°C pH:7.03
//            TDS:245  TB:12
void lcdHalamanSensor() {
  char b1[17], b2[17], sSuhu[8], sPh[6], sTds[8], sTb[6];

  if (suhuValid()) snprintf(sSuhu, sizeof(sSuhu), "%.1f", suhuTerakhir);
  else             strcpy(sSuhu, "--.-");

  bool phOk = adcMvPh >= ADC_MIN_MV && adcMvPh <= 3100;
  if (isnan(phTerakhir)) strcpy(sPh, "--");
  else if (!phOk)        strcpy(sPh, "Err");
  else snprintf(sPh, sizeof(sPh), phTerakhir < 10 ? "%.2f" : "%.1f", phTerakhir);

  if (isnan(tdsTerakhir)) strcpy(sTds, "--");
  else snprintf(sTds, sizeof(sTds), "%.0f", tdsTerakhir);

  bool tbOk = adcMvKeruh >= ADC_MIN_MV && adcMvKeruh <= 3100;
  if (isnan(ntuTerakhir)) strcpy(sTb, "--");
  else if (!tbOk)         strcpy(sTb, "Err");
  else snprintf(sTb, sizeof(sTb), "%.0f", ntuTerakhir);

  snprintf(b1, sizeof(b1), "S:%s\xDF" "C pH:%s", sSuhu, sPh);   // \xDF = simbol derajat di LCD
  snprintf(b2, sizeof(b2), "TDS:%-4s TB:%s", sTds, sTb);
  lcdPesan(b1, b2);
}

// Halaman 4 (opsional): suhu air vs suhu ruang
//   Air:30.4 Ru:29.0
//   Beda:1.4C OK
void lcdHalamanSuhuRuang() {
  char b1[17], b2[17], sAir[8], sRu[8];
  if (suhuValid()) snprintf(sAir, sizeof(sAir), "%.1f", suhuTerakhir); else strcpy(sAir, "--.-");
  if (dhtValid())  snprintf(sRu,  sizeof(sRu),  "%.1f", suhuRuang);    else strcpy(sRu,  "--.-");
  snprintf(b1, sizeof(b1), "Air:%s Ru:%s", sAir, sRu);

  float beda = selisihSuhu();
  if (!dhtValid())       strcpy(b2, "DHT11 error");
  else if (isnan(beda))  strcpy(b2, "Suhu air error");
  else snprintf(b2, sizeof(b2), "Beda:%.1fC %s", fabs(beda),
                fabs(beda) <= BATAS_SELISIH_SUHU ? "OK" : "LEWAT");
  lcdPesan(b1, b2);
}

// Halaman 2: status MQTT
void lcdHalamanMqtt() {
  char b2[17];
  if (mqtt.connected()) {
    if (!pernahKirim) strcpy(b2, "Belum kirim data");
    else snprintf(b2, sizeof(b2), "Kirim %lus lalu", (millis() - waktuKirimOk) / 1000);
    lcdPesan("MQTT: TERHUBUNG", b2);
  } else {
    if (WiFi.status() != WL_CONNECTED) strcpy(b2, "Tunggu WiFi...");
    else snprintf(b2, sizeof(b2), "Gagal, kode %d", mqtt.state());
    lcdPesan("MQTT: PUTUS", b2);
  }
}

// Halaman 3: status WiFi + nama jaringan
void lcdHalamanWifi() {
  char b2[17];
  if (WiFi.status() == WL_CONNECTED) {
    String ssid = WiFi.SSID();
    if (ssid.length() <= 9) snprintf(b2, sizeof(b2), "%s %ddBm", ssid.c_str(), (int)WiFi.RSSI());
    else                    snprintf(b2, sizeof(b2), "%s", ssid.c_str());   // nama panjang: nama saja
    lcdPesan("WiFi: TERHUBUNG", b2);
  } else {
    snprintf(b2, sizeof(b2), "Cari: %s", WIFI_SSID);
    lcdPesan("WiFi: PUTUS", b2);
  }
}

void tampilkanLcd() {
  if (!lcd) return;
  if      (halamanLcd == 0) lcdHalamanSensor();
  else if (halamanLcd == 1) lcdHalamanMqtt();
  else if (halamanLcd == 2) lcdHalamanWifi();
  else                      lcdHalamanSuhuRuang();
}

void urusLcd() {
  if (!lcd) return;
  unsigned long now = millis();
  if (now - waktuGantiHalaman >= LCD_GANTI_HALAMAN) {   // ganti halaman
    waktuGantiHalaman = now;
    halamanLcd = (halamanLcd + 1) % (LCD_HALAMAN_SUHU ? 4 : 3);
    waktuRefreshLcd = now;
    tampilkanLcd();
  } else if (now - waktuRefreshLcd >= LCD_REFRESH) {    // perbarui angka
    waktuRefreshLcd = now;
    tampilkanLcd();
  }
}

// ---------- Tampilkan ke Serial Monitor ----------
void tampilkanData() {
  Serial.print("Suhu: ");
  if (suhuValid()) Serial.printf("%.2f °C", suhuTerakhir);
  else             Serial.printf("-- (pakai %.1f)", SUHU_DEFAULT);

  if (dhtValid()) {
    Serial.printf(" | Ruang: %.1f °C, %.0f %%RH", suhuRuang, kelembapan);
    float beda = selisihSuhu();
    if (!isnan(beda)) Serial.printf(" (beda %+.1f)", beda);
  } else {
    Serial.print(" | Ruang: --");
  }

  if (isnan(phTerakhir)) Serial.print(" | pH: --");
  else {
    Serial.printf(" | pH: %.2f", phTerakhir);
    if (!adaNetral && !adaAsam) Serial.print("*");
    Serial.printf(" (%.3f V)", vPhTerakhir);
  }

  if (isnan(tdsTerakhir)) Serial.print(" | TDS: --");
  else                    Serial.printf(" | TDS: %.0f ppm (%.3f V)", tdsTerakhir, vTdsTerakhir);

  Serial.printf(" | Keruh: %.0f NTU (%.2f V)", ntuTerakhir, vKeruhHalus);
  if      (statusAir == ST_LAYAK)       Serial.print(" | LAYAK");
  else if (statusAir == ST_TIDAK_LAYAK) Serial.printf(" | TIDAK LAYAK (%s)", alasanStatus);
  else if (statusAir == ST_ERROR)       Serial.printf(" | SENSOR ERROR (%s)", alasanStatus);
  Serial.println();

  // peringatan kalau ada yang tidak wajar
  if (!isnan(vPhTerakhir) && adcMvPh > 3100) Serial.println("   !! pH: ADC mentok, cek pembagi tegangan");
  if (!isnan(vPhTerakhir) && adcMvPh < ADC_MIN_MV)   Serial.println("   !! pH: tegangan 0, cek kabel Po / daya modul");
  if (adcMvKeruh > 3100)                     Serial.println("   !! Kekeruhan: ADC mentok, cek pembagi tegangan");
  if (adcMvKeruh < ADC_MIN_MV)                       Serial.println("   !! Kekeruhan: tegangan 0, cek kabel OUT / daya modul");
  if (!isnan(tdsTerakhir) && adcMvTds > 2500) Serial.println("   !! TDS: tegangan terlalu tinggi, cek kabel A");
}

void setup() {
  Serial.begin(115200);
  Serial.setTimeout(100);
  mulaiIndikator();               // melodi 5 detik + tes semua LED
  delay(500);
  Serial.println("\n===== WaterSense: pH + SUHU + TDS + KEKERUHAN + DHT11 (ESP32) =====");
  mulaiLcd();
  dht.begin();

  pinMode(PIN_PH, INPUT);
  pinMode(PIN_KERUH, INPUT);
  pinMode(PIN_TDS, INPUT);
  if (TDS_PAKAI_SAKLAR) {
    pinMode(PIN_TDS_VCC, OUTPUT);
    digitalWrite(PIN_TDS_VCC, LOW);
  }

  pref.begin("ph", false);
  muatKalibrasi();

  if (!adaNetral && !adaAsam) {
    Serial.println("pH belum kalibrasi buffer, pakai kalibrasi perkiraan dari air biasa.");
  }
  tampilkanKalibrasi();
  bantuan();

  WiFi.mode(WIFI_STA);
  WiFi.setSleep(false);          // sambungan MQTT lebih stabil
  WiFi.setAutoReconnect(true);
  WiFi.begin(WIFI_SSID, WIFI_PASS);

  klienTls.setCACert(SERTIFIKAT_ROOT);
  mqtt.setServer(MQTT_HOST, MQTT_PORT);
  mqtt.setCallback(terimaPesan);
  mqtt.setBufferSize(512);
  mqtt.setKeepAlive(60);
}

void loop() {
  cekPerintah();
  urusSuhu();
  urusDht();
  urusKoneksi();
  urusTds();
  urusLcd();

  unsigned long now = millis();
  if (now - waktuTampil >= INTERVAL_TAMPIL) {
    waktuTampil = now;

    // pH dibaca hanya saat TDS mati; kalau sedang tidak boleh, pakai tegangan terakhir
    if (phBolehDibaca()) vPhTerakhir = bacaTeganganPh();
    if (!isnan(vPhTerakhir)) {
      phTerakhir = constrain(hitungPh(vPhTerakhir, suhuPakai()), 0.0f, 14.0f);
    }

    ukurKeruh();
    perbaruiIndikator();
    tampilkanData();
  }

  if (now - waktuKirim >= INTERVAL_KIRIM) {
    waktuKirim = now;
    kirimData();
  }
}