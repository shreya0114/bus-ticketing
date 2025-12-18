<?php
include 'session_setup.php';
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$route_id = $_GET['route_id'] ?? '';
$date = $_GET['date'] ?? '';

if (!$route_id || !$date) {
    die("Invalid access.");
}

// Fetch Route & Bus Info
$stmt = $conn->prepare("
    SELECT r.price, b.bus_name, b.total_seats, p1.place_name as origin, p2.place_name as destination 
    FROM routes r 
    JOIN buses b ON r.bus_id = b.id
    JOIN places p1 ON r.origin_id = p1.id
    JOIN places p2 ON r.destination_id = p2.id
    WHERE r.id = ?
");
$stmt->bind_param("i", $route_id);
$stmt->execute();
$res = $stmt->get_result();
$route = $res->fetch_assoc();

if (!$route) {
    die("Route not found.");
}

// Fetch Booked Seats
$booked_stmt = $conn->prepare("SELECT seat_numbers FROM bookings WHERE route_id = ? AND journey_date = ?");
$booked_stmt->bind_param("is", $route_id, $date);
$booked_stmt->execute();
$booked_res = $booked_stmt->get_result();

$booked_seats = [];
while ($row = $booked_res->fetch_assoc()) {
    $seats = explode(",", $row['seat_numbers']);
    foreach ($seats as $s) {
        $booked_seats[] = trim($s);
    }
}

// Clean boarding point city key
$origin_key = strtolower(str_replace(' ', '', $route['origin']));

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Select Seats</title>
<link rel="stylesheet" href="seats.css">
</head>
<body>

<div class="header">
    <h2>Select Your Seats</h2>
    <span id="busName"><?php echo htmlspecialchars($route['bus_name']); ?> (<?php echo htmlspecialchars($route['origin']); ?> - <?php echo htmlspecialchars($route['destination']); ?>)</span>
</div>

<form action="process_booking.php" method="POST" id="bookingForm" onsubmit="return prepareSubmission()">
    <input type="hidden" name="route_id" value="<?php echo $route_id; ?>">
    <input type="hidden" name="journey_date" value="<?php echo $date; ?>">
    <input type="hidden" name="selected_seats" id="hiddenSeats">
    <input type="hidden" name="total_price" id="hiddenPrice">

<div class="seats-container">

    <div class="legend">
        <div class="legend-item">
            <span class="legend-box" style="background:#00c853;"></span> Available
        </div>
        <div class="legend-item">
            <span class="legend-box" style="background:#2979ff;"></span> Selected
        </div>
        <div class="legend-item">
            <span class="legend-box" style="background:#d50000;"></span> Booked
        </div>
    </div>

    <h3 class="driver-label">🧑 Driver</h3>
    <div id="seats"></div>
    <p class="max-info">Maximum 4 seats can be selected per booking</p>

    <div class="selection-summary-box">
        <div class="section">
            <h4>🪑 Selected Seats</h4>
            <p id="selectedSeatsText">No seats selected</p>
        </div>

        <div class="section">
            <h4>📍 Boarding Point</h4>
            <select id="boardingPoint" name="boarding_point" required></select>
        </div>

        <div class="section">
            <h4>💰 Fare Breakdown</h4>
            <p>Seats (<span id="seatCount">0</span> × ₹<span id="farePerSeat"><?php echo $route['price']; ?></span>)</p>
            <p class="fare-total">Total Amount: ₹ <b id="fareTotal">0</b></p>
        </div>
    </div>

    <!-- PASSENGER DETAILS -->
    <div class="passenger-details">
        <h3>👤 Passenger Details</h3>

        <div class="form-row single">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" id="fullName" name="passenger_name" required value="<?php echo $_SESSION['fullname']; ?>">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Age</label>
                <input type="number" id="age" name="passenger_age" required>
            </div>
            <div class="form-group">
                <label>Gender</label>
                <select id="gender" name="passenger_gender" required>
                    <option value="">Select</option>
                    <option>Male</option>
                    <option>Female</option>
                    <option>Other</option>
                </select>
            </div>
        </div>

        <div class="form-row single">
            <div class="form-group">
                <label>Contact Number</label>
                <input type="tel" id="contact" name="passenger_mobile" required>
            </div>
        </div>

        <div class="form-row single">
            <div class="form-group">
                <label>Email (Optional)</label>
                <input type="email" id="email" name="passenger_email" value="<?php echo $_SESSION['email']; ?>">
            </div>
        </div>
    </div>

</div>

<div class="footer">
    <div>
        <b id="count">0</b> seat(s) selected | Total: ₹ <b id="total">0</b>
    </div>
    <button type="submit" class="pay-btn">Confirm & Book</button>
</div>
</form>

<script>
const pricePerSeat = <?php echo $route['price']; ?>;
const booked = <?php echo json_encode($booked_seats); ?>;
const totalSeats = <?php echo $route['total_seats']; ?>;
const fromCityClean = "<?php echo $origin_key; ?>";
const rows = Math.ceil(totalSeats / 4);
const selectedSeats = new Set();
const seatContainer = document.getElementById("seats");

function renderSeats() {
    seatContainer.innerHTML = "";
    let seatsRendered = 0;

    for (let r = 1; r <= rows; r++) {
        const row = document.createElement("div");
        row.className = "seat-row";

        const num = document.createElement("div");
        num.className = "row-number";
        num.textContent = r;
        row.appendChild(num);

        ["A","B","DRIVER","C","D"].forEach(col => {
            if (col === "DRIVER") {
                const gap = document.createElement("div");
                gap.className = "driver-gap";
                row.appendChild(gap);
                return;
            }

            // check if we exceeded total seats
            seatsRendered++;
            if (seatsRendered > totalSeats) {
                // Render an invisible placeholder to keep alignment if needed, 
                // or just append nothing. 
                // For layout consistency, let's append an empty "invisible" seat 
                // so the row height/flex doesn't collapse if it's the only one.
                const seat = document.createElement("div");
                seat.className = "seat invisible"; 
                row.appendChild(seat);
                return;
            }

            const seatId = r + col;
            const seat = document.createElement("div");
            seat.className = "seat";
            seat.textContent = seatId;

            if (booked.includes(seatId)) seat.classList.add("booked-seat");
            else if (selectedSeats.has(seatId)) seat.classList.add("selected-seat");
            else seat.classList.add("available-seat");

            seat.onclick = () => {
                if (booked.includes(seatId)) return;
                if (!selectedSeats.has(seatId) && selectedSeats.size >= 4) {
                    alert("Maximum 4 seats allowed");
                    return;
                }
                selectedSeats.has(seatId)
                    ? selectedSeats.delete(seatId)
                    : selectedSeats.add(seatId);

                updateSummary();
                renderSeats();
            };

            row.appendChild(seat);
        });

        seatContainer.appendChild(row);
    }
}

renderSeats();

function updateSummary() {
    document.getElementById("selectedSeatsText").textContent =
        selectedSeats.size ? [...selectedSeats].join(", ") : "No seats selected";

    const total = selectedSeats.size * pricePerSeat;
    document.getElementById("seatCount").textContent = selectedSeats.size;
    document.getElementById("fareTotal").textContent = total;
    document.getElementById("count").textContent = selectedSeats.size;
    document.getElementById("total").textContent = total;
}

// Boarding Points Logic
const boardingPointsByCity = {
    kathmandu: ["Gongabu Bus Park", "Kalanki", "Balkhu", "Koteshwor", "Jadibuti", "Thankot"],
    pokhara: ["Pokhara Tourist Bus Park", "Prithvi Chowk", "Bagar", "Birauta", "Zero KM"],
    chitwan: ["Narayanghat Bus Park", "Pulchowk", "Sauraha Bus Stop", "Chaubiskoti"],
    biratnagar: ["Biratnagar Bus Park", "Main Road", "Traffic Chowk", "Rani Checkpost"],
    dharan: ["Dharan Bus Park", "Putali Line", "Bargachhi Chowk", "Ghopa Camp"],
    hetauda: ["Hetauda Bus Park", "Makwanpur Campus Chowk", "Buddha Chowk", "Rapti Road"],
    janakpur: ["Janakpur Bus Park", "Ramanand Chowk", "Bateshwor"],
    butwal: ["Traffic Chowk", "Bus Park", "Golpark"]
};

function loadBoardingPoints() {
    const select = document.getElementById("boardingPoint");
    select.innerHTML = "";
    
    let cityKey = fromCityClean; 
    if (!boardingPointsByCity[cityKey]) {

        const opt = document.createElement("option");
        opt.value = "Main Bus Park";
        opt.textContent = "Main Bus Park";
        select.appendChild(opt);
        return;
    }

    boardingPointsByCity[cityKey].forEach(point => {
        const opt = document.createElement("option");
        opt.value = point;
        opt.textContent = point;
        select.appendChild(opt);
    });
}
loadBoardingPoints();

function prepareSubmission() {
    if (selectedSeats.size === 0) {
        alert("Please select at least one seat.");
        return false;
    }
    document.getElementById("hiddenSeats").value = [...selectedSeats].join(",");
    document.getElementById("hiddenPrice").value = selectedSeats.size * pricePerSeat;
    return true;
}
</script>

</body>
</html>
