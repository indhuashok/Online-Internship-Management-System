<?php
/**
 * Student Dashboard – student-dashboard.php
 * Internship Management System
 */
require_once 'includes/db.php';
requireStudentLogin();

$pageTitle  = 'Student Dashboard';
$studentId  = $_SESSION['student_id'];

// ── Fetch student details ────────────────────────
$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$studentId]);
$student = $stmt->fetch();
if (!$student) { session_destroy(); redirect('login.php'); }

// ── Handle profile/resume update ─────────────────
$updateMsg = '';
$updateType = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    /* Update Profile */
    if (isset($_POST['update_profile'])) {
        $name   = trim($_POST['name'] ?? '');
        $phone  = trim($_POST['phone'] ?? '');
        $skills = trim($_POST['skills'] ?? '');
        $cgpa   = trim($_POST['cgpa'] ?? '');
        $dept   = trim($_POST['department'] ?? '');

        $upd = $pdo->prepare("UPDATE students SET name=?, phone=?, skills=?, cgpa=?, department=? WHERE id=?");
        $upd->execute([$name, $phone, $skills, $cgpa, $dept, $studentId]);
        $_SESSION['student_name'] = $name;
        $student['name']   = $name;
        $student['phone']  = $phone;
        $student['skills'] = $skills;
        $student['cgpa']   = $cgpa;
        $student['department'] = $dept;
        $updateMsg  = 'Profile updated successfully!';
    }

    /* Upload/Update Resume */
    if (isset($_POST['upload_resume']) && !empty($_FILES['resume']['name'])) {
        $allowed = ['pdf','doc','docx'];
        $ext     = strtolower(pathinfo($_FILES['resume']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed)) {
            $updateMsg = 'Invalid file type. Use PDF, DOC, or DOCX.';
            $updateType = 'danger';
        } elseif ($_FILES['resume']['size'] > 5 * 1024 * 1024) {
            $updateMsg = 'File too large. Max size is 5 MB.';
            $updateType = 'danger';
        } else {
            $uploadDir = __DIR__ . '/uploads/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            // Delete old file if exists
            if ($student['resume_path'] && file_exists(__DIR__ . '/' . $student['resume_path'])) {
                @unlink(__DIR__ . '/' . $student['resume_path']);
            }
            $filename = 'resume_' . $studentId . '_' . time() . '.' . $ext;
            if (move_uploaded_file($_FILES['resume']['tmp_name'], $uploadDir . $filename)) {
                $resumePath = 'uploads/' . $filename;
                $pdo->prepare("UPDATE students SET resume_path=? WHERE id=?")->execute([$resumePath, $studentId]);
                $student['resume_path'] = $resumePath;
                $updateMsg = 'Resume uploaded successfully!';
            } else {
                $updateMsg = 'Upload failed. Check server permissions.';
                $updateType = 'danger';
            }
        }
    }
}

