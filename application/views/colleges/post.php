<?php /* application/views/colleges/post.php — full form matching admin add_college */ ?>

<div style="background:linear-gradient(135deg,#0f172a,#1e3a5f);color:#fff;padding:32px 0;margin-bottom:0">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-2">
            <ol class="breadcrumb" style="background:none;padding:0">
                <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>" style="color:rgba(255,255,255,.5)">Home</a></li>
                <li class="breadcrumb-item"><a href="<?php echo base_url('colleges'); ?>" style="color:rgba(255,255,255,.5)">Colleges</a></li>
                <li class="breadcrumb-item active" style="color:rgba(255,255,255,.35)">Submit College</li>
            </ol>
        </nav>
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h1 style="font-size:1.5rem;font-weight:900;margin-bottom:4px"><i class="bi bi-plus-circle-fill me-2"></i>Submit College Information</h1>
                <p style="opacity:.55;margin:0;font-size:.85rem">Share college details. Our admin will review and verify your submission before it goes live.</p>
            </div>
            <a href="<?php echo base_url('colleges'); ?>" class="btn btn-sm" style="background:rgba(255,255,255,.1);color:#fff;border:1px solid rgba(255,255,255,.2)">
                <i class="bi bi-arrow-left me-1"></i> Browse Colleges
            </a>
        </div>
    </div>
</div>

