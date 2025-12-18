<?php
include 'auth.php';
include 'db.php';

if (!isset($_GET['id'])) {
    header("Location: manage_buses.php");
    exit();
}

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM buses WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$bus = $result->fetch_assoc();

if (!$bus) {
    echo "Bus not found!";
    exit();
}

// Handle Update
if (isset($_POST['update_bus'])) {
    $bus_number = $_POST['bus_number'];
    $bus_name = $_POST['bus_name'];
    $total_seats = $_POST['total_seats'];
    $type = $_POST['type'];

    $stmt = $conn->prepare("UPDATE buses SET bus_number=?, bus_name=?, total_seats=?, type=? WHERE id=?");
    $stmt->bind_param("ssisi", $bus_number, $bus_name, $total_seats, $type, $id);
    
    if ($stmt->execute()) {
        echo "<script>alert('Bus updated successfully!'); window.location.href='manage_buses.php';</script>";
    } else {
        $error = "Error updating bus: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Bus</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Edit Bus</div>
                <div class="card-body">
                    <?php if (isset($error)) { echo "<div class='alert alert-danger'>$error</div>"; } ?>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label>Bus Number</label>
                            <input type="text" name="bus_number" class="form-control" required value="<?php echo htmlspecialchars($bus['bus_number']); ?>">
                        </div>
                        <div class="mb-3">
                            <label>Bus Name/Operator</label>
                            <input type="text" name="bus_name" class="form-control" required value="<?php echo htmlspecialchars($bus['bus_name']); ?>">
                        </div>
                        <div class="mb-3">
                            <label>Total Seats</label>
                            <input type="number" name="total_seats" class="form-control" required value="<?php echo $bus['total_seats']; ?>">
                        </div>
                        <div class="mb-3">
                            <label>Type</label>
                            <select name="type" class="form-control">
                                <option <?php if ($bus['type'] == 'Deluxe') echo 'selected'; ?>>Deluxe</option>
                                <option <?php if ($bus['type'] == 'AC') echo 'selected'; ?>>AC</option>
                                <option <?php if ($bus['type'] == 'Suspension') echo 'selected'; ?>>Suspension</option>
                                <option <?php if ($bus['type'] == 'Normal') echo 'selected'; ?>>Normal</option>
                            </select>
                        </div>
                        <button type="submit" name="update_bus" class="btn btn-primary w-100">Update Bus</button>
                        <a href="manage_buses.php" class="btn btn-secondary w-100 mt-2">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
