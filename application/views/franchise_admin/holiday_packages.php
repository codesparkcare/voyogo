<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="page-header" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:20px;">
    <div>
        <h2 style="margin:0; font-size:22px; font-weight:700; color:#0f172a;">Holiday Packages</h2>
        <p style="margin:4px 0 0; color:#64748b; font-size:13px;">Manage dynamic holiday cards & tour detail pages shown on <code>/holidays</code>.</p>
    </div>
    <div style="display:flex; gap:10px;">
        <a href="<?php echo site_url('holidays'); ?>" target="_blank" class="btn btn-secondary btn-sm" style="display:inline-flex; align-items:center; gap:6px;">
            <i class="fa-solid fa-arrow-up-right-from-square"></i> View Live Page
        </a>
        <button type="button" class="btn btn-primary btn-sm" onclick="openPkgModal()" style="display:inline-flex; align-items:center; gap:6px;">
            <i class="fa-solid fa-plus"></i> Add Holiday Package
        </button>
    </div>
</div>

<?php if ($this->session->flashdata('success')): ?>
    <div style="background:#ecfdf5; border:1px solid #a7f3d0; color:#065f46; padding:12px 16px; border-radius:8px; margin-bottom:16px; font-size:14px;">
        <?php echo htmlspecialchars($this->session->flashdata('success')); ?>
    </div>
<?php endif; ?>
<?php if ($this->session->flashdata('error')): ?>
    <div style="background:#fef2f2; border:1px solid #fecaca; color:#991b1b; padding:12px 16px; border-radius:8px; margin-bottom:16px; font-size:14px;">
        <?php echo htmlspecialchars($this->session->flashdata('error')); ?>
    </div>
<?php endif; ?>

<div class="card" style="background:#fff; border-radius:12px; box-shadow:0 2px 10px rgba(15,23,42,0.06); overflow:hidden;">
    <div style="overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse; font-size:13.5px;">
            <thead>
                <tr style="background:#f8fafc; border-bottom:1px solid #e2e8f0; text-align:left; color:#475569;">
                    <th style="padding:12px 14px;">Order</th>
                    <th style="padding:12px 14px;">Image</th>
                    <th style="padding:12px 14px;">Package Title</th>
                    <th style="padding:12px 14px;">Duration</th>
                    <th style="padding:12px 14px;">Route</th>
                    <th style="padding:12px 14px;">Price</th>
                    <th style="padding:12px 14px;">Category</th>
                    <th style="padding:12px 14px;">Status</th>
                    <th style="padding:12px 14px; text-align:right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($packages)): ?>
                    <tr>
                        <td colspan="9" style="padding:30px; text-align:center; color:#64748b;">No holiday packages found. Click "Add Holiday Package" to create one.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($packages as $pkg): ?>
                        <?php
                            $imgSrc = (strpos($pkg->image, 'http://') === 0 || strpos($pkg->image, 'https://') === 0)
                                ? $pkg->image
                                : base_url($pkg->image);
                        ?>
                        <tr style="border-bottom:1px solid #f1f5f9;">
                            <td style="padding:12px 14px; font-weight:600; color:#64748b;"><?php echo (int)$pkg->sort_order; ?></td>
                            <td style="padding:12px 14px;">
                                <img src="<?php echo htmlspecialchars($imgSrc); ?>" alt="" style="width:64px; height:42px; object-fit:cover; border-radius:6px; border:1px solid #e2e8f0;">
                            </td>
                            <td style="padding:12px 14px;">
                                <div style="font-weight:700; color:#0f172a;"><?php echo htmlspecialchars($pkg->title); ?></div>
                                <div style="font-size:11.5px; color:#64748b;">/holidays/package/<?php echo htmlspecialchars($pkg->slug); ?></div>
                            </td>
                            <td style="padding:12px 14px;"><?php echo htmlspecialchars($pkg->duration); ?></td>
                            <td style="padding:12px 14px; color:#475569;"><?php echo htmlspecialchars($pkg->route); ?></td>
                            <td style="padding:12px 14px; font-weight:700; color:#16a34a;"><?php echo htmlspecialchars($pkg->price); ?></td>
                            <td style="padding:12px 14px;">
                                <span style="background:#eff6ff; color:#1d4ed8; padding:3px 9px; border-radius:999px; font-size:11.5px; font-weight:600;">
                                    <?php echo htmlspecialchars($pkg->category); ?>
                                </span>
                            </td>
                            <td style="padding:12px 14px;">
                                <a href="<?php echo site_url('franchise-admin/holiday-package-toggle/' . $pkg->id); ?>" style="text-decoration:none;">
                                    <?php if ($pkg->status): ?>
                                        <span style="background:#dcfce7; color:#166534; padding:3px 10px; border-radius:999px; font-size:11.5px; font-weight:600;">Active</span>
                                    <?php else: ?>
                                        <span style="background:#f1f5f9; color:#64748b; padding:3px 10px; border-radius:999px; font-size:11.5px; font-weight:600;">Inactive</span>
                                    <?php endif; ?>
                                </a>
                            </td>
                            <td style="padding:12px 14px; text-align:right; white-space:nowrap;">
                                <a href="<?php echo site_url('holidays/package/' . $pkg->slug); ?>" target="_blank" class="btn btn-secondary btn-sm" title="Preview" style="padding:5px 9px; font-size:12px;">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                <button type="button" class="btn btn-primary btn-sm" onclick='editPkg(<?php echo json_encode($pkg); ?>)' title="Edit" style="padding:5px 9px; font-size:12px;">
                                    <i class="fa-solid fa-pen"></i>
                                </button>
                                <a href="<?php echo site_url('franchise-admin/holiday-package-delete/' . $pkg->id); ?>" onclick="return confirm('Delete this holiday package?');" class="btn btn-danger btn-sm" title="Delete" style="padding:5px 9px; font-size:12px; background:#ef4444; color:#fff; border:none;">
                                    <i class="fa-solid fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add/Edit Modal -->
