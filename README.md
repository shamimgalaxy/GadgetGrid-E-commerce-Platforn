<div align="center">

# 🛒 GadgetGrid

### Gadget E-commerce Platform

A full-featured Laravel web application for browsing, comparing and buying gadgets and electronics online, with a dedicated administrator panel for managing the store.

![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.3+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-646CFF?style=for-the-badge&logo=vite&logoColor=white)
![Pest](https://img.shields.io/badge/Tested_with-Pest-F28D1A?style=for-the-badge)

**Course:** CSE 346.2 &nbsp;|&nbsp; **University:** Southeast University &nbsp;|&nbsp; **Group:** 2 &nbsp;|&nbsp; **Instructor:** Askek Seum

</div>

---

## 📑 Table of Contents

1. [Overview](#-overview)
2. [Problem Statement](#-problem-statement)
3. [Objectives](#-objectives)
4. [Key Features](#-key-features)
5. [Tech Stack](#-tech-stack)
6. [System Architecture](#-system-architecture)
7. [Database Design](#-database-design)
8. [Getting Started](#-getting-started)
9. [Project Structure](#-project-structure)
10. [Testing and Code Quality](#-testing-and-code-quality)
11. [Screenshots](#-screenshots)
12. [Security](#-security)
13. [Future Enhancements](#-future-enhancements)
14. [Team](#-team)

---

## 🌟 Overview

**GadgetGrid** is a gadget-focused online store built on Laravel 13. Customers can explore a product catalog organized by categories and brands, view detailed product pages with variants and specifications, read and write reviews, manage a shopping cart and place orders. Store administrators get a separate panel to manage the catalog and orders.

## ❗ Problem Statement

Buying gadgets from small local shops is often slow and unorganized. Customers have no easy way to compare products, check availability or track their orders, while shop owners depend on manual records for stock and sales. GadgetGrid replaces this with a single, structured online platform.

## 🎯 Objectives

- Give customers a fast, clean way to browse gadgets by category and brand.
- Present complete product information, including variants, specifications and customer reviews.
- Let customers add items to a cart, check out and track their orders.
- Give administrators one panel to manage products, categories, stock and orders.
- Build everything on secure authentication, validation and a responsive interface.

## ✨ Key Features

### 🧑‍💻 Customer Side

| Feature | Description |
|---|---|
| **Product catalog** | Browse gadgets by category and brand |
| **Product details** | Images, description, price, variants and specifications |
| **Customer reviews** | Read and submit reviews on products |
| **Shopping cart** | Add, update and remove items |
| **Checkout and orders** | Place orders online and view order history |
| **Accounts** | Registration, login and profile management |

### 🛠️ Administrator Side

| Feature | Description |
|---|---|
| **Product management** | Create, update and delete products, variants and specifications |
| **Category and brand management** | Organize the catalog |
| **Stock tracking** | Keep inventory up to date |
| **Order management** | Review and process customer orders |

### ⚙️ System

- Responsive layout for desktop, tablet and mobile
- Server-side validation on all forms
- CSRF protection and secure session handling
- Automated tests with Pest

## 🧰 Tech Stack

| Layer | Technology |
|---|---|
| **Backend** | Laravel 13, PHP 8.3+ |
| **Database** | MySQL, Eloquent ORM |
| **Frontend** | Blade templates, Tailwind CSS, Alpine.js, JavaScript |
| **Authentication** | Laravel Breeze |
| **Build tool** | Vite |
| **Testing** | Pest |
| **Code style** | Laravel Pint |
| **Dependency management** | Composer, NPM |
| **Local environment** | XAMPP (Apache, MySQL, PHP) |
| **Version control** | Git and GitHub |

## 🏗️ System Architecture

GadgetGrid follows the **MVC (Model-View-Controller)** pattern.

```mermaid
flowchart LR
    A[Browser] --> B[Routes<br/>web.php]
    B --> C[Middleware<br/>auth, CSRF]
    C --> D[Controllers]
    D --> E[Eloquent Models]
    E --> F[(MySQL)]
    D --> G[Blade Views]
    G --> A
```

- **Routes** (`routes/web.php`, `routes/auth.php`) map URLs to controllers.
- **Controllers** handle requests, validation and business logic.
- **Models** use Eloquent ORM to read and write the database.
- **Views** are server-rendered Blade templates.

## 🗄️ Database Design

Simplified entity relationships:

```mermaid
erDiagram
    USERS ||--o{ ORDERS : places
    USERS ||--o{ REVIEWS : writes
    CATEGORIES ||--o{ PRODUCTS : contains
    BRANDS ||--o{ PRODUCTS : makes
    PRODUCTS ||--o{ REVIEWS : receives
    PRODUCTS ||--o{ ORDER_ITEMS : "appears in"
    ORDERS ||--o{ ORDER_ITEMS : includes
```

## 🚀 Getting Started

### Prerequisites

- PHP **8.3** or higher
- Composer
- Node.js and NPM
- MySQL (XAMPP recommended on Windows)

### Installation

**1. Clone the repository**

```bash
git clone https://github.com/shamimgalaxy/GadgetGrid-E-commerce-Platforn.git
cd GadgetGrid-E-commerce-Platforn
```

**2. Create the database**

Open phpMyAdmin and create an empty database named `gadgetgrid`.

**3. Run the one-step setup**

```bash
composer setup
```

This installs the PHP and NPM dependencies, creates `.env`, generates the app key, runs the migrations and builds the frontend assets.

> **Manual setup (alternative):**
> ```bash
> composer install
> npm install
> copy .env.example .env
> php artisan key:generate
> ```
> Then configure the database in `.env` and run `php artisan migrate` and `npm run build`.

**4. Configure the database in `.env`**

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gadgetgrid
DB_USERNAME=root
DB_PASSWORD=
```

Run `php artisan migrate` again if you changed these values after setup.

**5. Start the application**

```bash
composer dev
```

This starts the Laravel server, queue listener and Vite together. Open **http://127.0.0.1:8000** in your browser.

To run only the server: `php artisan serve`

## 📁 Project Structure

```
GadgetGrid-E-commerce-Platforn\
├── app\
│   ├── Http\Controllers\     Request handling (storefront, cart, reviews, profile)
│   └── Models\               Eloquent models (Product, Brand, Review, ...)
├── database\
│   ├── migrations\           Database schema
│   └── seeders\              Sample data
├── resources\
│   ├── views\                Blade templates (website, auth, dashboard)
│   ├── css\                  Stylesheets
│   └── js\                   Frontend scripts
├── routes\
│   ├── web.php               Web routes
│   └── auth.php              Authentication routes
├── tests\                    Pest tests
├── docs\screenshots\         README screenshots
└── public\                   Public assets
```

## ✅ Testing and Code Quality

Run the test suite:

```bash
composer test
```

Check and fix code style with Laravel Pint:

```bash
vendor\bin\pint
```

## 📸 Screenshots

| Home | Category | Product Detail |
|---|---|---|
| ![Home](docs/screenshots/home.png) | ![Category](docs/screenshots/category.png) | ![Detail](docs/screenshots/detail.png) |

## 🔒 Security

- Password hashing and session-based authentication through Laravel Breeze
- CSRF tokens on every form
- Server-side validation of all user input
- Eloquent ORM prevents SQL injection through parameter binding
- Blade output escaping protects against XSS

## 🔭 Future Enhancements

- Online payment gateway integration (bKash, Nagad, cards)
- Product search, filters and sorting
- Product comparison and wishlist
- Email notifications and live order tracking
- Sales reports and analytics for administrators
- Deployment to a cloud hosting platform

## 👥 Team

**Group 2**, Department of CSE, Southeast University

| Name | Student ID |
|---|---|
| Shamim Ahmed | 2023100011001 |
| Apurba Karmaker | 2024000010114 |
| Hasan Mahmud | 2024000010078 |
| Md Rihat | 2024000010075 |
| Md Ishrak Ahmed | 2024100010002 |

---

<div align="center">

Developed as a course project for **CSE 346.2**, Southeast University.

</div>
