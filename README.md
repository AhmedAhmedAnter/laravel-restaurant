# 🍽️ Laravel Restaurant Management System

A full-featured restaurant management system built with Laravel 11, featuring a public menu display and an admin dashboard for managing categories and meals with image uploads.

## ✨ Features

### Public Features
- 📋 Browse restaurant menu with all meals
- 🏷️ Filter meals by category
- 📱 Responsive Bootstrap design
- 🍕 View meal details, prices, and descriptions

### Admin Features (Authentication Required)
- 👤 User authentication (Login/Register)
- 📊 Admin dashboard
- 🗂️ Category management (CRUD)
- 🍔 Meal management with image upload (CRUD)
- ✅ Form validation
- 🎨 Beautiful Tailwind CSS styled admin panel

## 🛠️ Tech Stack

- **Backend**: Laravel 11
- **Authentication**: Laravel Breeze
- **Frontend**: 
  - Bootstrap 5 (Public pages)
  - Tailwind CSS 3 + Alpine.js (Admin panel)
- **Build Tool**: Vite 7
- **Database**: MySQL
- **Image Storage**: Laravel Storage

## 📋 Requirements

- PHP >= 8.2
- Composer
- Node.js >= 18 & npm
- MySQL >= 8.0
- Git

## 🚀 Installation

### 1. Clone the Repository

```bash
git clone https://github.com/YOUR_USERNAME/laravel-restaurant.git
cd laravel-restaurant
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Install Node Dependencies

```bash
npm install
```

### 4. Environment Setup

```bash
# Copy the example environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 5. Configure Database

Edit the `.env` file and set your database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=restaurant
DB_USERNAME=root
DB_PASSWORD=your_password
```

Create the database:

```bash
mysql -u root -p
CREATE DATABASE restaurant;
exit;
```

### 6. Run Migrations & Seeders

```bash
# Run migrations
php artisan migrate

# Seed database with sample data (6 categories, 12 meals)
php artisan db:seed
```

### 7. Create Storage Symlink

```bash
php artisan storage:link
```

### 8. Build Frontend Assets

```bash
# For production
npm run build

# OR for development (with hot reload)
npm run dev
```

### 9. Start the Development Server

```bash
php artisan serve
```

Visit: `http://127.0.0.1:8000`

## 👥 Default Users

After seeding, you can register a new account at `/register` or create one manually:

```bash
php artisan tinker
```

Then in tinker:

```php
$user = new App\Models\User();
$user->name = 'Admin';
$user->email = 'admin@restaurant.com';
$user->password = bcrypt('password');
$user->save();
```

## 📁 Project Structure

```
laravel-restaurant/
├── app/
│   ├── Http/Controllers/
│   │   ├── CategoryController.php   # Category CRUD
│   │   ├── MealController.php       # Meal CRUD with images
│   │   └── HomeController.php       # Public menu display
│   └── Models/
│       ├── Category.php
│       └── Meal.php
├── database/
│   ├── migrations/
│   └── seeders/
│       ├── CategorySeeder.php       # 6 categories
│       └── MealSeeder.php           # 12 sample meals
├── resources/
│   └── views/
│       ├── home.blade.php           # Public menu page
│       ├── Category/                # Category management views
│       └── Meals/                   # Meal management views
└── routes/
    └── web.php
```

## 🎯 Usage

### Public Access

1. **View Menu**: Visit `http://127.0.0.1:8000`
2. **Filter by Category**: Click on category buttons
3. **View All Meals**: Click "Show All" button

### Admin Access

1. **Register**: Go to `/register` to create an account
2. **Login**: Go to `/login` 
3. **Dashboard**: Access at `/dashboard` (after login)
4. **Manage Categories**: Navigate to `/categories`
   - Create, edit, and delete categories
   - Categories with meals cannot be deleted
5. **Manage Meals**: Navigate to `/meals`
   - Create meals with image upload
   - Edit meal details and images
   - Delete meals

## 📸 Sample Data

The application comes with seeded data:

**Categories:**
- 🍕 Pizza
- 🍔 Burgers
- 🍝 Pasta
- 🥗 Salads
- 🍰 Desserts
- 🥤 Drinks

**Meals:** 2 meals per category (12 total) with names, descriptions, and prices.

## 🔧 Development

### Run with Hot Reload

```bash
# Terminal 1: Start Laravel server
php artisan serve

# Terminal 2: Start Vite dev server (for admin panel styling)
npm run dev
```

### Build for Production

```bash
npm run build
```

### Clear Cache

```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

## 🐛 Troubleshooting

### CSS not loading on auth pages

```bash
# Remove hot file and rebuild assets
rm -f public/hot
npm run build
```

### Permission errors on storage

```bash
chmod -R 775 storage bootstrap/cache
```

### Vite build permission error

```bash
chmod +x node_modules/.bin/vite
npm run build
```

## 📝 Routes

| Method | URI | Name | Description |
|--------|-----|------|-------------|
| GET | / | home | Public menu page |
| GET | /category/{id} | category.filter | Filter meals by category |
| GET | /login | login | Login page |
| GET | /register | register | Register page |
| GET | /dashboard | dashboard | Admin dashboard |
| Resource | /categories | categories.* | Category CRUD |
| Resource | /meals | meals.* | Meal CRUD |

## 🤝 Contributing

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## 👨‍💻 Author

**Engineer Ahmed Anter**

## 🙏 Acknowledgments

- Laravel Framework
- Laravel Breeze
- Bootstrap
- Tailwind CSS
- Alpine.js

---

Made with ❤️ using Laravel
