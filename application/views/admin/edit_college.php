<?php /* application/views/admin/edit_college.php */ ?>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb" style="background:none;padding:0">
                    <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard') ?>">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?= base_url('admin/colleges') ?>">Colleges</a></li>
                    <li class="breadcrumb-item active">Edit College</li>
                </ol>
            </nav>

            <!-- Quick Action Links -->
            <div class="d-flex gap-2 mb-4 flex-wrap">
                <a href="<?= base_url('admin/latest_updates/' . (int)$college['id']) ?>"
                   class="btn btn-sm" style="background:#eff6ff;color:#2563eb;border:1.5px solid #bfdbfe;font-weight:700">
                    <i class="bi bi-newspaper me-1"></i>Manage Latest Updates
                </a>
                <a href="<?= base_url('admin/course_overview/' . (int)$college['id']) ?>"
                   class="btn btn-sm" style="background:#f0fdf4;color:#16a34a;border:1.5px solid #bbf7d0;font-weight:700">
                    <i class="bi bi-mortarboard me-1"></i>Manage Courses
                </a>
            </div>

            <div class="form-card" style="background:#fff;border-radius:16px;border:1.5px solid #e2e8f0;overflow:hidden;box-shadow:0 2px 12px rgba(0,0,0,.06)">
                <div class="form-card-header" style="background:linear-gradient(135deg,#1e3a5f,#2563eb);color:#fff;padding:22px 28px">
                    <h4 style="font-weight:900;margin:0"><i class="bi bi-pencil-fill me-2"></i>Edit College</h4>
                    <p style="opacity:.65;margin:4px 0 0;font-size:.85rem">Update details for: <strong><?= html_escape($college['name']) ?></strong></p>
                </div>
                <div style="padding:28px">
                    <form action="<?= base_url('admin/update_college/' . (int)$college['id']) ?>" method="post" enctype="multipart/form-data">

                        <!-- CURRENT IMAGE PREVIEW -->
                        <div class="mb-4">
                            <label class="form-label fw-700 small text-uppercase text-muted">College Image</label>
                            <?php if (!empty($college['image'])): ?>
                                <div class="mb-2">
                                    <img src="<?= base_url('assets/uploads/colleges/' . html_escape($college['image'])) ?>"
                                         alt="Current image"
                                         style="height:140px;width:260px;object-fit:cover;border-radius:10px;border:1.5px solid #e2e8f0">
                                    <p class="text-muted small mt-1">Current image — upload new to replace</p>
                                </div>
                            <?php else: ?>
                                <div style="height:100px;width:220px;background:#f1f5f9;border-radius:10px;border:1.5px dashed #cbd5e1;display:flex;align-items:center;justify-content:center;margin-bottom:8px">
                                    <span class="text-muted small">No image yet</span>
                                </div>
                            <?php endif; ?>
                            <input type="file" name="college_image" class="form-control" accept="image/jpeg,image/png,image/webp"
                                   id="editCollegeImg" onchange="previewEditImg(this)">
                            <img id="editImgPreview" src="" alt="" style="display:none;margin-top:8px;height:120px;width:220px;object-fit:cover;border-radius:10px;border:1.5px solid #e2e8f0">
                            <div class="form-text">JPG, PNG, WEBP — max 2 MB. Leave blank to keep current image.</div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label"><i class="bi bi-building"></i> College Name <span style="color:var(--primary)">*</span></label>
                            <input type="text" name="name" class="form-control form-control-lg"
                                   value="<?= html_escape($college['name']) ?>" required>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label"><i class="bi bi-geo-alt"></i> City <span style="color:var(--primary)">*</span></label>
                                <input type="text" name="city" class="form-control"
                                       value="<?= html_escape($college['city']) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label"><i class="bi bi-map"></i> State <span style="color:var(--primary)">*</span></label>
                                <input type="text" name="state" class="form-control"
                                       value="<?= html_escape($college['state']) ?>" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label"><i class="bi bi-grid-3x3-gap"></i> Category <span style="color:var(--primary)">*</span></label>
                            <select name="category" class="form-select" required>
                                <option value="">Select category</option>
                                <?php $cats = ['engineering','medical','management','arts','law','pharmacy'];
                                foreach ($cats as $cat): ?>
                                    <option value="<?= $cat ?>" <?= ($college['category'] == $cat) ? 'selected' : '' ?>>
                                        <?= ucfirst($cat === 'arts' ? 'Arts & Science' : $cat) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label"><i class="bi bi-mortarboard"></i> Branches</label>
                            <textarea name="branches" class="form-control" rows="2"><?= html_escape($college['branches'] ?? '') ?></textarea>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label"><i class="bi bi-currency-rupee"></i> Annual Fees (₹)</label>
                                <input type="number" name="fees" class="form-control"
                                       value="<?= html_escape($college['fees'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label"><i class="bi bi-star"></i> Rating (0–5)</label>
                                <input type="number" step="0.1" min="0" max="5" name="rating" class="form-control"
                                       value="<?= html_escape($college['rating'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label"><i class="bi bi-briefcase"></i> Placement Details</label>
                            <textarea name="placement" id="placement_editor" class="form-control" rows="5"><?= html_escape($college['placement'] ?? '') ?></textarea>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label"><i class="bi bi-trophy"></i> State Rank</label>
                                <input type="number" name="state_rank" class="form-control"
                                       value="<?= html_escape($college['state_rank'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label"><i class="bi bi-award"></i> National Rank</label>
                                <input type="number" name="national_rank" class="form-control"
                                       value="<?= html_escape($college['national_rank'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg fw-800">
                                <i class="bi bi-check-circle-fill me-2"></i>Update College
                            </button>
                            <a href="<?= base_url('admin/colleges') ?>" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left me-2"></i>Back to Colleges
                            </a>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
if (typeof CKEDITOR !== 'undefined') {
    CKEDITOR.replace('placement_editor', { height: 200 });
}
function previewEditImg(input) {
    if (input.files && input.files[0]) {
        const r = new FileReader();
        r.onload = e => {
            const img = document.getElementById('editImgPreview');
            img.src = e.target.result;
            img.style.display = 'block';
        };
        r.readAsDataURL(input.files[0]);
    }
}
</script>