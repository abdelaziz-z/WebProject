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
  <title>CampusPulse - Home</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="style.css" rel="stylesheet"><script src="theme.js"></script>
</head>

<body>

  <nav class="navbar navbar-expand navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand fw-bold" href="Homepage.php">CampusPulse</a>
      <ul class="navbar-nav ms-auto flex-wrap">
        <li class="nav-item"><a class="nav-link active" href="Homepage.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="events.php">All Events</a></li>
        <li class="nav-item"><a class="nav-link" href="AboutUs.php">About Us</a></li>
        <li class="nav-item"><a class="nav-link" href="ContactUs.php">Contact Us</a></li>
        <li class="nav-item"><a class="nav-link" href="StudentDashboard.php">Student Dashboard</a></li>  
        <li class="nav-item"><a class="nav-link" href="login.php">Logout</a></li><li class="nav-item ms-2"><button type="button" class="btn btn-outline-light btn-sm" data-theme-toggle></button></li>
      <li class="nav-item"><a class="nav-link" href="Feedback.php">Feedback</a></li>
      <button id="theme-toggle" class="btn btn-outline-light btn-sm ms-2" type="button" aria-label="Toggle dark mode">
  🌙 Dark
</button>
      </ul>
    </div>
  </nav>

  <header class="bg-primary bg-gradient text-white text-center py-5">
    <div class="container">
      <h1 class="display-4 fw-bold">CampusPulse</h1>
      <p class="lead fst-italic">Your Campus, Your Events!</p>
      <h2 class="h4">Hey there</h2>
      <p>Bored this week? Not anymore. Here's what's happening on campus.</p>

      <form id="searchForm" action="events.php" method="get" class="row justify-content-center">
        <div class="col-md-6">
          <div class="input-group">
            <input type="text" id="keyword" name="keyword" class="form-control" placeholder="Search for an event...">
            <button type="submit" class="btn btn-warning">Search</button>
          </div>
        </div>
      </form>
    </div>
  </header>

  <!-- Search results (hidden until the user searches) -->
  <section id="results" class="container mt-4 d-none">
    <h2 class="h4 mb-3" id="resultsTitle"></h2>
    <div class="row g-3" id="resultsList"></div>
    <hr class="my-4">
  </section>

  <main class="container my-5">

    <div class="card border-warning shadow mb-5">
      <div class="card-header bg-warning fw-bold">Event of the Week</div>
      <div class="card-body">
        <h3 class="card-title">Meta Hacker</h3>
        <p class="card-text"><b>Date:</b> Nov 8 &nbsp; <b>Time:</b> 9:00 AM &nbsp; <b>Place:</b> business cafteria</p>
        <p class="card-text">24 hours. Your team. One big idea. Win and Get a Big Prize.</p>
        <form action="register-event.php" method="post">
          <input type="hidden" name="event_id" value="2">
          <button type="submit" class="btn btn-primary">Register</button>
        </form>
      </div>
    </div>

    <h2 class="mb-4">Happening Soon</h2>
    <div class="row g-4">

      <div class="col-md-4">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <h3 class="h5 card-title">Web Development Workshop</h3>
            <p class="card-text"><b>Date:</b> Nov 2<br><b>Time:</b> 10:00 AM<br><b>Place:</b> Building B, Lab 204</p>
          </div>
          <div class="card-footer bg-white border-0 pb-3">
            <a href="event-details.php?id=1" class="btn btn-outline-primary btn-sm">Details</a>
            <a href="register-event.php?id=1" class="btn btn-primary btn-sm">Register</a>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <h3 class="h5 card-title">Career Day Seminar</h3>
            <p class="card-text"><b>Date:</b> Nov 15<br><b>Time:</b> 1:00 PM<br><b>Place:</b> Conference Hall</p>
          </div>
          <div class="card-footer bg-white border-0 pb-3">
            <a href="event-details.php?id=3" class="btn btn-outline-primary btn-sm">Details</a>
            <a href="register-event.php?id=3" class="btn btn-primary btn-sm">Register</a>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <h3 class="h5 card-title">Campus Movie Night</h3>
            <p class="card-text"><b>Date:</b> Nov 20<br><b>Time:</b> 7:00 PM<br><b>Place:</b> Open Theater</p>
          </div>
          <div class="card-footer bg-white border-0 pb-3">
            <a href="event-details.php?id=4" class="btn btn-outline-primary btn-sm">Details</a>
            <a href="register-event.php?id=4" class="btn btn-primary btn-sm">Register</a>
          </div>
        </div>
      </div>

    </div>

    <div class="text-center mt-4">
      <a href="events.php" class="btn btn-dark">See all events &raquo;</a>
    </div>

    <h2 class="mt-5 mb-4">What's Your Vibe?</h2>
    <div class="row g-3 text-center">
      <div class="col-6 col-md-3">
        <div class="p-3 rounded bg-primary-subtle h-100">
          <h3 class="h5">Feeling curious?</h3>
          <p class="mb-0">Learn something new at a workshop or a seminar.</p>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="p-3 rounded bg-danger-subtle h-100">
          <h3 class="h5">Feeling competitive?</h3>
          <p class="mb-0">Build, code and win at a hackathon or a contest.</p>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="p-3 rounded bg-success-subtle h-100">
          <h3 class="h5">Feeling social?</h3>
          <p class="mb-0">Meet new people at a movie night or a campus party.</p>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="p-3 rounded bg-warning-subtle h-100">
          <h3 class="h5">Feeling energetic?</h3>
          <p class="mb-0">Join a match or a tournament and get moving.</p>
        </div>
      </div>
    </div>

    <div class="alert alert-info text-center mt-5" id="tip">
      Tip: Students who join 3 events a semester make more friends!
    </div>

  </main>

  <footer class="bg-dark text-white text-center py-3">
    <p class="mb-0"><em>Explore. Participate. Connect.</em></p>
  </footer>

  <script>
    const form = document.getElementById('searchForm');
    const input = document.getElementById('keyword');
    const box = document.getElementById('results');
    const title = document.getElementById('resultsTitle');
    const list = document.getElementById('resultsList');
    let timer;

    function el(tag, cls, text) {
      const e = document.createElement(tag);
      if (cls) e.className = cls;
      if (text !== undefined) e.textContent = text;   // textContent = safe from HTML injection
      return e;
    }

    function fmtDate(d) {
      return new Date(d + 'T00:00:00').toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
    }

    function fmtTime(t) {
      const [h, m] = t.split(':');
      const hour = parseInt(h, 10);
      return (hour % 12 || 12) + ':' + m + ' ' + (hour >= 12 ? 'PM' : 'AM');
    }

    function render(events, keyword) {
      list.innerHTML = '';
      box.classList.remove('d-none');
      title.textContent = events.length
        ? events.length + ' event(s) found for "' + keyword + '"'
        : 'No events found for "' + keyword + '".';

      events.forEach(ev => {
        const left = ev.seats - ev.taken;
        const col = el('div', 'col-md-4');
        const card = el('div', 'card h-100 shadow-sm');
        const body = el('div', 'card-body');

        body.appendChild(el('h3', 'h5 card-title', ev.title));
        body.appendChild(el('span', 'badge text-bg-secondary mb-2', ev.category));
        body.appendChild(el('p', 'card-text mb-0', 'Date: ' + fmtDate(ev.event_date)));
        body.appendChild(el('p', 'card-text mb-0', 'Time: ' + fmtTime(ev.event_time)));
        body.appendChild(el('p', 'card-text mb-0', 'Place: ' + ev.place));
        body.appendChild(el('p', 'card-text text-muted', left > 0 ? left + ' seats left' : 'Full'));

        const foot = el('div', 'card-footer bg-white border-0 pb-3');
        const det = el('a', 'btn btn-outline-primary btn-sm me-1', 'Details');
        det.href = 'event-details.php?id=' + encodeURIComponent(ev.event_id);
        foot.appendChild(det);

        if (left > 0) {
          const reg = el('a', 'btn btn-primary btn-sm', 'Register');
          reg.href = 'register-event.php?id=' + encodeURIComponent(ev.event_id);
          foot.appendChild(reg);
        }

        card.appendChild(body);
        card.appendChild(foot);
        col.appendChild(card);
        list.appendChild(col);
      });
    }

    async function doSearch() {
      const keyword = input.value.trim();
      if (keyword === '') {            // empty box: hide results
        box.classList.add('d-none');
        return;
      }
      try {
        const res = await fetch('search.php?keyword=' + encodeURIComponent(keyword));
        if (!res.ok) throw new Error('Server error');
        render(await res.json(), keyword);
      } catch (err) {
        box.classList.remove('d-none');
        list.innerHTML = '';
        title.textContent = 'Search is not available right now. Please try again.';
      }
    }

    // press the Search button or Enter
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      clearTimeout(timer);
      doSearch();
    });

    // live search while typing (waits 300 ms after the last key)
    input.addEventListener('input', function () {
      clearTimeout(timer);
      timer = setTimeout(doSearch, 300);
    });
  </script>
  <script>
  const themeBtn = document.getElementById('theme-toggle');
  const root = document.documentElement;

  function updateThemeButton() {
    const dark = root.getAttribute('data-bs-theme') === 'dark';
    themeBtn.textContent = dark ? '☀️ Light' : '🌙 Dark';
  }

  themeBtn.addEventListener('click', () => {
    const next = root.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
    root.setAttribute('data-bs-theme', next);
    localStorage.setItem('theme', next);
    updateThemeButton();
  });

  updateThemeButton();
</script>

</body>

</html>