<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>CampusPulse - Student Profile</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="style.css" rel="stylesheet">
</head>

<body>

  <header class="bg-primary bg-gradient text-white text-center py-4">
    <div class="container">
      <h1 class="display-5 fw-bold">CampusPulse</h1>
      <p class="lead fst-italic">Your Campus, Your Events!</p>
      <a href="StudentDashboard.php" class="btn btn-outline-light btn-sm">&laquo; Back to Student Dashboard</a>
    </div>
  </header>

  <main class="container my-5">
    <div class="row justify-content-center">
      <div class="col-lg-6">

        <h2>My Profile</h2>
        <p class="text-muted">Keep your details up to date so organizers can reach you.</p>

        <div class="card shadow border-0 mb-4">
          <div class="card-body p-4">
            <h3 class="h4 mb-4">My Details</h3>
            <form action="StudentProfile.php" method="post">

              <div class="mb-3">
                <label for="student_id" class="form-label fw-bold">Student ID:</label>
                <input type="text" id="student_id" name="student_id" value="20231001" class="form-control" readonly>
              </div>

              <div class="mb-3">
                <label for="full_name" class="form-label fw-bold">Full Name:</label>
                <input type="text" id="full_name" name="full_name" value="Ahmed Hassan" class="form-control" required>
              </div>

              <div class="mb-3">
                <label for="phone" class="form-label fw-bold">Phone Number:</label>
                <input type="text" id="phone" name="phone" value="01000000000" class="form-control" required>
              </div>

              <div class="mb-4">
                <label for="email" class="form-label fw-bold">Email:</label>
                <input type="email" id="email" name="email" value="ahmed@student.edu" class="form-control" required>
              </div>

              <button type="submit" class="btn btn-primary">Save Changes</button>
            </form>
          </div>
        </div>

        <div class="card shadow border-0 mb-4">
          <div class="card-body p-4">
            <h3 class="h4 mb-4">Change Password</h3>
            <form action="StudentProfile.php" method="post">

              <div class="mb-3">
                <label for="old_password" class="form-label fw-bold">Current Password:</label>
                <input type="password" id="old_password" name="old_password" class="form-control" required>
              </div>

              <div class="mb-3">
                <label for="new_password" class="form-label fw-bold">New Password:</label>
                <input type="password" id="new_password" name="new_password" class="form-control" required>
              </div>

              <div class="mb-4">
                <label for="confirm_password" class="form-label fw-bold">Confirm New Password:</label>
                <input type="password" id="confirm_password" name="confirm_password" class="form-control" required>
              </div>

              <button type="submit" class="btn btn-primary">Update Password</button>
            </form>
          </div>
        </div>

        <div class="alert alert-info">Your Student ID cannot be changed.</div>

      </div>
    </div>
  </main>

  <footer class="bg-dark text-white text-center py-3">
    <p class="mb-0"><em>Explore. Participate. Connect.</em></p>
  </footer>

</body>

</html>