<?php
/**
 * Internship Listings Page – internships.php
 * Internship Management System
 */
require_once 'includes/db.php';
$pageTitle = 'Internship Listings';

// ── Pagination setup ────────────────────────────
$perPage  = 9;
$page     = max(1, (int)($_GET['page'] ?? 1));
$offset   = ($page - 1) * $perPage;

// ── Filters ─────────────────────────────────────
$search   = trim($_GET['q'] ?? '');
$location = trim($_GET['location'] ?? '');
$duration = trim($_GET['duration'] ?? '');

// Build WHERE clause dynamically
$where  = "WHERE 1=1";
$params = [];

if ($search) {
    $where   .= " AND (company_name LIKE ? OR role LIKE ? OR skills_required LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
if ($location) {
    $where   .= " AND location LIKE ?";
    $params[] = "%$location%";
}
if ($duration) {
    $where   .= " AND duration LIKE ?";
    $params[] = "%$duration%";
}

// Total count for pagination
$countStmt = $pdo->prepare("SELECT COUNT(*) FROM internships $where");
$countStmt->execute($params);
$total     = $countStmt->fetchColumn();
$totalPages= ceil($total / $perPage);

// Fetch internships with pagination
$stmt = $pdo->prepare("SELECT * FROM internships $where ORDER BY created_at DESC LIMIT $perPage OFFSET $offset");
$stmt->execute($params);
$internships = $stmt->fetchAll();

// Company gradient map
$gradientMap = [
    'google'    => 'linear-gradient(135deg,#4285F4,#34A853)',
    'microsoft' => 'linear-gradient(135deg,#00A4EF,#7FBA00)',
    'amazon'    => 'linear-gradient(135deg,#FF9900,#232F3E)',
    'infosys'   => 'linear-gradient(135deg,#007CC2,#003087)',
    'tcs'       => 'linear-gradient(135deg,#1a56db,#0ea5e9)',
    'wipro'     => 'linear-gradient(135deg,#4e46e5,#6366f1)',
    'accenture' => 'linear-gradient(135deg,#A100FF,#7B2FF7)',
    'flipkart'  => 'linear-gradient(135deg,#F74040,#FF7B54)',
    'ibm'       => 'linear-gradient(135deg,#1F70C1,#052FAD)',
    'zomato'    => 'linear-gradient(135deg,#E23744,#CB202D)',
    'hcl'       => 'linear-gradient(135deg,#00BCF2,#0078D7)',
    'swiggy'    => 'linear-gradient(135deg,#FC8019,#E37400)',
];

function getCompanyGradient($name, $map) {
    $key = strtolower($name);
    foreach ($map as $k => $g) {
        if (strpos($key, $k) !== false) return $g;
    }
    return 'linear-gradient(135deg,#1a56db,#0ea5e9)';
}

// Check if student is logged in
$loggedIn  = isset($_SESSION['student_id']);
$studentId = $_SESSION['student_id'] ?? null;

// Get list of internships already applied to by this student
$appliedIds = [];
if ($loggedIn) {
    $aStmt = $pdo->prepare("SELECT internship_id FROM applications WHERE student_id = ?");
    $aStmt->execute([$studentId]);
    $appliedIds = array_column($aStmt->fetchAll(), 'internship_id');
}

// Handle apply action (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['apply_internship'])) {
    if (!$loggedIn) {
        redirect('login.php?msg=Login to apply');
    }
    $intId = (int)$_POST['internship_id'];
    // Resume from student profile
    $stStmt = $pdo->prepare("SELECT resume_path FROM students WHERE id = ?");
    $stStmt->execute([$studentId]);
    $st = $stStmt->fetch();

    // Check duplicate
    $dup = $pdo->prepare("SELECT id FROM applications WHERE student_id = ? AND internship_id = ?");
    $dup->execute([$studentId, $intId]);
    if (!$dup->fetch()) {
        $ins = $pdo->prepare("INSERT INTO applications (student_id, internship_id, resume_path) VALUES (?,?,?)");
        $ins->execute([$studentId, $intId, $st['resume_path'] ?? null]);
        $appliedIds[] = $intId;
        setFlash('success', 'Application submitted successfully!');
    } else {
        setFlash('warning', 'You have already applied for this internship.');
    }
    redirect('internships.php' . ($_SERVER['QUERY_STRING'] ? '?' . $_SERVER['QUERY_STRING'] : ''));
}

