<?php
define('BNS_INIT', true);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
admin_start_session();

$page_data  = get_page('tourism-packages');
$page_title = $page_data['title'] ?? 'Tourism Packages';
$meta_desc  = $page_data['meta_desc'] ?? 'Explore Ghana with BNS Consultancy\'s top-rated tourism packages. Visit historic castles, national parks, beaches and more.';
$body_class = 'navbar-dark-init';
include __DIR__ . '/includes/public_header.php';
?>

<!-- Hero -->
<div class="tp-hero">
  <div class="tp-hero-overlay"></div>
  <div class="tp-hero-content">
    <div class="section-label" style="color:rgba(255,255,255,.75);">Travel &amp; Tours</div>
    <h1>Tourism Packages</h1>
    <p>Explore Ghana's rich history, vibrant culture, and stunning landscapes with our expertly curated tours.</p>
    <div class="tp-hero-btns">
      <a href="#packages" class="btn btn-primary btn-lg"><i class="fas fa-compass"></i> Explore Packages</a>
      <a href="#enquiry" class="btn btn-outline-white btn-lg"><i class="fas fa-paper-plane"></i> Book a Tour</a>
    </div>
    <nav class="breadcrumb" style="justify-content:center; margin-top:1.5rem;">
      <a href="/" style="color:rgba(255,255,255,.7);">Home</a>
      <span style="color:rgba(255,255,255,.4);">/</span>
      <a href="/services.php" style="color:rgba(255,255,255,.7);">Services</a>
      <span style="color:rgba(255,255,255,.4);">/</span>
      <span style="color:#fff;">Tourism Packages</span>
    </nav>
  </div>
</div>

<!-- Intro -->
<section class="section bg-offwhite" style="padding-top:4rem;padding-bottom:3rem;">
  <div class="container" style="max-width:780px;text-align:center;">
    <div class="section-label animate-on-scroll">Why Travel With Us</div>
    <h2 class="animate-on-scroll" style="margin-bottom:1.25rem;">Discover the Best of Ghana</h2>
    <p class="animate-on-scroll" style="color:var(--grey-text);line-height:1.9;font-size:1.05rem;">
      Ghana is a land of vibrant culture, stunning landscapes, and rich history. At BNS Consultancy,
      we offer carefully curated tourism packages that allow you to explore Ghana's most captivating
      destinations — from historic slave castles along the coast to lush rainforests and wildlife reserves in the north.
    </p>
    <div class="tp-stats animate-on-scroll delay-2">
      <div class="tp-stat"><span class="tp-stat-num">15+</span><span class="tp-stat-label">Destinations</span></div>
      <div class="tp-stat"><span class="tp-stat-num">4</span><span class="tp-stat-label">Package Types</span></div>
      <div class="tp-stat"><span class="tp-stat-num">100%</span><span class="tp-stat-label">Guided Tours</span></div>
      <div class="tp-stat"><span class="tp-stat-num">5★</span><span class="tp-stat-label">Rated Service</span></div>
    </div>
  </div>
</section>

