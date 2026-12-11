<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<!-- 1. HERO BANNER SECTION (MATCHING IMAGE 4) -->
<section class="ref-hero-section">
  <!-- Hero Background Slider Track -->
  <div class="ref-hero-slider">
    <div class="slider-track">
      <div class="slide active" style="background-image: url('<?php echo base_url('assets/images/slider-images/holidays/bali.png'); ?>');"></div>
      <div class="slide" style="background-image: url('<?php echo base_url('assets/images/slider-images/holidays/china.png'); ?>');"></div>
      <div class="slide" style="background-image: url('<?php echo base_url('assets/images/slider-images/holidays/japan.png'); ?>');"></div>
      <div class="slide" style="background-image: url('<?php echo base_url('assets/images/slider-images/holidays/scandinavia.png'); ?>');"></div>
      <div class="slide" style="background-image: url('<?php echo base_url('assets/images/slider-images/holidays/singapre & malaysias.png'); ?>');"></div>
      <div class="slide" style="background-image: url('<?php echo base_url('assets/images/slider-images/holidays/vietnam & cambodia.png'); ?>');"></div>
    </div>
  </div>

  <!-- Slider Arrows -->
  <button class="ref-slider-arrow prev" aria-label="Previous Slide">‹</button>
  <button class="ref-slider-arrow next" aria-label="Next Slide">›</button>

  <!-- Slider Pagination Dots -->
  <div class="ref-slider-dots">
    <span class="dot active"></span>
    <span class="dot"></span>
    <span class="dot"></span>
    <span class="dot"></span>
    <span class="dot"></span>
    <span class="dot"></span>
  </div>

  <!-- Hero Content Overlay -->
  <div class="container ref-hero-container">
    <div class="ref-hero-header-row">
      <!-- Destination Info Left -->
      <div class="ref-hero-text-block">
        <h1 class="ref-dest-title">Bali</h1>
        <p class="ref-dest-subtitle">Island of Endless Wonders</p>

        <div class="ref-feature-pills">
          <div class="ref-feature-pill">
            <div class="ref-feature-pill-icon"><i class="fa-solid fa-umbrella-beach"></i></div>
            <span class="ref-feature-pill-text">Breathtaking Beaches</span>
          </div>
          <div class="ref-feature-pill">
            <div class="ref-feature-pill-icon"><i class="fa-solid fa-landmark-dome"></i></div>
            <span class="ref-feature-pill-text">Rich Culture</span>
          </div>
          <div class="ref-feature-pill">
            <div class="ref-feature-pill-icon"><i class="fa-solid fa-mountain-sun"></i></div>
            <span class="ref-feature-pill-text">Unforgettable Experiences</span>
          </div>
          <div class="ref-feature-pill">
            <div class="ref-feature-pill-icon"><i class="fa-regular fa-heart"></i></div>
            <span class="ref-feature-pill-text">Perfect for Every Traveller</span>
          </div>
        </div>
      </div>

      <!-- Cursive Script Right -->
      <div class="ref-cursive-tag">
        Travel<br>Explore<br>Repeat
        <i class="fa-solid fa-plane"></i>
      </div>
    </div>
  </div>
</section>

