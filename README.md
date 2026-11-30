# E-Commerce Website

### A Modern Online Shopping Platform Built with PHP & MySQL

<p align="center">
  A dynamic e-commerce web application designed to provide a complete online shopping experience, featuring product management, user authentication, shopping carts, and order processing.
</p>

---

## Overview

**E-Commerce Website** is a full-stack web application developed using native PHP and MySQL. It provides an online shopping environment where customers can browse products, manage their shopping carts, and place orders.

The project also includes an administration system for managing products, categories, customers, and orders.

It was developed to demonstrate practical skills in backend development, database management, server-side programming, and dynamic web application development.

## Features

### User Management

- User registration and login.
- Secure password hashing.
- Customer profile management.
- Role-based access (Admin and Client).

### Product Management

- Browse available products.
- Organize products by categories.
- View product details and prices.
- Manage product stock and availability.
- Product images.

### Shopping Cart

- Add products to the shopping cart.
- Update product quantities.
- Remove products from the cart.
- Calculate the cart total.

### Order Management

- Place customer orders.
- Store delivery information.
- Support Cash on Delivery and Card payment methods.
- Track order status:
  - Pending
  - Processing
  - Shipped
  - Delivered
  - Cancelled

### Administration

- Manage products.
- Manage categories.
- Manage users.
- Manage customer orders.
- Monitor stock availability.

## Technologies Used

| Technology   | Purpose                       |
| ------------ | ----------------------------- |
| PHP          | Backend development           |
| MySQL        | Database management           |
| PDO          | Secure database connectivity  |
| HTML5        | Web page structure            |
| CSS3         | Styling and layout            |
| JavaScript   | Client-side interactions      |
| Bootstrap    | Responsive interface          |
| XAMPP        | Local development environment |
| Git & GitHub | Version control               |

## Project Structure

```text
E-commerce_Website/
│
├── admin/
│
├── assets/
│   ├── css/
│   ├── js/
│   └── images/
│
├── config/
│   ├── config.php
│   └── config.example.php
│
├── database/
│   └── ecommerce.sql
│
├── includes/
│
├── uploads/
│
├── index.php
├── README.md
└── .gitignore
```

_Note: This is an illustrative structure. Actual folders and files may vary depending on the project implementation._

## Installation & Setup

Follow these steps to run the project locally.

### 1. Clone the Repository

```bash
git clone https://github.com/USERNAME/E-commerce_Website.git
```

### 2. Move the Project

Move the project folder into the XAMPP `htdocs` directory:

```text
C:/xampp/htdocs/E-commerce_Website
```

### 3. Start XAMPP

Start the following services:

- Apache
- MySQL

### 4. Create the Database

1. Open phpMyAdmin.
2. Create a database named `ecommerce_db`.
3. Import the SQL file:

```text
database/ecommerce.sql
```

### 5. Configure the Database Connection

Open:

```text
config/config.example.php
```

Configure the database credentials according to your local environment.

Create your local `config/config.php` using these settings:

```php
<?php

$host = "localhost";
$dbname = "ecommerce_db";
$username = "root";
$password = "";
```

Do not upload your private configuration file to GitHub.

### 6. Run the Application

Open your browser and visit:

```text
http://localhost/E-commerce_Website/
```

## Database Design

The application uses a relational MySQL database.

Main database tables:

| Table       | Description                         |
| ----------- | ----------------------------------- |
| users       | Customer and administrator accounts |
| categories  | Product categories                  |
| products    | Store products                      |
| cart        | Customer shopping carts             |
| cart_items  | Products inside shopping carts      |
| orders      | Customer orders                     |
| order_items | Products associated with orders     |

Database relationships are implemented using primary keys, foreign keys, and referential integrity constraints.

## Security

Security considerations implemented or intended for the application include:

- Password hashing using PHP `password_hash()`.
- Password verification using `password_verify()`.
- PDO prepared statements for database operations.
- Separation of database configuration from public source code.
- Role-based access control.

## Screenshots

Add screenshots of your application here to demonstrate its interface and main functionalities.

Suggested screenshots:

- Homepage
- Products page
- Product details
- Shopping cart
- Login and registration
- Admin dashboard
- Order management

Example:

```markdown
![Homepage](assets/screenshots/homepage.png)
```

## Future Improvements

Potential improvements for future versions:

- Online payment gateway integration.
- Advanced product search and filtering.
- Product reviews and ratings.
- Email notifications.
- Enhanced order tracking.
- Improved security and validation.

## Learning Objectives

This project demonstrates practical experience in:

- PHP backend development.
- MySQL database design and relationships.
- CRUD operations.
- Authentication and authorization.
- Session management.
- E-commerce business logic.
- Git and GitHub version control.

## Author

**Zakaria Outaazza**

Full Stack Web Development Student

- GitHub: https://github.com/outaazzazakaria
- LinkedIn: https://linkedin.com/in/zakaria-outaazza/

---

<p align="center">
  Developed with passion for Web Development.
</p>
