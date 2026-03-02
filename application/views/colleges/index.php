<?php /* application/views/colleges/index.php */ ?>

<?php
// Helper: build filter URL preserving all active params
function filter_url($overrides = []) {
    global $keyword, $current_category, $state_filter, $fee_min, $fee_max, $min_rating, $accreditation, $sort;
    $params = [
        'q'             => $keyword          ?: '',
        'category'      => $current_category ?: '',
        'state'         => $state_filter     ?: '',
        'fee_min'       => $fee_min          ?: '',
        'fee_max'       => $fee_max          ?: '',
        'rating'        => $min_rating       ?: '',
        'accreditation' => $accreditation    ?: '',
        'sort'          => ($sort && $sort !== 'rating_desc') ? $sort : '',
    ];
    foreach ($overrides as $k => $v) $params[$k] = $v;
    $params = array_filter($params, function($v){ return $v !== '' && $v !== 0 && $v !== '0' && $v !== null; });
    return base_url('colleges') . ($params ? '?' . http_build_query($params) : '');
}
$has_filters = !empty($current_category) || !empty($state_filter) || $fee_min > 0
            || $fee_max > 0 || $min_rating > 0 || !empty($accreditation) || !empty($keyword);
?>

<!-- ═══ TOP CATEGORY TAB BAR ══════════════════════════════════════ -->
<div class="cat-tab-bar">
    <div class="container">
        <div class="cat-tab-list">
            <?php
            $cat_tabs = [
                ['',            'bi-grid-3x3-gap-fill', 'All'],
                ['engineering', 'bi-cpu-fill',           'Engineering'],
                ['medical',     'bi-heart-pulse-fill',   'Medical'],
                ['management',  'bi-briefcase-fill',     'Management'],
                ['arts',        'bi-palette-fill',       'Arts'],
                ['law',         'bi-bank2',              'Law'],
                ['pharmacy',    'bi-capsule-pill',       'Pharmacy'],
            ];
            foreach ($cat_tabs as $t):
                $active = ($current_category === $t[0]);
            ?>
            <a href="<?php echo filter_url(['category' => $t[0]]); ?>"
               class="cat-tab <?php echo $active ? 'active' : ''; ?>">
                <i class="bi <?php echo $t[1]; ?>"></i>
                <span><?php echo $t[2]; ?></span>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- ═══ MAIN LAYOUT: sidebar + content ═══════════════════════════ -->