<!-- 2. FLOATING HORIZONTAL ENQUIRY FORM & TRUST BADGES (MATCHING IMAGE 4) -->
<section class="ref-form-section">
  <div class="container">
    <div class="ref-form-card">
      <div class="ref-form-inner">
        <div class="holidays-split-layout">

          <!-- Left Info Panel -->
          <div class="holidays-left-panel">
            <div class="holidays-left-badge">
              <i class="fa-solid fa-tree-palm holidays-palm-icon" style="color: #E72D2D; font-size: 2.2rem;"></i>
              <div>
                <h3 style="color: #E72D2D; margin: 0; line-height: 1.1;">Plan Your</h3>
                <h3 style="color: #0B1938; margin: 0; line-height: 1.1;">Holiday</h3>
              </div>
            </div>
            <p class="holidays-left-desc">Tell us your travel plans and we'll get back with the best options!</p>
          </div>

          <!-- Right Form Fields -->
          <form action="<?php echo site_url('welcome/submit_holiday'); ?>" method="POST" class="holidays-right-form">
            <input type="hidden" name="message" value="Holiday Planning Enquiry">

            <div class="holidays-grid-2col">
              <!-- Full Name -->
              <div class="ref-form-group">
                <div class="ref-input-box">
                  <i class="fa-solid fa-user ref-input-icon"></i>
                  <input type="text" name="name" class="ref-input" placeholder="Full Name *" required>
                </div>
              </div>

              <!-- Contact Number -->
              <div class="ref-form-group">
                <div class="ref-phone-group">
                  <div class="ref-country-code">
                    <span class="ref-cc-display">IN +91</span>
                    <i class="fa-solid fa-chevron-down ref-cc-arrow"></i>
                    <select name="country_code" class="ref-cc-select" aria-label="Country Code">
                      <option value="+91" data-display="IN +91" selected>India (+91)</option>
                      <option value="+1" data-display="US +1">United States (+1)</option>
                      <option value="+44" data-display="UK +44">United Kingdom (+44)</option>
                      <option value="+971" data-display="AE +971">United Arab Emirates (+971)</option>
                      <option value="+65" data-display="SG +65">Singapore (+65)</option>
                      <option value="+60" data-display="MY +60">Malaysia (+60)</option>
                      <option value="+66" data-display="TH +66">Thailand (+66)</option>
                      <option value="+62" data-display="ID +62">Indonesia (+62)</option>
                      <option value="+61" data-display="AU +61">Australia (+61)</option>
                      <option value="+1" data-display="CA +1">Canada (+1)</option>
                      <option value="+49" data-display="DE +49">Germany (+49)</option>
                      <option value="+33" data-display="FR +33">France (+33)</option>
                      <option value="+966" data-display="SA +966">Saudi Arabia (+966)</option>
                      <option value="+974" data-display="QA +974">Qatar (+974)</option>
                      <option value="+965" data-display="KW +965">Kuwait (+965)</option>
                      <option value="+968" data-display="OM +968">Oman (+968)</option>
                      <option value="+973" data-display="BH +973">Bahrain (+973)</option>
                      <option value="+81" data-display="JP +81">Japan (+81)</option>
                      <option value="+86" data-display="CN +86">China (+86)</option>
                      <option value="+94" data-display="LK +94">Sri Lanka (+94)</option>
                      <option value="+977" data-display="NP +977">Nepal (+977)</option>
                      <option value="+880" data-display="BD +880">Bangladesh (+880)</option>
                      <option value="+63" data-display="PH +63">Philippines (+63)</option>
                      <option value="+64" data-display="NZ +64">New Zealand (+64)</option>
                      <option value="+41" data-display="CH +41">Switzerland (+41)</option>
                      <option value="+39" data-display="IT +39">Italy (+39)</option>
                      <option value="+34" data-display="ES +34">Spain (+34)</option>
                      <option value="+31" data-display="NL +31">Netherlands (+31)</option>
                      <option value="+7" data-display="RU +7">Russia (+7)</option>
                      <option value="+27" data-display="ZA +27">South Africa (+27)</option>
                    </select>
                  </div>
                  <div class="ref-input-box" style="flex: 1;">
                    <i class="fa-solid fa-phone ref-input-icon"></i>
                    <input type="tel" name="phone" class="ref-input" placeholder="Contact Number *" required>
                  </div>
                </div>
              </div>

              <!-- Email Address -->
              <div class="ref-form-group">
                <div class="ref-input-box">
                  <i class="fa-solid fa-envelope ref-input-icon"></i>
                  <input type="email" name="email" class="ref-input" placeholder="Email Address *" required>
                </div>
              </div>

              <!-- Your Location -->
              <div class="ref-form-group">
                <div class="ref-input-box">
                  <i class="fa-solid fa-location-crosshairs ref-input-icon"></i>
                  <input type="text" name="your_location" class="ref-input" placeholder="Your Location *" required>
                </div>
              </div>

              <!-- Travel Destination -->
              <div class="ref-form-group">
                <div class="ref-input-box">
                  <i class="fa-solid fa-location-dot ref-input-icon"></i>
                  <input type="text" name="destination" class="ref-input" placeholder="Travel Destination *" required>
                </div>
              </div>

              <!-- Date of Travel -->
              <div class="ref-form-group">
                <div class="ref-input-box">
                  <i class="fa-regular fa-calendar ref-input-icon"></i>
                  <input type="text" name="travel_date" class="ref-input" placeholder="Date of Travel *"
                    onfocus="(this.type='date')" onblur="if(!this.value)this.type='text'" required>
                </div>
              </div>

              <!-- No. of People -->
              <div class="ref-form-group">
                <div class="ref-input-box">
                  <i class="fa-solid fa-users ref-input-icon"></i>
                  <select name="passengers" class="ref-select" required>
                    <option value="" disabled selected>No. of People *</option>
                    <option value="1 Person">1 Person</option>
                    <option value="2 People (Couple)">2 People (Couple)</option>
                    <option value="3-5 People (Family)">3-5 People (Family)</option>
                    <option value="6+ People (Group)">6+ People (Group)</option>
                  </select>
                </div>
              </div>

              <!-- Submit Button -->
              <div class="ref-form-group">
                <button type="submit" class="ref-btn-submit" style="width: 100%; height: 100%; min-height: 46px; display: inline-flex; align-items: center; justify-content: center; gap: 8px;">
                  <i class="fa-solid fa-plus"></i> ADD ENQUIRY
                </button>
              </div>

            </div>
          </form>

        </div>
      </div>
    </div>

    <!-- Trust Badges Bar -->
    <div class="ref-trust-bar">
      <div class="ref-trust-item">
        <div class="ref-trust-icon"><i class="fa-solid fa-shield-halved"></i></div>
        <div class="ref-trust-text">Best Price<br>Guarantee</div>
      </div>
      <div class="ref-trust-item">
        <div class="ref-trust-icon"><i class="fa-solid fa-headset"></i></div>
        <div class="ref-trust-text">24/7<br>Travel Support</div>
      </div>
      <div class="ref-trust-item">
        <div class="ref-trust-icon"><i class="fa-solid fa-gears"></i></div>
        <div class="ref-trust-text">Customized<br>Itineraries</div>
      </div>
      <div class="ref-trust-item">
        <div class="ref-trust-icon"><i class="fa-solid fa-users-rays"></i></div>
        <div class="ref-trust-text">Trusted by<br>Thousands</div>
      </div>
    </div>

  </div>
