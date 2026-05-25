<?php
/**
 * Admin Dashboard – admin-dashboard.php
 * Internship Management System
 * Features: Manage students, internships, applications, analytics
 */
require_once 'includes/db.php';
requireAdminLogin();

$pageTitle  = 'Admin Dashboard';
$adminName  = $_SESSION['admin_username'] ?? 'Admin';
$activeTab  = $_GET['tab'] ?? 'overview';

/* ────────────────────────────────────────────────
   CRUD ACTIONS
──────────────────────────────────────────────── */
$msg     = '';
$msgType = 'success';

/* ── ADD INTERNSHIP ── */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_internship'])) {
    $fields = ['company_name','role','duration','stipend','skills_required','description','location','openings'];
    $data   = [];
    foreach ($fields as $f) $data[$f] = trim($_POST[$f] ?? '');
    if (!$data['company_name'] || !$data['role'] || !$data['stipend']) {
        $msg = 'Company name, role, and stipend are required.'; $msgType = 'danger';
    } else {
        $ins = $pdo->prepare("INSERT INTO internships (company_name,role,duration,stipend,skills_required,description,location,openings) VALUES (?,?,?,?,?,?,?,?)");
        $ins->execute(array_values($data));
        $msg = 'Internship added successfully!';
    }
    $activeTab = 'internships';
}

/* ── EDIT INTERNSHIP ── */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_internship'])) {
    $id  = (int)$_POST['internship_id'];
    $upd = $pdo->prepare("UPDATE internships SET company_name=?,role=?,duration=?,stipend=?,skills_required=?,description=?,location=?,openings=? WHERE id=?");
    $upd->execute([
        trim($_POST['company_name'] ?? ''), trim($_POST['role'] ?? ''), trim($_POST['duration'] ?? ''),
        trim($_POST['stipend'] ?? ''), trim($_POST['skills_required'] ?? ''), trim($_POST['description'] ?? ''),
        trim($_POST['location'] ?? ''), (int)($_POST['openings'] ?? 1), $id
    ]);
    $msg = 'Internship updated successfully!'; $activeTab = 'internships';
}

/* ── DELETE INTERNSHIP ── */
if (isset($_GET['delete_internship'])) {
    $id = (int)$_GET['delete_internship'];
    $pdo->prepare("DELETE FROM internships WHERE id=?")->execute([$id]);
    $msg = 'Internship deleted.'; $activeTab = 'internships';
}

/* ── DELETE STUDENT ── */
if (isset($_GET['delete_student'])) {
    $id = (int)$_GET['delete_student'];
    $pdo->prepare("DELETE FROM students WHERE id=?")->execute([$id]);
    $msg = 'Student removed.'; $activeTab = 'students';
}

/* ── UPDATE APPLICATION STATUS ── */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_app_status'])) {
    $id     = (int)$_POST['application_id'];
    $status = $_POST['status'] ?? 'Applied';
    $allowed = ['Applied','Under Review','Selected','Rejected'];
    if (in_array($status, $allowed)) {
        $pdo->prepare("UPDATE applications SET status=? WHERE id=?")->execute([$status, $id]);
        $msg = 'Application status updated to ' . $status . '.';
    }
    $activeTab = 'applications';
}

/* ────────────────────────────────────────────────
   DATA FETCHING
──────────────────────────────────────────────── */
// Analytics counts
$totalStudents     = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
$totalInternships  = $pdo->query("SELECT COUNT(*) FROM internships")->fetchColumn();
$totalApplications = $pdo->query("SELECT COUNT(*) FROM applications")->fetchColumn();
$selectedStudents  = $pdo->query("SELECT COUNT(*) FROM applications WHERE status='Selected'")->fetchColumn();
$underReview       = $pdo->query("SELECT COUNT(*) FROM applications WHERE status='Under Review'")->fetchColumn();
$rejectedApps      = $pdo->query("SELECT COUNT(*) FROM applications WHERE status='Rejected'")->fetchColumn();

// All students
$students     = $pdo->query("SELECT s.*, (SELECT COUNT(*) FROM applications WHERE student_id=s.id) AS app_count FROM students s ORDER BY s.created_at DESC")->fetchAll();

// All internships
$internships  = $pdo->query("SELECT i.*, (SELECT COUNT(*) FROM applications WHERE internship_id=i.id) AS app_count FROM internships i ORDER BY i.created_at DESC")->fetchAll();

