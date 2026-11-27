# FULL STACK DEVELOPER ASSESSMENT - TECHNICAL TEST KOPNUS

REST API sederhana untuk mengelola saldo member KOPNUS. API menyediakan fitur inquiry saldo, deposit, dan withdrawal untuk member yang berstatus aktif.

Setiap transaksi deposit dan withdrawal akan disimpan ke dalam transaction log.

## Tech Stack

- PHP 8.4
- Laravel 13
- PostgreSQL
- BCMath (Untuk melakukan penambahan, pengurangan, dan pengecekan balance member)

## Fitur

- Inquiry saldo member
- Deposit saldo
- Withdrawal saldo
- Validasi status member (aktif atau tidak aktif)
- Pencegahan saldo minus
- Pencatatan setiap transaksi
- Proteksi race condition menggunakan database transaction dan row-level locking

## Struktur Database

Aplikasi menggunakan tiga tabel utama:

### `members`

Untuk menyimpan informasi member dan status keaktifannya.

### `wallets`

Untuk menyimpan saldo member. Setiap member memiliki satu wallet.

### `transaction_logs`

Untuk menyimpan seluruh transaksi deposit dan withdrawal, termasuk:

- Tipe transaksi
- Nominal transaksi
- Saldo sebelum transaksi
- Saldo setelah transaksi
- Waktu transaksi

Relasi tabel:

```text
members 1 --- 1 wallets 1 --- N transaction_logs
```

## Instalasi

### 1. Install dependency

```bash
composer install
```

### 2. Buat file environment

```bash
cp .env.example .env
```

### 3. Generate application key

```bash
php artisan key:generate
```

### 4. Buat database PostgreSQL

### 5. Konfigurasi database

Sesuaikan konfigurasi database pada file `.env`:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=kopnus-test
DB_USERNAME=postgres
DB_PASSWORD=
```

Kosongkan `DB_PASSWORD` apabila PostgreSQL lokal tidak menggunakan password. Jika menggunakan password, sesuaikan dengan konfigurasi PostgreSQL masing-masing.

### 6. Jalankan migration dan seeder

```bash
php artisan migrate
php artisan db:seed
```

Seeder akan membuat empat member beserta wallet dan saldo awalnya.

### 7. Jalankan aplikasi

```bash
php artisan serve
```

Aplikasi dapat diakses melalui `http://localhost:8000`.

## Contoh data member yang dihasilkan dari Seeder

| Member Code | Nama           | Status   | Saldo Awal |
| ----------- | -------------- | -------- | ---------: |
| MBR000001   | Zhafari Irsyad | Active   |  100000.00 |
| MBR000002   | Irsyad Zhafari | Active   |  250000.00 |
| MBR000003   | John Doe       | Inactive |   50000.00 |
| MBR000004   | Jane Doe       | Inactive |  150000.00 |

Untuk melihat UUID member hasil seeder, jalankan:

```bash
php artisan tinker --execute 'dump(App\Models\Member::query()->get(["id", "member_code", "status"])->toArray());'
```

## API Documentation

Ganti `{memberId}` dengan UUID member yang diperoleh dari database.

---

## 1. Inquiry Balance

Mengambil informasi member dan saldo wallet.

### Endpoint

```http
GET /api/members/{memberId}/balance
```

### Contoh request

```bash
curl --request GET \
  "http://localhost:8000/api/members/{memberId}/balance" \
  --header "Accept: application/json"
```

### Response sukses

Status: `200 OK`

```json
{
    "success": true,
    "code": 200,
    "message": "Balance retrieved successfully.",
    "data": {
        "member": {
            "id": "019ac6d5-0000-7000-8000-000000000001",
            "code": "MBR000001",
            "name": "Zhafari Irsyad"
        },
        "balance": "100000.00"
    }
}
```

---

## 2. Deposit

Menambahkan saldo wallet member.

### Endpoint

```http
POST /api/members/{memberId}/deposit
```

### Request body

Field `amount` harus dikirim dalam bentuk string agar dapat diproses menggunakan BCMath. Nilainya harus lebih dari nol, maksimal 16 digit sebelum desimal, dan maksimal 2 digit setelah desimal.

```json
{
    "amount": "50000.00"
}
```

### Contoh request

```bash
curl --request POST \
  "http://localhost:8000/api/members/{memberId}/deposit" \
  --header "Accept: application/json" \
  --header "Content-Type: application/json" \
  --data '{
    "amount": "50000.00"
  }'
```

### Response sukses

Status: `200 OK`

```json
{
    "success": true,
    "code": 200,
    "message": "Deposit processed successfully.",
    "data": {
        "transaction_id": "019ac6d5-0000-7000-8000-000000000002",
        "type": "deposit",
        "amount": "50000.00",
        "balance_before": "100000.00",
        "balance_after": "150000.00",
        "created_at": "2026-11-27T10:00:00+00:00"
    }
}
```

---

## 3. Withdrawal

Mengurangi saldo wallet member.

Withdrawal hanya dapat dilakukan apabila saldo member mencukupi.

### Endpoint

```http
POST /api/members/{memberId}/withdraw
```

### Request body

```json
{
    "amount": "25000.00"
}
```

### Contoh request

```bash
curl --request POST \
  "http://localhost:8000/api/members/{memberId}/withdraw" \
  --header "Accept: application/json" \
  --header "Content-Type: application/json" \
  --data '{
    "amount": "25000.00"
  }'
```

### Response sukses

Status: `200 OK`

```json
{
    "success": true,
    "code": 200,
    "message": "Withdrawal processed successfully.",
    "data": {
        "transaction_id": "019ac6d5-0000-7000-8000-000000000003",
        "type": "withdraw",
        "amount": "25000.00",
        "balance_before": "150000.00",
        "balance_after": "125000.00",
        "created_at": "2026-11-27T10:05:00+00:00"
    }
}
```

## Error Responses

### Validasi request gagal

Status: `422 Unprocessable Entity`

```json
{
    "success": false,
    "code": 422,
    "message": "Validation failed.",
    "errors": {
        "amount": ["Amount is required."]
    }
}
```

### Saldo tidak mencukupi

Status: `422 Unprocessable Entity`

```json
{
    "success": false,
    "code": 422,
    "message": "Validation failed.",
    "errors": {
        "amount": ["Insufficient balance."]
    }
}
```

### Member tidak aktif

Status: `403 Forbidden`

```json
{
    "success": false,
    "code": 403,
    "message": "Member is not active.",
    "errors": []
}
```

### Member atau wallet tidak ditemukan

Status: `404 Not Found`

```json
{
    "success": false,
    "code": 404,
    "message": "Member or wallet not found.",
    "errors": []
}
```

## Penanganan Race Condition

Proses deposit dan withdrawal dijalankan di dalam database transaction.

Sebelum saldo diperbarui, data member dan wallet akan dikunci sementara menggunakan `lockForUpdate()`. Jika ada beberapa transaksi pada wallet yang sama dalam waktu bersamaan, transaksi tersebut akan diproses satu per satu. Hal ini mencegah saldo menjadi tidak sesuai.

Pembaruan saldo dan pembuatan transaction log dilakukan dalam satu database transaction. Jika salah satu proses gagal, seluruh perubahan akan dibatalkan secara otomatis.

## Arsitektur Aplikasi

Aplikasi memisahkan tanggung jawab ke dalam beberapa lapisan:

- **Controller** menangani HTTP request dan response.
- **Form Request** menangani validasi input transaksi.
- **Service** menangani aturan bisnis wallet.
- **Repository** menangani akses dan perubahan data.
- **Model** mendefinisikan data dan relasi antar tabel.
