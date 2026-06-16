<img width="1598" height="822" alt="WhatsApp Image 2026-06-16 at 6 11 24 PM" src="https://github.com/user-attachments/assets/1dce4740-20b8-4d5b-912e-9250375ca415" />🛒 ShopSphere – PHP E-Commerce Platform

A full-featured E-Commerce web application developed using PHP and MySQL that provides users with a seamless online shopping experience. The platform allows customers to browse products, create accounts, manage shopping carts, and complete purchases through a clean and responsive interface.

🌐 Live Demo

Website:
https://ecommercestore.fwh.is/e-commerce/

📖 Overview

ShopSphere is a database-driven e-commerce platform built to demonstrate core full-stack web development concepts using PHP and MySQL.

The project implements essential online shopping functionalities including user authentication, product browsing, cart management, and checkout processing. It follows a modular structure that separates database connectivity, business logic, and user interface components for better maintainability.

This project was developed to strengthen practical knowledge of web application development, database integration, session management, and user-centered design.

✨ Features
User Management
User Registration
User Login
User Logout
Session-Based Authentication
Shopping Experience
Product Catalog Display
Product Details Viewing
Add to Cart Functionality
Remove Items from Cart
Cart Quantity Management
Checkout System
Order Summary
Checkout Workflow
Purchase Processing
System Features
MySQL Database Integration
Responsive User Interface
Modular PHP File Structure
Secure Database Connectivity
🛠 Technologies Used
Frontend
HTML5
CSS3
Backend
PHP
Database
MySQL
Development Environment
XAMPP
Version Control
Git
GitHub
⚙️ How It Works
Users register and create an account.
Users log in using their credentials.
Products are dynamically loaded from the MySQL database.
Users browse available products.
Products can be added to the shopping cart.
Cart contents are managed through PHP sessions.
Users proceed to checkout.
Order details are processed and stored through database operations.
📂 Project Structure
ShopSphere/
│
├── css/
│   └── style.css
│
├── images/
│   ├── product images
│   └── cart icon
│
├── includes/
│   └── db.php
│
├── pages/
│   ├── register.php
│   ├── login.php
│   ├── logout.php
│   ├── cart.php
│   ├── checkout.php
│   └── index.php
│
└── README.md
🚀 Installation
Clone the Repository
git clone https://github.com/RamaSanjana/ShopSphere---PHP_ECommerce-Platform.git
Navigate to Project Directory
cd ShopSphere---PHP_ECommerce-Platform
Move Project to XAMPP

Copy the project folder into:

xampp/htdocs/
Start Services

Open XAMPP Control Panel and start:

Apache
MySQL
🗄 Database Setup
Open phpMyAdmin.
Create a new database.
Import the provided SQL file.
Update database credentials in:
includes/db.php

Example:

$host = "localhost";
$user = "root";
$password = "";
$database = "ecommerce";
▶️ Running the Application

Open your browser and visit:

http://localhost/e-commerce/

Or access the live deployment:

https://ecommercestore.fwh.is/e-commerce/
📋 Usage Instructions
Register

Create a new user account using the registration page.

Login

Authenticate using registered credentials.

Browse Products

Explore products available in the catalog.

Add to Cart

Select products and add them to your shopping cart.

Manage Cart

Update quantities or remove unwanted items.

Checkout

Proceed to checkout and complete the purchasing process.

🔮 Future Improvements
Admin Dashboard
Product Management Panel
Order Tracking System
Payment Gateway Integration
Product Search and Filtering
Wishlist Functionality
Product Reviews and Ratings
Email Notifications
User Profile Management
Enhanced Security Features


🎯 Learning Outcomes

This project demonstrates practical experience in:

PHP Development
MySQL Database Design
CRUD Operations
Session Management
Authentication Systems
Responsive Web Design
Git & GitHub Version Control
Full-Stack Web Development Fundamentals