<div style="background:#f1f5f9;min-height:100vh">
<div class="container" style="padding:32px 0 60px">
<form action="<?php echo base_url('colleges/submit_college'); ?>" method="post" enctype="multipart/form-data" id="postCollegeForm">
<div class="row g-4">

    <!-- ===== MAIN FORM ===== -->
    <div class="col-lg-8">

        <!-- 1. Basic Info -->
        <div class="pc-card">
            <div class="pc-card-hdr">
                <div class="pc-num">1</div>
                <div>
                    <h3 class="pc-sec-title">Basic Information</h3>
                    <p class="pc-sec-sub">Essential details for identification</p>
                </div>
            </div>
            <div class="pc-card-body">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="pc-label">College Name <span class="pc-req">*</span></label>
                        <input type="text" name="name" class="pc-input" placeholder="e.g. Indian Institute of Technology Bombay" required>
                        <div class="pc-hint">Enter the full official name of the college</div>
                    </div>
                    <div class="col-md-6">
                        <label class="pc-label">City <span class="pc-req">*</span></label>
                        <input type="text" name="city" class="pc-input" placeholder="e.g. Mumbai" required>
                    </div>
                    <div class="col-md-6">
                        <label class="pc-label">State <span class="pc-req">*</span></label>
                        <select name="state" class="pc-input" required>
                            <option value="">Select State</option>
                            <?php
                            $states = ['Andhra Pradesh','Arunachal Pradesh','Assam','Bihar','Chhattisgarh','Goa','Gujarat','Haryana','Himachal Pradesh','Jharkhand','Karnataka','Kerala','Madhya Pradesh','Maharashtra','Manipur','Meghalaya','Mizoram','Nagaland','Odisha','Punjab','Rajasthan','Sikkim','Tamil Nadu','Telangana','Tripura','Uttar Pradesh','Uttarakhand','West Bengal','Delhi','Chandigarh','Puducherry'];
                            foreach ($states as $s): ?>
                            <option><?= $s ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="pc-label">Category <span class="pc-req">*</span></label>
                        <select name="category" class="pc-input" required>
                            <option value="">Select Category</option>
                            <option value="engineering">Engineering</option>
                            <option value="medical">Medical</option>
                            <option value="management">Management / MBA</option>
                            <option value="arts">Arts &amp; Science</option>
                            <option value="law">Law</option>
                            <option value="pharmacy">Pharmacy</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="pc-label">College Type</label>
                        <select name="college_type" class="pc-input">
                            <option value="">Select Type</option>
                            <option value="government">Government / Public</option>
                            <option value="private">Private</option>
                            <option value="deemed">Deemed University</option>
                            <option value="autonomous">Autonomous</option>
                            <option value="central">Central University</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="pc-label">Official Website</label>
                        <div style="position:relative">
                            <i class="bi bi-globe2" style="position:absolute;left:13px;top:50%;transform:translateY(-50%);color:#94a3b8"></i>
                            <input type="url" name="website" class="pc-input" style="padding-left:36px" placeholder="https://www.college.ac.in">
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="pc-label">Short Description</label>
                        <textarea name="description" class="pc-input" rows="3" placeholder="Brief overview of the college, its history, and reputation..."></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="pc-label">Phone Number</label>
                        <input type="text" name="phone" class="pc-input" placeholder="e.g. +91-22-12345678">
                    </div>
                    <div class="col-md-6">
                        <label class="pc-label">Email Address</label>
                        <input type="email" name="email" class="pc-input" placeholder="info@college.ac.in">
                    </div>
                    <div class="col-12">
                        <label class="pc-label">Address</label>
                        <input type="text" name="address" class="pc-input" placeholder="Full address of the college">
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Academic Details -->
        <div class="pc-card">
            <div class="pc-card-hdr">
                <div class="pc-num">2</div>
                <div>
                    <h3 class="pc-sec-title">Academic Details</h3>
                    <p class="pc-sec-sub">Courses, branches and programmes offered</p>
                </div>
            </div>
            <div class="pc-card-body">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="pc-label">Branches / Programmes Available</label>
                        <textarea name="branches" class="pc-input" rows="3" placeholder="e.g. CSE, ECE, Mechanical, Civil, IT, AI &amp; ML (comma separated)"></textarea>
                        <div class="pc-hint">Separate each branch with a comma</div>
                    </div>
                    <div class="col-md-6">
                        <label class="pc-label">Total Intake (Seats)</label>
                        <input type="number" name="total_intake" class="pc-input" placeholder="e.g. 500">
                    </div>
                    <div class="col-md-6">
                        <label class="pc-label">Established Year</label>
                        <input type="number" name="established_year" class="pc-input" placeholder="e.g. 1958" min="1800" max="2025">
                    </div>
                    <div class="col-12">
                        <label class="pc-label">Affiliation</label>
                        <input type="text" name="affiliation" class="pc-input" placeholder="e.g. AICTE, University of Mumbai">
                    </div>
                    <div class="col-12">
                        <label class="pc-label">Accreditation / Recognition</label>
                        <div class="pc-check-group">
                            <?php foreach (['NAAC A++','NAAC A+','NBA','UGC Approved','AICTE Approved','MCI','ISO Certified'] as $acc): ?>
                            <label class="pc-chk-label">
                                <input type="checkbox" name="accreditation[]" value="<?= $acc ?>">
                                <?= $acc ?>
                            </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. Fees & Rankings -->
        <div class="pc-card">
            <div class="pc-card-hdr">
                <div class="pc-num">3</div>
                <div>
                    <h3 class="pc-sec-title">Fees &amp; Rankings</h3>
                    <p class="pc-sec-sub">Financial details and national/state rankings</p>
                </div>
            </div>
            <div class="pc-card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="pc-label">Annual Fees (₹)</label>
                        <div style="position:relative">
                            <span style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#94a3b8;font-weight:700">₹</span>
                            <input type="number" name="fees" class="pc-input" style="padding-left:28px" placeholder="e.g. 150000">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="pc-label">Overall Rating (0–5)</label>
                        <div style="display:flex;gap:10px;align-items:center">
                            <input type="number" step="0.1" min="0" max="5" name="rating" id="ratingInput" class="pc-input" placeholder="4.5" oninput="updateStars(this.value)">
                            <div id="starPreview" style="font-size:1.1rem;color:#f59e0b;letter-spacing:2px;white-space:nowrap">☆☆☆☆☆</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="pc-label">State Rank</label>
                        <input type="number" name="state_rank" class="pc-input" placeholder="e.g. 5">
                    </div>
                    <div class="col-md-4">
                        <label class="pc-label">National Rank</label>
                        <input type="number" name="national_rank" class="pc-input" placeholder="e.g. 25">
                    </div>
                    <div class="col-md-4">
                        <label class="pc-label">NIRF Rank</label>
                        <input type="number" name="nirf_rank" class="pc-input" placeholder="e.g. 10">
                    </div>
                </div>
            </div>
        </div>

        <!-- 4. Placements -->
        <div class="pc-card">
            <div class="pc-card-hdr">
                <div class="pc-num">4</div>
                <div>
                    <h3 class="pc-sec-title">Placement Details</h3>
                    <p class="pc-sec-sub">Placement statistics and top recruiters</p>
                </div>
            </div>
            <div class="pc-card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="pc-label">Avg Package (LPA)</label>
                        <input type="number" step="0.1" name="avg_package" class="pc-input" placeholder="e.g. 8.5">
                    </div>
                    <div class="col-md-4">
                        <label class="pc-label">Highest Package (LPA)</label>
                        <input type="number" step="0.1" name="highest_package" class="pc-input" placeholder="e.g. 45">
                    </div>
                    <div class="col-md-4">
                        <label class="pc-label">Placement % (2024)</label>
                        <input type="number" step="0.1" min="0" max="100" name="placement_pct" class="pc-input" placeholder="e.g. 92">
                    </div>
                    <div class="col-12">
                        <label class="pc-label">Placement Overview</label>
                        <textarea name="placement" id="placement_editor" class="pc-input" rows="4" placeholder="Describe placement stats, top companies, average packages..."></textarea>
                    </div>
                    <div class="col-12">
                        <label class="pc-label">Top Recruiters</label>
                        <input type="text" name="top_recruiters" class="pc-input" placeholder="e.g. Google, Microsoft, Amazon, Infosys, TCS">
                        <div class="pc-hint">Comma-separated list</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 5. Facilities -->
        <div class="pc-card">
            <div class="pc-card-hdr">
                <div class="pc-num">5</div>
                <div>
                    <h3 class="pc-sec-title">Facilities &amp; Amenities</h3>
                    <p class="pc-sec-sub">Available campus facilities</p>
                </div>
            </div>
            <div class="pc-card-body">
                <div class="pc-facilities-grid">
                    <?php
                    $facilities = [
                        'hostel'     => ['icon'=>'bi-house-door-fill', 'label'=>'Hostel'],
                        'library'    => ['icon'=>'bi-book-fill',        'label'=>'Library'],
                        'wifi'       => ['icon'=>'bi-wifi',             'label'=>'WiFi Campus'],
                        'sports'     => ['icon'=>'bi-trophy-fill',      'label'=>'Sports Ground'],
                        'gym'        => ['icon'=>'bi-person-arms-up',   'label'=>'Gymnasium'],
                        'canteen'    => ['icon'=>'bi-cup-hot-fill',     'label'=>'Canteen'],
                        'lab'        => ['icon'=>'bi-flask',            'label'=>'Computer Labs'],
                        'medical'    => ['icon'=>'bi-hospital-fill',    'label'=>'Medical Center'],
                        'transport'  => ['icon'=>'bi-bus-front-fill',   'label'=>'Transport'],
                        'auditorium' => ['icon'=>'bi-building',         'label'=>'Auditorium'],
                        'parking'    => ['icon'=>'bi-p-square-fill',    'label'=>'Parking'],
                        'bank'       => ['icon'=>'bi-bank2',            'label'=>'Bank / ATM'],
                    ];
                    foreach ($facilities as $key => $fac): ?>
                    <label class="pc-fac-chk">
                        <input type="checkbox" name="facilities[]" value="<?= $key ?>">
                        <div class="pc-fac-btn">
                            <i class="bi <?= $fac['icon'] ?>"></i>
                            <span><?= $fac['label'] ?></span>
                        </div>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

    </div><!-- /col-lg-8 -->

    <!-- ===== SIDEBAR ===== -->
    <div class="col-lg-4">

        <!-- Image Upload -->
        <div class="pc-card mb-4">
            <div class="pc-card-hdr2"><i class="bi bi-image-fill me-2"></i>College Image</div>
            <div class="pc-card-body">
                <div class="pc-upload-zone" id="uploadZone" onclick="document.getElementById('imgInput').click()">
                    <input type="file" id="imgInput" name="college_image" accept="image/*" style="display:none" onchange="previewImg(this)">
                    <div id="uploadPlaceholder">
                        <i class="bi bi-cloud-upload-fill" style="font-size:2rem;color:#94a3b8;display:block;margin-bottom:10px"></i>
                        <div style="font-size:.85rem;font-weight:700;color:#475569;margin-bottom:4px">Click to upload image</div>
                        <div style="font-size:.73rem;color:#94a3b8">JPG, PNG, WEBP — Max 2MB</div>
                    </div>
                    <img id="imgPreview" style="display:none;width:100%;border-radius:8px;max-height:200px;object-fit:cover" alt="Preview">
                </div>
            </div>
        </div>

        <!-- Notice -->
        <div class="pc-card mb-4" style="border-color:#fde68a;background:#fffbeb">
            <div class="pc-card-body">
                <div style="display:flex;gap:12px;align-items:flex-start">
                    <i class="bi bi-info-circle-fill" style="color:#d97706;font-size:1.2rem;flex-shrink:0;margin-top:2px"></i>
                    <div>
                        <div style="font-weight:800;color:#92400e;margin-bottom:5px;font-size:.88rem">Submission Review</div>
                        <p style="font-size:.78rem;color:#78350f;margin:0;line-height:1.6">
                            Your submission will be reviewed by our admin team. Once approved, it will appear in the college directory.
                            Providing accurate details speeds up the review process.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Checklist -->
        <div class="pc-card mb-4">
            <div class="pc-card-hdr2"><i class="bi bi-list-check me-2"></i>Completion Checklist</div>
            <div class="pc-card-body">
                <div id="formChecklist">
                    <?php
                    $items = ['name'=>'College name','city'=>'City','state'=>'State','category'=>'Category','fees'=>'Annual fees','branches'=>'Branches / programmes','placement'=>'Placement details','rating'=>'Rating'];
                    foreach ($items as $key => $label): ?>
                    <div class="pc-chk-item" id="chk-<?= $key ?>">
                        <i class="bi bi-circle me-2" style="color:#cbd5e1"></i><?= $label ?>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Submit -->
        <div class="d-grid gap-2">
            <button type="submit" class="pc-submit-btn">
                <i class="bi bi-send-fill me-2"></i>Submit for Review
            </button>
            <a href="<?php echo base_url('colleges'); ?>" class="btn btn-outline-secondary">
                <i class="bi bi-x-circle me-1"></i> Cancel
            </a>
        </div>

    </div><!-- /col-lg-4 -->