// Flash message
$flash = getFlash();

include 'includes/header.php';
?>

<!-- ============================
     LISTINGS HERO
============================= -->
<section class="listings-hero">
  <div class="container">
    <div class="text-center text-white">
      <div class="badge-label" style="background:rgba(255,255,255,.12);color:rgba(255,255,255,.9);">
        <i class="fas fa-briefcase"></i> <?php echo $total; ?> Internships Available
      </div>
      <h1 style="font-size:2.8rem;font-weight:900;margin-bottom:12px;letter-spacing:-.5px;">
        Find Your <span style="color:#60a5fa;">Perfect</span> Internship
      </h1>
      <p style="opacity:.75;font-size:1rem;max-width:550px;margin:0 auto;">
        Browse and apply to hand-picked internships from India's top companies. Filter by role, location, and stipend.
      </p>
    </div>

    <!-- Search + Filter Bar -->
    <div class="search-filter-bar">
      <div class="row g-3 align-items-end">
        <div class="col-lg-5">
          <label class="form-label fw-bold" style="font-size:.85rem;">
            <i class="fas fa-search me-1 text-primary"></i>Search
          </label>
          <div class="input-group-icon">
            <span class="input-icon"><i class="fas fa-search"></i></span>
            <input type="text" class="form-control" id="internshipSearch"
                   placeholder="Role, company, or skill…"
                   value="<?php echo h($search); ?>">
          </div>
        </div>
        <div class="col-lg-3">
          <label class="form-label fw-bold" style="font-size:.85rem;">
            <i class="fas fa-map-marker-alt me-1 text-primary"></i>Location
          </label>
          <select class="filter-select" id="filterLocation">
            <option value="">All Locations</option>
            <?php foreach(['Bangalore','Hyderabad','Mumbai','Chennai','Delhi','Pune','Noida','Gurugram','Remote'] as $loc): ?>
              <option value="<?php echo $loc; ?>" <?php echo $location===$loc?'selected':''; ?>><?php echo $loc; ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-lg-3">
          <label class="form-label fw-bold" style="font-size:.85rem;">
            <i class="fas fa-clock me-1 text-primary"></i>Duration
          </label>
          <select class="filter-select" id="filterDuration">
            <option value="">Any Duration</option>
            <option value="3 Months"  <?php echo $duration==='3 Months'?'selected':''; ?>>3 Months</option>
            <option value="4 Months"  <?php echo $duration==='4 Months'?'selected':''; ?>>4 Months</option>
            <option value="6 Months"  <?php echo $duration==='6 Months'?'selected':''; ?>>6 Months</option>
          </select>
        </div>
        <div class="col-lg-1">
          <a href="internships.php" class="btn btn-outline-primary w-100" title="Clear filters">
            <i class="fas fa-redo"></i>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============================
     FLASH MESSAGE
============================= -->
<?php if ($flash): ?>
<div class="container mt-4">
  <div class="alert flash-alert alert-<?php echo $flash['type'] === 'success' ? 'success' : 'warning'; ?> alert-dismissible">
    <i class="fas fa-<?php echo $flash['type'] === 'success' ? 'check-circle' : 'info-circle'; ?> me-2"></i>
    <?php echo h($flash['message']); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
</div>
<?php endif; ?>

<!-- ============================
     INTERNSHIP CARDS GRID
