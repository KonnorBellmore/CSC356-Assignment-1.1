
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Mars Tours - Red Horizon Tours</title>

    <!-- Link to the existing website stylesheet. -->
    <link rel="stylesheet" href="style.css">

    <!-- Import the jQuery library. -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Link to the external JavaScript file. -->
    <script src="tours.js" defer></script>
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
        <h2>Upcoming Mars Tours</h2>
        <p>Explore our upcoming missions and discover your next adventure!</p>

        <!-- Display the Mars Discovery Tour. -->
        <section class="tour">
            <h2>Mars Discovery Tour</h2>
            <p>Departure: December 15, 2026</p>
            <button class="tour-button">View Tour Details</button>
            <div class="tour-details">
                <p>Spacecraft: Red Horizon</p>
                <p>Discover the incredible landscapes of the Red Planet.</p>
            </div>
        </section>

        <!-- Display the Red Planet Adventure. -->
        <section class="tour">
            <h2>Red Planet Adventure</h2>
            <p>Departure: January 20, 2027</p>
            <button class="tour-button">View Tour Details</button>
            <div class="tour-details">
                <p>Spacecraft: Odyssey</p>
                <p>Experience an exciting adventure across the Martian surface.</p>
            </div>
        </section>

        <!-- Display the Olympus Mons Expedition. -->
        <section class="tour">
            <h2>Olympus Mons Expedition</h2>
            <p>Departure: February 15, 2027</p>
            <button class="tour-button">View Tour Details</button>
            <div class="tour-details">
                <p>Spacecraft: Phoenix</p>
                <p>Explore the largest volcano in our solar system.</p>
            </div>
        </section>

        <!-- Display the Mars Explorer Tour. -->
        <section class="tour">
            <h2>Mars Explorer Tour</h2>
            <p>Departure: March 10, 2027</p>
            <button class="tour-button">View Tour Details</button>
            <div class="tour-details">
                <p>Spacecraft: Venture</p>
                <p>Discover remote regions of Mars on an unforgettable expedition.</p>
            </div>
        </section>

        <!-- Display the Martian Sunset Tour. -->
        <section class="tour">
            <h2>Martian Sunset Tour</h2>
            <p>Departure: April 25, 2027</p>
            <button class="tour-button">View Tour Details</button>
            <div class="tour-details">
                <p>Spacecraft: Red Horizon</p>
                <p>Experience the beautiful blue sunsets of Mars.</p>
            </div>
        </section>
    </main>
</body>
</html>
