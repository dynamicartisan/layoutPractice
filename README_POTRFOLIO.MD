📖 README.md
# Personal Portfolio + POS System (Laravel Project)

This project is a Laravel-based application that combines:

- ✅ A **personal portfolio website** (Home, Resume, Projects, Contact)
- ✅ A **Contact Form** (submits to DB, shows confirmation page)
- ✅ A **POS system database schema** (Users, Products, Categories, Customers, Invoices)

---

## 🚀 Features

### 🌐 Frontend (Portfolio)
- Home page with About Me section
- Resume page with experience, education, and skills
- Projects page with project showcase
- Contact page with working form:
  - Validates input
  - Saves submission into database (`contacts` table)
  - Redirects to a Thank You page with confirmation message

### 🛒 Backend (POS System)
- Users management
- Categories
- Products
- Customers
- Invoices & Invoice Products
- Relationships handled with Laravel migrations and Eloquent models

---

## 🛠️ Tech Stack
- **Framework**: [Laravel 12.x](https://laravel.com/)
- **Frontend**: Blade templates + Bootstrap 5 + StartBootstrap theme
- **Database**: MySQL / MariaDB
- **Authentication**: Laravel Breeze / Auth scaffolding (optional)
- **Mailing (optional)**: Laravel Mail for contact form notifications

---

## 📂 Project Structure



├── app/
│ ├── Http/Controllers/ContactController.php
│ ├── Models/Contact.php
│
├── database/
│ ├── migrations/
│ │ ├── create_users_table.php
│ │ ├── create_categories_table.php
│ │ ├── create_customers_table.php
│ │ ├── create_products_table.php
│ │ ├── create_invoices_table.php
│ │ ├── create_invoice_products_table.php
│ │ └── create_contacts_table.php
│
├── resources/views/
│ ├── layouts/
│ │ └── app.blade.php
│ ├── partials/
│ │ ├── header.blade.php
│ │ └── footer.blade.php
│ ├── index.blade.php
│ ├── resume.blade.php
│ ├── projects.blade.php
│ ├── contact.blade.php
│ └── contact-thanks.blade.php
│
├── routes/web.php
└── README_PORTFOLIO.md


---

## ⚙️ Installation

1. **Clone repo**
   ```bash
   git clone https://github.com/yourusername/laravel-portfolio-pos.git
   cd laravel-portfolio-pos


Install dependencies

composer install
npm install && npm run dev


Setup .env

cp .env.example .env
php artisan key:generate


Configure database settings in .env.

Migrate database

php artisan migrate


Run server

php artisan serve

✉️ Contact Form

Accessible at /contact

Submits with:

name

email

phone

message

Saved into contacts table

Redirects to /contact/thanks after submission

📌 Roadmap

 Add authentication (Laravel Breeze)

 Admin panel for viewing contacts and POS data

 Email notifications for new contact submissions

 REST API for POS data

📜 License

This project is open-source under the MIT License.
