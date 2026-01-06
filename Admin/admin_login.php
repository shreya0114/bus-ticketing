<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | MeroBus</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="admin_login.css">
</head>
<body>

<div class="login-container">
    <div class="brand">
        <span class="material-icons">directions_bus</span> MeroBus<span>Admin</span>
    </div>
    <h4>Sign in to manage your fleet</h4>

    <form method="POST" action="login_process.php">
        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" class="form-control" placeholder="admin@example.com" required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
        </div>

        <button class="btn-login">Sign In</button>
    </form>
</div>

</body>
</html>