</section>

<style>
  .flat-package-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    padding: 10px 0 20px 0;
  }
  .flat-package-grid .package-card {
    flex: none;
    width: 100%;
    min-width: 0;
  }
  @media (max-width: 1199px) {
    .flat-package-grid {
      grid-template-columns: repeat(3, 1fr);
    }
  }
  @media (max-width: 900px) {
    .flat-package-grid {
      grid-template-columns: repeat(2, 1fr);
    }
  }
  @media (max-width: 575px) {
    .flat-package-grid {
      grid-template-columns: 1fr;
    }
  }
</style>

<!-- 3. ALL HOLIDAY PACKAGES (FLAT GRID) -->
<section class="all-packages-flat-section" style="padding: 30px 0 50px 0;">
  <div class="container">

    <div class="section-header-wrapper" style="margin-bottom: 20px;">
      <h2 class="section-title">Explore Holiday Packages</h2>
    </div>

    <div class="flat-package-grid" id="allPackagesGrid">
      <?php if (!empty($packages)): ?>
        <?php foreach ($packages as $pkg): ?>
          <?php
            $imgSrc = (strpos($pkg->image, 'http://') === 0 || strpos($pkg->image, 'https://') === 0)
              ? $pkg->image
              : base_url($pkg->image);
            $detailUrl = site_url('holidays/package/' . $pkg->slug);
          ?>
          <div class="package-card" onclick="window.location.href='<?php echo $detailUrl; ?>'">
            <div class="pkg-card-img"
              style="background-image: url('<?php echo htmlspecialchars($imgSrc); ?>');">
              <span class="pkg-duration-badge"><?php echo htmlspecialchars($pkg->duration); ?></span>
            </div>
            <div class="pkg-card-body">
              <h3 class="pkg-title"><?php echo htmlspecialchars($pkg->title); ?></h3>
              <div class="pkg-route">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                  stroke-linecap="round" stroke-linejoin="round">
                  <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                  <circle cx="12" cy="10" r="3" />
                </svg>
                <span><?php echo htmlspecialchars($pkg->route); ?></span>
              </div>
            </div>
            <div class="pkg-price-strip">
              <div class="pkg-price-box">
                <span class="pkg-old-price">Starting @</span>
                <span class="pkg-new-price"><?php echo htmlspecialchars($pkg->price); ?></span>
              </div>
              <a href="<?php echo $detailUrl; ?>" class="btn-view-details" onclick="event.stopPropagation();" style="text-decoration:none; display:inline-flex; align-items:center; justify-content:center;">View Details</a>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p style="grid-column:1/-1; text-align:center; color:#64748b; padding:30px 0;">No holiday packages available at the moment.</p>
      <?php endif; ?>
      </div>
    </div>

  </div>
