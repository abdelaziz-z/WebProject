<!DOCTYPE html>
<html lang="en">

<head>
  <script>
  (function () {
    var saved = localStorage.getItem('theme');
    var prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    document.documentElement.setAttribute('data-bs-theme', saved || (prefersDark ? 'dark' : 'light'));
  })();
</script><script>
  (function () {
    var saved = localStorage.getItem('theme');
    var prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    document.documentElement.setAttribute('data-bs-theme', saved || (prefersDark ? 'dark' : 'light'));
  })();
</script>
  <script src="theme.js"></script>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>CampusPulse - Create Event</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="style.css" rel="stylesheet"><script src="theme.js"></script>
</head>

<body>

  <header class="bg-primary bg-gradient text-white text-center py-4">
    <div class="container">
      <h1 class="display-5 fw-bold">CampusPulse</h1>
      <p class="lead fst-italic">Your Campus, Your Events!</p>
      <a href="OrganizerDashboard.php" class="btn btn-outline-light btn-sm">Back to Organizer Dashboard</a>
    </div>
  </header>

  <main class="container my-5">

    <div class="row justify-content-center">
      <div class="col-lg-8">

        <h2>Create a New Event</h2>
        <p class="text-muted">Fill in the details and send it for approval. Students will see it once an administrator
          approves it.</p>

        <div class="card shadow border-0">
          <div class="card-body p-4">
            <form action="CreateEvent.php" method="post">

              <div class="mb-3">
                <label for="title" class="form-label fw-bold">Event Title:</label>
                <input type="text" id="title" name="title" class="form-control" required>
              </div>

              <div class="mb-3">
                <label for="category" class="form-label fw-bold">Category:</label>
                <select id="category" name="category" class="form-select" required>
                  <option value="">Choose a category</option>
                  <option value="workshop">Workshop</option>
                  <option value="seminar">Seminar</option>
                  <option value="competition">Competition</option>
                  <option value="social">Social Event</option>
                  <option value="sports">Sports</option>
                </select>
              </div>

              <div class="row">
                <div class="col-md-6 mb-3">
                  <label for="date" class="form-label fw-bold">Date:</label>
                  <input type="date" id="date" name="date" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                  <label for="time" class="form-label fw-bold">Time:</label>
                  <input type="time" id="time" name="time" class="form-control" required>
                </div>
              </div>

              <div class="mb-3">
                <label for="place" class="form-label fw-bold">Place:</label>
                <input type="text" id="place" name="place" class="form-control" required>
              </div>

              <div class="mb-3">
                <label for="seats" class="form-label fw-bold">Number of Seats:</label>
                <input type="number" id="seats" name="seats" min="1" class="form-control" required>
              </div>

              <div class="mb-4">
                <label for="description" class="form-label fw-bold">Description:</label>
                <textarea id="description" name="description" rows="6" class="form-control" required></textarea>
              </div>

              <button type="submit" class="btn btn-primary">Send for Approval</button>
              <button type="reset" class="btn btn-outline-secondary">Clear</button>
            </form>
          </div>
        </div>

        <div class="alert alert-info mt-4">
          Tip: a clear title and a short description get more students to register.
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