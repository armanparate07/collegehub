<?php /* application/views/colleges/detail.php — CollegeDunia style + Admin inline edit */ ?>
<?php
$is_admin = ($this->session->userdata('role') === 'admin');
$cid      = (int)$college['id'];
?>

<!-- ═══════════ PAGE HERO ═══════════ -->
<div class="cd-hero">
    <div class="container">
        <nav aria-label="breadcrumb" class="cd-breadcrumb mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= base_url() ?>">Home</a></li>
                <li class="breadcrumb-item"><a href="<?= base_url('colleges') ?>">Colleges</a></li>
                <li class="breadcrumb-item active"><?= html_escape($college['name']) ?></li>
            </ol>
        </nav>

        <div class="cd-hero-inner">
            <!-- College Logo / Image -->
            <div class="cd-logo-wrap">
                <?php if (!empty($college['image'])): ?>
                    <img src="<?= base_url('assets/uploads/colleges/' . html_escape($college['image'])) ?>"
                         alt="<?= html_escape($college['name']) ?>" class="cd-logo-img">
                <?php else: ?>
                    <div class="cd-logo-placeholder"><i class="bi bi-building"></i></div>
                <?php endif; ?>
            </div>

            <!-- Hero Info -->
            <div class="cd-hero-info">
                <div class="d-flex align-items-center gap-2 flex-wrap mb-2">
                    <span class="cd-category-badge"><?= ucfirst(html_escape($college['category'] ?? '')) ?></span>
                    <?php if ($college['is_verified']): ?>
                        <span class="cd-verified-badge"><i class="bi bi-patch-check-fill me-1"></i>Verified</span>
                    <?php endif; ?>
                    <?php if (!empty($college['accreditation'])): ?>
                        <span class="cd-accred-badge"><?= html_escape($college['accreditation']) ?></span>
                    <?php endif; ?>
                </div>

                <h1 class="cd-college-name"><?= html_escape($college['name']) ?></h1>

                <div class="cd-meta-row">
                    <?php if (!empty($college['city']) || !empty($college['state'])): ?>
                    <span class="cd-meta-item"><i class="bi bi-geo-alt-fill"></i>
                        <?= html_escape(trim(($college['city'] ?? '') . ', ' . ($college['state'] ?? ''), ', ')) ?>
                    </span>
                    <?php endif; ?>
                    <?php if (!empty($college['established_year'])): ?>
                    <span class="cd-meta-item"><i class="bi bi-calendar3"></i> Est. <?= $college['established_year'] ?></span>
                    <?php endif; ?>
                    <?php if (!empty($college['affiliation'])): ?>
                    <span class="cd-meta-item"><i class="bi bi-link-45deg"></i> <?= html_escape($college['affiliation']) ?></span>
                    <?php endif; ?>
                </div>

                <!-- Rating + Ranks -->
                <div class="cd-rating-row mt-3">
                    <?php if (!empty($college['rating'])): ?>
                    <div class="cd-rating-box">
                        <div class="cd-rating-num"><?= number_format((float)$college['rating'], 1) ?></div>
                        <div class="cd-stars">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="bi <?= $i <= round($college['rating']) ? 'bi-star-fill' : 'bi-star' ?>"></i>
                            <?php endfor; ?>
                        </div>
                        <div class="cd-rating-lbl">Overall Rating</div>
                    </div>
                    <?php endif; ?>
                    <?php if (!empty($college['national_rank'])): ?>
                    <div class="cd-rank-box">
                        <div class="cd-rank-num">#<?= (int)$college['national_rank'] ?></div>
                        <div class="cd-rank-lbl">National Rank</div>
                    </div>
                    <?php endif; ?>
                    <?php if (!empty($college['state_rank'])): ?>
                    <div class="cd-rank-box">
                        <div class="cd-rank-num">#<?= (int)$college['state_rank'] ?></div>
                        <div class="cd-rank-lbl">State Rank</div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Hero Actions -->
            <div class="cd-hero-actions">
                <?php if ($in_wishlist): ?>
                    <a href="<?= base_url('wishlist/remove/' . $cid) ?>" class="cd-action-btn cd-wish-active">
                        <i class="bi bi-heart-fill"></i> Wishlisted
                    </a>
                <?php elseif ($this->session->userdata('user_id')): ?>
                    <a href="<?= base_url('wishlist/add/' . $cid) ?>" class="cd-action-btn cd-wish-btn">
                        <i class="bi bi-heart"></i> Add to Wishlist
                    </a>
                <?php endif; ?>
                <a href="<?= base_url('compare') ?>?college1=<?= $cid ?>" class="cd-action-btn cd-compare-btn">
                    <i class="bi bi-columns-gap"></i> Compare
                </a>
                <?php if (!empty($college['website'])): ?>
                <a href="<?= html_escape($college['website']) ?>" target="_blank" rel="noopener" class="cd-action-btn cd-website-btn">
                    <i class="bi bi-globe2"></i> Website
                </a>
                <?php endif; ?>
                <?php if ($is_admin): ?>
                <a href="<?= base_url('admin/edit_college/' . $cid) ?>" class="cd-action-btn cd-admin-btn">
                    <i class="bi bi-pencil-fill"></i> Edit Full
                </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- ═══════════ STICKY NAV ═══════════ -->
<div class="cd-sticky-nav" id="cdStickyNav">
    <div class="container">
        <nav class="cd-tab-nav">
            <a class="cd-tab active" href="#overview">Overview</a>
            <a class="cd-tab" href="#courses">Courses & Fees</a>
            <a class="cd-tab" href="#placements">Placements</a>
            <a class="cd-tab" href="#admissions">Admissions</a>
            <a class="cd-tab" href="#reviews">Reviews</a>
            <a class="cd-tab" href="#updates">Updates</a>
            <a class="cd-tab" href="#qa">Q&A</a>
        </nav>
    </div>
