# College Cafe

A food-ordering website for a college canteen, built with PHP, MySQL, HTML and CSS.

## Features
- Students can register, log in, browse the menu, add to cart and place orders
- Admin panel to manage categories, products, students and orders

## Run locally
1. Install XAMPP and start Apache and MySQL.
2. Copy the project into `htdocs/cafe`.
3. In phpMyAdmin, import `database.sql` (it creates the `cafe_connect` database).
4. Open `http://localhost/cafe`. The admin login is at `/admin/admin-login.php`.

New student accounts must be activated by the admin before they can log in.

## Admin dashboard

### Categories
![Categories](screenshots/category.png)

### Items
![Items](screenshots/items.png)

### Students
![Students](screenshots/students.png)

### Staff
![Staff](screenshots/staff.png)

### Orders
![Orders](screenshots/order.png)