<!-- Featured Packages -->
<section id="packages" class="section" style="background:#fff;">
  <div class="container">
    <div style="text-align:center;margin-bottom:3rem;">
      <div class="section-label animate-on-scroll">Our Offerings</div>
      <h2 class="animate-on-scroll">Featured Tourism Packages</h2>
    </div>
    <div class="tp-packages-grid">

      <!-- Historic Ghana -->
      <div class="tp-pkg-card animate-on-scroll">
        <div class="tp-pkg-img-wrap">
          <img src="/assets/images/tourism/cape-coast-castle.jpg" alt="Cape Coast Castle" class="tp-pkg-img">
          <div class="tp-pkg-badge"><i class="fas fa-landmark"></i> Historic</div>
        </div>
        <div class="tp-pkg-body">
          <h3>Historic Ghana Tour</h3>
          <p>Discover Ghana's rich history with guided tours of Cape Coast Castle, Elmina Castle, and other significant heritage sites along the coast.</p>
          <ul class="tp-pkg-includes">
            <li><i class="fas fa-check-circle"></i> Cape Coast Castle</li>
            <li><i class="fas fa-check-circle"></i> Elmina Castle</li>
            <li><i class="fas fa-check-circle"></i> Assin Manso Slave River</li>
            <li><i class="fas fa-check-circle"></i> Guided tours + Accommodation</li>
          </ul>
          <a href="#enquiry" class="btn btn-primary" style="width:100%;margin-top:auto;"><i class="fas fa-compass"></i> Book This Package</a>
        </div>
      </div>

      <!-- Nature & Adventure -->
      <div class="tp-pkg-card animate-on-scroll delay-1">
        <div class="tp-pkg-img-wrap">
          <img src="/assets/images/tourism/wli-falls.jpg" onerror="this.src='/assets/images/tourism/afadjato.jpg'" alt="Wli Waterfalls" class="tp-pkg-img">
          <div class="tp-pkg-badge" style="background:var(--teal);"><i class="fas fa-hiking"></i> Adventure</div>
        </div>
        <div class="tp-pkg-body">
          <h3>Nature &amp; Adventure Package</h3>
          <p>Experience Ghana's wildlife, breathtaking landscapes, and natural beauty through Kakum National Park, Wli Waterfalls, and Mole National Park.</p>
          <ul class="tp-pkg-includes">
            <li><i class="fas fa-check-circle"></i> Kakum National Park</li>
            <li><i class="fas fa-check-circle"></i> Wli Waterfalls</li>
            <li><i class="fas fa-check-circle"></i> Mole National Park</li>
            <li><i class="fas fa-check-circle"></i> Transportation included</li>
          </ul>
          <a href="#enquiry" class="btn btn-primary" style="width:100%;margin-top:auto;"><i class="fas fa-compass"></i> Book This Package</a>
        </div>
      </div>

      <!-- Cultural -->
      <div class="tp-pkg-card animate-on-scroll delay-2">
        <div class="tp-pkg-img-wrap">
          <img src="/assets/images/tourism/monkey-sanctuary.jpg" onerror="this.src='/assets/images/tourism/museum.jpg'" alt="Cultural Tour" class="tp-pkg-img">
          <div class="tp-pkg-badge" style="background:#8B4513;"><i class="fas fa-masks-theater"></i> Cultural</div>
        </div>
        <div class="tp-pkg-body">
          <h3>Cultural Experience Tour</h3>
          <p>Immerse yourself in Ghanaian culture with visits to traditional villages, craft markets, and festivals featuring local dance and traditional cuisine.</p>
          <ul class="tp-pkg-includes">
            <li><i class="fas fa-check-circle"></i> Traditional village visits</li>
            <li><i class="fas fa-check-circle"></i> Craft markets &amp; festivals</li>
            <li><i class="fas fa-check-circle"></i> Cultural dance performances</li>
            <li><i class="fas fa-check-circle"></i> Traditional cuisine experiences</li>
          </ul>
          <a href="#enquiry" class="btn btn-primary" style="width:100%;margin-top:auto;"><i class="fas fa-compass"></i> Book This Package</a>
        </div>
      </div>

      <!-- Beach Getaway -->
      <div class="tp-pkg-card animate-on-scroll delay-3">
        <div class="tp-pkg-img-wrap">
          <img src="/assets/images/tourism/kokrobite-beach.webp" alt="Kokrobite Beach" class="tp-pkg-img">
          <div class="tp-pkg-badge" style="background:#1a7fc1;"><i class="fas fa-umbrella-beach"></i> Beach</div>
        </div>
        <div class="tp-pkg-body">
          <h3>Beach Getaway Package</h3>
          <p>Relax on the beautiful beaches of Ghana with our beach getaway package, featuring stays at resorts in Ada Foah, Busua Beach, and Cape Coast.</p>
          <ul class="tp-pkg-includes">
            <li><i class="fas fa-check-circle"></i> Ada Foah Resort Stay</li>
            <li><i class="fas fa-check-circle"></i> Busua Beach</li>
            <li><i class="fas fa-check-circle"></i> Cape Coast Beach</li>
            <li><i class="fas fa-check-circle"></i> Kokrobite Beach visit</li>
          </ul>
          <a href="#enquiry" class="btn btn-primary" style="width:100%;margin-top:auto;"><i class="fas fa-compass"></i> Book This Package</a>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- Tourist Destinations Gallery -->
