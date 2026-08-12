<?php defined('BNS_INIT') or die('Direct access not allowed.'); ?>

<!-- CTA SECTION -->
<section class="cta-section">
  <div class="container">
    <h2>Ready to Start Your Journey?</h2>
    <p>Let BNS Consultancy handle the paperwork while you focus on your goals. Expert advice, seamless process.</p>
    <div class="cta-actions">
      <a href="/contact.php" class="btn btn-gold btn-lg">
        <i class="fas fa-paper-plane"></i> Contact Us Today
      </a>
      <a href="https://wa.me/<?= get_setting('whatsapp','233246718658') ?>" class="btn btn-outline btn-lg" target="_blank" rel="noopener">
        <i class="fab fa-whatsapp"></i> WhatsApp Us
      </a>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer class="footer">
  <div class="container">
    <div class="footer-grid">

      <div class="footer-brand">
        <img src="/assets/images/logo.png" alt="BNS Consultancy Logo" loading="lazy" width="120" height="40">
        <p>Your trusted partner for seamless travel, visa assistance, recruitment, training, and business solutions. Based in Takoradi, Ghana — serving the world.</p>
        <div class="footer-social">
          <a href="<?= htmlspecialchars(get_setting('facebook_url','#')) ?>" class="social-btn" target="_blank" rel="noopener" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
          <a href="<?= htmlspecialchars(get_setting('instagram_url','#')) ?>" class="social-btn" target="_blank" rel="noopener" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
          <a href="<?= htmlspecialchars(get_setting('twitter_url','#')) ?>" class="social-btn" target="_blank" rel="noopener" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
          <a href="https://wa.me/<?= get_setting('whatsapp','233246718658') ?>" class="social-btn" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
        </div>
      </div>

      <div class="footer-col">
        <h4>Quick Links</h4>
        <div class="footer-links">
          <a href="/">Home</a>
          <a href="/about.php">About Us</a>
          <a href="/services.php">Our Services</a>
          <a href="/dubai-tour.php">Dubai Tour</a>
          <a href="/business-trip.php">Business Trip</a>
          <a href="/blog.php">Blog</a>
          <a href="/events.php">Events</a>
          <a href="/contact.php">Contact Us</a>
          <a href="/faq.php">FAQ</a>
          <a href="/terms.php">Terms &amp; Conditions</a>
        </div>
      </div>

      <div class="footer-col">
        <h4>Our Services</h4>
        <div class="footer-links">
          <a href="/visa.php">Visa Assistance</a>
          <a href="/airport-pickup.php">Airport Pickup</a>
          <a href="/car-rentals.php">Car Rentals</a>
          <a href="/hotel-reservation.php">Hotel Reservation</a>
          <a href="/passport.php">Passport Assistance</a>
          <a href="/job-recruitment.php">Job Recruitment</a>
          <a href="/nurse-recruitment.php">Nurse Recruitment</a>
          <a href="/electrical-training.php">Electrical Training</a>
          <a href="/package-collection.php">Package Collection</a>
        </div>
      </div>

      <div class="footer-col">
        <h4>Contact Info</h4>
        <div class="footer-contact-item">
          <span class="footer-contact-icon"><i class="fas fa-map-marker-alt"></i></span>
          <span><?= htmlspecialchars(get_setting('address','Anaji Queen of Peace Inside, Nhyira Hotel, Takoradi, Ghana')) ?></span>
        </div>
        <div class="footer-contact-item">
          <span class="footer-contact-icon"><i class="fas fa-phone"></i></span>
          <div>
            <div><?= htmlspecialchars(get_setting('phone_gh','+233 244 135 696')) ?> (GH)</div>
            <div><?= htmlspecialchars(get_setting('phone_uk','+44 743 522 1725')) ?> (UK)</div>
          </div>
        </div>
        <div class="footer-contact-item">
          <span class="footer-contact-icon"><i class="fas fa-envelope"></i></span>
          <span><?= htmlspecialchars(get_setting('site_email','info@bnsconsultancy.com')) ?></span>
        </div>
        <div class="footer-contact-item">
          <span class="footer-contact-icon"><i class="fas fa-clock"></i></span>
          <span>Mon–Sat: 8:00 AM – 6:00 PM GMT</span>
        </div>
      </div>

    </div>

    <div class="footer-bottom">
      <div>&copy; <?= date('Y') ?> <?= htmlspecialchars(get_setting('site_name','BNS Consultancy')) ?>. All rights reserved.</div>
      <div>
        <a href="/terms.php" style="color:rgba(255,255,255,.3);text-decoration:none;margin-left:1rem;">Terms &amp; Conditions</a>
        <a href="/faq.php"   style="color:rgba(255,255,255,.3);text-decoration:none;margin-left:1rem;">FAQ</a>
      </div>
    </div>
  </div>
</footer>

<!-- WhatsApp FAB -->
<a href="https://wa.me/<?= get_setting('whatsapp','233246718658') ?>" class="whatsapp-fab" target="_blank" rel="noopener" aria-label="Chat on WhatsApp">
  <i class="fab fa-whatsapp"></i>
</a>

<script>
const observer = new IntersectionObserver((entries) => {
  entries.forEach(e => {
    if (e.isIntersecting) { e.target.classList.add('visible'); observer.unobserve(e.target); }
  });
}, { threshold: 0.1 });
document.querySelectorAll('.animate-on-scroll').forEach(el => observer.observe(el));
</script>

<script>
/* ── Global form submit loader ── */
document.addEventListener('submit', function (e) {
  const form = e.target;
  /* Skip admin forms and AJAX/AI chat forms */
  if (form.closest('#admin-wrapper') || form.classList.contains('ai-chat-form') || form.closest('.ai-chat-window')) return;

  const btn = form.querySelector('button[type="submit"]');
  if (!btn) return;

  /* Remember original content so we can restore if needed */
  btn.dataset.originalHtml = btn.innerHTML;

  btn.style.opacity = '0.75';
  btn.style.cursor  = 'not-allowed';
  btn.innerHTML =
    '<span style="display:inline-flex;align-items:center;gap:.5rem;">'
    + '<svg style="width:1.1em;height:1.1em;animation:bns-spin 0.7s linear infinite;flex-shrink:0;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10" stroke-opacity=".25"/><path d="M12 2a10 10 0 0 1 10 10" /></svg>'
    + 'Please wait\u2026'
    + '</span>';

  /* Disable button on the next tick so we do not disrupt standard GET redirects */
  setTimeout(() => {
    btn.disabled = true;
  }, 0);
});

/* Keyframe for the spinner */
(function () {
  if (document.getElementById('bns-spin-style')) return;
  const s = document.createElement('style');
  s.id = 'bns-spin-style';
  s.textContent = '@keyframes bns-spin{to{transform:rotate(360deg)}}';
  document.head.appendChild(s);
})();
</script>

<?php if (isset($extra_js)) echo $extra_js; ?>
<script src="/assets/js/ai-search.js" defer></script>
</body>
</html>
