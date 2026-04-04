<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "bus_system");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name && $email && $message) {
        $stmt = $conn->prepare(
            "INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)"
        );
        $stmt->bind_param("sss", $name, $email, $message);

        if ($stmt->execute()) {
            $success = "Your message has been sent successfully!";
        } else {
            $error = "Failed to send message.";
        }
        $stmt->close();
    } else {
        $error = "All fields are required.";
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MeroBus - Contact</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="contact.css">
</head>
<body>

<nav>
    <div class="logo">🚌 MeroBus</div>
    <div>
        <a href="index.php">Home</a>
        <a href="about.php">About</a>
        <a href="contact.php" class="active">Contact</a>
    </div>
</nav>

<section class="contact-header">
    <h1>Contact Us</h1>
    <p>We're here to help! Reach out to us anytime.</p>
</section>

<section class="contact-container">

    <div class="contact-card">
        <h2>Get in Touch</h2>

        <div class="contact-item">
            <strong>📍 Address</strong>
            <span>Kathmandu, Nepal</span>
        </div>

        <div class="contact-item">
            <strong>📞 Phone</strong>
            <span>+977 9800000000</span>
        </div>

        <div class="contact-item">
            <strong>📧 Email</strong>
            <span>support@merobus.com</span>
        </div>

        <div class="social-section">
            <h2>Follow Us On</h2>
            <div class="social-links">
                <a href="#"><i class="fab fa-facebook"></i> Facebook</a>
                <a href="#"><i class="fab fa-instagram"></i> Instagram</a>
            </div>
        </div>
    </div>

    <div class="form-card">
        <h2>Send Us a Message</h2>

        <?php if ($success): ?>
            <p style="color: green;"><?php echo $success; ?></p>
        <?php elseif ($error): ?>
            <p style="color: red;"><?php echo $error; ?></p>
        <?php endif; ?>

        <form method="POST" action="contact.php">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" placeholder="Enter your full name" required>
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="Enter your email" required>
            </div>

            <div class="form-group">
                <label>Message</label>
                <textarea name="message" placeholder="Write your message here..." required></textarea>
            </div>

            <button class="btn">Send Message</button>
        </form>
    </div>

</section>

</body>
</html>