<div id="pkgModal" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.55); z-index:9999; overflow-y:auto; padding:30px 15px;">
    <div style="max-width:860px; margin:0 auto; background:#fff; border-radius:14px; box-shadow:0 20px 50px rgba(0,0,0,0.25); overflow:hidden;">
        <div style="display:flex; justify-content:space-between; align-items:center; padding:16px 22px; background:#0b1938; color:#fff;">
            <h3 id="pkgModalTitle" style="margin:0; font-size:17px; font-weight:700;">Add Holiday Package</h3>
            <button type="button" onclick="closePkgModal()" style="background:none; border:none; color:#fff; font-size:22px; cursor:pointer; line-height:1;">&times;</button>
        </div>

        <form action="<?php echo site_url('franchise-admin/holiday-package-save'); ?>" method="POST" enctype="multipart/form-data" style="padding:22px;">
            <input type="hidden" name="id" id="pkg_id" value="">
            <input type="hidden" name="existing_image" id="pkg_existing_image" value="">

            <div style="display:flex; gap:8px; border-bottom:2px solid #e2e8f0; margin-bottom:18px;">
                <button type="button" id="btnTabCard" onclick="switchPkgTab('card')" style="padding:10px 18px; border:none; background:none; font-size:13.5px; font-weight:700; color:#0b1938; border-bottom:3px solid #0b1938; cursor:pointer; margin-bottom:-2px;">
                    1. Card Details
                </button>
                <button type="button" id="btnTabPage" onclick="switchPkgTab('page')" style="padding:10px 18px; border:none; background:none; font-size:13.5px; font-weight:700; color:#64748b; border-bottom:3px solid transparent; cursor:pointer; margin-bottom:-2px;">
                    2. Page Content
                </button>
            </div>

            <div id="tabCardDetails">

            <div style="display:grid; grid-template-columns:repeat(2, 1fr); gap:14px;">
                <div>
                    <label style="display:block; font-size:12.5px; font-weight:600; color:#334155; margin-bottom:5px;">Package Title *</label>
                    <input type="text" name="title" id="pkg_title" required placeholder="e.g. Bali Tropical Escape" style="width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:8px; font-size:13.5px;">
                </div>
                <div>
                    <label style="display:block; font-size:12.5px; font-weight:600; color:#334155; margin-bottom:5px;">Duration *</label>
                    <input type="text" name="duration" id="pkg_duration" required placeholder="e.g. 5D & 4N" style="width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:8px; font-size:13.5px;">
                </div>
                <div>
                    <label style="display:block; font-size:12.5px; font-weight:600; color:#334155; margin-bottom:5px;">Route *</label>
                    <input type="text" name="route" id="pkg_route" required placeholder="e.g. Kuta (3) → Ubud (2)" style="width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:8px; font-size:13.5px;">
                </div>
                <div>
                    <label style="display:block; font-size:12.5px; font-weight:600; color:#334155; margin-bottom:5px;">Starting Price *</label>
                    <input type="text" name="price" id="pkg_price" required placeholder="e.g. ₹74,000/-" style="width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:8px; font-size:13.5px;">
                </div>
                <div>
                    <label style="display:block; font-size:12.5px; font-weight:600; color:#334155; margin-bottom:5px;">Category</label>
                    <select name="category" id="pkg_category" style="width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:8px; font-size:13.5px;">
                        <option value="International">International</option>
                        <option value="Domestic">Domestic</option>
                    </select>
                </div>
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
                    <div>
                        <label style="display:block; font-size:12.5px; font-weight:600; color:#334155; margin-bottom:5px;">Sort Order</label>
                        <input type="number" name="sort_order" id="pkg_sort_order" value="0" style="width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:8px; font-size:13.5px;">
                    </div>
                    <div>
                        <label style="display:block; font-size:12.5px; font-weight:600; color:#334155; margin-bottom:5px;">Status</label>
                        <select name="status" id="pkg_status" style="width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:8px; font-size:13.5px;">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label style="display:block; font-size:12.5px; font-weight:600; color:#334155; margin-bottom:5px;">Upload Card/Banner Image</label>
                    <input type="file" name="image_file" accept="image/*" style="width:100%; padding:7px; border:1px solid #cbd5e1; border-radius:8px; font-size:13px;">
                </div>
                <div>
                    <label style="display:block; font-size:12.5px; font-weight:600; color:#334155; margin-bottom:5px;">Or Image Path / URL</label>
                    <input type="text" name="image_url" id="pkg_image_url" placeholder="assets/images/voyogo bali.png" style="width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:8px; font-size:13.5px;">
                </div>
            </div>
            </div>
            <!-- END #tabCardDetails -->

            <div id="tabPageContent" style="display:none;">
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-top:4px;">
                <div>
                    <label style="display:block; font-size:12.5px; font-weight:600; color:#334155; margin-bottom:5px;">Upcoming Departure Date</label>
                    <input type="text" name="departure_date" id="pkg_departure_date" placeholder="e.g. 11 May 2027" style="width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:8px; font-size:13.5px;">
                </div>
                <div>
                    <label style="display:block; font-size:12.5px; font-weight:600; color:#334155; margin-bottom:5px;">Tax Note</label>
                    <input type="text" name="tax_note" id="pkg_tax_note" placeholder="e.g. Includes GST 5% & TCS 2%" style="width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:8px; font-size:13.5px;">
                </div>
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-top:12px;">
                <div>
                    <label style="display:block; font-size:12.5px; font-weight:600; color:#334155; margin-bottom:5px;">Upcoming Departure Date 2 <span style="font-weight:400; color:#94a3b8;">(Optional)</span></label>
                    <input type="text" name="departure_date_2" id="pkg_departure_date_2" placeholder="e.g. 25 May 2027" style="width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:8px; font-size:13.5px;">
                </div>
                <div>
                    <label style="display:block; font-size:12.5px; font-weight:600; color:#334155; margin-bottom:5px;">Upcoming Departure Date 3 <span style="font-weight:400; color:#94a3b8;">(Optional)</span></label>
                    <input type="text" name="departure_date_3" id="pkg_departure_date_3" placeholder="e.g. 10 June 2027" style="width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:8px; font-size:13.5px;">
                </div>
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-top:14px;">
                <div>
                    <label style="display:block; font-size:12.5px; font-weight:600; color:#334155; margin-bottom:5px;">Payment Policy</label>
                    <textarea name="payment_policy" id="pkg_payment_policy" rows="3" placeholder="Booking Advance & Balance Payment terms..." style="width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:8px; font-size:13px;"></textarea>
                </div>
                <div>
                    <label style="display:block; font-size:12.5px; font-weight:600; color:#334155; margin-bottom:5px;">Cancellation Policy</label>
                    <textarea name="cancellation_policy" id="pkg_cancellation_policy" rows="3" placeholder="Cancellation charges & timeline..." style="width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:8px; font-size:13px;"></textarea>
                </div>
            </div>

            <div style="margin-top:14px;">
                <label style="display:block; font-size:12.5px; font-weight:600; color:#334155; margin-bottom:5px;">FAQs (one per line: Question | Answer)</label>
                <textarea name="faqs_text" id="pkg_faqs_text" rows="3" placeholder="What destinations are covered? | Kuta and Ubud.&#10;How do I book? | Click Enquire Now." style="width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:8px; font-size:13px;"></textarea>
            </div>

            <div style="margin-top:14px;">
                <label style="display:block; font-size:12.5px; font-weight:600; color:#334155; margin-bottom:5px;">Tour Overview</label>
                <textarea name="overview" id="pkg_overview" rows="3" placeholder="Brief overview of the tour..." style="width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:8px; font-size:13.5px;"></textarea>

            <div style="display:grid; grid-template-columns:repeat(3, 1fr); gap:12px; margin-top:14px;">
                <div>
                    <label style="display:block; font-size:12.5px; font-weight:600; color:#334155; margin-bottom:5px;">Highlights (one per line)</label>
                    <textarea name="highlights" id="pkg_highlights" rows="4" placeholder="Uluwatu Temple&#10;Nusa Penida Tour" style="width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:8px; font-size:13px;"></textarea>
                <div>
                    <label style="display:block; font-size:12.5px; font-weight:600; color:#334155; margin-bottom:5px;">Inclusions (one per line)</label>
                    <textarea name="inclusions" id="pkg_inclusions" rows="4" placeholder="4-star hotel stay&#10;Daily breakfast" style="width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:8px; font-size:13px;"></textarea>
                <div>
                    <label style="display:block; font-size:12.5px; font-weight:600; color:#334155; margin-bottom:5px;">Exclusions (one per line)</label>
                    <textarea name="exclusions" id="pkg_exclusions" rows="4" placeholder="Airfare&#10;Visa fees" style="width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:8px; font-size:13px;"></textarea>

            <div style="margin-top:16px; border-top:1px solid #e2e8f0; padding-top:14px;">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
                    <label style="font-size:13.5px; font-weight:700; color:#0f172a; margin:0;">Day-by-Day Itinerary</label>
                    <button type="button" onclick="addItineraryRow()" class="btn btn-secondary btn-sm" style="font-size:12px; padding:5px 10px;">+ Add Day</button>
                </div>
                <div id="itineraryRows" style="display:flex; flex-direction:column; gap:8px;"></div>
            </div>
            </div>
            <!-- END #tabPageContent -->

            <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:20px; border-top:1px solid #e2e8f0; padding-top:16px;">
                <button type="button" onclick="closePkgModal()" class="btn btn-secondary btn-sm">Cancel</button>
                <button type="submit" class="btn btn-primary btn-sm">Save Package</button>
        </form>
    </div>
