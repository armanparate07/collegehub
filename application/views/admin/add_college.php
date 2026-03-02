<div class="admin-add-page">
<!-- Page Header -->
<div style="background:linear-gradient(135deg,#1a1a2e,#0f3460);color:#fff;padding:28px 0;margin-bottom:0">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-2">
            <ol class="breadcrumb" style="background:none;padding:0">
                <li class="breadcrumb-item"><a href="<?php echo base_url('admin/dashboard'); ?>" style="color:rgba(255,255,255,.5)">Dashboard</a></li>
                <li class="breadcrumb-item active" style="color:rgba(255,255,255,.35)">Add College</li>
            </ol>
        </nav>
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h1 style="font-size:1.5rem;font-weight:900;margin-bottom:4px"><i class="bi bi-plus-circle-fill me-2"></i>Add New College</h1>
                <p style="opacity:.55;margin:0;font-size:.85rem">Fill in all details to publish a verified college listing</p>
            </div>
            <a href="<?php echo base_url('admin/dashboard'); ?>" class="btn btn-sm" style="background:rgba(255,255,255,.1);color:#fff;border:1px solid rgba(255,255,255,.2)">
                <i class="bi bi-arrow-left me-1"></i> Back to Dashboard
            </a>
        </div>
    </div>
</div>

