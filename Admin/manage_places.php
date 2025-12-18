<?php
include 'auth.php';
include 'db.php';

// Handle Add Place
if (isset($_POST['add_place'])) {
    $place_name = trim($_POST['place_name']);
    if (!empty($place_name)) {
        $stmt = $conn->prepare("INSERT INTO places (place_name) VALUES (?)");
        $stmt->bind_param("s", $place_name);
        if ($stmt->execute()) {
            $msg = "Place added successfully!";
        } else {
            $error = "Error adding place: " . $conn->error;
        }
    }
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM places WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $msg = "Place deleted successfully!";
    } else {
        $error = "Error deleting place. It might be linked to existing routes.";
    }
}

// Fetch Places
$result = $conn->query("SELECT * FROM places ORDER BY place_name ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Places</title>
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
    <h2>Manage Places</h2>
    
    <?php if (isset($msg)) { echo "<div class='alert alert-success'>$msg</div>"; } ?>
    <?php if (isset($error)) { echo "<div class='alert alert-danger'>$error</div>"; } ?>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Add New Place</div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label>Place Name</label>
                            <input type="text" name="place_name" class="form-control" required placeholder="e.g. Kathmandu">
                        </div>
                        <button type="submit" name="add_place" class="btn btn-primary">Add Place</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Existing Places</div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Place Name</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result->fetch_assoc()) { ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo htmlspecialchars($row['place_name']); ?></td>
                                <td>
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
