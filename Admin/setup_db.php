<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bus_system";

$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database if not exists
$sql = "CREATE DATABASE IF NOT EXISTS $dbname";
if ($conn->query($sql) === TRUE) {
    echo "<h3>Database Check</h3>";
    echo "Database '$dbname' checked/created successfully.<br>";
} else {
    echo "Error creating database: " . $conn->error . "<br>";
}

// Select database
$conn->select_db($dbname);

// Helper function to check and add columns
function checkAndAddColumn($conn, $table, $column, $definition) {
    $check = $conn->query("SHOW COLUMNS FROM $table LIKE '$column'");
    if ($check->num_rows == 0) {
        if ($conn->query("ALTER TABLE $table ADD COLUMN $column $definition") === TRUE) {
            echo "&nbsp;&nbsp;&nbsp;&nbsp;➜ Added column '<b>$column</b>' to '$table'.<br>";
        } else {
            echo "&nbsp;&nbsp;&nbsp;&nbsp;❌ Error adding '$column' to '$table': " . $conn->error . "<br>";
        }
    } else {
        echo "&nbsp;&nbsp;&nbsp;&nbsp;✔ Column '<b>$column</b>' exists.<br>";
    }
}

echo "<h3>Table Verification</h3>";

// 1. Users Table
$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if ($conn->query($sql) === TRUE) {
    echo "<b>Table 'users'</b> checked.<br>";
    checkAndAddColumn($conn, 'users', 'phone', 'VARCHAR(20)');
} else {
    echo "Error checking table users: " . $conn->error . "<br>";
}

// 2. Admins Table
$sql = "CREATE TABLE IF NOT EXISTS admins (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
)";
if ($conn->query($sql) === TRUE) {
    echo "<b>Table 'admins'</b> checked.<br>";
    // Insert default admin if not exists
    $checkAdmin = "SELECT * FROM admins WHERE email='admin@gmail.com'";
    $result = $conn->query($checkAdmin);
    if ($result->num_rows == 0) {
        $pass = password_hash('admin123', PASSWORD_DEFAULT);
        $insertAdmin = "INSERT INTO admins (email, password) VALUES ('admin@gmail.com', '$pass')";
        $conn->query($insertAdmin);
        echo "&nbsp;&nbsp;&nbsp;&nbsp;➜ Default admin created (admin@gmail.com / admin123)<br>";
    } else {
        echo "&nbsp;&nbsp;&nbsp;&nbsp;✔ Admin account exists.<br>";
    }
}

// 3. Places Table
$sql = "CREATE TABLE IF NOT EXISTS places (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    place_name VARCHAR(100) NOT NULL UNIQUE
)";
if ($conn->query($sql) === TRUE) {
    echo "<b>Table 'places'</b> checked.<br>";
}

// 4. Buses Table
$sql = "CREATE TABLE IF NOT EXISTS buses (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    bus_number VARCHAR(50) NOT NULL UNIQUE,
    bus_name VARCHAR(100) NOT NULL,
    total_seats INT(3) NOT NULL,
    type VARCHAR(50) DEFAULT 'Deluxe',
    price_multiplier DECIMAL(3,2) DEFAULT 1.0
)";
if ($conn->query($sql) === TRUE) {
    echo "<b>Table 'buses'</b> checked.<br>";
} else {
    echo "Error creating 'buses' table: " . $conn->error;
}


// 5. Routes Table
$sql = "CREATE TABLE IF NOT EXISTS routes (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    origin_id INT(6) UNSIGNED,
    destination_id INT(6) UNSIGNED,
    bus_id INT(6) UNSIGNED,
    departure_time TIME,
    price DECIMAL(10, 2),
    duration VARCHAR(50) NOT NULL,
    FOREIGN KEY (origin_id) REFERENCES places(id),
    FOREIGN KEY (destination_id) REFERENCES places(id),
    FOREIGN KEY (bus_id) REFERENCES buses(id)
)";
if ($conn->query($sql) === TRUE) {
    echo "<b>Table 'routes'</b> checked.<br>";
    checkAndAddColumn($conn, 'routes', 'route_date', 'DATE');
}

// 6. Bookings Table
$sql = "CREATE TABLE IF NOT EXISTS bookings (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT(6) UNSIGNED,
    route_id INT(6) UNSIGNED,
    seat_numbers VARCHAR(255),
    booking_date DATE,
    journey_date DATE,
    total_price DECIMAL(10, 2),
    status VARCHAR(50) DEFAULT 'Confirmed',
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (route_id) REFERENCES routes(id)
)";
if ($conn->query($sql) === TRUE) {
    echo "<b>Table 'bookings'</b> checked.<br>";
    checkAndAddColumn($conn, 'bookings', 'passenger_name', 'VARCHAR(100)');
    checkAndAddColumn($conn, 'bookings', 'passenger_age', 'INT');
    checkAndAddColumn($conn, 'bookings', 'passenger_gender', 'VARCHAR(20)');
    checkAndAddColumn($conn, 'bookings', 'passenger_mobile', 'VARCHAR(20)');
    checkAndAddColumn($conn, 'bookings', 'boarding_point', 'VARCHAR(100)');
}

// 7. Refunds Table
$sql = "CREATE TABLE IF NOT EXISTS refunds (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    booking_id INT(6) UNSIGNED NOT NULL UNIQUE,
    user_id INT(6) UNSIGNED NOT NULL,
    reason VARCHAR(255),
    status VARCHAR(50) DEFAULT 'Pending',
    requested_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    processed_at TIMESTAMP NULL DEFAULT NULL,
    processed_by INT(6) UNSIGNED NULL,
    FOREIGN KEY (booking_id) REFERENCES bookings(id),
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (processed_by) REFERENCES admins(id)
)";
if ($conn->query($sql) === TRUE) {
    echo "<b>Table 'refunds'</b> checked.<br>";
}
// 8. Contact message
$sql = "CREATE TABLE IF NOT EXISTS contact_messages (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    status ENUM('Unread','Read') DEFAULT 'Unread',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if ($conn->query($sql) === TRUE) {
    echo "<b>Table 'contact_messages'</b> checked.<br>";
} else {
    echo "Error creating table: " . $conn->error;
}



echo "<br><h3>Status: All Clear!</h3>";
$conn->close();
?>
