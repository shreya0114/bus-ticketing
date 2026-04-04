<?php
session_start();

// Admin auth check
if (!isset($_SESSION['admin_email'])) {
    header("Location: admin_login.php");
    exit();
}

// Database connection
$conn = new mysqli("localhost", "root", "", "bus_system");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle delete
if (isset($_POST['delete_id'])) {
    $id = (int)$_POST['delete_id'];
    $stmt = $conn->prepare("DELETE FROM contact_messages WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: messages.php");
    exit();
}

// Handle toggle status
if (isset($_POST['toggle_id'])) {
    $id = (int)$_POST['toggle_id'];
    $stmt = $conn->prepare("SELECT status FROM contact_messages WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($row = $res->fetch_assoc()) {
        $newStatus = ($row['status'] === 'Read') ? 'Unread' : 'Read';
        $up = $conn->prepare("UPDATE contact_messages SET status=? WHERE id=?");
        $up->bind_param("si", $newStatus, $id);
        $up->execute();
        $up->close();
    }
    $stmt->close();
    header("Location: messages.php");
    exit();
}

// Fetch messages
$result = $conn->query("SELECT * FROM contact_messages ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin - Contact Messages</title>
    <style>
        table { width:100%; border-collapse:collapse; }
        th, td { padding:8px; border:1px solid #ccc; }
        th { background:#007bff; color:white; }
        .read { color:green; font-weight:bold; }
        .unread { color:red; font-weight:bold; }
        button { background:#007bff; color:white; border:none; padding:4px 8px; cursor:pointer; border-radius:3px; }
        button:hover { background:#0056b3; }
        form { display:inline; }
    </style>
</head>
<body>

<h2>Contact Messages</h2>

<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Message</th>
    <th>Status</th>
    <th>Date</th>
    <th>Actions</th>
</tr>

<?php while ($row = $result->fetch_assoc()): ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= htmlspecialchars($row['name']) ?></td>
    <td><?= htmlspecialchars($row['email']) ?></td>
    <td><?= htmlspecialchars($row['message']) ?></td>
    <td class="<?= $row['status'] === 'Read' ? 'read' : 'unread' ?>">
        <?= $row['status'] ?>
    </td>
    <td><?= $row['created_at'] ?></td>
    <td>
        <form method="POST">
            <input type="hidden" name="toggle_id" value="<?= $row['id'] ?>">
            <button type="submit"><?= $row['status'] === 'Read' ? 'Unread' : 'Read' ?></button>
        </form>

        <form method="POST" onsubmit="return confirm('Delete this message?');">
            <input type="hidden" name="delete_id" value="<?= $row['id'] ?>">
            <button type="submit">Delete</button>
        </form>
    </td>
</tr>
<?php endwhile; ?>
</table>

</body>
</html>