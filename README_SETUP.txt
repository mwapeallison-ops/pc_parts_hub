PC Parts Hub

Author: Mwape Allison
Course: CS 3311 – Web Development

Project Description

PC Parts Hub is an online computer parts store where customers can select compatible PC components, manage their build list and place orders. Administrators can manage products, inventory, prices and customer orders.

Requirements

- XAMPP
- PHP
- MySQL or MariaDB
- Web browser

Installation

1. Download or clone the GitHub repository.
2. Place the project folder inside C:\xampp\htdocs\pcpartshub.
3. Start Apache and MySQL in XAMPP.
4. Open http://localhost/phpmyadmin/.
5. Import schema.sql to create the database and sample inventory.
6. Copy database.example.php and rename the copy to database.php.
7. Adjust the database connection settings if necessary.

Administrator Setup

Open CMD and run:

cd /d C:\xampp\htdocs\pcpartshub

C:\xampp\php\php.exe create_admin.php

Follow the instructions to create an administrator account.

## Running the Website

Open http://localhost/pcpartshub/ in your browser.

Customers can register their own accounts through the registration page.

Main Features

- Customer registration and login
- Product search and filtering
- PC component compatibility checking
- Shopping cart and build list
- Checkout and order history
- Administrator inventory and order management
- Automatic stock updates

Limitations

The website does not process real payments. Compatibility checking covers CPU sockets, memory types and motherboard case sizes.

Technologies

HTML, CSS, JavaScript, PHP, MySQL and Git.