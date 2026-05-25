<?php
/**
 * Student Login & Registration Page – login.php
 * Internship Management System
 */
require_once 'includes/db.php';
$pageTitle = 'Login & Register';

$loginError = '';
$registerError = '';
$registerSuccess = '';

// ── Handle POST ─────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    /* ── REGISTRATION ── */
    if (isset($_POST['action']) && $_POST['action'] === 'register') {
        $name        = trim($_POST['name'] ?? '');
        $register_no = trim($_POST['register_no'] ?? '');
        $department  = trim($_POST['department'] ?? '');
        $email       = trim($_POST['email'] ?? '');
        $password    = $_POST['password'] ?? '';
        $confirm     = $_POST['confirm_password'] ?? '';
        $skills      = trim($_POST['skills'] ?? '');
        $phone       = trim($_POST['phone'] ?? '');

        if (!$name || !$register_no || !$department || !$email || !$password) {
            $registerError = 'Please fill in all required fields.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $registerError = 'Please enter a valid email address.';
        } elseif (strlen($password) < 6) {
            $registerError = 'Password must be at least 6 characters.';
        } elseif ($password !== $confirm) {
            $registerError = 'Passwords do not match.';
        } else {
            // Check existing email / register_no
            $check = $pdo->prepare("SELECT id FROM students WHERE email = ? OR register_no = ?");
            $check->execute([$email, $register_no]);
            if ($check->fetch()) {
                $registerError = 'Email or Register Number already exists.';
            } else {
                // Handle resume upload
                $resumePath = null;
                if (!empty($_FILES['resume']['name'])) {
                    $allowed = ['pdf','doc','docx'];
                    $ext     = strtolower(pathinfo($_FILES['resume']['name'], PATHINFO_EXTENSION));
                    if (!in_array($ext, $allowed)) {
                        $registerError = 'Resume must be PDF, DOC, or DOCX.';
                    } elseif ($_FILES['resume']['size'] > 5 * 1024 * 1024) {
                        $registerError = 'Resume size must be under 5 MB.';
                    } else {
                        $uploadDir  = __DIR__ . '/uploads/';
                        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
                        $filename   = 'resume_' . time() . '_' . preg_replace('/[^a-zA-Z0-9.]/', '_', basename($_FILES['resume']['name']));
                        $uploadPath = $uploadDir . $filename;
                        if (move_uploaded_file($_FILES['resume']['tmp_name'], $uploadPath)) {
                            $resumePath = 'uploads/' . $filename;
                        }
                    }
                }

                if (!$registerError) {
                    $hashedPw = password_hash($password, PASSWORD_DEFAULT);
                    $ins = $pdo->prepare("INSERT INTO students (name, register_no, department, email, password, skills, phone, resume_path) VALUES (?,?,?,?,?,?,?,?)");
                    $ins->execute([$name, $register_no, $department, $email, $hashedPw, $skills, $phone, $resumePath]);
                    $registerSuccess = 'Registration successful! You can now login.';
                }
            }
        }
    }

    /* ── LOGIN ── */
    if (isset($_POST['action']) && $_POST['action'] === 'login') {
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (!$email || !$password) {
            $loginError = 'Please enter both email and password.';
        } else {
            $stmt = $pdo->prepare("SELECT * FROM students WHERE email = ?");
            $stmt->execute([$email]);
            $student = $stmt->fetch();

            if ($student && password_verify($password, $student['password'])) {
                $_SESSION['student_id']   = $student['id'];
                $_SESSION['student_name'] = $student['name'];
                $_SESSION['student_email']= $student['email'];
                redirect('student-dashboard.php');
            } else {
                $loginError = 'Invalid email or password. Please try again.';
            }
        }
    }
}

// If already logged in, redirect
if (isset($_SESSION['student_id'])) redirect('student-dashboard.php');
if (isset($_SESSION['admin_id']))   redirect('admin-dashboard.php');

include 'includes/header.php';
?>

<style>
/* Auth page specific overrides */
body { background: var(--bg-body); }
#mainNavbar { display: none; }
.auth-form-panel { display: none; }
.auth-form-panel.active { display: block; }

