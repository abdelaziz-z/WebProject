<?php
session_start();
require 'db.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = trim($_POST['organizer_id'] ?? '');
    $password = $_POST['password'] ?? '';

    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
        $stmt->execute([$id]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password'])) {
            $error = "Wrong ID or password.";
        } elseif ($user['role'] !== 'organizer') {
            $error = "This account is not an organizer account.";
        } elseif ($user['status'] === 'blocked') {
            $error = "This account is blocked. Contact the administrator.";
        } else {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];
            header("Location: Organizerdashboard.php");
            exit;
        }
    } catch (Exception $e) {
        $error = "Database error: " . $e->getMessage();
    }
}
?>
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
  <title>CampusPulse - Organizer Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="style.css" rel="stylesheet"><script src="theme.js"></script>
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

            <?php if ($error): ?>
              <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form action="OrganizorLogin.php" method="post">

              <div class="mb-3">
                <label for="organizer_id" class="form-label fw-bold">Organizer ID:</label>
                <input type="text" class="form-control" id="organizer_id" name="organizer_id"
                       value="<?= htmlspecialchars($_POST['organizer_id'] ?? '') ?>" required>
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