</div>

<!-- ═══════════ MAIN CONTENT ═══════════ -->
<div class="container cd-main mt-4">
    <div class="row g-4">

        <!-- LEFT COL (main) -->
        <div class="col-lg-8">

            <!-- Flash Messages -->
            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle-fill me-2"></i><?= $this->session->flashdata('success') ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            <?php endif; ?>

            <!-- ─── OVERVIEW ─── -->
            <div class="cd-section" id="overview">
                <div class="cd-section-header">
                    <h2 class="cd-section-title"><i class="bi bi-info-circle-fill me-2 text-primary"></i>Overview</h2>
                    <?php if ($is_admin): ?>
                    <button class="cd-edit-btn" onclick="cdEditToggle('overview-edit')"><i class="bi bi-pencil"></i> Edit</button>
                    <?php endif; ?>
                </div>

                <div id="overview-view">
                    <?php if (!empty($college['description'])): ?>
                        <p class="cd-body-text"><?= nl2br(html_escape($college['description'])) ?></p>
                    <?php else: ?>
                        <p class="text-muted cd-body-text">No overview available yet.</p>
                    <?php endif; ?>

                    <!-- Quick Facts Table -->
                    <div class="cd-quick-facts mt-3">
                        <h5 class="cd-sub-heading">Quick Facts</h5>
                        <table class="cd-facts-table">
                            <tbody>
                                <?php
                                $facts = [
                                    ['Established',   $college['established_year'] ?? null, 'bi-calendar3'],
                                    ['Location',      trim(($college['city']??'') . ', ' . ($college['state']??''), ', '), 'bi-geo-alt-fill'],
                                    ['Category',      ucfirst($college['category'] ?? ''), 'bi-tag-fill'],
                                    ['Affiliation',   $college['affiliation'] ?? null, 'bi-link-45deg'],
                                    ['Accreditation', $college['accreditation'] ?? null, 'bi-award'],
                                    ['Total Fees',    !empty($college['fees']) ? '₹'.number_format((float)$college['fees']) : null, 'bi-currency-rupee'],
                                    ['Contact',       $college['phone'] ?? null, 'bi-telephone-fill'],
                                    ['Email',         $college['email'] ?? null, 'bi-envelope-fill'],
                                    ['Website',       $college['website'] ?? null, 'bi-globe2'],
                                    ['Hostel',        !empty($college['hostel']) ? 'Available' : null, 'bi-house-door-fill'],
                                ];
                                foreach ($facts as [$label, $value, $icon]):
                                    if (!$value) continue;
                                ?>
                                <tr>
                                    <td class="cf-label"><i class="bi <?= $icon ?> me-2 text-primary"></i><?= $label ?></td>
                                    <td class="cf-value"><?= html_escape($value) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- ADMIN EDIT PANEL -->
                <?php if ($is_admin): ?>
                <div id="overview-edit" class="cd-edit-panel" style="display:none">
                    <form action="<?= base_url('admin/update_college/' . $cid) ?>" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="_redirect" value="<?= base_url('colleges/detail/' . $cid) ?>">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="cd-edit-label">Description</label>
                                <textarea name="description" class="form-control" rows="4"><?= html_escape($college['description'] ?? '') ?></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="cd-edit-label">Established Year</label>
                                <input type="number" name="established_year" class="form-control" value="<?= html_escape($college['established_year'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="cd-edit-label">Accreditation</label>
                                <input type="text" name="accreditation" class="form-control" value="<?= html_escape($college['accreditation'] ?? '') ?>" placeholder="e.g. NAAC A+">
                            </div>
                            <div class="col-md-6">
                                <label class="cd-edit-label">Affiliation</label>
                                <input type="text" name="affiliation" class="form-control" value="<?= html_escape($college['affiliation'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="cd-edit-label">Website</label>
                                <input type="url" name="website" class="form-control" value="<?= html_escape($college['website'] ?? '') ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="cd-edit-label">Phone</label>
                                <input type="text" name="phone" class="form-control" value="<?= html_escape($college['phone'] ?? '') ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="cd-edit-label">Email</label>
                                <input type="email" name="email" class="form-control" value="<?= html_escape($college['email'] ?? '') ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="cd-edit-label">Hostel Available</label>
                                <select name="hostel" class="form-select">
                                    <option value="0" <?= empty($college['hostel']) ? 'selected' : '' ?>>No</option>
                                    <option value="1" <?= !empty($college['hostel']) ? 'selected' : '' ?>>Yes</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="cd-edit-label">College Image</label>
                                <input type="file" name="college_image" class="form-control" accept="image/*">
                            </div>
                            <div class="col-md-6">
                                <label class="cd-edit-label">Address</label>
                                <input type="text" name="address" class="form-control" value="<?= html_escape($college['address'] ?? '') ?>">
                            </div>
                        </div>
                        <div class="cd-edit-actions">
                            <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-check-circle me-1"></i>Save Changes</button>
                            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="cdEditToggle('overview-edit')">Cancel</button>
                        </div>
                    </form>
                </div>
                <?php endif; ?>
            </div>

            <!-- ─── COURSES & FEES ─── -->
            <div class="cd-section" id="courses">
                <div class="cd-section-header">
                    <h2 class="cd-section-title"><i class="bi bi-mortarboard-fill me-2 text-success"></i>Courses & Fees</h2>
                    <?php if ($is_admin): ?>
                    <a href="<?= base_url('admin/course_overview/' . $cid) ?>" class="cd-edit-btn"><i class="bi bi-pencil"></i> Manage Courses</a>
                    <?php endif; ?>
                </div>

                <?php if (!empty($courses)): ?>
                    <div class="cd-courses-table-wrap">
                        <table class="cd-courses-table">
                            <thead>
                                <tr>
                                    <th>Course</th>
                                    <th>Duration</th>
                                    <th>Annual Fees</th>
                                    <th>Seats</th>
                                    <th>Eligibility</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($courses as $c): ?>
                                <tr>
                                    <td class="fw-700"><?= html_escape($c['name']) ?></td>
                                    <td><?= html_escape($c['duration'] ?? '—') ?></td>
                                    <td><?= !empty($c['fees']) ? '₹' . number_format((float)$c['fees']) : '—' ?></td>
                                    <td><?= !empty($c['seats']) ? (int)$c['seats'] : '—' ?></td>
                                    <td style="font-size:.8rem"><?= html_escape($c['eligibility'] ?? '—') ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <!-- Branches fallback -->
                    <?php if (!empty($college['branches'])): ?>
                        <div class="cd-branches-wrap">
                            <?php foreach (array_map('trim', explode(',', $college['branches'])) as $branch): ?>
                                <?php if ($branch): ?><span class="cd-branch-chip"><?= html_escape($branch) ?></span><?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted cd-body-text">No course details added yet.</p>
                    <?php endif; ?>
                <?php endif; ?>

                <!-- Fees Edit (Admin) -->
                <?php if ($is_admin): ?>
                <div class="cd-admin-inline-hint mt-2">
                    <i class="bi bi-info-circle me-1"></i>
                    Edit fees via <a href="<?= base_url('admin/course_overview/' . $cid) ?>">Course Manager</a> or update below:
                </div>
                <button class="cd-edit-btn mt-2" onclick="cdEditToggle('fees-edit')"><i class="bi bi-pencil"></i> Quick Edit Fees</button>
                <div id="fees-edit" class="cd-edit-panel" style="display:none">
                    <form action="<?= base_url('admin/update_college/' . $cid) ?>" method="post">
                        <input type="hidden" name="_redirect" value="<?= base_url('colleges/detail/' . $cid) ?>">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="cd-edit-label">Annual Fees (₹)</label>
                                <input type="number" name="fees" class="form-control" value="<?= html_escape($college['fees'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="cd-edit-label">Branches (comma separated)</label>
                                <input type="text" name="branches" class="form-control" value="<?= html_escape($college['branches'] ?? '') ?>">
                            </div>
                        </div>
                        <div class="cd-edit-actions">
                            <button type="submit" class="btn btn-primary btn-sm">Save</button>
                            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="cdEditToggle('fees-edit')">Cancel</button>
                        </div>
                    </form>
                </div>
                <?php endif; ?>
            </div>

            <!-- ─── PLACEMENTS ─── -->
            <div class="cd-section" id="placements">
                <div class="cd-section-header">
                    <h2 class="cd-section-title"><i class="bi bi-briefcase-fill me-2 text-warning"></i>Placements</h2>
                    <?php if ($is_admin): ?>
                    <button class="cd-edit-btn" onclick="cdEditToggle('placement-edit')"><i class="bi bi-pencil"></i> Edit</button>
                    <?php endif; ?>
                </div>

                <div id="placement-view">
                    <!-- Placement Stats Cards -->
                    <?php if (!empty($college['avg_package']) || !empty($college['highest_package']) || !empty($college['top_recruiters'])): ?>
                    <div class="cd-placement-stats">
                        <?php if (!empty($college['highest_package'])): ?>
                        <div class="cd-place-card">
                            <div class="cd-place-icon" style="background:#dcfce7;color:#16a34a"><i class="bi bi-graph-up-arrow"></i></div>
                            <div class="cd-place-num">₹<?= number_format((float)$college['highest_package']/100000, 2) ?> LPA</div>
                            <div class="cd-place-lbl">Highest Package</div>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($college['avg_package'])): ?>
                        <div class="cd-place-card">
                            <div class="cd-place-icon" style="background:#eff6ff;color:#2563eb"><i class="bi bi-bar-chart-fill"></i></div>
                            <div class="cd-place-num">₹<?= number_format((float)$college['avg_package']/100000, 2) ?> LPA</div>
                            <div class="cd-place-lbl">Average Package</div>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($college['placement'])): ?>
                        <div class="cd-body-text mt-3"><?= $college['placement'] ?></div>
                    <?php endif; ?>

                    <?php if (!empty($college['top_recruiters'])): ?>
                        <div class="mt-3">
                            <h5 class="cd-sub-heading">Top Recruiters</h5>
                            <div class="cd-branches-wrap">
                                <?php foreach (array_map('trim', explode(',', $college['top_recruiters'])) as $r): ?>
                                    <?php if ($r): ?><span class="cd-branch-chip cd-recruiter-chip"><?= html_escape($r) ?></span><?php endif; ?>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if (empty($college['placement']) && empty($college['avg_package']) && empty($college['highest_package'])): ?>
                        <p class="text-muted cd-body-text">Placement data not available yet.</p>
                    <?php endif; ?>
                </div>

                <?php if ($is_admin): ?>
                <div id="placement-edit" class="cd-edit-panel" style="display:none">
                    <form action="<?= base_url('admin/update_college/' . $cid) ?>" method="post">
                        <input type="hidden" name="_redirect" value="<?= base_url('colleges/detail/' . $cid) ?>">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="cd-edit-label">Highest Package (₹)</label>
                                <input type="number" step="0.01" name="highest_package" class="form-control" value="<?= html_escape($college['highest_package'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="cd-edit-label">Average Package (₹)</label>
                                <input type="number" step="0.01" name="avg_package" class="form-control" value="<?= html_escape($college['avg_package'] ?? '') ?>">
                            </div>
                            <div class="col-12">
                                <label class="cd-edit-label">Top Recruiters (comma separated)</label>
                                <input type="text" name="top_recruiters" class="form-control" value="<?= html_escape($college['top_recruiters'] ?? '') ?>" placeholder="e.g. TCS, Infosys, Wipro">
                            </div>
                            <div class="col-12">
                                <label class="cd-edit-label">Placement Details</label>
                                <textarea name="placement" class="form-control" rows="5"><?= html_escape(strip_tags($college['placement'] ?? '')) ?></textarea>
                            </div>
                        </div>
                        <div class="cd-edit-actions">
                            <button type="submit" class="btn btn-primary btn-sm">Save</button>
                            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="cdEditToggle('placement-edit')">Cancel</button>
                        </div>
                    </form>
                </div>
                <?php endif; ?>
            </div>

            <!-- ─── ADMISSIONS ─── -->
            <div class="cd-section" id="admissions">
                <div class="cd-section-header">
                    <h2 class="cd-section-title"><i class="bi bi-clipboard-check-fill me-2 text-info"></i>Admissions</h2>
                    <?php if ($is_admin): ?>
                    <button class="cd-edit-btn" onclick="cdEditToggle('admission-edit')"><i class="bi bi-pencil"></i> Edit</button>
                    <?php endif; ?>
                </div>
                <div id="admission-view">
                    <?php if (!empty($college['facilities'])): ?>
                        <div class="cd-body-text"><?= nl2br(html_escape($college['facilities'])) ?></div>
                    <?php else: ?>
                        <p class="text-muted cd-body-text">Admission details not available yet.</p>
                    <?php endif; ?>
                </div>
                <?php if ($is_admin): ?>
                <div id="admission-edit" class="cd-edit-panel" style="display:none">
                    <form action="<?= base_url('admin/update_college/' . $cid) ?>" method="post">
                        <input type="hidden" name="_redirect" value="<?= base_url('colleges/detail/' . $cid) ?>">
                        <div class="col-12">
                            <label class="cd-edit-label">Admission / Facilities Info</label>
                            <textarea name="facilities" class="form-control" rows="5"><?= html_escape($college['facilities'] ?? '') ?></textarea>
                        </div>
                        <div class="cd-edit-actions mt-3">
                            <button type="submit" class="btn btn-primary btn-sm">Save</button>
                            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="cdEditToggle('admission-edit')">Cancel</button>
                        </div>
                    </form>
                </div>
                <?php endif; ?>
            </div>

            <!-- ─── REVIEWS ─── -->
            <div class="cd-section" id="reviews">
                <div class="cd-section-header">
                    <h2 class="cd-section-title"><i class="bi bi-star-fill me-2 text-warning"></i>Student Reviews</h2>
                    <div class="d-flex align-items-center gap-2">
                        <?php if (!empty($avg_rating)): ?>
                            <span class="cd-avg-rating"><i class="bi bi-star-fill me-1"></i><?= $avg_rating ?>/5</span>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if (!empty($reviews)): ?>
                    <div class="cd-reviews-list">
                        <?php foreach ($reviews as $rev): ?>
                        <div class="cd-review-card">
                            <div class="cd-review-header">
                                <div class="cd-reviewer-avatar"><?= strtoupper(substr($rev['user_name'] ?? 'A', 0, 1)) ?></div>
                                <div>
                                    <div class="cd-reviewer-name"><?= html_escape($rev['user_name'] ?? 'Anonymous') ?></div>
                                    <div class="cd-review-stars">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <i class="bi <?= $i <= $rev['rating'] ? 'bi-star-fill' : 'bi-star' ?>"></i>
                                        <?php endfor; ?>
                                    </div>
                                </div>
                                <div class="ms-auto">
                                    <small class="text-muted"><?= date('d M Y', strtotime($rev['created_at'])) ?></small>
                                    <?php if ($is_admin): ?>
                                    <a href="<?= base_url('admin/delete_review/' . (int)$rev['id']) ?>" class="btn btn-sm btn-outline-danger ms-2" onclick="return confirm('Delete?')"><i class="bi bi-trash3"></i></a>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php if (!empty($rev['title'])): ?>
                                <div class="cd-review-title"><?= html_escape($rev['title']) ?></div>
                            <?php endif; ?>
                            <p class="cd-review-body"><?= nl2br(html_escape($rev['review'] ?? $rev['comment'] ?? '')) ?></p>
                            <?php if (!empty($rev['pros']) || !empty($rev['cons'])): ?>
                            <div class="cd-pros-cons">
                                <?php if (!empty($rev['pros'])): ?>
                                <div class="cd-pros"><i class="bi bi-plus-circle-fill me-1 text-success"></i><?= html_escape($rev['pros']) ?></div>
                                <?php endif; ?>
                                <?php if (!empty($rev['cons'])): ?>
                                <div class="cd-cons"><i class="bi bi-dash-circle-fill me-1 text-danger"></i><?= html_escape($rev['cons']) ?></div>
                                <?php endif; ?>
                            </div>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-muted cd-body-text">No reviews yet. Be the first to review!</p>
                <?php endif; ?>

                <!-- Write Review (logged-in users) -->
                <?php if ($this->session->userdata('user_id')): ?>
                <div class="cd-write-review mt-4">
                    <h5 class="cd-sub-heading">Write a Review</h5>
                    <form action="<?= base_url('colleges/post_review') ?>" method="post">
                        <input type="hidden" name="college_id" value="<?= $cid ?>">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="cd-edit-label">Rating</label>
                                <select name="rating" class="form-select" required>
                                    <option value="">Select</option>
                                    <?php for ($i = 5; $i >= 1; $i--): ?>
                                    <option value="<?= $i ?>"><?= $i ?> Star<?= $i > 1 ? 's' : '' ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="col-md-8">
                                <label class="cd-edit-label">Review Title</label>
                                <input type="text" name="title" class="form-control" placeholder="Summarize your experience">
                            </div>
                            <div class="col-12">
                                <label class="cd-edit-label">Your Review</label>
                                <textarea name="review" class="form-control" rows="3" placeholder="Share your experience..." required></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary"><i class="bi bi-send me-2"></i>Submit Review</button>
                            </div>
                        </div>
                    </form>
                </div>
                <?php endif; ?>
            </div>

            <!-- ─── LATEST UPDATES ─── -->
            <div class="cd-section" id="updates">
                <div class="cd-section-header">
                    <h2 class="cd-section-title"><i class="bi bi-newspaper me-2 text-danger"></i>Latest Updates</h2>
                    <?php if ($is_admin): ?>
                    <a href="<?= base_url('admin/latest_updates/' . $cid) ?>" class="cd-edit-btn"><i class="bi bi-pencil"></i> Manage</a>
                    <?php endif; ?>
                </div>
                <?php if (!empty($updates ?? [])): ?>
                    <?php foreach (($updates ?? []) as $upd): ?>
                    <div class="cd-update-item">
                        <div class="cd-update-dot"></div>
                        <div class="cd-update-content">
                            <div class="cd-update-type"><?= html_escape(ucfirst($upd['update_type'] ?? 'news')) ?></div>
                            <div class="cd-update-title"><?= html_escape($upd['title']) ?></div>
                            <div class="cd-update-text"><?= nl2br(html_escape($upd['content'])) ?></div>
                            <div class="cd-update-date"><i class="bi bi-clock me-1"></i><?= date('d M Y', strtotime($upd['created_at'])) ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-muted cd-body-text">No updates yet.</p>
                <?php endif; ?>
            </div>

            <!-- ─── Q&A ─── -->
            <div class="cd-section" id="qa">
                <div class="cd-section-header">
                    <h2 class="cd-section-title"><i class="bi bi-chat-dots-fill me-2 text-primary"></i>Q&A / Comments</h2>
                </div>

                <?php if (!empty($comments)): ?>
                    <div class="cd-comments-list">
                        <?php foreach ($comments as $cm): ?>
                        <div class="cd-comment">
                            <div class="cd-reviewer-avatar cd-comment-av"><?= strtoupper(substr($cm['user_name'] ?? 'A', 0, 1)) ?></div>
                            <div class="cd-comment-body">
                                <div class="cd-comment-name"><?= html_escape($cm['user_name'] ?? 'Anonymous') ?>
                                    <small class="text-muted ms-2"><?= date('d M Y', strtotime($cm['created_at'])) ?></small>
                                </div>
                                <p class="cd-comment-text"><?= nl2br(html_escape($cm['comment'])) ?></p>
                                <?php if ($this->session->userdata('user_id') == $cm['user_id'] || $is_admin): ?>
                                <a href="<?= base_url('colleges/delete_comment/' . (int)$cm['id']) ?>" class="cd-delete-link" onclick="return confirm('Delete?')"><i class="bi bi-trash3"></i> Delete</a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-muted cd-body-text">No comments yet. Ask the first question!</p>
                <?php endif; ?>

                <?php if ($this->session->userdata('user_id')): ?>
                <form action="<?= base_url('colleges/post_comment') ?>" method="post" class="mt-4">
                    <input type="hidden" name="college_id" value="<?= $cid ?>">
                    <div class="d-flex gap-3 align-items-start">
                        <div class="cd-reviewer-avatar flex-shrink-0">
                            <?= strtoupper(substr($this->session->userdata('name') ?? 'U', 0, 1)) ?>
                        </div>
                        <div class="flex-1 w-100">
                            <textarea name="comment" class="form-control" rows="2" placeholder="Ask a question or share something..." required></textarea>
                            <button type="submit" class="btn btn-primary btn-sm mt-2"><i class="bi bi-send me-1"></i>Post Comment</button>
                        </div>
                    </div>
                </form>
                <?php else: ?>
                <p class="mt-3"><a href="<?= base_url('auth/login') ?>">Login to post a comment</a></p>
                <?php endif; ?>
            </div>

        </div><!-- /col-lg-8 -->

        <!-- RIGHT SIDEBAR -->
        <div class="col-lg-4">
            <div class="cd-sidebar">

                <!-- Quick Stats -->
                <div class="cd-sidebar-card">
                    <h5 class="cd-sidebar-title"><i class="bi bi-lightning-fill me-2 text-warning"></i>Quick Stats</h5>
                    <div class="cd-qs-grid">
                        <?php if (!empty($college['rating'])): ?>
                        <div class="cd-qs-item">
                            <div class="cd-qs-val"><?= number_format((float)$college['rating'], 1) ?>/5</div>
                            <div class="cd-qs-lbl">Rating</div>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($college['national_rank'])): ?>
                        <div class="cd-qs-item">
                            <div class="cd-qs-val">#<?= (int)$college['national_rank'] ?></div>
                            <div class="cd-qs-lbl">National</div>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($college['state_rank'])): ?>
                        <div class="cd-qs-item">
                            <div class="cd-qs-val">#<?= (int)$college['state_rank'] ?></div>
                            <div class="cd-qs-lbl">State Rank</div>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($college['fees'])): ?>
                        <div class="cd-qs-item">
                            <div class="cd-qs-val">₹<?= number_format((float)$college['fees']/100000, 1) ?>L</div>
                            <div class="cd-qs-lbl">Annual Fees</div>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php if (!empty($college['website'])): ?>
                    <a href="<?= html_escape($college['website']) ?>" target="_blank" rel="noopener" class="btn btn-primary w-100 mt-3 fw-700">
                        <i class="bi bi-globe2 me-2"></i>Official Website
                    </a>
                    <?php endif; ?>
                </div>

                <!-- Admin Controls -->
                <?php if ($is_admin): ?>
                <div class="cd-sidebar-card cd-admin-card">
                    <h5 class="cd-sidebar-title"><i class="bi bi-shield-fill me-2 text-primary"></i>Admin Controls</h5>
                    <div class="d-grid gap-2">
                        <a href="<?= base_url('admin/edit_college/' . $cid) ?>" class="btn btn-outline-primary btn-sm fw-700">
                            <i class="bi bi-pencil-fill me-2"></i>Full Edit
                        </a>
                        <a href="<?= base_url('admin/latest_updates/' . $cid) ?>" class="btn btn-outline-info btn-sm fw-700">
                            <i class="bi bi-newspaper me-2"></i>Manage Updates
                        </a>
                        <a href="<?= base_url('admin/course_overview/' . $cid) ?>" class="btn btn-outline-success btn-sm fw-700">
                            <i class="bi bi-mortarboard me-2"></i>Manage Courses
                        </a>
                        <button class="btn btn-outline-warning btn-sm fw-700" onclick="cdEditToggle('ratings-edit')">
                            <i class="bi bi-star-fill me-2"></i>Edit Rating & Ranks
                        </button>
                    </div>
                    <div id="ratings-edit" class="cd-edit-panel mt-3" style="display:none">
                        <form action="<?= base_url('admin/update_college/' . $cid) ?>" method="post">
                            <input type="hidden" name="_redirect" value="<?= base_url('colleges/detail/' . $cid) ?>">
                            <div class="row g-2">
                                <div class="col-12">
                                    <label class="cd-edit-label">Rating (0–5)</label>
                                    <input type="number" step="0.1" min="0" max="5" name="rating" class="form-control form-control-sm" value="<?= html_escape($college['rating'] ?? '') ?>">
                                </div>
                                <div class="col-6">
                                    <label class="cd-edit-label">National Rank</label>
                                    <input type="number" name="national_rank" class="form-control form-control-sm" value="<?= html_escape($college['national_rank'] ?? '') ?>">
                                </div>
                                <div class="col-6">
                                    <label class="cd-edit-label">State Rank</label>
                                    <input type="number" name="state_rank" class="form-control form-control-sm" value="<?= html_escape($college['state_rank'] ?? '') ?>">
                                </div>
                            </div>
                            <div class="cd-edit-actions">
                                <button type="submit" class="btn btn-primary btn-sm">Save</button>
                                <button type="button" class="btn btn-outline-secondary btn-sm" onclick="cdEditToggle('ratings-edit')">Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Related Actions -->
                <div class="cd-sidebar-card">
                    <h5 class="cd-sidebar-title"><i class="bi bi-tools me-2"></i>Tools</h5>
                    <div class="d-grid gap-2">
                        <a href="<?= base_url('compare') ?>?college1=<?= $cid ?>" class="btn btn-outline-secondary btn-sm fw-700">
                            <i class="bi bi-columns-gap me-2"></i>Compare with Another
                        </a>
                        <a href="<?= base_url('predictor') ?>" class="btn btn-outline-success btn-sm fw-700">
                            <i class="bi bi-graph-up me-2"></i>Check My Eligibility
                        </a>
                        <a href="<?= base_url('prep') ?>" class="btn btn-outline-danger btn-sm fw-700">
                            <i class="bi bi-mortarboard-fill me-2"></i>Aptitude Prep
                        </a>
                    </div>
                </div>

            </div>
        </div>

    </div><!-- /row -->
