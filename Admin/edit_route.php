<?php
include 'auth.php';
include 'db.php';

if (!isset($_GET['id'])) {
    header("Location: manage_routes.php");
    exit();
}

$id = $_GET['id'];

// Get existing data
$stmt = $conn->prepare("SELECT * FROM routes WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$route = $stmt->get_result()->fetch_assoc();

if (!$route) {
    die("Route not found!");
}

// Handle Update
if (isset($_POST['update_route'])) {
    $origin = $_POST['origin_id'];
    $destination = $_POST['destination_id'];
    $bus_id = $_POST['bus_id'];
    $route_date = $_POST['route_date'];
    $departure_time = $_POST['departure_time'];
    $price = $_POST['price'];

    if ($origin == $destination) {
        $error = "Origin and Destination cannot be the same!";
    } else {
        $duration = $_POST['duration'];
        $stmt = $conn->prepare("UPDATE routes SET origin_id=?, destination_id=?, bus_id=?, departure_time=?, price=?, route_date=?, duration=? WHERE id=?");
        $stmt->bind_param("iiisdssi", $origin, $destination, $bus_id, $departure_time, $price, $route_date, $duration, $id);
        
        if ($stmt->execute()) {
            echo "<script>alert('Route updated!'); window.location.href='manage_routes.php';</script>";
        } else {
            $error = "Error updating route: " . $conn->error;
        }
    }
}

// Fetch helper data
$places = $conn->query("SELECT * FROM places ORDER BY place_name ASC");
$buses = $conn->query("SELECT * FROM buses ORDER BY bus_number ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Route</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card">
        <div class="card-header">Edit Route</div>
        <div class="card-body">
            <?php if (isset($error)) { echo "<div class='alert alert-danger'>$error</div>"; } ?>
            
            <form method="POST">
                <div class="mb-3">
                    <label>Origin</label>
                    <select name="origin_id" class="form-control" required>
                        <?php 
                        $places->data_seek(0);
                        while($p = $places->fetch_assoc()) { 
                            $selected = ($p['id'] == $route['origin_id']) ? 'selected' : '';
                            echo "<option value='{$p['id']}' $selected>{$p['place_name']}</option>"; 
                        } 
                        ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Destination</label>
                    <select name="destination_id" class="form-control" required>
                        <?php 
                        $places->data_seek(0);
                        while($p = $places->fetch_assoc()) { 
                            $selected = ($p['id'] == $route['destination_id']) ? 'selected' : '';
                            echo "<option value='{$p['id']}' $selected>{$p['place_name']}</option>"; 
                        } 
                        ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Bus</label>
                    <select name="bus_id" class="form-control" required>
                        <?php 
                        while($b = $buses->fetch_assoc()) { 
                            $selected = ($b['id'] == $route['bus_id']) ? 'selected' : '';
                            echo "<option value='{$b['id']}' $selected>{$b['bus_number']} ({$b['total_seats']} seats)</option>"; 
                        } 
                        ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Route Date</label>
                    <input type="date" name="route_date" class="form-control" required value="<?php echo $route['route_date']; ?>">
                </div>
                <div class="mb-3">
                    <label>Departure Time</label>
                    <input type="time" name="departure_time" class="form-control" required value="<?php echo $route['departure_time']; ?>">
                </div>
                <div class="mb-3">
                    <label>Duration (e.g., 6 Hours)</label>
                    <input type="text" name="duration" class="form-control" required value="<?php echo $route['duration'] ?? ''; ?>" placeholder="e.g. 5 Hours 30 Mins">
                </div>
                <div class="mb-3">
                    <label>Price</label>
                    <input type="number" name="price" class="form-control" step="0.01" required value="<?php echo $route['price']; ?>">
                </div>
                <button type="submit" name="update_route" class="btn btn-warning w-100">Update Route</button>
                <a href="manage_routes.php" class="btn btn-secondary w-100 mt-2">Cancel</a>
            </form>
        </div>
    </div>
</div>

</body>
</html>