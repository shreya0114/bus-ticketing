<?php
include 'session_setup.php';
include 'db_connect.php';

// Fetch all places
$places = $conn->query("SELECT * FROM places ORDER BY place_name ASC");
$place_options = "";
while ($row = $places->fetch_assoc()) {
    $place_options .= "<option value='" . htmlspecialchars($row['place_name']) . "'>" . htmlspecialchars($row['place_name']) . "</option>";
}

// Fetch valid route connections for smart dropdowns
$routes_res = $conn->query("SELECT DISTINCT p1.place_name as origin, p2.place_name as destination 
                            FROM routes r 
                            JOIN places p1 ON r.origin_id = p1.id 
                            JOIN places p2 ON r.destination_id = p2.id");
$valid_routes = [];
while($row = $routes_res->fetch_assoc()) {
    $valid_routes[$row['origin']][] = $row['destination'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Online Bus Ticketing System</title>

    <link rel="stylesheet" href="index.css" />
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" />
</head>

<body>
    <nav class="navbar">
        <div class="logo">🚌 <strong>MeroBus</strong></div>
        
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="about.html">About</a>
            <a href="contact.html">Contact</a>
            <?php
            if(isset($_SESSION['user_id'])) {
                echo '<a href="dashboard.php">Dashboard</a>';
                echo '<a href="logout.php">Logout</a>';
            } else {
                echo '<a href="login.html">Login</a>';
            }
            ?>
        </div>
    </nav>

    <section class="hero">
        <h1>Find Your Perfect Bus Journey</h1>
        <p>Book your bus tickets online with ease and comfort</p>
    </section>

    <section class="search-container">
        <h2>Search Buses</h2>

        <div class="search-row">

            <div class="field">
                <label>
                    <span class="material-icons blue">location_on</span> From
                </label>
                <select id="from">
                    <option value="">Select departure city</option>
                    <?php echo $place_options; ?>
                </select>
            </div>

            <div class="field">
                <label>
                    <span class="material-icons green">location_on</span> To
                </label>
                <select id="to">
                    <option value="">Select destination city</option>
                    <!-- Options populated by JS -->
                </select>
            </div>

            <div class="field">
                <label>
                    <span class="material-icons pink">calendar_today</span> Journey Date (Optional)
                </label>
                <input type="date" id="journey-date" />
            </div>

            <button class="search-btn" onclick="searchBuses()">
                Search Buses
            </button>
        </div>
    </section>

    <section class="features">
        <div class="feature-box">
            <span class="material-icons feature-icon blue">directions_bus</span>
            <h3>Wide Selection</h3>
            <p>Choose from hundreds of buses across Nepal</p>
        </div>

        <div class="feature-box">
            <span class="material-icons feature-icon green">event_available</span>
            <h3>Easy Booking</h3>
            <p>Book your tickets in just a few clicks</p>
        </div>

        <div class="feature-box">
            <span class="material-icons feature-icon purple">email</span>
            <h3>Instant Confirmation</h3>
            <p>Get your tickets delivered instantly</p>
        </div>
    </section>

    <script>
        // Pass PHP array to JS
        const validRoutes = <?php echo json_encode($valid_routes); ?>;
        
        const fromSelect = document.getElementById("from");
        const toSelect = document.getElementById("to");
        const dateInput = document.getElementById("journey-date");

        const today = new Date().toISOString().split("T")[0];
        dateInput.min = today;

        fromSelect.addEventListener("change", function () {
            const selectedFrom = this.value;
            toSelect.innerHTML = '<option value="">Select destination city</option>';

            if (selectedFrom && validRoutes[selectedFrom]) {
                const destinations = validRoutes[selectedFrom];
                destinations.forEach(dest => {
                    const option = document.createElement("option");
                    option.value = dest;
                    option.textContent = dest;
                    toSelect.appendChild(option);
                });
            } else {
                // If no specific routes found (or nothing selected), show nothing or maybe show all (logic choice).
                // Per user request: "only show the hover of available route" implies filtering.
                if(selectedFrom) {
                   // No routes from here
                }
            }
        });

        function searchBuses() {
            const from = fromSelect.value.trim();
            const to = toSelect.value.trim();
            const date = dateInput.value.trim();

            if (!from || !to) {
                alert("Please select From and To cities!");
                return;
            }

            const url =
                `results.php?from=${encodeURIComponent(from)}` +
                `&to=${encodeURIComponent(to)}` +
                `&date=${encodeURIComponent(date)}`; // Date can be empty

            window.location.href = url;
        }
    </script>

</body>
</html>
