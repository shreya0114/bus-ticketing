<?php
include 'auth.php';
include 'db.php';

if (!isset($_GET['id'])) {
    header("Location: manage_routes.php");
    exit();
}

$id = (int) $_GET['id'];
$base_rate_per_hour = 200;

/* ================= FETCH ROUTE ================= */
$stmt = $conn->prepare("SELECT * FROM routes WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$route = $stmt->get_result()->fetch_assoc();

if (!$route) {
    die("Route not found!");
}

/* ================= UPDATE ROUTE ================= */
if (isset($_POST['update_route'])) {

    $origin_id      = (int) $_POST['origin_id'];
    $destination_id = (int) $_POST['destination_id'];
    $bus_id         = (int) $_POST['bus_id'];
    $route_date     = $_POST['route_date'];
    $departure_time = $_POST['departure_time'];
    $duration       = (float) $_POST['duration']; // HOURS

    if ($origin_id === $destination_id) {
        $error = "Origin and Destination cannot be the same!";
    }

    /* ================= FARE CALCULATION ================= */
    if (!isset($error)) {

        $stmt2 = $conn->prepare(
            "SELECT price_multiplier FROM buses WHERE id = ?"
        );
        $stmt2->bind_param("i", $bus_id);
        $stmt2->execute();
        $bus = $stmt2->get_result()->fetch_assoc();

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
            AND id != ?
            AND (
                ? < DATE_ADD(
                        CONCAT(route_date,' ',departure_time),
                        INTERVAL (duration * 2) HOUR
                    )
                AND ? > CONCAT(route_date,' ',departure_time)
            )
        ");

        $check->bind_param("iiss", $bus_id, $id, $new_start, $new_end);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $error = "This bus is already assigned to another route during this time.";
        }
    }

    /* ================= UPDATE ROUTE ================= */
    if (!isset($error)) {

        $stmt = $conn->prepare("
            UPDATE routes
            SET origin_id=?, destination_id=?, bus_id=?,
                route_date=?, departure_time=?, duration=?, price=?
            WHERE id=?
        ");

        $stmt->bind_param(
            "iiissddi",
            $origin_id,
            $destination_id,
            $bus_id,
            $route_date,
            $departure_time,
            $duration,
            $fare,
            $id
        );

        if ($stmt->execute()) {
            echo "<script>
                alert('Route updated successfully! Fare recalculated: NPR $fare');
                window.location.href='manage_routes.php';
            </script>";
            exit;
        } else {
            $error = "Error updating route.";
        }
    }
}

/* ================= FETCH HELPERS ================= */
$places = $conn->query("SELECT * FROM places ORDER BY place_name ASC");
$buses  = $conn->query("SELECT * FROM buses ORDER BY bus_number ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Route</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
    <div class="card">
        <div class="card-header">Edit Route</div>
        <div class="card-body">

            <?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

            <form method="POST">

                <div class="mb-3">
                    <label>Origin</label>
                    <select name="origin_id" class="form-control" required>
                        <?php while ($p = $places->fetch_assoc()) { ?>
                            <option value="<?= $p['id'] ?>"
                                <?= ($p['id'] == $route['origin_id']) ? 'selected' : '' ?>>
                                <?= $p['place_name'] ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Destination</label>
                    <select name="destination_id" class="form-control" required>
                        <?php
                        $places->data_seek(0);
                        while ($p = $places->fetch_assoc()) { ?>
                            <option value="<?= $p['id'] ?>"
                                <?= ($p['id'] == $route['destination_id']) ? 'selected' : '' ?>>
                                <?= $p['place_name'] ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Bus</label>
                    <select name="bus_id" class="form-control" required>
                        <?php while ($b = $buses->fetch_assoc()) { ?>
                            <option value="<?= $b['id'] ?>"
                                <?= ($b['id'] == $route['bus_id']) ? 'selected' : '' ?>>
                                <?= $b['bus_number'] ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Route Date</label>
                    <input type="date" name="route_date" class="form-control"
                           value="<?= $route['route_date'] ?>" required>
                </div>

                <div class="mb-3">
                    <label>Departure Time</label>
                    <input type="time" name="departure_time" class="form-control"
                           value="<?= $route['departure_time'] ?>" required>
                </div>

                <div class="mb-3">
                    <label>Duration (Hours)</label>
                    <input type="number" name="duration" class="form-control"
                           step="0.5" min="1"
                           value="<?= $route['duration'] ?>" required>
                </div>

                <button type="submit" name="update_route" class="btn btn-warning w-100">
                    Update Route
                </button>

                <a href="manage_routes.php" class="btn btn-secondary w-100 mt-2">
                    Cancel
                </a>

            </form>
        </div>
    </div>
</div>

</body>
</html>
