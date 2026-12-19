<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$imgSrc = (strpos($pkg->image, 'http://') === 0 || strpos($pkg->image, 'https://') === 0)
    ? $pkg->image
    : base_url($pkg->image);

$highlightsList = array_filter(array_map('trim', explode("\n", (string)$pkg->highlights)));
$inclusionsList = array_filter(array_map('trim', explode("\n", (string)$pkg->inclusions)));
$exclusionsList = array_filter(array_map('trim', explode("\n", (string)$pkg->exclusions)));
$itineraryList = json_decode((string)$pkg->itinerary, true);
if (!is_array($itineraryList)) {
    $itineraryList = [];
}

$departureDate = !empty($pkg->departure_date) ? $pkg->departure_date : '15 May 2026';
$departureDates = [$departureDate];
if (!empty($pkg->departure_date_2) && trim($pkg->departure_date_2) !== '') {
    $departureDates[] = trim($pkg->departure_date_2);
}
if (!empty($pkg->departure_date_3) && trim($pkg->departure_date_3) !== '') {
    $departureDates[] = trim($pkg->departure_date_3);
}
$taxNote = !empty($pkg->tax_note) ? $pkg->tax_note : 'Includes GST 5% & TCS 2%';

$defaultPaymentPolicy = "Booking Advance: 30% of the tour cost per person must be paid at the time of booking and before initiating the visa application process.\nBalance Payment: The remaining tour cost must be paid in full at least 30 days before the departure date.\nFor bookings made within 30 days of departure, the full tour cost must be paid at the time of confirmation.\nA booking will be confirmed only after receipt of the required advance payment.";
$paymentPolicyText = !empty($pkg->payment_policy) ? $pkg->payment_policy : $defaultPaymentPolicy;

$defaultCancellationPolicy = "30 days or more before departure: 25% of total tour cost.\n15 to 29 days before departure: 50% of total tour cost.\nLess than 15 days before departure or No Show: 100% of total tour cost (non-refundable).";
$cancellationPolicyText = !empty($pkg->cancellation_policy) ? $pkg->cancellation_policy : $defaultCancellationPolicy;

$faqsList = json_decode((string)($pkg->faqs ?? ''), true);
if (!is_array($faqsList) || empty($faqsList)) {
    $faqsList = [
        ['q' => 'What destinations are covered in this ' . $pkg->title . ' tour?', 'a' => 'This package covers: ' . $pkg->route . '.'],
        ['q' => 'How do I book the tour?', 'a' => 'Click the "Enquire Now" button on this page and submit your details. Our travel specialist will reach out to confirm availability and complete your booking.'],
        ['q' => 'Are there any additional costs?', 'a' => 'Personal expenses, optional excursions, and items listed under Exclusions are not included in the base package price.'],
        ['q' => 'What is included in the package?', 'a' => !empty($inclusionsList) ? implode(', ', $inclusionsList) . '.' : 'Accommodation, daily breakfast, and guided sightseeing transfers as per itinerary.'],
        ['q' => 'What is the duration of the tour?', 'a' => 'The total duration of this tour is ' . $pkg->duration . '.'],
    ];
}
?>

