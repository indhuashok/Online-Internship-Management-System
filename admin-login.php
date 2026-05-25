<?php
/**
 * Admin Login Page – admin-login.php
 * Internship Management System
 */
require_once 'includes/db.php';
$pageTitle = 'Admin Login';

// Already logged in?
if (isset($_SESSION['admin_id']))   redirect('admin-dashboard.php');
if (isset($_SESSION['student_id'])) redirect('student-dashboard.php');

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $error = 'Please enter both email and password.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM admin WHERE email = ?");
        $stmt->execute([$email]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_id']       = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            $_SESSION['admin_email']    = $admin['email'];
            redirect('admin-dashboard.php');
        } else {
            $error = 'Invalid credentials. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Login – InternPortal</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <link rel="stylesheet" href="assets/css/style.css"/>
</head>
<body>

<div class="admin-login-page">

  <!-- Background blobs -->
  <div style="position:fixed;top:-150px;right:-150px;width:400px;height:400px;background:rgba(26,86,219,.15);border-radius:50%;filter:blur(80px);pointer-events:none;"></div>
  <div style="position:fixed;bottom:-100px;left:-100px;width:300px;height:300px;background:rgba(99,102,241,.15);border-radius:50%;filter:blur(80px);pointer-events:none;"></div>

  <div class="admin-login-card">

    <!-- Header -->
    <div class="text-center mb-4">
      <div style="width:70px;height:70px;background:linear-gradient(135deg,#1a56db,#0ea5e9);border-radius:20px;display:flex;align-items:center;justify-content:center;font-size:1.8rem;color:white;margin:0 auto 20px;box-shadow:0 8px 30px rgba(26,86,219,.3);">
        <i class="fas fa-shield-alt"></i>
      </div>
      <h2 style="font-weight:800;font-size:1.6rem;color:var(--text-primary);margin-bottom:6px;">Admin Portal</h2>
      <p style="color:var(--text-muted);font-size:.9rem;">Sign in with your administrator credentials</p>
    </div>

    <!-- Error message -->
    <?php if ($error): ?>
    <div class="alert flash-alert alert-danger mb-4">
      <i class="fas fa-exclamation-circle me-2"></i> <?php echo h($error); ?>
    </div>
    <?php endif; ?>

    <!-- Login Form -->
    <form method="POST" class="needs-validation" novalidate>

      <div class="mb-3">
        <label class="form-label"><i class="fas fa-envelope me-1 text-primary"></i> Admin Email</label>
        <div class="input-group-icon">
          <span class="input-icon"><i class="fas fa-envelope"></i></span>
          <input type="email" class="form-control" name="email" placeholder="admin@internportal.com"
                 value="<?php echo isset($_POST['email']) ? h($_POST['email']) : ''; ?>" required autofocus>
        </div>
        <div class="invalid-feedback">Please enter a valid email.</div>
      </div>

      <div class="mb-4">
        <label class="form-label"><i class="fas fa-lock me-1 text-primary"></i> Password</label>
        <div class="input-group-icon password-field">
          <span class="input-icon"><i class="fas fa-lock"></i></span>
          <input type="password" class="form-control" name="password" placeholder="••••••••" required>
          <button type="button" class="password-toggle"><i class="fas fa-eye"></i></button>
        </div>
        <div class="invalid-feedback">Password is required.</div>
      </div>

      <button type="submit" class="btn btn-primary w-100 py-3 rounded-pill" style="font-size:1rem;">
        <i class="fas fa-sign-in-alt me-2"></i>Login as Admin
      </button>
    </form>

    <!-- Divider -->
    <div class="divider"></div>

    <!-- Links -->
    <div class="text-center" style="font-size:.88rem;color:var(--text-muted);">
      <a href="index.php" style="color:var(--primary);font-weight:600;">
        <i class="fas fa-arrow-left me-1"></i>Back to Home
      </a>
      &nbsp;·&nbsp;
      <a href="login.php" style="color:var(--primary);font-weight:600;">Student Login</a>
    </div>

    <!-- Demo hint -->
    <div style="background:var(--primary-light);border-radius:var(--radius-md);padding:12px 16px;margin-top:20px;font-size:.82rem;color:var(--primary);">
      <i class="fas fa-info-circle me-1"></i>
      <strong>Demo Admin:</strong> admin@internportal.com<br>
      <strong>Password:</strong> <strong>password</strong> &nbsp;(import database.sql first)
    </div>

  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
