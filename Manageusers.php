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
  <title>CampusPulse - Manage Users</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="style.css" rel="stylesheet"><script src="theme.js"></script>
</head>

<body>

  <header class="bg-dark bg-gradient text-white text-center py-4">
    <div class="container">
      <h1 class="display-5 fw-bold">CampusPulse</h1>
      <p class="lead fst-italic">Your Campus, Your Events!</p>
      <a href="AdminDashboard.php" class="btn btn-outline-light btn-sm">&laquo; Back to Admin Dashboard</a>
    </div>
  </header>

  <main class="container my-5">

    <h2>Manage Users</h2>
    <p class="text-muted">See everyone on the platform, block accounts and remove users.</p>

    <form action="ManageUsers.php" method="get" class="row g-2 mb-4">
      <div class="col-md-5">
        <input type="text" name="search" class="form-control" placeholder="Search by name or ID...">
      </div>
      <div class="col-md-4">
        <select name="role" class="form-select">
          <option value="">All Roles</option>
          <option value="student">Students</option>
          <option value="organizer">Organizers</option>
          <option value="admin">Admins</option>
        </select>
      </div>
      <div class="col-md-3">
        <button type="submit" class="btn btn-primary w-100">Search</button>
      </div>
    </form>

    <div class="table-responsive">
      <table class="table table-bordered table-striped align-middle bg-white">
        <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>20231001</td>
            <td>Ahmed Hassan</td>
            <td>ahmed@student.edu</td>
            <td>Student</td>
            <td><span class="badge text-bg-success">Active</span></td>
            <td>
              <button type="button" class="btn btn-warning btn-sm">Block</button>
              <button type="button" class="btn btn-danger btn-sm">Delete</button>
            </td>
          </tr>
          <tr>
            <td>20231002</td>
            <td>Sara Ali</td>
            <td>sara@student.edu</td>
            <td>Student</td>
            <td><span class="badge text-bg-success">Active</span></td>
            <td>
              <button type="button" class="btn btn-warning btn-sm">Block</button>
              <button type="button" class="btn btn-danger btn-sm">Delete</button>
            </td>
          </tr>
          <tr>
            <td>ORG-01</td>
            <td>Computer Science Club</td>
            <td>csclub@campus.edu</td>
            <td>Organizer</td>
            <td><span class="badge text-bg-success">Active</span></td>
            <td>
              <button type="button" class="btn btn-warning btn-sm">Block</button>
              <button type="button" class="btn btn-danger btn-sm">Delete</button>
            </td>
          </tr>
          <tr>
            <td>20231003</td>
            <td>Omar Khaled</td>
            <td>omar@student.edu</td>
            <td>Student</td>
            <td><span class="badge text-bg-danger">Blocked</span></td>
            <td>
              <button type="button" class="btn btn-success btn-sm">Unblock</button>
              <button type="button" class="btn btn-danger btn-sm">Delete</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <hr class="my-5">

    <div class="row">
      <div class="col-lg-6">
        <div class="card shadow border-0">
          <div class="card-body p-4">
            <h3 class="h4 mb-4">Add an Organizer or Admin</h3>
            <form action="ManageUsers.php" method="post">

              <div class="mb-3">
                <label for="full_name" class="form-label fw-bold">Full Name:</label>
                <input type="text" id="full_name" name="full_name" class="form-control" required>
              </div>

              <div class="mb-3">
                <label for="email" class="form-label fw-bold">Email:</label>
                <input type="email" id="email" name="email" class="form-control" required>
              </div>

              <div class="mb-3">
                <label for="password" class="form-label fw-bold">Temporary Password:</label>
                <input type="password" id="password" name="password" class="form-control" required>
              </div>

              <div class="mb-4">
                <label for="new_role" class="form-label fw-bold">Role:</label>
                <select id="new_role" name="new_role" class="form-select">
                  <option value="organizer">Organizer</option>
                  <option value="admin">Admin</option>
                </select>
              </div>

              <button type="submit" class="btn btn-primary">Add User</button>
              <button type="reset" class="btn btn-outline-secondary">Clear</button>
            </form>
          </div>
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