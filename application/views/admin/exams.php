<?php /* application/views/admin/exams.php */ ?>

<div style="background:linear-gradient(135deg,#1a1a2e,#0f3460);color:#fff;padding:28px 0;margin-bottom:0">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h1 style="font-size:1.5rem;font-weight:900;margin-bottom:4px"><i class="bi bi-file-earmark-text-fill me-2"></i>Manage Exams</h1>
                <p style="opacity:.55;margin:0;font-size:.85rem">Add, edit and manage entrance exam listings</p>
            </div>
            <button type="button" class="btn" style="background:rgba(255,255,255,.12);color:#fff;border:1.5px solid rgba(255,255,255,.25);font-weight:700"
                    data-bs-toggle="modal" data-bs-target="#addExamModal">
                <i class="bi bi-plus-circle me-2"></i>Add New Exam
            </button>
        </div>
    </div>
</div>

<div class="container py-4">

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show mb-3">
            <i class="bi bi-check-circle-fill me-2"></i><?= $this->session->flashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row g-3">
        <?php if (empty($exams)): ?>
            <div class="col-12 text-center py-5">
                <i class="bi bi-file-earmark-text" style="font-size:3rem;color:#cbd5e1"></i>
                <p class="mt-3 text-muted">No exams added yet.</p>
            </div>
        <?php else: ?>
            <?php foreach ($exams as $e): ?>
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm" style="border-radius:14px;overflow:hidden">
                    <!-- Exam image -->
                    <?php if (!empty($e['image'])): ?>
                        <img src="<?= base_url('assets/uploads/exams/' . html_escape($e['image'])) ?>"
                             alt="<?= html_escape($e['name']) ?>"
                             style="height:140px;object-fit:cover;width:100%">
                    <?php else: ?>
                        <div style="height:140px;background:linear-gradient(135deg,#1e3a5f,#2563eb);display:flex;align-items:center;justify-content:center">
                            <i class="bi bi-file-earmark-text" style="font-size:2.5rem;color:rgba(255,255,255,.4)"></i>
                        </div>
                    <?php endif; ?>
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title fw-800 mb-0" style="font-size:.95rem"><?= html_escape($e['name']) ?></h5>
                            <span class="badge <?= $e['is_active'] ? 'bg-success' : 'bg-secondary' ?>">
                                <?= $e['is_active'] ? 'Active' : 'Inactive' ?>
                            </span>
                        </div>
                        <p class="text-muted mb-3" style="font-size:.8rem">Slug: <?= html_escape($e['slug']) ?></p>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-sm btn-primary flex-fill"
                                    onclick="editExam(<?= htmlspecialchars(json_encode($e)) ?>)">
                                <i class="bi bi-pencil me-1"></i>Edit
                            </button>
                            <a href="<?= base_url('admin/delete_exam/' . (int)$e['id']) ?>"
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Delete this exam?')">
                                <i class="bi bi-trash3"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<!-- ADD EXAM MODAL -->
