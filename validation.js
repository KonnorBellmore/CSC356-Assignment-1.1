// Check the pilot application before allowing it to be submitted.
function validateForm() {
    // Get the form and the area used to display error messages.
    let form = document.pilotForm;
    let message = document.getElementById("message");
    let isValid = true;
    let errorMessage = "";

    // Trim removes extra spaces at the beginning and end of text.
    let pilotName = form.pilotName.value.trim();
    let pilotAge = Number(form.pilotAge.value);
    let flightYears = Number(form.flightYears.value);
    let flightCount = Number(form.flightCount.value);
    let previousExperience = form.previousExperience.value.trim();
    let reason = form.reason.value.trim();

    // Make sure the applicant entered a full name.
    if (pilotName.length < 5) {
        isValid = false;
        errorMessage = errorMessage + "Please enter your full name (at least 5 characters).<br>";
    }

    // Check that the applicant's age is reasonable for this application.
    if (pilotAge < 18 || pilotAge > 100) {
        isValid = false;
        errorMessage = errorMessage + "Age must be between 18 and 100.<br>";
    }

    // Flying experience cannot be negative or greater than the applicant's age.
    if (flightYears < 0 || flightYears > pilotAge) {
        isValid = false;
        errorMessage = errorMessage + "Please enter a valid number of years of flying experience.<br>";
    }

    // The number of flights must be zero or greater.
    if (flightCount < 0) {
        isValid = false;
        errorMessage = errorMessage + "Number of completed flights cannot be negative.<br>";
    }

    // Ask for more than a one-character aircraft description.
    if (previousExperience.length < 2) {
        isValid = false;
        errorMessage = errorMessage + "Please describe the aircraft you have flown.<br>";
    }

    // Ask for a short explanation of the applicant's interest in Mars.
    if (reason.length < 10) {
        isValid = false;
        errorMessage = errorMessage + "Please explain why you want to fly to Mars (at least 10 characters).<br>";
    }

    // Show the messages if any answers did not pass validation.
    message.innerHTML = errorMessage;
    return isValid;
}
