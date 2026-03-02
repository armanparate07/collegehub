<?php /* application/views/admin/dashboard.php */ ?>

<style>
/* ===== ADMIN SHELL ===== */
.admin-shell { display:flex; min-height:calc(100vh - 80px); background:#f1f5f9 }

/* ===== SIDEBAR ===== */
.admin-sidebar {
    width:230px;
    flex-shrink:0;
    background:linear-gradient(180deg,#0f172a 0%,#1e3a5f 100%);
    padding:28px 0;
    position:sticky;
    top:0;
    height:100vh;
    overflow-y:auto;
}
.sidebar-brand {
    padding:0 20px 24px;
    border-bottom:1px solid rgba(255,255,255,.08);
    margin-bottom:12px;
}
.sidebar-brand-text {
    font-size:.82rem;
    font-weight:800;
    text-transform:uppercase;
    letter-spacing:1.2px;
    color:rgba(255,255,255,.4);
}
.sidebar-nav-item {
    display:flex;
    align-items:center;
    gap:10px;
    padding:11px 20px;
    font-size:.85rem;
    font-weight:600;
    color:rgba(255,255,255,.55);
    text-decoration:none;
    transition:.15s;
    border-left:3px solid transparent;
}
.sidebar-nav-item:hover {
    background:rgba(255,255,255,.07);
    color:#fff;
    border-left-color:rgba(255,255,255,.2);
}
.sidebar-nav-item.active {
    background:rgba(59,130,246,.2);
    color:#93c5fd;
    border-left-color:#3b82f6;
}
.sidebar-nav-item i { font-size:1rem; width:18px; text-align:center }
.sidebar-section-label {
    padding:14px 20px 6px;
    font-size:.65rem;
    font-weight:800;
    text-transform:uppercase;
    letter-spacing:1.4px;
    color:rgba(255,255,255,.25);
}

/* ===== MAIN AREA ===== */
.admin-main { flex:1; overflow:hidden }
.admin-topbar {
    background:linear-gradient(135deg,#0f172a 0%,#1e3a5f 60%,#0f3460 100%);
    color:#fff;
    padding:28px 32px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    flex-wrap:wrap;
    gap:16px;
}
.admin-breadcrumb { display:flex; align-items:center; gap:6px; margin-bottom:8px }
.admin-breadcrumb a { color:rgba(255,255,255,.45); font-size:.78rem; text-decoration:none }
.admin-breadcrumb span { color:rgba(255,255,255,.25); font-size:.78rem }
.admin-page-title { font-size:1.6rem; font-weight:900; margin:0; letter-spacing:-.3px }
.admin-page-sub { opacity:.55; font-size:.85rem; margin:4px 0 0 }

/* ===== STAT CARDS ===== */
.stat-card {
    background:#fff;
    border-radius:16px;
    padding:20px 22px;
    display:flex;
    align-items:center;
    gap:16px;
    border:1.5px solid #e2e8f0;
    box-shadow:0 2px 6px rgba(0,0,0,.04);
    transition:.2s;
}
.stat-card:hover { box-shadow:0 6px 20px rgba(0,0,0,.08); transform:translateY(-2px) }
.stat-icon {
    width:52px; height:52px;
    border-radius:14px;
    display:flex; align-items:center; justify-content:center;
    font-size:1.3rem;
    flex-shrink:0;
}
.stat-icon.blue  { background:#eff6ff; color:#2563eb }
.stat-icon.green { background:#f0fdf4; color:#16a34a }
.stat-icon.amber { background:#fffbeb; color:#d97706 }
.stat-icon.red   { background:#fef2f2; color:#dc2626 }
.stat-num { font-size:1.9rem; font-weight:900; color:#0f172a; line-height:1 }
.stat-label { font-size:.78rem; color:#64748b; font-weight:600; margin-top:4px; text-transform:uppercase; letter-spacing:.3px }

/* ===== TABLE CARD ===== */
.admin-table-card {
    background:#fff;
    border-radius:16px;
    border:1.5px solid #e2e8f0;
    overflow:hidden;
    box-shadow:0 2px 6px rgba(0,0,0,.04);
    margin-bottom:20px;
}
.admin-table-card thead th {
    background:#f8fafc;
    font-size:.72rem;
    font-weight:800;
    text-transform:uppercase;
    letter-spacing:.5px;
    color:#64748b;
    padding:12px 16px;
    border-bottom:1.5px solid #e2e8f0;
    border-top:none;
}
.admin-table-card tbody td { padding:13px 16px; font-size:.86rem; border-color:#f1f5f9; vertical-align:middle }
.admin-table-card tbody tr:hover { background:#f8fafc }
</style>

<div class="admin-shell">

    <!-- ===== SIDEBAR ===== -->
    <aside class="admin-sidebar">
        <div class="sidebar-brand">
            <div style="font-size:1.1rem;font-weight:900;color:#fff;margin-bottom:2px">
                <i class="bi bi-speedometer2 me-1" style="color:#3b82f6"></i> Admin Panel
            </div>
            <div class="sidebar-brand-text">CollegeInfoHub</div>
        </div>

        <div class="sidebar-section-label">Main</div>
        <a href="<?= base_url('admin/dashboard') ?>" class="sidebar-nav-item active">
            <i class="bi bi-grid-1x2-fill"></i> Dashboard
        </a>

        <div class="sidebar-section-label">Colleges</div>
        <a href="<?= base_url('admin/add-college') ?>" class="sidebar-nav-item">
            <i class="bi bi-plus-circle"></i> Add College
        </a>
        <a href="<?= base_url('admin/colleges') ?>" class="sidebar-nav-item">
            <i class="bi bi-buildings"></i> Manage Colleges
        </a>

        <div class="sidebar-section-label">People</div>
        <a href="<?= base_url('admin/users') ?>" class="sidebar-nav-item">
            <i class="bi bi-people"></i> Manage Users
        </a>
        <a href="<?= base_url('admin/reviews') ?>" class="sidebar-nav-item">
            <i class="bi bi-star"></i> Manage Reviews
        </a>

        <div class="sidebar-section-label">Academics</div>
        <a href="<?= base_url('admin/exams') ?>" class="sidebar-nav-item">
            <i class="bi bi-file-earmark-text"></i> Manage Exams
        </a>
        <a href="<?= base_url('admin/cutoffs') ?>" class="sidebar-nav-item">
            <i class="bi bi-graph-down-arrow"></i> Cutoff Data
        </a>

        <div class="sidebar-section-label" style="margin-top:20px">Account</div>
        <a href="<?= base_url() ?>" class="sidebar-nav-item">
            <i class="bi bi-house"></i> View Site
        </a>
        <a href="<?= base_url('admin/logout') ?>" class="sidebar-nav-item" style="color:rgba(239,68,68,.7)">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </aside>

    <!-- ===== MAIN CONTENT ===== -->
    <div class="admin-main">

        <!-- Top Bar -->
        <div class="admin-topbar">
            <div>
                <div class="admin-breadcrumb">
                    <a href="<?= base_url() ?>">Home</a>
                    <span>/</span>
                    <span style="color:rgba(255,255,255,.6)">Admin Dashboard</span>
                </div>
                <h1 class="admin-page-title"><i class="bi bi-grid-1x2-fill me-2" style="color:#3b82f6"></i>Admin Dashboard</h1>
                <p class="admin-page-sub">Manage colleges, approvals and platform data</p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a href="<?= base_url('admin/add-college') ?>"
                   style="background:#ef4444;color:#fff;border:none;padding:10px 20px;border-radius:10px;font-weight:800;font-size:.88rem;text-decoration:none;display:inline-flex;align-items:center;gap:8px">
                    <i class="bi bi-plus-circle-fill"></i> Add College
                </a>
                <a href="<?= base_url('admin/export-colleges') ?>"
                   style="background:rgba(255,255,255,.12);color:#fff;border:1.5px solid rgba(255,255,255,.2);padding:10px 18px;border-radius:10px;font-weight:700;font-size:.88rem;text-decoration:none;display:inline-flex;align-items:center;gap:8px">
                    <i class="bi bi-download"></i> Export Excel
                </a>
            </div>
        </div>

        <div style="padding:28px 32px">

            <!-- STATS ROW -->
            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon blue"><i class="bi bi-building-fill"></i></div>
                        <div>
                            <div class="stat-num"><?= (int)($total_colleges ?? 0) ?></div>
                            <div class="stat-label">Total Colleges</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon green"><i class="bi bi-patch-check-fill"></i></div>
                        <div>
                            <div class="stat-num"><?= (int)($verified_colleges ?? 0) ?></div>
                            <div class="stat-label">Verified</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon amber"><i class="bi bi-hourglass-split"></i></div>
                        <div>
                            <div class="stat-num"><?= (int)($pending_colleges ?? 0) ?></div>
                            <div class="stat-label">Pending</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon red"><i class="bi bi-people-fill"></i></div>
                        <div>
                            <div class="stat-num"><?= (int)($total_users ?? 0) ?></div>
                            <div class="stat-label">Total Users</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- QUICK ACTIONS -->
            <div class="row g-3 mb-4">
                <?php
                $quick = [
                    ['admin/colleges',       'bi-buildings',        '#2563eb', 'Manage Colleges',     'View all college listings'],
                    ['admin/exams',          'bi-file-earmark-text','#7c3aed', 'Manage Exams',        'Add / edit entrance exams'],
                    ['admin/cutoffs',        'bi-graph-down-arrow', '#ea580c', 'Cutoff Data',         'Set college-wise cutoffs'],
                    ['admin/reviews',        'bi-star',             '#d97706', 'Reviews',             'Approve pending reviews'],
                    ['admin/users',          'bi-people',           '#16a34a', 'Users',               'Manage registered users'],
                ];
                foreach ($quick as $q):
                ?>
                <div class="col-md-4 col-lg" style="min-width:180px">
                    <a href="<?= base_url($q[0]) ?>" style="display:block;background:#fff;border:1.5px solid #e2e8f0;border-radius:14px;padding:16px;text-decoration:none;transition:.2s"
                       onmouseover="this.style.borderColor='<?= $q[2] ?>';this.style.boxShadow='0 4px 16px rgba(0,0,0,.08)'"
                       onmouseout="this.style.borderColor='#e2e8f0';this.style.boxShadow='none'">
                        <div style="width:40px;height:40px;background:<?= $q[2] ?>1a;border-radius:10px;display:flex;align-items:center;justify-content:center;margin-bottom:10px">
                            <i class="bi <?= $q[1] ?>" style="color:<?= $q[2] ?>;font-size:1.1rem"></i>
                        </div>
                        <div style="font-weight:800;font-size:.88rem;color:#0f172a;margin-bottom:2px"><?= $q[3] ?></div>
                        <div style="font-size:.74rem;color:#94a3b8"><?= $q[4] ?></div>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- PENDING APPROVALS TABLE -->
            <div class="admin-table-card">
                <div style="padding:18px 20px;border-bottom:1.5px solid #f1f5f9;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px">
                    <div>
                        <h5 style="font-weight:800;margin-bottom:2px;font-size:1rem;color:#0f172a">
                            <i class="bi bi-hourglass-split me-2" style="color:#d97706"></i>Pending Approvals
                        </h5>
                        <p style="font-size:.82rem;color:#64748b;margin:0">Colleges awaiting your review</p>
                    </div>
                    <?php if (!empty($pending_colleges) && $pending_colleges > 0): ?>
                    <span style="background:#fff7ed;color:#ea580c;border:1px solid #fed7aa;border-radius:20px;padding:4px 14px;font-size:.8rem;font-weight:700">
                        <?= (int)$pending_colleges ?> Pending
                    </span>
                    <?php endif; ?>
                </div>

                <?php if (!empty($pending_list)): ?>
                <div style="overflow-x:auto">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>College Name</th>
                                <th>Location</th>
                                <th>Category</th>
                                <th>Submitted By</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($pending_list as $c): ?>
                            <tr>
                                <td style="color:#94a3b8;font-size:.8rem">#<?= (int)$c['id'] ?></td>
                                <td>
                                    <div style="font-weight:700;font-size:.88rem;color:#0f172a"><?= html_escape($c['name']) ?></div>
                                </td>
                                <td style="font-size:.84rem;color:#64748b"><?= html_escape($c['city']) ?>, <?= html_escape($c['state']) ?></td>
                                <td>
                                    <span style="background:#eff6ff;color:#2563eb;font-size:.75rem;font-weight:700;padding:3px 10px;border-radius:50px">
                                        <?= ucfirst(html_escape($c['category'] ?? 'N/A')) ?>
                                    </span>
                                </td>
                                <td style="font-size:.85rem"><?= html_escape($c['posted_by_name'] ?? 'Unknown') ?></td>
                                <td style="font-size:.82rem;color:#64748b">
                                    <?= !empty($c['created_at']) ? date('d M Y', strtotime($c['created_at'])) : 'N/A' ?>
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="<?= base_url('admin/verify-college/' . (int)$c['id']) ?>"
                                           style="background:#16a34a;color:#fff;border:none;padding:5px 12px;border-radius:8px;font-size:.76rem;font-weight:700;text-decoration:none;display:inline-flex;align-items:center;gap:4px">
                                            <i class="bi bi-check-circle"></i> Approve
                                        </a>
                                        <a href="<?= base_url('admin/edit-college/' . (int)$c['id']) ?>"
                                           style="background:#2563eb;color:#fff;border:none;padding:5px 10px;border-radius:8px;font-size:.76rem;text-decoration:none">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="<?= base_url('admin/delete-college/' . (int)$c['id']) ?>"
                                           onclick="return confirm('Delete this college?')"
                                           style="background:#ef4444;color:#fff;border:none;padding:5px 10px;border-radius:8px;font-size:.76rem;text-decoration:none">
                                            <i class="bi bi-trash3"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                    <div style="text-align:center;padding:52px 20px">
                        <div style="width:64px;height:64px;background:#f0fdf4;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 14px">
                            <i class="bi bi-check-circle-fill" style="font-size:1.8rem;color:#16a34a"></i>
                        </div>
                        <h6 style="font-weight:800;margin-bottom:4px;color:#0f172a">All caught up!</h6>
                        <p style="font-size:.85rem;color:#64748b;margin:0">No colleges pending review right now.</p>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </div><!-- end admin-main -->
</div><!-- end admin-shell -->