</section>

<!-- WHY CHOOSE US SECTION (COMPACT & PROFESSIONAL HORIZONTAL DESIGN) -->
<section class="why-choose-section">
  <div class="container">

    <div class="why-choose-header">
      <h2 class="why-choose-title">Why Choose <span>Voyogo</span>?</h2>
      <p class="why-choose-sub">Your trusted travel partner for seamless, memorable, and worry-free vacations
        worldwide.</p>
    </div>

    <div class="why-choose-grid">

      <!-- Feature 1: Best Price Guarantee -->
      <div class="why-card">
        <div class="why-icon-box">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
            stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
          </svg>
        </div>
        <div class="why-text">
          <h3 class="why-card-title">Best Price Guarantee</h3>
          <p class="why-card-sub">Transparent pricing with zero hidden charges & best deal match.</p>
        </div>
      </div>

      <!-- Feature 2: Customized Itineraries -->
      <div class="why-card">
        <div class="why-icon-box">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
            stroke-linecap="round" stroke-linejoin="round">
            <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z" />
            <polyline points="14 2 14 8 20 8" />
            <line x1="16" y1="13" x2="8" y2="13" />
            <line x1="16" y1="17" x2="8" y2="17" />
            <line x1="10" y1="9" x2="8" y2="9" />
          </svg>
        </div>
        <div class="why-text">
          <h3 class="why-card-title">Tailor-Made Packages</h3>
          <p class="why-card-sub">Handcrafted itineraries curated by expert travel specialists.</p>
        </div>
      </div>

      <!-- Feature 3: 24/7 Expert Support -->
      <div class="why-card">
        <div class="why-icon-box">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
            stroke-linecap="round" stroke-linejoin="round">
            <path
              d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
          </svg>
        </div>
        <div class="why-text">
          <h3 class="why-card-title">24/7 Dedicated Support</h3>
          <p class="why-card-sub">Round-the-clock trip assistance from departure to return.</p>
        </div>
      </div>

      <!-- Feature 4: Fast Visa Assistance -->
      <div class="why-card">
        <div class="why-icon-box">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
            stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
            <polyline points="9 12 11 14 15 10" />
          </svg>
        </div>
        <div class="why-text">
          <h3 class="why-card-title">Verified Visa Assistance</h3>
          <p class="why-card-sub">Quick, hassle-free visa processing with 99.8% approval rate.</p>
        </div>
      </div>

    </div>

  </div>
</section>