// ── Fetch applications with internship info ───────
$appStmt = $pdo->prepare("
    SELECT a.*, i.company_name, i.role, i.stipend, i.duration, i.location
    FROM applications a
    JOIN internships i ON i.id = a.internship_id
    WHERE a.student_id = ?
    ORDER BY a.applied_at DESC
");
$appStmt->execute([$studentId]);
$applications = $appStmt->fetchAll();

// ── Stats ────────────────────────────────────────
$statusCounts = ['Applied'=>0,'Under Review'=>0,'Selected'=>0,'Rejected'=>0];
foreach ($applications as $app) {
    if (isset($statusCounts[$app['status']])) {
        $statusCounts[$app['status']]++;
    }
}
$totalApps  = count($applications);
$chartLabels = json_encode(array_keys($statusCounts));
$chartValues = json_encode(array_values($statusCounts));

// Avatar initials
$initials = implode('', array_map(fn($w) => strtoupper($w[0]), array_slice(explode(' ', $student['name']), 0, 2)));

// Status badge helper
function statusBadge($status) {
    $map = [
        'Applied'      => 'status-applied',
        'Under Review' => 'status-under-review',
        'Selected'     => 'status-selected',
        'Rejected'     => 'status-rejected',
    ];
    $icon = ['Applied'=>'clock','Under Review'=>'search','Selected'=>'check-circle','Rejected'=>'times-circle'];
    $cls  = $map[$status] ?? 'status-applied';
    $ico  = $icon[$status] ?? 'circle';
    return "<span class='status-badge $cls'><i class='fas fa-$ico'></i> $status</span>";
}

// Active tab
$activeTab = $_GET['tab'] ?? 'overview';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?php echo h($pageTitle); ?> – InternPortal</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <link rel="stylesheet" href="assets/css/style.css"/>
</head>
<body>

<div class="dashboard-wrapper">

  <!-- ── Sidebar ── -->
  <aside class="dashboard-sidebar" id="dashSidebar">
    <a href="index.php" class="sidebar-logo">
      <div class="sidebar-logo-icon"><i class="fas fa-graduation-cap"></i></div>
      <span class="sidebar-logo-text">InternPortal</span>
    </a>

    <nav class="sidebar-nav">
      <div class="sidebar-section-label">Main Menu</div>

      <a href="?tab=overview" class="sidebar-link <?php echo $activeTab==='overview'?'active':''; ?>" data-dash-tab="overview">
        <i class="fas fa-tachometer-alt"></i> Overview
      </a>
      <a href="?tab=profile" class="sidebar-link <?php echo $activeTab==='profile'?'active':''; ?>" data-dash-tab="profile">
        <i class="fas fa-user-circle"></i> My Profile
      </a>
      <a href="?tab=applications" class="sidebar-link <?php echo $activeTab==='applications'?'active':''; ?>" data-dash-tab="applications">
        <i class="fas fa-file-alt"></i> My Applications
        <?php if ($totalApps): ?><span class="sidebar-badge"><?php echo $totalApps; ?></span><?php endif; ?>
      </a>
      <a href="?tab=resume" class="sidebar-link <?php echo $activeTab==='resume'?'active':''; ?>" data-dash-tab="resume">
        <i class="fas fa-file-upload"></i> Resume
      </a>
      <a href="?tab=notifications" class="sidebar-link <?php echo $activeTab==='notifications'?'active':''; ?>" data-dash-tab="notifications">
        <i class="fas fa-bell"></i> Notifications
        <?php if ($statusCounts['Selected']): ?><span class="sidebar-badge"><?php echo $statusCounts['Selected']; ?></span><?php endif; ?>
      </a>

      <div class="sidebar-section-label" style="margin-top:20px;">Browse</div>
      <a href="internships.php" class="sidebar-link">
        <i class="fas fa-briefcase"></i> All Internships
      </a>
      <a href="index.php" class="sidebar-link">
        <i class="fas fa-home"></i> Home
      </a>

      <div class="sidebar-section-label" style="margin-top:20px;">Account</div>
      <a href="logout.php" class="sidebar-link" style="color:#ef4444 !important;">
        <i class="fas fa-sign-out-alt"></i> Logout
      </a>
    </nav>

    <!-- Sidebar user -->
    <div class="sidebar-user">
      <div class="sidebar-user-avatar"><?php echo h($initials); ?></div>
      <div>
        <div class="sidebar-user-name"><?php echo h($student['name']); ?></div>
        <div class="sidebar-user-role"><?php echo h($student['department']); ?></div>
      </div>
    </div>
  </aside>

  <!-- Overlay (mobile) -->
  <div class="sidebar-overlay" id="sidebarOverlay"></div>

  <!-- ── Main Content ── -->
  <main class="dashboard-content">

    <!-- Top Bar -->
    <div class="dash-topbar">
      <div class="d-flex align-items-center gap-3">
        <button id="sidebarToggle"><i class="fas fa-bars"></i></button>
        <div class="dash-greeting">
          <h4>Hello, <?php echo h(explode(' ', $student['name'])[0]); ?>! 👋</h4>
          <p><?php echo date('l, d F Y'); ?> • Student Dashboard</p>
        </div>
      </div>
      <a href="internships.php" class="btn btn-primary rounded-pill">
        <i class="fas fa-search me-2"></i>Find Internships
      </a>
    </div>

    <!-- Flash / Update Message -->
    <?php if ($updateMsg): ?>
    <div class="alert flash-alert alert-<?php echo $updateType; ?> alert-dismissible mb-4">
      <i class="fas fa-<?php echo $updateType==='success'?'check-circle':'exclamation-circle'; ?> me-2"></i>
      <?php echo h($updateMsg); ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <!-- ============================================================
         TAB: OVERVIEW
    ============================================================ -->
    <div class="dash-tab-content <?php echo $activeTab!=='overview'?'d-none':''; ?>" id="dtab-overview">

      <!-- Stat Cards -->
      <div class="row g-4 mb-4">
        <?php
        $stats = [
          ['label'=>'Total Applications','value'=>$totalApps, 'icon'=>'fas fa-file-alt', 'color'=>'bg-blue-soft',   'bg_color'=>'#1a56db'],
          ['label'=>'Under Review',       'value'=>$statusCounts['Under Review'], 'icon'=>'fas fa-search', 'color'=>'bg-blue-soft', 'bg_color'=>'#3b82f6'],
          ['label'=>'Selected',           'value'=>$statusCounts['Selected'],    'icon'=>'fas fa-check-circle','color'=>'bg-green-soft','bg_color'=>'#10b981'],
          ['label'=>'Rejected',           'value'=>$statusCounts['Rejected'],    'icon'=>'fas fa-times-circle','color'=>'bg-red-soft', 'bg_color'=>'#ef4444'],
        ];
        foreach ($stats as $s): ?>
        <div class="col-lg-3 col-sm-6">
          <div class="stat-card">
            <div class="stat-card-icon <?php echo $s['color']; ?>">
              <i class="<?php echo $s['icon']; ?>"></i>
            </div>
            <div class="stat-card-number"><?php echo $s['value']; ?></div>
            <div class="stat-card-label"><?php echo $s['label']; ?></div>
            <div class="stat-card-bg" style="color:<?php echo $s['bg_color']; ?>;font-size:2rem;">
              <i class="<?php echo $s['icon']; ?>"></i>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>

      <div class="row g-4">
        <!-- Profile Card -->
        <div class="col-lg-4">
          <div class="profile-card mb-4">
            <div class="profile-avatar"><?php echo h($initials); ?></div>
            <div class="profile-name"><?php echo h($student['name']); ?></div>
            <div class="profile-dept"><?php echo h($student['department']); ?></div>
            <div class="profile-meta">
              <div class="profile-meta-item"><i class="fas fa-id-card"></i> <?php echo h($student['register_no']); ?></div>
              <div class="profile-meta-item"><i class="fas fa-envelope"></i> <?php echo h($student['email']); ?></div>
              <?php if ($student['phone']): ?>
              <div class="profile-meta-item"><i class="fas fa-phone"></i> <?php echo h($student['phone']); ?></div>
              <?php endif; ?>
              <?php if ($student['cgpa']): ?>
              <div class="profile-meta-item"><i class="fas fa-star"></i> CGPA: <?php echo h($student['cgpa']); ?></div>
              <?php endif; ?>
            </div>
          </div>

          <!-- Skills -->
          <?php if ($student['skills']): ?>
          <div class="dash-panel">
            <div class="dash-panel-title mb-3"><i class="fas fa-code me-2 text-primary"></i>My Skills</div>
            <div class="skills-tags">
              <?php foreach (array_map('trim', explode(',', $student['skills'])) as $sk): ?>
                <?php if($sk): ?><span class="skill-tag"><?php echo h($sk); ?></span><?php endif; ?>
              <?php endforeach; ?>
            </div>
          </div>
          <?php endif; ?>

          <!-- Resume Status -->
          <div class="dash-panel mt-3">
            <div class="dash-panel-title mb-3"><i class="fas fa-file-pdf me-2 text-primary"></i>Resume Status</div>
            <?php if ($student['resume_path']): ?>
              <div class="d-flex align-items-center gap-3">
                <div style="width:44px;height:44px;background:#d1fae5;border-radius:10px;display:flex;align-items:center;justify-content:center;color:#065f46;font-size:1.2rem;"><i class="fas fa-file-pdf"></i></div>
                <div>
                  <div style="font-weight:600;font-size:.9rem;">Resume Uploaded</div>
                  <div style="font-size:.8rem;color:var(--text-muted);"><?php echo basename($student['resume_path']); ?></div>
                </div>
              </div>
              <a href="<?php echo h($student['resume_path']); ?>" target="_blank" class="btn btn-outline-primary btn-sm rounded-pill mt-3 w-100">
                <i class="fas fa-eye me-1"></i>View Resume
              </a>
            <?php else: ?>
              <div class="text-center" style="color:var(--text-muted);font-size:.9rem;">
                <i class="fas fa-exclamation-triangle text-warning" style="font-size:1.5rem;display:block;margin-bottom:8px;"></i>
                No resume uploaded yet.
              </div>
              <a href="?tab=resume" class="btn btn-primary btn-sm rounded-pill mt-3 w-100">
                <i class="fas fa-upload me-1"></i>Upload Now
              </a>
            <?php endif; ?>
          </div>
        </div>

        <!-- Charts + Recent Applications -->
        <div class="col-lg-8">
          <!-- Doughnut chart -->
          <div class="dash-panel mb-4">
            <div class="dash-panel-header">
              <div class="dash-panel-title"><i class="fas fa-chart-pie me-2 text-primary"></i>Application Status Overview</div>
            </div>
            <?php if ($totalApps > 0): ?>
            <div class="chart-container" style="height:240px;">
              <canvas id="studentAppChart"
                      data-labels='<?php echo $chartLabels; ?>'
                      data-values='<?php echo $chartValues; ?>'></canvas>
            </div>
            <?php else: ?>
            <div class="text-center py-4" style="color:var(--text-muted);">
              <i class="fas fa-chart-pie" style="font-size:2rem;display:block;margin-bottom:12px;opacity:.3;"></i>
              No application data yet. <a href="internships.php">Apply to internships</a> to see stats.
            </div>
            <?php endif; ?>
          </div>

          <!-- Recent Applications -->
          <div class="dash-panel">
            <div class="dash-panel-header">
              <div class="dash-panel-title"><i class="fas fa-history me-2 text-primary"></i>Recent Applications</div>
              <a href="?tab=applications" class="btn btn-sm btn-outline-primary rounded-pill">View All</a>
            </div>
            <?php if (empty($applications)): ?>
              <div class="text-center py-4" style="color:var(--text-muted);">
                <i class="fas fa-folder-open" style="font-size:2rem;display:block;margin-bottom:10px;opacity:.3;"></i>
                No applications yet. <a href="internships.php">Start exploring!</a>
              </div>
            <?php else: ?>
              <?php foreach (array_slice($applications, 0, 4) as $app): ?>
              <div class="application-row">
                <div class="d-flex align-items-center gap-3">
                  <div style="width:44px;height:44px;background:linear-gradient(135deg,#1a56db,#0ea5e9);border-radius:10px;display:flex;align-items:center;justify-content:center;color:white;font-weight:700;font-size:1rem;flex-shrink:0;">
                    <?php echo strtoupper(substr($app['company_name'],0,1)); ?>
                  </div>
                  <div>
                    <div style="font-weight:700;font-size:.92rem;"><?php echo h($app['role']); ?></div>
                    <div style="font-size:.82rem;color:var(--text-muted);">
                      <?php echo h($app['company_name']); ?> · <?php echo h($app['location']); ?>
                    </div>
                  </div>
                </div>
                <div class="text-end">
                  <?php echo statusBadge($app['status']); ?>
                  <div style="font-size:.75rem;color:var(--text-muted);margin-top:4px;">
                    <?php echo date('d M Y', strtotime($app['applied_at'])); ?>
                  </div>
                </div>
              </div>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>

    <!-- ============================================================
         TAB: PROFILE
    ============================================================ -->
    <div class="dash-tab-content <?php echo $activeTab!=='profile'?'d-none':''; ?>" id="dtab-profile">
      <div class="row g-4">
        <div class="col-lg-8">
          <div class="dash-panel">
            <div class="dash-panel-header">
              <div class="dash-panel-title"><i class="fas fa-user-edit me-2 text-primary"></i>Edit Profile</div>
            </div>
            <form method="POST" class="needs-validation" novalidate>
              <input type="hidden" name="update_profile" value="1">
              <div class="row g-3">
                <div class="col-sm-6">
                  <label class="form-label">Full Name</label>
                  <input type="text" class="form-control" name="name" value="<?php echo h($student['name']); ?>" required>
                </div>
                <div class="col-sm-6">
                  <label class="form-label">Register Number</label>
                  <input type="text" class="form-control" value="<?php echo h($student['register_no']); ?>" readonly style="background:#f1f5f9;">
                </div>
                <div class="col-sm-6">
                  <label class="form-label">Department</label>
                  <select class="form-control filter-select" name="department" style="height:47px;">
                    <?php foreach(['Computer Science','Information Technology','Electronics','Mechanical','Civil','Electrical','MBA','MCA'] as $d): ?>
                      <option value="<?php echo $d; ?>" <?php echo $student['department']===$d?'selected':''; ?>><?php echo $d; ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="col-sm-6">
                  <label class="form-label">Phone Number</label>
                  <input type="tel" class="form-control" name="phone" value="<?php echo h($student['phone'] ?? ''); ?>" placeholder="9876543210">
                </div>
                <div class="col-sm-6">
                  <label class="form-label">CGPA</label>
                  <input type="text" class="form-control" name="cgpa" value="<?php echo h($student['cgpa'] ?? ''); ?>" placeholder="8.5">
                </div>
                <div class="col-sm-6">
                  <label class="form-label">Email (read-only)</label>
                  <input type="email" class="form-control" value="<?php echo h($student['email']); ?>" readonly style="background:#f1f5f9;">
                </div>
                <div class="col-12">
                  <label class="form-label">Skills (comma-separated)</label>
                  <input type="text" class="form-control" name="skills" value="<?php echo h($student['skills'] ?? ''); ?>" placeholder="Python, Java, React, MySQL">
                </div>
                <div class="col-12">
                  <button type="submit" class="btn btn-primary rounded-pill px-4">
                    <i class="fas fa-save me-2"></i>Save Changes
                  </button>
                </div>
              </div>
            </form>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="profile-card">
            <div class="profile-avatar"><?php echo h($initials); ?></div>
            <div class="profile-name"><?php echo h($student['name']); ?></div>
            <div class="profile-dept"><?php echo h($student['department']); ?></div>
            <div class="profile-meta">
              <div class="profile-meta-item"><i class="fas fa-id-card"></i> <?php echo h($student['register_no']); ?></div>
              <div class="profile-meta-item"><i class="fas fa-envelope"></i> <?php echo h($student['email']); ?></div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- ============================================================
         TAB: APPLICATIONS
    ============================================================ -->
    <div class="dash-tab-content <?php echo $activeTab!=='applications'?'d-none':''; ?>" id="dtab-applications">
      <div class="dash-panel">
        <div class="dash-panel-header">
          <div class="dash-panel-title"><i class="fas fa-file-alt me-2 text-primary"></i>All Applications (<?php echo $totalApps; ?>)</div>
          <a href="internships.php" class="btn btn-primary btn-sm rounded-pill"><i class="fas fa-plus me-1"></i>Apply More</a>
        </div>

        <?php if (empty($applications)): ?>
          <div class="text-center py-5" style="color:var(--text-muted);">
            <i class="fas fa-folder-open" style="font-size:2.5rem;display:block;margin-bottom:12px;opacity:.3;"></i>
            <p>You haven't applied to any internships yet.</p>
            <a href="internships.php" class="btn btn-primary rounded-pill">Browse Internships</a>
          </div>
        <?php else: ?>

        <!-- Status filter tabs -->
        <div class="d-flex gap-2 mb-4 flex-wrap">
          <button class="btn btn-sm btn-primary rounded-pill app-filter-btn active" data-filter="all">All (<?php echo $totalApps; ?>)</button>
          <?php foreach ($statusCounts as $s => $c): if($c): ?>
          <button class="btn btn-sm btn-outline-secondary rounded-pill app-filter-btn" data-filter="<?php echo $s; ?>"><?php echo $s; ?> (<?php echo $c; ?>)</button>
          <?php endif; endforeach; ?>
        </div>

        <div class="admin-table-wrapper">
          <table class="table align-middle">
            <thead>
              <tr>
                <th>#</th>
                <th>Company</th>
                <th>Role</th>
                <th>Location</th>
                <th>Stipend</th>
                <th>Applied On</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody id="appTableBody">
              <?php foreach ($applications as $i => $app): ?>
              <tr class="app-row" data-status="<?php echo h($app['status']); ?>">
                <td><?php echo $i+1; ?></td>
                <td>
                  <div class="d-flex align-items-center gap-2">
                    <div style="width:36px;height:36px;background:linear-gradient(135deg,#1a56db,#0ea5e9);border-radius:8px;display:flex;align-items:center;justify-content:center;color:white;font-weight:700;font-size:.85rem;flex-shrink:0;">
                      <?php echo strtoupper(substr($app['company_name'],0,1)); ?>
                    </div>
                    <span style="font-weight:600;"><?php echo h($app['company_name']); ?></span>
                  </div>
                </td>
                <td><?php echo h($app['role']); ?></td>
                <td><i class="fas fa-map-marker-alt text-muted me-1"></i><?php echo h($app['location']); ?></td>
                <td style="font-weight:600;color:var(--success);"><?php echo h($app['stipend']); ?></td>
                <td style="white-space:nowrap;"><?php echo date('d M Y', strtotime($app['applied_at'])); ?></td>
                <td><?php echo statusBadge($app['status']); ?></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- ============================================================
         TAB: RESUME
    ============================================================ -->
    <div class="dash-tab-content <?php echo $activeTab!=='resume'?'d-none':''; ?>" id="dtab-resume">
      <div class="row g-4">
        <div class="col-lg-7">
          <div class="dash-panel">
            <div class="dash-panel-header">
              <div class="dash-panel-title"><i class="fas fa-file-upload me-2 text-primary"></i>Upload / Update Resume</div>
            </div>
            <form method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
              <input type="hidden" name="upload_resume" value="1">
              <div class="upload-area mb-4">
                <input type="file" name="resume" accept=".pdf,.doc,.docx" required>
                <div class="upload-icon"><i class="fas fa-cloud-upload-alt"></i></div>
                <div style="font-size:.95rem;font-weight:600;margin-bottom:6px;">Drag & Drop your resume here</div>
                <div style="font-size:.85rem;color:var(--text-muted);">or click to browse files</div>
                <div class="upload-filename mt-2" style="font-size:.85rem;color:var(--primary);font-weight:600;"></div>
                <small class="text-muted d-block mt-2">Supported: PDF, DOC, DOCX • Max size: 5 MB</small>
              </div>
              <button type="submit" class="btn btn-primary rounded-pill px-4">
                <i class="fas fa-upload me-2"></i>Upload Resume
              </button>
            </form>
          </div>
        </div>
        <div class="col-lg-5">
          <div class="dash-panel">
            <div class="dash-panel-title mb-3"><i class="fas fa-file me-2 text-primary"></i>Current Resume</div>
            <?php if ($student['resume_path']): ?>
              <div style="background:var(--bg-body);border-radius:var(--radius-md);padding:20px;text-align:center;">
                <i class="fas fa-file-pdf" style="font-size:3rem;color:#ef4444;margin-bottom:12px;display:block;"></i>
                <div style="font-weight:700;"><?php echo basename($student['resume_path']); ?></div>
                <div style="font-size:.82rem;color:var(--text-muted);margin:6px 0 16px;">Resume on file</div>
                <a href="<?php echo h($student['resume_path']); ?>" target="_blank" class="btn btn-outline-primary btn-sm rounded-pill w-100">
                  <i class="fas fa-eye me-1"></i>Preview Resume
                </a>
              </div>
            <?php else: ?>
              <div class="text-center py-4" style="color:var(--text-muted);">
                <i class="fas fa-file-times" style="font-size:2.5rem;display:block;margin-bottom:12px;opacity:.3;"></i>
                No resume uploaded. Upload one to start applying!
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>

    <!-- ============================================================
         TAB: NOTIFICATIONS
    ============================================================ -->
    <div class="dash-tab-content <?php echo $activeTab!=='notifications'?'d-none':''; ?>" id="dtab-notifications">
      <div class="dash-panel">
        <div class="dash-panel-header">
          <div class="dash-panel-title"><i class="fas fa-bell me-2 text-primary"></i>Notifications & Updates</div>
        </div>

        <?php if (empty($applications)): ?>
          <div class="text-center py-5" style="color:var(--text-muted);">
            <i class="fas fa-bell-slash" style="font-size:2.5rem;display:block;margin-bottom:12px;opacity:.3;"></i>
            No notifications yet.
          </div>
        <?php else: ?>
          <?php
          $notifMap = [
            'Applied'      => ['icon'=>'paper-plane','bg'=>'bg-blue-soft',   'msg'=>'Your application was submitted successfully.'],
            'Under Review' => ['icon'=>'search',     'bg'=>'bg-yellow-soft', 'msg'=>'Your application is being reviewed by the recruiter.'],
            'Selected'     => ['icon'=>'trophy',     'bg'=>'bg-green-soft',  'msg'=>'Congratulations! You have been selected. Expect further communication.'],
            'Rejected'     => ['icon'=>'times',      'bg'=>'bg-red-soft',    'msg'=>'Your application was not shortlisted this time. Keep applying!'],
          ];
          foreach ($applications as $app):
            $n = $notifMap[$app['status']];
          ?>
          <div class="notif-item">
            <div class="notif-icon <?php echo $n['bg']; ?>">
              <i class="fas fa-<?php echo $n['icon']; ?>"></i>
            </div>
            <div>
              <div class="notif-title"><?php echo h($app['role']); ?> @ <?php echo h($app['company_name']); ?></div>
              <div style="font-size:.85rem;color:var(--text-secondary);margin-bottom:4px;"><?php echo $n['msg']; ?></div>
              <div class="notif-time"><i class="fas fa-clock me-1"></i><?php echo date('d M Y, h:i A', strtotime($app['applied_at'])); ?></div>
            </div>
            <div class="ms-auto"><?php echo statusBadge($app['status']); ?></div>
          </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>

  </main><!-- /.dashboard-content -->
</div><!-- /.dashboard-wrapper -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="assets/js/main.js"></script>

<script>
// Tab switching via URL hash
(function(){
  const activeTab = '<?php echo h($activeTab); ?>';
  // Activate sidebar link
  document.querySelectorAll('[data-dash-tab]').forEach(l => {
    if(l.dataset.dashTab === activeTab) l.classList.add('active');
    else l.classList.remove('active');
  });
  // Show correct panel
  document.querySelectorAll('.dash-tab-content').forEach(p => {
    p.classList.toggle('d-none', p.id !== 'dtab-' + activeTab);
  });
  // Re-wire tab buttons to update URL
  document.querySelectorAll('[data-dash-tab]').forEach(l => {
    l.addEventListener('click', e => {
      e.preventDefault();
      const tab = l.dataset.dashTab;
      history.pushState({}, '', '?tab=' + tab);
      document.querySelectorAll('[data-dash-tab]').forEach(b => b.classList.toggle('active', b.dataset.dashTab === tab));
      document.querySelectorAll('.dash-tab-content').forEach(p => p.classList.toggle('d-none', p.id !== 'dtab-' + tab));
    });
  });
})();

// Application status filter
document.querySelectorAll('.app-filter-btn').forEach(btn => {
  btn.addEventListener('click', function(){
    document.querySelectorAll('.app-filter-btn').forEach(b => b.classList.remove('active','btn-primary'));
    this.classList.add('active','btn-primary');
    const f = this.dataset.filter;
    document.querySelectorAll('.app-row').forEach(row => {
      row.style.display = (f === 'all' || row.dataset.status === f) ? '' : 'none';
    });
  });
});
</script>
</body>
</html>
