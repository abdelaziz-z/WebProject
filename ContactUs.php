<!DOCTYPE html>
<html lang="en">

<head>
  <script>
  (function () {
    var saved = localStorage.getItem('theme');
    var prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    document.documentElement.setAttribute('data-bs-theme', saved || (prefersDark ? 'dark' : 'light'));
  })();
</script>
  <script src="theme.js"></script>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>CampusPulse - Contact Us</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="style.css" rel="stylesheet"><script src="theme.js"></script>
</head>

<body>

  <nav class="navbar navbar-expand navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand fw-bold" href="Homepage.php">CampusPulse</a>
      <ul class="navbar-nav ms-auto flex-wrap">
        <li class="nav-item"><a class="nav-link" href="Homepage.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="events.php">All Events</a></li>
        <li class="nav-item"><a class="nav-link" href="AboutUs.php">About</a></li>
        <li class="nav-item"><a class="nav-link active" href="ContactUs.php">Contact</a></li>
        <li class="nav-item"><a class="nav-link" href="login.php">Logout</a></li>
      </ul>
    </div>
  </nav>

  <header class="bg-primary bg-gradient text-white text-center py-4">
    <div class="container">
      <h1 class="display-5 fw-bold">CampusPulse</h1>
      <p class="lead fst-italic mb-0">Your Campus, Your Events!</p>
    </div>
  </header>

  <main class="container my-5">

    <h2>Contact Us</h2>
    <p class="text-muted">Question, idea, or problem with an event? Send us a message.</p>

    <div class="row g-4">

      <div class="col-lg-7">
        <div class="card shadow border-0">
          <div class="card-body p-4">
            <h3 class="h4 mb-4">Send a Message</h3>
            <form action="contact.php" method="post">

              <div class="mb-3">
                <label for="name" class="form-label fw-bold">Your Name:</label>
                <input type="text" id="name" name="name" class="form-control" required>
              </div>

              <div class="mb-3">
                <label for="email" class="form-label fw-bold">Email:</label>
                <input type="email" id="email" name="email" class="form-control" required>
              </div>

              <div class="mb-3">
                <label for="subject" class="form-label fw-bold">Subject:</label>
                <select id="subject" name="subject" class="form-select">
                  <option value="question">General question</option>
                  <option value="event">Problem with an event</option>
                  <option value="organizer">I want to become an organizer</option>
                  <option value="feedback">Feedback or idea</option>
                </select>
              </div>

              <div class="mb-4">
                <label for="message" class="form-label fw-bold">Message:</label>
                <textarea id="message" name="message" rows="6" class="form-control" required></textarea>
              </div>

              <button type="submit" class="btn btn-primary">Send</button>
              <button type="reset" class="btn btn-outline-secondary">Clear</button>
            </form>
          </div>
        </div>
      </div>

      <div class="col-lg-5">
        <div class="card shadow-sm h-100">
          <div class="card-header bg-dark text-white fw-bold">Find Us</div>
          <ul class="list-group list-group-flush">
            <li class="list-group-item"><b>Email:</b> support@campuspulse.edu</li>
            <li class="list-group-item"><b>Phone:</b> 000-000-0000</li>
            <li class="list-group-item"><b>Office:</b> Student Affairs Building, Room 101</li>
            <li class="list-group-item"><b>Hours:</b> Sunday to Thursday, 9:00 AM to 3:00 PM</li>
          </ul>
        </div>
      </div>

    </div>

  </main>

  <footer class="bg-dark text-white text-center py-3">
    <p class="mb-0"><em>Explore. Participate. Connect.</em></p>
  </footer>
<script>
  const btn = document.getElementById('theme-toggle');
  const root = document.documentElement;

  function render() {
    const dark = root.getAttribute('data-bs-theme') === 'dark';
    btn.textContent = dark ? '☀️ Light' : '🌙 Dark';
  }

  btn.addEventListener('click', () => {
    const next = root.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
    root.setAttribute('data-bs-theme', next);
    localStorage.setItem('theme', next);
    render();
  });

  render();
</script>
</body>

</html>