<?php
// Start the session to access the login information.
session_start();

// Check whether the employee has successfully logged in.
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {

    // Redirect unauthorized users to the login page.
    header("Location: login.php");
    exit();
}

// Retrieve the username from the session.
$username = $_SESSION["username"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employee Intranet - Red Horizon Tours</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <h1>Red Horizon Tours</h1>
        <nav>
            <ul>
                <li><a href="home.php">Home</a></li>
                <li><a href="application.php">Pilot Application</a></li>
                <li><a href="countdown.php">Countdown</a></li>
                <li><a href="intranet.php">Employee Intranet</a></li>
                <li><a href="logout.php">Log Out</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h2>Employee Intranet</h2>

        <!-- Display a personalized welcome message. -->
        <p>Welcome, <?php echo htmlspecialchars($username); ?>!</p>
        <p>You have successfully logged into the Red Horizon Tours
           employee intranet.</p>

        <!-- Display internal flight information. -->
        <h2>Upcoming Mission</h2>
        <p>Mission: Mars Discovery Tour</p>
        <p>Spacecraft: Red Horizon</p>
        <p>Departure Date: December 15, 2026</p>
        <p>Passengers Booked: 42 of 50</p>
        <p>Mission Status: Ready for Departure</p>

        <!-- Display important employee announcements. -->
        <h2>Employee Announcements</h2>
        <ul>
            <li>All crew members must complete preflight safety training.</li>
            <li>Report to the launch facility two hours before departure.</li>
            <li>Personal trips to Jupiter using company spacecraft are prohibited.</li>
        </ul>

    </main>

</body>
</html>