<section class="section bg-offwhite">
  <div class="container">
    <div style="text-align:center;margin-bottom:3rem;">
      <div class="section-label animate-on-scroll">Popular Destinations</div>
      <h2 class="animate-on-scroll">Tourist Sites by Region</h2>
      <p class="animate-on-scroll" style="color:var(--grey-text);max-width:580px;margin:0 auto;">Explore Ghana's top attractions spread across its diverse regions — each with unique history, nature, and culture.</p>
    </div>

    <!-- Greater Accra -->
    <div class="tp-region animate-on-scroll">
      <div class="tp-region-header">
        <i class="fas fa-map-marker-alt"></i>
        <h3>Greater Accra Region</h3>
      </div>
      <div class="tp-destination-grid">
        <div class="tp-dest-card">
          <div class="tp-dest-img-wrap">
            <img src="/assets/images/tourism/museum.jpg" alt="Kwame Nkrumah Museum">
          </div>
          <div class="tp-dest-info">
            <h4>Kwame Nkrumah Museum &amp; Mausoleum</h4>
            <p>Ghana's founding father's final resting place and a monument to the country's independence journey.</p>
          </div>
        </div>
        <div class="tp-dest-card">
          <div class="tp-dest-img-wrap">
            <img src="/assets/images/tourism/ada-foah.jpg" alt="Ada Foah">
          </div>
          <div class="tp-dest-info">
            <h4>Ada Foah Beach Resort</h4>
            <p>A scenic estuary where the Volta River meets the sea — popular for water sports and relaxation.</p>
          </div>
        </div>
        <div class="tp-dest-card">
          <div class="tp-dest-img-wrap">
            <img src="/assets/images/tourism/legon-gardens.jpg" alt="Legon Botanical Gardens">
          </div>
          <div class="tp-dest-info">
            <h4>Legon Botanical Gardens</h4>
            <p>A serene green oasis on the University of Ghana campus with rich tropical flora and peaceful walking trails.</p>
          </div>
        </div>
        <div class="tp-dest-card">
          <div class="tp-dest-img-wrap">
            <img src="/assets/images/tourism/kokrobite-beach.webp" alt="Kokrobite Beach">
          </div>
          <div class="tp-dest-info">
            <h4>Kokrobite Beach</h4>
            <p>A lively beach community known for its Afrobeat music, drumming circles, and relaxed beach vibes.</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Central Region -->
    <div class="tp-region animate-on-scroll">
      <div class="tp-region-header">
        <i class="fas fa-map-marker-alt"></i>
        <h3>Central Region</h3>
      </div>
      <div class="tp-destination-grid">
        <div class="tp-dest-card">
          <div class="tp-dest-img-wrap">
            <img src="/assets/images/tourism/cape-coast-castle.jpg" alt="Cape Coast Castle">
          </div>
          <div class="tp-dest-info">
            <h4>Cape Coast Castle</h4>
            <p>A UNESCO World Heritage Site — a deeply moving monument to the transatlantic slave trade history.</p>
          </div>
        </div>
        <div class="tp-dest-card">
          <div class="tp-dest-img-wrap">
            <img src="/assets/images/tourism/elmina-castle.jpg" alt="Elmina Castle">
          </div>
          <div class="tp-dest-info">
            <h4>Elmina Castle</h4>
            <p>Built by the Portuguese in 1482, the oldest European building in sub-Saharan Africa, rich with colonial history.</p>
          </div>
        </div>
        <div class="tp-dest-card">
          <div class="tp-dest-img-wrap">
            <img src="/assets/images/tourism/hans-cottage.jpg" alt="Hans Cottage Botel">
          </div>
          <div class="tp-dest-info">
            <h4>Hans Cottage Botel</h4>
            <p>A unique eco-resort built over a crocodile lagoon, offering an unforgettable lakeside dining experience.</p>
          </div>
        </div>
        <div class="tp-dest-card">
          <div class="tp-dest-img-wrap">
            <img src="/assets/images/tourism/posuban-shrines.webp" alt="Posuban Shrines">
          </div>
          <div class="tp-dest-info">
            <h4>Posuban Shrines (Asafo)</h4>
            <p>Brightly coloured military shrines of the Fante people, each one unique and architecturally striking.</p>
          </div>
        </div>
        <div class="tp-dest-card">
          <div class="tp-dest-img-wrap">
            <img src="/assets/images/tourism/assin-manso.jpg" alt="Assin Manso Slave River">
          </div>
          <div class="tp-dest-info">
            <h4>Assin Manso Slave River</h4>
            <p>The last bathing place of enslaved Africans before embarkation — a poignant and historical site.</p>
          </div>
        </div>
        <div class="tp-dest-card">
          <div class="tp-dest-img-wrap">
            <img src="/assets/images/tourism/bee-centre.jpg" alt="Stingless Bee Centre">
          </div>
          <div class="tp-dest-info">
            <h4>Stingless Bee Centre</h4>
            <p>A unique ecotourism experience showcasing Ghana's stingless bees and their medicinal honey production.</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Volta Region -->
    <div class="tp-region animate-on-scroll">
      <div class="tp-region-header">
        <i class="fas fa-map-marker-alt"></i>
        <h3>Volta Region</h3>
      </div>
      <div class="tp-destination-grid">
        <div class="tp-dest-card">
          <div class="tp-dest-img-wrap">
            <img src="/assets/images/tourism/afadjato.jpg" alt="Mount Afadjato">
          </div>
          <div class="tp-dest-info">
            <h4>Mount Afadjato</h4>
            <p>Ghana's highest mountain at 885m — a challenging and rewarding trek with panoramic views of the landscape.</p>
          </div>
        </div>
        <div class="tp-dest-card">
          <div class="tp-dest-img-wrap">
            <img src="/assets/images/tourism/amedzofe.jpg" alt="Amedzofe">
          </div>
          <div class="tp-dest-info">
            <h4>Amedzofe Village</h4>
            <p>A misty mountaintop village with spectacular views, known for its waterfall and serene highland environment.</p>
          </div>
        </div>
        <div class="tp-dest-card">
          <div class="tp-dest-img-wrap">
            <img src="/assets/images/tourism/wli-falls.jpg" onerror="this.src='/assets/images/tourism/afadjato.jpg'" alt="Wli Waterfalls">
          </div>
          <div class="tp-dest-info">
            <h4>Wli Waterfalls</h4>
            <p>West Africa's highest waterfall, a stunning natural wonder hidden in a lush forest accessible by a scenic hike.</p>
          </div>
        </div>
        <div class="tp-dest-card">
          <div class="tp-dest-img-wrap">
            <img src="/assets/images/tourism/monkey-sanctuary.jpg" onerror="this.src='/assets/images/tourism/museum.jpg'" alt="Tafi Atome Monkey Sanctuary">
          </div>
          <div class="tp-dest-info">
            <h4>Tafi Atome Monkey Sanctuary</h4>
            <p>A community-managed wildlife sanctuary where sacred Mona monkeys roam freely among villagers.</p>
          </div>
        </div>
        <div class="tp-dest-card">
          <div class="tp-dest-img-wrap">
            <img src="/assets/images/tourism/crocodile-pond.jpg" onerror="this.src='/assets/images/tourism/hans-cottage.jpg'" alt="Akatekyi Crocodile Pond">
          </div>
          <div class="tp-dest-info">
            <h4>Akatekyi Crocodile Pond</h4>
            <p>A sacred crocodile pond where these revered creatures live in harmony with the local community.</p>
          </div>
        </div>
        <div class="tp-dest-card">
          <div class="tp-dest-img-wrap">
            <img src="/assets/images/tourism/umbrella-rock.webp" alt="Umbrella Rock">
          </div>
          <div class="tp-dest-info">
            <h4>Umbrella Rock</h4>
            <p>A striking rock formation in the Volta Region offering panoramic views of the surrounding highlands.</p>
          </div>
        </div>
        <div class="tp-dest-card">
          <div class="tp-dest-img-wrap">
            <img src="/assets/images/tourism/stilt-village.jpg" onerror="this.src='/assets/images/tourism/ada-foah.jpg'" alt="Stilt Village">
          </div>
          <div class="tp-dest-info">
            <h4>Nzulezu Stilt Village</h4>
            <p>A traditional village built entirely on Lake Tadane, accessible only by canoe — a truly unique experience.</p>
          </div>
        </div>
      </div>
    </div>

  </div>
