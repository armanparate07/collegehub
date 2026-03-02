<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? html_escape($page_title).' — CollegeInfoHub' : 'CollegeInfoHub — Find Your Perfect College'; ?></title>
    <meta name="description" content="Discover, compare and apply to top colleges in India. Verified listings, real student reviews, fees and placement data.">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
    <link rel="stylesheet" href="<?php echo base_url('assets/css/style.css'); ?>">

    <!-- CRITICAL: Remove the white border/line from navbar -->
    <style>
        /* ===== NAVBAR FIX — removes all border/outline artefacts ===== */
        .main-navbar,
        .main-navbar .navbar,
        nav.main-navbar {
            border: none !important;
            outline: none !important;
            box-shadow: none !important;
            margin: 0 !important;
            padding-top: 0 !important;
            padding-bottom: 0 !important;
        }
        /* Kill any accidental top/bottom borders on body or html */
        html, body {
            margin: 0;
            padding: 0;
            border: none !important;
        }
        /* Ensure the navbar sits flush against the top */
        body > nav:first-of-type,
        .main-navbar:first-child {
            margin-top: 0 !important;
            border-top: none !important;
        }
        /* Fix for Bootstrap's default 1px bottom border on some navbars */
        .navbar {
            border-bottom: none !important;
        }
        /* Suggestion box position fix */
        .nav-srch { position: relative; }
        .suggestions-box {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: white;
            border: 1.5px solid #e2e8f0;
            border-top: none;
            border-radius: 0 0 10px 10px;
            max-height: 220px;
            overflow-y: auto;
            z-index: 9999;
            box-shadow: 0 8px 20px rgba(0,0,0,.1);
        }
        .suggestion-item {
            padding: 9px 14px;
            cursor: pointer;
            font-size: .85rem;
            color: #374151;
            transition: .15s;
        }
        .suggestion-item:hover { background: #eff6ff; color: #2563eb; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg main-navbar">
    <div class="container">
        <a class="navbar-brand" href="<?php echo base_url(); ?>">
            <i class="bi bi-mortarboard-fill"></i> College<span>InfoHub</span>
        </a>
        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="<?php echo base_url(); ?>">Home</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Colleges</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?php echo base_url('colleges'); ?>"><i class="bi bi-buildings me-2"></i>All Colleges</a></li>
                        <li><hr class="dropdown-divider my-1"></li>
                        <li><a class="dropdown-item" href="<?php echo base_url('colleges'); ?>?category=engineering"><i class="bi bi-cpu me-2"></i>Engineering</a></li>
                        <li><a class="dropdown-item" href="<?php echo base_url('colleges'); ?>?category=medical"><i class="bi bi-heart-pulse me-2"></i>Medical</a></li>
                        <li><a class="dropdown-item" href="<?php echo base_url('colleges'); ?>?category=management"><i class="bi bi-briefcase me-2"></i>Management / MBA</a></li>
                        <li><a class="dropdown-item" href="<?php echo base_url('colleges'); ?>?category=law"><i class="bi bi-bank2 me-2"></i>Law</a></li>
                        <li><a class="dropdown-item" href="<?php echo base_url('colleges'); ?>?category=arts"><i class="bi bi-palette me-2"></i>Arts & Science</a></li>
                        <li><a class="dropdown-item" href="<?php echo base_url('colleges'); ?>?category=pharmacy"><i class="bi bi-capsule-pill me-2"></i>Pharmacy</a></li>
                    </ul>
                </li>
                <li class="nav-item"><a class="nav-link" href="<?php echo base_url('exams'); ?>">Exams</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo base_url('predictor'); ?>">Predictor</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo base_url('timetable'); ?>">Timetable</a></li>
                <!-- New "Prepare Aptitude" button added here -->
                <li class="nav-item"><a class="nav-link" href="<?php echo base_url('compare'); ?>">Compare</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo base_url('aptitude'); ?>">Aptitude</a></li>
                <?php if ($this->session->userdata('role') === 'admin'): ?>
                <li class="nav-item"><a class="nav-link" href="<?php echo base_url('admin'); ?>">Admin Panel</a></li>
                <?php endif; ?>
            </ul>

            <!-- Search -->
            <form class="nav-srch" action="<?php echo base_url('search'); ?>" method="get" style="position:relative">
                <input type="text" name="q" placeholder="Search colleges..." id="search-input" autocomplete="off">
                <button type="submit" class="sb"><i class="bi bi-search"></i></button>
                <div id="suggestions" class="suggestions-box" style="display:none"></div>
            </form>

            <!-- Auth Nav -->
            <?php if ($this->session->userdata('user_id')): ?>
            <ul class="navbar-nav user-drop ms-2">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle me-1"></i><?php echo html_escape($this->session->userdata('name') ?: 'My Account'); ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><span class="dropdown-item-text text-muted" style="font-size:.78rem"><?php echo html_escape($this->session->userdata('email')); ?></span></li>
                        <li><hr class="dropdown-divider my-1"></li>
                        <li><a class="dropdown-item" href="<?php echo base_url('profile'); ?>"><i class="bi bi-person me-2"></i>Profile</a></li>
                        <li><a class="dropdown-item" href="<?php echo base_url('colleges/my'); ?>"><i class="bi bi-collection me-2"></i>My Colleges</a></li>
                        <li><a class="dropdown-item" href="<?php echo base_url('wishlist'); ?>"><i class="bi bi-heart me-2"></i>Wishlist</a></li>
                        <?php if ($this->session->userdata('role') == 'admin'): ?>
                        <li><a class="dropdown-item" href="<?php echo base_url('admin'); ?>"><i class="bi bi-speedometer2 me-2"></i>Admin Panel</a></li>
                        <?php endif; ?>
                        <li><hr class="dropdown-divider my-1"></li>
                        <li><a class="dropdown-item text-danger" href="<?php echo base_url('auth/logout'); ?>"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                    </ul>
                </li>
            </ul>
            <?php else: ?>
            <a href="<?php echo base_url('auth/login'); ?>" class="nav-link btn-login ms-2">Login</a>
            <a href="<?php echo base_url('auth/signup'); ?>" class="nav-link btn-signup ms-1">Sign Up Free</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<!-- Flash messages -->
<?php if ($this->session->flashdata('success')): ?>
<div class="alert alert-success alert-dismissible fade show m-0 rounded-0 py-2 px-4" role="alert" style="border-radius:0!important;border-left:none!important;border-bottom:3px solid #16a34a">
    <i class="bi bi-check-circle-fill me-2"></i><?php echo $this->session->flashdata('success'); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>
<?php if ($this->session->flashdata('error')): ?>
<div class="alert alert-danger alert-dismissible fade show m-0 rounded-0 py-2 px-4" role="alert" style="border-radius:0!important;border-left:none!important">
    <i class="bi bi-exclamation-triangle-fill me-2"></i><?php echo $this->session->flashdata('error'); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>
<?php if ($this->session->flashdata('warning')): ?>
<div class="alert alert-warning alert-dismissible fade show m-0 rounded-0 py-2 px-4" role="alert" style="border-radius:0!important;border-left:none!important">
    <i class="bi bi-exclamation-circle-fill me-2"></i><?php echo $this->session->flashdata('warning'); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<!-- AJAX Autosuggest -->
<script>
(function () {
    var inp  = document.getElementById('search-input');
    var box  = document.getElementById('suggestions');
    if (!inp || !box) return;

    inp.addEventListener('input', function () {
        var q = this.value.trim();
        if (q.length < 2) { box.style.display = 'none'; box.innerHTML = ''; return; }
        fetch('<?= base_url('api/ajax/search-suggest') ?>?q=' + encodeURIComponent(q))
            .then(function (r) { return r.json(); })
            .then(function (data) {
                if (!data.suggestions || !data.suggestions.length) { box.style.display = 'none'; return; }
                var html = '';
                data.suggestions.forEach(function (s) {
                    html += '<div class="suggestion-item" onclick="window.location.href=\'' + s.data + '\'">'
                          + '<i class="bi bi-building me-2" style="color:#2563eb"></i>' + s.value + '</div>';
                });
                box.innerHTML = html;
                box.style.display = 'block';
            })
            .catch(function () { box.style.display = 'none'; });
    });

    document.addEventListener('click', function (e) {
        if (!inp.contains(e.target) && !box.contains(e.target)) { box.style.display = 'none'; }
    });
}());
</script>