<?php
include 'db_connect.php';

$from = $_GET['from'] ?? '';
$to = $_GET['to'] ?? '';
$search_date = $_GET['date'] ?? '';

if (empty($from) || empty($to)) {
    echo "This page requires departure and destination cities.";
    exit;
}

// Prepare Date Filter Logic
$current_date = date('Y-m-d');
$params = [$from, $to];
$types = "ss";

$sql = "SELECT r.id, r.departure_time, r.price, r.route_date, r.duration, b.bus_number, b.bus_name, b.type, b.total_seats 
        FROM routes r 
        JOIN places p1 ON r.origin_id = p1.id 
        JOIN places p2 ON r.destination_id = p2.id 
        JOIN buses b ON r.bus_id = b.id 
        WHERE p1.place_name = ? AND p2.place_name = ? 
        AND r.route_date >= '$current_date'";

if (!empty($search_date)) {
    // If user selected a date, we still show all future dates, but prioritize the selected one
    $sql .= " ORDER BY (r.route_date = ?) DESC, r.route_date ASC";
    $params[] = $search_date;
    $types .= "s";
} else {
    // Default sorting: nearest date first
    $sql .= " ORDER BY r.route_date ASC";
}

$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

$buses = [];
while ($row = $result->fetch_assoc()) {
    $row['duration'] = $row['duration'] ?? "N/A";
    $dep = new DateTime($row['departure_time']);
    $arr = clone $dep;
    $arr->modify('+6 hours');
    $row['arrival_time'] = $arr->format('H:i:s');
    
    // Check availability for this specific route and date
    // Note: The route itself has a specific date now (route_date)
    $route_id = $row['id'];
    $journey_date = $row['route_date'];

    $booked_sql = "SELECT seat_numbers FROM bookings WHERE route_id = ? AND journey_date = ?";
    $b_stmt = $conn->prepare($booked_sql);
    $b_stmt->bind_param("is", $route_id, $journey_date);
    $b_stmt->execute();
    $b_res = $b_stmt->get_result();
    
    $booked_seats_count = 0;
    while($b_row = $b_res->fetch_assoc()){
        $seats = explode(",", $b_row['seat_numbers']);
        $booked_seats_count += count($seats);
    }
    
    $row['available'] = $row['total_seats'] - $booked_seats_count;
    $buses[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Buses</title>
    <link rel="stylesheet" href="results.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</head>

<body>

    <nav class="navbar">
        <a href="index.php" class="back">
            <span class="material-icons">arrow_back</span> Back to Search
        </a>

        <div>
            <span id="route"><?php echo htmlspecialchars($from); ?> → <?php echo htmlspecialchars($to); ?></span>
            <span id="journeyDate">
                <?php echo !empty($search_date) ? htmlspecialchars($search_date) : "Flexible Dates"; ?>
            </span>
        </div>
    </nav>

    <section class="results">
        <h1>Available Buses</h1>
        <p><span><?php echo count($buses); ?></span> buses found matching your route</p>

        <div id="busList">
            <?php if (count($buses) == 0): ?>
                <p>No buses found for this route.</p>
            <?php endif; ?>

            <?php foreach ($buses as $bus): ?>
            <?php 
                // Highlight strict matches if a date was searched
                $is_match = (!empty($search_date) && $bus['route_date'] == $search_date);
                $highlight_class = $is_match ? "border-2 border-primary" : ""; 
            ?>
            <div class="bus-card <?php echo $highlight_class; ?>" style="<?php echo $is_match ? 'border: 2px solid #007bff;' : ''; ?>">
                <h2>
                    <?php echo htmlspecialchars($bus['bus_name']); ?> (<?php echo htmlspecialchars($bus['type']); ?>)
                    <span style="font-size: 0.8em; color: #555; display:block; margin-top:5px;">
                        Date: <strong style="color: #000;"><?php echo $bus['route_date']; ?></strong>
                        <?php if($is_match) echo "<span style='color:green; margin-left:10px;'>★ Selected Date</span>"; ?>
                    </span>
                </h2>

                <div class="tags">
                    <span class="tag">WiFi</span>
                    <span class="tag">AC</span>
                    <span class="tag">Water</span>
                </div>

                <div class="times">
                    <div class="time-col left">
                        <h3><?php echo date('H:i', strtotime($bus['departure_time'])); ?></h3>
                        <small><?php echo htmlspecialchars($from); ?></small>
                    </div>

                    <div class="center-col">
                        <div class="duration"> 
                            <span class="material-icons">schedule</span><br>
                            <?php echo $bus['duration']; ?>hr
                        </div>

                        <div class="price">
                            NPR <?php echo $bus['price']; ?>
                            <span class="per-seat">per seat</span>
                        </div>

                        <div class="seats">
                            <?php echo $bus['available']; ?> / <?php echo $bus['total_seats']; ?> seats available
                        </div>
                    </div>

                    <div class="time-col right">
                        <h3><?php echo date('H:i', strtotime($bus['arrival_time'])); ?></h3>
                        <small><?php echo htmlspecialchars($to); ?></small>
                    </div>
                </div>

                <!-- Link to Booking logic -->
                <a href="book_start.php?route_id=<?php echo $bus['id']; ?>&date=<?php echo $bus['route_date']; ?>" class="seat-btn-link">
                    <button class="seat-btn">Select Seats</button>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

</body>
</html>