<?php /* application/views/exams/detail.php */ ?>

<div style="background:linear-gradient(135deg,#0f172a,#1e3a5f);color:#fff;padding:40px 0;margin-bottom:0">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb" style="background:none;padding:0">
                <li class="breadcrumb-item"><a href="<?= base_url() ?>" style="color:rgba(255,255,255,.5)">Home</a></li>
                <li class="breadcrumb-item"><a href="<?= base_url('exams') ?>" style="color:rgba(255,255,255,.5)">Exams</a></li>
                <li class="breadcrumb-item active" style="color:rgba(255,255,255,.3)"><?= html_escape($exam['name'] ?? 'Exam Detail') ?></li>
            </ol>
        </nav>
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <?php if (!empty($exam['image'])): ?>
                <img src="<?= base_url('assets/uploads/exams/' . html_escape($exam['image'])) ?>"
                     alt="<?= html_escape($exam['name']) ?>"
                     style="width:70px;height:70px;border-radius:14px;object-fit:cover;border:2px solid rgba(255,255,255,.2)">
            <?php else: ?>
                <div style="width:70px;height:70px;background:rgba(255,255,255,.1);border-radius:14px;display:flex;align-items:center;justify-content:center;border:2px solid rgba(255,255,255,.15)">
                    <i class="bi bi-file-earmark-text" style="font-size:1.8rem;color:rgba(255,255,255,.6)"></i>
                </div>
            <?php endif; ?>
            <div>
                <h1 style="font-size:1.8rem;font-weight:900;margin-bottom:4px"><?= html_escape($exam['name'] ?? 'Exam Detail') ?></h1>
                <?php if (!empty($exam['full_name'])): ?>
                    <p style="opacity:.6;margin:0;font-size:.9rem"><?= html_escape($exam['full_name']) ?></p>
                <?php endif; ?>
            </div>
            <?php if (!empty($exam['official_url'])): ?>
            <div class="ms-auto">
                <a href="<?= html_escape($exam['official_url']) ?>" target="_blank" rel="noopener"
                   class="btn" style="background:rgba(255,255,255,.12);color:#fff;border:1.5px solid rgba(255,255,255,.25);font-weight:700">
                    <i class="bi bi-box-arrow-up-right me-2"></i>Official Website
                </a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="row g-4">

        <!-- MAIN CONTENT -->
        <div class="col-lg-8">

            <?php if (!empty($exam['overview'])): ?>
            <div class="exam-section-card mb-4">
                <div class="exam-sec-hdr"><i class="bi bi-info-circle-fill me-2 text-primary"></i>Overview</div>
                <div class="exam-sec-body"><?= nl2br(html_escape($exam['overview'])) ?></div>
            </div>
            <?php endif; ?>

            <?php if (!empty($exam['eligibility'])): ?>
            <div class="exam-section-card mb-4">
                <div class="exam-sec-hdr"><i class="bi bi-person-check-fill me-2 text-success"></i>Eligibility Criteria</div>
                <div class="exam-sec-body"><?= nl2br(html_escape($exam['eligibility'])) ?></div>
            </div>
            <?php endif; ?>

            <?php if (!empty($exam['pattern'])): ?>
            <div class="exam-section-card mb-4">
                <div class="exam-sec-hdr"><i class="bi bi-journal-text me-2 text-warning"></i>Exam Pattern</div>
                <div class="exam-sec-body"><?= nl2br(html_escape($exam['pattern'])) ?></div>
            </div>
            <?php endif; ?>

            <?php if (!empty($exam['syllabus'])): ?>
            <div class="exam-section-card mb-4">
                <div class="exam-sec-hdr"><i class="bi bi-book-fill me-2 text-info"></i>Syllabus</div>
                <div class="exam-sec-body"><?= nl2br(html_escape($exam['syllabus'])) ?></div>
            </div>
            <?php endif; ?>

            <?php if (!empty($exam['important_dates'])): ?>
            <div class="exam-section-card mb-4">
                <div class="exam-sec-hdr"><i class="bi bi-calendar-event-fill me-2 text-danger"></i>Important Dates</div>
                <div class="exam-sec-body"><?= nl2br(html_escape($exam['important_dates'])) ?></div>
            </div>
            <?php endif; ?>

            <?php
            // Show message if all detail fields are empty (DB columns may not exist yet)
            $hasContent = !empty($exam['overview']) || !empty($exam['eligibility']) ||
                          !empty($exam['pattern'])  || !empty($exam['syllabus'])    ||
                          !empty($exam['important_dates']);
            if (!$hasContent):
            ?>
            <div class="alert alert-info">
                <i class="bi bi-info-circle-fill me-2"></i>
                Detailed information for this exam has not been added yet.
                <?php if ($this->session->userdata('role') === 'admin'): ?>
                    <a href="<?= base_url('admin/edit_exam/' . (int)$exam['id']) ?>">Add details from Admin Panel.</a>
                <?php endif; ?>
            </div>
            <?php endif; ?>

        </div>

        <!-- SIDEBAR -->
        <div class="col-lg-4">

            <div class="exam-section-card mb-4" style="position:sticky;top:20px">
                <div class="exam-sec-hdr"><i class="bi bi-link-45deg me-2"></i>Quick Info</div>
                <div class="exam-sec-body" style="padding:0">
                    <table class="table table-sm mb-0" style="font-size:.85rem">
                        <tbody>
                            <?php if (!empty($exam['conducting_body'])): ?>
                            <tr><td class="fw-700 text-muted" style="width:45%">Conducting Body</td><td><?= html_escape($exam['conducting_body']) ?></td></tr>
                            <?php endif; ?>
                            <?php if (!empty($exam['exam_level'])): ?>
                            <tr><td class="fw-700 text-muted">Level</td><td><?= html_escape($exam['exam_level']) ?></td></tr>
                            <?php endif; ?>
                            <?php if (!empty($exam['exam_mode'])): ?>
                            <tr><td class="fw-700 text-muted">Mode</td><td><?= html_escape($exam['exam_mode']) ?></td></tr>
                            <?php endif; ?>
                            <?php if (!empty($exam['frequency'])): ?>
                            <tr><td class="fw-700 text-muted">Frequency</td><td><?= html_escape($exam['frequency']) ?></td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <?php if (!empty($exam['official_url'])): ?>
                <div style="padding:14px 16px;border-top:1.5px solid #f1f5f9">
                    <a href="<?= html_escape($exam['official_url']) ?>" target="_blank" rel="noopener"
                       class="btn btn-primary w-100" style="font-weight:700">
                        <i class="bi bi-globe2 me-2"></i>Visit Official Site
                    </a>
                </div>
                <?php endif; ?>
            </div>

            <div class="text-center">
                <a href="<?= base_url('predictor') ?>" class="btn btn-outline-success w-100 mb-2" style="font-weight:700">
                    <i class="bi bi-graph-up me-2"></i>Check Eligibility
                </a>
                <a href="<?= base_url('exams') ?>" class="btn btn-outline-secondary w-100" style="font-weight:700">
                    <i class="bi bi-arrow-left me-2"></i>All Exams
                </a>
            </div>

        </div>
    </div>
</div>

<style>
.exam-section-card { background:#fff; border:1.5px solid #e2e8f0; border-radius:14px; overflow:hidden; box-shadow:0 2px 6px rgba(0,0,0,.04) }
.exam-sec-hdr { padding:14px 18px; background:#f8fafc; border-bottom:1.5px solid #f1f5f9; font-weight:800; font-size:.9rem; color:#1e293b; display:flex; align-items:center }
.exam-sec-body { padding:18px; font-size:.9rem; color:#374151; line-height:1.8 }
</style>