<?php
/**
 * Home Page – index.php
 * Internship Management System
 */
require_once 'includes/db.php';
$pageTitle = 'Home';

// Fetch top 8 internships for homepage preview
$stmt = $pdo->query("SELECT * FROM internships ORDER BY created_at DESC LIMIT 8");
$topInternships = $stmt->fetchAll();

// Count stats for hero
$totalStudents     = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
$totalInternships  = $pdo->query("SELECT COUNT(*) FROM internships")->fetchColumn();
$totalApplications = $pdo->query("SELECT COUNT(*) FROM applications")->fetchColumn();

// Company gradient palette
$gradients = [
  'Google'    => 'linear-gradient(135deg,#4285F4,#34A853)',
  'Microsoft' => 'linear-gradient(135deg,#00A4EF,#7FBA00)',
  'Amazon'    => 'linear-gradient(135deg,#FF9900,#232F3E)',
  'Infosys'   => 'linear-gradient(135deg,#007CC2,#003087)',
  'TCS'       => 'linear-gradient(135deg,#1a56db,#0ea5e9)',
  'Wipro'     => 'linear-gradient(135deg,#4e46e5,#6366f1)',
  'Accenture' => 'linear-gradient(135deg,#A100FF,#7B2FF7)',
  'Flipkart'  => 'linear-gradient(135deg,#F74040,#FF7B54)',
  'IBM'       => 'linear-gradient(135deg,#1F70C1,#052FAD)',
  'Zomato'    => 'linear-gradient(135deg,#E23744,#CB202D)',
  'HCL'       => 'linear-gradient(135deg,#00BCF2,#0078D7)',
  'Swiggy'    => 'linear-gradient(135deg,#FC8019,#E37400)',
];
function getGradient($name, $gradients) {
  foreach ($gradients as $key => $grad) {
    if (stripos($name, $key) !== false) return $grad;
  }
  return 'linear-gradient(135deg,#1a56db,#0ea5e9)';
}

include 'includes/header.php';
?>

<!-- ============================
     HERO SECTION