============================= -->
<section class="section-padding" style="padding-top:48px;">
  <div class="container">

    <!-- Results Summary -->
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
      <div>
        <h5 class="fw-700 mb-1" style="font-weight:700;">
          <?php if ($search || $location || $duration): ?>
            Search Results for
            <?php if($search): ?> "<strong><?php echo h($search); ?></strong>"<?php endif; ?>
            <?php if($location): ?> in <strong><?php echo h($location); ?></strong><?php endif; ?>
          <?php else: ?>
            All Internships
          <?php endif; ?>
        </h5>
        <p class="text-muted mb-0" style="font-size:.9rem;">
          Showing <?php echo count($internships); ?> of <?php echo $total; ?> internships
          (Page <?php echo $page; ?> of <?php echo max(1,$totalPages); ?>)
        </p>
      </div>
      <?php if ($loggedIn): ?>
        <a href="student-dashboard.php" class="btn btn-outline-primary btn-sm rounded-pill">
          <i class="fas fa-tachometer-alt me-1"></i>My Dashboard
        </a>
      <?php else: ?>
        <a href="login.php" class="btn btn-primary btn-sm rounded-pill">
          <i class="fas fa-sign-in-alt me-1"></i>Login to Apply
        </a>
      <?php endif; ?>
    </div>

    <!-- No Results -->
    <div id="noResultsMsg" style="display:none;">
      <div class="text-center py-5">
        <div style="font-size:3rem;margin-bottom:16px;">🔍</div>
        <h5 class="fw-bold">No internships found</h5>
        <p class="text-muted">Try adjusting your search or filters.</p>
        <a href="internships.php" class="btn btn-primary rounded-pill">Clear Filters</a>
      </div>
    </div>

    <?php if (empty($internships)): ?>
    <div class="text-center py-5">
      <div style="font-size:3rem;margin-bottom:16px;">📋</div>
      <h5 class="fw-bold">No internships found</h5>
      <p class="text-muted">Try different keywords or clear your filters.</p>
      <a href="internships.php" class="btn btn-primary rounded-pill">View All Internships</a>
    </div>
    <?php else: ?>

    <div class="row g-4">
      <?php foreach ($internships as $intern):
        $gradient  = getCompanyGradient($intern['company_name'], $gradientMap);
        $letter    = strtoupper(substr($intern['company_name'], 0, 1));
        $isApplied = in_array($intern['id'], $appliedIds);
        $skills    = array_map('trim', explode(',', $intern['skills_required']));
      ?>
        <div class="col-lg-4 col-md-6 internship-card-wrapper animate-fade-up"
             data-location="<?php echo h(strtolower($intern['location'])); ?>"
             data-duration="<?php echo h(strtolower($intern['duration'])); ?>">
          <div class="internship-card h-100">

            <!-- Company Header -->
            <div class="company-header">
              <div class="company-logo" style="background:<?php echo $gradient; ?>"><?php echo $letter; ?></div>
              <div>
                <div class="internship-role"><?php echo h($intern['role']); ?></div>
                <div class="internship-company">
                  <i class="fas fa-building me-1 text-muted" style="font-size:.78rem;"></i>
                  <?php echo h($intern['company_name']); ?>
                </div>
              </div>
              <?php if ($isApplied): ?>
                <span class="status-badge status-applied ms-auto">
                  <i class="fas fa-check"></i> Applied
                </span>
              <?php endif; ?>
            </div>

            <!-- Meta Chips -->
            <div class="internship-meta">
              <span class="meta-chip">
                <i class="fas fa-clock"></i><?php echo h($intern['duration']); ?>
              </span>
              <span class="meta-chip">
                <i class="fas fa-rupee-sign"></i><?php echo h($intern['stipend']); ?>
              </span>
              <span class="meta-chip">
                <i class="fas fa-map-marker-alt"></i><?php echo h($intern['location']); ?>
              </span>
              <?php if ($intern['openings']): ?>
              <span class="meta-chip">
                <i class="fas fa-users"></i><?php echo $intern['openings']; ?> Openings
              </span>
              <?php endif; ?>
            </div>

            <!-- Description -->
            <?php if ($intern['description']): ?>
            <p style="font-size:.88rem;color:var(--text-secondary);margin-bottom:14px;line-height:1.6;
                       display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;
                       flex-shrink:0;">
              <?php echo h($intern['description']); ?>
            </p>
            <?php endif; ?>

            <!-- Skills -->
            <div class="skills-tags" style="flex:1;align-content:flex-start;">
              <?php foreach (array_slice($skills, 0, 4) as $skill): ?>
                <span class="skill-tag"><?php echo h(trim($skill)); ?></span>
              <?php endforeach; ?>
              <?php if (count($skills) > 4): ?>
                <span class="skill-tag" style="background:#f1f5f9;color:var(--text-muted);">+<?php echo count($skills)-4; ?> more</span>
              <?php endif; ?>
            </div>

            <!-- Apply Button -->
            <div class="mt-auto pt-2">
              <?php if ($isApplied): ?>
                <button class="btn btn-outline-success w-100 rounded-pill" disabled>
                  <i class="fas fa-check-circle me-2"></i>Already Applied
                </button>
              <?php elseif ($loggedIn): ?>
                <form method="POST">
                  <input type="hidden" name="internship_id" value="<?php echo $intern['id']; ?>">
                  <input type="hidden" name="apply_internship" value="1">
                  <button type="submit" class="btn btn-primary w-100 rounded-pill">
                    <i class="fas fa-paper-plane me-2"></i>Apply Now
                  </button>
                </form>
              <?php else: ?>
                <a href="login.php?redirect=internships.php" class="btn btn-outline-primary w-100 rounded-pill">
                  <i class="fas fa-sign-in-alt me-2"></i>Login to Apply
                </a>
              <?php endif; ?>
            </div>

          </div><!-- /.internship-card -->
        </div>
      <?php endforeach; ?>
    </div>

    <?php endif; ?>

    <!-- ── Pagination ── -->
    <?php if ($totalPages > 1): ?>
    <nav class="mt-5" aria-label="Internships pagination">
      <ul class="pagination justify-content-center flex-wrap gap-1">

        <!-- Previous -->
        <li class="page-item <?php echo $page<=1?'disabled':''; ?>">
          <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page'=>$page-1])); ?>">
            <i class="fas fa-chevron-left"></i>
          </a>
        </li>

        <?php for ($p = 1; $p <= $totalPages; $p++): ?>
          <?php
            // Show ellipsis for large page counts
            if ($totalPages > 7 && abs($p - $page) > 2 && $p !== 1 && $p !== $totalPages) {
              if ($p == $page - 3 || $p == $page + 3) echo '<li class="page-item disabled"><span class="page-link">…</span></li>';
              continue;
            }
          ?>
          <li class="page-item <?php echo $p==$page?'active':''; ?>">
            <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page'=>$p])); ?>"><?php echo $p; ?></a>
          </li>
        <?php endfor; ?>

        <!-- Next -->
        <li class="page-item <?php echo $page>=$totalPages?'disabled':''; ?>">
          <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page'=>$page+1])); ?>">
            <i class="fas fa-chevron-right"></i>
          </a>
        </li>
      </ul>
    </nav>
    <?php endif; ?>

  </div>
</section>

<?php include 'includes/footer.php'; ?>

<script>
/* ── Server-side filter redirect for dropdowns ───────────────
   When location or duration changes, reload the page with the
   new filter applied as URL params (works across all pages).   */
(function () {
  const locSel = document.getElementById('filterLocation');
  const durSel = document.getElementById('filterDuration');
  const searchBox = document.getElementById('internshipSearch');

  function applyServerFilter() {
    const url = new URL(window.location.href);
    url.searchParams.set('location', locSel ? locSel.value : '');
    url.searchParams.set('duration', durSel ? durSel.value : '');
    if (searchBox) url.searchParams.set('q', searchBox.value.trim());
    url.searchParams.delete('page'); // reset to page 1 on filter change
    window.location.href = url.toString();
  }

  locSel && locSel.addEventListener('change', applyServerFilter);
  durSel && durSel.addEventListener('change', applyServerFilter);

  /* Submit on Enter in the search box */
  searchBox && searchBox.addEventListener('keydown', function (e) {
    if (e.key === 'Enter') applyServerFilter();
  });
})();
</script>