<div class="container" style="padding-top:28px;padding-bottom:60px">
<div class="row g-4">

    <!-- ── LEFT SIDEBAR FILTERS ──────────────────────────────── -->
    <div class="col-lg-3 col-md-4">
        <div class="filter-panel">
            <div class="filter-panel-head">
                <span><i class="bi bi-funnel-fill me-2" style="color:#e53935"></i>Filters</span>
                <?php if ($has_filters): ?>
                <a href="<?php echo base_url('colleges'); ?>" class="filter-clear-btn">Clear All</a>
                <?php endif; ?>
            </div>

            <form method="get" action="<?php echo base_url('colleges'); ?>" id="filterForm">
                <?php if (!empty($keyword)):         ?><input type="hidden" name="q"        value="<?php echo html_escape($keyword); ?>"><?php endif; ?>
                <?php if (!empty($current_category)):?><input type="hidden" name="category" value="<?php echo html_escape($current_category); ?>"><?php endif; ?>
                <?php if (!empty($sort) && $sort !== 'rating_desc'): ?><input type="hidden" name="sort" value="<?php echo html_escape($sort); ?>"><?php endif; ?>

                <!-- STATE -->
                <div class="filter-group">
                    <div class="filter-group-label">STATE</div>
                    <select name="state" class="filter-select" onchange="document.getElementById('filterForm').submit()">
                        <option value="">All States</option>
                        <?php if (!empty($states)): foreach ($states as $s): ?>
                        <option value="<?php echo html_escape($s['state']); ?>"
                            <?php echo ($state_filter === $s['state']) ? 'selected' : ''; ?>>
                            <?php echo html_escape($s['state']); ?>
                        </option>
                        <?php endforeach; endif; ?>
                    </select>
                </div>

                <!-- COURSE / CATEGORY -->
                <div class="filter-group">
                    <div class="filter-group-label">COURSE / CATEGORY</div>
                    <select name="category" class="filter-select" onchange="document.getElementById('filterForm').submit()">
                        <option value="">All Courses</option>
                        <?php foreach(['engineering'=>'Engineering','medical'=>'Medical','management'=>'Management / MBA','law'=>'Law','arts'=>'Arts & Science','pharmacy'=>'Pharmacy'] as $v=>$l): ?>
                        <option value="<?php echo $v; ?>" <?php echo ($current_category === $v) ? 'selected' : ''; ?>>
                            <?php echo $l; ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- FEE RANGE -->
                <div class="filter-group">
                    <div class="filter-group-label">FEE RANGE (₹)</div>
                    <div class="d-flex gap-2">
                        <input type="number" name="fee_min" placeholder="Min"
                               value="<?php echo $fee_min ?: ''; ?>"
                               class="filter-input" min="0" step="10000">
                        <input type="number" name="fee_max" placeholder="Max"
                               value="<?php echo $fee_max ?: ''; ?>"
                               class="filter-input" min="0" step="10000">
                    </div>
                </div>

                <!-- MINIMUM RATING -->
                <div class="filter-group">
                    <div class="filter-group-label">MINIMUM RATING</div>
                    <select name="rating" class="filter-select" onchange="document.getElementById('filterForm').submit()">
                        <option value="">Any Rating</option>
                        <option value="4.5" <?php echo ($min_rating == 4.5) ? 'selected' : ''; ?>>4.5+ ⭐</option>
                        <option value="4"   <?php echo ($min_rating == 4)   ? 'selected' : ''; ?>>4.0+ ⭐</option>
                        <option value="3.5" <?php echo ($min_rating == 3.5) ? 'selected' : ''; ?>>3.5+ ⭐</option>
                        <option value="3"   <?php echo ($min_rating == 3)   ? 'selected' : ''; ?>>3.0+ ⭐</option>
                    </select>
                </div>

                <!-- ACCREDITATION -->
                <div class="filter-group">
                    <div class="filter-group-label">ACCREDITATION</div>
                    <select name="accreditation" class="filter-select" onchange="document.getElementById('filterForm').submit()">
                        <option value="">All</option>
                        <option value="NAAC A++" <?php echo ($accreditation === 'NAAC A++') ? 'selected' : ''; ?>>NAAC A++</option>
                        <option value="NAAC A+"  <?php echo ($accreditation === 'NAAC A+')  ? 'selected' : ''; ?>>NAAC A+</option>
                        <option value="NAAC A"   <?php echo ($accreditation === 'NAAC A')   ? 'selected' : ''; ?>>NAAC A</option>
                        <option value="NAAC B++" <?php echo ($accreditation === 'NAAC B++') ? 'selected' : ''; ?>>NAAC B++</option>
                        <option value="NAAC B"   <?php echo ($accreditation === 'NAAC B')   ? 'selected' : ''; ?>>NAAC B</option>
                        <option value="NBA"      <?php echo ($accreditation === 'NBA')      ? 'selected' : ''; ?>>NBA</option>
                        <option value="NIRF"     <?php echo ($accreditation === 'NIRF')     ? 'selected' : ''; ?>>NIRF Ranked</option>
                    </select>
                </div>

                <button type="submit" class="filter-apply-btn">
                    <i class="bi bi-check-circle-fill me-2"></i>Apply Filters
                </button>
            </form>
        </div>
    </div>

    <!-- ── RIGHT CONTENT AREA ────────────────────────────────── -->
    <div class="col-lg-9 col-md-8">

        <!-- Header row: title + count + sort -->
        <div class="colleges-content-head">
            <div>
                <h1 class="explore-title">Explore Colleges</h1>
                <p class="explore-count">
                    <?php echo (int)$total_rows; ?> college<?php echo $total_rows != 1 ? 's' : ''; ?> found
                    <?php if (!empty($keyword)): ?>
                        for "<strong><?php echo html_escape($keyword); ?></strong>"
                    <?php endif; ?>
                </p>
            </div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <!-- Search -->
                <form method="get" action="<?php echo base_url('colleges'); ?>" class="d-flex gap-2">
                    <?php if (!empty($current_category)): ?><input type="hidden" name="category"      value="<?php echo html_escape($current_category); ?>"><?php endif; ?>
                    <?php if (!empty($state_filter)):     ?><input type="hidden" name="state"         value="<?php echo html_escape($state_filter); ?>"><?php endif; ?>
                    <?php if ($fee_min > 0):              ?><input type="hidden" name="fee_min"       value="<?php echo $fee_min; ?>"><?php endif; ?>
                    <?php if ($fee_max > 0):              ?><input type="hidden" name="fee_max"       value="<?php echo $fee_max; ?>"><?php endif; ?>
                    <?php if ($min_rating > 0):           ?><input type="hidden" name="rating"        value="<?php echo $min_rating; ?>"><?php endif; ?>
                    <?php if (!empty($accreditation)):    ?><input type="hidden" name="accreditation" value="<?php echo html_escape($accreditation); ?>"><?php endif; ?>
                    <?php if (!empty($sort)):             ?><input type="hidden" name="sort"          value="<?php echo html_escape($sort); ?>"><?php endif; ?>
                    <div style="position:relative">
                        <i class="bi bi-search" style="position:absolute;left:11px;top:50%;transform:translateY(-50%);color:#94a3b8;font-size:.82rem"></i>
                        <input type="text" name="q" value="<?php echo html_escape($keyword); ?>"
                               placeholder="Search colleges..."
                               style="padding:8px 12px 8px 32px;border:1.5px solid #e2e8f0;border-radius:8px;font-size:.83rem;outline:none;font-family:inherit;color:#1e293b;width:190px"
                               onfocus="this.style.borderColor='#2563eb'" onblur="this.style.borderColor='#e2e8f0'">
                    </div>
                    <button type="submit" style="background:#2563eb;color:#fff;border:none;border-radius:8px;padding:8px 16px;font-weight:700;font-size:.83rem;cursor:pointer;font-family:inherit">Search</button>
                </form>

                <!-- Sort -->
                <select onchange="window.location=this.value" class="sort-select">
                    <?php
                    $sort_opts = [
                        'rating_desc' => 'Rating: High to Low',
                        'rating_asc'  => 'Rating: Low to High',
                        'fees_asc'    => 'Fees: Low to High',
                        'fees_desc'   => 'Fees: High to Low',
                        'rank_asc'    => 'Rank: Best First',
                        'newest'      => 'Newest First',
                    ];
                    foreach ($sort_opts as $val => $label):
                        $url = filter_url(['sort' => $val]);
                    ?>
                    <option value="<?php echo $url; ?>" <?php echo ($sort === $val) ? 'selected' : ''; ?>>
                        <?php echo $label; ?>
                    </option>
                    <?php endforeach; ?>
                </select>

                <!-- Post College button (logged in) -->
                <?php if ($this->session->userdata('user_id')): ?>
                <a href="<?php echo base_url('colleges/post'); ?>" class="post-college-btn">
                    <i class="bi bi-plus-circle me-1"></i>Post College
                </a>
                <?php endif; ?>
            </div>
        </div>

        <?php if (empty($colleges)): ?>
            <div class="text-center py-5">
                <i class="bi bi-search" style="font-size:3rem;color:#cbd5e1;display:block;margin-bottom:16px"></i>
                <h5 style="font-weight:800;margin-bottom:8px;color:#1e293b">No colleges found</h5>
                <p style="color:#64748b;margin-bottom:20px">Try adjusting your filters or search terms.</p>
                <a href="<?php echo base_url('colleges'); ?>" class="btn btn-primary px-4 fw-700">
                    <i class="bi bi-arrow-left me-2"></i>Clear All Filters
                </a>
            </div>
        <?php else: ?>

        <div class="row g-4">
            <?php foreach ($colleges as $c): ?>
            <div class="col-lg-4 col-md-6">
                <div class="clg-card">

                    <!-- Image area -->
                    <div class="clg-card-img">
                        <?php if (!empty($c['image'])): ?>
                            <img src="<?php echo base_url('assets/uploads/colleges/' . html_escape($c['image'])); ?>"
                                 alt="<?php echo html_escape($c['name']); ?>">
                        <?php else: ?>
                            <div class="clg-card-placeholder">
                                <i class="bi bi-building"></i>
                            </div>
                        <?php endif; ?>

                        <!-- Rating badge top-left -->
                        <?php if (!empty($c['rating'])): ?>
                        <div class="clg-img-rating">
                            <i class="bi bi-star-fill"></i>
                            <?php echo number_format((float)$c['rating'], 0); ?>
                        </div>
                        <?php endif; ?>

                        <!-- NAAC badge top-right (before wishlist) -->
                        <?php if (!empty($c['accreditation'])): ?>
                        <div class="clg-img-naac"><?php echo html_escape($c['accreditation']); ?></div>
                        <?php endif; ?>

                        <!-- Wishlist heart -->
                        <?php if ($this->session->userdata('user_id')): ?>
                        <a href="<?php echo base_url('wishlist/add/' . (int)$c['id']); ?>"
                           class="clg-wishlist-btn" title="Add to wishlist">
                            <i class="bi bi-heart"></i>
                        </a>
                        <?php endif; ?>
                    </div>

                    <!-- Card body -->
                    <div class="clg-card-body">
                        <h3 class="clg-card-name"><?php echo html_escape($c['name']); ?></h3>

                        <div class="clg-card-location">
                            <i class="bi bi-geo-alt-fill"></i>
                            <?php echo html_escape(strtoupper($c['city'] ?? '')); ?>,
                            <?php echo html_escape(strtoupper($c['state'] ?? '')); ?>
                        </div>

                        <!-- Branches as chips -->
                        <?php if (!empty($c['branches'])): ?>
                        <div class="clg-branches">
                            <?php
                            $branches = array_filter(array_map('trim', explode(',', $c['branches'])));
                            $show     = array_slice($branches, 0, 3);
                            foreach ($show as $b): ?>
                            <span class="clg-branch-chip"><?php echo html_escape($b); ?></span>
                            <?php endforeach;
                            if (count($branches) > 3): ?>
                            <span class="clg-branch-chip clg-branch-more">+<?php echo count($branches) - 3; ?> more</span>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>

                        <!-- Footer: fees + rating + CTA -->
                        <div class="clg-card-footer">
                            <div>
                                <div style="font-size:.7rem;color:#94a3b8;font-weight:600;margin-bottom:2px">Starting from</div>
                                <div class="clg-fees">
                                    <?php if (!empty($c['fees'])): ?>
                                        ₹ <?php echo number_format((float)$c['fees'] / 100000, 1); ?> Lakhs
                                    <?php else: ?>
                                        <span style="color:#94a3b8;font-size:.82rem">N/A</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <?php if (!empty($c['rating'])): ?>
                                <div class="clg-rating-badge">
                                    <i class="bi bi-star-fill"></i>
                                    <?php echo number_format((float)$c['rating'], 0); ?>
                                </div>
                                <?php endif; ?>
                                <a href="<?php echo base_url('colleges/detail/' . (int)$c['id']); ?>"
                                   class="clg-view-btn">View Details</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <?php if (!empty($pagination)): ?>
        <div class="mt-5"><?php echo $pagination; ?></div>
        <?php endif; ?>

        <?php endif; ?>
    </div><!-- /col right -->
