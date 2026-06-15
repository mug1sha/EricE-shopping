# Eric E-Shopping

Eric E-Shopping is a comprehensive multi-vendor e-commerce platform designed for sellers and customers to interact seamlessly. This project provides a robust environment for managing products, orders, and user roles (Admin, Seller, and Customer).

## Features
- **User Authentication:** Secure registration and login for all user types.
- **Product Management:** Sellers can add and manage products.
- **Shopping Cart:** Customers can add items to their cart and proceed to checkout.
- **Order System:** Tracking of orders for customers, sellers, and administrators.
- **Dashboard:** Personalized dashboards for each user role.

## Technologies Used
- **Frontend:** HTML5, CSS3, JavaScript
- **Backend:** PHP
- **Database:** MySQL

## Available Pages

### Public Pages
- **Home Page** (`index.php`)
- **About Us** (`about.php`)
- **Contact Us** (`contact.php`)
- **Products Page** (`products.php`)
- **Product Details Page** (`product-details.php`)
- **Login Page** (`login.php`)
- **Register Page** (`register.php`)
- **Logout** (`logout.php`)

### Customer Pages
- **Customer Dashboard** (`customer-dashboard.php`)
- **Cart Page** (`cart.php`)
- **My Orders Page** (`my-orders.php`)

### Seller Pages
- **Seller Dashboard** (`seller-dashboard.php`)
- **Add Product Page** (`add-product.php`)
- **Manage Products Page** (`manage-products.php`)

### Admin Pages
- **Admin Dashboard** (`admin-dashboard.php`)
- **Manage Users Page** (`manage-users.php`)
- **Manage Orders Page** (`manage-orders.php`)

## Setup Instructions
1. **Database Setup:**
   - Create a new MySQL database named `eric_eshopping`.
   - Import the SQL schema from `database/eric_eshopping.sql`.
   
2. **Configuration:**
   - Update `includes/config.php` with your database credentials.
   - Adjust the `BASE_URL` if necessary.

3. **Running the Application:**
   - Place the project folder in your local server's root directory (e.g., `htdocs` for XAMPP).
   - Access the site via `http://localhost/Eric-Eshopping/index.php`.