</div><!-- /row -->
</form>
</div><!-- /container -->
</div><!-- /bg -->

<style>
/* ── Post College Styles ── */
.pc-card { background:#fff; border-radius:14px; border:1.5px solid #e2e8f0; overflow:hidden; margin-bottom:20px; box-shadow:0 2px 6px rgba(0,0,0,.04) }
.pc-card-hdr { display:flex; gap:16px; align-items:flex-start; padding:16px 20px; border-bottom:1.5px solid #f1f5f9; background:#f8fafc }
.pc-num { width:34px; height:34px; background:linear-gradient(135deg,#1e3a5f,#2563eb); color:#fff; border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:900; font-size:.82rem; flex-shrink:0 }
.pc-sec-title { font-size:.93rem; font-weight:800; color:#1e293b; margin-bottom:2px }
.pc-sec-sub { font-size:.76rem; color:#94a3b8; margin:0 }
.pc-card-hdr2 { padding:12px 20px; background:#f8fafc; border-bottom:1.5px solid #f1f5f9; font-weight:700; font-size:.83rem; color:#334155; display:flex; align-items:center }
.pc-card-body { padding:20px }

.pc-label { font-size:.72rem; font-weight:800; text-transform:uppercase; letter-spacing:.4px; color:#475569; margin-bottom:6px; display:block }
.pc-req { color:#ef4444 }
.pc-input { width:100%; border:1.5px solid #e2e8f0; border-radius:8px; padding:10px 12px; font-size:.87rem; color:#1e293b; outline:none; transition:.2s; background:#fff; font-family:inherit; box-sizing:border-box }
.pc-input:focus { border-color:#3b82f6; box-shadow:0 0 0 3px rgba(59,130,246,.1) }
.pc-hint { font-size:.7rem; color:#94a3b8; margin-top:5px }

.pc-check-group { display:flex; flex-wrap:wrap; gap:8px }
.pc-chk-label { display:flex; align-items:center; gap:6px; font-size:.8rem; font-weight:600; color:#374151; cursor:pointer; background:#f8fafc; border:1.5px solid #e2e8f0; border-radius:8px; padding:6px 12px; transition:.2s; user-select:none }
.pc-chk-label:hover { border-color:#3b82f6; background:#eff6ff }
.pc-chk-label input { width:14px; height:14px; accent-color:#3b82f6 }

.pc-facilities-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:8px }
.pc-fac-chk { cursor:pointer }
.pc-fac-chk input { display:none }
.pc-fac-btn { border:1.5px solid #e2e8f0; border-radius:10px; padding:12px 8px; text-align:center; transition:.2s; font-size:.73rem; font-weight:700; color:#64748b; background:#fff; display:flex; flex-direction:column; align-items:center; gap:6px; user-select:none }
.pc-fac-btn i { font-size:1.1rem }
.pc-fac-chk input:checked + .pc-fac-btn { border-color:#3b82f6; background:#eff6ff; color:#2563eb }

.pc-upload-zone { border:2px dashed #cbd5e1; border-radius:12px; padding:28px 20px; text-align:center; cursor:pointer; transition:.2s; background:#f8fafc }
.pc-upload-zone:hover { border-color:#3b82f6; background:#f0f8ff }

.pc-chk-item { font-size:.8rem; color:#94a3b8; display:flex; align-items:center; padding:4px 0; transition:.2s }
.pc-chk-item.done { color:#16a34a; font-weight:700 }

.pc-submit-btn { background:linear-gradient(135deg,#1e3a5f,#2563eb); color:#fff; border:none; border-radius:12px; padding:15px; font-weight:800; font-size:.92rem; cursor:pointer; width:100%; transition:.2s; display:flex; align-items:center; justify-content:center }
.pc-submit-btn:hover { transform:translateY(-1px); box-shadow:0 8px 20px rgba(37,99,235,.3) }
</style>

<script>
if (typeof CKEDITOR !== 'undefined') {
    CKEDITOR.replace('placement_editor', { height: 160 });
}

function previewImg(input) {
    if (input.files && input.files[0]) {
        const r = new FileReader();
        r.onload = function(e) {
            document.getElementById('uploadPlaceholder').style.display = 'none';
            const img = document.getElementById('imgPreview');
            img.src = e.target.result;
            img.style.display = 'block';
        };
        r.readAsDataURL(input.files[0]);
    }
}

function updateStars(val) {
    const v = parseFloat(val);
    const el = document.getElementById('starPreview');
    if (isNaN(v) || val === '') { el.textContent = '☆☆☆☆☆'; return; }
    const full = Math.min(Math.floor(v), 5);
    el.textContent = '★'.repeat(full) + '☆'.repeat(5 - full);
}

// Live checklist
const chkFields = {
    'name':      'input[name="name"]',
    'city':      'input[name="city"]',
    'state':     'select[name="state"]',
    'category':  'select[name="category"]',
    'fees':      'input[name="fees"]',
    'branches':  'textarea[name="branches"]',
    'placement': 'textarea[name="placement"]',
    'rating':    'input[name="rating"]',
};

function updateChecklist() {
    Object.entries(chkFields).forEach(function([key, sel]) {
        const el   = document.querySelector(sel);
        const done = el && el.value.trim() !== '';
        const item = document.getElementById('chk-' + key);
        if (!item) return;
        const txt = item.textContent.trim().replace(/^[^ ]+ /, '');
        item.className = 'pc-chk-item' + (done ? ' done' : '');
        item.innerHTML = done
            ? '<i class="bi bi-check-circle-fill me-2" style="color:#16a34a"></i>' + txt
            : '<i class="bi bi-circle me-2" style="color:#cbd5e1"></i>' + txt;
    });
}

document.querySelectorAll('.pc-input').forEach(function(el) {
    el.addEventListener('input', updateChecklist);
    el.addEventListener('change', updateChecklist);
});
updateChecklist();
</script>