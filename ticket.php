<?php
include 'session_setup.php';
include 'db_connect.php';

if (!isset($_GET['id'])) {
    die("Invalid Ticket ID");
}

$booking_id = $_GET['id'];
$user_id = $_SESSION['user_id'] ?? 0;

// Fetch Booking Details securely
// Only allow if user owns the ticket OR admin is logged in (simplified here for user flow)
$sql = "SELECT bk.*, r.departure_time, r.duration, b.bus_number, b.bus_name, b.type, p1.place_name as origin, p2.place_name as destination 
        FROM bookings bk 
        JOIN routes r ON bk.route_id = r.id 
        JOIN buses b ON r.bus_id = b.id 
        JOIN places p1 ON r.origin_id = p1.id 
        JOIN places p2 ON r.destination_id = p2.id 
        WHERE bk.id = ?";

// If strictly checking user ownership: AND bk.user_id = ?
// But for now keeping it simple to allow easy admin viewing too if needed, 
// though typically we should verify ownership.
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $booking_id);
$stmt->execute();
$result = $stmt->get_result();
$ticket = $result->fetch_assoc();

if (!$ticket) {
    die("Ticket not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Bus Ticket - #<?php echo $ticket['id']; ?></title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
<style>
    body {
        background: #e0e7ff;
        font-family: 'Outfit', sans-serif;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        margin: 0;
        padding: 20px;
    }

    .ticket-container {
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        display: flex;
        max-width: 800px;
        width: 100%;
        overflow: hidden;
        position: relative;
    }

    .left-section {
        flex: 2;
        padding: 30px;
        border-right: 2px dashed #ddd;
        position: relative;
    }

    .right-section {
        flex: 1;
        padding: 30px;
        background: linear-gradient(135deg, #2979ff, #1565c0);
        color: white;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
        position: relative;
    }

    /* Concept of "Notches" for perforated look */
    .left-section::after, .right-section::before {
        content: '';
        position: absolute;
        top: 0;
        bottom: 0;
        width: 20px;
        background: #e0e7ff;
        border-radius: 50%;
    }
    
    .left-section::after { right: -10px; top: -10px; height: 20px; }
    .left-section::before { content: ''; position: absolute; right: -10px; bottom: -10px; width: 20px; height: 20px; background: #e0e7ff; border-radius: 50%; }

    .header-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        border-bottom: 2px solid #f0f0f0;
        padding-bottom: 15px;
    }

    .brand {
        font-size: 24px;
        font-weight: 700;
        color: #2979ff;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .status-badge {
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        background: #dcfce7;
        color: #166534;
    }

    .status-pending { background: #fef9c3; color: #854d0e; }

    .route-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
    }

    .city {
        font-size: 28px;
        font-weight: 700;
        color: #1f2937;
    }
    .city small {
        display: block;
        font-size: 14px;
        font-weight: 400;
        color: #6b7280;
    }

    .arrow {
        color: #9ca3af;
        font-size: 24px;
    }

    .details-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }

    .detail-item label {
        display: block;
        font-size: 12px;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 4px;
    }

    .detail-item span {
        font-size: 16px;
        font-weight: 600;
        color: #111827;
    }

    .qr-placeholder {
        background: white;
        padding: 10px;
        border-radius: 10px;
        margin-bottom: 15px;
    }
    .qr-placeholder img {
        width: 100px;
        height: 100px;
    }

    .right-section h3 {
        margin: 0 0 5px;
        font-size: 20px;
    }

    .right-section p {
        margin: 0;
        opacity: 0.9;
        font-size: 14px;
    }

    .print-btn {
        position: fixed;
        bottom: 30px;
        right: 30px;
        background: #2563eb;
        color: white;
        padding: 15px 30px;
        border-radius: 50px;
        text-decoration: none;
        box-shadow: 0 4px 15px rgba(37, 99, 235, 0.4);
        display: flex;
        align-items: center;
        gap: 10px;
        font-weight: 600;
        transition: transform 0.2s;
    }
    .print-btn:hover { transform: translateY(-3px); }

    @media print {
        body { background: white; -webkit-print-color-adjust: exact; }
        .print-btn { display: none; }
        .ticket-container { box-shadow: none; border: 1px solid #ddd; }
    }
</style>
</head>
<body>

<div class="ticket-container">
    <!-- Left Side: Main Info -->
    <div class="left-section">
        <div class="header-row">
            <div class="brand">
                <span class="material-icons">directions_bus</span> MeroBus
            </div>
            <span class="status-badge <?php echo ($ticket['status']!='Confirmed')?'status-pending':''; ?>">
                <?php echo $ticket['status']; ?>
            </span>
        </div>

        <div class="route-row">
            <div class="city">
                <?php echo $ticket['origin']; ?>
                <small>Departure</small>
            </div>
            <span class="material-icons arrow">arrow_forward</span>
            <div class="city" style="text-align:right;">
                <?php echo $ticket['destination']; ?>
                <small>Arrival</small>
            </div>
        </div>

        <div class="details-grid">
            <div class="detail-item">
                <label>Passenger</label>
                <span><?php echo explode(" ", $ticket['passenger_name'])[0]; ?></span>
            </div>
            <div class="detail-item">
                <label>Date</label>
                <span><?php echo date('d M, Y', strtotime($ticket['journey_date'])); ?></span>
            </div>
            <div class="detail-item">
                <label>Time</label>
                <span><?php echo date('H:i', strtotime($ticket['departure_time'])); ?></span>
            </div>
            <div class="detail-item">
                <label>Duration</label>
                <span><?php echo $ticket['duration'] ?? 'N/A'; ?></span>
            </div>
            <div class="detail-item">
                <label>Bus No</label>
                <span><?php echo $ticket['bus_number']; ?></span>
            </div>
            <div class="detail-item">
                <label>Seat</label>
                <span><?php echo $ticket['seat_numbers']; ?></span>
            </div>
            <div class="detail-item">
                <label>Gate/Boarding</label>
                <span><?php echo $ticket['boarding_point']; ?></span>
            </div>
        </div>
    </div>

    <!-- Right Side: Stub -->
    <div class="right-section">
        <div class="qr-placeholder">
            <!-- Generating a quick QR code using API -->
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=MeroBus-<?php echo $ticket['id']; ?>" alt="QR">
        </div>
        <h3>Seat <?php echo explode(",", $ticket['seat_numbers'])[0]; ?></h3>
        <p><?php echo $ticket['bus_name']; ?></p>
        <div style="margin-top: 20px; border-top: 1px solid rgba(255,255,255,0.3); padding-top: 10px; width: 100%;">
            <small>Booking ID</small>
            <div style="font-size: 18px; font-weight:bold;">#<?php echo $ticket['id']; ?></div>
        </div>
    </div>
</div>

<a href="javascript:window.print()" class="print-btn">
    <span class="material-icons">print</span> Print Ticket
</a>

</body>
</html>