</div>

<script>
function switchPkgTab(tab) {
    var cardDiv = document.getElementById('tabCardDetails');
    var pageDiv = document.getElementById('tabPageContent');
    var btnCard = document.getElementById('btnTabCard');
    var btnPage = document.getElementById('btnTabPage');
    if (tab === 'page') {
        cardDiv.style.display = 'none';
        pageDiv.style.display = 'block';
        btnPage.style.color = '#0b1938';
        btnPage.style.borderBottomColor = '#0b1938';
        btnCard.style.color = '#64748b';
        btnCard.style.borderBottomColor = 'transparent';
    } else {
        cardDiv.style.display = 'block';
        pageDiv.style.display = 'none';
        btnCard.style.color = '#0b1938';
        btnCard.style.borderBottomColor = '#0b1938';
        btnPage.style.color = '#64748b';
        btnPage.style.borderBottomColor = 'transparent';
    }
}

function openPkgModal() {
    switchPkgTab('card');
    document.getElementById('pkgModalTitle').textContent = 'Add Holiday Package';
    document.getElementById('pkg_id').value = '';
    document.getElementById('pkg_existing_image').value = '';
    document.getElementById('pkg_title').value = '';
    document.getElementById('pkg_duration').value = '';
    document.getElementById('pkg_route').value = '';
    document.getElementById('pkg_price').value = '';
    document.getElementById('pkg_category').value = 'International';
    document.getElementById('pkg_sort_order').value = '0';
    document.getElementById('pkg_status').value = '1';
    document.getElementById('pkg_image_url').value = '';
    document.getElementById('pkg_overview').value = '';
    document.getElementById('pkg_highlights').value = '';
    document.getElementById('pkg_inclusions').value = '';
    document.getElementById('pkg_exclusions').value = '';
    document.getElementById('pkg_departure_date').value = '15 May 2026';
    document.getElementById('pkg_departure_date_2').value = '';
    document.getElementById('pkg_departure_date_3').value = '';
    document.getElementById('pkg_tax_note').value = 'Includes GST 5% & TCS 2%';
    document.getElementById('pkg_payment_policy').value = '';
    document.getElementById('pkg_cancellation_policy').value = '';
    document.getElementById('pkg_faqs_text').value = '';
    document.getElementById('itineraryRows').innerHTML = '';
    addItineraryRow('Day 1', '', '');
    document.getElementById('pkgModal').style.display = 'block';
}