// All applications (with joins)
$applications = $pdo->query("
    SELECT a.*, s.name AS student_name, s.register_no, s.department, s.email AS student_email,
           i.company_name, i.role, i.stipend
    FROM applications a
    JOIN students s ON s.id = a.student_id
    JOIN internships i ON i.id = a.internship_id
    ORDER BY a.applied_at DESC
")->fetchAll();

// Chart: top 6 internships by application count
$barData = $pdo->query("
    SELECT i.company_name, COUNT(a.id) AS cnt
    FROM internships i
    LEFT JOIN applications a ON a.internship_id = i.id
    GROUP BY i.id
    ORDER BY cnt DESC
    LIMIT 6
")->fetchAll();
$barLabels = json_encode(array_column($barData, 'company_name'));
$barValues = json_encode(array_column($barData, 'cnt'));

// Donut data
$donutLabels = json_encode(['Applied','Under Review','Selected','Rejected']);
$donutVals   = json_encode([
    $pdo->query("SELECT COUNT(*) FROM applications WHERE status='Applied'")->fetchColumn(),
    $underReview, $selectedStudents, $rejectedApps
]);

// Department distribution
$deptData = $pdo->query("SELECT department, COUNT(*) AS cnt FROM students GROUP BY department ORDER BY cnt DESC")->fetchAll();

// Status badge helper
function adminStatusBadge($status) {
    $map  = ['Applied'=>'status-applied','Under Review'=>'status-under-review','Selected'=>'status-selected','Rejected'=>'status-rejected'];
    $icon = ['Applied'=>'clock','Under Review'=>'search','Selected'=>'check-circle','Rejected'=>'times-circle'];
    $cls  = $map[$status] ?? 'status-applied';
    $ico  = $icon[$status] ?? 'circle';
    return "<span class='status-badge $cls'><i class='fas fa-$ico'></i> $status</span>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Dashboard – InternPortal</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <link rel="stylesheet" href="assets/css/style.css"/>
</head>
<body>

<div class="dashboard-wrapper">

  <!-- ════════════════════════════
       ADMIN SIDEBAR
  ═════════════════════════════ -->
  <aside class="dashboard-sidebar" id="dashSidebar">
    <a href="index.php" class="sidebar-logo">
      <div class="sidebar-logo-icon"><i class="fas fa-graduation-cap"></i></div>
      <span class="sidebar-logo-text">InternPortal</span>
    </a>

    <nav class="sidebar-nav">
      <div class="sidebar-section-label">Dashboard</div>
      <a href="?tab=overview"      class="sidebar-link <?php echo $activeTab==='overview'?'active':''; ?>"      data-admin-tab="overview">
        <i class="fas fa-tachometer-alt"></i> Overview
      </a>

      <div class="sidebar-section-label">Management</div>
      <a href="?tab=students"      class="sidebar-link <?php echo $activeTab==='students'?'active':''; ?>"      data-admin-tab="students">
        <i class="fas fa-user-graduate"></i> Manage Students
        <span class="sidebar-badge"><?php echo $totalStudents; ?></span>
      </a>
      <a href="?tab=internships"   class="sidebar-link <?php echo $activeTab==='internships'?'active':''; ?>"   data-admin-tab="internships">
        <i class="fas fa-briefcase"></i> Manage Internships
        <span class="sidebar-badge"><?php echo $totalInternships; ?></span>
      </a>
      <a href="?tab=applications"  class="sidebar-link <?php echo $activeTab==='applications'?'active':''; ?>"  data-admin-tab="applications">
        <i class="fas fa-file-alt"></i> Applications
        <span class="sidebar-badge"><?php echo $totalApplications; ?></span>
      </a>
      <a href="?tab=analytics"     class="sidebar-link <?php echo $activeTab==='analytics'?'active':''; ?>"     data-admin-tab="analytics">
        <i class="fas fa-chart-bar"></i> Analytics
      </a>

      <div class="sidebar-section-label" style="margin-top:20px;">Account</div>
      <a href="index.php" class="sidebar-link"><i class="fas fa-home"></i> View Site</a>
      <a href="logout.php" class="sidebar-link" style="color:#ef4444 !important;">
        <i class="fas fa-sign-out-alt"></i> Logout
      </a>
    </nav>

    <div class="sidebar-user">
      <div class="sidebar-user-avatar"><i class="fas fa-shield-alt"></i></div>
      <div>
        <div class="sidebar-user-name"><?php echo h($adminName); ?></div>
        <div class="sidebar-user-role">Administrator</div>
      </div>
    </div>
  </aside>

  <!-- Mobile overlay -->
  <div class="sidebar-overlay" id="sidebarOverlay"></div>

  <!-- ════════════════════════════
       MAIN CONTENT
  ═════════════════════════════ -->
  <main class="dashboard-content">

    <!-- Top Bar -->
    <div class="dash-topbar">
      <div class="d-flex align-items-center gap-3">
        <button id="sidebarToggle"><i class="fas fa-bars"></i></button>
        <div class="dash-greeting">
          <h4>Admin Dashboard 🛡️</h4>
          <p><?php echo date('l, d F Y'); ?> · Welcome back, <?php echo h($adminName); ?></p>
        </div>
      </div>
      <div class="d-flex gap-2">
        <a href="?tab=internships&add=1" class="btn btn-primary rounded-pill btn-sm">
          <i class="fas fa-plus me-1"></i>Add Internship
        </a>
      </div>
    </div>

    <!-- Flash message -->
    <?php if ($msg): ?>
    <div class="alert flash-alert alert-<?php echo $msgType; ?> alert-dismissible mb-4">
      <i class="fas fa-<?php echo $msgType==='success'?'check-circle':'exclamation-circle'; ?> me-2"></i>
      <?php echo h($msg); ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <!-- ════════════════════════════
         TAB: OVERVIEW
    ═════════════════════════════ -->
    <div class="admin-tab-content <?php echo $activeTab!=='overview'?'d-none':''; ?>" id="tab-overview">

      <!-- KPI Cards -->
      <div class="row g-4 mb-4">
        <?php
        $kpis = [
          ['label'=>'Total Students',     'value'=>$totalStudents,     'icon'=>'fas fa-user-graduate','color'=>'bg-blue-soft',  'bg'=>'#1a56db'],
          ['label'=>'Total Internships',  'value'=>$totalInternships,  'icon'=>'fas fa-briefcase',   'color'=>'bg-purple-soft', 'bg'=>'#6366f1'],
          ['label'=>'Total Applications', 'value'=>$totalApplications, 'icon'=>'fas fa-file-alt',    'color'=>'bg-yellow-soft', 'bg'=>'#f59e0b'],
          ['label'=>'Selected Students',  'value'=>$selectedStudents,  'icon'=>'fas fa-trophy',      'color'=>'bg-green-soft',  'bg'=>'#10b981'],
        ];
        foreach ($kpis as $kpi): ?>
        <div class="col-lg-3 col-sm-6">
          <div class="stat-card">
            <div class="stat-card-icon <?php echo $kpi['color']; ?>">
              <i class="<?php echo $kpi['icon']; ?>"></i>
            </div>
            <div class="stat-card-number"><?php echo $kpi['value']; ?></div>
            <div class="stat-card-label"><?php echo $kpi['label']; ?></div>
            <div class="stat-card-bg" style="color:<?php echo $kpi['bg']; ?>;">
              <i class="<?php echo $kpi['icon']; ?>"></i>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>

      <div class="row g-4 mb-4">
        <!-- Bar Chart -->
        <div class="col-lg-7">
          <div class="dash-panel h-100">
            <div class="dash-panel-header">
              <div class="dash-panel-title"><i class="fas fa-chart-bar me-2 text-primary"></i>Applications by Company</div>
            </div>
            <div class="chart-container">
              <canvas id="adminBarChart"
                      data-labels='<?php echo $barLabels; ?>'
                      data-values='<?php echo $barValues; ?>'></canvas>
            </div>
          </div>
        </div>

        <!-- Donut Chart -->
        <div class="col-lg-5">
          <div class="dash-panel h-100">
            <div class="dash-panel-header">
              <div class="dash-panel-title"><i class="fas fa-chart-pie me-2 text-primary"></i>Status Breakdown</div>
            </div>
            <div class="chart-container">
              <canvas id="adminDonutChart"
                      data-labels='<?php echo $donutLabels; ?>'
                      data-values='<?php echo $donutVals; ?>'></canvas>
            </div>
          </div>
        </div>
      </div>

      <div class="row g-4">
        <!-- Recent Students -->
        <div class="col-lg-6">
          <div class="dash-panel">
            <div class="dash-panel-header">
              <div class="dash-panel-title"><i class="fas fa-users me-2 text-primary"></i>Recent Students</div>
              <a href="?tab=students" class="btn btn-sm btn-outline-primary rounded-pill">View All</a>
            </div>
            <table class="table mb-0">
              <thead><tr><th>Name</th><th>Dept.</th><th>Apps</th></tr></thead>
              <tbody>
                <?php foreach (array_slice($students, 0, 5) as $s): ?>
                <tr>
                  <td>
                    <div class="d-flex align-items-center gap-2">
                      <div style="width:32px;height:32px;background:linear-gradient(135deg,#1a56db,#0ea5e9);border-radius:8px;display:flex;align-items:center;justify-content:center;color:white;font-weight:700;font-size:.75rem;flex-shrink:0;">
                        <?php echo strtoupper(substr($s['name'],0,1)); ?>
                      </div>
                      <div>
                        <div style="font-weight:600;font-size:.88rem;"><?php echo h($s['name']); ?></div>
                        <div style="font-size:.75rem;color:var(--text-muted);"><?php echo h($s['register_no']); ?></div>
                      </div>
                    </div>
                  </td>
                  <td style="font-size:.85rem;"><?php echo h($s['department']); ?></td>
                  <td><span class="status-badge status-under-review" style="font-size:.75rem;"><?php echo $s['app_count']; ?> apps</span></td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Recent Applications -->
        <div class="col-lg-6">
          <div class="dash-panel">
            <div class="dash-panel-header">
              <div class="dash-panel-title"><i class="fas fa-file-alt me-2 text-primary"></i>Recent Applications</div>
              <a href="?tab=applications" class="btn btn-sm btn-outline-primary rounded-pill">View All</a>
            </div>
            <table class="table mb-0">
              <thead><tr><th>Student</th><th>Role</th><th>Status</th></tr></thead>
              <tbody>
                <?php foreach (array_slice($applications, 0, 5) as $a): ?>
                <tr>
                  <td style="font-weight:600;font-size:.88rem;"><?php echo h($a['student_name']); ?></td>
                  <td style="font-size:.85rem;"><?php echo h($a['role']); ?></td>
                  <td><?php echo adminStatusBadge($a['status']); ?></td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- ════════════════════════════
         TAB: STUDENTS
    ═════════════════════════════ -->
    <div class="admin-tab-content <?php echo $activeTab!=='students'?'d-none':''; ?>" id="tab-students">
      <div class="dash-panel">
        <div class="dash-panel-header">
          <div class="dash-panel-title"><i class="fas fa-user-graduate me-2 text-primary"></i>Registered Students (<?php echo count($students); ?>)</div>
          <div class="d-flex gap-2">
            <input type="text" class="form-control form-control-sm" id="studentSearch" placeholder="Search students…" style="max-width:220px;border-radius:20px;">
          </div>
        </div>
        <div class="admin-table-wrapper">
          <table class="table" id="studentTable">
            <thead>
              <tr>
                <th>#</th><th>Name</th><th>Reg. No.</th><th>Department</th><th>Email</th><th>CGPA</th><th>Apps</th><th>Resume</th><th>Joined</th><th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($students as $i => $s): ?>
              <tr>
                <td><?php echo $i+1; ?></td>
                <td>
                  <div class="d-flex align-items-center gap-2">
                    <div style="width:34px;height:34px;background:linear-gradient(135deg,#1a56db,#0ea5e9);border-radius:8px;display:flex;align-items:center;justify-content:center;color:white;font-weight:700;font-size:.8rem;flex-shrink:0;">
                      <?php echo strtoupper(substr($s['name'],0,1)); ?>
                    </div>
                    <span style="font-weight:600;font-size:.88rem;"><?php echo h($s['name']); ?></span>
                  </div>
                </td>
                <td style="font-size:.85rem;"><?php echo h($s['register_no']); ?></td>
                <td style="font-size:.85rem;"><?php echo h($s['department']); ?></td>
                <td style="font-size:.82rem;color:var(--text-muted);"><?php echo h($s['email']); ?></td>
                <td><?php echo $s['cgpa'] ? h($s['cgpa']) : '<span style="color:var(--text-muted)">—</span>'; ?></td>
                <td><span class="status-badge status-under-review" style="font-size:.75rem;"><?php echo $s['app_count']; ?></span></td>
                <td>
                  <?php if ($s['resume_path']): ?>
                    <a href="<?php echo h($s['resume_path']); ?>" target="_blank" class="btn btn-action btn-outline-primary">
                      <i class="fas fa-eye me-1"></i>View
                    </a>
                  <?php else: ?>
                    <span style="color:var(--text-muted);font-size:.8rem;">No resume</span>
                  <?php endif; ?>
                </td>
                <td style="white-space:nowrap;font-size:.82rem;"><?php echo date('d M Y', strtotime($s['created_at'])); ?></td>
                <td>
                  <a href="?tab=students&delete_student=<?php echo $s['id']; ?>"
                     class="btn btn-action btn-outline-danger confirm-delete"
                     onclick="return confirm('Delete student <?php echo h(addslashes($s['name'])); ?>? This will also remove all their applications.')">
                    <i class="fas fa-trash-alt"></i>
                  </a>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- ════════════════════════════
         TAB: INTERNSHIPS
    ═════════════════════════════ -->
    <div class="admin-tab-content <?php echo $activeTab!=='internships'?'d-none':''; ?>" id="tab-internships">

      <!-- Add Internship Button / Form -->
      <div class="dash-panel mb-4">
        <div class="dash-panel-header">
          <div class="dash-panel-title"><i class="fas fa-plus-circle me-2 text-primary"></i>Add New Internship</div>
          <button class="btn btn-sm btn-outline-primary rounded-pill" type="button" data-bs-toggle="collapse" data-bs-target="#addInternForm">
            <i class="fas fa-chevron-down me-1"></i>Toggle Form
          </button>
        </div>
        <div class="collapse <?php echo (isset($_GET['add']) || $msg)?'show':''; ?>" id="addInternForm">
          <form method="POST" class="needs-validation" novalidate>
            <input type="hidden" name="add_internship" value="1">
            <div class="row g-3">
              <div class="col-sm-6 col-lg-4">
                <label class="form-label">Company Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="company_name" placeholder="e.g. Google" required>
              </div>
              <div class="col-sm-6 col-lg-4">
                <label class="form-label">Role / Position <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="role" placeholder="e.g. Software Engineer Intern" required>
              </div>
              <div class="col-sm-6 col-lg-4">
                <label class="form-label">Duration <span class="text-danger">*</span></label>
                <select class="form-control filter-select" name="duration" style="height:47px;" required>
                  <option value="">Select Duration</option>
                  <option value="1 Month">1 Month</option>
                  <option value="2 Months">2 Months</option>
                  <option value="3 Months">3 Months</option>
                  <option value="4 Months">4 Months</option>
                  <option value="6 Months">6 Months</option>
                  <option value="12 Months">12 Months</option>
                </select>
              </div>
              <div class="col-sm-6 col-lg-4">
                <label class="form-label">Stipend <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="stipend" placeholder="e.g. ₹25,000/month" required>
              </div>
              <div class="col-sm-6 col-lg-4">
                <label class="form-label">Location</label>
                <select class="form-control filter-select" name="location" style="height:47px;">
                  <option value="Remote">Remote</option>
                  <?php foreach(['Bangalore','Hyderabad','Mumbai','Chennai','Delhi','Pune','Noida','Gurugram'] as $loc): ?>
                    <option value="<?php echo $loc; ?>"><?php echo $loc; ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-sm-6 col-lg-4">
                <label class="form-label">Openings</label>
                <input type="number" class="form-control" name="openings" value="1" min="1" max="100">
              </div>
              <div class="col-12">
                <label class="form-label">Required Skills (comma-separated)</label>
                <input type="text" class="form-control" name="skills_required" placeholder="Python, JavaScript, React, MySQL">
              </div>
              <div class="col-12">
                <label class="form-label">Description</label>
                <textarea class="form-control" name="description" rows="3" placeholder="Describe the internship role and responsibilities…"></textarea>
              </div>
              <div class="col-12">
                <button type="submit" class="btn btn-primary rounded-pill px-4">
                  <i class="fas fa-plus me-2"></i>Add Internship
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>

      <!-- Internships Table -->
      <div class="dash-panel">
        <div class="dash-panel-header">
          <div class="dash-panel-title"><i class="fas fa-briefcase me-2 text-primary"></i>All Internships (<?php echo count($internships); ?>)</div>
        </div>
        <div class="admin-table-wrapper">
          <table class="table">
            <thead>
              <tr><th>#</th><th>Company</th><th>Role</th><th>Duration</th><th>Stipend</th><th>Location</th><th>Openings</th><th>Apps</th><th>Posted</th><th>Actions</th></tr>
            </thead>
            <tbody>
              <?php foreach ($internships as $i => $intern): ?>
              <tr>
                <td><?php echo $i+1; ?></td>
                <td style="font-weight:600;"><?php echo h($intern['company_name']); ?></td>
                <td style="font-size:.88rem;"><?php echo h($intern['role']); ?></td>
                <td><?php echo h($intern['duration']); ?></td>
                <td style="color:var(--success);font-weight:600;"><?php echo h($intern['stipend']); ?></td>
                <td><?php echo h($intern['location']); ?></td>
                <td><span class="status-badge status-under-review" style="font-size:.75rem;"><?php echo $intern['openings']; ?></span></td>
                <td><span class="status-badge status-applied" style="font-size:.75rem;"><?php echo $intern['app_count']; ?> apps</span></td>
                <td style="white-space:nowrap;font-size:.82rem;"><?php echo date('d M Y', strtotime($intern['created_at'])); ?></td>
                <td>
                  <div class="d-flex gap-1">
                    <button class="btn btn-action btn-outline-primary"
                            data-bs-toggle="modal" data-bs-target="#editInternModal"
                            data-id="<?php echo $intern['id']; ?>"
                            data-company="<?php echo h($intern['company_name']); ?>"
                            data-role="<?php echo h($intern['role']); ?>"
                            data-duration="<?php echo h($intern['duration']); ?>"
                            data-stipend="<?php echo h($intern['stipend']); ?>"
                            data-skills="<?php echo h($intern['skills_required']); ?>"
                            data-desc="<?php echo h($intern['description']); ?>"
                            data-location="<?php echo h($intern['location']); ?>"
                            data-openings="<?php echo $intern['openings']; ?>">
                      <i class="fas fa-edit"></i>
                    </button>
                    <a href="?tab=internships&delete_internship=<?php echo $intern['id']; ?>"
                       class="btn btn-action btn-outline-danger"
                       onclick="return confirm('Delete this internship and all its applications?')">
                      <i class="fas fa-trash-alt"></i>
                    </a>
                  </div>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- ════════════════════════════
         TAB: APPLICATIONS
    ═════════════════════════════ -->
    <div class="admin-tab-content <?php echo $activeTab!=='applications'?'d-none':''; ?>" id="tab-applications">
      <div class="dash-panel">
        <div class="dash-panel-header">
          <div class="dash-panel-title"><i class="fas fa-file-alt me-2 text-primary"></i>All Applications (<?php echo count($applications); ?>)</div>
          <input type="text" class="form-control form-control-sm" id="appSearch" placeholder="Search applications…" style="max-width:220px;border-radius:20px;">
        </div>

        <!-- Status filter -->
        <div class="d-flex gap-2 mb-3 flex-wrap">
          <?php
          $allCount = count($applications);
          $appStatuses = ['Applied','Under Review','Selected','Rejected'];
          ?>
          <button class="btn btn-sm btn-primary rounded-pill app-status-filter active" data-sf="all">All (<?php echo $allCount; ?>)</button>
          <?php foreach ($appStatuses as $st):
            $stCount = count(array_filter($applications, fn($a) => $a['status'] === $st));
          ?>
          <button class="btn btn-sm btn-outline-secondary rounded-pill app-status-filter" data-sf="<?php echo $st; ?>"><?php echo $st; ?> (<?php echo $stCount; ?>)</button>
          <?php endforeach; ?>
        </div>

        <div class="admin-table-wrapper">
          <table class="table" id="appTable">
            <thead>
              <tr><th>#</th><th>Student</th><th>Reg. No.</th><th>Company</th><th>Role</th><th>Applied On</th><th>Status</th><th>Update Status</th></tr>
            </thead>
            <tbody>
              <?php foreach ($applications as $i => $a): ?>
              <tr class="app-table-row" data-sf="<?php echo h($a['status']); ?>">
                <td><?php echo $i+1; ?></td>
                <td>
                  <div>
                    <div style="font-weight:600;font-size:.88rem;"><?php echo h($a['student_name']); ?></div>
                    <div style="font-size:.75rem;color:var(--text-muted);"><?php echo h($a['student_email']); ?></div>
                  </div>
                </td>
                <td style="font-size:.85rem;"><?php echo h($a['register_no']); ?></td>
                <td style="font-weight:600;font-size:.88rem;"><?php echo h($a['company_name']); ?></td>
                <td style="font-size:.85rem;"><?php echo h($a['role']); ?></td>
                <td style="white-space:nowrap;font-size:.82rem;"><?php echo date('d M Y', strtotime($a['applied_at'])); ?></td>
                <td><?php echo adminStatusBadge($a['status']); ?></td>
                <td>
                  <form method="POST" class="d-flex gap-1 align-items-center">
                    <input type="hidden" name="application_id" value="<?php echo $a['id']; ?>">
                    <input type="hidden" name="update_app_status" value="1">
                    <select name="status" class="filter-select" style="min-width:130px;height:34px;font-size:.82rem;padding:4px 10px;">
                      <?php foreach(['Applied','Under Review','Selected','Rejected'] as $opt): ?>
                        <option value="<?php echo $opt; ?>" <?php echo $a['status']===$opt?'selected':''; ?>><?php echo $opt; ?></option>
                      <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn btn-action btn-primary"><i class="fas fa-check"></i></button>
                  </form>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- ════════════════════════════
         TAB: ANALYTICS
    ═════════════════════════════ -->
    <div class="admin-tab-content <?php echo $activeTab!=='analytics'?'d-none':''; ?>" id="tab-analytics">

      <!-- Summary Cards -->
      <div class="row g-4 mb-4">
        <?php
        $analyticsCards = [
          ['label'=>'Conversion Rate',    'value'=>($totalApplications>0 ? round($selectedStudents/$totalApplications*100,1).'%' : '0%'), 'icon'=>'fas fa-percentage',   'color'=>'bg-green-soft'],
          ['label'=>'Avg Apps/Student',   'value'=>($totalStudents>0 ? round($totalApplications/$totalStudents,1) : '0'),                 'icon'=>'fas fa-chart-line',    'color'=>'bg-blue-soft'],
          ['label'=>'Under Review',       'value'=>$underReview,                                                                          'icon'=>'fas fa-hourglass-half', 'color'=>'bg-yellow-soft'],
          ['label'=>'Rejection Rate',     'value'=>($totalApplications>0 ? round($rejectedApps/$totalApplications*100,1).'%' : '0%'),     'icon'=>'fas fa-times-circle',  'color'=>'bg-red-soft'],
        ];
        foreach ($analyticsCards as $ac): ?>
        <div class="col-lg-3 col-sm-6">
          <div class="stat-card">
            <div class="stat-card-icon <?php echo $ac['color']; ?>"><i class="<?php echo $ac['icon']; ?>"></i></div>
            <div class="stat-card-number"><?php echo $ac['value']; ?></div>
            <div class="stat-card-label"><?php echo $ac['label']; ?></div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>

      <div class="row g-4">
        <!-- Bar Chart -->
        <div class="col-lg-7">
          <div class="dash-panel">
            <div class="dash-panel-header">
              <div class="dash-panel-title"><i class="fas fa-chart-bar me-2 text-primary"></i>Applications per Company</div>
            </div>
            <div class="chart-container" style="height:300px;">
              <canvas id="analyticsBarChart"
                      data-labels='<?php echo $barLabels; ?>'
                      data-values='<?php echo $barValues; ?>'></canvas>
            </div>
          </div>
        </div>

        <!-- Donut Chart -->
        <div class="col-lg-5">
          <div class="dash-panel">
            <div class="dash-panel-header">
              <div class="dash-panel-title"><i class="fas fa-chart-donut me-2 text-primary"></i>Application Status</div>
            </div>
            <div class="chart-container" style="height:300px;">
              <canvas id="analyticsDonutChart"
                      data-labels='<?php echo $donutLabels; ?>'
                      data-values='<?php echo $donutVals; ?>'></canvas>
            </div>
          </div>
        </div>

        <!-- Department breakdown table -->
        <div class="col-12">
          <div class="dash-panel">
            <div class="dash-panel-header">
              <div class="dash-panel-title"><i class="fas fa-building me-2 text-primary"></i>Students by Department</div>
            </div>
            <div class="admin-table-wrapper">
              <table class="table">
                <thead><tr><th>Department</th><th>Students</th><th>Share</th><th>Distribution</th></tr></thead>
                <tbody>
                  <?php foreach ($deptData as $d): $pct = $totalStudents > 0 ? round($d['cnt']/$totalStudents*100) : 0; ?>
                  <tr>
                    <td style="font-weight:600;"><?php echo h($d['department']); ?></td>
                    <td><?php echo $d['cnt']; ?></td>
                    <td><?php echo $pct; ?>%</td>
                    <td style="min-width:200px;">
                      <div style="background:#f1f5f9;border-radius:100px;height:8px;overflow:hidden;">
                        <div style="width:<?php echo $pct; ?>%;height:100%;background:linear-gradient(90deg,var(--primary),var(--secondary));border-radius:100px;transition:width 1s;"></div>
                      </div>
                    </td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>

  </main>
</div>

<!-- ═══════════════════════════════════
     EDIT INTERNSHIP MODAL
════════════════════════════════════ -->
<div class="modal fade" id="editInternModal" tabindex="-1" aria-labelledby="editInternModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold" id="editInternModalLabel"><i class="fas fa-edit me-2 text-primary"></i>Edit Internship</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form method="POST" class="needs-validation" novalidate>
        <input type="hidden" name="edit_internship" value="1">
        <input type="hidden" name="internship_id" id="editId">
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-sm-6">
              <label class="form-label">Company Name</label>
              <input type="text" class="form-control" name="company_name" id="editCompany" required>
            </div>
            <div class="col-sm-6">
              <label class="form-label">Role</label>
              <input type="text" class="form-control" name="role" id="editRole" required>
            </div>
            <div class="col-sm-6">
              <label class="form-label">Duration</label>
              <select class="form-control filter-select" name="duration" id="editDuration" style="height:47px;">
                <option value="1 Month">1 Month</option>
                <option value="2 Months">2 Months</option>
                <option value="3 Months">3 Months</option>
                <option value="4 Months">4 Months</option>
                <option value="6 Months">6 Months</option>
                <option value="12 Months">12 Months</option>
              </select>
            </div>
            <div class="col-sm-6">
              <label class="form-label">Stipend</label>
              <input type="text" class="form-control" name="stipend" id="editStipend" required>
            </div>
            <div class="col-sm-6">
              <label class="form-label">Location</label>
              <select class="form-control filter-select" name="location" id="editLocation" style="height:47px;">
                <option value="Remote">Remote</option>
                <?php foreach(['Bangalore','Hyderabad','Mumbai','Chennai','Delhi','Pune','Noida','Gurugram'] as $loc): ?>
                  <option value="<?php echo $loc; ?>"><?php echo $loc; ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-sm-6">
              <label class="form-label">Openings</label>
              <input type="number" class="form-control" name="openings" id="editOpenings" min="1">
            </div>
            <div class="col-12">
              <label class="form-label">Skills Required</label>
              <input type="text" class="form-control" name="skills_required" id="editSkills">
            </div>
            <div class="col-12">
              <label class="form-label">Description</label>
              <textarea class="form-control" name="description" id="editDesc" rows="3"></textarea>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary rounded-pill" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary rounded-pill px-4"><i class="fas fa-save me-2"></i>Save Changes</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="assets/js/main.js"></script>
<script>
/* ── Tab switching ── */
(function(){
  const activeTab = '<?php echo h($activeTab); ?>';
  document.querySelectorAll('[data-admin-tab]').forEach(l => {
    l.classList.toggle('active', l.dataset.adminTab === activeTab);
  });
  document.querySelectorAll('.admin-tab-content').forEach(p => {
    p.classList.toggle('d-none', p.id !== 'tab-' + activeTab);
  });
  document.querySelectorAll('[data-admin-tab]').forEach(l => {
    l.addEventListener('click', e => {
      e.preventDefault();
      const tab = l.dataset.adminTab;
      history.pushState({}, '', '?tab=' + tab);
      document.querySelectorAll('[data-admin-tab]').forEach(b => b.classList.toggle('active', b.dataset.adminTab === tab));
      document.querySelectorAll('.admin-tab-content').forEach(p => p.classList.toggle('d-none', p.id !== 'tab-' + tab));
    });
  });
})();

/* ── Edit Modal populate ── */
document.getElementById('editInternModal')?.addEventListener('show.bs.modal', function(e){
  const btn = e.relatedTarget;
  document.getElementById('editId').value        = btn.dataset.id;
  document.getElementById('editCompany').value   = btn.dataset.company;
  document.getElementById('editRole').value      = btn.dataset.role;
  document.getElementById('editStipend').value   = btn.dataset.stipend;
  document.getElementById('editSkills').value    = btn.dataset.skills;
  document.getElementById('editDesc').value      = btn.dataset.desc;
  document.getElementById('editOpenings').value  = btn.dataset.openings;
  // Set select values
  const dur = document.getElementById('editDuration');
  const loc = document.getElementById('editLocation');
  [...dur.options].forEach(o => o.selected = o.value === btn.dataset.duration);
  [...loc.options].forEach(o => o.selected = o.value === btn.dataset.location);
});

/* ── Student search ── */
document.getElementById('studentSearch')?.addEventListener('input', function(){
  const q = this.value.toLowerCase();
  document.querySelectorAll('#studentTable tbody tr').forEach(row => {
    row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
  });
});

/* ── Application search ── */
document.getElementById('appSearch')?.addEventListener('input', function(){
  const q = this.value.toLowerCase();
  document.querySelectorAll('#appTable tbody tr').forEach(row => {
    row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
  });
});

/* ── Application status filter ── */
document.querySelectorAll('.app-status-filter').forEach(btn => {
  btn.addEventListener('click', function(){
    document.querySelectorAll('.app-status-filter').forEach(b => { b.classList.remove('active','btn-primary'); b.classList.add('btn-outline-secondary'); });
    this.classList.add('active','btn-primary'); this.classList.remove('btn-outline-secondary');
    const f = this.dataset.sf;
    document.querySelectorAll('.app-table-row').forEach(row => {
      row.style.display = (f === 'all' || row.dataset.sf === f) ? '' : 'none';
    });
  });
});
</script>
</body>
</html>
