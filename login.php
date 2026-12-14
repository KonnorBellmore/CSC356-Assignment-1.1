<?php
// Start the session to keep track of the logged-in user.
session_start();

// Include the database connection.
require_once "dbconnection.php";

// Create an empty error message.
$error = "";

// Check whether the login form has been submitted.
if (isset($_POST["username"]) && isset($_POST["password"])) {

    // Retrieve the information entered by the user.
    $username = $_POST["username"];
    $password = $_POST["password"];

    // Search the database for the username.
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username");
    $stmt->execute(["username" => $username]);

    // Retrieve the matching user record.
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    // Verify that the username and password are correct.
    if ($row && password_verify($password, $row["password"])) {

        // Regenerate the session ID for security.
        session_regenerate_id(true);

        // Store a flag indicating a successful login.
        $_SESSION["loggedin"] = true;
        $_SESSION["username"] = $username;

        // Redirect the employee to the intranet page.
        header("Location: intranet.php");
        exit();

    } else {
        // Display an error if the credentials are incorrect.
        $error = "Invalid user ID or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employee Login - Red Horizon Tours</title>
    <link rel="stylesheet" href="style.css">
    <script src="loginvalidation.js" defer></script>
</head>
<body>

    <header>
        <h1>Red Horizon Tours</h1>
        <nav>
            <ul>
                <li><a href="home.php">Home</a></li>
                <li><a href="application.php">Pilot Application</a></li>
                <li><a href="countdown.php">Countdown</a></li>
                <li><a href="login.php">Employee Login</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h2>Employee Login</h2>
        <p>Welcome to Red Horizon Tours employee services.
           Please log in to access the employee intranet.</p>

        <!-- Display any login error messages. -->
        <p><?php echo htmlspecialchars($error); ?></p>

        <!-- Employee login form. -->
        <form method="post" action="login.php"
              onsubmit="return validateLogin()">

            <label for="username">User ID:</label>
            <input type="text" id="username" name="username">

            <label for="password">Password:</label>
            <input type="password" id="password" name="password">

            <button type="submit">Log In</button>

        </form>
    </main>

</body>
</html>