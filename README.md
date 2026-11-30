# 🛒 E-Commerce Website

### Full-Stack Online Shopping Platform

<p align="center">
  A dynamic and responsive e-commerce web application built with PHP, MySQL, and modern web technologies.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-8+-777BB4?style=for-the-badge&logo=php&logoColor=white" />
  <img src="https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white" />
  <img src="https://img.shields.io/badge/HTML5-Markup-E34F26?style=for-the-badge&logo=html5&logoColor=white" />
  <img src="https://img.shields.io/badge/CSS3-Styling-1572B6?style=for-the-badge&logo=css3&logoColor=white" />
  <img src="https://img.shields.io/badge/JavaScript-ES6+-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black" />
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Status-In%20Development-orange?style=flat-square" />
  <img src="https://img.shields.io/badge/License-MIT-green?style=flat-square" />
</p>

---

## 📌 Overview

**E-Commerce Website** is a full-stack online shopping platform developed to provide a structured and convenient shopping experience.

The application allows customers to explore products, manage their shopping carts, and place orders, while administrators can manage the store's products, categories, customers, and orders.

The project focuses on practical backend development, relational database design, authentication, and dynamic web application architecture using native PHP.

## ✨ Key Features

<table>
<tr>
<td width="50%">

### 👤 User Management

- User registration and authentication
- Secure password hashing
- Customer profile management
- Admin and Client roles

</td>
<td width="50%">

### 🛍️ Product Management

- Product catalog
- Product categories
- Product details
- Stock management
- Product images

</td>
</tr>
<tr>
<td width="50%">

### 🛒 Shopping Cart

- Add products to cart
- Update quantities
- Remove products
- Automatic total calculation

</td>
<td width="50%">

### 📦 Order Management

- Order placement
- Delivery information
- Payment method selection
- Order status tracking

</td>
</tr>
</table>

## 🧰 Tech Stack

| Category        | Technologies            |
| :-------------- | :---------------------- |
| Backend         | PHP                     |
| Database        | MySQL                   |
| Database Access | PDO                     |
| Frontend        | HTML5, CSS3, JavaScript |
| UI Framework    | Bootstrap               |
| Local Server    | XAMPP                   |
| Version Control | Git, GitHub             |

## 🗂️ Project Architecture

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

## 🗄️ Database Structure

The application uses a relational MySQL database named `ecommerce_db`.

| Table         | Responsibility                |
| :------------ | :---------------------------- |
| `users`       | User accounts and roles       |
| `categories`  | Product categories            |
| `products`    | Product information and stock |
| `cart`        | Shopping cart records         |
| `cart_items`  | Cart product details          |
| `orders`      | Customer orders               |
| `order_items` | Products included in orders   |

**Database Features:**

- Primary and foreign key constraints
- Relational data integrity
- Unique constraints
- Automatic timestamps
- InnoDB storage engine

## ⚙️ Getting Started

### Prerequisites

Make sure you have installed:

- [XAMPP](https://www.apachefriends.org/)
- PHP
- MySQL / MariaDB
- A modern web browser
- Git

### Installation

**1. Clone the repository**

```bash
git clone https://github.com/outaazzazakaria/E-commerce_Website.git
```

**2. Move the project**

Place the cloned folder inside:

```text
C:\xampp\htdocs\
```

**3. Start the local server**

Open XAMPP Control Panel and start:

- Apache
- MySQL

**4. Import the database**

1. Open `http://localhost/phpmyadmin`.
2. Create a database named `ecommerce_db`.
3. Select the database.
4. Import `database/ecommerce.sql`.

**5. Configure the application**

Create your local configuration file:

```text
config/config.php
```

Use the following configuration as a starting point:

```php
<?php

$host = "localhost";
$dbname = "ecommerce_db";
$username = "root";
$password = "";
```

Adjust the credentials according to your local MySQL configuration.

**6. Launch the application**

Open your browser:

```text
http://localhost/E-commerce_Website/
```

## 🔐 Security Considerations

The project uses or is designed to use the following security practices:

- Password hashing with `password_hash()`.
- Password verification with `password_verify()`.
- PDO prepared statements.
- Separation of database credentials.
- Role-based access restrictions.
- Server-side input validation.

## 🖼️ Application Preview

Screenshots of the application will be added here.

|        Homepage         |        Products         |
| :---------------------: | :---------------------: |
| Add homepage screenshot | Add products screenshot |

|    Shopping Cart    |     Admin Dashboard      |
| :-----------------: | :----------------------: |
| Add cart screenshot | Add dashboard screenshot |

## 🚀 Roadmap

- [x] Relational database design
- [x] Product and category database
- [x] Shopping cart database
- [x] Order management database
- [ ] Complete security implementation
- [ ] Improve application performance
- [ ] Advanced search and filtering
- [ ] Online payment integration

_Roadmap items should reflect the actual development progress._

## 🎯 Project Objectives

This project was developed to strengthen practical skills in:

- Full-stack web development
- PHP backend programming
- MySQL database architecture
- CRUD operations
- Authentication and authorization
- Session management
- E-commerce workflows
- Version control with Git

## 👨‍💻 Author

<p align="center">
  <strong>Zakaria Outaazza</strong><br/>
  Full-Stack Web Development Student
</p>

<p align="center">
  <a href="https://github.com/outaazzazakaria">
    <img src="https://img.shields.io/badge/GitHub-Profile-181717?style=for-the-badge&logo=github&logoColor=white" />
  </a>
  <a href="https://linkedin.com/in/zakaria-outaazza/">
    <img src="https://img.shields.io/badge/LinkedIn-Profile-0A66C2?style=for-the-badge&logo=linkedin&logoColor=white" />
  </a>
</p>

---

<p align="center">
  <sub>Designed and developed with dedication by Zakaria Outaazza.</sub>
</p>