</section>

<!-- Enquiry + Contact CTA -->
<section id="enquiry" class="section" style="background:#fff;">
  <div class="container">
    <div class="tp-enquiry-wrap">
      <div class="tp-enquiry-form animate-on-scroll">
        <div class="section-label">Plan Your Trip</div>
        <h2>Book a Tour</h2>
        <p style="color:var(--grey-text);margin-bottom:2rem;">Tell us which package or destinations interest you and our team will get in touch to arrange your perfect Ghana experience.</p>
        <form action="/contact.php" method="POST">
          <input type="hidden" name="subject" value="Tourism Package Booking">
          <div class="form-group">
            <label for="qe_name">Full Name <span class="req">*</span></label>
            <input type="text" id="qe_name" name="name" class="form-control" placeholder="Your full name" required>
          </div>
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
            <div class="form-group">
              <label for="qe_phone">Phone / WhatsApp</label>
              <input type="tel" id="qe_phone" name="phone" class="form-control" placeholder="+233...">
            </div>
            <div class="form-group">
              <label for="qe_email">Email Address <span class="req">*</span></label>
              <input type="email" id="qe_email" name="email" class="form-control" placeholder="your@email.com" required>
            </div>
          </div>
          <div class="form-group">
            <label for="qe_package">Preferred Package</label>
            <select id="qe_package" name="package" class="form-control">
              <option value="">-- Select a Package --</option>
              <option value="historic">Historic Ghana Tour</option>
              <option value="nature">Nature &amp; Adventure Package</option>
              <option value="cultural">Cultural Experience Tour</option>
              <option value="beach">Beach Getaway Package</option>
              <option value="custom">Custom / Multiple Packages</option>
            </select>
          </div>
          <div class="form-group">
            <label for="qe_msg">Sites of Interest / Special Requests <span class="req">*</span></label>
            <textarea id="qe_msg" name="message" class="form-control" rows="4" required>I am interested in a Tourism Package. Details: </textarea>
          </div>
          <button type="submit" class="btn btn-primary" style="width:100%;font-size:1rem;">
            <i class="fas fa-paper-plane"></i> Send Tour Request
          </button>
        </form>
      </div>
      <div class="tp-enquiry-sidebar animate-on-scroll delay-2">
        <div class="tp-contact-card">
          <div class="section-label" style="color:rgba(255,255,255,.6);">Direct Contact</div>
          <h3 style="color:#fff;margin-bottom:1.5rem;">Reach Us Directly</h3>
          <div class="tp-contact-item">
            <div class="tp-contact-icon"><i class="fas fa-phone"></i></div>
            <div>
              <div style="color:rgba(255,255,255,.55);font-size:.75rem;margin-bottom:.2rem;">Call / WhatsApp</div>
              <a href="tel:+233244135696" style="color:#fff;font-weight:700;font-size:1rem;text-decoration:none;">+233 244 135 696</a>
            </div>
          </div>
          <div class="tp-contact-item">
            <div class="tp-contact-icon"><i class="fas fa-phone"></i></div>
            <div>
              <div style="color:rgba(255,255,255,.55);font-size:.75rem;margin-bottom:.2rem;">UK Line</div>
              <a href="tel:+447435221725" style="color:#fff;font-weight:700;font-size:1rem;text-decoration:none;">+44 743 522 1725</a>
            </div>
          </div>
          <div class="tp-contact-item">
            <div class="tp-contact-icon"><i class="fab fa-whatsapp"></i></div>
            <div>
              <div style="color:rgba(255,255,255,.55);font-size:.75rem;margin-bottom:.2rem;">WhatsApp</div>
              <a href="https://wa.me/<?php echo get_setting('whatsapp','233543166474'); ?>" target="_blank" style="color:#fff;font-weight:700;font-size:1rem;text-decoration:none;">Chat With Us</a>
            </div>
          </div>
          <a href="https://wa.me/<?php echo get_setting('whatsapp','233543166474'); ?>" target="_blank" class="btn" style="background:#25D366;color:#fff;width:100%;margin-top:1.5rem;gap:.5rem;">
            <i class="fab fa-whatsapp"></i> Start WhatsApp Chat
          </a>
        </div>
        <div class="tp-why-us animate-on-scroll delay-3">
          <h4><i class="fas fa-star" style="color:var(--gold,#f59e0b);margin-right:.5rem;"></i> Why Book With Us?</h4>
          <ul>
            <li><i class="fas fa-check"></i> Licensed &amp; experienced tour operators</li>
            <li><i class="fas fa-check"></i> Fully customisable itineraries</li>
            <li><i class="fas fa-check"></i> Accommodation &amp; transport included</li>
            <li><i class="fas fa-check"></i> Local knowledgeable guides</li>
            <li><i class="fas fa-check"></i> Competitive &amp; transparent pricing</li>
            <li><i class="fas fa-check"></i> 24/7 support during your trip</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>

