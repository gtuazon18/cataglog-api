# Laravel Product Catalog API

A scalable RESTful API for managing a product catalog built with Laravel, featuring clean architecture, dependency injection, comprehensive testing, and modern PHP development practices.

## Features

- ✅ **Clean Architecture**: Repository pattern with service layer separation
- ✅ **Dependency Injection**: Proper IoC container usage for testability
- ✅ **Comprehensive Testing**: 18 unit and feature tests with 50+ assertions
- ✅ **RESTful API**: Full CRUD operations with proper HTTP status codes
- ✅ **Validation**: Built-in request validation with custom error handling
- ✅ **Database**: SQLite with migrations, seeders, and factories
- ✅ **Error Handling**: Structured error responses with proper logging
- ✅ **Security**: Mass assignment protection, SQL injection prevention
- ✅ **Performance**: Optimized queries with selective field loading

## Requirements

- PHP 8.1 or higher
- Composer
- SQLite extension (included with PHP)

## Installation

1. **Clone or download the project**
   ```bash
   git clone <repository-url>
   cd catalog-api-laravel
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Database setup**
   ```bash
   php artisan migrate
   php artisan db:seed --class=ProductSeeder
   ```

5. **Start the development server**
   ```bash
   php artisan serve
   ```

The API will be available at `http://localhost:8000`

## API Endpoints

### Base URL
```
http://localhost:8000/api
```

### 1. Get All Products
**GET** `/api/products`

Returns all products as a JSON array.

**Response:**
```json
[
    {
        "id": 1,
        "name": "Laptop Computer",
        "price": "999.99"
    },
    {
        "id": 2,
        "name": "Wireless Mouse",
        "price": "29.99"
    }
]
```

**Status Codes:**
- `200` - Success
- `500` - Internal server error

### 2. Create a New Product
**POST** `/api/products`

Creates a new product with the provided data.

**Request Body:**
```json
{
    "name": "New Product",
    "price": 49.99
}
```

**Response:**
```json
{
    "id": 6,
    "name": "New Product",
    "price": "49.99"
}
```

**Status Codes:**
- `201` - Product created successfully
- `400` - Validation error
- `500` - Internal server error

**Validation Rules:**
- `name`: Required, string, maximum 255 characters
- `price`: Required, numeric, minimum 0.01

### 3. Get a Specific Product
**GET** `/api/products/{id}`

Returns a specific product by ID.

**Response:**
```json
{
    "id": 1,
    "name": "Laptop Computer",
    "price": "999.99"
}
```

**Status Codes:**
- `200` - Success
- `404` - Product not found
- `500` - Internal server error

### 4. Update a Product
**PUT** `/api/products/{id}`

Updates an existing product.

**Request Body:**
```json
{
    "name": "Updated Product Name",
    "price": 59.99
}
```

**Response:**
```json
{
    "id": 1,
    "name": "Updated Product Name",
    "price": "59.99"
}
```

**Status Codes:**
- `200` - Product updated successfully
- `400` - Validation error
- `404` - Product not found
- `500` - Internal server error

### 5. Delete a Product
**DELETE** `/api/products/{id}`

Deletes a product by ID.

**Response:**
```json
{
    "message": "Product deleted successfully"
}
```

**Status Codes:**
- `200` - Product deleted successfully
- `404` - Product not found
- `500` - Internal server error

## Error Responses

All error responses follow this format:

```json
{
    "error": true,
    "message": "Error description",
    "details": "Additional error details (optional)"
}
```

## Example Usage

### Using cURL

**Get all products:**
```bash
curl -X GET http://localhost:8000/api/products
```

**Create a new product:**
```bash
curl -X POST http://localhost:8000/api/products \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"name": "New Product", "price": 29.99}'
```

**Get a specific product:**
```bash
curl -X GET http://localhost:8000/api/products/1
```

**Update a product:**
```bash
curl -X PUT http://localhost:8000/api/products/1 \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"name": "Updated Product", "price": 39.99}'
```

**Delete a product:**
```bash
curl -X DELETE http://localhost:8000/api/products/1
```

### Using JavaScript (Fetch API)

```javascript
// Get all products
fetch('http://localhost:8000/api/products')
  .then(response => response.json())
  .then(data => console.log(data));

// Create a new product
fetch('http://localhost:8000/api/products', {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json'
  },
  body: JSON.stringify({
    name: 'New Product',
    price: 29.99
  })
})
.then(response => response.json())
.then(data => console.log(data));
```

## Database Schema

The application uses SQLite with the following schema:

```sql
CREATE TABLE products (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);

CREATE INDEX idx_products_name ON products(name);
```

## Architecture

The application follows a clean, scalable architecture with proper separation of concerns:

```
Controller (API Layer)
    ↓ (depends on)
Service (Business Logic Layer)  
    ↓ (depends on)
Repository (Data Access Layer)
    ↓ (depends on)
Model (Database Layer)
```