</div><!-- /container -->

<style>
/* ═══════════ COLLEGEDUNIA DETAIL STYLES ═══════════ */
.cd-hero {
    background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 60%, #0f3460 100%);
    color: #fff;
    padding: 36px 0 32px;
}
.cd-breadcrumb .breadcrumb { background: none; padding: 0; margin: 0; }
.cd-breadcrumb .breadcrumb-item a { color: rgba(255,255,255,.5); font-size:.8rem; text-decoration:none; }
.cd-breadcrumb .breadcrumb-item.active { color: rgba(255,255,255,.3); font-size:.8rem; }
.cd-breadcrumb .breadcrumb-item+.breadcrumb-item::before { color: rgba(255,255,255,.3); }

.cd-hero-inner { display: flex; gap: 24px; align-items: flex-start; flex-wrap: wrap; }

.cd-logo-wrap { flex-shrink: 0; }
.cd-logo-img {
    width: 100px; height: 100px; border-radius: 16px;
    object-fit: cover; border: 3px solid rgba(255,255,255,.2);
    background: rgba(255,255,255,.1);
}
.cd-logo-placeholder {
    width: 100px; height: 100px; border-radius: 16px;
    background: rgba(255,255,255,.1); border: 2px solid rgba(255,255,255,.2);
    display: flex; align-items: center; justify-content: center;
    font-size: 2.5rem; color: rgba(255,255,255,.4);
}