<style>
/* ---- Tourism Page Styles ---- */

/* Hero */
.tp-hero {
  position: relative;
  min-height: 520px;
  background: url('/assets/images/tourism/cape-coast-castle.jpg') center/cover no-repeat;
  display: flex;
  align-items: center;
  justify-content: center;
  text-align: center;
}
.tp-hero-overlay {
  position: absolute;
  inset: 0;
  background: linear-gradient(135deg, rgba(15,42,67,.82) 0%, rgba(44,177,188,.55) 100%);
}
.tp-hero-content {
  position: relative;
  z-index: 2;
  color: #fff;
  padding: 5rem 1.5rem 3rem;
  max-width: 720px;
}
.tp-hero-content h1 {
  font-size: clamp(2.2rem, 5vw, 3.5rem);
  font-weight: 800;
  margin: .5rem 0 1rem;
  color: #fff;
}
.tp-hero-content p {
  font-size: 1.15rem;
  color: rgba(255,255,255,.85);
  margin-bottom: 1.75rem;
}
.tp-hero-btns { display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; }
.btn-outline-white {
  background: transparent;
  border: 2px solid rgba(255,255,255,.7);
  color: #fff;
}
.btn-outline-white:hover { background: rgba(255,255,255,.15); border-color: #fff; }

/* Stats */
.tp-stats {
  display: flex;
  justify-content: center;
  gap: 2.5rem;
  margin-top: 2.5rem;
  flex-wrap: wrap;
}
.tp-stat { text-align: center; }
.tp-stat-num { display: block; font-size: 2rem; font-weight: 800; font-family: var(--font-head); color: var(--navy); }
.tp-stat-label { font-size: .8rem; text-transform: uppercase; letter-spacing: .08em; color: var(--grey-text); }

/* Package Cards */
.tp-packages-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(270px, 1fr));
  gap: 1.75rem;
}
.tp-pkg-card {
  background: #fff;
  border-radius: var(--radius-lg);
  box-shadow: 0 4px 24px rgba(0,0,0,.09);
  overflow: hidden;
  display: flex;
  flex-direction: column;
  transition: transform .25s ease, box-shadow .25s ease;
}
.tp-pkg-card:hover { transform: translateY(-6px); box-shadow: 0 12px 40px rgba(0,0,0,.14); }
.tp-pkg-img-wrap { position: relative; height: 220px; overflow: hidden; }
.tp-pkg-img { width: 100%; height: 100%; object-fit: cover; transition: transform .4s ease; }
.tp-pkg-card:hover .tp-pkg-img { transform: scale(1.06); }
.tp-pkg-badge {
  position: absolute;
  top: 1rem; left: 1rem;
  background: var(--navy);
  color: #fff;
  padding: .3rem .75rem;
  border-radius: 2rem;
  font-size: .75rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: .06em;
  display: flex;
  align-items: center;
  gap: .4rem;
}
.tp-pkg-body {
  padding: 1.5rem;
  display: flex;
  flex-direction: column;
  flex: 1;
}
.tp-pkg-body h3 { font-size: 1.2rem; margin-bottom: .6rem; font-family: var(--font-head); }
.tp-pkg-body p { color: var(--grey-text); font-size: .9rem; line-height: 1.7; margin-bottom: 1.2rem; }
.tp-pkg-includes { list-style: none; padding: 0; margin: 0 0 1.5rem; display: flex; flex-direction: column; gap: .4rem; }
.tp-pkg-includes li { font-size: .85rem; color: var(--grey-text); display: flex; align-items: center; gap: .5rem; }
.tp-pkg-includes li i { color: var(--teal); flex-shrink: 0; }

