$(document).ready(function () {
  $("#themeToggle").on("click", function () {
    $("body").toggleClass("dark");
    const dark = $("body").hasClass("dark");
    localStorage.setItem("miliTheme", dark ? "dark" : "light");
    $(this).text(dark ? "☀️" : "🌙");
  });

  if (localStorage.getItem("miliTheme") === "dark") {
    $("body").addClass("dark");
    $("#themeToggle").text("☀️");
  }

  $(".menu-btn").on("click", function () {
    $("nav").toggleClass("open");
  });

  $(".filter").on("click", function () {
    const filter = $(this).data("filter");
    $(".filter").removeClass("active");
    $(this).addClass("active");
    $(".project-item").each(function () {
      const show = filter === "all" || $(this).data("category") === filter;
      $(this).toggle(show);
    });
  });

  $("#contactForm").on("submit", function (event) {
    event.preventDefault();
    const name = $("#visitorName").val().trim();
    const email = $("#visitorEmail").val().trim();
    const subject = $("#subject").val().trim();
    const message = $("#message").val().trim();

    if (!name || !email || !subject || !message) {
      alert("Please complete all fields.");
      return;
    }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
      alert("Please enter a valid email address.");
      return;
    }
    const body = "Name: " + name + "%0D%0AEmail: " + email + "%0D%0A%0D%0A" + encodeURIComponent(message);
    window.location.href = "mailto:milijha51@gmail.com?subject=" + encodeURIComponent(subject) + "&body=" + body;
  });
});
