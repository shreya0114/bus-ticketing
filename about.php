<?php
// About page – PHP ready
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Online Bus Ticketing System</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #ffffff;
        }

        nav {
            background: #1f73b7;
            padding:2px 5px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        nav .logo {
            color: white;
            font-size: 22px;
            font-weight: bold;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
            font-weight: 500;
        }

        nav a.active {
            text-decoration: underline;
        }

        header {
            background: #1f73b7;
            color: white;
            padding: 20px 40px;
            text-align: center;
        }

        .container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 20px;
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }

        p {
            color: #555;
            font-size: 1.1rem;
            line-height: 1.7;
        }

        .highlight-box {
            background: #ffffff;
            padding: 25px;
            border-radius: 10px;
            margin: 30px 0;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        .features {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            margin-top: 40px;
        }

        .feature-item {
            width: 260px;
            margin: 15px;
            padding: 20px;
            background: white;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0px 3px 10px rgba(0,0,0,0.1);
        }

        .feature-item h3 {
            color: #1b6caf;
            margin-bottom: 10px;
        }

        footer {
            text-align: center;
            padding: 20px;
            background: #1f73b7;
            color: white;
            margin-top: 40px;
        }
    </style>
</head>

<body>

<nav>
    <div class="logo">🚌 MeroBus</div>
    <div>
        <a href="index.php">Home</a>
        <a href="about.php" class="active">About</a>
        <a href="contact.php">Contact</a>
    </div>
</nav>

<header>
    <h1>Welcome to MeroBus - Online Bus Ticketing System</h1>
</header>

<div class="container">

    <h2>About Our Online Bus Ticketing System</h2>

    <div class="highlight-box">
        <p>
            MeroBus is a modern and user-friendly online bus ticket booking platform that helps passengers 
            book their tickets easily, safely, and quickly. Our system connects travelers with multiple 
            bus operators, offering affordable prices, verified routes, and real-time bus updates.
        </p>

        <p>
            Whether you are planning a long journey or a short trip, MeroBus ensures a smooth booking 
            experience with secure payment options and instant ticket confirmation.
        </p>
    </div>

    <h2>How It Works</h2>

    <div class="highlight-box">
        <p>Our platform is designed to be simple and fast. Here's how you can book your ticket:</p>
        <ul style="line-height: 1.8;">
            <li>Enter your travel route (From → To)</li>
            <li>Select your travel date</li>
            <li>Choose from available buses</li>
            <li>Make a secure online payment</li>
        </ul>
    </div>

    <h2>Why Choose Us?</h2>

    <div class="features">
        <div class="feature-item">
            <h3>Fast Booking</h3>
            <p>Book tickets in just a few clicks with our clean and easy interface.</p>
        </div>

        <div class="feature-item">
            <h3>Secure Payments</h3>
            <p>Multiple safe and encrypted payment methods for worry-free transactions.</p>
        </div>

        <div class="feature-item">
            <h3>Real-Time Updates</h3>
            <p>Track your bus status live and get accurate arrival times.</p>
        </div>

        <div class="feature-item">
            <h3>Customer Support</h3>
            <p>We are here to help you 24/7 with any booking issues.</p>
        </div>

        <div class="feature-item">
            <h3>Wide Route Coverage</h3>
            <p>Book tickets for routes across major cities and towns.</p>
        </div>

        <div class="feature-item">
            <h3>Best Prices</h3>
            <p>Affordable tickets with no hidden charges.</p>
        </div>
    </div>

</div>

<footer>
    © 2025 MeroBus - Online Bus Ticketing System. All Rights Reserved.
</footer>

</body>
</html>
