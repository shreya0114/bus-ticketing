<?php
include 'auth.php';
include 'db.php';

/* ================= CONFIG ================= */
$base_rate_per_hour = 200; // NPR per hour

/* ================= ADD ROUTE ================= */
if (isset($_POST['add_route'])) {

    $origin_id       = (int) $_POST['origin_id'];
    $destination_id  = (int) $_POST['destination_id'];
    $bus_id          = (int) $_POST['bus_id'];
    $route_date      = $_POST['route_date'];
    $departure_time  = $_POST['departure_time'];
    $duration        = (float) $_POST['duration']; // HOURS

    if ($origin_id === $destination_id) {
        $error = "Origin and destination cannot be the same.";
    }

    /* ================= FARE CALCULATION ================= */
    if (!isset($error)) {

        $stmt = $conn->prepare(
            "SELECT price_multiplier FROM buses WHERE id = ?"
        );
        $stmt->bind_param("i", $bus_id);
        $stmt->execute();
        $bus = $stmt->get_result()->fetch_assoc();

        $multiplier = (!empty($bus['price_multiplier']) && $bus['price_multiplier'] > 0)
            ? (float) $bus['price_multiplier']
            : 1;

        $fare = round($duration * $base_rate_per_hour * $multiplier, 2);
    }

    /* ================= BUS AVAILABILITY CHECK ================= */
    if (!isset($error)) {

        $new_start = date(
            'Y-m-d H:i:s',
            strtotime("$route_date $departure_time")
        );

        $new_end = date(
            'Y-m-d H:i:s',
            strtotime("+".($duration * 2)." hours", strtotime($new_start))
        );

        $check = $conn->prepare("
            SELECT id FROM routes
            WHERE bus_id = ?
            AND (
                ? < DATE_ADD(
                        CONCAT(route_date,' ',departure_time),
                        INTERVAL (duration * 2) HOUR
                    )
                AND ? > CONCAT(route_date,' ',departure_time)
            )
        ");

        $check->bind_param("iss", $bus_id, $new_start, $new_end);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $error = "This bus is already assigned to another route during this time.";
        }
    }

    /* ================= INSERT ROUTE ================= */
    if (!isset($error)) {

        $stmt = $conn->prepare("
            INSERT INTO routes
            (origin_id, destination_id, bus_id, route_date, departure_time, duration, price)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->bind_param(
            "iiissdd",
            $origin_id,
            $destination_id,
            $bus_id,
            $route_date,
            $departure_time,
            $duration,
            $fare
        );

        if ($stmt->execute()) {
            $msg = "Route added successfully! Fare calculated: NPR $fare";
        } else {
            $error = "Failed to add route.";
        }
    }
}

/* ================= FETCH DATA ================= */
$places = $conn->query("SELECT * FROM places ORDER BY place_name ASC");
$buses  = $conn->query("SELECT * FROM buses ORDER BY bus_number ASC");

$routes = $conn->query("
    SELECT r.id, p1.place_name origin, p2.place_name destination,
           b.bus_number, r.departure_time, r.route_date,
           r.duration, r.price
    FROM routes r
    JOIN places p1 ON r.origin_id = p1.id
    JOIN places p2 ON r.destination_id = p2.id
    JOIN buses b ON r.bus_id = b.id
    ORDER BY r.route_date DESC, r.departure_time ASC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Routes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php">Admin Panel</a>
        <div>
            <a href="dashboard.php" class="btn btn-outline-light btn-sm">Dashboard</a>
            <a href="logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">

    <h3 class="mb-3">Manage Routes</h3>

    <?php if (isset($msg)) echo "<div class='alert alert-success'>$msg</div>"; ?>
    <?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

    <div class="row">

        <!-- ADD ROUTE -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">Add New Route</div>
                <div class="card-body">
                    <form method="POST">

                        <div class="mb-2">
                            <label>Origin</label>
                            <select name="origin_id" class="form-control" required>
                                <option value="">Select Origin</option>
                                <?php while ($p = $places->fetch_assoc()) { ?>
                                    <option value="<?= $p['id'] ?>"><?= $p['place_name'] ?></option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="mb-2">
                            <label>Destination</label>
                            <select name="destination_id" class="form-control" required>
                                <option value="">Select Destination</option>
                                <?php
                                $places->data_seek(0);
                                while ($p = $places->fetch_assoc()) { ?>
                                    <option value="<?= $p['id'] ?>"><?= $p['place_name'] ?></option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="mb-2">
                            <label>Bus</label>
                            <select name="bus_id" class="form-control" required>
                                <option value="">Select Bus</option>
                                <?php while ($b = $buses->fetch_assoc()) { ?>
                                    <option value="<?= $b['id'] ?>"><?= $b['bus_number'] ?></option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="mb-2">
                            <label>Date</label>
                            <input type="date" name="route_date" class="form-control" required min="<?= date('Y-m-d') ?>">
                        </div>

                        <div class="mb-2">
                            <label>Departure Time</label>
                            <input type="time" name="departure_time" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Duration (Hours)</label>
                            <input type="number" name="duration" class="form-control" step="0.5" min="1" required>
                        </div>

                        <button name="add_route" class="btn btn-warning w-100">Add Route</button>

                    </form>
                </div>
            </div>
        </div>

        <!-- ROUTE LIST -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Existing Routes</div>
                <div class="card-body">
                    <table class="table table-bordered table-striped">
                        <thead>
                        <tr>
                            <th>Date</th>
                            <th>Route</th>
                            <th>Bus</th>
                            <th>Time</th>
                            <th>Duration (hrs)</th>
                            <th>Price (NPR)</th>
                            <th>Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php while ($r = $routes->fetch_assoc()) { ?>
                            <tr>
                                <td><?= $r['route_date'] ?></td>
                                <td><?= $r['origin'] ?> → <?= $r['destination'] ?></td>
                                <td><?= $r['bus_number'] ?></td>
                                <td><?= date('H:i', strtotime($r['departure_time'])) ?></td>
                                <td><?= $r['duration'] ?></td>
                                <td><?= number_format($r['price'], 2) ?></td>
                                <td>
                                    <a href="edit_route.php?id=<?= $r['id'] ?>" class="btn btn-primary btn-sm">Edit</a>
                                    <a href="?delete=<?= $r['id'] ?>" class="btn btn-danger btn-sm"
                                       onclick="return confirm('Delete this route?')">Delete</a>
                                </td>
                            </tr>
                        <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

</body>
</html>
