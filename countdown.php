<?php
// Set the time zone to Arizona
date_default_timezone_set("America/Phoenix");

// Set the departure date for the next trip to Mars
$departureDate = "2026-12-15 12:30:00";

// Convert the departure date to a Unix timestamp
$departureTime = strtotime($departureDate);

// Get the current time
$now = time();

// Calculate how many seconds remain until departure
$secondsLeft = $departureTime - $now;

// Values representing seconds in a minute, hour, and day
$MINUTE = 60;
$HOUR = 3600;
$DAY = 86400;

// Determine the appropriate message based on time remaining
if ($secondsLeft <= 0) {
    $message = "The shuttle has departed for Mars!";
    $secondsLeft = 0;
} elseif ($secondsLeft < $DAY) {
    $message = "Head to the launch pad!";
} elseif ($secondsLeft < 7 * $DAY) {
    $message = "Pack your bags! Departure is approaching.";
} elseif ($secondsLeft < 14 * $DAY) {
    $message = "It's almost time for your adventure!";
} else {
    $message = "There is still plenty of time to prepare for your trip.";
}

// Calculate the remaining days, hours, and minutes
$days = floor($secondsLeft / $DAY);
$hours = floor(($secondsLeft % $DAY) / $HOUR);
$minutes = floor(($secondsLeft % $HOUR) / $MINUTE);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Red Horizon Tours - Countdown</title>

    <!-- Link to the shared stylesheet -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <h1>Red Horizon Tours</h1>

        <!-- Navigation menu -->
<nav>
    <ul>
        <li><a href="home.php">Home</a></li>
        <li><a href="application.php">Pilot Application</a></li>
        <li><a href="countdown.php">Countdown</a></li>
        <li><a href="tours.php">Mars Tours</a></li>
        <li><a href="login.php">Employee Login</a></li>
    </ul>
</nav>

    </header>

    <main>
        <h2>Next Departure to Mars</h2>

        <p>Your next adventure is just around the corner.</p>

        <!-- Display the scheduled departure date -->
        <p>
            Departure:
            <?php echo date("F j, Y", $departureTime); ?>
            at
            <?php echo date("g:i A", $departureTime); ?>
            Arizona Time
        </p>

        <!-- Display the remaining time -->
        <div class="countdown">
            <h2>
                <?php echo $days; ?> Days
                <?php echo $hours; ?> Hours
                <?php echo $minutes; ?> Minutes
            </h2>
        </div>

        <!-- Display the message determined by PHP -->
        <p><?php echo $message; ?></p>

        <p>The countdown updates automatically every minute.</p>
    </main>

    <!-- Link to the countdown JavaScript file -->
    <script src="countdown.js"></script>

</body>
</html>
