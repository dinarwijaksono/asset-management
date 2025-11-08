# Asset Management API

Ini adalah API untuk aplikasi manajemen aset.

## Tentang Proyek

Proyek ini adalah RESTful API yang dibangun dengan Laravel untuk mengelola aset. Ini menyediakan endpoint untuk mengelola item dan kategori.

## Memulai

Untuk memulai dan menjalankan salinan lokal, ikuti langkah-langkah sederhana ini.

### Prasyarat

Pastikan Anda telah menginstal perangkat lunak berikut:
* PHP >= 8.2
* Composer
* Node.js
* NPM

### Instalasi

1.  Kloning repositori
    ```sh
    git clone https://github.com/your_username/asset-management.git
    ```
2.  Instal dependensi PHP
    ```sh
    composer install
    ```
3.  Instal dependensi NPM
    ```sh
    npm install
    ```
4.  Salin file `.env.example` ke `.env`
    ```sh
    cp .env.example .env
    ```
5.  Hasilkan kunci aplikasi
    ```sh
    php artisan key:generate
    ```
6.  Jalankan migrasi
    ```sh
    php artisan migrate
    ```
7.  (Opsional) Jalankan seeder untuk membuat data dummy
    ```sh
    php artisan db:seed
    ```
8.  Jalankan server pengembangan
    ```sh
    php artisan serve
    ```

## Endpoint API

Lihat [Dokumentasi API](./docs/api.md) untuk detail lengkap tentang endpoint.

### Autentikasi
* `POST /api/register`
* `POST /api/login`
* `GET /api/user`

### Kategori
* `GET /api/categories`
* `POST /api/categories`
* `GET /api/categories/{id}`
* `PUT /api/categories/{id}`
* `DELETE /api/categories/{id}`

### Item
* `GET /api/items`
* `POST /api/items`
* `GET /api/items/{id}`
* `PUT /api/items/{id}`
* `DELETE /api/items/{id}`

## Lisensi

Didistribusikan di bawah Lisensi MIT. Lihat `LICENSE` untuk informasi lebih lanjut.
