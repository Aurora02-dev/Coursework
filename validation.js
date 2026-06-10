const bookingForm = document.getElementById("bookingForm");
if (bookingForm) {
  bookingForm.addEventListener("submit", function (e) {
    const name =
      bookingForm.querySelector("input[type='text']")?.value.trim() || "";
    const email =
      bookingForm.querySelector("input[type='email']")?.value.trim() || "";
    const message = bookingForm.querySelector("textarea")?.value.trim() || "";

    // Simple validation
    if (name === "" || email === "" || message === "") {
      alert("All fields are required!");
      e.preventDefault();
      return;
    }

    // Email format check
    const emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
    if (!email.match(emailPattern)) {
      alert("Enter a valid email address!");
      e.preventDefault();
      return;
    }

    alert("Form submitted successfully!");
  });
}
