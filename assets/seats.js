// seats.js: makes the seat page interactive.
// It runs in the browser, after the page has loaded.

// 1. Find the parts of the page we need
var form        = document.getElementById("seat-form");
var chosenText  = document.getElementById("chosen-seats");
var totalText   = document.getElementById("total");
var message     = document.getElementById("seat-message");
var continueBtn = document.getElementById("continue-btn");
var boxes       = form.querySelectorAll('input[type="checkbox"]');   // every seat

// Values that PHP put into the form's data- attributes
var fare     = parseFloat(form.dataset.fare);
var maxSeats = parseInt(form.dataset.max);

// 2. One function that redraws everything on the page
function updateSummary() {
    var chosen = [];   // the seat numbers that are ticked

    for (var i = 0; i < boxes.length; i++) {
        if (boxes[i].checked) {
            // The seat number is the text in the <span> right after the checkbox
            chosen.push(boxes[i].nextElementSibling.textContent);
        }
    }

    // Show the chosen seats and the total
    if (chosen.length == 0) {
        chosenText.textContent = "none";
    } else {
        chosenText.textContent = chosen.join(", ");
    }
    totalText.textContent = "GHS " + (chosen.length * fare).toFixed(2);

    // The button only works when at least one seat is chosen
    continueBtn.disabled = (chosen.length == 0);

    // When the limit is reached, lock the other free seats
    var limitReached = (chosen.length >= maxSeats);

    for (var j = 0; j < boxes.length; j++) {
        var isTaken = boxes[j].parentElement.classList.contains("taken");

        // Seats that are taken stay locked. Ticked seats must stay clickable
        // (so you can untick them). Only the rest are locked or unlocked.
        if (!isTaken && !boxes[j].checked) {
            boxes[j].disabled = limitReached;
        }
    }

    if (limitReached) {
        message.textContent = "You have chosen the maximum of " + maxSeats + " seats.";
    } else {
        message.textContent = "";
    }
}

// 3. Run the function every time any checkbox changes...
form.addEventListener("change", updateSummary);

// ...and once now, when the page first loads
updateSummary();