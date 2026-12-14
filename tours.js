
// Wait until the HTML document has finished loading.
$(document).ready(function () {

    // Hide all tour details when the page first loads.
    $(".tour-details").hide();

    // Run this function when a tour button is clicked.
    $(".tour-button").click(function () {

        // Find the tour details directly after the clicked button.
        let details = $(this).next(".tour-details");

        // Check whether the tour details are currently visible.
        if (details.is(":visible")) {

            // Change the button text when closing the details.
            $(this).text("View Tour Details");

        } else {

            // Change the button text when opening the details.
            $(this).text("Hide Tour Details");
        }

        // Animate the opening or closing of the tour details.
        details.slideToggle(400);
    });
});
