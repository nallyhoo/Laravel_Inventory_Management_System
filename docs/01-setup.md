# 01 - Setup & Installation

## 1. Prerequisites
To run this project, you need:
- **PHP 8.1+** (Verified: `php -v`)
- **Composer** (Verified: `composer -V`)
- **Node.js & NPM** (Verified: `npm -v`)
- **MySQL / MariaDB**

## 2. Project Initialization
We started by creating a new Laravel project:
```bash
composer create-project laravel/laravel inventory_system
```

### Key Configurations
#### Environment (`.env`)
The `.env` file holds sensitive config. We configured it for MySQL:
```ini
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inventory_system
DB_USERNAME=root
DB_PASSWORD='your_password' # BE CAREFUL with special characters like $
```
> **Teaching Point**: In PowerShell, if your password contains `$`, it might be interpreted as a variable. Use single quotes in the file, or handle escaping properly.

#### Database Creation
Since Laravel doesn't create the database automatically, we ran:
```sql
CREATE DATABASE inventory_system;
```

## 3. Dependencies
We installed **Laravel Breeze** for authentication scaffolding:
```bash
composer require laravel/breeze --dev
php artisan breeze:install blade
```
This provided us with login/register views, tailwind configuration, and authentication routes.

## 4. Building Assets
We use **Vite** to compile frontend assets (CSS/JS):
```bash
npm install
npm run build
```

## 5. Running the Application
```bash
php artisan serve
```
This starts a local development server at `http://127.0.0.1:8000`.
