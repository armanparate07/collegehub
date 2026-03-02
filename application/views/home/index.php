<?php /* application/views/home/index.php — FIXED: Undefined array key 4 */ ?>

<!-- HERO SECTION -->
<section class="hero-section">
    <div class="hero-bg-shapes">
        <div class="hero-shape hs1"></div>
        <div class="hero-shape hs2"></div>
        <div class="hero-shape hs3"></div>
    </div>
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="hero-badge mb-3">
                    <i class="bi bi-patch-check-fill me-2" style="color:#f59e0b"></i>
                    India's #1 College Discovery Platform
                </div>
                <h1 class="hero-title">
                    Find Your <span class="hero-highlight">Dream College</span><br>
                    with Confidence
                </h1>
                <p class="hero-sub">
                    Explore 1000+ verified colleges across India. Compare fees, placements,
                    ratings and more — all in one place. No ads. No bias.
                </p>

                <!-- Search Bar -->
                <div class="hero-search-wrap">
                    <form action="<?php echo base_url('search'); ?>" method="get" class="hero-search-form">
                        <div class="hero-search-inner">
                            <i class="bi bi-search hero-search-icon"></i>
                            <input type="text" name="q" placeholder="Search colleges, cities, states..." class="hero-search-input" autocomplete="off">
                            <button type="submit" class="hero-search-btn">Search</button>
                        </div>
                    </form>
                </div>

                <!-- Quick Category Filters -->
                <div class="hero-cats mt-3">
                    <a href="<?php echo base_url('colleges'); ?>?category=engineering" class="hero-cat-chip"><i class="bi bi-cpu-fill"></i> Engineering</a>
                    <a href="<?php echo base_url('colleges'); ?>?category=medical" class="hero-cat-chip"><i class="bi bi-heart-pulse-fill"></i> Medical</a>
                    <a href="<?php echo base_url('colleges'); ?>?category=management" class="hero-cat-chip"><i class="bi bi-briefcase-fill"></i> MBA</a>
                    <a href="<?php echo base_url('colleges'); ?>?category=law" class="hero-cat-chip"><i class="bi bi-bank2"></i> Law</a>
                    <a href="<?php echo base_url('colleges'); ?>?category=arts" class="hero-cat-chip"><i class="bi bi-palette-fill"></i> Arts</a>
                </div>
            </div>
            <div class="col-lg-6 d-none d-lg-block">
                <div class="hero-illustration">
                    <div class="hero-stats-card hsc1">
                        <div class="hsc-icon"><i class="bi bi-building-fill"></i></div>
                        <div><div class="hsc-num">1000+</div><div class="hsc-lbl">Colleges Listed</div></div>
                    </div>
                    <div class="hero-stats-card hsc2">
                        <div class="hsc-icon" style="background:linear-gradient(135deg,#10b981,#059669)"><i class="bi bi-people-fill"></i></div>
                        <div><div class="hsc-num">50K+</div><div class="hsc-lbl">Students Helped</div></div>
                    </div>
                    <div class="hero-stats-card hsc3">
                        <div class="hsc-icon" style="background:linear-gradient(135deg,#f59e0b,#d97706)"><i class="bi bi-star-fill"></i></div>
                        <div><div class="hsc-num">4.8/5</div><div class="hsc-lbl">Average Rating</div></div>
                    </div>
                    <div class="hero-img-box">
                        <i class="bi bi-mortarboard-fill"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- STATS BAR -->
<section class="stats-bar">
    <div class="container">
        <div class="row g-0 text-center">
            <?php
            $stats = [
                ['num' => '1000+',  'lbl' => 'Colleges',      'icon' => 'bi-building'],
                ['num' => '6',      'lbl' => 'Categories',    'icon' => 'bi-grid-3x3-gap-fill'],
                ['num' => '28',     'lbl' => 'States Covered','icon' => 'bi-map-fill'],
                ['num' => '50K+',   'lbl' => 'Students',      'icon' => 'bi-people-fill'],
            ];
            foreach ($stats as $s):
            ?>
            <div class="col-6 col-md-3 stat-item">
                <div class="stat-icon"><i class="bi <?php echo $s['icon']; ?>"></i></div>
                <div class="stat-num"><?php echo $s['num']; ?></div>
                <div class="stat-lbl"><?php echo $s['lbl']; ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- FEATURED COLLEGES -->
