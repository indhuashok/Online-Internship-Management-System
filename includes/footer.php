<?php
/**
 * Common Footer
 * Internship Management System
 */
$rootPath = (strpos($_SERVER['PHP_SELF'], '/includes/') !== false) ? '../' : '';
?>

<!-- ============================
     FOOTER
============================= -->
<footer class="site-footer" id="contact">
  <div class="container">
    <div class="row gy-4">

      <!-- Brand Info -->
      <div class="col-lg-4">
        <div class="footer-brand mb-3">
          <i class="fas fa-graduation-cap me-2"></i>
          <span>Intern<span class="text-accent">Portal</span></span>
        </div>
        <p class="footer-desc">India's fastest growing internship platform. Connecting talented students with top companies for real-world experience.</p>
        <div class="social-icons">
          <a href="#" class="social-btn" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
          <a href="#" class="social-btn" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
          <a href="#" class="social-btn" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
          <a href="#" class="social-btn" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
          <a href="#" class="social-btn" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
        </div>
      </div>

      <!-- Quick Links -->
      <div class="col-lg-2 col-sm-6">
        <h6 class="footer-heading">Quick Links</h6>
        <ul class="footer-links">
          <li><a href="<?php echo $rootPath; ?>index.php"><i class="fas fa-chevron-right me-1"></i>Home</a></li>
          <li><a href="<?php echo $rootPath; ?>internships.php"><i class="fas fa-chevron-right me-1"></i>Internships</a></li>
          <li><a href="<?php echo $rootPath; ?>login.php"><i class="fas fa-chevron-right me-1"></i>Student Login</a></li>
          <li><a href="<?php echo $rootPath; ?>admin-login.php"><i class="fas fa-chevron-right me-1"></i>Admin Login</a></li>
        </ul>
      </div>

      <!-- For Students -->
      <div class="col-lg-2 col-sm-6">
        <h6 class="footer-heading">For Students</h6>
        <ul class="footer-links">
          <li><a href="#"><i class="fas fa-chevron-right me-1"></i>Browse Internships</a></li>
          <li><a href="#"><i class="fas fa-chevron-right me-1"></i>Upload Resume</a></li>
          <li><a href="#"><i class="fas fa-chevron-right me-1"></i>Track Applications</a></li>
          <li><a href="#"><i class="fas fa-chevron-right me-1"></i>Career Tips</a></li>
        </ul>
      </div>

      <!-- Contact Info -->
      <div class="col-lg-4">
        <h6 class="footer-heading">Contact Us</h6>
        <ul class="footer-contact">
          <li>
            <span class="contact-icon"><i class="fas fa-map-marker-alt"></i></span>
            <span>123, Tech Park, Bengaluru, Karnataka – 560001</span>
          </li>
          <li>
            <span class="contact-icon"><i class="fas fa-phone-alt"></i></span>
            <span>+91 98765 43210</span>
          </li>
          <li>
            <span class="contact-icon"><i class="fas fa-envelope"></i></span>
            <span>support@internportal.in</span>
          </li>
          <li>
            <span class="contact-icon"><i class="fas fa-clock"></i></span>
            <span>Mon – Sat: 9:00 AM – 6:00 PM IST</span>
          </li>
        </ul>
      </div>
    </div>

    <!-- Bottom bar -->
    <div class="footer-bottom">
      <div class="row align-items-center">
        <div class="col-md-6">
          <p class="mb-0">© <?php echo date('Y'); ?> <strong>InternPortal</strong>. All rights reserved.</p>
        </div>
        <div class="col-md-6 text-md-end">
          <span>Made with <i class="fas fa-heart text-danger"></i> for aspiring professionals</span>
        </div>
      </div>
    </div>
  </div>
</footer>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Chart.js (for dashboards) -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<!-- Custom JS -->
<script src="<?php echo $rootPath; ?>assets/js/main.js"></script>

</body>
</html>