<style>
  .tp-page { background: #f8fafc; padding: 22px 0 60px; }
  .tp-breadcrumb { font-size: 13px; color: #64748b; margin-bottom: 18px; display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
  .tp-breadcrumb a { color: #475569; text-decoration: none; }
  .tp-breadcrumb .current { color: #dc2626; font-weight: 600; }

  /* Top Split Hero */
  .tp-top-grid { display: grid; grid-template-columns: 1.35fr 1fr; gap: 24px; align-items: stretch; margin-bottom: 28px; }
  .tp-gallery-box { position: relative; border-radius: 16px; overflow: hidden; min-height: 400px; background: #0f172a; box-shadow: 0 6px 20px rgba(15,23,42,0.08); }
  .tp-gallery-img { width: 100%; height: 100%; min-height: 400px; object-fit: cover; display: block; }
  .tp-gallery-arrow { position: absolute; top: 50%; transform: translateY(-50%); width: 38px; height: 38px; border-radius: 50%; background: rgba(255,255,255,0.92); border: none; color: #0f172a; font-size: 18px; cursor: pointer; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 8px rgba(0,0,0,0.2); }
  .tp-gallery-arrow.prev { left: 14px; }
  .tp-gallery-arrow.next { right: 14px; }
  .tp-gallery-counter { position: absolute; bottom: 14px; right: 14px; background: rgba(15,23,42,0.78); color: #fff; font-size: 12px; font-weight: 600; padding: 4px 10px; border-radius: 8px; }
  .tp-gallery-dots { position: absolute; bottom: 16px; left: 50%; transform: translateX(-50%); display: flex; gap: 6px; }
  .tp-gallery-dots span { width: 8px; height: 8px; border-radius: 999px; background: rgba(255,255,255,0.5); }
  .tp-gallery-dots span.active { width: 22px; background: #fff; }

  .tp-summary-card { background: #fff; border-radius: 16px; padding: 24px; box-shadow: 0 6px 24px rgba(15,23,42,0.07); border: 1px solid #e2e8f0; display: flex; flex-direction: column; justify-content: space-between; }
  .tp-summary-title { font-size: 26px; font-weight: 800; color: #0f172a; margin: 0 0 10px; }
  .tp-duration-pill { display: inline-flex; align-items: center; gap: 6px; background: #f8fafc; border: 1px solid #e2e8f0; color: #334155; padding: 5px 12px; border-radius: 8px; font-size: 13px; font-weight: 600; margin-bottom: 18px; }
  .tp-label-sm { font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 8px; }
  .tp-dest-box { background: #fff5f5; border: 1px solid #fecaca; border-radius: 10px; padding: 12px 14px; font-size: 13.5px; color: #1e293b; font-weight: 500; margin-bottom: 18px; display: flex; align-items: flex-start; gap: 8px; }
  .tp-dest-box i { color: #dc2626; margin-top: 3px; }
  .tp-dep-label { font-size: 11px; font-weight: 700; color: #dc2626; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 8px; }
  .tp-dep-grid { display: flex; flex-wrap: wrap; gap: 12px; margin-bottom: 20px; }
  .tp-dep-box { border: 1px solid #fecaca; background: #fffafa; border-radius: 12px; padding: 14px 16px; display: inline-block; min-width: 190px; }
  .tp-dep-date { display: flex; align-items: center; gap: 8px; font-size: 14px; font-weight: 700; color: #0f172a; margin-bottom: 8px; }
  .tp-dep-date i { color: #dc2626; }
  .tp-dep-per { font-size: 11.5px; color: #64748b; }
  .tp-dep-price { font-size: 22px; font-weight: 800; color: #dc2626; margin: 2px 0; }
  .tp-dep-tax { font-size: 11px; color: #64748b; font-style: italic; }
  .tp-enquire-btn { width: 100%; background: #dc2626; color: #fff; border: none; border-radius: 10px; padding: 14px; font-size: 15px; font-weight: 700; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; transition: background 0.2s; }
  .tp-enquire-btn:hover { background: #b91c1c; }

  /* Tabs */
  .tp-tabs-bar { background: #fff; border-radius: 12px; box-shadow: 0 2px 12px rgba(15,23,42,0.06); display: flex; gap: 8px; padding: 0 18px; margin-bottom: 24px; overflow-x: auto; border: 1px solid #e2e8f0; }
  .tp-tab-btn { background: none; border: none; border-bottom: 3px solid transparent; padding: 16px 18px; font-size: 14.5px; font-weight: 700; color: #64748b; cursor: pointer; white-space: nowrap; transition: all 0.2s; }
  .tp-tab-btn.active, .tp-tab-btn:hover { color: #dc2626; border-bottom-color: #dc2626; }

  /* Sections */
  .tp-main-layout { display: grid; grid-template-columns: 1fr 340px; gap: 24px; align-items: start; }
  @media (max-width: 992px) { .tp-main-layout { grid-template-columns: 1fr; } }
  .tp-sidebar-enquire { background: #fdf7f5; border-radius: 14px; padding: 18px 16px; margin-bottom: 22px; border: 1px solid #f5e6e2; }
  .tp-sidebar-enquire-title { text-align: center; font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 14px; }
  .tp-sidebar-form-box { background: #fff; border-radius: 12px; padding: 18px 16px; box-shadow: 0 2px 10px rgba(15,23,42,0.04); }
  .tp-fgroup { margin-bottom: 12px; }
  .tp-flabel { display: block; font-size: 12.5px; font-weight: 700; color: #1e293b; margin-bottom: 5px; }
  .tp-flabel span { color: #dc2626; }
  .tp-finput { width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; color: #0f172a; background: #fff; box-sizing: border-box; }
  .tp-finput[readonly] { background: #e2e8f0; color: #475569; }
  .tp-fcheck { display: flex; align-items: flex-start; gap: 8px; font-size: 12px; color: #475569; margin: 12px 0 14px; line-height: 1.4; }
  .tp-fcheck a { color: #b91c1c; text-decoration: underline; }
  .tp-fsubmit { width: 100%; background: #b91c1c; color: #fff; border: none; border-radius: 8px; padding: 12px 16px; font-size: 14.5px; font-weight: 700; cursor: pointer; transition: background 0.2s; }
  .tp-fsubmit:hover { background: #991b1b; }
  .tp-popular-card { background: #fff; border-radius: 12px; border: 1px solid #e2e8f0; overflow: hidden; box-shadow: 0 2px 10px rgba(15,23,42,0.04); }
  .tp-popular-head { background: #2b2b2b; color: #fff; text-align: center; padding: 12px 16px; font-size: 17px; font-weight: 700; }
  .tp-popular-list { padding: 14px; display: flex; flex-direction: column; gap: 14px; }
  .tp-popular-item { display: flex; gap: 12px; align-items: center; text-decoration: none; color: inherit; }
  .tp-popular-item:hover .tp-popular-title { color: #b91c1c; }
  .tp-popular-thumb { width: 78px; height: 58px; border-radius: 6px; object-fit: cover; flex-shrink: 0; background: #f1f5f9; }
  .tp-popular-title { font-size: 13.5px; font-weight: 700; color: #0f172a; line-height: 1.3; margin-bottom: 4px; }
  .tp-popular-price { font-size: 13px; font-weight: 700; color: #b91c1c; }
  .tp-popular-price span { font-size: 11.5px; font-weight: 400; color: #64748b; }
  .tp-section { margin-bottom: 26px; }
  .tp-sec-heading { font-size: 22px; font-weight: 800; color: #0f172a; margin: 0 0 16px; padding-left: 12px; border-left: 4px solid #dc2626; }
  .tp-card { background: #fff; border-radius: 14px; padding: 22px; box-shadow: 0 2px 12px rgba(15,23,42,0.05); border: 1px solid #e2e8f0; margin-bottom: 16px; }

  /* Itinerary */
  .tp-day-card { background: #fff; border: 1px solid #e2e8f0; border-left: 4px solid #dc2626; border-radius: 12px; margin-bottom: 12px; overflow: hidden; }
  .tp-day-head { width: 100%; background: #fff; border: none; padding: 16px 20px; display: flex; justify-content: space-between; align-items: center; cursor: pointer; text-align: left; }
  .tp-day-pill { display: inline-block; border: 1.5px solid #dc2626; color: #dc2626; font-weight: 700; font-size: 12.5px; padding: 4px 12px; border-radius: 999px; margin-right: 12px; }
  .tp-day-title { font-size: 15.5px; font-weight: 700; color: #0f172a; }
  .tp-day-body { padding: 0 20px 18px; font-size: 14px; color: #475569; line-height: 1.7; border-top: 1px solid #f1f5f9; display: none; }
  .tp-day-card.open .tp-day-body { display: block; padding-top: 14px; }
  .tp-meal-tag { display: inline-flex; align-items: center; gap: 6px; margin-top: 12px; font-size: 13px; font-weight: 600; color: #166534; background: #f0fdf4; padding: 5px 12px; border-radius: 999px; }

  /* Inc/Exc */
  .tp-inc-exc-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
  .tp-list { list-style: none; padding: 0; margin: 0; }
  .tp-list li { display: flex; align-items: flex-start; gap: 8px; font-size: 14px; color: #334155; margin-bottom: 9px; line-height: 1.5; }

  /* Policy & FAQ Accordions */
  .tp-acc-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; margin-bottom: 12px; overflow: hidden; }
  .tp-acc-head { width: 100%; background: #fff; border: none; padding: 16px 20px; display: flex; justify-content: space-between; align-items: center; cursor: pointer; text-align: left; font-size: 15px; font-weight: 700; color: #0f172a; }
  .tp-acc-body { padding: 0 20px 18px; font-size: 14px; color: #475569; line-height: 1.7; border-top: 1px solid #f1f5f9; display: none; }
  .tp-acc-card.open .tp-acc-body { display: block; padding-top: 14px; }

  .tp-faq-list { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden; }
  .tp-faq-item { border-bottom: 1px solid #f1f5f9; }
  .tp-faq-item:last-child { border-bottom: none; }
  .tp-faq-q { width: 100%; background: #fff; border: none; padding: 15px 20px; display: flex; justify-content: space-between; align-items: center; cursor: pointer; text-align: left; font-size: 14.5px; font-weight: 700; color: #0f172a; }
  .tp-faq-a { padding: 0 20px 16px; font-size: 13.5px; color: #475569; line-height: 1.6; display: none; }
  .tp-faq-item.open .tp-faq-a { display: block; }

  @media (max-width: 991px) {
    .tp-top-grid, .tp-inc-exc-grid { grid-template-columns: 1fr; }
    .tp-gallery-box, .tp-gallery-img { min-height: 260px; }
  }
</style>

<div class="tp-page">
  <div class="container">

    <!-- Breadcrumb -->
    <div class="tp-breadcrumb">
      <a href="<?php echo site_url(); ?>"><i class="fa-solid fa-house"></i> Home</a>
      <span>&rsaquo;</span>
      <a href="<?php echo site_url('holidays'); ?>">Tour Packages</a>
      <span>&rsaquo;</span>
      <span class="current"><?php echo htmlspecialchars($pkg->title); ?></span>
    </div>

    <!-- Top Split Hero -->
    <div class="tp-top-grid">
      <div class="tp-gallery-box">
        <img src="<?php echo htmlspecialchars($imgSrc); ?>" alt="<?php echo htmlspecialchars($pkg->title); ?>" class="tp-gallery-img">
        <button type="button" class="tp-gallery-arrow prev" aria-label="Previous">&lsaquo;</button>
        <button type="button" class="tp-gallery-arrow next" aria-label="Next">&rsaquo;</button>
        <div class="tp-gallery-dots"><span class="active"></span></div>
        <div class="tp-gallery-counter">1 / 1</div>
      </div>

      <div class="tp-summary-card">
        <div>
          <h1 class="tp-summary-title"><?php echo htmlspecialchars($pkg->title); ?></h1>
          <div class="tp-duration-pill">
            <i class="fa-regular fa-clock" style="color:#dc2626;"></i>
            <span><?php echo htmlspecialchars($pkg->duration); ?></span>
          </div>

          <div class="tp-label-sm">DESTINATIONS</div>
          <div class="tp-dest-box">
            <i class="fa-solid fa-paper-plane"></i>
            <span><?php echo htmlspecialchars($pkg->route); ?></span>
          </div>

          <div class="tp-dep-label">UPCOMING DEPARTURE DATES</div>
          <div class="tp-dep-grid">
            <?php foreach ($departureDates as $depDate): ?>
            <div class="tp-dep-box">
              <div class="tp-dep-date">
                <i class="fa-regular fa-calendar"></i>
                <span><?php echo htmlspecialchars($depDate); ?></span>
              </div>
              <div class="tp-dep-per">Per Person</div>
              <div class="tp-dep-price"><?php echo htmlspecialchars($pkg->price); ?></div>
              <div class="tp-dep-tax"><?php echo htmlspecialchars($taxNote); ?></div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>

        <button type="button" class="tp-enquire-btn" onclick="document.getElementById('tpEnquiryModal').style.display='block'">
          <i class="fa-regular fa-envelope"></i> Enquire Now
        </button>
      </div>
    </div>

    <div class="tp-main-layout">
      <div class="tp-main-left">

    <!-- Tabs Navigation -->
    <div class="tp-tabs-bar">
      <button type="button" class="tp-tab-btn active" onclick="switchDetailTab('sec-itinerary', this)">Tour Itinerary</button>
      <button type="button" class="tp-tab-btn" onclick="switchDetailTab('sec-description', this)">Description</button>
      <button type="button" class="tp-tab-btn" onclick="switchDetailTab('sec-inclusions', this)">Inclusions &amp; Exclusions</button>
      <button type="button" class="tp-tab-btn" onclick="switchDetailTab('sec-policy', this)">Payment &amp; Policy</button>
    </div>

    <!-- 1. Tour Itinerary -->
    <div class="tp-section tp-tab-panel" id="sec-itinerary" style="display:block;">
      <h2 class="tp-sec-heading">Tour Itinerary</h2>
      <?php if (!empty($itineraryList)): ?>
        <?php foreach ($itineraryList as $idx => $day): ?>
          <div class="tp-day-card <?php echo $idx === 0 ? 'open' : ''; ?>">
            <button type="button" class="tp-day-head" onclick="this.parentElement.classList.toggle('open')">
              <span>
                <span class="tp-day-pill"><?php echo htmlspecialchars($day['day'] ?? ('Day ' . ($idx + 1))); ?></span>
                <span class="tp-day-title"><?php echo htmlspecialchars($day['title'] ?? ''); ?></span>
              </span>
              <i class="fa-solid fa-chevron-down" style="color:#dc2626; font-size:13px;"></i>
            </button>
            <div class="tp-day-body">
              <p style="margin:0;"><?php echo nl2br(htmlspecialchars($day['description'] ?? '')); ?></p>
              <?php $dayMeal = isset($day['meal']) ? trim((string)$day['meal']) : 'Breakfast & Sightseeing'; ?>
              <?php if ($dayMeal !== ''): ?>
                <div class="tp-meal-tag"><i class="fa-solid fa-utensils"></i> <?php echo htmlspecialchars($dayMeal); ?></div>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="tp-card">Itinerary details will be shared on enquiry.</div>
      <?php endif; ?>
    </div>

    <!-- 2. Description & Highlights -->
    <div class="tp-section tp-tab-panel" id="sec-description" style="display:block;">
      <h2 class="tp-sec-heading">Description</h2>
      <div class="tp-card">
        <?php if (!empty($pkg->overview)): ?>
          <p style="margin:0 0 16px; font-size:14.5px; color:#334155; line-height:1.7;">
            <?php echo nl2br(htmlspecialchars($pkg->overview)); ?>
          </p>
        <?php endif; ?>
        <?php if (!empty($highlightsList)): ?>
          <h4 style="font-size:15px; font-weight:700; color:#0f172a; margin:0 0 10px;">Tour Highlights</h4>
          <ul class="tp-list">
            <?php foreach ($highlightsList as $hl): ?>
              <li><i class="fa-solid fa-circle-check" style="color:#16a34a; margin-top:4px;"></i><span><?php echo htmlspecialchars($hl); ?></span></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </div>
    </div>

    <!-- 3. Inclusions & Exclusions -->
    <div class="tp-section tp-tab-panel" id="sec-inclusions" style="display:block;">
      <h2 class="tp-sec-heading">Inclusions &amp; Exclusions</h2>
      <div class="tp-card">
        <div class="tp-inc-exc-grid">
          <div>
            <h4 style="font-size:15.5px; font-weight:700; color:#166534; margin:0 0 12px;">
              <i class="fa-solid fa-check"></i> Inclusions
            </h4>
            <ul class="tp-list">
              <?php foreach ($inclusionsList as $inc): ?>
                <li><i class="fa-solid fa-check" style="color:#16a34a; margin-top:4px;"></i><span><?php echo htmlspecialchars($inc); ?></span></li>
              <?php endforeach; ?>
            </ul>
          </div>
          <div>
            <h4 style="font-size:15.5px; font-weight:700; color:#991b1b; margin:0 0 12px;">
              <i class="fa-solid fa-xmark"></i> Exclusions
            </h4>
            <ul class="tp-list">
              <?php foreach ($exclusionsList as $exc): ?>
                <li><i class="fa-solid fa-xmark" style="color:#dc2626; margin-top:4px;"></i><span><?php echo htmlspecialchars($exc); ?></span></li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>
      </div>
    </div>

    <!-- 4. Payment & Cancellation Policy -->
    <div class="tp-section tp-tab-panel" id="sec-policy" style="display:block;">
      <h2 class="tp-sec-heading">Payment &amp; Cancellation Policy</h2>

      <div class="tp-acc-card open">
        <button type="button" class="tp-acc-head" onclick="this.parentElement.classList.toggle('open')">
          <span><i class="fa-solid fa-indian-rupee-sign" style="color:#dc2626; margin-right:10px;"></i> Payment Policy</span>
          <i class="fa-solid fa-chevron-down" style="color:#dc2626; font-size:13px;"></i>
        </button>
        <div class="tp-acc-body">
          <?php echo nl2br(htmlspecialchars($paymentPolicyText)); ?>
        </div>
      </div>

      <div class="tp-acc-card">
        <button type="button" class="tp-acc-head" onclick="this.parentElement.classList.toggle('open')">
          <span><i class="fa-solid fa-circle-exclamation" style="color:#dc2626; margin-right:10px;"></i> Cancellation Policy</span>
          <i class="fa-solid fa-chevron-down" style="color:#dc2626; font-size:13px;"></i>
        </button>
        <div class="tp-acc-body">
          <?php echo nl2br(htmlspecialchars($cancellationPolicyText)); ?>
        </div>
      </div>
    </div>

    <!-- 5. Frequently Asked Questions -->
    <div class="tp-section" id="sec-faq">
      <div class="tp-acc-card open" style="margin-bottom:0;">
        <div class="tp-acc-head" style="cursor:default; border-bottom:1px solid #f1f5f9;">
          <span><i class="fa-regular fa-circle-question" style="color:#dc2626; margin-right:10px;"></i> Frequently Asked Questions</span>
        </div>
        <div class="tp-faq-list" style="border:none; border-radius:0;">
          <?php foreach ($faqsList as $idx => $faq): ?>
            <div class="tp-faq-item">
              <button type="button" class="tp-faq-q" onclick="this.parentElement.classList.toggle('open')">
                <span><?php echo ($idx + 1) . '. ' . htmlspecialchars($faq['q'] ?? ''); ?></span>
                <i class="fa-solid fa-chevron-down" style="color:#dc2626; font-size:12px;"></i>
              </button>
              <div class="tp-faq-a">
                <?php echo nl2br(htmlspecialchars($faq['a'] ?? '')); ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

      </div><!-- /.tp-main-left -->

      <aside class="tp-main-right">
        <!-- Enquire Now Sidebar Form -->
        <div class="tp-sidebar-enquire">
          <h3 class="tp-sidebar-enquire-title">Enquire Now</h3>
          <div class="tp-sidebar-form-box">
            <form action="<?php echo site_url('welcome/submit_holiday'); ?>" method="POST">
              <input type="hidden" name="package_title" value="<?php echo htmlspecialchars($pkg->title); ?>">
              <div class="tp-fgroup">
                <label class="tp-flabel">Full Name <span>*</span></label>
                <input type="text" name="name" required placeholder="Enter your full name" class="tp-finput">
              </div>
              <div class="tp-fgroup">
                <label class="tp-flabel">Email Address</label>
                <input type="email" name="email" placeholder="Enter your email address" class="tp-finput">
              </div>
              <div class="tp-fgroup">
                <label class="tp-flabel">Phone Number <span>*</span></label>
                <input type="tel" name="phone" required placeholder="Enter your phone number" class="tp-finput">
              </div>
              <div class="tp-fgroup">
                <label class="tp-flabel">Number of persons <span>*</span></label>
                <select name="persons" required class="tp-finput">
                  <option value="">Enter No Of Persons</option>
                  <option value="1">1 Person</option>
                  <option value="2">2 Persons</option>
                  <option value="3">3 Persons</option>
                  <option value="4">4 Persons</option>
                  <option value="5+">5+ Persons</option>
                </select>
              </div>
              <div class="tp-fgroup">
                <label class="tp-flabel">Select State <span>*</span></label>
                <select name="state" required class="tp-finput">
                  <option value="">Select Your State</option>
                  <option value="Tamil Nadu">Tamil Nadu</option>
                  <option value="Karnataka">Karnataka</option>
                  <option value="Kerala">Kerala</option>
                  <option value="Maharashtra">Maharashtra</option>
                  <option value="Delhi">Delhi</option>
                  <option value="Telangana">Telangana</option>
                  <option value="Andhra Pradesh">Andhra Pradesh</option>
                  <option value="Other">Other</option>
                </select>
              </div>
              <div class="tp-fgroup">
                <label class="tp-flabel">Month of travel <span>*</span></label>
                <select name="travel_month" required class="tp-finput">
                  <option value="">Select Month of Travel</option>
                  <option value="January">January</option>
                  <option value="February">February</option>
                  <option value="March">March</option>
                  <option value="April">April</option>
                  <option value="May">May</option>
                  <option value="June">June</option>
                  <option value="July">July</option>
                  <option value="August">August</option>
                  <option value="September">September</option>
                  <option value="October">October</option>
                  <option value="November">November</option>
                  <option value="December">December</option>
                </select>
              </div>
              <div class="tp-fgroup">
                <label class="tp-flabel">Interested Destination</label>
                <input type="text" name="destination" value="<?php echo htmlspecialchars($pkg->title); ?>" readonly class="tp-finput">
              </div>
              <div class="tp-fgroup">
                <label class="tp-flabel">Write Your Message</label>
                <textarea name="message" rows="3" placeholder="Write your enquiry" class="tp-finput"></textarea>
              </div>
              <label class="tp-fcheck">
                <input type="checkbox" required style="margin-top:2px;">
                <span>I agree to the <a href="<?php echo site_url('privacy-policy'); ?>" target="_blank">Privacy Policy</a> and <a href="<?php echo site_url('terms-and-conditions'); ?>" target="_blank">Terms &amp; Conditions</a>.</span>
              </label>
              <button type="submit" class="tp-fsubmit">Submit Now</button>
            </form>
          </div>
        </div>

        <!-- Popular Package -->
        <?php
          $popularList = [];
          if (!empty($related_packages)) {
              foreach ($related_packages as $rp) {
                  if ((int)$rp->id === (int)$pkg->id) continue;
                  $popularList[] = $rp;
                  if (count($popularList) >= 4) break;
              }
          }
        ?>
        <?php if (!empty($popularList)): ?>
        <div class="tp-popular-card">
          <div class="tp-popular-head">Popular Package</div>
          <div class="tp-popular-list">
            <?php foreach ($popularList as $rp): ?>
              <?php
                $rpImg = !empty($rp->image) ? (strpos($rp->image, 'http') === 0 ? $rp->image : base_url($rp->image)) : base_url('assets/images/placeholder.jpg');
              ?>
              <a href="<?php echo site_url('holidays/package/' . $rp->slug); ?>" class="tp-popular-item">
                <img src="<?php echo htmlspecialchars($rpImg); ?>" alt="<?php echo htmlspecialchars($rp->title); ?>" class="tp-popular-thumb">
                <div>
                  <div class="tp-popular-title"><?php echo htmlspecialchars($rp->title); ?></div>
                  <div class="tp-popular-price"><?php echo htmlspecialchars($rp->price); ?> <span>/Starting From</span></div>
                </div>
              </a>
            <?php endforeach; ?>
          </div>
        </div>
        <?php endif; ?>
      </aside>
    </div><!-- /.tp-main-layout -->

  </div>
</div>

<!-- Enquire Now Modal -->
<div id="tpEnquiryModal" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.6); z-index:9999; padding:30px 15px; overflow-y:auto;">
  <div style="max-width:460px; margin:40px auto; background:#fff; border-radius:14px; overflow:hidden; box-shadow:0 20px 50px rgba(0,0,0,0.25);">
    <div style="background:#0b1938; color:#fff; padding:16px 20px; display:flex; justify-content:space-between; align-items:center;">
      <h3 style="margin:0; font-size:16px; font-weight:700;">Enquire: <?php echo htmlspecialchars($pkg->title); ?></h3>
      <button type="button" onclick="document.getElementById('tpEnquiryModal').style.display='none'" style="background:none; border:none; color:#fff; font-size:22px; cursor:pointer;">&times;</button>
    </div>
    <form action="<?php echo site_url('welcome/submit_holiday'); ?>" method="POST" style="padding:20px;">
      <input type="hidden" name="message" value="Package Enquiry: <?php echo htmlspecialchars($pkg->title); ?>">
      <div style="margin-bottom:12px;">
        <label style="display:block; font-size:12px; font-weight:600; color:#475569; margin-bottom:4px;">Full Name *</label>
        <input type="text" name="name" required placeholder="Enter your name" style="width:100%; padding:10px 12px; border:1px solid #cbd5e1; border-radius:8px; font-size:13.5px;">
      </div>
      <div style="margin-bottom:12px;">
        <label style="display:block; font-size:12px; font-weight:600; color:#475569; margin-bottom:4px;">Phone Number *</label>
        <input type="tel" name="phone" required placeholder="+91 98765 43210" style="width:100%; padding:10px 12px; border:1px solid #cbd5e1; border-radius:8px; font-size:13.5px;">
      </div>
      <div style="margin-bottom:12px;">
        <label style="display:block; font-size:12px; font-weight:600; color:#475569; margin-bottom:4px;">Email Address *</label>
        <input type="email" name="email" required placeholder="you@example.com" style="width:100%; padding:10px 12px; border:1px solid #cbd5e1; border-radius:8px; font-size:13.5px;">
      </div>
      <div style="margin-bottom:16px;">
        <label style="display:block; font-size:12px; font-weight:600; color:#475569; margin-bottom:4px;">Preferred Travel Date</label>
        <input type="date" name="travel_date" style="width:100%; padding:10px 12px; border:1px solid #cbd5e1; border-radius:8px; font-size:13.5px;">
      </div>
      <button type="submit" class="tp-enquire-btn">Submit Enquiry</button>
    </form>
  </div>
</div>

<script>
function switchDetailTab(id, btn) {
  document.querySelectorAll('.tp-tab-btn').forEach(function(b) { b.classList.remove('active'); });
  if (btn) btn.classList.add('active');
  var el = document.getElementById(id);
  if (el) {
    el.scrollIntoView({ behavior: 'smooth', block: 'start' });
  }
}
</script>