============================= -->
<section class="hero-section">
  <div class="hero-blob hero-blob-1"></div>
  <div class="hero-blob hero-blob-2"></div>

  <div class="container position-relative" style="z-index:2;">
    <div class="row align-items-center gy-5">
      <div class="col-lg-6">

        <!-- Animated badge -->
        <div class="hero-badge">
          <span class="dot"></span>
          <i class="fas fa-star me-1"></i> India's #1 Internship Portal for Students
        </div>

        <!-- Heading -->
        <h1 class="hero-heading">
          Launch Your <span class="highlight">Career</span><br>
          With Top Companies
        </h1>

        <p class="hero-description">
          Connect with 500+ industry leaders. Find paid internships that match your skills, apply in seconds, and track your progress — all in one portal.
        </p>

        <!-- CTA Buttons -->
        <div class="hero-actions d-flex flex-wrap gap-3">
          <a href="internships.php" class="btn btn-hero-primary rounded-pill">
            <i class="fas fa-search me-2"></i>Explore Internships
          </a>
          <a href="login.php#register" class="btn btn-hero-outline rounded-pill">
            <i class="fas fa-user-plus me-2"></i>Join Free
          </a>
        </div>

        <!-- Search Bar -->
        <div class="hero-search-bar">
          <i class="fas fa-search text-muted"></i>
          <input type="text" id="heroSearch" placeholder="Search by role, company or skill…" />
          <a href="internships.php" class="btn btn-primary" id="heroSearchBtn">
            Search <i class="fas fa-arrow-right ms-1"></i>
          </a>
        </div>

        <!-- Stats -->
        <div class="hero-stats">
          <div class="hero-stat-item">
            <div class="hero-stat-number"><?php echo number_format($totalStudents + 1200); ?>+</div>
            <div class="hero-stat-label">Students Registered</div>
          </div>
          <div class="hero-stat-item">
            <div class="hero-stat-number"><?php echo number_format($totalInternships + 500); ?>+</div>
            <div class="hero-stat-label">Internships Posted</div>
          </div>
          <div class="hero-stat-item">
            <div class="hero-stat-number"><?php echo number_format($totalApplications + 3000); ?>+</div>
            <div class="hero-stat-label">Applications Submitted</div>
          </div>
        </div>
      </div>

      <!-- Visual / Cards side -->
      <div class="col-lg-6">
        <div class="hero-visual">
          <div class="hero-card-stack">
            <div class="card-back"></div>
            <div class="hero-card-float">
              <div class="d-flex align-items-center gap-3 mb-4">
                <div style="width:50px;height:50px;background:linear-gradient(135deg,#4285F4,#34A853);border-radius:12px;display:flex;align-items:center;justify-content:center;font-weight:900;color:white;font-size:1.1rem;">G</div>
                <div>
                  <div style="color:white;font-weight:700;font-size:1rem;">Google</div>
                  <div style="color:rgba(255,255,255,.65);font-size:.85rem;">Software Engineer Intern</div>
                </div>
                <div class="ms-auto">
                  <span style="background:rgba(74,222,128,.2);color:#4ade80;font-size:.78rem;font-weight:700;padding:4px 12px;border-radius:100px;">Hiring</span>
                </div>
              </div>
              <div class="d-flex flex-wrap gap-2 mb-4">
                <?php foreach(['Python','JavaScript','DSA'] as $s): ?>
                  <span style="background:rgba(255,255,255,.12);color:rgba(255,255,255,.85);font-size:.78rem;padding:4px 12px;border-radius:100px;font-weight:500;"><?php echo $s; ?></span>
                <?php endforeach; ?>
              </div>
              <div class="d-flex justify-content-between align-items-center" style="border-top:1px solid rgba(255,255,255,.15);padding-top:16px;">
                <div>
                  <div style="color:rgba(255,255,255,.6);font-size:.78rem;">Stipend</div>
                  <div style="color:white;font-weight:700;">₹50,000/mo</div>
                </div>
                <div>
                  <div style="color:rgba(255,255,255,.6);font-size:.78rem;">Duration</div>
                  <div style="color:white;font-weight:700;">3 Months</div>
                </div>
                <a href="internships.php" class="btn" style="background:white;color:#1a56db;border-radius:100px;padding:8px 20px;font-size:.85rem;font-weight:700;">Apply Now</a>
              </div>
            </div>

            <!-- Floating badges -->
            <div class="float-badge float-badge-1">
              <i class="fas fa-check-circle text-success"></i> 250+ Companies Hiring
            </div>
            <div class="float-badge float-badge-2">
              <i class="fas fa-bolt text-warning"></i> 1,200+ Active Students
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ============================
     FEATURES SECTION
============================= -->
<section class="section-padding features-section">
  <div class="container">
    <div class="text-center mb-5">
      <div class="badge-label"><i class="fas fa-magic"></i> Why InternPortal</div>
      <h2 class="section-title">Everything You Need to <span class="text-gradient">Succeed</span></h2>
      <p class="section-subtitle mt-3">A complete platform designed to simplify your internship journey from search to selection.</p>
    </div>

    <div class="row g-4 stagger-children">
      <div class="col-lg-3 col-sm-6 animate-fade-up">
        <div class="feature-card">
          <div class="feature-icon feature-icon-blue mx-auto">
            <i class="fas fa-search"></i>
          </div>
          <h5 class="feature-title">Easy Internship Search</h5>
          <p class="feature-desc">Smart search and filters to find internships matching your skills, location, and stipend preferences instantly.</p>
        </div>
      </div>
      <div class="col-lg-3 col-sm-6 animate-fade-up">
        <div class="feature-card">
          <div class="feature-icon feature-icon-green mx-auto">
            <i class="fas fa-file-upload"></i>
          </div>
          <h5 class="feature-title">Resume Upload</h5>
          <p class="feature-desc">Upload your resume once and apply to multiple companies. Recruiters can download your resume directly.</p>
        </div>
      </div>
      <div class="col-lg-3 col-sm-6 animate-fade-up">
        <div class="feature-card">
          <div class="feature-icon feature-icon-purple mx-auto">
            <i class="fas fa-chart-line"></i>
          </div>
          <h5 class="feature-title">Application Tracking</h5>
          <p class="feature-desc">Real-time status updates: Applied → Under Review → Selected. Stay informed at every stage of your application.</p>
        </div>
      </div>
      <div class="col-lg-3 col-sm-6 animate-fade-up">
        <div class="feature-card">
          <div class="feature-icon feature-icon-orange mx-auto">
            <i class="fas fa-user-shield"></i>
          </div>
          <h5 class="feature-title">Admin Management</h5>
          <p class="feature-desc">Powerful admin panel for colleges to manage students, post internships, review applications, and view analytics.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============================
     TOP COMPANIES
