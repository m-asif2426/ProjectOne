# Riyyan Collection (ProjectOne) 🛍️

A complete Custom E-Commerce web application built with **Laravel**. It features a fully custom-built Admin Panel, Role-based Authentication, Shopping Cart, and robust Order Management system.

## 🚀 Features

### Frontend (User Facing)
- **User Authentication:** Secure Login and Registration for customers.
- **Dynamic Shop:** Browse products by categories (Men, Women, Kids).
- **Shopping Cart:** Add, remove, and update quantities of items in the cart.
- **Checkout System:** Secure checkout process saving orders to the database.
- **Wishlist:** Save products for later.
- **Order History:** Users can view their past orders and current status.
- **Responsive Design:** Beautiful, mobile-friendly UI using Bootstrap.

### Backend (Admin Panel)
- **Custom Admin Architecture:** Built entirely from scratch without relying on third-party packages like Filament.
- **Role-Based Access Control (RBAC):** Distinct roles for `Super Admin`, `Admin`, and `Customer`.
- **Dedicated Admin Registration:** Admins can securely register with extended details like Profile Image and CNIC.
- **Product Management:** Full CRUD operations for managing products, prices, and stock.
- **Category Management:** Create and organize categories and sub-categories.
- **Order Management:** View incoming orders and update their fulfillment status.

## 🛠️ Tech Stack

- **Framework:** Laravel 11.x / 10.x
- **Frontend:** Blade Templating, HTML5, CSS3, Bootstrap 5
- **Database:** MySQL
- **Architecture:** MVC (Model-View-Controller)

## ⚙️ Installation & Setup

Follow these instructions to run the project on your local machine:

1. **Clone the repository:**
   ```bash
   git clone https://github.com/m-asif2426/ProjectOne.git
   cd ProjectOne
   ```

2. **Install Composer Dependencies:**
   ```bash
   composer install
   ```

3. **Environment Setup:**
   Copy the example `.env` file and configure your database settings.
   ```bash
   cp .env.example .env
   ```
   *Update your `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in the `.env` file.*

4. **Generate Application Key:**
   ```bash
   php artisan key:generate
   ```

5. **Run Migrations:**
   ```bash
   php artisan migrate
   ```

6. **Link Storage (For Images):**
   ```bash
   php artisan storage:link
   ```

7. **Run the Application:**
   ```bash
   php artisan serve
   ```
   *Visit `http://localhost:8000` in your browser.*

## 🔒 Default Roles
* **Customer:** Default role upon standard registration.
* **Admin:** Has access to the Admin Dashboard to manage store operations.
* **Super Admin:** Full access including system-level configurations.

## 📝 License
This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
