<?php /* application/views/admin/course_overview.php */ ?>

<div style="background:linear-gradient(135deg,#1a1a2e,#0f3460);color:#fff;padding:28px 0">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-2">
            <ol class="breadcrumb" style="background:none;padding:0">
                <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard') ?>" style="color:rgba(255,255,255,.5)">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="<?= base_url('admin/colleges') ?>" style="color:rgba(255,255,255,.5)">Colleges</a></li>
                <li class="breadcrumb-item active" style="color:rgba(255,255,255,.3)">Course Overview</li>
            </ol>
        </nav>
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h1 style="font-size:1.4rem;font-weight:900;margin-bottom:4px">
                    <i class="bi bi-mortarboard-fill me-2"></i>Course Overview
                </h1>
                <p style="opacity:.6;margin:0;font-size:.85rem"><?= html_escape($college['name']) ?></p>
            </div>
            <button type="button" class="btn" style="background:rgba(255,255,255,.12);color:#fff;border:1.5px solid rgba(255,255,255,.25);font-weight:700"
                    data-bs-toggle="modal" data-bs-target="#addCourseModal">
                <i class="bi bi-plus-circle me-2"></i>Add Course
            </button>
        </div>
    </div>
</div>

<div class="container py-4">
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle-fill me-2"></i><?= $this->session->flashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (empty($courses)): ?>
        <div class="text-center py-5">
            <i class="bi bi-mortarboard" style="font-size:3rem;color:#cbd5e1;display:block;margin-bottom:12px"></i>
            <h6 class="fw-700">No courses added yet</h6>
            <p class="text-muted small">Add course details like B.Tech, MBA, MBBS, etc.</p>
        </div>
    <?php else: ?>
        <div class="row g-3">
            <?php foreach ($courses as $c): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100" style="border-radius:14px;overflow:hidden">
                    <div style="background:linear-gradient(135deg,#1e3a5f,#2563eb);padding:16px 18px">
                        <h5 class="fw-900 text-white mb-0" style="font-size:.95rem"><?= html_escape($c['name']) ?></h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            <?php if (!empty($c['duration'])): ?>
                            <span class="badge bg-light text-dark fw-700" style="font-size:.75rem">
                                <i class="bi bi-clock me-1"></i><?= html_escape($c['duration']) ?>
                            </span>
                            <?php endif; ?>
                            <?php if (!empty($c['fees'])): ?>
                            <span class="badge" style="background:#dcfce7;color:#16a34a;font-size:.75rem;font-weight:700">
                                <i class="bi bi-currency-rupee me-1"></i>₹<?= number_format((float)$c['fees']) ?>
                            </span>
                            <?php endif; ?>
                            <?php if (!empty($c['seats'])): ?>
                            <span class="badge" style="background:#eff6ff;color:#2563eb;font-size:.75rem;font-weight:700">
                                <i class="bi bi-people me-1"></i><?= (int)$c['seats'] ?> Seats
                            </span>
                            <?php endif; ?>
                        </div>
                        <?php if (!empty($c['description'])): ?>
                        <p style="font-size:.82rem;color:#475569;line-height:1.6;margin-bottom:12px"><?= html_escape($c['description']) ?></p>
                        <?php endif; ?>
                        <a href="<?= base_url('admin/delete_course/' . (int)$c['id']) ?>"
                           class="btn btn-sm btn-outline-danger w-100"
                           onclick="return confirm('Delete this course?')">
                            <i class="bi bi-trash3 me-1"></i>Delete
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- ADD COURSE MODAL -->
<div class="modal fade" id="addCourseModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius:16px;overflow:hidden;border:0">
            <div class="modal-header" style="background:linear-gradient(135deg,#1a1a2e,#0f3460);color:#fff;border:0">
                <h5 class="modal-title fw-800"><i class="bi bi-plus-circle me-2"></i>Add Course</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('admin/insert_course/' . (int)$college['id']) ?>" method="post">
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-700 small text-uppercase text-muted">Course Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" placeholder="e.g. B.Tech Computer Science" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-700 small text-uppercase text-muted">Duration</label>
                            <input type="text" name="duration" class="form-control" placeholder="e.g. 4 Years">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-700 small text-uppercase text-muted">Annual Fees (₹)</label>
                            <input type="number" name="fees" class="form-control" placeholder="e.g. 150000">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-700 small text-uppercase text-muted">Total Seats</label>
                            <input type="number" name="seats" class="form-control" placeholder="e.g. 60">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-700 small text-uppercase text-muted">Description</label>
                            <textarea name="description" class="form-control" rows="3" placeholder="Course details, highlights, specializations..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary fw-800 px-4"><i class="bi bi-check-circle me-2"></i>Add Course</button>
                </div>
            </form>
        </div>
    </div>
</div>