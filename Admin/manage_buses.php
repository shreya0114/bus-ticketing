<?php
include 'auth.php';
include 'db.php';

// Handle Add Bus
if (isset($_POST['add_bus'])) {
    $bus_number = $_POST['bus_number'];
    $bus_name = $_POST['bus_name'];
    $total_seats = $_POST['total_seats'];
    $type = $_POST['type'];

    $sql = "INSERT INTO buses (bus_number, bus_name, total_seats, type) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssis", $bus_number, $bus_name, $total_seats, $type);
    
    if ($stmt->execute()) {
        $msg = "Bus added successfully!";
    } else {
        $error = "Error adding bus: " . $conn->error;
    }
}

// Handle Delete Bus
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM buses WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $msg = "Bus deleted successfully!";
    } else {
        $error = "Error deleting bus. It might be assigned to a route.";
    }
}

// Fetch Buses
$result = $conn->query("SELECT * FROM buses");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Buses</title>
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
    <h2>Manage Buses</h2>
    
    <?php if (isset($msg)) { echo "<div class='alert alert-success'>$msg</div>"; } ?>
    <?php if (isset($error)) { echo "<div class='alert alert-danger'>$error</div>"; } ?>

    <div class="row">
        <!-- Add Bus Form -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">Add New Bus</div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label>Bus Number</label>
                            <input type="text" name="bus_number" class="form-control" required placeholder="e.g. BA 1 KHA 1234">
                        </div>
                        <div class="mb-3">
                            <label>Bus Name/Operator</label>
                            <input type="text" name="bus_name" class="form-control" required placeholder="e.g. Sajha Yatayat">
                        </div>
                        <div class="mb-3">
                            <label>Total Seats</label>
                            <input type="number" name="total_seats" class="form-control" required value="30">
                        </div>
                        <div class="mb-3">
                            <label>Type</label>
                            <select name="type" class="form-control">
                                <option>Deluxe</option>
                                <option>AC</option>
                                <option>Suspension</option>
                                <option>Normal</option>
                            </select>
                        </div>
                        <button type="submit" name="add_bus" class="btn btn-success w-100">Add Bus</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Existing Buses</div>
                <div class="card-body">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Bus No.</th>
                                <th>Name</th>
                                <th>Seats</th>
                                <th>Type</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result->fetch_assoc()) { ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo htmlspecialchars($row['bus_number']); ?></td>
                                <td><?php echo htmlspecialchars($row['bus_name']); ?></td>
                                <td><?php echo $row['total_seats']; ?></td>
                                <td><?php echo $row['type']; ?></td>
                                <td>
                                    <a href="edit_bus.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm">Edit</a>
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
