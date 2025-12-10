# 🛒 Laravel E-Commerce Store

A modern, mobile-first e-commerce application built with Laravel 12, featuring product catalog, shopping cart, and user authentication. The application integrates with [FakeStoreAPI](https://fakestoreapi.com/) to provide a complete shopping experience.

![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=flat&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=flat&logo=php&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-Ready-2496ED?style=flat&logo=docker&logoColor=white)

## 📸 Screenshots

### Login Page
![Login Page](screenshoot/Login.png)
Secure authentication interface for user login.

### Home / Product Catalog
![Home Page](screenshoot/Home.png)
Browse through a wide selection of products in a clean, grid-based layout.

### Product Search
![Searching](screenshoot/Searching.png)
Real-time product search functionality to quickly find what you're looking for.

### Product Detail
![Product Detail](screenshoot/Detail%20User.png)
Detailed product information including images, pricing, ratings, and descriptions.

### Shopping Cart
![Shopping Cart](screenshoot/Cart.png)
Manage your cart with a floating total summary and easy item removal.

## ✨ Features

## 📋 Prerequisites

Before you begin, ensure you have the following installed:

- [Docker](https://www.docker.com/get-started) and Docker Compose
- [Composer](https://getcomposer.org/) (optional, if not using Docker)
- [Node.js](https://nodejs.org/) and npm (for frontend assets)

## 🔧 Installation

### Using Docker (Recommended)

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd laravel-app
   ```

2. **Set up environment file**
   ```bash
   cp env.example .env
   ```

3. **Start Docker containers**
   ```bash
   ./vendor/bin/sail up -d
   ```

4. **Install dependencies**
   ```bash
   ./vendor/bin/sail composer install
   ./vendor/bin/sail npm install
   ```

5. **Generate application key**
   ```bash
   ./vendor/bin/sail artisan key:generate
   ```

6. **Build frontend assets**
   ```bash
   ./vendor/bin/sail npm run build
   ```

7. **Access the application**
   ```
   http://localhost:8000
   ```

### Manual Installation (Without Docker)

1. **Install PHP dependencies**
   ```bash
   composer install
   ```

2. **Install Node dependencies**
   ```bash
   npm install
   ```

3. **Configure environment**
   ```bash
   cp env.example .env
   php artisan key:generate
   ```

4. **Build assets**
   ```bash
   npm run build
   ```

5. **Start development server**
   ```bash
   php artisan serve
   ```

## 📁 Project Structure

```
laravel-app/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── AuthController.php      # Authentication logic
│   │       ├── StoreController.php      # Store & cart management
│   │       └── TodoController.php      # Example todo feature
│   └── Services/
│       └── ApiService.php              # FakeStoreAPI integration
├── resources/
│   ├── views/
│   │   ├── catalog/
│   │   │   ├── auth/
│   │   │   │   └── login.blade.php     # Login page
│   │   │   └── store/
│   │   │       ├── index.blade.php     # Product catalog
│   │   │       ├── detail.blade.php     # Product details
│   │   │       └── cart.blade.php      # Shopping cart
│   │   └── layouts/
│   │       └── app.blade.php           # Main layout
│   └── js/                              # Frontend JavaScript
├── routes/
│   └── web.php                          # Application routes
└── screenshoot/                         # Application screenshots
```

## 🎯 Usage

### Authentication

1. Navigate to the login page
2. Use FakeStoreAPI test credentials:
   - Username: `kevinryan`
   - Password: `kev02937@`
   - id: `3`
3. Upon successful login, you'll be redirected to the store

### Browsing Products

- View all products on the home page
- Use the search bar to filter products by name
- Click on any product to view detailed information

### Shopping Cart

- Click "Add to Cart" on any product (works via AJAX)
- View your cart by clicking the cart icon in the bottom navigation
- Remove items using the "Remove" button
- See the total amount in the floating summary above the navigation

## 🔌 API Integration

The application integrates with [FakeStoreAPI](https://fakestoreapi.com/) for:

- **Authentication**: User login and token management
- **Products**: Product listing and details
- **User Data**: User profile information

All API calls are handled through the `ApiService` class located in `app/Services/ApiService.php`.

## 🛠️ Development

### Running in Development Mode

```bash
# Using Docker
./vendor/bin/sail npm run dev

# Or manually
npm run dev
```

### Code Formatting

```bash
# Using Docker
./vendor/bin/sail pint

# Or manually
./vendor/bin/pint
```

### Running Tests

```bash
# Using Docker
./vendor/bin/sail artisan test

# Or manually
php artisan test
```

## 📝 Available Routes

- `GET /` - Redirects to login
- `GET /catalog/auth/login` - Login page
- `POST /catalog/auth/login` - Process login
- `GET /catalog/store` - Product catalog
- `GET /catalog/store/detail/{id}` - Product details
- `GET /catalog/store/cart` - Shopping cart
- `POST /catalog/store/cart/{id}` - Add to cart
- `DELETE /catalog/store/cart/{id}` - Remove from cart

## 🐛 Troubleshooting

### Docker Issues

If you encounter Docker-related problems:

```bash
# Stop containers
./vendor/bin/sail down

# Rebuild containers
./vendor/bin/sail build --no-cache

# Restart containers
./vendor/bin/sail up -d
```

### Permission Issues

```bash
# Fix storage permissions
chmod -R 775 storage bootstrap/cache
```

### Clear Cache

```bash
./vendor/bin/sail artisan cache:clear
./vendor/bin/sail artisan config:clear
./vendor/bin/sail artisan view:clear
```

## 🙏 Acknowledgments

- [Laravel](https://laravel.com/) - The PHP Framework
- [FakeStoreAPI](https://fakestoreapi.com/) - Free API for testing
- [Laravel Sail](https://laravel.com/docs/sail) - Docker development environment

---

**Built with ❤️ using Laravel**