@media (max-width:991.98px) {
  .auth-page { flex-direction: column; }
  .auth-left  { flex: none; width: 100%; min-height: 250px; padding: 40px 24px; }
  .auth-right { padding: 32px 20px; }
}
</style>

<div class="auth-page">

  <!-- ── Left Panel ── -->
  <div class="auth-left">
    <div class="auth-illustration">
      <div class="auth-illus-icon">
        <i class="fas fa-graduation-cap"></i>
      </div>
      <h2 class="auth-illus-title">InternPortal</h2>
      <p class="auth-illus-text">Your gateway to top internships. Join thousands of students building their careers with leading companies.</p>

      <div class="auth-stats-row">
        <div class="auth-stat">
          <div class="auth-stat-num">1200+</div>
          <div class="auth-stat-lbl">Students</div>
        </div>
        <div class="auth-stat">
          <div class="auth-stat-num">500+</div>
          <div class="auth-stat-lbl">Internships</div>
        </div>
        <div class="auth-stat">
          <div class="auth-stat-num">250+</div>
          <div class="auth-stat-lbl">Companies</div>
        </div>
      </div>

      <!-- Benefits list -->
      <div style="margin-top:32px;text-align:left;">
        <?php foreach(['Free to register & apply', 'Real-time application tracking', 'Resume upload & management', 'Get interview notifications'] as $b): ?>
          <div style="display:flex;align-items:center;gap:10px;color:rgba(255,255,255,.8);font-size:.9rem;margin-bottom:12px;">
            <span style="width:22px;height:22px;background:rgba(74,222,128,.2);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
              <i class="fas fa-check" style="color:#4ade80;font-size:.65rem;"></i>
            </span>
            <?php echo $b; ?>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Back to Home -->
    <a href="index.php" style="position:absolute;top:20px;left:20px;color:rgba(255,255,255,.65);font-size:.88rem;display:flex;align-items:center;gap:6px;text-decoration:none;">
      <i class="fas fa-arrow-left"></i> Back to Home
    </a>
  </div>

  <!-- ── Right Panel ── -->
  <div class="auth-right">
    <div class="auth-form-wrapper">
      <div class="auth-card">

        <!-- Tabs -->
        <div class="auth-tabs mb-0">
          <button class="auth-tab-btn active" data-target="loginForm" id="loginTabBtn">
            <i class="fas fa-sign-in-alt me-2"></i>Login
          </button>
          <button class="auth-tab-btn" data-target="registerForm" id="registerTabBtn">
            <i class="fas fa-user-plus me-2"></i>Register
          </button>
        </div>

        <div class="divider mt-3 mb-4"></div>

        <!-- ── LOGIN FORM ── -->
        <div class="auth-form-panel active" id="loginForm">
          <h4 style="font-weight:800;margin-bottom:6px;">Welcome Back! 👋</h4>
          <p style="color:var(--text-muted);font-size:.9rem;margin-bottom:24px;">Login to your student account to continue.</p>

          <?php if ($loginError): ?>
            <div class="alert flash-alert alert-danger">
              <i class="fas fa-exclamation-circle"></i> <?php echo h($loginError); ?>
            </div>
          <?php endif; ?>

          <form method="POST" class="needs-validation" novalidate>
            <input type="hidden" name="action" value="login">

            <div class="mb-3">
              <label class="form-label"><i class="fas fa-envelope me-1 text-primary"></i> Email Address</label>
              <div class="input-group-icon">
                <span class="input-icon"><i class="fas fa-envelope"></i></span>
                <input type="email" class="form-control" name="email" placeholder="you@college.edu"
                       value="<?php echo isset($_POST['email']) && $_POST['action']==='login' ? h($_POST['email']) : ''; ?>" required>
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
              <i class="fas fa-sign-in-alt me-2"></i>Login to Account
            </button>
          </form>

          <div class="text-center mt-4" style="font-size:.9rem;color:var(--text-muted);">
            Don't have an account?
            <button class="btn btn-link p-0 fw-bold" onclick="document.querySelector('[data-target=registerForm]').click()">Register here</button>
          </div>

          <div class="divider"></div>
          <div class="text-center" style="font-size:.85rem;color:var(--text-muted);">
            Are you an Admin? <a href="admin-login.php" class="fw-bold">Admin Login</a>
          </div>

          <!-- Demo credentials hint -->
          <div style="background:var(--primary-light);border-radius:var(--radius-md);padding:12px 16px;margin-top:16px;font-size:.82rem;color:var(--primary);">
            <i class="fas fa-info-circle me-1"></i>
            <strong>Demo:</strong> arjun@student.com &nbsp;|&nbsp; Password: <strong>password</strong><br>
            <small style="opacity:.8;">Import <code>database.sql</code> into phpMyAdmin first.</small>
          </div>
        </div>

        <!-- ── REGISTER FORM ── -->
        <div class="auth-form-panel" id="registerForm">
          <h4 style="font-weight:800;margin-bottom:6px;">Create Account 🚀</h4>
          <p style="color:var(--text-muted);font-size:.9rem;margin-bottom:24px;">Fill in your details to get started for free.</p>

          <?php if ($registerError): ?>
            <div class="alert flash-alert alert-danger">
              <i class="fas fa-exclamation-circle"></i> <?php echo h($registerError); ?>
            </div>
          <?php endif; ?>
          <?php if ($registerSuccess): ?>
            <div class="alert flash-alert alert-success">
              <i class="fas fa-check-circle"></i> <?php echo h($registerSuccess); ?>
            </div>
          <?php endif; ?>

          <form method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
            <input type="hidden" name="action" value="register">

            <div class="row g-3">
              <div class="col-12">
                <label class="form-label"><i class="fas fa-user me-1 text-primary"></i> Full Name <span class="text-danger">*</span></label>
                <div class="input-group-icon">
                  <span class="input-icon"><i class="fas fa-user"></i></span>
                  <input type="text" class="form-control" name="name" placeholder="Arjun Sharma" required
                         value="<?php echo isset($_POST['name']) ? h($_POST['name']) : ''; ?>">
                </div>
                <div class="invalid-feedback">Full name is required.</div>
              </div>

              <div class="col-sm-6">
                <label class="form-label"><i class="fas fa-id-card me-1 text-primary"></i> Register No. <span class="text-danger">*</span></label>
                <div class="input-group-icon">
                  <span class="input-icon"><i class="fas fa-id-card"></i></span>
                  <input type="text" class="form-control" name="register_no" placeholder="CS2024001" required
                         value="<?php echo isset($_POST['register_no']) ? h($_POST['register_no']) : ''; ?>">
                </div>
                <div class="invalid-feedback">Register number required.</div>
              </div>

              <div class="col-sm-6">
                <label class="form-label"><i class="fas fa-building me-1 text-primary"></i> Department <span class="text-danger">*</span></label>
                <select class="form-control filter-select" name="department" required style="height:47px;">
                  <option value="">Select Department</option>
                  <?php foreach(['Computer Science','Information Technology','Electronics','Mechanical','Civil','Electrical','MBA','MCA'] as $d): ?>
                    <option value="<?php echo $d; ?>" <?php echo (isset($_POST['department']) && $_POST['department']==$d)?'selected':''; ?>><?php echo $d; ?></option>
                  <?php endforeach; ?>
                </select>
                <div class="invalid-feedback">Please select your department.</div>
              </div>

              <div class="col-12">
                <label class="form-label"><i class="fas fa-envelope me-1 text-primary"></i> Email Address <span class="text-danger">*</span></label>
                <div class="input-group-icon">
                  <span class="input-icon"><i class="fas fa-envelope"></i></span>
                  <input type="email" class="form-control" name="email" placeholder="you@college.edu" required
                         value="<?php echo isset($_POST['email']) && $_POST['action']==='register' ? h($_POST['email']) : ''; ?>">
                </div>
                <div class="invalid-feedback">Valid email required.</div>
              </div>

              <div class="col-sm-6">
                <label class="form-label"><i class="fas fa-lock me-1 text-primary"></i> Password <span class="text-danger">*</span></label>
                <div class="input-group-icon password-field">
                  <span class="input-icon"><i class="fas fa-lock"></i></span>
                  <input type="password" class="form-control" name="password" placeholder="Min 6 chars" required minlength="6">
                  <button type="button" class="password-toggle"><i class="fas fa-eye"></i></button>
                </div>
                <div class="invalid-feedback">Min 6 characters.</div>
              </div>

              <div class="col-sm-6">
                <label class="form-label"><i class="fas fa-lock me-1 text-primary"></i> Confirm Password <span class="text-danger">*</span></label>
                <div class="input-group-icon password-field">
                  <span class="input-icon"><i class="fas fa-lock"></i></span>
                  <input type="password" class="form-control" name="confirm_password" placeholder="Repeat password" required>
                  <button type="button" class="password-toggle"><i class="fas fa-eye"></i></button>
                </div>
                <div class="invalid-feedback">Passwords must match.</div>
              </div>

              <div class="col-sm-6">
                <label class="form-label"><i class="fas fa-phone me-1 text-primary"></i> Phone Number</label>
                <div class="input-group-icon">
                  <span class="input-icon"><i class="fas fa-phone"></i></span>
                  <input type="tel" class="form-control" name="phone" placeholder="9876543210"
                         value="<?php echo isset($_POST['phone']) ? h($_POST['phone']) : ''; ?>">
                </div>
              </div>

              <div class="col-sm-6">
                <label class="form-label"><i class="fas fa-code me-1 text-primary"></i> Skills</label>
                <div class="input-group-icon">
                  <span class="input-icon"><i class="fas fa-code"></i></span>
                  <input type="text" class="form-control" name="skills" placeholder="Python, Java, React"
                         value="<?php echo isset($_POST['skills']) ? h($_POST['skills']) : ''; ?>">
                </div>
                <small class="text-muted" style="font-size:.78rem;">Comma-separated skills</small>
              </div>

              <div class="col-12">
                <label class="form-label"><i class="fas fa-file-pdf me-1 text-primary"></i> Upload Resume (PDF/DOC)</label>
                <div class="upload-area" style="padding:24px;">
                  <input type="file" name="resume" accept=".pdf,.doc,.docx" style="display:none;">
                  <div class="upload-icon" style="font-size:1.8rem;margin-bottom:8px;"><i class="fas fa-cloud-upload-alt"></i></div>
                  <div style="font-size:.88rem;color:var(--text-muted);">Click to upload or drag & drop</div>
                  <div class="upload-filename mt-2" style="font-size:.82rem;color:var(--primary);font-weight:600;"></div>
                  <small class="text-muted" style="font-size:.75rem;">PDF, DOC, DOCX up to 5 MB</small>
                </div>
              </div>

              <div class="col-12">
                <button type="submit" class="btn btn-primary w-100 py-3 rounded-pill" style="font-size:1rem;">
                  <i class="fas fa-user-plus me-2"></i>Create My Account
                </button>
              </div>
            </div>
          </form>

          <div class="text-center mt-3" style="font-size:.9rem;color:var(--text-muted);">
            Already have an account?
            <button class="btn btn-link p-0 fw-bold" onclick="document.querySelector('[data-target=loginForm]').click()">Login here</button>
          </div>
        </div>

      </div><!-- /.auth-card -->
    </div><!-- /.auth-form-wrapper -->
  </div><!-- /.auth-right -->
</div><!-- /.auth-page -->

<script>
// Password confirm validation
document.querySelector('[name=confirm_password]')?.addEventListener('input', function(){
  const pw = document.querySelector('[name=password]')?.value;
  this.setCustomValidity(this.value !== pw ? 'Passwords do not match' : '');
});

// Auto-switch to register tab via hash
if(location.hash === '#register'){
  document.querySelector('[data-target="registerForm"]')?.click();
}
</script>

<?php
// Minimal footer without navbar
echo '<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>';
echo '<script src="assets/js/main.js"></script>';
echo '</body></html>';
?>
