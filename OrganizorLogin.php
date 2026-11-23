<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>CampusPulse - Organizer Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="style.css" rel="stylesheet">
</head>

<body>

  <div class="container min-vh-100 d-flex flex-column justify-content-center py-4">

    <div class="text-center mb-4">
      <h1 class="display-4 fw-bold text-primary">CampusPulse</h1>
      <p class="lead fst-italic mb-1">Your Campus, Your Events!</p>
      <p class="text-muted">Create, manage and track your university events.</p>
    </div>

    <div class="row justify-content-center">
      <div class="col-11 col-sm-8 col-md-6 col-lg-4">
        <div class="card shadow border-0">
          <div class="card-body p-4">

            <h2 class="h3 mb-4">Organizer Login</h2>

            <form action="Organizerdashboard.php" method="post">

              <div class="mb-3">
                <label for="organizer_id" class="form-label fw-bold">Organizer ID:</label>
                <input type="text" class="form-control" id="organizer_id" name="organizer_id" required>
              </div>

              <div class="mb-4">
                <label for="password" class="form-label fw-bold">Password:</label>
                <input type="password" class="form-control" id="password" name="password" required>
              </div>

              <button type="submit" class="btn btn-primary w-100">Login</button>
            </form>

            <hr class="my-4">

            <h3 class="h5">Want to organize events?</h3>
            <p><a href="ContactUs.php">Contact us to become an organizer</a></p>

            <hr class="my-4">

            <a href="login.php" class="btn btn-outline-secondary w-100">&laquo; Back to student login</a>

          </div>
        </div>
      </div>
    </div>

    <p class="text-center fst-italic mt-4 mb-0">Explore. Participate. Connect.</p>

  </div>

</body>

</html>