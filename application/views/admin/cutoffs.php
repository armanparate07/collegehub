<?php /* application/views/admin/cutoffs.php */ ?>

<div style="background:linear-gradient(135deg,#1a1a2e,#0f3460);color:#fff;padding:28px 0">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h1 style="font-size:1.5rem;font-weight:900;margin-bottom:4px"><i class="bi bi-graph-down-arrow me-2"></i>Cutoff Data</h1>
                <p style="opacity:.55;margin:0;font-size:.85rem">Manage college-wise cutoff scores per exam and category</p>
            </div>
            <button type="button" class="btn" style="background:rgba(255,255,255,.12);color:#fff;border:1.5px solid rgba(255,255,255,.25);font-weight:700"
                    data-bs-toggle="modal" data-bs-target="#addCutoffModal">
                <i class="bi bi-plus-circle me-2"></i>Add Cutoff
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

    <!-- Filter Bar -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius:14px">
        <div class="card-body p-3">
            <form method="get" action="<?= base_url('admin/cutoffs') ?>" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-700 text-uppercase text-muted mb-1">Filter by Exam</label>
                    <select name="exam_id" class="form-select form-select-sm">
                        <option value="">All Exams</option>
                        <?php foreach ($exams as $ex): ?>
                            <option value="<?= $ex['id'] ?>" <?= (isset($_GET['exam_id']) && $_GET['exam_id'] == $ex['id']) ? 'selected' : '' ?>>
                                <?= html_escape($ex['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-700 text-uppercase text-muted mb-1">Category</label>
                    <select name="category" class="form-select form-select-sm">
                        <option value="">All Categories</option>
                        <option value="general"  <?= (($_GET['category'] ?? '') == 'general')  ? 'selected':'' ?>>General</option>
                        <option value="obc"      <?= (($_GET['category'] ?? '') == 'obc')      ? 'selected':'' ?>>OBC</option>
                        <option value="sc"       <?= (($_GET['category'] ?? '') == 'sc')       ? 'selected':'' ?>>SC</option>
                        <option value="st"       <?= (($_GET['category'] ?? '') == 'st')       ? 'selected':'' ?>>ST</option>
                        <option value="ews"      <?= (($_GET['category'] ?? '') == 'ews')      ? 'selected':'' ?>>EWS</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary btn-sm w-100"><i class="bi bi-funnel me-1"></i>Filter</button>
                </div>
                <div class="col-md-2">
                    <a href="<?= base_url('admin/cutoffs') ?>" class="btn btn-outline-secondary btn-sm w-100">Clear</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Cutoffs Table -->
    <div class="card border-0 shadow-sm" style="border-radius:14px;overflow:hidden">
        <div class="card-body p-0">
            <?php if (empty($cutoffs)): ?>
                <div class="text-center py-5">
                    <i class="bi bi-graph-down-arrow" style="font-size:3rem;color:#cbd5e1;display:block;margin-bottom:12px"></i>
                    <h6 class="fw-700">No cutoff data found</h6>
                    <p class="text-muted small">Add cutoff scores to help students with the predictor tool.</p>
                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addCutoffModal">
                        <i class="bi bi-plus-circle me-1"></i>Add First Cutoff
                    </button>
                </div>
            <?php else: ?>
            <div style="overflow-x:auto">
                <table class="table table-hover mb-0" style="font-size:.85rem">
                    <thead style="background:#f8fafc">
                        <tr>
                            <th style="padding:12px 16px">#</th>
                            <th>College</th>
                            <th>Course</th>
                            <th>Exam</th>
                            <th>Category</th>
                            <th>Cutoff Score</th>
                            <th>Year</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cutoffs as $c): ?>
                        <tr>
                            <td style="padding:12px 16px;color:#94a3b8"><?= (int)$c['id'] ?></td>
                            <td>
                                <div class="fw-700"><?= html_escape($c['college_name'] ?? 'N/A') ?></div>
                                <div class="text-muted" style="font-size:.75rem"><?= html_escape($c['city'] ?? '') ?>, <?= html_escape($c['state'] ?? '') ?></div>
                            </td>
                            <td><?= html_escape($c['course_name'] ?? '—') ?></td>
                            <td><span class="badge bg-primary"><?= html_escape($c['exam_name'] ?? 'N/A') ?></span></td>
                            <td>
                                <span class="badge" style="background:<?= ['general'=>'#0f172a','obc'=>'#7c3aed','sc'=>'#dc2626','st'=>'#ea580c','ews'=>'#16a34a'][$c['category']] ?? '#64748b' ?>">
                                    <?= strtoupper(html_escape($c['category'])) ?>
                                </span>
                            </td>
                            <td><strong><?= html_escape($c['cutoff_score']) ?></strong></td>
                            <td><?= html_escape($c['year'] ?? date('Y')) ?></td>
                            <td>
                                <div class="d-flex gap-1">
                                    <button class="btn btn-sm btn-outline-primary" onclick="editCutoff(<?= htmlspecialchars(json_encode($c)) ?>)" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <a href="<?= base_url('admin/delete_cutoff/' . (int)$c['id']) ?>"
                                       class="btn btn-sm btn-outline-danger"
                                       onclick="return confirm('Delete this cutoff?')" title="Delete">
                                        <i class="bi bi-trash3"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <?php if (!empty($pagination)): ?>
        <div class="mt-4"><?= $pagination ?></div>
    <?php endif; ?>
</div>

<!-- ADD CUTOFF MODAL -->
<div class="modal fade" id="addCutoffModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius:16px;overflow:hidden;border:0">
            <div class="modal-header" style="background:linear-gradient(135deg,#1a1a2e,#0f3460);color:#fff;border:0">
                <h5 class="modal-title fw-800"><i class="bi bi-plus-circle me-2"></i>Add Cutoff Data</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('admin/insert_cutoff') ?>" method="post">
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-700 small text-uppercase text-muted">College <span class="text-danger">*</span></label>
                            <select name="college_id" class="form-select" required>
                                <option value="">Select College</option>
                                <?php foreach ($colleges as $col): ?>
                                    <option value="<?= (int)$col['id'] ?>"><?= html_escape($col['name']) ?> — <?= html_escape($col['city']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-700 small text-uppercase text-muted">Course (optional)</label>
                            <select name="course_id" class="form-select">
                                <option value="">All Courses / General</option>
                                <?php foreach ($courses as $cr): ?>
                                    <option value="<?= (int)$cr['id'] ?>"><?= html_escape($cr['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-700 small text-uppercase text-muted">Exam <span class="text-danger">*</span></label>
                            <select name="exam_id" class="form-select" required>
                                <option value="">Select Exam</option>
                                <?php foreach ($exams as $ex): ?>
                                    <option value="<?= (int)$ex['id'] ?>"><?= html_escape($ex['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-700 small text-uppercase text-muted">Category <span class="text-danger">*</span></label>
                            <select name="category" class="form-select" required>
                                <option value="general">General</option>
                                <option value="obc">OBC</option>
                                <option value="sc">SC</option>
                                <option value="st">ST</option>
                                <option value="ews">EWS</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-700 small text-uppercase text-muted">Cutoff Score <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="cutoff_score" class="form-control" placeholder="e.g. 90.5" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-700 small text-uppercase text-muted">Year</label>
                            <input type="number" name="year" class="form-control" value="<?= date('Y') ?>" min="2010" max="<?= date('Y') + 1 ?>">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary fw-800 px-4"><i class="bi bi-check-circle me-2"></i>Add Cutoff</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- EDIT CUTOFF MODAL -->
<div class="modal fade" id="editCutoffModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius:16px;overflow:hidden;border:0">
            <div class="modal-header" style="background:linear-gradient(135deg,#1e3a5f,#2563eb);color:#fff;border:0">
                <h5 class="modal-title fw-800"><i class="bi bi-pencil me-2"></i>Edit Cutoff</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="editCutoffForm" method="post">
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-700 small">College</label>
                            <select name="college_id" id="ec_college_id" class="form-select" required>
                                <?php foreach ($colleges as $col): ?>
                                    <option value="<?= (int)$col['id'] ?>"><?= html_escape($col['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-700 small">Exam</label>
                            <select name="exam_id" id="ec_exam_id" class="form-select" required>
                                <?php foreach ($exams as $ex): ?>
                                    <option value="<?= (int)$ex['id'] ?>"><?= html_escape($ex['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-700 small">Category</label>
                            <select name="category" id="ec_category" class="form-select" required>
                                <option value="general">General</option>
                                <option value="obc">OBC</option>
                                <option value="sc">SC</option>
                                <option value="st">ST</option>
                                <option value="ews">EWS</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-700 small">Cutoff Score</label>
                            <input type="number" step="0.01" name="cutoff_score" id="ec_score" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-700 small">Year</label>
                            <input type="number" name="year" id="ec_year" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary fw-800 px-4"><i class="bi bi-check-circle me-2"></i>Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editCutoff(c) {
    document.getElementById('ec_college_id').value = c.college_id;
    document.getElementById('ec_exam_id').value    = c.exam_id;
    document.getElementById('ec_category').value   = c.category;
    document.getElementById('ec_score').value      = c.cutoff_score;
    document.getElementById('ec_year').value       = c.year || '';
    document.getElementById('editCutoffForm').action = '<?= base_url('admin/update_cutoff/') ?>' + c.id;
    new bootstrap.Modal(document.getElementById('editCutoffModal')).show();
}
</script>