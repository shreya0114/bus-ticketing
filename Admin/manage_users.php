<?php
include 'auth.php';
include 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Users | MeroBus Admin</title>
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
            <li><a href="manage_users.php" class="active"><span class="material-icons">people</span> <span>Manage Users</span></a></li>
            <li><a href="manage_places.php"><span class="material-icons">place</span> <span>Manage Places</span></a></li>
            <li><a href="manage_buses.php"><span class="material-icons">directions_bus</span> <span>Manage Buses</span></a></li>
            <li><a href="manage_routes.php"><span class="material-icons">alt_route</span> <span>Manage Routes</span></a></li>
            <li><a href="add_admin.php"><span class="material-icons">person_add</span> <span>Add Admin</span></a></li>
            <li style="margin-top: auto; padding-top: 20px;"><a href="logout.php"><span class="material-icons">logout</span> <span>Logout</span></a></li>
        </ul>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <div class="top-bar">
            <h1 class="page-title">Manage Users</h1>
            <div class="admin-profile">
                <span class="material-icons">account_circle</span>
                <span><?php echo htmlspecialchars($_SESSION['admin_email']); ?></span>
            </div>
        </div>

        <div style="background: white; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); padding: 20px;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 2px solid #f1f5f9;">
                        <th style="text-align: left; padding: 15px; color: #64748b;">ID</th>
                        <th style="text-align: left; padding: 15px; color: #64748b;">Full Name</th>
                        <th style="text-align: left; padding: 15px; color: #64748b;">Email</th>
                        <th style="text-align: left; padding: 15px; color: #64748b;">Phone</th>
                        <th style="text-align: left; padding: 15px; color: #64748b;">Reg. Date</th>
                        <th style="text-align: left; padding: 15px; color: #64748b;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
                    while($row = mysqli_fetch_assoc($result)) {
                        echo "<tr style='border-bottom: 1px solid #f1f5f9;'>
                            <td style='padding: 15px; font-weight: 500;'>#{$row['id']}</td>
                            <td style='padding: 15px;'>{$row['fullname']}</td>
                            <td style='padding: 15px;'>{$row['email']}</td>
                            <td style='padding: 15px;'>{$row['phone']}</td>
                            <td style='padding: 15px; color: #64748b;'>{$row['reg_date']}</td>
                            <td style='padding: 15px;'>
                                <a href='edit_user.php?id={$row['id']}' style='color: #2563eb; margin-right: 15px; text-decoration: none; font-weight: 600;'>Edit</a>
                                <a href='delete_user.php?id={$row['id']}' style='color: #dc2626; text-decoration: none; font-weight: 600;' onclick='return confirm(\"Are you sure you want to delete this user? This will also delete their bookings.\");'>Delete</a>
                            </td>
                        </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>
