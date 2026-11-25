<<<<<<< HEAD
<?php
require 'auth.php';
require_role(['student']);
require 'db.php';

$uid = $_SESSION['user_id'];
$profileMsg = $profileErr = $passMsg = $passErr = "";

// load current user
$stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->execute([$uid]);
$user = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = $_POST['form_type'] ?? '';

    // ---------- 1) Save profile details ----------
    if ($type === 'details') {
        $name  = trim($_POST['full_name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $email = trim($_POST['email'] ?? '');

        if ($name === '' || $phone === '' || $email === '') {
            $profileErr = "Please fill in every field.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $profileErr = "That email doesn't look valid.";
        } elseif (!preg_match('/^[0-9+\- ]{7,20}$/', $phone)) {
            $profileErr = "Phone number must be 7 to 20 digits.";
        } else {
            $check = $pdo->prepare("SELECT 1 FROM users WHERE email = ? AND user_id <> ?");
            $check->execute([$email, $uid]);
            if ($check->fetch()) {
                $profileErr = "That email is used by another account.";
            } else {
                $upd = $pdo->prepare("UPDATE users SET full_name = ?, phone = ?, email = ? WHERE user_id = ?");
                $upd->execute([$name, $phone, $email, $uid]);
                $_SESSION['full_name'] = $name;
                $profileMsg = "Your details were updated.";
                $user['full_name'] = $name;
                $user['phone'] = $phone;
                $user['email'] = $email;
            }
        }
    }

    // ---------- 2) Change password ----------
    if ($type === 'password') {
        $old     = $_POST['old_password'] ?? '';
        $new     = $_POST['new_password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        if ($old === '' || $new === '' || $confirm === '') {
            $passErr = "Please fill in all three password fields.";
        } elseif (!password_verify($old, $user['password'])) {
            $passErr = "Your current password is wrong.";
        } elseif (strlen($new) < 6) {
            $passErr = "New password must be at least 6 characters.";
        } elseif ($new !== $confirm) {
            $passErr = "New password and confirmation do not match.";
        } elseif ($new === $old) {
            $passErr = "New password must be different from the current one.";
        } else {
            $upd = $pdo->prepare("UPDATE users SET password = ? WHERE user_id = ?");
            $upd->execute([password_hash($new, PASSWORD_DEFAULT), $uid]);
            $passMsg = "Password changed successfully.";
        }
    }
}
?>
=======
>>>>>>> 84819c66d7ca3478999b084889cea37a0ba56cb7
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
<<<<<<< HEAD

            <?php if ($profileErr): ?>
              <div class="alert alert-danger"><?= htmlspecialchars($profileErr) ?></div>
            <?php endif; ?>
            <?php if ($profileMsg): ?>
              <div class="alert alert-success"><?= htmlspecialchars($profileMsg) ?></div>
            <?php endif; ?>

            <form action="Studentprofile.php" method="post">
              <input type="hidden" name="form_type" value="details">

              <div class="mb-3">
                <label for="student_id" class="form-label fw-bold">Student ID:</label>
                <input type="text" id="student_id" name="student_id" value="<?= htmlspecialchars($user['user_id']) ?>" class="form-control" readonly>
=======
            <form action="StudentProfile.php" method="post">

              <div class="mb-3">
                <label for="student_id" class="form-label fw-bold">Student ID:</label>
                <input type="text" id="student_id" name="student_id" value="20231001" class="form-control" readonly>
>>>>>>> 84819c66d7ca3478999b084889cea37a0ba56cb7
              </div>

              <div class="mb-3">
                <label for="full_name" class="form-label fw-bold">Full Name:</label>
<<<<<<< HEAD
                <input type="text" id="full_name" name="full_name" value="<?= htmlspecialchars($user['full_name']) ?>" class="form-control" required>
=======
                <input type="text" id="full_name" name="full_name" value="Ahmed Hassan" class="form-control" required>
>>>>>>> 84819c66d7ca3478999b084889cea37a0ba56cb7
              </div>

              <div class="mb-3">
                <label for="phone" class="form-label fw-bold">Phone Number:</label>
<<<<<<< HEAD
                <input type="text" id="phone" name="phone" value="<?= htmlspecialchars($user['phone']) ?>" class="form-control" required>
=======
                <input type="text" id="phone" name="phone" value="01000000000" class="form-control" required>
>>>>>>> 84819c66d7ca3478999b084889cea37a0ba56cb7
              </div>

              <div class="mb-4">
                <label for="email" class="form-label fw-bold">Email:</label>
<<<<<<< HEAD
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" class="form-control" required>
=======
                <input type="email" id="email" name="email" value="ahmed@student.edu" class="form-control" required>
>>>>>>> 84819c66d7ca3478999b084889cea37a0ba56cb7
              </div>

              <button type="submit" class="btn btn-primary">Save Changes</button>
            </form>
          </div>
        </div>

        <div class="card shadow border-0 mb-4">
          <div class="card-body p-4">
            <h3 class="h4 mb-4">Change Password</h3>
<<<<<<< HEAD

            <?php if ($passErr): ?>
              <div class="alert alert-danger"><?= htmlspecialchars($passErr) ?></div>
            <?php endif; ?>
            <?php if ($passMsg): ?>
              <div class="alert alert-success"><?= htmlspecialchars($passMsg) ?></div>
            <?php endif; ?>

            <form action="Studentprofile.php" method="post">
              <input type="hidden" name="form_type" value="password">
=======
            <form action="StudentProfile.php" method="post">
>>>>>>> 84819c66d7ca3478999b084889cea37a0ba56cb7

              <div class="mb-3">
                <label for="old_password" class="form-label fw-bold">Current Password:</label>
                <input type="password" id="old_password" name="old_password" class="form-control" required>
              </div>

              <div class="mb-3">
                <label for="new_password" class="form-label fw-bold">New Password:</label>
<<<<<<< HEAD
                <input type="password" id="new_password" name="new_password" class="form-control" minlength="6" required>
=======
                <input type="password" id="new_password" name="new_password" class="form-control" required>
>>>>>>> 84819c66d7ca3478999b084889cea37a0ba56cb7
              </div>

              <div class="mb-4">
                <label for="confirm_password" class="form-label fw-bold">Confirm New Password:</label>
<<<<<<< HEAD
                <input type="password" id="confirm_password" name="confirm_password" class="form-control" minlength="6" required>
=======
                <input type="password" id="confirm_password" name="confirm_password" class="form-control" required>
>>>>>>> 84819c66d7ca3478999b084889cea37a0ba56cb7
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