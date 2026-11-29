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
    <title>CampusPulse - Feedback</title>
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
                <li class="nav-item"><a class="nav-link" href="ContactUs.php">Contact</a></li>
                <li class="nav-item"><a class="nav-link active" href="Feedback.php">Feedback</a></li>
                <li class="nav-item"><a class="nav-link" href="login.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <header class="bg-primary bg-gradient text-white text-center py-4">
        <div class="container">
            <h1 class="display-5 fw-bold">Feedback, Suggestions and Complaints</h1>
            <p class="lead mb-0">Something good, something missing, or something wrong? Tell us and an admin will take
                care of it.</p>
        </div>
    </header>

    <main class="container my-5">

        <div class="row g-4">

            <div class="col-lg-7">
                <div class="card shadow border-0">
                    <div class="card-body p-4">
                        <h2 class="h4 mb-4">Send a Message to the Admins</h2>

                        <form action="feedback.php" method="post">

                            <p class="fw-bold mb-2">What do you want to send?</p>
                            <div class="btn-group w-100 mb-4" role="group">
                                <input type="radio" class="btn-check" name="type" id="type_feedback" value="feedback"
                                    checked>
                                <label class="btn btn-outline-primary" for="type_feedback">Feedback</label>

                                <input type="radio" class="btn-check" name="type" id="type_suggestion"
                                    value="suggestion">
                                <label class="btn btn-outline-success" for="type_suggestion">Suggestion</label>

                                <input type="radio" class="btn-check" name="type" id="type_complaint" value="complaint">
                                <label class="btn btn-outline-danger" for="type_complaint">Complaint</label>
                            </div>

                            <div class="mb-3">
                                <label for="event" class="form-label fw-bold">Is it about an event? (optional)</label>
                                <select id="event" name="event" class="form-select">
                                    <option value="">No, it is general</option>
                                    <option value="1">Web Development Workshop</option>
                                    <option value="2">Meta Hacker</option>
                                    <option value="3">Career Day Seminar</option>
                                    <option value="4">Campus Movie Night</option>
                                    <option value="5">Inter-Faculty Football Cup</option>
                                    <option value="6">Photography Workshop</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="subject" class="form-label fw-bold">Subject:</label>
                                <input type="text" id="subject" name="subject" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label for="message" class="form-label fw-bold">Your message:</label>
                                <textarea id="message" name="message" rows="6" class="form-control" required></textarea>
                            </div>

                            <div class="form-check mb-4">
                                <input type="checkbox" id="reply" name="reply" class="form-check-input" checked>
                                <label for="reply" class="form-check-label">Please contact me about this</label>
                            </div>

                            <button type="submit" class="btn btn-primary">Send</button>
                            <button type="reset" class="btn btn-outline-secondary">Clear</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">

                <div class="card border-primary shadow-sm mb-3">
                    <div class="card-body">
                        <h3 class="h5 text-primary">Feedback</h3>
                        <p class="mb-0">Tell us what you liked or what could be better about an event or the website.
                        </p>
                    </div>
                </div>

                <div class="card border-success shadow-sm mb-3">
                    <div class="card-body">
                        <h3 class="h5 text-success">Suggestion</h3>
                        <p class="mb-0">Got an idea for a new event or a new feature? We want to hear it.</p>
                    </div>
                </div>

                <div class="card border-danger shadow-sm mb-3">
                    <div class="card-body">
                        <h3 class="h5 text-danger">Complaint</h3>
                        <p class="mb-0">Faced a problem with an event, a registration or an organizer? An administrator
                            will look into it and try to solve it.</p>
                    </div>
                </div>

                <div class="alert alert-info mb-0">
                    Every message goes straight to the administrators.
                </div>

            </div>

        </div>

        <h2 class="h4 mt-5 mb-3">Your Previous Messages</h2>
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle bg-white">
                <thead class="table-dark">
                    <tr>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Subject</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Nov 3</td>
                        <td><span class="badge text-bg-danger">Complaint</span></td>
                        <td>I cannot cancel my registration</td>
                        <td><span class="badge text-bg-success">Resolved</span></td>
                    </tr>
                    <tr>
                        <td>Nov 10</td>
                        <td><span class="badge text-bg-success">Suggestion</span></td>
                        <td>Add more sports events</td>
                        <td><span class="badge text-bg-warning">Under review</span></td>
                    </tr>
                    <tr>
                        <td>Nov 18</td>
                        <td><span class="badge text-bg-primary">Feedback</span></td>
                        <td>The Meta Hacker was great</td>
                        <td><span class="badge text-bg-secondary">Received</span></td>
                    </tr>
                </tbody>
            </table>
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