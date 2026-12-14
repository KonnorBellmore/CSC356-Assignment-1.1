<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Red Horizon Tours - Pilot Application</title>
    <!-- Link to the same CSS used by the home page -->
    <link rel="stylesheet" href="style.css">
    <!-- External JavaScript file checks the form before submission -->
    <script src="validation.js"></script>
</head>
<body>
    <header>
        <h1>Red Horizon Tours</h1>
        <!-- Navigation stays consistent across the site -->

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
        <h2>Apply to Become a Mars Pilot</h2>
        <p>Help us bring the first tourists to Mars! Complete the application below.</p>

        <!-- POST sends the answers to the separate PHP processing page.
             Returning false from validateForm stops the submission. -->
        <form name="pilotForm" id="pilotForm" method="post" action="process.php" onsubmit="return validateForm();">
            <!-- Question 1: applicant name -->
            <div class="formRow">
                <label for="pilotName">Full name:</label>
                <input type="text" id="pilotName" name="pilotName" required>
            </div>

            <!-- Question 2: applicant age -->
            <div class="formRow">
                <label for="pilotAge">Age:</label>
                <input type="number" id="pilotAge" name="pilotAge" required>
            </div>

            <!-- Question 3: flying experience -->
            <div class="formRow">
                <label for="flightYears">Years of flying experience:</label>
                <input type="number" id="flightYears" name="flightYears" required>
            </div>

            <!-- Question 4: number of completed flights -->
            <div class="formRow">
                <label for="flightCount">Number of flights completed:</label>
                <input type="number" id="flightCount" name="flightCount" required>
            </div>

            <!-- Question 5: previous flying experience -->
            <div class="formRow">
                <label for="previousExperience">What types of aircraft have you flown?</label>
                <input type="text" id="previousExperience" name="previousExperience" required>
            </div>

            <!-- Question 6: motivation -->
            <div class="formRow">
                <label for="reason">Why do you want to fly to Mars?</label>
                <textarea id="reason" name="reason" rows="4" required></textarea>
            </div>

            <!-- JavaScript writes helpful error messages here -->
            <div id="message"></div>

            <div class="formRow">
                <button type="submit">Submit Application</button>
            </div>
        </form>
    </main>
</body>
</html>
