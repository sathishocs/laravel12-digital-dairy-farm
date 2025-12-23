# 🥛 Milk Farm Diary – Backend System

A modern **Milk Farm Diary Backend Application** built with **Laravel 12** and **Filament 4**.  
This system is designed to digitally manage dairy farm operations including animals, milk production, expenses, income, suppliers, customers, and human resources through a secure and powerful admin panel.

---

## 📌 Project Overview

The Milk Farm Diary backend provides a centralized management system for dairy farms.  
It focuses on daily operational tracking, financial reporting, and role-based access control using Filament’s modern admin UI.

---

## 🚀 Tech Stack

| Layer | Technology |
|-----|-----------|
| Backend Framework | Laravel 12 |
| Admin Panel | Filament 4 |
| PHP Version | PHP 8.2+ |
| Database | MySQL / PostgreSQL |
| Authentication | Laravel Auth |
| Authorization | Filament Shield |
| Testing | Pest PHP |
| Code Quality | Laravel Pint |

---

## 📦 Composer Dependencies

### Production Dependencies
- laravel/framework ^12.0
- filament/filament ^4.0
- bezhansalleh/filament-shield ^4.0
- alperenersoy/filament-export ^4.0
- stechstudio/filament-impersonate ^4.0
- njxqlus/filament-progressbar ^2.0

### Development Dependencies
- barryvdh/laravel-debugbar
- pestphp/pest
- laravel/pint
- laravel/sail
- laravel/pwa

---

## ✨ Core Features

- Modern Filament 4 dashboard
- Role & permission management (RBAC)
- Animal and milk tracking
- Expense and income management
- Profit & Loss reporting
- Feed stock and feed expenses
- Employee & salary management
- Export data (Excel / CSV)
- Admin impersonation
- PWA support (optional)

---

## 🧩 Application Modules

### Dashboard
- Daily milk statistics
- Sales & expenses overview

### Reports
- Profit & Loss Report

### Users
- Users
- Roles & Permissions

### Customers
- Milk sales
- Due tracking

### Suppliers
- Feed & purchase records

### Units
- Measurement units

### Animals
- Categories
- List
- Vaccinations
- Feed Mix
- Weights

### Feed
- Feed Categories
- Feeds
- Add New Feed
- Feed Expenses

### Milk
- Milk collection
- Milk sales

### Expense Categories
- Add Expense

### Income Categories
- Income

### Human Resources
- Employees
- Salaries

---

## ⚙️ Installation

```bash
git clone <repository-url>
cd milk-farm-diary
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan make:filament-user
php artisan serve
```

Admin Panel: http://localhost:8000/admin

---

## 🧪 Testing

```bash
php artisan test
```

---

## 📄 License

Private / Proprietary