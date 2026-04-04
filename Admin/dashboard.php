<?php
include 'auth.php';
include 'db.php';

// Fetch Statistics
// Total Bookings
$bookings_res = mysqli_query($conn, "SELECT COUNT(*) as total FROM bookings WHERE status='Confirmed'");
$total_bookings = mysqli_fetch_assoc($bookings_res)['total'];

// Total Revenue
$revenue_res = mysqli_query($conn, "SELECT SUM(total_price) as total FROM bookings WHERE status='Confirmed'");
$total_revenue = mysqli_fetch_assoc($revenue_res)['total'] ?? 0;

// Total Buses
$buses_res = mysqli_query($conn, "SELECT COUNT(*) as total FROM buses");
$total_buses = mysqli_fetch_assoc($buses_res)['total'];

// Total Routes
$routes_res = mysqli_query($conn, "SELECT COUNT(*) as total FROM routes");
$total_routes = mysqli_fetch_assoc($routes_res)['total'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | MeroBus</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="admin.css">
</head>
<body>

    <!-- Sidebar -->
    <aside class="sidebar">
        <a href="dashboard.php" class="brand">
            MeroBus<span style="color:#3b82f6;">.</span>
        </a>
        
        <ul class="nav-links">
            <li><a href="dashboard.php" class="active"><span class="material-icons">dashboard</span> <span>Dashboard</span></a></li>
            <li><a href="manage_users.php"><span class="material-icons">people</span> <span>Manage Users</span></a></li>
            <li><a href="manage_places.php"><span class="material-icons">place</span> <span>Manage Places</span></a></li>
            <li><a href="manage_buses.php"><span class="material-icons">directions_bus</span> <span>Manage Buses</span></a></li>
            <li><a href="manage_routes.php"><span class="material-icons">alt_route</span> <span>Manage Routes</span></a></li>
            <li><a href="manage_refunds.php"><span class="material-icons">assignment_return</span> <span>Manage Refunds</span></a></li>
            <li><a href="messages.php"><span class="material-icons">mail</span><span>Contact Messages</span></a></li>
            <li><a href="add_admin.php"><span class="material-icons">person_add</span> <span>Add Admin</span></a></li>
            <li style="margin-top: auto; padding-top: 20px;"><a href="logout.php"><span class="material-icons">logout</span> <span>Logout</span></a></li>
        </ul>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        
        <div class="top-bar">
            <h1 class="page-title">Dashboard Overview</h1>
            <div class="admin-profile">
                <span class="material-icons">account_circle</span>
                <span><?php echo htmlspecialchars($_SESSION['admin_email']); ?></span>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid">
            
            <div class="stat-card">
                <div class="stat-icon bg-blue">
                    <span class="material-icons">book_online</span>
                </div>
                <div class="stat-info">
                    <h3><?php echo $total_bookings; ?></h3>
                    <p>Total Bookings</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon bg-green">
                    <span class="material-icons">payments</span>
                </div>
                <div class="stat-info">
                    <h3>Rs. <?php echo number_format($total_revenue); ?></h3>
                    <p>Total Revenue</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon bg-purple">
                    <span class="material-icons">directions_bus_filled</span>
                </div>
                <div class="stat-info">
                    <h3><?php echo $total_buses; ?></h3>
                    <p>Active Buses</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon bg-orange">
                    <span class="material-icons">map</span>
                </div>
                <div class="stat-info">
                    <h3><?php echo $total_routes; ?></h3>
                    <p>Total Routes</p>
                </div>
            </div>

        </div>

        <!-- Quick Links / Management Section -->
        <h2 style="font-size: 18px; color: #334155; margin-bottom: 20px;">Quick Actions</h2>
        
        <div class="manage-grid">
            <a href="manage_places.php" style="text-decoration:none;">
                <div class="stat-card" style="cursor:pointer; transition: transform 0.2s;">
                    <span class="material-icons" style="font-size:32px; color:#3b82f6;">add_location_alt</span>
                    <div>
                        <h4 style="margin:0; color:#1e293b;">Manage Places</h4>
                        <p style="margin:5px 0 0; font-size:13px; color:#64748b;">Add or remove cities</p>
                    </div>
                </div>
            </a>

            <a href="manage_buses.php" style="text-decoration:none;">
                <div class="stat-card" style="cursor:pointer; transition: transform 0.2s;">
                    <span class="material-icons" style="font-size:32px; color:#10b981;">airport_shuttle</span>
                    <div>
                        <h4 style="margin:0; color:#1e293b;">Manage Buses</h4>
                        <p style="margin:5px 0 0; font-size:13px; color:#64748b;">Update bus fleet</p>
                    </div>
                </div>
            </a>

            <a href="manage_routes.php" style="text-decoration:none;">
                <div class="stat-card" style="cursor:pointer; transition: transform 0.2s;">
                    <span class="material-icons" style="font-size:32px; color:#f97316;">timeline</span>
                    <div>
                        <h4 style="margin:0; color:#1e293b;">Manage Routes</h4>
                        <p style="margin:5px 0 0; font-size:13px; color:#64748b;">Schedule trips</p>
                    </div>
                </div>
            </a>
        </div>

        <!-- Recent Bookings Table -->
        <h2 style="font-size: 18px; color: #334155; margin: 40px 0 20px;">Recent Bookings</h2>
        
        <div style="background: white; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); overflow: hidden;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead style="background: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                    <tr>
                        <th style="padding: 15px 20px; text-align: left; font-size: 13px; color: #64748b; font-weight: 600;">ID</th>
                        <th style="padding: 15px 20px; text-align: left; font-size: 13px; color: #64748b; font-weight: 600;">Passenger</th>
                        <th style="padding: 15px 20px; text-align: left; font-size: 13px; color: #64748b; font-weight: 600;">Contact</th>
                        <th style="padding: 15px 20px; text-align: left; font-size: 13px; color: #64748b; font-weight: 600;">Route</th>
                        <th style="padding: 15px 20px; text-align: left; font-size: 13px; color: #64748b; font-weight: 600;">Seats</th>
                        <th style="padding: 15px 20px; text-align: left; font-size: 13px; color: #64748b; font-weight: 600;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $recents_sql = "SELECT bk.id, bk.passenger_name, bk.passenger_mobile, bk.seat_numbers, bk.status, 
                                           p1.place_name as origin, p2.place_name as destination 
                                    FROM bookings bk
                                    JOIN routes r ON bk.route_id = r.id
                                    JOIN places p1 ON r.origin_id = p1.id
                                    JOIN places p2 ON r.destination_id = p2.id
                                    ORDER BY bk.id DESC LIMIT 10";
                    $recents = mysqli_query($conn, $recents_sql);
                    
                    if(mysqli_num_rows($recents) > 0) {
                        while($row = mysqli_fetch_assoc($recents)) {
                            if ($row['status'] == 'Confirmed') {
                                $status_color = '#10b981';
                            } elseif ($row['status'] == 'Pending' || $row['status'] == 'Refund Requested') {
                                $status_color = '#f59e0b';
                            } elseif ($row['status'] == 'Refunded') {
                                $status_color = '#64748b';
                            } elseif ($row['status'] == 'Refund Rejected') {
                                $status_color = '#ef4444';
                            } else {
                                $status_color = '#ef4444';
                            }
                            echo "<tr style='border-bottom: 1px solid #f1f5f9;'>
                                    <td style='padding: 15px 20px; color: #334155;'>#{$row['id']}</td>
                                    <td style='padding: 15px 20px; color: #334155; font-weight: 500;'>{$row['passenger_name']}</td>
                                    <td style='padding: 15px 20px; color: #64748b;'>{$row['passenger_mobile']}</td>
                                    <td style='padding: 15px 20px; color: #334155;'>{$row['origin']} → {$row['destination']}</td>
                                    <td style='padding: 15px 20px; color: #64748b;'>{$row['seat_numbers']}</td>
                                    <td style='padding: 15px 20px;'>
                                        <span style='background: {$status_color}; color: white; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 500;'>{$row['status']}</span>
                                    </td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6' style='padding: 20px; text-align: center; color: #64748b;'>No bookings found</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

    </main>

                </body>
                </html>
