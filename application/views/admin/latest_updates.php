<?php /* application/views/admin/latest_updates.php */ ?>

<div style="background:linear-gradient(135deg,#1a1a2e,#0f3460);color:#fff;padding:28px 0">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-2">
            <ol class="breadcrumb" style="background:none;padding:0">
                <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard') ?>" style="color:rgba(255,255,255,.5)">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="<?= base_url('admin/colleges') ?>" style="color:rgba(255,255,255,.5)">Colleges</a></li>
                <li class="breadcrumb-item active" style="color:rgba(255,255,255,.3)">Latest Updates</li>
            </ol>
        </nav>
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h1 style="font-size:1.4rem;font-weight:900;margin-bottom:4px">
                    <i class="bi bi-newspaper me-2"></i>Latest Updates
                </h1>
                <p style="opacity:.6;margin:0;font-size:.85rem"><?= html_escape($college['name']) ?></p>
            </div>
            <button type="button" class="btn" style="background:rgba(255,255,255,.12);color:#fff;border:1.5px solid rgba(255,255,255,.25);font-weight:700"
                    data-bs-toggle="modal" data-bs-target="#addUpdateModal">
                <i class="bi bi-plus-circle me-2"></i>Add Update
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

    <?php if (empty($updates)): ?>
        <div class="text-center py-5">
            <i class="bi bi-newspaper" style="font-size:3rem;color:#cbd5e1;display:block;margin-bottom:12px"></i>
            <h6 class="fw-700">No updates yet</h6>
            <p class="text-muted small">Add news, admission updates, or announcements for this college.</p>
        </div>
    <?php else: ?>
        <div class="row g-3">
            <?php foreach ($updates as $u): ?>
            <div class="col-12">
                <div class="card border-0 shadow-sm" style="border-radius:14px;overflow:hidden">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                            <div style="flex:1">
                                <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                                    <?php
                                    $typeColors = [
                                        'admission' => '#2563eb', 'event' => '#7c3aed',
                                        'result'    => '#16a34a', 'news'  => '#ea580c',
                                        'placement' => '#0891b2', 'other' => '#64748b',
                                    ];
                                    $tc = $typeColors[$u['update_type'] ?? 'other'] ?? '#64748b';
                                    ?>
                                    <span style="background:<?= $tc ?>1a;color:<?= $tc ?>;font-size:.7rem;font-weight:800;text-transform:uppercase;letter-spacing:.5px;padding:3px 10px;border-radius:50px;border:1px solid <?= $tc ?>33">
                                        <?= html_escape(ucfirst($u['update_type'] ?? 'news')) ?>
                                    </span>
                                    <span style="font-size:.75rem;color:#94a3b8">
                                        <i class="bi bi-clock me-1"></i><?= date('d M Y, h:i A', strtotime($u['created_at'])) ?>
                                    </span>
                                </div>
                                <h5 class="fw-800 mb-1" style="font-size:.95rem"><?= html_escape($u['title']) ?></h5>
                                <p style="font-size:.85rem;color:#475569;margin:0;line-height:1.6"><?= nl2br(html_escape($u['content'])) ?></p>
                            </div>
                            <a href="<?= base_url('admin/delete_update/' . (int)$u['id']) ?>"
                               class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('Delete this update?')">
                                <i class="bi bi-trash3"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- ADD UPDATE MODAL -->
<div class="modal fade" id="addUpdateModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius:16px;overflow:hidden;border:0">
            <div class="modal-header" style="background:linear-gradient(135deg,#1a1a2e,#0f3460);color:#fff;border:0">
                <h5 class="modal-title fw-800"><i class="bi bi-plus-circle me-2"></i>Add Latest Update</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('admin/insert_update/' . (int)$college['id']) ?>" method="post">
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-700 small text-uppercase text-muted">Update Type</label>
                            <select name="update_type" class="form-select" required>
                                <option value="news">News</option>
                                <option value="admission">Admission</option>
                                <option value="result">Result</option>
                                <option value="event">Event</option>
                                <option value="placement">Placement</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-700 small text-uppercase text-muted">Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" placeholder="e.g. Admissions Open 2026" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-700 small text-uppercase text-muted">Content <span class="text-danger">*</span></label>
                            <textarea name="content" class="form-control" rows="4" placeholder="Details about the update..." required></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary fw-800 px-4"><i class="bi bi-check-circle me-2"></i>Add Update</button>
                </div>
            </form>
        </div>
    </div>
</div>