function editPkg(pkg) {
    switchPkgTab('card');
    document.getElementById('pkgModalTitle').textContent = 'Edit Holiday Package';
    document.getElementById('pkg_id').value = pkg.id || '';
    document.getElementById('pkg_existing_image').value = pkg.image || '';
    document.getElementById('pkg_title').value = pkg.title || '';
    document.getElementById('pkg_duration').value = pkg.duration || '';
    document.getElementById('pkg_route').value = pkg.route || '';
    document.getElementById('pkg_price').value = pkg.price || '';
    document.getElementById('pkg_category').value = pkg.category || 'International';
    document.getElementById('pkg_sort_order').value = pkg.sort_order || '0';
    document.getElementById('pkg_status').value = pkg.status !== undefined ? pkg.status : '1';
    document.getElementById('pkg_image_url').value = pkg.image || '';
    document.getElementById('pkg_overview').value = pkg.overview || '';
    document.getElementById('pkg_highlights').value = pkg.highlights || '';
    document.getElementById('pkg_inclusions').value = pkg.inclusions || '';
    document.getElementById('pkg_exclusions').value = pkg.exclusions || '';
    document.getElementById('pkg_departure_date').value = pkg.departure_date || '15 May 2026';
    document.getElementById('pkg_departure_date_2').value = pkg.departure_date_2 || '';
    document.getElementById('pkg_departure_date_3').value = pkg.departure_date_3 || '';
    document.getElementById('pkg_tax_note').value = pkg.tax_note || 'Includes GST 5% & TCS 2%';
    document.getElementById('pkg_payment_policy').value = pkg.payment_policy || '';
    document.getElementById('pkg_cancellation_policy').value = pkg.cancellation_policy || '';
    var faqLines = [];
    try {
        var fArr = pkg.faqs ? JSON.parse(pkg.faqs) : [];
        if (Array.isArray(fArr)) {
            fArr.forEach(function(f) { faqLines.push((f.q || '') + ' | ' + (f.a || '')); });
        }
    } catch (e) {}
    document.getElementById('pkg_faqs_text').value = faqLines.join('\n');

    var container = document.getElementById('itineraryRows');
    container.innerHTML = '';
    var days = [];
    try {
        days = pkg.itinerary ? JSON.parse(pkg.itinerary) : [];
    } catch (e) {
        days = [];
    }
    if (days.length > 0) {
        days.forEach(function(d) {
            addItineraryRow(d.day || '', d.title || '', d.description || '', d.meal !== undefined ? d.meal : 'Breakfast & Sightseeing');
        });
    } else {
        addItineraryRow('Day 1', '', '', 'Breakfast & Sightseeing');
    }
    document.getElementById('pkgModal').style.display = 'block';
}

