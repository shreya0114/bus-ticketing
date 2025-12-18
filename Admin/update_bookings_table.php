<?php
$conn = new mysqli("localhost", "root", "", "bus_system");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sqls = [
    "ALTER TABLE bookings ADD COLUMN passenger_name VARCHAR(100)",
    "ALTER TABLE bookings ADD COLUMN passenger_age INT",
    "ALTER TABLE bookings ADD COLUMN passenger_gender VARCHAR(20)",
    "ALTER TABLE bookings ADD COLUMN passenger_mobile VARCHAR(20)",
    "ALTER TABLE bookings ADD COLUMN boarding_point VARCHAR(100)"
];

foreach ($sqls as $sql) {
    if ($conn->query($sql) === TRUE) {
        echo "Column added successfully<br>";
    } else {
        echo "Error adding column (might already exist): " . $conn->error . "<br>";
    }
}
?>
