# Dokumentasi API

Berikut adalah dokumentasi untuk API yang tersedia.

## Autentikasi

### `POST /api/register`

Mendaftarkan pengguna baru.

**Contoh Request:**
```json
{
    "name": "John Doe",
    "email": "john.doe@example.com",
    "password": "password"
}
```

**Contoh Respon:**
```json
{
    "user": {
        "name": "John Doe",
        "email": "john.doe@example.com",
        "updated_at": "2025-11-08T18:00:00.000000Z",
        "created_at": "2025-11-08T18:00:00.000000Z",
        "id": 1
    },
    "token": "1|randomstring"
}
```

### `POST /api/login`

Login pengguna.

**Contoh Request:**
```json
{
    "email": "john.doe@example.com",
    "password": "password"
}
```

**Contoh Respon:**
```json
{
    "user": {
        "id": 1,
        "name": "John Doe",
        "email": "john.doe@example.com",
        "created_at": "2025-11-08T18:00:00.000000Z",
        "updated_at": "2025-11-08T18:00:00.000000Z"
    },
    "token": "2|randomstring"
}
```

### `GET /api/user`

Mengambil data pengguna yang sedang login.

**Contoh Respon:**
```json
{
    "id": 1,
    "name": "John Doe",
    "email": "john.doe@example.com",
    "created_at": "2025-11-08T18:00:00.000000Z",
    "updated_at": "2025-11-08T18:00:00.000000Z"
}
```

## Kategori

### `GET /api/categories`

Mengambil semua kategori.

**Contoh Respon:**
```json
[
    {
        "id": 1,
        "name": "Elektronik",
        "description": "Barang-barang elektronik",
        "created_at": "2025-11-08T12:00:00.000000Z",
        "updated_at": "2025-11-08T12:00:00.000000Z",
        "items": []
    }
]
```

### `POST /api/categories`

Membuat kategori baru.

**Contoh Request:**
```json
{
    "name": "Perabotan",
    "description": "Perabotan rumah tangga"
}
```

**Contoh Respon:**
```json
{
    "id": 2,
    "name": "Perabotan",
    "description": "Perabotan rumah tangga",
    "created_at": "2025-11-08T13:00:00.000000Z",
    "updated_at": "2025-11-08T13:00:00.000000Z"
}
```

### `GET /api/categories/{id}`

Mengambil kategori berdasarkan ID.

**Contoh Respon:**
```json
{
    "id": 1,
    "name": "Elektronik",
    "description": "Barang-barang elektronik",
    "created_at": "2025-11-08T12:00:00.000000Z",
    "updated_at": "2025-11-08T12:00:00.000000Z",
    "items": []
}
```

### `PUT /api/categories/{id}`

Memperbarui kategori.

**Contoh Request:**
```json
{
    "name": "Elektronik Kantor",
    "description": "Barang-barang elektronik untuk kantor"
}
```

**Contoh Respon:**
```json
{
    "id": 1,
    "name": "Elektronik Kantor",
    "description": "Barang-barang elektronik untuk kantor",
    "created_at": "2025-11-08T12:00:00.000000Z",
    "updated_at": "2025-11-08T14:00:00.000000Z"
}
```

### `DELETE /api/categories/{id}`

Menghapus kategori.

**Contoh Respon:**
```json
{
    "message": "Kategori berhasil dihapus."
}
```

## Item

### `GET /api/items`

Mengambil semua item.

**Contoh Respon:**
```json
[
    {
        "id": 1,
        "item_code": "RANDOMSTRING",
        "name": "Laptop",
        "serial_number": "SN12345",
        "purchase_date": "2025-11-01",
        "purchase_cost": "15000000.00",
        "purchase_from": "Toko Komputer",
        "notes": "Laptop untuk developer",
        "category_id": 1,
        "created_at": "2025-11-08T15:00:00.000000Z",
        "updated_at": "2025-11-08T15:00:00.000000Z",
        "category": {
            "id": 1,
            "name": "Elektronik Kantor",
            "description": "Barang-barang elektronik untuk kantor",
            "created_at": "2025-11-08T12:00:00.000000Z",
            "updated_at": "2025-11-08T14:00:00.000000Z"
        }
    }
]
```

### `POST /api/items`

Membuat item baru. `item_code` akan digenerate secara otomatis.

**Contoh Request:**
```json
{
    "name": "Meja",
    "serial_number": "SN67890",
    "purchase_date": "2025-11-02",
    "purchase_cost": "2000000.00",
    "purchase_from": "Toko Mebel",
    "notes": "Meja untuk ruang rapat",
    "category_id": 2
}
```

**Contoh Respon:**
```json
{
    "id": 2,
    "item_code": "RANDOMSTRING",
    "name": "Meja",
    "serial_number": "SN67890",
    "purchase_date": "2025-11-02",
    "purchase_cost": "2000000.00",
    "purchase_from": "Toko Mebel",
    "notes": "Meja untuk ruang rapat",
    "category_id": 2,
    "created_at": "2025-11-08T16:00:00.000000Z",
    "updated_at": "2025-11-08T16:00:00.000000Z"
}
```

### `GET /api/items/{id}`

Mengambil item berdasarkan ID.

**Contoh Respon:**
```json
{
    "id": 1,
    "item_code": "RANDOMSTRING",
    "name": "Laptop",
    "serial_number": "SN12345",
    "purchase_date": "2025-11-01",
    "purchase_cost": "15000000.00",
    "purchase_from": "Toko Komputer",
    "notes": "Laptop untuk developer",
    "category_id": 1,
    "created_at": "2025-11-08T15:00:00.000000Z",
    "updated_at": "2025-11-08T15:00:00.000000Z",
    "category": {
        "id": 1,
        "name": "Elektronik Kantor",
        "description": "Barang-barang elektronik untuk kantor",
        "created_at": "2025-11-08T12:00:00.000000Z",
        "updated_at": "2025-11-08T14:00:00.000000Z"
    }
}
```

### `PUT /api/items/{id}`

Memperbarui item.

**Contoh Request:**
```json
{
    "name": "Laptop Gaming",
    "notes": "Laptop untuk design"
}
```

**Contoh Respon:**
```json
{
    "id": 1,
    "item_code": "RANDOMSTRING",
    "name": "Laptop Gaming",
    "serial_number": "SN12345",
    "purchase_date": "2025-11-01",
    "purchase_cost": "15000000.00",
    "purchase_from": "Toko Komputer",
    "notes": "Laptop untuk design",
    "category_id": 1,
    "created_at": "2025-11-08T15:00:00.000000Z",
    "updated_at": "2025-11-08T17:00:00.000000Z"
}
```

### `DELETE /api/items/{id}`

Menghapus item.

**Contoh Respon:**
```json
null
```
Status code: 204 No Content
