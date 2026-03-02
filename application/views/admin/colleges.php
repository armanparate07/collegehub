<?php /* application/views/admin/colleges.php */ ?>

<div style="background:linear-gradient(135deg,#1a1a2e,#0f3460);color:#fff;padding:24px 0;margin-bottom:0">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h1 style="font-size:1.4rem;font-weight:900;margin-bottom:4px"><i class="bi bi-buildings me-2"></i>Manage Colleges</h1>
                <p style="opacity:.55;margin:0;font-size:.84rem"><?= count($colleges) ?> total colleges in database</p>
            </div>
            <div class="d-flex gap-2">
                <a href="<?= base_url('admin/add-college') ?>" class="btn btn-sm btn-warning fw-800">
                    <i class="bi bi-plus-circle me-1"></i>Add College
                </a>
                <a href="<?= base_url('admin/export-colleges') ?>" class="btn btn-sm" style="background:rgba(255,255,255,.1);color:#fff;border:1px solid rgba(255,255,255,.2)">
                    <i class="bi bi-download me-1"></i>Export
                </a>
            </div>
        </div>
    </div>
</div>

<div class="container py-4">

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle-fill me-2"></i><?= $this->session->flashdata('success') ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>

    <!-- Legend for Featured -->
    <div class="alert alert-info d-flex align-items-center gap-2 py-2 mb-3" style="font-size:.83rem">
        <i class="bi bi-star-fill text-warning me-1"></i>
        <span>Click the <strong>⭐ star</strong> button to toggle a college's appearance on the <strong>Home Page</strong>. Starred colleges appear in the featured section.</span>
    </div>

    <div class="table-responsive" style="border-radius:14px;overflow:hidden;border:1.5px solid #e2e8f0;box-shadow:0 2px 8px rgba(0,0,0,.05)">
        <table class="table table-hover mb-0" style="font-size:.85rem">
            <thead style="background:#f8fafc">
                <tr>
                    <th style="padding:12px 16px;font-weight:800;color:#64748b;font-size:.72rem;text-transform:uppercase;letter-spacing:.3px;border-bottom:1.5px solid #e2e8f0">ID</th>
                    <th style="padding:12px 16px;font-weight:800;color:#64748b;font-size:.72rem;text-transform:uppercase;letter-spacing:.3px;border-bottom:1.5px solid #e2e8f0">Image</th>
                    <th style="padding:12px 16px;font-weight:800;color:#64748b;font-size:.72rem;text-transform:uppercase;letter-spacing:.3px;border-bottom:1.5px solid #e2e8f0">College</th>
                    <th style="padding:12px 16px;font-weight:800;color:#64748b;font-size:.72rem;text-transform:uppercase;letter-spacing:.3px;border-bottom:1.5px solid #e2e8f0">Location</th>
                    <th style="padding:12px 16px;font-weight:800;color:#64748b;font-size:.72rem;text-transform:uppercase;letter-spacing:.3px;border-bottom:1.5px solid #e2e8f0">Category</th>
                    <th style="padding:12px 16px;font-weight:800;color:#64748b;font-size:.72rem;text-transform:uppercase;letter-spacing:.3px;border-bottom:1.5px solid #e2e8f0;text-align:center">Status</th>
                    <th style="padding:12px 16px;font-weight:800;color:#64748b;font-size:.72rem;text-transform:uppercase;letter-spacing:.3px;border-bottom:1.5px solid #e2e8f0;text-align:center">Featured</th>
                    <th style="padding:12px 16px;font-weight:800;color:#64748b;font-size:.72rem;text-transform:uppercase;letter-spacing:.3px;border-bottom:1.5px solid #e2e8f0">Posted By</th>
                    <th style="padding:12px 16px;font-weight:800;color:#64748b;font-size:.72rem;text-transform:uppercase;letter-spacing:.3px;border-bottom:1.5px solid #e2e8f0">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($colleges)): ?>
                <tr><td colspan="9" class="text-center py-5 text-muted">No colleges found.</td></tr>
            <?php endif; ?>
            <?php foreach ($colleges as $c): ?>
                <tr>
                    <td style="padding:12px 16px;color:#94a3b8;font-weight:700"><?= (int)$c['id'] ?></td>
                    <td style="padding:8px 16px">
                        <?php if (!empty($c['image'])): ?>
                            <img src="<?= base_url('assets/uploads/colleges/' . html_escape($c['image'])) ?>"
                                 alt="" style="width:52px;height:40px;object-fit:cover;border-radius:8px;border:1.5px solid #e2e8f0">
                        <?php else: ?>
                            <div style="width:52px;height:40px;background:#f1f5f9;border-radius:8px;border:1.5px solid #e2e8f0;display:flex;align-items:center;justify-content:center;color:#cbd5e1">
                                <i class="bi bi-building" style="font-size:.9rem"></i>
                            </div>
                        <?php endif; ?>
                    </td>
                    <td style="padding:12px 16px">
                        <div style="font-weight:800;color:#1e293b;max-width:200px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis"><?= html_escape($c['name']) ?></div>
                        <?php if (!empty($c['rating'])): ?>
                        <div style="font-size:.72rem;color:#f59e0b"><i class="bi bi-star-fill me-1"></i><?= number_format((float)$c['rating'],1) ?>/5</div>
                        <?php endif; ?>
                    </td>
                    <td style="padding:12px 16px;color:#475569"><?= html_escape($c['city'] ?? '') ?>, <?= html_escape($c['state'] ?? '') ?></td>
                    <td style="padding:12px 16px">
                        <span style="background:#eff6ff;color:#2563eb;border-radius:50px;padding:3px 10px;font-size:.72rem;font-weight:800;text-transform:capitalize">
                            <?= html_escape($c['category'] ?? 'N/A') ?>
                        </span>
                    </td>
                    <td style="padding:12px 16px;text-align:center">
                        <?php if ($c['is_verified']): ?>
                            <span style="background:#dcfce7;color:#16a34a;border-radius:50px;padding:3px 10px;font-size:.72rem;font-weight:800"><i class="bi bi-check-circle-fill me-1"></i>Verified</span>
                        <?php else: ?>
                            <span style="background:#fef9c3;color:#854d0e;border-radius:50px;padding:3px 10px;font-size:.72rem;font-weight:800"><i class="bi bi-clock me-1"></i>Pending</span>
                        <?php endif; ?>
                    </td>
                    <td style="padding:12px 16px;text-align:center">
                        <!-- FEATURED TOGGLE BUTTON -->
                        <a href="<?= base_url('admin/toggle_featured/' . (int)$c['id']) ?>"
                           title="<?= $c['is_featured'] ? 'Remove from homepage' : 'Add to homepage' ?>"
                           style="text-decoration:none"
                           onclick="return confirm('<?= $c['is_featured'] ? 'Remove this college from homepage?' : 'Add this college to homepage featured section?' ?>')">
                            <?php if (!empty($c['is_featured'])): ?>
                                <span style="background:#fef9c3;color:#d97706;border-radius:8px;padding:5px 10px;font-size:.78rem;font-weight:800;display:inline-flex;align-items:center;gap:4px;border:1.5px solid #fde047">
                                    <i class="bi bi-star-fill"></i> Featured
                                </span>
                            <?php else: ?>
                                <span style="background:#f8fafc;color:#94a3b8;border-radius:8px;padding:5px 10px;font-size:.78rem;font-weight:700;display:inline-flex;align-items:center;gap:4px;border:1.5px solid #e2e8f0">
                                    <i class="bi bi-star"></i> Set Featured
                                </span>
                            <?php endif; ?>
                        </a>
                    </td>
                    <td style="padding:12px 16px;color:#64748b;font-size:.8rem"><?= html_escape($c['posted_by_name'] ?? 'N/A') ?></td>
                    <td style="padding:12px 16px">
                        <div class="d-flex gap-1 flex-wrap">
                            <a href="<?= base_url('colleges/detail/' . (int)$c['id']) ?>" class="btn btn-sm" style="background:#eff6ff;color:#2563eb;border:1px solid #bfdbfe;font-weight:700;font-size:.72rem" target="_blank">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="<?= base_url('admin/edit_college/' . (int)$c['id']) ?>" class="btn btn-sm" style="background:#fef9c3;color:#854d0e;border:1px solid #fde047;font-weight:700;font-size:.72rem">
                                <i class="bi bi-pencil-fill"></i>
                            </a>
                            <?php if (!$c['is_verified']): ?>
                            <a href="<?= base_url('admin/verify_college/' . (int)$c['id']) ?>" class="btn btn-sm" style="background:#dcfce7;color:#16a34a;border:1px solid #86efac;font-weight:700;font-size:.72rem" onclick="return confirm('Verify this college?')">
                                <i class="bi bi-check-lg"></i>
                            </a>
                            <?php endif; ?>
                            <a href="<?= base_url('admin/delete-college/' . (int)$c['id']) ?>" class="btn btn-sm" style="background:#fee2e2;color:#dc2626;border:1px solid #fca5a5;font-weight:700;font-size:.72rem" onclick="return confirm('Permanently delete this college?')">
                                <i class="bi bi-trash3-fill"></i>
                            </a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>