<section class="section-pad">
    <div class="container">
        <div class="section-head">
            <div class="section-tag">Top Picks</div>
            <h2 class="section-title">Featured Colleges</h2>
            <p class="section-sub">Hand-picked and verified institutions trusted by thousands of students</p>
        </div>
        <div class="row g-4">
            <?php if (!empty($featured_colleges)): ?>
                <?php foreach ($featured_colleges as $college): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="college-card">
                        <div class="college-card-img">
                            <?php if (!empty($college['image'])): ?>
                                <img src="<?php echo base_url('assets/uploads/colleges/' . html_escape($college['image'])); ?>" alt="<?php echo html_escape($college['name']); ?>">
                            <?php else: ?>
                                <div class="college-card-placeholder"><i class="bi bi-building"></i></div>
                            <?php endif; ?>
                            <div class="college-card-category"><?php echo ucfirst(html_escape($college['category'] ?? '')); ?></div>
                        </div>
                        <div class="college-card-body">
                            <h3 class="college-card-name"><?php echo html_escape($college['name']); ?></h3>
                            <div class="college-card-meta">
                                <span><i class="bi bi-geo-alt-fill"></i> <?php echo html_escape($college['city'] ?? ''); ?>, <?php echo html_escape($college['state'] ?? ''); ?></span>
                            </div>
                            <div class="college-card-footer">
                                <div class="college-card-rating">
                                    <i class="bi bi-star-fill"></i>
                                    <?php echo !empty($college['rating']) ? number_format((float)$college['rating'], 1) : 'N/A'; ?>
                                </div>
                                <a href="<?php echo base_url('colleges/detail/' . (int)$college['id']); ?>" class="college-card-btn">View Details</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-4">
                    <i class="bi bi-building" style="font-size:3rem;color:#cbd5e1;display:block;margin-bottom:12px"></i>
                    <p class="text-muted">No featured colleges yet. <a href="<?php echo base_url('colleges'); ?>">Browse all colleges.</a></p>
                </div>
            <?php endif; ?>
        </div>
        <div class="text-center mt-4">
            <a href="<?php echo base_url('colleges'); ?>" class="btn-outline-hero">
                <i class="bi bi-buildings me-2"></i>Browse All Colleges
            </a>
        </div>
    </div>
</section>

<!-- EXPLORE BY CATEGORY -->
<section class="section-pad bg-light-section">
    <div class="container">
        <div class="section-head">
            <div class="section-tag">Explore</div>
            <h2 class="section-title">Browse by Category</h2>
            <p class="section-sub">Find colleges for your chosen stream and career path</p>
        </div>
        <div class="row g-3">
            <?php
            $categories = [
                ['slug' => 'engineering', 'name' => 'Engineering',    'icon' => 'bi-cpu-fill',         'color' => '#2563eb', 'bg' => '#eff6ff'],
                ['slug' => 'medical',     'name' => 'Medical',        'icon' => 'bi-heart-pulse-fill', 'color' => '#dc2626', 'bg' => '#fef2f2'],
                ['slug' => 'management',  'name' => 'Management/MBA', 'icon' => 'bi-briefcase-fill',   'color' => '#7c3aed', 'bg' => '#f5f3ff'],
                ['slug' => 'law',         'name' => 'Law',            'icon' => 'bi-bank2',            'color' => '#0891b2', 'bg' => '#ecfeff'],
                ['slug' => 'arts',        'name' => 'Arts & Science', 'icon' => 'bi-palette-fill',     'color' => '#d97706', 'bg' => '#fffbeb'],
                ['slug' => 'pharmacy',    'name' => 'Pharmacy',       'icon' => 'bi-capsule-pill',     'color' => '#059669', 'bg' => '#ecfdf5'],
            ];
            foreach ($categories as $cat):
            ?>
            <div class="col-6 col-md-4 col-lg-2">
                <a href="<?php echo base_url('colleges'); ?>?category=<?php echo $cat['slug']; ?>" class="cat-card" style="--cat-color:<?php echo $cat['color']; ?>;--cat-bg:<?php echo $cat['bg']; ?>">
                    <div class="cat-icon"><i class="bi <?php echo $cat['icon']; ?>"></i></div>
                    <div class="cat-name"><?php echo $cat['name']; ?></div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- WHY CHOOSE US — FIXED: using indexed loop with isset() to avoid "Undefined array key 4" -->