<div class="modal fade" id="addExamModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="border-radius:16px;overflow:hidden;border:0">
            <div class="modal-header" style="background:linear-gradient(135deg,#1a1a2e,#0f3460);color:#fff;border:0">
                <h5 class="modal-title fw-800"><i class="bi bi-plus-circle me-2"></i>Add New Exam</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('admin/insert_exam') ?>" method="post" enctype="multipart/form-data">
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-700 small text-uppercase text-muted">Exam Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" placeholder="e.g. JEE Main" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-700 small text-uppercase text-muted">Slug <span class="text-danger">*</span></label>
                            <input type="text" name="slug" class="form-control" placeholder="e.g. jee-main" required>
                            <div class="form-text">URL-friendly identifier (auto-filled)</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-700 small text-uppercase text-muted">Full Name</label>
                            <input type="text" name="full_name" class="form-control" placeholder="e.g. Joint Entrance Examination Main">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-700 small text-uppercase text-muted">Conducting Body</label>
                            <input type="text" name="conducting_body" class="form-control" placeholder="e.g. NTA">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-700 small text-uppercase text-muted">Level</label>
                            <select name="exam_level" class="form-select">
                                <option value="">Select</option>
                                <option>National</option>
                                <option>State</option>
                                <option>University</option>
                                <option>Institute</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-700 small text-uppercase text-muted">Mode</label>
                            <select name="exam_mode" class="form-select">
                                <option value="">Select</option>
                                <option>Online (CBT)</option>
                                <option>Offline (Pen & Paper)</option>
                                <option>Both</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-700 small text-uppercase text-muted">Frequency</label>
                            <select name="frequency" class="form-select">
                                <option value="">Select</option>
                                <option>Once a Year</option>
                                <option>Twice a Year</option>
                                <option>Multiple Times</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-700 small text-uppercase text-muted">Official Website</label>
                            <input type="url" name="official_url" class="form-control" placeholder="https://...">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-700 small text-uppercase text-muted">Overview</label>
                            <textarea name="overview" class="form-control" rows="3" placeholder="Brief description of the exam..."></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-700 small text-uppercase text-muted">Eligibility</label>
                            <textarea name="eligibility" class="form-control" rows="3" placeholder="Eligibility criteria..."></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-700 small text-uppercase text-muted">Exam Pattern</label>
                            <textarea name="pattern" class="form-control" rows="3" placeholder="Pattern details..."></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-700 small text-uppercase text-muted">Syllabus</label>
                            <textarea name="syllabus" class="form-control" rows="3" placeholder="Key topics..."></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-700 small text-uppercase text-muted">Important Dates</label>
                            <textarea name="important_dates" class="form-control" rows="3" placeholder="Registration, exam, result dates..."></textarea>
                        </div>
                        <!-- IMAGE UPLOAD -->
                        <div class="col-12">
                            <label class="form-label fw-700 small text-uppercase text-muted">Exam Logo / Banner Image</label>
                            <div style="border:2px dashed #cbd5e1;border-radius:12px;padding:20px;text-align:center;background:#f8fafc;cursor:pointer"
                                 onclick="document.getElementById('examImg').click()">
                                <i class="bi bi-image" style="font-size:1.8rem;color:#94a3b8;display:block;margin-bottom:8px"></i>
                                <p style="font-size:.82rem;color:#94a3b8;margin:0">Click to upload image (JPG, PNG, WEBP — max 2MB)</p>
                                <p id="examImgName" style="font-size:.78rem;color:#2563eb;margin-top:6px;display:none"></p>
                            </div>
                            <input type="file" id="examImg" name="exam_image" accept="image/*" style="display:none"
                                   onchange="document.getElementById('examImgName').textContent=this.files[0].name;document.getElementById('examImgName').style.display='block'">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-700 small text-uppercase text-muted">Status</label>
                            <select name="is_active" class="form-select">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary fw-800 px-4">
                        <i class="bi bi-check-circle me-2"></i>Add Exam
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- EDIT EXAM MODAL -->
<div class="modal fade" id="editExamModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="border-radius:16px;overflow:hidden;border:0">
            <div class="modal-header" style="background:linear-gradient(135deg,#1e3a5f,#2563eb);color:#fff;border:0">
                <h5 class="modal-title fw-800"><i class="bi bi-pencil me-2"></i>Edit Exam</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="editExamForm" action="" method="post" enctype="multipart/form-data">
                <div class="modal-body p-4">
                    <input type="hidden" name="exam_id" id="edit_exam_id">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-700 small">Exam Name</label>
                            <input type="text" name="name" id="edit_name" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-700 small">Slug</label>
                            <input type="text" name="slug" id="edit_slug" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-700 small">Overview</label>
                            <textarea name="overview" id="edit_overview" class="form-control" rows="3"></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-700 small">Eligibility</label>
                            <textarea name="eligibility" id="edit_eligibility" class="form-control" rows="3"></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-700 small">Exam Pattern</label>
                            <textarea name="pattern" id="edit_pattern" class="form-control" rows="3"></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-700 small">Syllabus</label>
                            <textarea name="syllabus" id="edit_syllabus" class="form-control" rows="3"></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-700 small">Important Dates</label>
                            <textarea name="important_dates" id="edit_important_dates" class="form-control" rows="3"></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-700 small">Official URL</label>
                            <input type="url" name="official_url" id="edit_official_url" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-700 small">Update Image (leave blank to keep current)</label>
                            <input type="file" name="exam_image" class="form-control" accept="image/*">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-700 small">Status</label>
                            <select name="is_active" id="edit_is_active" class="form-select">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary fw-800 px-4">
                        <i class="bi bi-check-circle me-2"></i>Update Exam
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Auto-fill slug from name
document.querySelector('input[name="name"]')?.addEventListener('input', function() {
    const slugField = document.querySelector('input[name="slug"]');
    if (slugField) {
        slugField.value = this.value.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
    }
});

function editExam(exam) {
    document.getElementById('edit_exam_id').value     = exam.id;
    document.getElementById('edit_name').value        = exam.name     || '';
    document.getElementById('edit_slug').value        = exam.slug     || '';
    document.getElementById('edit_overview').value    = exam.overview || '';
    document.getElementById('edit_eligibility').value = exam.eligibility    || '';
    document.getElementById('edit_pattern').value     = exam.pattern        || '';
    document.getElementById('edit_syllabus').value    = exam.syllabus       || '';
    document.getElementById('edit_important_dates').value = exam.important_dates || '';
    document.getElementById('edit_official_url').value    = exam.official_url    || '';
    document.getElementById('edit_is_active').value  = exam.is_active;
    document.getElementById('editExamForm').action   = '<?= base_url('admin/update_exam/') ?>' + exam.id;
    new bootstrap.Modal(document.getElementById('editExamModal')).show();
}
</script>