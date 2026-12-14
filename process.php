<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Red Horizon Tours - Application Received</title>
    <!-- Use the same CSS for a consistent appearance -->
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
        <li><a href="tours.php">Mars Tours</a></li>
        <li><a href="login.php">Employee Login</a></li>
    </ul>
</nav>

    </header>
    <main>
        <?php
        // Check whether the form was submitted using POST.
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            // Display the submitted name as a simple test of PHP form processing.
            // htmlspecialchars prevents the name from being interpreted as HTML.
            echo "<h2>Application Received!</h2>";
            echo "<p>Thank you for applying, " . htmlspecialchars($_POST["pilotName"] ?? "") . ".</p>";
            echo "<p>Your application has been submitted for review.</p>";
        } else {
            // Display this message if the page is opened without submitting the form.
            echo "<p>Please submit your application using the pilot application page.</p>";
        }
        ?>
    </main>
</body>
</html>