<section class="section-pad">
    <div class="container">
        <div class="section-head">
            <div class="section-tag">Why Us</div>
            <h2 class="section-title">Why CollegeInfoHub?</h2>
            <p class="section-sub">Everything you need to make the best college decision of your life</p>
        </div>
        <div class="row g-4">
            <?php
            // FIX: Use a proper indexed array — no chance of "Undefined array key 4"
            $features = [
                0 => ['icon' => 'bi-patch-check-fill',   'color' => '#2563eb', 'bg' => '#eff6ff', 'title' => 'Verified Listings',    'desc' => 'Every college reviewed and approved before going live.'],
                1 => ['icon' => 'bi-lightbulb-fill',     'color' => '#7c3aed', 'bg' => '#f5f3ff', 'title' => 'Smart Recommendations', 'desc' => 'Clean experience focused on helping you decide.'],
                2 => ['icon' => 'bi-chat-quote-fill',    'color' => '#059669', 'bg' => '#ecfdf5', 'title' => 'Real Student Reviews',  'desc' => 'Honest reviews from students who attended.'],
                3 => ['icon' => 'bi-currency-rupee',     'color' => '#d97706', 'bg' => '#fffbeb', 'title' => 'Transparent Fees',      'desc' => 'No hidden charges — full fee structure upfront.'],
                4 => ['icon' => 'bi-phone-fill',         'color' => '#0891b2', 'bg' => '#ecfeff', 'title' => 'Mobile Friendly',       'desc' => 'Fully responsive — mobile, tablet, desktop.'],
                5 => ['icon' => 'bi-shield-fill-check',  'color' => '#dc2626', 'bg' => '#fef2f2', 'title' => '100% Free',             'desc' => 'No signup needed. 100% free forever.'],
            ];
            // Use foreach with explicit keys — never breaks regardless of count
            foreach ($features as $idx => $f):
            ?>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon" style="background:<?php echo $f['bg']; ?>;color:<?php echo $f['color']; ?>">
                        <i class="bi <?php echo $f['icon']; ?>"></i>
                    </div>
                    <div class="feature-content">
                        <h4 class="feature-title"><?php echo $f['title']; ?></h4>
                        <p class="feature-desc"><?php echo $f['desc']; ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- QUICK TOOLS SECTION -->
<section class="section-pad bg-light-section">
    <div class="container">
        <div class="section-head">
            <div class="section-tag">Tools</div>
            <h2 class="section-title">Powerful Student Tools</h2>
            <p class="section-sub">Everything you need in your college search journey</p>
        </div>
        <div class="row g-4">
            <?php
            $tools = [
                ['href' => 'compare',   'icon' => 'bi-columns-gap',    'color' => '#2563eb', 'bg' => '#eff6ff', 'title' => 'Compare Colleges', 'desc' => 'Side-by-side comparison of fees, placements and rankings.'],
                ['href' => 'predictor', 'icon' => 'bi-graph-up-arrow', 'color' => '#059669', 'bg' => '#ecfdf5', 'title' => 'Eligibility Predictor', 'desc' => 'Enter your exam score and find eligible colleges instantly.'],
                ['href' => 'exams',     'icon' => 'bi-journal-text',   'color' => '#7c3aed', 'bg' => '#f5f3ff', 'title' => 'Exam Guide',        'desc' => 'JEE, NEET, CAT, CLAT and more — complete info.'],
                ['href' => 'timetable', 'icon' => 'bi-calendar3',      'color' => '#d97706', 'bg' => '#fffbeb', 'title' => 'AI Timetable',      'desc' => 'Generate a smart weekly timetable powered by AI.'],
                ['href' => 'prep',      'icon' => 'bi-mortarboard-fill','color' => '#dc2626', 'bg' => '#fef2f2', 'title' => 'Aptitude Prep',    'desc' => 'Practice Maths, English, Reasoning — AI-generated questions.'],
                ['href' => 'wishlist',  'icon' => 'bi-heart-fill',     'color' => '#0891b2', 'bg' => '#ecfeff', 'title' => 'Wishlist',          'desc' => 'Save colleges you like and revisit anytime.'],
            ];
            foreach ($tools as $t):
            ?>
            <div class="col-md-6 col-lg-4">
                <a href="<?php echo base_url($t['href']); ?>" class="tool-card" style="--tc-color:<?php echo $t['color']; ?>;--tc-bg:<?php echo $t['bg']; ?>">
                    <div class="tool-icon"><i class="bi <?php echo $t['icon']; ?>"></i></div>
                    <div class="tool-content">
                        <div class="tool-title"><?php echo $t['title']; ?></div>
                        <div class="tool-desc"><?php echo $t['desc']; ?></div>
                    </div>
                    <i class="bi bi-arrow-right tool-arrow"></i>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA SECTION -->