<div class="container" style="padding:32px 0 60px">
<form action="<?php echo base_url('admin/insert-college'); ?>" method="post" enctype="multipart/form-data" id="addCollegeForm">
<div class="row g-4">

    <!-- ===== MAIN FORM (left col) ===== -->
    <div class="col-lg-8">

        <!-- SECTION 1: Basic Info -->
        <div class="admin-section-card">
            <div class="admin-sec-hdr">
                <div class="admin-sec-num">1</div>
                <div>
                    <h3 class="admin-sec-title">Basic Information</h3>
                    <p class="admin-sec-sub">Essential college details for identification</p>
                </div>
            </div>
            <div class="admin-sec-body">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="admin-label">College Name <span class="req">*</span></label>
                        <input type="text" name="name" class="admin-input" placeholder="e.g. Indian Institute of Technology Bombay" required>
                        <div class="admin-hint">Enter the full official name of the college</div>
                    </div>
                    <div class="col-md-6">
                        <label class="admin-label">City <span class="req">*</span></label>
                        <input type="text" name="city" class="admin-input" placeholder="e.g. Mumbai" required>
                    </div>
                    <div class="col-md-6">
                        <label class="admin-label">State <span class="req">*</span></label>
                        <select name="state" class="admin-input" required>
                            <option value="">Select State</option>
                            <option>Andhra Pradesh</option><option>Arunachal Pradesh</option><option>Assam</option>
                            <option>Bihar</option><option>Chhattisgarh</option><option>Goa</option><option>Gujarat</option>
                            <option>Haryana</option><option>Himachal Pradesh</option><option>Jharkhand</option>
                            <option>Karnataka</option><option>Kerala</option><option>Madhya Pradesh</option>
                            <option>Maharashtra</option><option>Manipur</option><option>Meghalaya</option>
                            <option>Mizoram</option><option>Nagaland</option><option>Odisha</option><option>Punjab</option>
                            <option>Rajasthan</option><option>Sikkim</option><option>Tamil Nadu</option>
                            <option>Telangana</option><option>Tripura</option><option>Uttar Pradesh</option>
                            <option>Uttarakhand</option><option>West Bengal</option>
                            <option>Delhi</option><option>Chandigarh</option><option>Puducherry</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="admin-label">Category <span class="req">*</span></label>
                        <select name="category" class="admin-input" required>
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
                        <label class="admin-label">College Type</label>
                        <select name="college_type" class="admin-input">
                            <option value="">Select Type</option>
                            <option value="government">Government / Public</option>
                            <option value="private">Private</option>
                            <option value="deemed">Deemed University</option>
                            <option value="autonomous">Autonomous</option>
                            <option value="central">Central University</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="admin-label">Official Website</label>
                        <div style="position:relative">
                            <i class="bi bi-globe2" style="position:absolute;left:13px;top:50%;transform:translateY(-50%);color:#94a3b8"></i>
                            <input type="url" name="website" class="admin-input" style="padding-left:36px" placeholder="https://www.college.ac.in">
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="admin-label">Short Description</label>
                        <textarea name="description" class="admin-input" rows="3" placeholder="Brief overview of the college, its history, and reputation..."></textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- SECTION 2: Academic Details -->
        <div class="admin-section-card">
            <div class="admin-sec-hdr">
                <div class="admin-sec-num">2</div>
                <div>
                    <h3 class="admin-sec-title">Academic Details</h3>
                    <p class="admin-sec-sub">Courses, branches and programmes offered</p>
                </div>
            </div>
            <div class="admin-sec-body">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="admin-label">Branches / Programmes</label>
                        <textarea name="branches" class="admin-input" rows="3" placeholder="e.g. CSE, ECE, Mechanical, Civil, IT, AI &amp; ML (comma separated)"></textarea>
                        <div class="admin-hint">Separate each branch with a comma</div>
                    </div>
                    <div class="col-md-6">
                        <label class="admin-label">Total Intake (Seats)</label>
                        <input type="number" name="total_intake" class="admin-input" placeholder="e.g. 500">
                    </div>
                    <div class="col-md-6">
                        <label class="admin-label">Established Year</label>
                        <input type="number" name="established_year" class="admin-input" placeholder="e.g. 1958" min="1800" max="2025">
                    </div>
                    <div class="col-12">
                        <label class="admin-label">Accreditation / Recognition</label>
                        <div class="checkbox-group">
                            <?php foreach (['NAAC A++','NAAC A+','NBA','UGC Approved','AICTE Approved','MCI','ISO Certified'] as $acc): ?>
                            <label class="chk-label">
                                <input type="checkbox" name="accreditation[]" value="<?php echo $acc; ?>">
                                <?php echo $acc; ?>
                            </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- SECTION 3: Fees & Rankings -->
        <div class="admin-section-card">
            <div class="admin-sec-hdr">
                <div class="admin-sec-num">3</div>
                <div>
                    <h3 class="admin-sec-title">Fees &amp; Rankings</h3>
                    <p class="admin-sec-sub">Financial details and national/state rankings</p>
                </div>
            </div>
            <div class="admin-sec-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="admin-label">Annual Fees (₹)</label>
                        <div style="position:relative">
                            <span style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#94a3b8;font-weight:700">₹</span>
                            <input type="number" name="fees" class="admin-input" style="padding-left:28px" placeholder="e.g. 150000">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="admin-label">Overall Rating (0–5)</label>
                        <div style="display:flex;gap:10px;align-items:center">
                            <input type="number" step="0.1" min="0" max="5" name="rating" id="ratingInput" class="admin-input" placeholder="4.5" oninput="updateStars(this.value)">
                            <div id="starPreview" style="font-size:1.1rem;color:#f59e0b;letter-spacing:2px;white-space:nowrap">☆☆☆☆☆</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="admin-label">State Rank</label>
                        <input type="number" name="state_rank" class="admin-input" placeholder="e.g. 5">
                    </div>
                    <div class="col-md-4">
                        <label class="admin-label">National Rank</label>
                        <input type="number" name="national_rank" class="admin-input" placeholder="e.g. 25">
                    </div>
                    <div class="col-md-4">
                        <label class="admin-label">NIRF Rank</label>
                        <input type="number" name="nirf_rank" class="admin-input" placeholder="e.g. 10">
                    </div>
                </div>
            </div>
        </div>

        <!-- SECTION 4: Placements -->
        <div class="admin-section-card">
            <div class="admin-sec-hdr">
                <div class="admin-sec-num">4</div>
                <div>
                    <h3 class="admin-sec-title">Placement Details</h3>
                    <p class="admin-sec-sub">Placement statistics and top recruiters</p>
                </div>
            </div>
            <div class="admin-sec-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="admin-label">Avg Package (LPA)</label>
                        <input type="number" step="0.1" name="avg_package" class="admin-input" placeholder="e.g. 8.5">
                    </div>
                    <div class="col-md-4">
                        <label class="admin-label">Highest Package (LPA)</label>
                        <input type="number" step="0.1" name="highest_package" class="admin-input" placeholder="e.g. 45">
                    </div>
                    <div class="col-md-4">
                        <label class="admin-label">Placement % (2024)</label>
                        <input type="number" step="0.1" min="0" max="100" name="placement_pct" class="admin-input" placeholder="e.g. 92">
                    </div>
                    <div class="col-12">
                        <label class="admin-label">Placement Overview</label>
                        <textarea name="placement" id="placement_editor" class="admin-input" rows="5" placeholder="Describe placement stats, top companies, average packages..."></textarea>
                    </div>
                    <div class="col-12">
                        <label class="admin-label">Top Recruiters</label>
                        <input type="text" name="top_recruiters" class="admin-input" placeholder="e.g. Google, Microsoft, Amazon, Infosys, TCS">
                        <div class="admin-hint">Comma-separated list</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- SECTION 5: Facilities -->
        <div class="admin-section-card">
            <div class="admin-sec-hdr">
                <div class="admin-sec-num">5</div>
                <div>
                    <h3 class="admin-sec-title">Facilities &amp; Amenities</h3>
                    <p class="admin-sec-sub">Available campus facilities</p>
                </div>
            </div>
            <div class="admin-sec-body">
                <div class="facilities-grid">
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
                    <label class="facility-chk">
                        <input type="checkbox" name="facilities[]" value="<?php echo $key; ?>">
                        <div class="facility-btn">
                            <i class="bi <?php echo $fac['icon']; ?>"></i>
                            <span><?php echo $fac['label']; ?></span>
                        </div>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

    </div><!-- end col-lg-8 -->

    <!-- ===== SIDEBAR (right col) ===== -->
    <div class="col-lg-4">

        <!-- Image Upload -->
        <div class="admin-section-card mb-4">
            <div class="admin-sec-hdr2"><i class="bi bi-image-fill me-2"></i>College Image</div>
            <div class="admin-sec-body">
                <div class="img-upload-zone" id="uploadZone" onclick="document.getElementById('imgInput').click()">
                    <input type="file" id="imgInput" name="college_image" accept="image/*" style="display:none" onchange="previewImage(this)">
                    <div id="uploadPlaceholder">
                        <i class="bi bi-cloud-upload-fill" style="font-size:2rem;color:#94a3b8;display:block;margin-bottom:10px"></i>
                        <div style="font-size:.85rem;font-weight:700;color:#475569;margin-bottom:4px">Click to upload image</div>
                        <div style="font-size:.73rem;color:#94a3b8">JPG, PNG, WEBP — Max 2MB</div>
                    </div>
                    <img id="imgPreview" style="display:none;width:100%;border-radius:8px;max-height:200px;object-fit:cover" alt="Preview">
                </div>
            </div>
        </div>

        <!-- Publish Settings -->
        <div class="admin-section-card mb-4">
            <div class="admin-sec-hdr2"><i class="bi bi-toggle-on me-2"></i>Publish Settings</div>
            <div class="admin-sec-body">
                <div class="mb-3">
                    <label class="admin-label">Visibility</label>
                    <div class="radio-group">
                        <label class="radio-opt">
                            <input type="radio" name="is_verified" value="1" checked>
                            <span><i class="bi bi-patch-check-fill text-success me-1"></i> Verified — Live immediately</span>
                        </label>
                        <label class="radio-opt">
                            <input type="radio" name="is_verified" value="0">
                            <span><i class="bi bi-hourglass text-warning me-1"></i> Draft — Pending review</span>
                        </label>
                    </div>
                </div>
                <div>
                    <label class="admin-label">Priority</label>
                    <select name="is_featured" class="admin-input">
                        <option value="0">Standard Listing</option>
                        <option value="1">Featured (shown on homepage)</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Live Checklist -->
        <div class="admin-section-card mb-4">
            <div class="admin-sec-hdr2"><i class="bi bi-list-check me-2"></i>Completion Checklist</div>
            <div class="admin-sec-body">
                <div id="formChecklist">
                    <div class="chklist-item" id="chk-name"><i class="bi bi-circle me-2"></i>College name</div>
                    <div class="chklist-item" id="chk-city"><i class="bi bi-circle me-2"></i>City</div>
                    <div class="chklist-item" id="chk-state"><i class="bi bi-circle me-2"></i>State</div>
                    <div class="chklist-item" id="chk-category"><i class="bi bi-circle me-2"></i>Category</div>
                    <div class="chklist-item" id="chk-fees"><i class="bi bi-circle me-2"></i>Annual Fees</div>
                    <div class="chklist-item" id="chk-branches"><i class="bi bi-circle me-2"></i>Branches</div>
                    <div class="chklist-item" id="chk-placement"><i class="bi bi-circle me-2"></i>Placement details</div>
                    <div class="chklist-item" id="chk-rating"><i class="bi bi-circle me-2"></i>Rating</div>
                </div>
            </div>
        </div>

        <!-- Submit buttons -->
        <div class="d-grid gap-2">
            <button type="submit" class="admin-submit-btn">
                <i class="bi bi-check-circle-fill me-2"></i>Publish College
            </button>
            <a href="<?php echo base_url('admin/dashboard'); ?>" class="btn btn-outline-secondary">
                <i class="bi bi-x-circle me-1"></i> Cancel
            </a>
        </div>

    </div><!-- end col-lg-4 -->
