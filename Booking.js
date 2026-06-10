document.getElementById("bookingForm").onsubmit = function () {
booking();
};
function booking(event) {
event.preventDefault();
  // Get form values
const form = document.getElementById("bookingForm");
const checkin = form.querySelector('input[type="date"]:nth-of-type(1)').value;
const checkout = form.querySelector(
    'input[type="date"]:nth-of-type(2)',
).value;
const guests = form.querySelector('input[type="number"]').value;
const roomType = form.querySelector("select").value;
const requests = form.querySelector("textarea").value;

  // Simple validation
if (!checkin || !checkout || !guests || !roomType) {
    alert("Please fill in all required fields.");
    return false;
}
if (new Date(checkin) >= new Date(checkout)) {
    alert("Check-out date must be after check-in date.");
    return false;
}
if (parseInt(guests) < 1) {
    alert("Number of guests must be at least 1.");
    return false;
}

  // Calculate nights
const nights = Math.ceil(
    (new Date(checkout) - new Date(checkin)) / (1000 * 60 * 60 * 24),
);
  // Pricing logic (example)
let pricePerNight = 100;
if (roomType === "Deluxe Room") pricePerNight = 150;
if (roomType === "Suite") pricePerNight = 200;
  const total = pricePerNight * nights;

  // Update summary
const summary = document.querySelector(".booking-summary");
summary.innerHTML = `
        <h2>Summary</h2>
        <p><strong>Room:</strong> ${roomType}</p>
        <p><strong>Guests:</strong> ${guests}</p>
        <p><strong>Nights:</strong> ${nights}</p>
        <p><strong>Total:</strong> $${total}</p>
        <p><strong>Special Requests:</strong> ${requests ? requests : "None"}</p>
    `;

alert("Booking Successful!");
return false;
}

// Attach event listener properly
document.getElementById("bookingForm").onsubmit = booking;