<section class="cta-section">
    <div class="container text-center">
        <div class="cta-icon"><i class="bi bi-mortarboard-fill"></i></div>
        <h2 class="cta-title">Ready to Find Your Perfect College?</h2>
        <p class="cta-sub">Join thousands of students who made smarter decisions with CollegeInfoHub</p>
        <div class="d-flex gap-3 justify-content-center flex-wrap mt-4">
            <a href="<?php echo base_url('colleges'); ?>" class="cta-btn-primary">
                <i class="bi bi-buildings me-2"></i>Browse Colleges
            </a>
            <?php if (!$this->session->userdata('user_id')): ?>
            <a href="<?php echo base_url('auth/signup'); ?>" class="cta-btn-outline">
                <i class="bi bi-person-plus me-2"></i>Sign Up Free
            </a>
            <?php endif; ?>
        </div>
    </div>
</section>

<style>
/* ===== HOME PAGE STYLES ===== */
:root {
    --primary: #2563eb;
    --primary-dark: #1d4ed8;
    --dark: #0f172a;
    --border: #e2e8f0;
}

/* Hero */
.hero-section {
    background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 50%, #0f3460 100%);
    color: #fff;
    padding: 80px 0 70px;
    position: relative;
    overflow: hidden;
}
.hero-bg-shapes { position: absolute; inset: 0; pointer-events: none; }
.hero-shape { position: absolute; border-radius: 50%; opacity: .07; }
.hs1 { width: 500px; height: 500px; background: #3b82f6; top: -180px; right: -100px; }
.hs2 { width: 350px; height: 350px; background: #7c3aed; bottom: -100px; left: -80px; }
.hs3 { width: 200px; height: 200px; background: #f59e0b; top: 40%; right: 20%; }

.hero-badge {
    display: inline-flex; align-items: center;
    background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.2);
    border-radius: 50px; padding: 7px 16px;
    font-size: .8rem; font-weight: 700; color: rgba(255,255,255,.9);
}
.hero-title {
    font-size: clamp(1.8rem, 4vw, 2.8rem);
    font-weight: 900; line-height: 1.2;
    margin: 16px 0 18px;
}
.hero-highlight {
    background: linear-gradient(135deg, #f59e0b, #ef4444);
    -webkit-background-clip: text; -webkit-text-fill-color: transparent;
    background-clip: text;
}
.hero-sub { font-size: .95rem; color: rgba(255,255,255,.65); line-height: 1.7; max-width: 480px; margin-bottom: 28px; }

/* Search */
.hero-search-wrap { max-width: 500px; }
.hero-search-form { width: 100%; }
.hero-search-inner {
    display: flex; align-items: center;
    background: #fff; border-radius: 14px;
    padding: 6px 6px 6px 18px;
    box-shadow: 0 8px 30px rgba(0,0,0,.25);
}
.hero-search-icon { color: #94a3b8; font-size: .95rem; flex-shrink: 0; }
.hero-search-input {
    flex: 1; border: none; outline: none;
    font-size: .9rem; color: #1e293b; padding: 8px 12px;
    background: transparent; font-family: inherit;
}
.hero-search-btn {
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    color: #fff; border: none; border-radius: 10px;
    padding: 12px 24px; font-weight: 800; font-size: .85rem;
    cursor: pointer; white-space: nowrap; font-family: inherit;
    transition: .2s;
}
.hero-search-btn:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(37,99,235,.4); }

/* Quick cats */
.hero-cats { display: flex; flex-wrap: wrap; gap: 8px; }
.hero-cat-chip {
    background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.2);
    color: rgba(255,255,255,.85); border-radius: 50px; padding: 6px 14px;
    font-size: .78rem; font-weight: 700; text-decoration: none;
    transition: .2s; display: flex; align-items: center; gap: 6px;
}
.hero-cat-chip:hover { background: rgba(255,255,255,.2); color: #fff; }

/* Hero illustration */
.hero-illustration { position: relative; height: 320px; }
.hero-stats-card {
    position: absolute;
    background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.2);
    border-radius: 16px; padding: 16px 20px;
    display: flex; align-items: center; gap: 14px;
    backdrop-filter: blur(10px);
}
.hsc1 { top: 0; left: 0; }
.hsc2 { top: 80px; right: 0; }
.hsc3 { bottom: 20px; left: 60px; }
.hsc-icon {
    width: 44px; height: 44px; border-radius: 12px;
    background: linear-gradient(135deg, #2563eb, #7c3aed);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.2rem; color: #fff; flex-shrink: 0;
}
.hsc-num { font-size: 1.1rem; font-weight: 900; color: #fff; }
.hsc-lbl { font-size: .72rem; color: rgba(255,255,255,.6); }
.hero-img-box {
    position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);
    width: 140px; height: 140px;
    background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.15);
    border-radius: 50%; display: flex; align-items: center; justify-content: center;
    font-size: 4rem; color: rgba(255,255,255,.3);
}

/* Stats bar */
.stats-bar { background: #1e3a5f; padding: 28px 0; }
.stat-item { padding: 16px; }
.stat-icon { font-size: 1.4rem; color: #60a5fa; margin-bottom: 6px; }
.stat-num { font-size: 1.4rem; font-weight: 900; color: #fff; }
.stat-lbl { font-size: .75rem; color: rgba(255,255,255,.5); margin-top: 2px; }

/* Section common */
.section-pad { padding: 70px 0; }
.bg-light-section { background: #f8fafc; }
.section-head { text-align: center; margin-bottom: 44px; }
.section-tag {
    display: inline-block;
    background: #eff6ff; color: #2563eb;
    border-radius: 50px; padding: 5px 16px;
    font-size: .72rem; font-weight: 800;
    text-transform: uppercase; letter-spacing: .5px;
    margin-bottom: 12px;
}
.section-title { font-size: clamp(1.4rem, 3vw, 2rem); font-weight: 900; color: #0f172a; margin-bottom: 10px; }
.section-sub { font-size: .9rem; color: #64748b; max-width: 500px; margin: 0 auto; }

/* College cards */
.college-card {
    background: #fff; border-radius: 16px;
    border: 1.5px solid #e2e8f0;
    overflow: hidden; transition: .25s;
    height: 100%;
    box-shadow: 0 2px 8px rgba(0,0,0,.05);
}
.college-card:hover { transform: translateY(-4px); box-shadow: 0 12px 32px rgba(0,0,0,.1); border-color: #bfdbfe; }
.college-card-img { position: relative; height: 180px; overflow: hidden; background: #f1f5f9; }
.college-card-img img { width: 100%; height: 100%; object-fit: cover; }
.college-card-placeholder {
    width: 100%; height: 100%;
    display: flex; align-items: center; justify-content: center;
    font-size: 3rem; color: #cbd5e1;
}
.college-card-category {
    position: absolute; top: 12px; left: 12px;
    background: rgba(0,0,0,.55); color: #fff;
    border-radius: 50px; padding: 3px 12px;
    font-size: .72rem; font-weight: 700;
    backdrop-filter: blur(4px);
    text-transform: capitalize;
}
.college-card-body { padding: 18px; }
.college-card-name { font-size: .95rem; font-weight: 800; color: #0f172a; margin-bottom: 8px; line-height: 1.4; }
.college-card-meta { font-size: .78rem; color: #64748b; margin-bottom: 14px; display: flex; gap: 12px; flex-wrap: wrap; }
.college-card-meta i { color: #2563eb; }
.college-card-footer { display: flex; align-items: center; justify-content: space-between; }
.college-card-rating {
    background: #fffbeb; color: #d97706;
    border-radius: 50px; padding: 4px 12px;
    font-size: .78rem; font-weight: 800;
    display: flex; align-items: center; gap: 5px;
}
.college-card-rating i { color: #f59e0b; }
.college-card-btn {
    background: #2563eb; color: #fff;
    border-radius: 8px; padding: 7px 16px;
    font-size: .78rem; font-weight: 800;
    text-decoration: none; transition: .2s;
}
.college-card-btn:hover { background: #1d4ed8; color: #fff; }

.btn-outline-hero {
    display: inline-flex; align-items: center;
    border: 2px solid #2563eb; color: #2563eb;
    border-radius: 12px; padding: 12px 28px;
    font-weight: 800; font-size: .9rem;
    text-decoration: none; transition: .2s;
}
.btn-outline-hero:hover { background: #2563eb; color: #fff; }

/* Category cards */
.cat-card {
    display: flex; flex-direction: column; align-items: center;
    background: var(--cat-bg); border: 1.5px solid transparent;
    border-radius: 16px; padding: 24px 12px;
    text-decoration: none; transition: .25s;
    text-align: center;
}
.cat-card:hover { border-color: var(--cat-color); transform: translateY(-3px); box-shadow: 0 8px 20px rgba(0,0,0,.08); }
.cat-icon {
    width: 52px; height: 52px; border-radius: 14px;
    background: var(--cat-color);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.3rem; color: #fff; margin-bottom: 10px;
}
.cat-name { font-size: .8rem; font-weight: 800; color: #1e293b; line-height: 1.3; }

/* Features */
.feature-card {
    background: #fff; border: 1.5px solid #e2e8f0;
    border-radius: 16px; padding: 24px;
    display: flex; gap: 18px; align-items: flex-start;
    transition: .25s; height: 100%;
}
.feature-card:hover { box-shadow: 0 8px 24px rgba(0,0,0,.08); border-color: #bfdbfe; transform: translateY(-2px); }
.feature-icon {
    width: 52px; height: 52px; border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.3rem; flex-shrink: 0;
}
.feature-title { font-size: .92rem; font-weight: 800; color: #0f172a; margin-bottom: 5px; }
.feature-desc { font-size: .82rem; color: #64748b; margin: 0; line-height: 1.6; }

/* Tools */
.tool-card {
    display: flex; align-items: center; gap: 16px;
    background: #fff; border: 1.5px solid #e2e8f0;
    border-radius: 16px; padding: 20px;
    text-decoration: none; transition: .25s;
}
.tool-card:hover { border-color: var(--tc-color); box-shadow: 0 8px 24px rgba(0,0,0,.08); transform: translateY(-2px); }
.tool-icon {
    width: 48px; height: 48px; border-radius: 12px;
    background: var(--tc-bg); color: var(--tc-color);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.2rem; flex-shrink: 0;
}
.tool-content { flex: 1; min-width: 0; }
.tool-title { font-size: .88rem; font-weight: 800; color: #0f172a; margin-bottom: 3px; }
.tool-desc { font-size: .75rem; color: #64748b; line-height: 1.5; }
.tool-arrow { color: #94a3b8; font-size: .9rem; flex-shrink: 0; transition: .2s; }
.tool-card:hover .tool-arrow { color: var(--tc-color); transform: translateX(3px); }

/* CTA */
.cta-section {
    background: linear-gradient(135deg, #0f172a, #1e3a5f);
    padding: 80px 0; color: #fff;
}
.cta-icon {
    width: 72px; height: 72px; border-radius: 20px;
    background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.2);
    display: flex; align-items: center; justify-content: center;
    font-size: 2rem; margin: 0 auto 20px; color: #f59e0b;
}
.cta-title { font-size: clamp(1.4rem, 3vw, 2rem); font-weight: 900; margin-bottom: 12px; }
.cta-sub { font-size: .9rem; color: rgba(255,255,255,.6); }
.cta-btn-primary {
    background: #fff; color: #1e3a5f;
    border-radius: 12px; padding: 14px 28px;
    font-weight: 800; font-size: .9rem;
    text-decoration: none; display: inline-flex; align-items: center;
    transition: .2s;
}
.cta-btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(0,0,0,.2); color: #1e3a5f; }
.cta-btn-outline {
    border: 2px solid rgba(255,255,255,.4); color: #fff;
    border-radius: 12px; padding: 14px 28px;
    font-weight: 800; font-size: .9rem;
    text-decoration: none; display: inline-flex; align-items: center;
    transition: .2s;
}
.cta-btn-outline:hover { border-color: #fff; background: rgba(255,255,255,.1); color: #fff; }

@media (max-width: 768px) {
    .hero-section { padding: 50px 0 40px; }
    .section-pad { padding: 50px 0; }
}
</style>