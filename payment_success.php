<?php
include 'session_setup.php';
include 'db_connect.php';

// Decode the encoded response from eSewa
$encoded_data = $_GET['data'] ?? '';

if (empty($encoded_data)) {
    echo "Invalid access.";
    exit;
}

// Decode base64
$decoded_json = base64_decode($encoded_data);
$response = json_decode($decoded_json, true);

/*
Response Format:
{
  "transaction_code": "...",
  "status": "COMPLETE",
  "total_amount": 110,
  "transaction_uuid": "...", 
  "product_code": "EPAYTEST",
  "signed_field_names": "transaction_code,status,total_amount,transaction_uuid,product_code,signed_field_names",
  "signature": "..."
}
*/

$status = $response['status'] ?? '';
$transaction_uuid = $response['transaction_uuid'] ?? '';

// Extract Booking ID from UUID (Format: MeroBus-ID-Timestamp)
$parts = explode("-", $transaction_uuid);
// Assuming format MeroBus-{ID}-{Timestamp}, the ID is at index 1
$booking_id = isset($parts[1]) ? (int)$parts[1] : 0;

if ($status === 'COMPLETE' && $booking_id > 0) {
    // Update Booking Status
    $stmt = $conn->prepare("UPDATE bookings SET status = 'Confirmed' WHERE id = ?");
    $stmt->bind_param("i", $booking_id);
    
    if ($stmt->execute()) {
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <title>Payment Successful</title>
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
            <style>
                body { background: #f0fdf4; display: flex; justify-content: center; align-items: center; height: 100vh; font-family: sans-serif; }
                .card { text-align: center; padding: 40px; border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
                .icon { font-size: 60px; color: #16a34a; margin-bottom: 20px; }
            </style>
        </head>
        <body>
            <div class="card">
                <div class="icon">✅</div>
                <h2>Payment Successful!</h2>
                <p>Your booking has been confirmed.</p>
                <p>Booking ID: <strong>#<?php echo $booking_id; ?></strong></p>
                <div class="mt-3">
                    <a href="ticket.php?id=<?php echo $booking_id; ?>" class="btn btn-primary me-2" target="_blank">View Ticket</a>
                    <a href="dashboard.php" class="btn btn-success">Go to Dashboard</a>
                </div>
            </div>
        </body>
        </html>
        <?php
    } else {
        echo "Error updating database.";
    }
} else {
    echo "Payment verification failed. Status: " . htmlspecialchars($status);
}
?>
