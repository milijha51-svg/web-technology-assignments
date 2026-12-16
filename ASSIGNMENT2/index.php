<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Green Campus | Eco Challenge</title>
  <link rel="stylesheet" href="style.css">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
  <header>
    <div class="brand">🌿 Green Campus</div>
    <span>Small steps. Greener future.</span>
  </header>

  <main class="container">
    <section class="intro">
      <div class="tag">STUDENT ECO CHALLENGE 2026</div>
      <h1>Make your campus<br><em>a little greener.</em></h1>
      <p>Register for a simple eco-friendly challenge and show how you can help the planet.</p>
      <div class="highlights">
        <span>🌱 Plant a sapling</span>
        <span>♻️ Reduce plastic</span>
        <span>💧 Save water</span>
      </div>
    </section>

    <section class="form-card">
      <h2>Join the challenge</h2>
      <p class="sub">Fill in your details to get started.</p>
      <form id="ecoForm" action="submit.php" method="POST">
        <label for="name">Full name</label>
        <input type="text" id="name" name="name" placeholder="Enter your name" required>

        <div class="row">
          <div>
            <label for="usn">USN / Student ID</label>
            <input type="text" id="usn" name="usn" placeholder="e.g. 1BI24CS123" required>
          </div>
          <div>
            <label for="year">Year of study</label>
            <select id="year" name="year" required>
              <option value="">Select year</option>
              <option>1st Year</option>
              <option>2nd Year</option>
              <option>3rd Year</option>
              <option>4th Year</option>
            </select>
          </div>
        </div>

        <label for="email">Email address</label>
        <input type="email" id="email" name="email" placeholder="you@example.com" required>

        <label for="activity">Choose your eco activity</label>
        <select id="activity" name="activity" required>
          <option value="">Select an activity</option>
          <option>Plant a sapling 🌱</option>
          <option>Plastic-free week ♻️</option>
          <option>Water-saving campaign 💧</option>
          <option>Campus clean-up 🧹</option>
        </select>

        <label for="reason">Why do you want to join? <span class="optional">(optional)</span></label>
        <textarea id="reason" name="reason" maxlength="120" rows="3" placeholder="Share a short thought..."></textarea>
        <div class="counter"><span id="count">0</span>/120 characters</div>

        <button type="submit">Register for the challenge <span>→</span></button>
        <p class="privacy">Your details are used only for this demo registration.</p>
      </form>
    </section>
  </main>

  <footer>🌍 One student. One action. One greener campus.</footer>
  <script src="script.js"></script>
</body>
</html>
