<?php
include 'session_setup.php';
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please login first'); window.location.href='login.html';</script>";
    exit();
}

$user_id = $_SESSION['user_id'];
$sql = "SELECT bk.*, r.departure_time, b.bus_number, b.bus_name, p1.place_name as origin, p2.place_name as destination,
               rf.status AS refund_status
        FROM bookings bk 
        JOIN routes r ON bk.route_id = r.id 
        JOIN buses b ON r.bus_id = b.id 
        JOIN places p1 ON r.origin_id = p1.id 
        JOIN places p2 ON r.destination_id = p2.id 
        LEFT JOIN refunds rf ON rf.booking_id = bk.id
        WHERE bk.user_id = ? 
        ORDER BY bk.booking_date DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
  <title>My Dashboard</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="#">MeroBus Dashboard</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Book Tickets</a></li>
        <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-4">
  <h2>Welcome, <?php echo htmlspecialchars($_SESSION['fullname']); ?>!</h2>
  <p>Here are your booked tickets.</p>

  <?php if ($result->num_rows > 0): ?>
  <div class="card">
      <div class="card-header">My Bookings</div>
      <div class="card-body">
          <table class="table table-bordered table-striped">
              <thead>
                  <tr>
                      <th>Booking ID</th>
                      <th>Route</th>
                      <th>Bus Info</th>
                      <th>Journey Date</th>
                      <th>Departure</th>
                      <th>Seats</th>
                      <th>Passenger</th>
                      <th>Amount</th>
                      <th>Status</th>
                      <th>Action</th>
                  </tr>
              </thead>
              <tbody>
                  <?php while($row = $result->fetch_assoc()): ?>
                  <tr>
                      <td>#<?php echo $row['id']; ?></td>
                      <td><?php echo $row['origin'] . " -> " . $row['destination']; ?></td>
                      <td><?php echo $row['bus_name'] . " (" . $row['bus_number'] . ")"; ?></td>
                      <td><?php echo $row['journey_date']; ?></td>
                      <td><?php echo date('H:i', strtotime($row['departure_time'])); ?></td>
                      <td><?php echo $row['seat_numbers']; ?></td>
                      <td>
                          <?php echo htmlspecialchars($row['passenger_name']); ?><br>
                          <small><?php echo $row['passenger_mobile']; ?></small>
                      </td>
                      <td>Rs. <?php echo $row['total_price']; ?></td>
                      <td>
                          <?php
                              $status = $row['status'];
                              $badge = 'secondary';
                              if ($status === 'Confirmed') $badge = 'success';
                              elseif ($status === 'Pending' || $status === 'Refund Requested') $badge = 'warning';
                              elseif ($status === 'Refunded') $badge = 'dark';
                              elseif ($status === 'Refund Rejected') $badge = 'danger';
                          ?>
                          <span class="badge bg-<?php echo $badge; ?>">
                              <?php echo $status; ?>
                          </span>
                          <?php if (!empty($row['refund_status'])): ?>
                              <span class="badge bg-info ms-1"><?php echo htmlspecialchars($row['refund_status']); ?></span>
                          <?php endif; ?>
                      </td>
                      <td>
                          <a href="ticket.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm mb-1" target="_blank">View Ticket</a>
                          <?php
                              $today = date('Y-m-d');
                              $eligible = ($row['status'] === 'Confirmed' && $row['journey_date'] > $today && empty($row['refund_status']));
                          ?>
                          <?php if ($eligible): ?>
                              <form action="refund_request.php" method="POST" class="d-inline" onsubmit="return confirmRefund(this);">
                                  <input type="hidden" name="booking_id" value="<?php echo $row['id']; ?>">
                                  <input type="hidden" name="reason" value="">
                                  <button type="submit" class="btn btn-outline-danger btn-sm">Request Refund</button>
                              </form>
                          <?php endif; ?>
                      </td>
                  </tr>
                  <?php endwhile; ?>
              </tbody>
          </table>
      </div>
  </div>
  <?php else: ?>
      <div class="alert alert-info">You haven't booked any tickets yet. <a href="index.php">Book now</a>.</div>
  <?php endif; ?>

</div>

<script>
function confirmRefund(form) {
  const reason = prompt("Reason for refund (optional):", "");
  if (reason === null) return false;
  form.reason.value = reason;
  return confirm("Submit this refund request?");
}
</script>

</body>
</html>
