# Laravel API Boilerplate

> Boilerplate Laravel sederhana untuk membangun REST API dengan best practice dan response JSON yang konsisten.

## 📋 Daftar Isi

-   [Fitur](#fitur)
-   [Struktur Project](#struktur-project)
-   [Instalasi](#instalasi)
-   [Format Response](#format-response)
-   [Endpoint API](#endpoint-api)
-   [Cara Penggunaan](#cara-penggunaan)
-   [Best Practices](#best-practices)

## ✨ Fitur

-   ✅ **Response JSON Konsisten** - Format response terpusat dan terstandarisasi
-   ✅ **Base Controller** - Controller dasar dengan trait ApiResponse
-   ✅ **Global Exception Handler** - Semua error otomatis return JSON (404, 405, 422, 500, dll)
-   ✅ **CRUD Example** - Contoh implementasi lengkap dengan berbagai skenario
-   ✅ **Pagination Support** - Built-in support untuk response dengan pagination
-   ✅ **Validation Handling** - Error validation otomatis dalam format JSON
-   ✅ **Health Check** - Endpoint untuk monitoring status API

## 📁 Struktur Project

```
app/
├── Http/
│   └── Controllers/
│       └── Api/
│           ├── BaseController.php      # Base controller dengan ApiResponse trait
│           └── ExampleController.php   # Contoh CRUD implementation
└── Traits/
    └── ApiResponse.php                 # Trait untuk standardisasi JSON response

routes/
├── api.php                             # API routes (prefix: /api)
└── web.php                             # Web routes

bootstrap/
└── app.php                             # Global exception handler configuration
```

## 🚀 Instalasi

### 1. Clone & Install Dependencies

```bash
git clone <repository-url>
cd boilerplate-api
composer install
```

### 2. Setup Environment

```bash
cp .env.example .env
php artisan key:generate
```

### 3. Konfigurasi Database

Edit file `.env` dan sesuaikan database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 4. Jalankan Migration (Opsional)

```bash
php artisan migrate
```

### 5. Jalankan Server

```bash
php artisan serve
```

API akan berjalan di `http://localhost:8000`

## 📝 Format Response

Semua response API mengikuti format standar:

### ✅ Success Response

```json
{
    "success": true,
    "message": "Success message",
    "data": {
        "id": 1,
        "name": "Example"
    }
}
```

### ❌ Error Response

```json
{
    "success": false,
    "message": "Error message",
    "errors": {
        "field": ["Error detail"]
    }
}
```

### 📄 Paginated Response

```json
{
  "success": true,
  "message": "Data retrieved successfully",
  "data": [...],
  "meta": {
    "current_page": 1,
    "last_page": 5,
    "per_page": 10,
    "total": 50,
    "from": 1,
    "to": 10
  }
}
```

## 🎯 Endpoint API

### Health Check

```http
GET /api/health
```

**Response:**

```json
{
    "success": true,
    "message": "API is running",
    "timestamp": "2025-11-13T10:00:00+00:00"
}
```

### Example CRUD Endpoints

| Method   | Endpoint             | Description      | Status Code |
| -------- | -------------------- | ---------------- | ----------- |
| `GET`    | `/api/examples`      | Ambil semua data | 200         |
| `POST`   | `/api/examples`      | Buat data baru   | 201         |
| `GET`    | `/api/examples/{id}` | Ambil data by ID | 200         |
| `PUT`    | `/api/examples/{id}` | Update data      | 200         |
| `DELETE` | `/api/examples/{id}` | Hapus data       | 200         |

### Additional Examples

| Method | Endpoint                             | Description           |
| ------ | ------------------------------------ | --------------------- |
| `GET`  | `/api/examples/paginated/list`       | Contoh pagination     |
| `GET`  | `/api/examples/error/example`        | Contoh error response |
| `GET`  | `/api/examples/unauthorized/example` | Contoh unauthorized   |

## 💡 Cara Penggunaan

### 1️⃣ Membuat Controller Baru

Buat controller yang extends `BaseController`:

```php
<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;

class ProductController extends BaseController
{
    public function index()
    {
        $products = Product::all();
        return $this->successResponse($products, 'Products retrieved successfully');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
        ]);

        $product = Product::create($validated);
        return $this->createdResponse($product, 'Product created successfully');
    }

    public function show($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return $this->notFoundResponse('Product not found');
        }

        return $this->successResponse($product);
    }
}
```

### 2️⃣ Method Response yang Tersedia

Semua method ini tersedia di controller yang extends `BaseController`:

#### Success Responses

```php
$this->successResponse($data, $message, $code);       // 200 OK
$this->createdResponse($data, $message);              // 201 Created
$this->paginatedResponse($paginatedData, $message);   // 200 with pagination
$this->noContentResponse();                           // 204 No Content
```

#### Error Responses

```php
$this->errorResponse($message, $code, $errors);       // Custom error
$this->notFoundResponse($message);                    // 404 Not Found
$this->validationErrorResponse($errors, $message);    // 422 Validation Error
$this->unauthorizedResponse($message);                // 401 Unauthorized
$this->forbiddenResponse($message);                   // 403 Forbidden
```

### 3️⃣ Menambahkan Routes

Edit `routes/api.php`:

```php
use App\Http\Controllers\Api\ProductController;

// Cara 1: Manual routes
Route::prefix('products')->group(function () {
    Route::get('/', [ProductController::class, 'index']);
    Route::post('/', [ProductController::class, 'store']);
    Route::get('/{id}', [ProductController::class, 'show']);
    Route::put('/{id}', [ProductController::class, 'update']);
    Route::delete('/{id}', [ProductController::class, 'destroy']);
});

// Cara 2: Menggunakan apiResource (lebih simple)
Route::apiResource('products', ProductController::class);
```

### 4️⃣ Contoh Request

#### Get All Data

```bash
curl http://localhost:8000/api/examples
```

**Response:**

```json
{
    "success": true,
    "message": "Data retrieved successfully",
    "data": [
        { "id": 1, "name": "Item 1", "description": "Description 1" },
        { "id": 2, "name": "Item 2", "description": "Description 2" }
    ]
}
```

#### Create New Data

```bash
curl -X POST http://localhost:8000/api/examples \
  -H "Content-Type: application/json" \
  -d '{"name": "New Item", "description": "Item description"}'
```

**Response:**

```json
{
    "success": true,
    "message": "Resource created successfully",
    "data": {
        "id": 4,
        "name": "New Item",
        "description": "Item description"
    }
}
```

#### Get Single Data

```bash
curl http://localhost:8000/api/examples/1
```

#### Update Data

```bash
curl -X PUT http://localhost:8000/api/examples/1 \
  -H "Content-Type: application/json" \
  -d '{"name": "Updated Item"}'
```

#### Delete Data

```bash
curl -X DELETE http://localhost:8000/api/examples/1
```

#### Paginated Request

```bash
curl "http://localhost:8000/api/examples/paginated/list?page=1&per_page=5"
```

### 5️⃣ Error Handling

**Semua error otomatis return JSON:**

#### 404 - Route Not Found

```bash
curl http://localhost:8000/not-exist
```

```json
{
    "success": false,
    "message": "Endpoint not found"
}
```

#### 405 - Method Not Allowed

```bash
curl -X POST http://localhost:8000/
```

```json
{
    "success": false,
    "message": "Method not allowed"
}
```

#### 422 - Validation Error

```bash
curl -X POST http://localhost:8000/api/examples \
  -H "Content-Type: application/json" \
  -d '{}'
```

```json
{
    "success": false,
    "message": "Validation failed",
    "errors": {
        "name": ["The name field is required."]
    }
}
```

## 🎨 Best Practices

### 1. Gunakan BaseController

Selalu extend `BaseController` untuk API endpoints agar mendapat akses ke semua method response.

### 2. Validasi Input

Gunakan validation di controller atau Form Request:

```php
$validated = $request->validate([
    'email' => 'required|email',
    'password' => 'required|min:8',
]);
```

### 3. HTTP Status Code yang Tepat

-   `200` - OK (GET, PUT successful)
-   `201` - Created (POST successful)
-   `204` - No Content (DELETE successful)
-   `400` - Bad Request
-   `401` - Unauthorized
-   `403` - Forbidden
-   `404` - Not Found
-   `422` - Validation Error
-   `500` - Server Error

### 4. Gunakan Resource Classes (Optional)

Untuk transformasi data kompleks:

```bash
php artisan make:resource ProductResource
```

```php
use App\Http\Resources\ProductResource;

return $this->successResponse(
    ProductResource::collection($products),
    'Products retrieved successfully'
);
```

### 5. Pisahkan Business Logic

Untuk logic kompleks, gunakan Service classes:

```php
// app/Services/ProductService.php
class ProductService
{
    public function createProduct(array $data)
    {
        // Business logic here
        return Product::create($data);
    }
}
```

## 🔐 Authentication (Opsional)

Untuk menambahkan authentication dengan Laravel Sanctum:

### Install Sanctum

```bash
composer require laravel/sanctum
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
php artisan migrate
```

### Gunakan Auth Middleware

```php
Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('products', ProductController::class);
});
```

### Get Authenticated User

```php
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return response()->json([
        'success' => true,
        'data' => $request->user(),
    ]);
});
```

## 📚 Resources

-   [Laravel Documentation](https://laravel.com/docs)
-   [RESTful API Best Practices](https://restfulapi.net/)
-   [HTTP Status Codes](https://httpstatuses.com/)
-   [Laravel Sanctum](https://laravel.com/docs/sanctum)

## 📄 License

Open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

---

**Happy Coding! 🚀**
