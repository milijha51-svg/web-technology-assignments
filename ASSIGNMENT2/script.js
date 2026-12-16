$(document).ready(function () {
  // Count the characters typed in the optional message.
  $("#reason").on("input", function () {
    $("#count").text($(this).val().length);
  });

  // Simple form validation before sending data to PHP.
  $("#ecoForm").on("submit", function (event) {
    let name = $("#name").val().trim();
    let email = $("#email").val().trim();

    if (name === "") {
      alert("Please enter your name.");
      event.preventDefault();
    } else if (!/^[^\\s@]+@[^\\s@]+\\.[^\\s@]+$/.test(email)) {
      alert("Please enter a valid email address.");
      event.preventDefault();
    }
  });
});
