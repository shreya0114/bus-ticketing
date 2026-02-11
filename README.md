# Online Bus Ticketing System

A modern, dynamic bus booking system with eSewa payment integration.

## Features
-   **User Panel**: Search buses, select seats, book tickets (eSewa integration), and view booking history.
-   **Admin Panel**: specific dashboard, manage buses, routes, places, and users.
-   **Tech Stack**: PHP, MySQL, HTML (Bootstrap/Tailwind-style CSS), JavaScript.

## Setup Instructions

### 1. Prerequisites
You need a local server environment like **XAMPP**, **WAMP**, or **MAMP** that supports:
-   PHP (7.4 or higher)http://localhost/Bus Ticketing System/Admin/setup_db.php
-   MySQL (MariaDB)

### 2. Installation
1.  **Clone the Repository**:
    ```bash
    git clone https://github.com/your-username/your-repo-name.git
    ```
2.  **Move to HTDOCS**:
    Move the project folder `Bus Tcketing System` to your server's root directory (e.g., `C:\xampp\htdocs\bus_system`).

### 3. Database Setup
1.  Open **phpMyAdmin** (`http://localhost/phpmyadmin`).
2.  Create a new database named `bus_system`.
3.  **Automatic Setup**:
    -   The project includes a setup script.
    -   Go to: ``
    -   This will automatically create all necessary tables (`users`, `buses`, `routes`, `bookings`, `places`) and a default admin account.

### 4. Configuration
Check `db_connect.php` and `Admin/db.php` if you have a database password (default is empty for XAMPP).
```php
$servername = "localhost";
$username = "root";
$password = ""; // Change this if you have a password
$dbname = "bus_system";
```

### 5. Running the Project
-   **User Home**: `http://localhost/Bus Ticketing System/index.php`
-   **Admin Panel**: `http://localhost/Bus Ticketing System/Admin/admin_login.php`

### Default Credentials
-   **Admin Email**: `admin@gmail.com`
-   **Admin Password**: `admin123`
-   **Secondary Admin**: `admin2@gmail.com` / `admin123`

## eSewa Testing
The system uses `EPAYTEST` credentials for the eSewa sandbox. You can use any test account provided by eSewa to complete payments.
