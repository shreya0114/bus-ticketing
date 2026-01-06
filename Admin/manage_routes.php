<?php
include 'auth.php';
include 'db.php';

// Handle Add Route
if (isset($_POST['add_route'])) {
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
        $stmt = $conn->prepare("INSERT INTO routes (origin_id, destination_id, bus_id, departure_time, price, route_date, duration) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iiisdss", $origin, $destination, $bus_id, $departure_time, $price, $route_date, $duration);
        
        if ($stmt->execute()) {
            $msg = "Route added successfully!";
        } else {
            $error = "Error adding route: " . $conn->error;
        }
    }
}

// Handle Delete Route
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM routes WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $msg = "Route deleted successfully!";
    } else {
        $error = "Error deleting route.";
    }
}

// Fetch helper data
$places = $conn->query("SELECT * FROM places ORDER BY place_name ASC");
$buses = $conn->query("SELECT * FROM buses ORDER BY bus_number ASC");

// Fetch Routes
$sql = "SELECT r.id, p1.place_name as origin, p2.place_name as destination, b.bus_number, r.departure_time, r.price, r.route_date, r.duration 
        FROM routes r 
        JOIN places p1 ON r.origin_id = p1.id 
        JOIN places p2 ON r.destination_id = p2.id 
        JOIN buses b ON r.bus_id = b.id
        ORDER BY r.route_date DESC, r.departure_time ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Routes</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="dashboard.php">Admin Panel</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="dashboard.php">Back to Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-4">
    <h2>Manage Routes</h2>
    
    <?php if (isset($msg)) { echo "<div class='alert alert-success'>$msg</div>"; } ?>
    <?php if (isset($error)) { echo "<div class='alert alert-danger'>$error</div>"; } ?>

    <div class="row">
        <!-- Add Route Form -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">Add New Route</div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label>Origin</label>
                            <select name="origin_id" class="form-control" required>
                                <option value="">Select Origin</option>
                                <?php 
                                $places->data_seek(0);
                                while($p = $places->fetch_assoc()) { 
                                    echo "<option value='{$p['id']}'>{$p['place_name']}</option>"; 
                                } 
                                ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Destination</label>
                            <select name="destination_id" class="form-control" required>
                                <option value="">Select Destination</option>
                                <?php 
                                $places->data_seek(0);
                                while($p = $places->fetch_assoc()) { 
                                    echo "<option value='{$p['id']}'>{$p['place_name']}</option>"; 
                                } 
                                ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Bus</label>
                            <select name="bus_id" class="form-control" required>
                                <option value="">Select Bus</option>
                                <?php 
                                while($b = $buses->fetch_assoc()) { 
                                    echo "<option value='{$b['id']}'>{$b['bus_number']} ({$b['total_seats']} seats)</option>"; 
                                } 
                                ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Route Date</label>
                            <input type="date" name="route_date" class="form-control" required min="<?php echo date('Y-m-d'); ?>">
                        </div>
                        <div class="mb-3">
                            <label>Departure Time</label>
                            <input type="time" name="departure_time" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Duration (e.g., 6 Hours)</label>
                            <input type="text" name="duration" class="form-control" placeholder="e.g. 5 Hours 30 Mins" required>
                        </div>
                        <div class="mb-3">
                            <label>Price</label>
                            <input type="number" name="price" class="form-control" step="0.01" required>
                        </div>
                        <button type="submit" name="add_route" class="btn btn-warning w-100">Add Route</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- List Routes -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Existing Routes</div>
                <div class="card-body">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Route</th>
                                <th>Bus No.</th>
                                <th>Time</th>
                                <th>Duration</th>
                                <th>Price</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result->fetch_assoc()) { ?>
                            <tr>
                                <td><?php echo $row['route_date']; ?></td>
                                <td><?php echo $row['origin'] . " -> " . $row['destination']; ?></td>
                                <td><?php echo $row['bus_number']; ?></td>
                                <td><?php echo date('H:i', strtotime($row['departure_time'])); ?></td>
                                <td><?php echo $row['duration']; ?></td>
                                <td><?php echo $row['price']; ?></td>
                                <td>
                                    <a href="edit_route.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm">Edit</a>
                                    <a href="?delete=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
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