<?php
include 'session_setup.php';
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $route_id = $_POST['route_id'];
    $journey_date = $_POST['journey_date'];
    $seat_numbers = $_POST['selected_seats'];
    $total_price = $_POST['total_price'];
    $passenger_name = $_POST['passenger_name'];
    $passenger_age = $_POST['passenger_age'];
    $passenger_gender = $_POST['passenger_gender'];
    $passenger_mobile = $_POST['passenger_mobile'];
    $boarding_point = $_POST['boarding_point'];
    $booking_date = date("Y-m-d"); // Today

    if (empty($seat_numbers)) {
        die("No seats selected.");
    }

    $sql = "INSERT INTO bookings (user_id, route_id, seat_numbers, booking_date, journey_date, total_price, status, passenger_name, passenger_age, passenger_gender, passenger_mobile, boarding_point) 
            VALUES (?, ?, ?, ?, ?, ?, 'Pending', ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iisssdsisss", $user_id, $route_id, $seat_numbers, $booking_date, $journey_date, $total_price, $passenger_name, $passenger_age, $passenger_gender, $passenger_mobile, $boarding_point);
    
    if ($stmt->execute()) {
        $booking_id = $stmt->insert_id;
        
        // eSewa Configuration
        // Test Credentials
        $merchant_code = "EPAYTEST"; 
        $secret = "8gBm/:&EnhH.1/q"; 
        $success_url = "http://localhost/Bus Ticketing System/payment_success.php";
        $failure_url = "http://localhost/Bus Ticketing System/payment_failure.php";
        
        // Transaction Details
        $amount = (int)$total_price;
        $tax_amount = 0;
        $total_amount = $amount + $tax_amount;
        
        // Generate Unique Transaction ID
        // Format: MeroBus-BookingID-Timestamp
        // This prevents "Duplicate Transaction UUID" error in shared test environment
        $transaction_uuid = "MeroBus-" . $booking_id . "-" . time(); 
        
        // Generate Signature
        // Message format: total_amount,transaction_uuid,product_code
        $message = "total_amount=$total_amount,transaction_uuid=$transaction_uuid,product_code=$merchant_code";
        $s = hash_hmac('sha256', $message, $secret, true);
        $signature = base64_encode($s);
        
        // Helper to output form
        ?>
        <!DOCTYPE html>
        <html>
        <head><title>Redirecting to Payment...</title></head>
        <body>
            <h3 style="text-align:center; margin-top: 20%;">Redirecting to eSewa...</h3>
            <form action="https://rc-epay.esewa.com.np/api/epay/main/v2/form" method="POST" id="esewaForm">
                <input type="hidden" name="amount" value="<?php echo $amount; ?>">
                <input type="hidden" name="tax_amount" value="<?php echo $tax_amount; ?>">
                <input type="hidden" name="total_amount" value="<?php echo $total_amount; ?>">
                <input type="hidden" name="transaction_uuid" value="<?php echo $transaction_uuid; ?>">
                <input type="hidden" name="product_code" value="<?php echo $merchant_code; ?>">
                <input type="hidden" name="product_service_charge" value="0">
                <input type="hidden" name="product_delivery_charge" value="0">
                <input type="hidden" name="success_url" value="<?php echo $success_url; ?>">
                <input type="hidden" name="failure_url" value="<?php echo $failure_url; ?>">
                <input type="hidden" name="signed_field_names" value="total_amount,transaction_uuid,product_code">
                <input type="hidden" name="signature" value="<?php echo $signature; ?>">
                <input type="submit" value="Pay with eSewa" style="display:none;">
            </form>
            <script>
                document.getElementById("esewaForm").submit();
            </script>
        </body>
        </html>
        <?php
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    header("Location: index.php");
}
?>