.cd-hero-info { flex: 1; min-width: 0; }
.cd-category-badge {
    background: rgba(255,255,255,.12); border: 1px solid rgba(255,255,255,.2);
    color: rgba(255,255,255,.9); border-radius: 50px; padding: 3px 12px;
    font-size:.72rem; font-weight:800; text-transform:capitalize;
}
.cd-verified-badge {
    background: #dcfce7; color: #16a34a;
    border-radius: 50px; padding: 3px 12px; font-size:.72rem; font-weight:800;
}
.cd-accred-badge {
    background: rgba(245,158,11,.2); color: #fbbf24;
    border-radius: 50px; padding: 3px 12px; font-size:.72rem; font-weight:800;
}
.cd-college-name { font-size: clamp(1.2rem, 3vw, 1.7rem); font-weight: 900; margin: 10px 0 12px; line-height: 1.25; }
.cd-meta-row { display: flex; flex-wrap: wrap; gap: 16px; }
.cd-meta-item { font-size:.82rem; color: rgba(255,255,255,.65); display:flex; align-items:center; gap:6px; }
.cd-meta-item i { color: rgba(255,255,255,.5); }

.cd-rating-row { display: flex; gap: 20px; align-items: center; flex-wrap: wrap; }
.cd-rating-box { display: flex; flex-direction: column; align-items: center; }
.cd-rating-num { font-size: 1.8rem; font-weight: 900; color: #f59e0b; line-height: 1; }
.cd-stars { color: #f59e0b; font-size: .7rem; margin: 2px 0; }
.cd-rating-lbl { font-size: .65rem; color: rgba(255,255,255,.5); }
.cd-rank-box { text-align: center; padding: 10px 18px; background: rgba(255,255,255,.08); border-radius: 12px; border: 1px solid rgba(255,255,255,.15); }
.cd-rank-num { font-size: 1.2rem; font-weight: 900; color: #fff; }
.cd-rank-lbl { font-size: .65rem; color: rgba(255,255,255,.5); }

.cd-hero-actions { display: flex; flex-direction: column; gap: 8px; min-width: 140px; }
.cd-action-btn {
    display: inline-flex; align-items: center; gap: 7px;
    border-radius: 10px; padding: 9px 16px;
    font-size: .82rem; font-weight: 800;
    text-decoration: none; border: 1.5px solid; transition: .2s;
    justify-content: center;
}
.cd-wish-btn    { background: transparent; border-color: rgba(255,255,255,.3); color: rgba(255,255,255,.8); }
.cd-wish-active { background: #fef2f2; border-color: #fecaca; color: #dc2626; }
.cd-compare-btn { background: transparent; border-color: rgba(255,255,255,.3); color: rgba(255,255,255,.8); }
.cd-website-btn { background: rgba(255,255,255,.1); border-color: rgba(255,255,255,.3); color: #fff; }
.cd-admin-btn   { background: #fef9c3; border-color: #fde047; color: #854d0e; }
.cd-action-btn:hover { opacity: .85; }

/* Sticky nav */
.cd-sticky-nav {
    background: #fff; border-bottom: 1.5px solid #e2e8f0;
    position: sticky; top: 0; z-index: 100;
    box-shadow: 0 2px 8px rgba(0,0,0,.06);
}
.cd-tab-nav { display: flex; overflow-x: auto; gap: 0; }
.cd-tab-nav::-webkit-scrollbar { height: 0; }
.cd-tab {
    padding: 14px 20px; font-size: .82rem; font-weight: 700;
    color: #64748b; text-decoration: none; white-space: nowrap;
    border-bottom: 2.5px solid transparent; transition: .2s;
}
.cd-tab:hover, .cd-tab.active { color: #2563eb; border-bottom-color: #2563eb; }

/* Sections */
.cd-section {
    background: #fff; border: 1.5px solid #e2e8f0;
    border-radius: 16px; padding: 24px; margin-bottom: 20px;
    scroll-margin-top: 60px;
}
.cd-section-header {
    display: flex; align-items: center; justify-content: space-between;
    margin-bottom: 18px; flex-wrap: wrap; gap: 8px;
}
.cd-section-title { font-size: 1.05rem; font-weight: 900; color: #0f172a; margin: 0; }
.cd-sub-heading { font-size: .88rem; font-weight: 800; color: #1e293b; margin-bottom: 12px; }
.cd-body-text { font-size: .88rem; color: #374151; line-height: 1.8; margin: 0; }

/* Edit button & panel */
.cd-edit-btn {
    background: #eff6ff; color: #2563eb;
    border: 1.5px solid #bfdbfe; border-radius: 8px;
    padding: 5px 12px; font-size: .75rem; font-weight: 800;
    cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 5px;
    transition: .15s;
}
.cd-edit-btn:hover { background: #2563eb; color: #fff; border-color: #2563eb; }
.cd-edit-label { font-size: .72rem; font-weight: 800; text-transform: uppercase; letter-spacing: .4px; color: #64748b; display: block; margin-bottom: 4px; }
.cd-edit-panel {
    background: #f8fafc; border: 1.5px solid #e2e8f0;
    border-radius: 12px; padding: 18px; margin-top: 14px;
}
.cd-edit-actions { display: flex; gap: 8px; margin-top: 14px; }
.cd-admin-inline-hint { font-size: .75rem; color: #94a3b8; }

/* Facts table */
.cd-facts-table { width: 100%; border-collapse: collapse; font-size: .85rem; }
.cd-facts-table tr { border-bottom: 1px solid #f1f5f9; }
.cd-facts-table tr:last-child { border-bottom: none; }
.cf-label { padding: 9px 0; color: #64748b; font-weight: 700; width: 40%; }
.cf-value { padding: 9px 0; color: #1e293b; font-weight: 600; }

/* Placement stats */
.cd-placement-stats { display: flex; gap: 16px; flex-wrap: wrap; margin-bottom: 12px; }
.cd-place-card { flex: 1; min-width: 130px; text-align: center; padding: 16px; border: 1.5px solid #e2e8f0; border-radius: 12px; }
.cd-place-icon { width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; margin: 0 auto 8px; }
.cd-place-num { font-size: 1.1rem; font-weight: 900; color: #0f172a; }
.cd-place-lbl { font-size: .72rem; color: #64748b; }

/* Branches / Recruiters */
.cd-branches-wrap { display: flex; flex-wrap: wrap; gap: 8px; }
.cd-branch-chip { background: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe; border-radius: 50px; padding: 4px 14px; font-size: .78rem; font-weight: 700; }
.cd-recruiter-chip { background: #f0fdf4; color: #16a34a; border-color: #bbf7d0; }

/* Courses table */
.cd-courses-table-wrap { overflow-x: auto; }
.cd-courses-table { width: 100%; border-collapse: collapse; font-size: .85rem; }
.cd-courses-table th { background: #f8fafc; padding: 10px 14px; font-weight: 800; color: #64748b; font-size: .72rem; text-transform: uppercase; letter-spacing: .3px; border-bottom: 1.5px solid #e2e8f0; }
.cd-courses-table td { padding: 12px 14px; border-bottom: 1px solid #f1f5f9; color: #374151; }
.cd-courses-table tr:last-child td { border-bottom: none; }
.cd-courses-table tr:hover td { background: #f8fafc; }

/* Reviews */
.cd-avg-rating { background: #fffbeb; color: #d97706; border-radius: 50px; padding: 4px 14px; font-size: .82rem; font-weight: 800; }
.cd-review-card { border: 1px solid #e2e8f0; border-radius: 12px; padding: 18px; margin-bottom: 14px; transition: .2s; }
.cd-review-card:hover { box-shadow: 0 4px 12px rgba(0,0,0,.06); }
.cd-review-header { display: flex; align-items: center; gap: 12px; margin-bottom: 10px; }
.cd-reviewer-avatar {
    width: 40px; height: 40px; border-radius: 50%;
    background: linear-gradient(135deg, #2563eb, #7c3aed);
    color: #fff; display: flex; align-items: center; justify-content: center;
    font-size: .85rem; font-weight: 800; flex-shrink: 0;
}
.cd-reviewer-name { font-size: .85rem; font-weight: 800; color: #1e293b; }
.cd-review-stars { color: #f59e0b; font-size: .7rem; margin-top: 2px; }
.cd-review-title { font-size: .88rem; font-weight: 800; color: #1e293b; margin-bottom: 6px; }
.cd-review-body { font-size: .84rem; color: #374151; line-height: 1.7; margin: 0; }
.cd-pros-cons { margin-top: 10px; display: flex; flex-direction: column; gap: 4px; font-size: .8rem; }
.cd-pros { color: #16a34a; } .cd-cons { color: #dc2626; }
.cd-write-review { background: #f8fafc; border-radius: 12px; padding: 18px; border: 1.5px solid #e2e8f0; }

/* Updates */
.cd-update-item { display: flex; gap: 14px; margin-bottom: 18px; padding-bottom: 18px; border-bottom: 1px solid #f1f5f9; }
.cd-update-item:last-child { border-bottom: none; margin-bottom: 0; }
.cd-update-dot { width: 10px; height: 10px; border-radius: 50%; background: #2563eb; flex-shrink: 0; margin-top: 6px; }
.cd-update-type { font-size: .7rem; font-weight: 800; text-transform: uppercase; color: #2563eb; letter-spacing: .4px; margin-bottom: 3px; }
.cd-update-title { font-size: .88rem; font-weight: 800; color: #1e293b; margin-bottom: 4px; }
.cd-update-text { font-size: .82rem; color: #475569; line-height: 1.6; margin-bottom: 4px; }
.cd-update-date { font-size: .72rem; color: #94a3b8; }

/* Comments */
.cd-comments-list { display: flex; flex-direction: column; gap: 14px; }
.cd-comment { display: flex; gap: 12px; }
.cd-comment-av { width: 36px; height: 36px; font-size: .75rem; flex-shrink: 0; }
.cd-comment-body { flex: 1; }
.cd-comment-name { font-size: .82rem; font-weight: 800; color: #1e293b; }
.cd-comment-text { font-size: .83rem; color: #374151; line-height: 1.6; margin: 4px 0; }
.cd-delete-link { font-size: .72rem; color: #dc2626; text-decoration: none; }
.cd-delete-link:hover { text-decoration: underline; }

/* Sidebar */
.cd-sidebar { position: sticky; top: 60px; display: flex; flex-direction: column; gap: 16px; }
.cd-sidebar-card { background: #fff; border: 1.5px solid #e2e8f0; border-radius: 16px; padding: 20px; }
.cd-admin-card { background: #fafafa; border-color: #bfdbfe; }
.cd-sidebar-title { font-size: .88rem; font-weight: 900; color: #1e293b; margin-bottom: 14px; display: flex; align-items: center; }
.cd-qs-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
.cd-qs-item { text-align: center; padding: 12px; background: #f8fafc; border-radius: 10px; }
.cd-qs-val { font-size: 1.1rem; font-weight: 900; color: #1e293b; }
.cd-qs-lbl { font-size: .7rem; color: #64748b; margin-top: 2px; }

@media (max-width: 768px) {
    .cd-hero-inner { flex-direction: column; }
    .cd-hero-actions { flex-direction: row; flex-wrap: wrap; }
    .cd-sidebar { position: static; }
}
</style>

<script>
// Toggle edit panels inline
function cdEditToggle(id) {
    var el = document.getElementById(id);
    if (!el) return;
    el.style.display = el.style.display === 'none' ? 'block' : 'none';
}

// Sticky tab active state on scroll
(function() {
    var tabs = document.querySelectorAll('.cd-tab');
    var sections = document.querySelectorAll('.cd-section[id]');

    function setActive() {
        var scrollY = window.scrollY + 120;
        sections.forEach(function(sec) {
            if (scrollY >= sec.offsetTop && scrollY < sec.offsetTop + sec.offsetHeight) {
                tabs.forEach(function(t) {
                    t.classList.toggle('active', t.getAttribute('href') === '#' + sec.id);
                });
            }
        });
    }

    window.addEventListener('scroll', setActive);

    tabs.forEach(function(tab) {
        tab.addEventListener('click', function(e) {
            e.preventDefault();
            var target = document.querySelector(this.getAttribute('href'));
            if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });
}());
</script>