function closePkgModal() {
    document.getElementById('pkgModal').style.display = 'none';
}

function addItineraryRow(dayVal, titleVal, descVal, mealVal) {
    var container = document.getElementById('itineraryRows');
    var idx = container.children.length + 1;
    var row = document.createElement('div');
    row.style.cssText = 'display:flex; flex-direction:column; gap:8px; background:#f8fafc; padding:10px; border-radius:8px; border:1px solid #e2e8f0;';
    var mealText = (mealVal !== undefined && mealVal !== null) ? mealVal : 'Breakfast & Sightseeing';
    row.innerHTML =
        '<div style="display:grid; grid-template-columns:100px 1fr 1fr 34px; gap:8px; align-items:center;">' +
            '<input type="text" name="day_label[]" value="' + escapeAttr(dayVal || ('Day ' + idx)) + '" placeholder="Day ' + idx + '" style="padding:7px 9px; border:1px solid #cbd5e1; border-radius:6px; font-size:12.5px;">' +
            '<input type="text" name="day_title[]" value="' + escapeAttr(titleVal || '') + '" placeholder="Day title" style="padding:7px 9px; border:1px solid #cbd5e1; border-radius:6px; font-size:12.5px;">' +
            '<input type="text" name="day_meal[]" value="' + escapeAttr(mealText) + '" placeholder="e.g. Breakfast & Sightseeing" style="padding:7px 9px; border:1px solid #cbd5e1; border-radius:6px; font-size:12.5px;">' +
            '<button type="button" onclick="this.closest(\'div\').parentElement.remove()" style="background:#fee2e2; color:#dc2626; border:none; border-radius:6px; height:32px; cursor:pointer; font-weight:700;">&times;</button>' +
        '</div>' +
        '<textarea name="day_desc[]" rows="3" placeholder="Day description (press Enter for new paragraphs)" style="width:100%; padding:8px 10px; border:1px solid #cbd5e1; border-radius:6px; font-size:12.5px; resize:vertical; box-sizing:border-box;"></textarea>';
    row.querySelector('textarea').value = descVal || '';
    container.appendChild(row);
}

function escapeAttr(str) {
    return String(str).replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
}
</script>