<!-- DOWNLOAD OUR APP BANNER SECTION (AFTER WHY CHOOSE US) -->
<section class="app-banner-section">
  <div class="container">
    <div class="app-banner-card">

      <!-- Left Content Column -->
      <div class="app-banner-content">
        <span class="app-tag">📱 Mobile Experience</span>
        <h2 class="app-banner-title">Download the <span>Voyogo</span> App for Exclusive Deals</h2>
        <p class="app-banner-desc">Book holidays, visas, forex, and cabs in seconds. Track live bookings, get instant
          price drop alerts, and unlock up to ₹5,000 app-only discounts.</p>

        <!-- Key Features List -->
        <div class="app-features-list">
          <div class="app-feature-item">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"
              stroke-linecap="round" stroke-linejoin="round">
              <polyline points="20 6 9 17 4 12" />
            </svg>
            <span>Instant Booking & Voucher Access</span>
          </div>
          <div class="app-feature-item">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"
              stroke-linecap="round" stroke-linejoin="round">
              <polyline points="20 6 9 17 4 12" />
            </svg>
            <span>24/7 Live Agent Support</span>
          </div>
          <div class="app-feature-item">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"
              stroke-linecap="round" stroke-linejoin="round">
              <polyline points="20 6 9 17 4 12" />
            </svg>
            <span>Exclusive App-Only Offers & Rewards</span>
          </div>
        </div>

        <!-- App Store & Play Store Download Badges -->
        <div class="app-download-buttons">

          <!-- Google Play Store Button -->
          <a href="#" onclick="openEnquiryModal('Download Android App')" class="app-badge-btn">
            <svg class="badge-icon" width="26" height="26" viewBox="0 0 24 24" fill="currentColor">
              <path
                d="M3.609 1.814L13.792 12 3.61 22.186A2.373 2.373 0 0 1 3 20.5V3.5c0-.665.234-1.282.609-1.686zM15.207 13.414l2.946 2.946-13.06 7.464 10.114-10.41zM18.153 10.487l3.298 1.884a1.2 1.2 0 0 1 0 2.09l-3.298 1.884-2.439-2.439 2.439-2.419zM5.093.176l13.06 7.464-2.946 2.946L5.093.176z" />
            </svg>
            <div class="badge-text">
              <span class="badge-sub">GET IT ON</span>
              <span class="badge-title">Google Play</span>
            </div>
          </a>

          <!-- Apple App Store Button -->
          <a href="#" onclick="openEnquiryModal('Download iOS App')" class="app-badge-btn">
            <svg class="badge-icon" width="26" height="26" viewBox="0 0 24 24" fill="currentColor">
              <path
                d="M18.71 19.5c-.83 1.24-1.71 2.45-3.05 2.47-1.34.03-1.77-.79-3.29-.79-1.53 0-2 .77-3.27.82-1.31.05-2.3-1.32-3.14-2.53C4.25 17 2.94 12.45 4.7 9.39c.87-1.52 2.43-2.48 4.12-2.51 1.28-.02 2.5.87 3.29.87.78 0 2.26-1.07 3.81-.91.65.03 2.47.26 3.64 1.98-.09.06-2.17 1.28-2.15 3.81.03 3.02 2.65 4.03 2.68 4.04-.03.07-.42 1.44-1.38 2.83M15.97 4.19c.67-.81 1.12-1.94.99-3.07-0.96.04-2.13.64-2.82 1.45-.61.71-1.15 1.87-1.01 2.98 1.08.08 2.17-.55 2.84-1.36z" />
            </svg>
            <div class="badge-text">
              <span class="badge-sub">Download on the</span>
              <span class="badge-title">App Store</span>
            </div>
          </a>

        </div>

      </div>

      <!-- Right Visual Column (App Phone Mockup) -->
      <div class="app-banner-visual">
        <div class="app-mockup-wrapper">
          <img src="<?php echo base_url('assets/images/app_download_mockup.jpg'); ?>" alt="Voyogo Mobile App Showcase"
            class="app-mockup-img">
        </div>
      </div>

    </div>
  </div>
</section>

<!-- QUICK ENQUIRY MODAL -->
<div class="modal-overlay" id="enquiryModal">
  <div class="modal-box voyogo-form-card">
    <span class="modal-close" onclick="closeEnquiryModal()">&times;</span>
    <h3 class="voyogo-form-title">Plan your trip with world-class tour experts!</h3>

    <form action="<?php echo site_url('welcome/submit_holiday'); ?>" method="POST" class="voyogo-pill-form">
      <input type="hidden" name="package_name" id="modalPackageName" value="General Holiday Package">

      <div class="pill-form-group">
        <input type="text" name="name" class="pill-input" placeholder="Name" required>
      </div>

      <div class="pill-form-group phone-group">
        <div class="country-code-pill">
          <span class="flag-icon">🇮🇳</span>
          <span class="code-text">+91</span>
        </div>
        <input type="tel" name="phone" class="pill-input phone-input" placeholder="Contact Number" required>
      </div>

      <div class="pill-form-group">
        <input type="email" name="email" class="pill-input" placeholder="Email" required>
      </div>

      <div class="pill-form-group">
        <input type="text" name="your_location" class="pill-input" placeholder="Your Location *" required>
      </div>

      <div class="pill-form-group">
        <input type="text" name="destination" class="pill-input" placeholder="Travel Destination" required>
      </div>

      <div class="pill-form-group">
        <input type="text" name="travel_date" class="pill-input" placeholder="Date of Travel"
          onfocus="(this.type='date')" onblur="if(!this.value)this.type='text'" required>
      </div>

      <div class="pill-form-group">
        <input type="number" name="passengers" class="pill-input" placeholder="No. of People" min="1" required>
      </div>

      <button type="submit" class="btn-send-enquiry">SEND ENQUIRY</button>
    </form>
  </div>
</div>

<!-- Holiday Pages Script -->
<script>
  window.VOYOGO_BASE_URL = '<?php echo base_url(); ?>';
</script>
<script src="<?php echo base_url('assets/js/pages_main.js?v=' . time()); ?>"></script>
