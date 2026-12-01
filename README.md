# Gonong

Aplikasi pemantauan gunung Laravel untuk data sensor ESP32, MQTT/HTTP, status aktuator, dan peringatan dini.

## Pengembangan

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

## Integrasi sensor

Endpoint sensor:

```text
POST /api/sensor/masuk
Header: X-Device-Token: <token perangkat>
```

Payload wajib:

```json
{
  "id_perangkat": "P001",
  "nilai_asap": 700,
  "sumbu_x": 0,
  "sumbu_y": 0,
  "sumbu_z": 1.2,
  "level_guncangan": 1
}
```

`nilai_asap` berisi bacaan ADC mentah MQ-2 (0–4095), bukan PPM. Status Aman: gas `< 800 ADC` DAN getaran `< 1.5 SR`; Waspada: gas `800–<1500 ADC` ATAU getaran `1.5–<3 SR`; Bahaya: gas `>= 1500 ADC` ATAU getaran `>= 3 SR`. Batas getaran mengasumsikan nilai yang dikirim sudah dikalibrasi ke SR; nilai percepatan MPU6050 dalam m/s² tidak sama dengan SR.

Pastikan `IOT_P001_TOKEN` pada `.env` sama dengan token yang diberikan ke ESP32, lalu jalankan ulang seeder atau ubah hash token perangkat. Jalankan queue worker untuk notifikasi dan Telegram:

```bash
php artisan queue:work
```

## Pemeliharaan

```bash
php artisan app:prune-old-sensor-data
php artisan schedule:work
php artisan test
```