</div>
</form>
</div>
</div><!-- end admin-add-page -->

<style>
.admin-add-page { background:#f1f5f9; min-height:100vh }

/* Section Cards */
.admin-section-card { background:#fff; border-radius:14px; border:1.5px solid #e2e8f0; overflow:hidden; margin-bottom:20px; box-shadow:0 2px 6px rgba(0,0,0,.04) }
.admin-sec-hdr { display:flex; gap:16px; align-items:flex-start; padding:16px 20px; border-bottom:1.5px solid #f1f5f9; background:#f8fafc }
.admin-sec-num { width:34px; height:34px; background:linear-gradient(135deg,#1e3a5f,#2563eb); color:#fff; border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:900; font-size:.82rem; flex-shrink:0 }
.admin-sec-title { font-size:.93rem; font-weight:800; color:#1e293b; margin-bottom:2px }
.admin-sec-sub { font-size:.76rem; color:#94a3b8; margin:0 }
.admin-sec-hdr2 { padding:12px 20px; background:#f8fafc; border-bottom:1.5px solid #f1f5f9; font-weight:700; font-size:.83rem; color:#334155; display:flex; align-items:center }
.admin-sec-body { padding:20px }

/* Inputs */
.admin-label { font-size:.72rem; font-weight:800; text-transform:uppercase; letter-spacing:.4px; color:#475569; margin-bottom:6px; display:block }
.req { color:#ef4444 }
.admin-input { width:100%; border:1.5px solid #e2e8f0; border-radius:8px; padding:10px 12px; font-size:.87rem; color:#1e293b; outline:none; transition:.2s; background:#fff; font-family:inherit; box-sizing:border-box }
.admin-input:focus { border-color:#3b82f6; box-shadow:0 0 0 3px rgba(59,130,246,.1) }
.admin-hint { font-size:.7rem; color:#94a3b8; margin-top:5px }

/* Checkboxes */
.checkbox-group { display:flex; flex-wrap:wrap; gap:8px }
.chk-label { display:flex; align-items:center; gap:6px; font-size:.8rem; font-weight:600; color:#374151; cursor:pointer; background:#f8fafc; border:1.5px solid #e2e8f0; border-radius:8px; padding:6px 12px; transition:.2s; user-select:none }
.chk-label:hover { border-color:#3b82f6; background:#eff6ff }
.chk-label input { width:14px; height:14px; accent-color:#3b82f6 }

/* Facilities grid */
.facilities-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:8px }
.facility-chk { cursor:pointer }
.facility-chk input { display:none }
.facility-btn { border:1.5px solid #e2e8f0; border-radius:10px; padding:12px 8px; text-align:center; transition:.2s; font-size:.73rem; font-weight:700; color:#64748b; background:#fff; display:flex; flex-direction:column; align-items:center; gap:6px; user-select:none }
.facility-btn i { font-size:1.1rem }
.facility-chk input:checked + .facility-btn { border-color:#3b82f6; background:#eff6ff; color:#2563eb }
.facility-btn:hover { border-color:#94a3b8 }

/* Image upload */
.img-upload-zone { border:2px dashed #cbd5e1; border-radius:12px; padding:28px 20px; text-align:center; cursor:pointer; transition:.2s; background:#f8fafc }
.img-upload-zone:hover { border-color:#3b82f6; background:#f0f8ff }

/* Radio */
.radio-group { display:flex; flex-direction:column; gap:8px }
.radio-opt { display:flex; align-items:center; gap:8px; font-size:.82rem; font-weight:600; color:#374151; cursor:pointer; border:1.5px solid #e2e8f0; border-radius:8px; padding:10px 12px; transition:.2s; user-select:none }
.radio-opt:hover { border-color:#3b82f6 }
.radio-opt input { accent-color:#3b82f6; width:14px; height:14px }

/* Checklist */
#formChecklist { display:flex; flex-direction:column; gap:7px }
.chklist-item { font-size:.8rem; color:#94a3b8; display:flex; align-items:center; padding:3px 0; transition:.2s }
.chklist-item.done { color:#16a34a; font-weight:600 }
.chklist-item.done i::before { content:"\F26A" } /* bi-check-circle-fill unicode */

/* Submit btn */
.admin-submit-btn { background:linear-gradient(135deg,#1e3a5f,#2563eb); color:#fff; border:none; border-radius:12px; padding:15px; font-weight:800; font-size:.92rem; cursor:pointer; width:100%; transition:.2s; display:flex; align-items:center; justify-content:center }
.admin-submit-btn:hover { transform:translateY(-1px); box-shadow:0 8px 20px rgba(37,99,235,.3) }
</style>

<script>
// CKEditor for placement field
if (typeof CKEDITOR !== 'undefined') {
    CKEDITOR.replace('placement_editor', { height: 180 });
}

// Image preview
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('uploadPlaceholder').style.display = 'none';
            const img = document.getElementById('imgPreview');
            img.src = e.target.result;
            img.style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// Star rating preview
function updateStars(val) {
    const v = parseFloat(val);
    if (isNaN(v) || val === '') { document.getElementById('starPreview').textContent = '☆☆☆☆☆'; return; }
    const full = Math.min(Math.floor(v), 5);
    document.getElementById('starPreview').textContent = '★'.repeat(full) + '☆'.repeat(5 - full);
}

// Live checklist
const chkMap = {
    'name':      { sel: 'input[name="name"]' },
    'city':      { sel: 'input[name="city"]' },
    'state':     { sel: 'select[name="state"]' },
    'category':  { sel: 'select[name="category"]' },
    'fees':      { sel: 'input[name="fees"]' },
    'branches':  { sel: 'textarea[name="branches"]' },
    'placement': { sel: 'textarea[name="placement"]' },
    'rating':    { sel: 'input[name="rating"]' },
};

function updateChecklist() {
    Object.entries(chkMap).forEach(function([key, cfg]) {
        const el  = document.querySelector(cfg.sel);
        const ok  = el && el.value.trim() !== '';
        const item = document.getElementById('chk-' + key);
        if (!item) return;
        item.className = 'chklist-item' + (ok ? ' done' : '');
        item.innerHTML = (ok
            ? '<i class="bi bi-check-circle-fill me-2" style="color:#16a34a"></i>'
            : '<i class="bi bi-circle me-2" style="color:#cbd5e1"></i>'
        ) + item.textContent.replace(/^\s+/, '').replace(/^[^\s]+ /, '');
    });
}

document.querySelectorAll('.admin-input').forEach(function(el) {
    el.addEventListener('input', updateChecklist);
    el.addEventListener('change', updateChecklist);
});
updateChecklist();
</script>