============================= -->
<section class="section-padding companies-section">
  <div class="container">
    <div class="text-center mb-5">
      <div class="badge-label"><i class="fas fa-building"></i> Top Recruiters</div>
      <h2 class="section-title">Companies <span class="text-gradient">Actively Hiring</span></h2>
      <p class="section-subtitle mt-3">Browse internships from India's leading tech and business corporations.</p>
    </div>

    <div class="row g-4">
      <?php
      $companies = [
        ['name'=>'Google',    'roles'=>'Engineering, Data, Design', 'count'=>5,  'gradient'=>'linear-gradient(135deg,#4285F4,#34A853)', 'letter'=>'G'],
        ['name'=>'Microsoft', 'roles'=>'Cloud, AI, Development',    'count'=>3,  'gradient'=>'linear-gradient(135deg,#00A4EF,#7FBA00)', 'letter'=>'M'],
        ['name'=>'Amazon',    'roles'=>'Data, Logistics, Marketing','count'=>4,  'gradient'=>'linear-gradient(135deg,#FF9900,#232F3E)', 'letter'=>'A'],
        ['name'=>'Infosys',   'roles'=>'Java, Testing, SAP',        'count'=>10, 'gradient'=>'linear-gradient(135deg,#007CC2,#003087)', 'letter'=>'I'],
        ['name'=>'TCS',       'roles'=>'Frontend, Backend, Mobile', 'count'=>8,  'gradient'=>'linear-gradient(135deg,#1a56db,#0ea5e9)', 'letter'=>'T'],
        ['name'=>'Wipro',     'roles'=>'ML, AI, Infrastructure',    'count'=>2,  'gradient'=>'linear-gradient(135deg,#4e46e5,#6366f1)', 'letter'=>'W'],
        ['name'=>'Flipkart',  'roles'=>'Android, Backend, Design',  'count'=>3,  'gradient'=>'linear-gradient(135deg,#F74040,#FF7B54)', 'letter'=>'F'],
        ['name'=>'IBM',       'roles'=>'Security, Cloud, Data',     'count'=>4,  'gradient'=>'linear-gradient(135deg,#1F70C1,#052FAD)', 'letter'=>'IBM'],
      ];
      foreach ($companies as $c): ?>
        <div class="col-lg-3 col-sm-6">
          <a href="internships.php?q=<?php echo urlencode($c['name']); ?>" class="text-decoration-none">
            <div class="company-card observe-animate">
              <div class="company-logo-wrapper" style="background:<?php echo $c['gradient']; ?>"><?php echo h($c['letter']); ?></div>
              <div class="company-name"><?php echo h($c['name']); ?></div>
              <div class="company-roles"><?php echo h($c['roles']); ?></div>
              <div class="company-count"><?php echo $c['count']; ?> Openings</div>
            </div>
          </a>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="text-center mt-5">
      <a href="internships.php" class="btn btn-primary btn-lg rounded-pill px-5">
        <i class="fas fa-briefcase me-2"></i>View All Internships
      </a>
    </div>
  </div>
</section>

<!-- ============================
     HOW IT WORKS
============================= -->
<section class="section-padding" style="background:linear-gradient(135deg,#f0f4ff,#e8f0fe);">
  <div class="container">
    <div class="text-center mb-5">
      <div class="badge-label"><i class="fas fa-route"></i> Simple Process</div>
      <h2 class="section-title">How It <span class="text-gradient">Works</span></h2>
    </div>
    <div class="row g-4 text-center">
      <?php
      $steps = [
        ['icon'=>'fas fa-user-plus',  'color'=>'feature-icon-blue',   'title'=>'Create Account',     'desc'=>'Register with your college email and complete your student profile.'],
        ['icon'=>'fas fa-search',     'color'=>'feature-icon-green',  'title'=>'Browse Internships', 'desc'=>'Search and filter thousands of internships by role, location, and stipend.'],
        ['icon'=>'fas fa-paper-plane','color'=>'feature-icon-purple', 'title'=>'Apply Instantly',    'desc'=>'Submit applications in one click with your uploaded resume.'],
        ['icon'=>'fas fa-trophy',     'color'=>'feature-icon-orange', 'title'=>'Get Selected',       'desc'=>'Track your application status and receive interview notifications.'],
      ];
      foreach ($steps as $i => $step): ?>
        <div class="col-lg-3 col-sm-6">
          <div class="feature-card observe-animate">
            <div style="width:36px;height:36px;background:var(--primary);color:white;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:.9rem;margin:0 auto 16px;"><?php echo $i+1; ?></div>
            <div class="feature-icon <?php echo $step['color']; ?> mx-auto"><i class="<?php echo $step['icon']; ?>"></i></div>
            <h5 class="feature-title"><?php echo $step['title']; ?></h5>
            <p class="feature-desc"><?php echo $step['desc']; ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============================
     TESTIMONIALS
