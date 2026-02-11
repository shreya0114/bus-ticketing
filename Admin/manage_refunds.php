<?php
include 'auth.php';
include 'db.php';

$sql = "SELECT rf.id AS refund_id, rf.booking_id, rf.reason, rf.status AS refund_status, rf.requested_at,
               bk.journey_date, bk.total_price, bk.seat_numbers, bk.status AS booking_status,
               u.fullname, u.email, u.phone,
               p1.place_name AS origin, p2.place_name AS destination
        FROM refunds rf
        JOIN bookings bk ON rf.booking_id = bk.id
        JOIN users u ON rf.user_id = u.id
        JOIN routes r ON bk.route_id = r.id
        JOIN places p1 ON r.origin_id = p1.id
        JOIN places p2 ON r.destination_id = p2.id
        ORDER BY rf.requested_at DESC";

$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Refunds | MeroBus Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="admin.css">
</head>
<body>

    <aside class="sidebar">
        <a href="dashboard.php" class="brand">
            MeroBus<span style="color:#3b82f6;">.</span>
        </a>
        
        <ul class="nav-links">
            <li><a href="dashboard.php"><span class="material-icons">dashboard</span> <span>Dashboard</span></a></li>
            <li><a href="manage_users.php"><span class="material-icons">people</span> <span>Manage Users</span></a></li>
            <li><a href="manage_places.php"><span class="material-icons">place</span> <span>Manage Places</span></a></li>
            <li><a href="manage_buses.php"><span class="material-icons">directions_bus</span> <span>Manage Buses</span></a></li>
            <li><a href="manage_routes.php"><span class="material-icons">alt_route</span> <span>Manage Routes</span></a></li>
            <li><a href="manage_refunds.php" class="active"><span class="material-icons">assignment_return</span> <span>Manage Refunds</span></a></li>
            <li><a href="add_admin.php"><span class="material-icons">person_add</span> <span>Add Admin</span></a></li>
            <li style="margin-top: auto; padding-top: 20px;"><a href="logout.php"><span class="material-icons">logout</span> <span>Logout</span></a></li>
        </ul>
    </aside>

    <main class="main-content">
        <div class="top-bar">
            <h1 class="page-title">Refund Requests</h1>
            <div class="admin-profile">
                <span class="material-icons">account_circle</span>
                <span><?php echo htmlspecialchars($_SESSION['admin_email']); ?></span>
            </div>
        </div>

        <div style="background: white; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); overflow: hidden;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead style="background: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                    <tr>
                        <th style="padding: 15px 20px; text-align: left; font-size: 13px; color: #64748b; font-weight: 600;">Refund ID</th>
                        <th style="padding: 15px 20px; text-align: left; font-size: 13px; color: #64748b; font-weight: 600;">Booking</th>
                        <th style="padding: 15px 20px; text-align: left; font-size: 13px; color: #64748b; font-weight: 600;">Passenger</th>
                        <th style="padding: 15px 20px; text-align: left; font-size: 13px; color: #64748b; font-weight: 600;">Route</th>
                        <th style="padding: 15px 20px; text-align: left; font-size: 13px; color: #64748b; font-weight: 600;">Journey</th>
                        <th style="padding: 15px 20px; text-align: left; font-size: 13px; color: #64748b; font-weight: 600;">Amount</th>
                        <th style="padding: 15px 20px; text-align: left; font-size: 13px; color: #64748b; font-weight: 600;">Reason</th>
                        <th style="padding: 15px 20px; text-align: left; font-size: 13px; color: #64748b; font-weight: 600;">Status</th>
                        <th style="padding: 15px 20px; text-align: left; font-size: 13px; color: #64748b; font-weight: 600;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && mysqli_num_rows($result) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                            <?php
                                $status = $row['refund_status'];
                                $status_color = ($status == 'Pending') ? '#f59e0b' : (($status == 'Approved') ? '#10b981' : '#ef4444');
                            ?>
                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                <td style="padding: 15px 20px; color: #334155;">#<?php echo $row['refund_id']; ?></td>
                                <td style="padding: 15px 20px; color: #334155;">#<?php echo $row['booking_id']; ?></td>
                                <td style="padding: 15px 20px; color: #334155;">
                                    <?php echo htmlspecialchars($row['fullname']); ?><br>
                                    <small style="color:#64748b;"><?php echo htmlspecialchars($row['phone']); ?></small>
                                </td>
                                <td style="padding: 15px 20px; color: #334155;"><?php echo htmlspecialchars($row['origin']); ?> → <?php echo htmlspecialchars($row['destination']); ?></td>
                                <td style="padding: 15px 20px; color: #334155;"><?php echo htmlspecialchars($row['journey_date']); ?></td>
                                <td style="padding: 15px 20px; color: #334155;">Rs. <?php echo htmlspecialchars($row['total_price']); ?></td>
                                <td style="padding: 15px 20px; color: #64748b;"><?php echo htmlspecialchars($row['reason'] ?: '—'); ?></td>
                                <td style="padding: 15px 20px;">
                                    <span style="background: <?php echo $status_color; ?>; color: white; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 500;"><?php echo htmlspecialchars($status); ?></span>
                                </td>
                                <td style="padding: 15px 20px;">
                                    <?php if ($status == 'Pending'): ?>
                                        <form method="POST" action="process_refund.php" style="display:inline;">
                                            <input type="hidden" name="refund_id" value="<?php echo $row['refund_id']; ?>">
                                            <input type="hidden" name="action" value="approve">
                                            <button type="submit" style="background:#10b981; color:white; border:none; padding:6px 10px; border-radius:6px; cursor:pointer;">Approve</button>
                                        </form>
                                        <form method="POST" action="process_refund.php" style="display:inline;">
                                            <input type="hidden" name="refund_id" value="<?php echo $row['refund_id']; ?>">
                                            <input type="hidden" name="action" value="reject">
                                            <button type="submit" style="background:#ef4444; color:white; border:none; padding:6px 10px; border-radius:6px; cursor:pointer;">Reject</button>
                                        </form>
                                    <?php else: ?>
                                        <span style="color:#64748b;">Processed</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9" style="padding: 20px; text-align: center; color: #64748b;">No refund requests found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>
