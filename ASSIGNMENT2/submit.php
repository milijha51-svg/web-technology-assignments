<?php
function clean($value) {
    return htmlspecialchars(trim($value ?? ""), ENT_QUOTES, "UTF-8");
}

$name = clean($_POST["name"] ?? "");
$usn = clean($_POST["usn"] ?? "");
$year = clean($_POST["year"] ?? "");
$email = clean($_POST["email"] ?? "");
$activity = clean($_POST["activity"] ?? "");
$reason = clean($_POST["reason"] ?? "");

$error = "";
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    $error = "Please submit the registration form first.";
} elseif ($name === "" || $usn === "" || $year === "" || $email === "" || $activity === "") {
    $error = "Please fill in all required fields.";
} elseif (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
    $error = "Please enter a valid email address.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registration | Green Campus</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="result-page">
  <section class="result-card">
    <?php if ($error !== ""): ?>
      <div class="result-icon">⚠️</div>
      <h1>Registration not completed</h1>
      <p><?php echo $error; ?></p>
    <?php else: ?>
      <div class="result-icon">🌱</div>
      <div class="tag">REGISTRATION SUCCESSFUL</div>
      <h1>You're part of the change!</h1>
      <p class="sub">Thank you for choosing a greener campus. Here are your details:</p>
      <div class="details">
        <p><strong>Name</strong><span><?php echo $name; ?></span></p>
        <p><strong>Student ID</strong><span><?php echo $usn; ?></span></p>
        <p><strong>Year</strong><span><?php echo $year; ?></span></p>
        <p><strong>Email</strong><span><?php echo $email; ?></span></p>
        <p><strong>Eco activity</strong><span><?php echo $activity; ?></span></p>
        <?php if ($reason !== ""): ?>
          <p><strong>Your thought</strong><span><?php echo $reason; ?></span></p>
        <?php endif; ?>
      </div>
      <p class="thanks">🌍 Every small action makes a difference.</p>
    <?php endif; ?>
    <div class="actions">
      <a class="back-button" href="index.php">← Back to form</a>
      <?php if ($error === ""): ?><button onclick="window.print()" class="print-button">Print details</button><?php endif; ?>
    </div>
  </section>
</body>
</html>
