// Validate the employee login form before submitting it.
function validateLogin() {

    // Retrieve the values entered by the user.
    let username = document.getElementById("username").value;
    let password = document.getElementById("password").value;

    // Check whether the user ID is empty.
    if (username.trim() === "") {
        alert("Please enter your user ID.");
        return false;
    }

    // Check whether the password is empty.
    if (password.trim() === "") {
        alert("Please enter your password.");
        return false;
    }

    // Allow the form to submit if both fields are completed.
    return true;
}