</div><!-- /row -->
</div><!-- /container -->

<style>
/* ── Category tab bar ──────────────────────────── */
.cat-tab-bar {
    background: #fff;
    border-bottom: 1.5px solid #e2e8f0;
    position: sticky; top: 0; z-index: 100;
    box-shadow: 0 2px 8px rgba(0,0,0,.04);
}
.cat-tab-list {
    display: flex; overflow-x: auto;
    scrollbar-width: none;
}
.cat-tab-list::-webkit-scrollbar { display: none; }
.cat-tab {
    display: flex; flex-direction: column; align-items: center; gap: 4px;
    padding: 14px 24px 10px;
    text-decoration: none; color: #64748b;
    font-size: .75rem; font-weight: 700;
    border-bottom: 2.5px solid transparent;
    transition: .18s; white-space: nowrap; min-width: 80px;
}
.cat-tab i { font-size: 1.2rem; }
.cat-tab:hover { color: #e53935; }
.cat-tab.active { color: #e53935; border-bottom-color: #e53935; }

/* ── Filter panel ─────────────────────────────── */
.filter-panel {
    background: #fff; border: 1.5px solid #e2e8f0;
    border-radius: 14px; overflow: hidden;
    position: sticky; top: 72px;
}
.filter-panel-head {
    display: flex; align-items: center; justify-content: space-between;
    padding: 14px 18px; border-bottom: 1.5px solid #f1f5f9;
    font-weight: 800; font-size: .88rem; color: #1e293b; background: #fafafa;
}
.filter-clear-btn { font-size: .75rem; font-weight: 700; color: #e53935; text-decoration: none; }
.filter-clear-btn:hover { text-decoration: underline; }
.filter-group { padding: 14px 18px; border-bottom: 1px solid #f1f5f9; }
.filter-group-label {
    font-size: .68rem; font-weight: 800; letter-spacing: .6px;
    color: #94a3b8; margin-bottom: 8px;
}
.filter-select, .filter-input {
    width: 100%; padding: 8px 12px; border: 1.5px solid #e2e8f0;
    border-radius: 8px; font-size: .82rem; font-family: inherit;
    color: #1e293b; background: #fff; outline: none; transition: border-color .15s;
}
.filter-input { flex: 1; }
.filter-select:focus, .filter-input:focus { border-color: #2563eb; }
.filter-apply-btn {
    display: block; width: calc(100% - 36px); margin: 14px 18px 18px;
    padding: 10px; background: #1e293b; color: #fff; border: none;
    border-radius: 8px; font-weight: 800; font-size: .85rem;
    cursor: pointer; font-family: inherit; transition: background .18s;
}
.filter-apply-btn:hover { background: #0f172a; }

/* ── Content header ───────────────────────────── */
.colleges-content-head {
    display: flex; align-items: flex-start;
    justify-content: space-between;
    margin-bottom: 22px; flex-wrap: wrap; gap: 12px;
}
.explore-title { font-size: 1.4rem; font-weight: 900; color: #0f172a; margin: 0 0 4px; }
.explore-count { font-size: .83rem; color: #64748b; margin: 0; }
.sort-select {
    padding: 8px 14px; border: 1.5px solid #e2e8f0; border-radius: 8px;
    font-size: .82rem; font-family: inherit; color: #1e293b; outline: none;
    cursor: pointer; background: #fff;
}
.post-college-btn {
    background: #f59e0b; color: #fff; border-radius: 8px; padding: 8px 16px;
    font-weight: 800; font-size: .82rem; text-decoration: none;
    display: inline-flex; align-items: center; transition: background .18s;
}
.post-college-btn:hover { background: #d97706; color: #fff; }

/* ── College cards ────────────────────────────── */
.clg-card {
    background: #fff; border-radius: 14px; border: 1.5px solid #e2e8f0;
    overflow: hidden; transition: transform .22s, box-shadow .22s;
    height: 100%; display: flex; flex-direction: column;
}
.clg-card:hover { transform: translateY(-4px); box-shadow: 0 14px 32px rgba(0,0,0,.1); }
.clg-card-img {
    position: relative; height: 185px; overflow: hidden;
    background: #f1f5f9; flex-shrink: 0;
}
.clg-card-img img { width: 100%; height: 100%; object-fit: cover; transition: transform .4s; }
.clg-card:hover .clg-card-img img { transform: scale(1.04); }
.clg-card-placeholder {
    width: 100%; height: 100%;
    display: flex; align-items: center; justify-content: center;
    font-size: 3.5rem; color: #cbd5e1;
    background: linear-gradient(135deg,#f1f5f9,#e8edf3);
}
.clg-img-rating {
    position: absolute; top: 10px; left: 10px;
    background: rgba(15,23,42,.75); color: #fff;
    border-radius: 20px; padding: 4px 10px; font-size: .75rem; font-weight: 800;
    display: flex; align-items: center; gap: 4px; backdrop-filter: blur(4px);
}
.clg-img-rating i { color: #f59e0b; }
.clg-img-naac {
    position: absolute; top: 10px; right: 42px;
    background: #f59e0b; color: #fff;
    border-radius: 20px; padding: 4px 10px; font-size: .7rem; font-weight: 800;
}
.clg-wishlist-btn {
    position: absolute; top: 10px; right: 10px;
    background: rgba(255,255,255,.92); border-radius: 50%;
    width: 30px; height: 30px;
    display: flex; align-items: center; justify-content: center;
    text-decoration: none; color: #dc2626; font-size: .82rem; transition: .18s;
}
.clg-wishlist-btn:hover { background: #dc2626; color: #fff; }
.clg-card-body { padding: 16px; display: flex; flex-direction: column; flex: 1; }
.clg-card-name {
    font-size: .92rem; font-weight: 800; color: #0f172a;
    margin-bottom: 6px; line-height: 1.35;
    display: -webkit-box; -webkit-line-clamp: 2;
    -webkit-box-orient: vertical; overflow: hidden;
}
.clg-card-location {
    font-size: .75rem; color: #64748b; margin-bottom: 10px;
    display: flex; align-items: center; gap: 4px;
}
.clg-card-location i { color: #2563eb; }
.clg-branches { display: flex; flex-wrap: wrap; gap: 5px; margin-bottom: 12px; }
.clg-branch-chip {
    background: #f1f5f9; color: #475569;
    font-size: .66rem; font-weight: 700; padding: 3px 8px; border-radius: 4px;
    text-transform: uppercase; letter-spacing: .3px;
}
.clg-branch-more { background: #e2e8f0; color: #64748b; }
.clg-card-footer {
    display: flex; align-items: flex-end; justify-content: space-between;
    margin-top: auto; padding-top: 12px; border-top: 1px solid #f1f5f9;
}
.clg-fees { font-size: .95rem; font-weight: 900; color: #e53935; }
.clg-rating-badge {
    background: #0f172a; color: #fff; border-radius: 20px;
    padding: 4px 10px; font-size: .75rem; font-weight: 800;
    display: flex; align-items: center; gap: 4px;
}
.clg-rating-badge i { color: #f59e0b; }
.clg-view-btn {
    background: #2563eb; color: #fff; border-radius: 8px; padding: 8px 16px;
    font-size: .78rem; font-weight: 800; text-decoration: none; transition: background .18s;
}
.clg-view-btn:hover { background: #1d4ed8; color: #fff; }

/* Pagination */
.pagination .page-link {
    border-radius: 8px !important; margin: 0 3px;
    font-weight: 700; color: #2563eb; border: 1.5px solid #e2e8f0;
}
.pagination .page-item.active .page-link {
    background: #2563eb; border-color: #2563eb; color: #fff;
}

@media (max-width: 767px) {
    .colleges-content-head { flex-direction: column; }
    .clg-card-img { height: 160px; }
    .cat-tab { padding: 12px 16px 8px; min-width: 65px; }
}
</style>