/* Regions */
.tp-region { margin-bottom: 3.5rem; }
.tp-region-header {
  display: flex;
  align-items: center;
  gap: .75rem;
  margin-bottom: 1.5rem;
  padding-bottom: .75rem;
  border-bottom: 2px solid var(--teal);
}
.tp-region-header i { color: var(--teal); font-size: 1.1rem; }
.tp-region-header h3 { font-size: 1.35rem; font-family: var(--font-head); font-weight: 700; color: var(--navy); margin: 0; }
.tp-destination-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
  gap: 1.25rem;
}
.tp-dest-card {
  background: #fff;
  border-radius: var(--radius-lg);
  overflow: hidden;
  box-shadow: 0 2px 12px rgba(0,0,0,.07);
  transition: transform .25s ease, box-shadow .25s ease;
}
.tp-dest-card:hover { transform: translateY(-4px); box-shadow: 0 8px 28px rgba(0,0,0,.12); }
.tp-dest-img-wrap { height: 190px; overflow: hidden; }
.tp-dest-img-wrap img { width: 100%; height: 100%; object-fit: cover; transition: transform .4s ease; }
.tp-dest-card:hover .tp-dest-img-wrap img { transform: scale(1.07); }
.tp-dest-info { padding: 1rem 1.1rem 1.25rem; }
.tp-dest-info h4 { font-size: .95rem; font-weight: 700; font-family: var(--font-head); color: var(--navy); margin-bottom: .4rem; }
.tp-dest-info p { font-size: .82rem; color: var(--grey-text); line-height: 1.6; margin: 0; }

