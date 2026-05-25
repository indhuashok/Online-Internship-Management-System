<?php
/**
 * Common HTML Header / Navigation
 * Internship Management System
 */
$currentPage = basename($_SERVER['PHP_SELF']);
$rootPath = '';

// Detect if we're in a subdirectory
if (strpos($_SERVER['PHP_SELF'], '/includes/') !== false) {
    $rootPath = '../';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <meta name="description" content="InternPortal – Find, Apply & Track internships at top companies. India's fastest growing internship platform for students."/>
  <meta name="keywords" content="internship, students, jobs, apply, portal, internship management"/>
  <title><?php echo isset($pageTitle) ? h($pageTitle) . ' – InternPortal' : 'InternPortal – Internship Management System'; ?></title>

  <!-- Google Fonts: Inter -->
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet"/>

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>

  <!-- Font Awesome 6 -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

  <!-- Custom CSS -->
  <link rel="stylesheet" href="<?php echo $rootPath; ?>assets/css/style.css"/>

  <!-- Favicon -->
  <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🎓</text></svg>"/>
</head>
<body>

<!-- ============================
     NAVBAR
============================= -->
<nav class="navbar navbar-expand-lg sticky-top" id="mainNavbar">
  <div class="container">

    <!-- Logo / Brand -->
    <a class="navbar-brand" href="<?php echo $rootPath; ?>index.php">
      <span class="brand-icon"><i class="fas fa-graduation-cap"></i></span>
      <span class="brand-text">Intern<span class="brand-accent">Portal</span></span>
    </a>

    <!-- Mobile toggle -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu"
            aria-controls="navMenu" aria-expanded="false" aria-label="Toggle navigation">
      <i class="fas fa-bars text-primary"></i>
    </button>

    <!-- Nav links -->
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav mx-auto gap-1">
        <li class="nav-item">
          <a class="nav-link <?php echo ($currentPage == 'index.php') ? 'active' : ''; ?>"
             href="<?php echo $rootPath; ?>index.php">
            <i class="fas fa-home me-1"></i>Home
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php echo ($currentPage == 'internships.php') ? 'active' : ''; ?>"
             href="<?php echo $rootPath; ?>internships.php">
            <i class="fas fa-briefcase me-1"></i>Internships
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="<?php echo $rootPath; ?>index.php#contact">
            <i class="fas fa-envelope me-1"></i>Contact
          </a>
        </li>
      </ul>

      <!-- Auth Buttons -->
      <div class="d-flex align-items-center gap-2">
        <?php if (isset($_SESSION['student_id'])): ?>
          <a href="<?php echo $rootPath; ?>student-dashboard.php" class="btn btn-outline-primary btn-sm rounded-pill px-3">
            <i class="fas fa-user-circle me-1"></i>Dashboard
          </a>
          <a href="<?php echo $rootPath; ?>logout.php" class="btn btn-primary btn-sm rounded-pill px-3">
            <i class="fas fa-sign-out-alt me-1"></i>Logout
          </a>
        <?php elseif (isset($_SESSION['admin_id'])): ?>
          <a href="<?php echo $rootPath; ?>admin-dashboard.php" class="btn btn-outline-primary btn-sm rounded-pill px-3">
            <i class="fas fa-cog me-1"></i>Admin Panel
          </a>
          <a href="<?php echo $rootPath; ?>logout.php" class="btn btn-primary btn-sm rounded-pill px-3">
            <i class="fas fa-sign-out-alt me-1"></i>Logout
          </a>
        <?php else: ?>
          <a href="<?php echo $rootPath; ?>login.php" class="btn btn-outline-primary btn-sm rounded-pill px-3">
            <i class="fas fa-sign-in-alt me-1"></i>Login
          </a>
          <a href="<?php echo $rootPath; ?>login.php#register" class="btn btn-primary btn-sm rounded-pill px-3">
            <i class="fas fa-user-plus me-1"></i>Register
          </a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>