### Key Components

- **Controllers**: Handle HTTP requests and responses
- **Services**: Contain business logic and validation
- **Repositories**: Abstract data access operations
- **Models**: Define database structure and relationships
- **Contracts**: Define interfaces for dependency injection

## Project Structure

```
cataglog-api/
├── app/
│   ├── Contracts/
│   │   └── ProductRepositoryInterface.php
│   ├── Http/Controllers/Api/
│   │   └── ProductController.php
│   ├── Models/
│   │   ├── Product.php
│   │   └── User.php
│   ├── Providers/
│   │   └── AppServiceProvider.php
│   ├── Repositories/
│   │   └── ProductRepository.php
│   └── Services/
│       └── ProductService.php
├── database/
│   ├── factories/
│   │   └── ProductFactory.php
│   ├── migrations/
│   │   └── 2025_09_24_010233_create_products_table.php
│   ├── seeders/
│   │   └── ProductSeeder.php
│   └── database.sqlite
├── routes/
│   └── api.php
├── tests/
│   ├── Feature/
│   │   └── ProductApiTest.php
│   ├── Unit/
│   │   └── ProductServiceTest.php
│   └── TestCase.php
├── .env
├── composer.json
└── README.md
```

## Laravel Features Used

- **Eloquent ORM**: For database operations with optimized queries
- **Migrations**: For database schema management
- **Seeders & Factories**: For sample data and testing
- **Validation**: Built-in request validation with custom rules
- **API Resources**: RESTful API endpoints with proper HTTP methods
- **Dependency Injection**: IoC container for service binding
- **Service Providers**: For registering services and bindings
- **Testing**: PHPUnit with feature and unit tests
- **Error Handling**: Comprehensive exception handling with structured responses

## Security Features

- **Mass Assignment Protection**: Using `$fillable` property
- **SQL Injection Protection**: Eloquent ORM uses prepared statements
- **Input Validation**: Laravel's built-in validation rules
- **CSRF Protection**: Built-in CSRF protection (disabled for API)
- **Error Handling**: Secure error responses without sensitive information

## Testing

The application includes comprehensive testing with 18 test cases covering all functionality:

### Running Tests

```bash
# Run all tests
php artisan test

# Run only feature tests
php artisan test --testsuite=Feature

# Run only unit tests
php artisan test --testsuite=Unit

# Run with coverage
php artisan test --coverage
```

### Test Coverage

- **Feature Tests (9 tests)**: Full API endpoint testing
  - CRUD operations (Create, Read, Update, Delete)
  - Validation error handling
  - HTTP status code verification
  - JSON response structure validation

- **Unit Tests (9 tests)**: Service and repository layer testing
  - Business logic validation
  - Data access operations
  - Exception handling
  - Dependency injection verification

### Manual Testing

You can also test the API manually using:

1. **cURL commands** (examples provided above)
2. **Postman or similar API testing tools**
3. **Browser** (for GET requests)

## Development Commands

```bash
# Start development server
php artisan serve

# Run migrations
php artisan migrate

# Seed database
php artisan db:seed --class=ProductSeeder

# Run tests
php artisan test

# Clear cache
php artisan cache:clear

# Generate application key
php artisan key:generate

# List all routes
php artisan route:list

# Create new factory
php artisan make:factory ProductFactory

# Create new test
php artisan make:test ProductTest
```

## Troubleshooting

**Database issues:**
- Ensure SQLite extension is enabled in PHP
- Check that the `database/` directory is writable
- Run `php artisan migrate:fresh` to reset database

**Server issues:**
- Ensure PHP 8.1+ is installed
- Check that all required PHP extensions are enabled
- Verify Composer dependencies are installed

**API issues:**
- Ensure you're using the correct base URL (`/api/products`)
- Check that Content-Type and Accept headers are set to `application/json`
- Verify the Laravel server is running on the correct port

## Architecture Benefits

This implementation provides several advantages through clean architecture and modern practices:

1. **Scalability**: Repository pattern allows easy database switching and caching
2. **Testability**: Dependency injection enables comprehensive unit testing
3. **Maintainability**: Clear separation of concerns and single responsibility
4. **Flexibility**: Interface-based design allows easy mocking and testing
5. **Performance**: Optimized queries with selective field loading
6. **Security**: Built-in protection against common vulnerabilities
7. **Code Quality**: Clean, comment-free code following Laravel conventions
8. **Extensibility**: Easy to add new features without breaking existing code

## Key Design Patterns

- **Repository Pattern**: Abstracts data access logic
- **Service Layer**: Encapsulates business logic
- **Dependency Injection**: Promotes loose coupling and testability
- **Interface Segregation**: Clean contracts for better maintainability
- **Single Responsibility**: Each class has one clear purpose

## License

This project is created for assessment purposes.