/* Enquiry Section */
.tp-enquiry-wrap {
  display: grid;
  grid-template-columns: 1fr 380px;
  gap: 2.5rem;
  align-items: start;
}
.tp-enquiry-form { }
.tp-enquiry-form h2 { margin-bottom: .5rem; }
.tp-contact-card {
  background: linear-gradient(135deg, var(--navy) 0%, #1a3d5c 100%);
  border-radius: var(--radius-lg);
  padding: 2rem;
  margin-bottom: 1.5rem;
}
.tp-contact-item {
  display: flex;
  align-items: center;
  gap: 1rem;
  padding: .9rem 0;
  border-bottom: 1px solid rgba(255,255,255,.1);
}
.tp-contact-item:first-of-type { padding-top: 0; }
.tp-contact-icon {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  background: rgba(44,177,188,.25);
  display: flex;
  align-items: center;
  justify-content: center;
  color: var(--teal);
  font-size: 1rem;
  flex-shrink: 0;
}
.tp-why-us {
  background: var(--off-white, #f8fafb);
  border-radius: var(--radius-lg);
  padding: 1.5rem;
  border: 1px solid #e4eaf0;
}
.tp-why-us h4 { font-family: var(--font-head); font-size: 1rem; font-weight: 700; margin-bottom: 1rem; color: var(--navy); }
.tp-why-us ul { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: .6rem; }
.tp-why-us ul li { font-size: .875rem; color: var(--grey-text); display: flex; align-items: center; gap: .55rem; }
.tp-why-us ul li i { color: var(--teal); flex-shrink: 0; }

@media (max-width: 900px) {
  .tp-enquiry-wrap { grid-template-columns: 1fr; }
  .tp-enquiry-sidebar { order: -1; }
}
@media (max-width: 600px) {
  .tp-hero { min-height: 420px; }
  .tp-stats { gap: 1.25rem; }
  .tp-stat-num { font-size: 1.5rem; }
}
</style>

<?php include __DIR__ . '/includes/public_footer.php'; ?>
