# School Management System

A comprehensive Laravel-based web application for managing school operations, including events, pages, stories, and student applications.

## Table of Contents

- [Features](#features)
- [Tech Stack](#tech-stack)
- [Requirements](#requirements)
- [Installation](#installation)
- [Configuration](#configuration)
- [Usage](#usage)
- [Project Structure](#project-structure)
- [Contributing](#contributing)
- [License](#license)

## Features

- **Content Management**: Manage pages, menus, and sub-menus dynamically
- **Event Management**: Create and manage school events
- **Story Management**: Publish and manage school stories/news
- **Student Applications**: Handle student application submissions
- **Role-Based Access Control**: Secure admin panel with permission management
- **SEO Optimization**: Built-in SEO meta tags management
- **Responsive Design**: Modern, mobile-friendly frontend
- **File Management**: Upload and manage documents, images, and media

## Tech Stack

- **Backend**: Laravel 12
- **PHP**: 8.2+
- **Frontend**: Blade Templates, Tailwind CSS 4.0
- **Build Tool**: Vite 6.2
- **Database**: MySQL/PostgreSQL (configurable)
- **Authentication**: Laravel Authentication
- **Permissions**: Spatie Laravel Permission

## Requirements

- PHP >= 8.2
- Composer
- Node.js >= 18.x and npm
- MySQL/PostgreSQL or SQLite
- Web server (Apache/Nginx) or PHP built-in server

## Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd <project-directory>
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node dependencies**
   ```bash
   npm install
   ```

4. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Configure database**
   - Update `.env` file with your database credentials:
     ```env
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=your_database_name
     DB_USERNAME=your_username
     DB_PASSWORD=your_password
     ```

6. **Run migrations**
   ```bash
   php artisan migrate
   ```

7. **Seed database (optional)**
   ```bash
   php artisan db:seed
   ```

8. **Create storage link**
   ```bash
   php artisan storage:link
   ```

## Configuration

### Environment Variables

Key environment variables to configure in `.env`:

- `APP_NAME`: Application name
- `APP_ENV`: Environment (local, production)
- `APP_DEBUG`: Debug mode (true/false)
- `APP_URL`: Application URL
- Database configuration
- Mail configuration (if using email features)

### Permissions

Ensure storage and cache directories are writable:

```bash
chmod -R 775 storage bootstrap/cache
```

## Usage

### Development Server

Run the development server with hot reload:

```bash
composer run dev
```

Or run separately:

```bash
# Terminal 1: Laravel server
php artisan serve

# Terminal 2: Vite dev server
npm run dev
```

### Production Build

Build assets for production:

```bash
npm run build
```

### Running Tests

```bash
composer test
# or
php artisan test
```

## Project Structure

```
├── app/
│   ├── Http/
│   │   ├── Controllers/     # Application controllers
│   │   └── Middleware/      # Custom middleware
│   ├── Models/              # Eloquent models
│   └── Providers/           # Service providers
├── config/                  # Configuration files
├── database/
│   ├── migrations/          # Database migrations
│   └── seeders/             # Database seeders
├── public/                  # Public assets and entry point
├── resources/
│   ├── views/               # Blade templates
│   │   ├── admin/           # Admin panel views
│   │   └── frontend/        # Frontend views
│   ├── css/                 # Stylesheets
│   └── js/                  # JavaScript files
├── routes/                  # Route definitions
└── storage/                 # Storage for uploads, logs, etc.
```

## Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Author

Developed with Laravel

---

**Note**: This is a private/proprietary project. Please ensure proper authorization before use or distribution.