============================= -->
<section class="section-padding testimonials-section">
  <div class="container">
    <div class="text-center mb-5">
      <div class="badge-label"><i class="fas fa-star"></i> Student Stories</div>
      <h2 class="section-title">What <span class="text-gradient">Students Say</span></h2>
      <p class="section-subtitle mt-3">Thousands of students have launched their careers through InternPortal.</p>
    </div>
    <div class="row g-4">
      <?php
      $testimonials = [
        ['text'=>'InternPortal helped me land an internship at Google! The application process was smooth and I could track every update in real time.', 'name'=>'Arjun Sharma', 'role'=>'CS Student, IIT Delhi', 'color'=>'linear-gradient(135deg,#1a56db,#0ea5e9)', 'letter'=>'A', 'rating'=>5],
        ['text'=>'I got selected at Microsoft within 2 weeks of registering. The resume upload feature and company listings are excellent!', 'name'=>'Priya Patel', 'role'=>'IT Student, NIT Trichy', 'color'=>'linear-gradient(135deg,#10b981,#059669)', 'letter'=>'P', 'rating'=>5],
        ['text'=>'Best internship portal I have used! Very easy to apply and the admin team is very supportive. Highly recommend to all college students.', 'name'=>'Rahul Verma', 'role'=>'ECE Student, VIT Vellore', 'color'=>'linear-gradient(135deg,#f59e0b,#d97706)', 'letter'=>'R', 'rating'=>5],
      ];
      foreach ($testimonials as $t): ?>
        <div class="col-lg-4 observe-animate">
          <div class="testimonial-card">
            <div class="star-rating"><?php echo str_repeat('<i class="fas fa-star"></i>', $t['rating']); ?></div>
            <div class="testimonial-quote">&ldquo;</div>
            <p class="testimonial-text"><?php echo h($t['text']); ?></p>
            <div class="testimonial-author">
              <div class="testimonial-avatar" style="background:<?php echo $t['color']; ?>"><?php echo h($t['letter']); ?></div>
              <div>
                <div class="testimonial-name"><?php echo h($t['name']); ?></div>
                <div class="testimonial-role"><?php echo h($t['role']); ?></div>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============================
     CTA BANNER
============================= -->
<section class="section-sm" style="background:linear-gradient(135deg,#0f172a,#1a56db);">
  <div class="container text-center text-white">
    <h2 style="font-size:2.2rem;font-weight:800;margin-bottom:16px;">Ready to Start Your <span style="color:#60a5fa">Internship Journey</span>?</h2>
    <p style="opacity:.75;font-size:1rem;margin-bottom:32px;">Join over 1,200+ students already using InternPortal to launch their careers.</p>
    <div class="d-flex gap-3 justify-content-center flex-wrap">
      <a href="login.php#register" class="btn btn-hero-primary rounded-pill px-4">
        <i class="fas fa-rocket me-2"></i>Get Started Free
      </a>
      <a href="internships.php" class="btn btn-hero-outline rounded-pill px-4">
        <i class="fas fa-eye me-2"></i>Browse Internships
      </a>
    </div>
  </div>
</section>

<script>
// Hero search bar redirect
document.getElementById('heroSearchBtn')?.addEventListener('click', function(e){
  const q = document.getElementById('heroSearch').value.trim();
  if(q) { e.preventDefault(); window.location.href = 'internships.php?q=' + encodeURIComponent(q); }
});
document.getElementById('heroSearch')?.addEventListener('keydown', function(e){
  if(e.key === 'Enter'){ const q = this.value.trim(); if(q) window.location.href='internships.php?q='+encodeURIComponent(q); }
});
</script>

<?php include 'includes/footer.php'; ?>
