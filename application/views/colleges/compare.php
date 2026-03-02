<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="cmp-page">
<!-- Page Header -->
<div class="cmp-header">
    <div class="container">
        <h1 class="cmp-title"><i class="bi bi-bar-chart-steps me-2"></i>College Comparator</h1>
        <p class="cmp-sub">Compare colleges side-by-side to make the best decision</p>
    </div>
</div>

<div class="container cmp-container">

    <!-- ===== SELECTOR ROW ===== -->
    <div class="cmp-selector-card">
        <form method="get" action="<?php echo base_url('compare'); ?>" id="compareForm">
            <div class="cmp-sel-grid">
                <div class="cmp-sel-block">
                    <label class="cmp-sel-label"><i class="bi bi-building me-1"></i>College A</label>
                    <select name="college1" class="cmp-sel-input" required onchange="this.form.submit()">
                        <option value="">Select First College...</option>
                        <?php foreach ($all_colleges as $col): ?>
                        <option value="<?php echo $col['id']; ?>" <?php echo (isset($colleges[0]) && $colleges[0]['id'] == $col['id']) ? 'selected' : ''; ?>>
                            <?php echo html_escape($col['name']); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="cmp-vs-badge">VS</div>
                <div class="cmp-sel-block">
                    <label class="cmp-sel-label"><i class="bi bi-building me-1"></i>College B</label>
                    <select name="college2" class="cmp-sel-input" onchange="this.form.submit()">
                        <option value="">Select Second College...</option>
                        <?php foreach ($all_colleges as $col): ?>
                        <option value="<?php echo $col['id']; ?>" <?php echo (isset($colleges[1]) && $colleges[1]['id'] == $col['id']) ? 'selected' : ''; ?>>
                            <?php echo html_escape($col['name']); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </form>
    </div>

    <?php if (count($colleges) === 2):
        $a = $colleges[0];
        $b = $colleges[1];

        // Helper: winner logic
        function winner($va, $vb, $higher_is_better = true) {
            if (!$va && !$vb) return 'tie';
            if (!$va) return 'b';
            if (!$vb) return 'a';
            $na = floatval(str_replace(['₹',',','#',' '], '', $va));
            $nb = floatval(str_replace(['₹',',','#',' '], '', $vb));
            if ($na == $nb) return 'tie';
            return ($higher_is_better ? ($na > $nb ? 'a' : 'b') : ($na < $nb ? 'a' : 'b'));
        }
    ?>

    <!-- ===== OVERVIEW CARDS ===== -->
    <div class="cmp-overview-row">
        <?php foreach ([$a, $b] as $idx => $c): ?>
        <div class="cmp-overview-card <?php echo $idx === 0 ? 'cmp-card-a' : 'cmp-card-b'; ?>">
            <div class="cmp-ov-header">
                <div class="cmp-ov-label"><?php echo $idx === 0 ? 'College A' : 'College B'; ?></div>
                <div class="cmp-ov-icon"><i class="bi bi-building-fill"></i></div>
            </div>
            <h2 class="cmp-ov-name"><?php echo html_escape($c['name']); ?></h2>
            <div class="cmp-ov-location"><i class="bi bi-geo-alt-fill"></i> <?php echo html_escape($c['city']); ?>, <?php echo html_escape($c['state']); ?></div>
            <div class="cmp-ov-tags">
                <span class="cmp-tag"><?php echo ucfirst(html_escape($c['category'] ?? 'N/A')); ?></span>
                <?php if (!empty($c['rating'])): ?><span class="cmp-tag"><i class="bi bi-star-fill" style="color:#f59e0b"></i> <?php echo $c['rating']; ?>/5</span><?php endif; ?>
                <?php if (!empty($c['is_verified'])): ?><span class="cmp-tag cmp-verified"><i class="bi bi-patch-check-fill"></i> Verified</span><?php endif; ?>
            </div>
            <a href="<?php echo base_url('colleges/detail/'.(int)$c['id']); ?>" class="cmp-ov-btn">View Full Profile <i class="bi bi-arrow-right"></i></a>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- ===== DETAILED COMPARISON TABLE ===== -->
    <div class="cmp-table-card">
        <div class="cmp-table-hdr"><i class="bi bi-table me-2"></i>Detailed Comparison</div>
        <table class="cmp-table">
            <thead>
                <tr>
                    <th class="cmp-th-feature">Parameter</th>
                    <th class="cmp-th-a"><?php echo html_escape($a['name']); ?></th>
                    <th class="cmp-th-b"><?php echo html_escape($b['name']); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php
                $rows = [
                    ['label' => 'City', 'key_a' => $a['city'], 'key_b' => $b['city'], 'icon' => 'bi-geo-alt-fill', 'type' => 'text'],
                    ['label' => 'State', 'key_a' => $a['state'], 'key_b' => $b['state'], 'icon' => 'bi-map', 'type' => 'text'],
                    ['label' => 'Category', 'key_a' => ucfirst($a['category'] ?? 'N/A'), 'key_b' => ucfirst($b['category'] ?? 'N/A'), 'icon' => 'bi-grid-3x3-gap', 'type' => 'text'],
                    ['label' => 'Annual Fees', 'key_a' => !empty($a['fees']) ? '₹'.number_format($a['fees']) : null, 'key_b' => !empty($b['fees']) ? '₹'.number_format($b['fees']) : null, 'icon' => 'bi-currency-rupee', 'type' => 'lower_better', 'raw_a' => $a['fees'] ?? 0, 'raw_b' => $b['fees'] ?? 0],
                    ['label' => 'Overall Rating', 'key_a' => !empty($a['rating']) ? $a['rating'].'/5' : null, 'key_b' => !empty($b['rating']) ? $b['rating'].'/5' : null, 'icon' => 'bi-star-fill', 'type' => 'higher_better', 'raw_a' => $a['rating'] ?? 0, 'raw_b' => $b['rating'] ?? 0],
                    ['label' => 'State Rank', 'key_a' => !empty($a['state_rank']) ? '#'.$a['state_rank'] : null, 'key_b' => !empty($b['state_rank']) ? '#'.$b['state_rank'] : null, 'icon' => 'bi-trophy-fill', 'type' => 'lower_better', 'raw_a' => $a['state_rank'] ?? 9999, 'raw_b' => $b['state_rank'] ?? 9999],
                    ['label' => 'National Rank', 'key_a' => !empty($a['national_rank']) ? '#'.$a['national_rank'] : null, 'key_b' => !empty($b['national_rank']) ? '#'.$b['national_rank'] : null, 'icon' => 'bi-award-fill', 'type' => 'lower_better', 'raw_a' => $a['national_rank'] ?? 9999, 'raw_b' => $b['national_rank'] ?? 9999],
                    ['label' => 'Branches', 'key_a' => $a['branches'] ?? null, 'key_b' => $b['branches'] ?? null, 'icon' => 'bi-mortarboard-fill', 'type' => 'text'],
                    ['label' => 'Placement', 'key_a' => !empty($a['placement']) ? substr(strip_tags($a['placement']), 0, 120).'...' : null, 'key_b' => !empty($b['placement']) ? substr(strip_tags($b['placement']), 0, 120).'...' : null, 'icon' => 'bi-briefcase-fill', 'type' => 'text'],
                ];

                foreach ($rows as $row):
                    $win = 'tie';
                    if ($row['type'] === 'higher_better') {
                        $win = ($row['raw_a'] > $row['raw_b']) ? 'a' : (($row['raw_a'] < $row['raw_b']) ? 'b' : 'tie');
                    } elseif ($row['type'] === 'lower_better') {
                        $ra = $row['raw_a']; $rb = $row['raw_b'];
                        if ($ra && $rb) $win = ($ra < $rb) ? 'a' : (($ra > $rb) ? 'b' : 'tie');
                    }
                ?>
                <tr class="cmp-row">
                    <td class="cmp-td-feature"><i class="bi <?php echo $row['icon']; ?> me-2"></i><?php echo $row['label']; ?></td>
                    <td class="cmp-td-val <?php echo ($win === 'a') ? 'cmp-win' : ''; ?>">
                        <?php if ($win === 'a'): ?><span class="cmp-win-badge"><i class="bi bi-trophy-fill"></i> Better</span><?php endif; ?>
                        <?php echo $row['key_a'] ? nl2br(html_escape($row['key_a'])) : '<span class="cmp-na">N/A</span>'; ?>
                    </td>
                    <td class="cmp-td-val <?php echo ($win === 'b') ? 'cmp-win' : ''; ?>">
                        <?php if ($win === 'b'): ?><span class="cmp-win-badge"><i class="bi bi-trophy-fill"></i> Better</span><?php endif; ?>
                        <?php echo $row['key_b'] ? nl2br(html_escape($row['key_b'])) : '<span class="cmp-na">N/A</span>'; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- ===== PROS & CONS ANALYSIS ===== -->
    <div class="cmp-proscons-row">
        <?php foreach ([$a, $b] as $idx => $c):
            // Generate pros & cons dynamically
            $pros = [];
            $cons = [];
            $other = ($idx === 0) ? $b : $a;

            if (!empty($c['rating'])) {
                if ($c['rating'] >= 4.0) $pros[] = 'Excellent overall rating ('.($c['rating']).'/5)';
                elseif ($c['rating'] >= 3.0) $pros[] = 'Good overall rating ('.($c['rating']).'/5)';
                else $cons[] = 'Below average rating ('.($c['rating']).'/5)';
            }
            if (!empty($c['fees']) && !empty($other['fees'])) {
                if ($c['fees'] < $other['fees']) $pros[] = 'Lower annual fees (₹'.number_format($c['fees']).')';
                else $cons[] = 'Higher annual fees compared to '.html_escape($other['name']);
            } elseif (!empty($c['fees']) && $c['fees'] < 100000) {
                $pros[] = 'Affordable fees structure';
            }
            if (!empty($c['national_rank'])) {
                if ($c['national_rank'] <= 50) $pros[] = 'Top 50 nationally ranked (#'.$c['national_rank'].')';
                elseif ($c['national_rank'] <= 200) $pros[] = 'Nationally recognised institution (#'.$c['national_rank'].')';
            }
            if (!empty($c['state_rank'])) {
                if ($c['state_rank'] <= 10) $pros[] = 'Top 10 in the state (#'.$c['state_rank'].')';
            }
            if (!empty($c['placement'])) {
                $pros[] = 'Placement data available';
            } else {
                $cons[] = 'No placement data provided';
            }
            if (!empty($c['branches'])) {
                $brCount = count(array_filter(explode(',', $c['branches'])));
                if ($brCount >= 5) $pros[] = $brCount.'+ branches / programmes offered';
            }
            if (empty($c['national_rank']) && empty($c['state_rank'])) {
                $cons[] = 'No national/state ranking data';
            }
            if (empty($c['fees'])) $cons[] = 'Fee structure not disclosed';
        ?>
        <div class="cmp-pc-card">
            <div class="cmp-pc-header <?php echo $idx === 0 ? 'cmp-pc-a' : 'cmp-pc-b'; ?>">
                <h4><?php echo html_escape($c['name']); ?></h4>
            </div>
            <div class="cmp-pc-body">
                <div class="cmp-pros">
                    <div class="cmp-pc-sec-title cmp-pros-title"><i class="bi bi-check-circle-fill"></i> Strengths</div>
                    <?php if ($pros): ?>
                        <?php foreach ($pros as $pro): ?>
                        <div class="cmp-pc-item cmp-pro-item"><i class="bi bi-check2"></i> <?php echo $pro; ?></div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="cmp-pc-item cmp-na-item">No notable strengths identified</div>
                    <?php endif; ?>
                </div>
                <div class="cmp-cons mt-3">
                    <div class="cmp-pc-sec-title cmp-cons-title"><i class="bi bi-x-circle-fill"></i> Weaknesses</div>
                    <?php if ($cons): ?>
                        <?php foreach ($cons as $con): ?>
                        <div class="cmp-pc-item cmp-con-item"><i class="bi bi-x"></i> <?php echo $con; ?></div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="cmp-pc-item cmp-na-item">No notable weaknesses identified</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- ===== VERDICT ===== -->
    <?php
    $score_a = 0; $score_b = 0;
    if (!empty($a['rating'])) $score_a += floatval($a['rating']) * 20;
    if (!empty($b['rating'])) $score_b += floatval($b['rating']) * 20;
    if (!empty($a['national_rank']) && !empty($b['national_rank'])) {
        if ($a['national_rank'] < $b['national_rank']) $score_a += 20; else $score_b += 20;
    }
    if (!empty($a['state_rank']) && !empty($b['state_rank'])) {
        if ($a['state_rank'] < $b['state_rank']) $score_a += 10; else $score_b += 10;
    }
    if (!empty($a['fees']) && !empty($b['fees'])) {
        if ($a['fees'] < $b['fees']) $score_a += 10; else $score_b += 10;
    }
    if (!empty($a['placement'])) $score_a += 10;
    if (!empty($b['placement'])) $score_b += 10;
    $total = max($score_a + $score_b, 1);
    $pct_a = round($score_a / $total * 100);
    $pct_b = 100 - $pct_a;
    $winner_name = ($score_a > $score_b) ? html_escape($a['name']) : (($score_b > $score_a) ? html_escape($b['name']) : 'Tie');
    ?>
    <div class="cmp-verdict-card">
        <div class="cmp-verdict-hdr"><i class="bi bi-lightbulb-fill me-2"></i>Our Verdict</div>
        <div class="cmp-verdict-body">
            <?php if ($score_a !== $score_b): ?>
            <p class="cmp-verdict-text">Based on ratings, rankings, fees and placement data, <strong><?php echo $winner_name; ?></strong> scores higher overall. However, the best choice depends on your specific requirements, preferred location, and career goals.</p>
            <?php else: ?>
            <p class="cmp-verdict-text">Both colleges appear to be equally matched based on available data. We recommend visiting both campuses and speaking with current students before making your final decision.</p>
            <?php endif; ?>
            <div class="cmp-score-bar-wrap">
                <div class="cmp-score-label-a"><?php echo html_escape($a['name']); ?> <b>(<?php echo $pct_a; ?>%)</b></div>
                <div class="cmp-score-bar">
                    <div class="cmp-score-fill-a" style="width:<?php echo $pct_a; ?>%"></div>
                    <div class="cmp-score-fill-b" style="width:<?php echo $pct_b; ?>%"></div>
                </div>
                <div class="cmp-score-label-b"><?php echo html_escape($b['name']); ?> <b>(<?php echo $pct_b; ?>%)</b></div>
            </div>
            <p class="cmp-disclaimer"><i class="bi bi-info-circle me-1"></i>Score is calculated based on available data points. Visit college pages for complete information.</p>
        </div>
    </div>

    <?php elseif (count($colleges) === 1): ?>
    <div class="cmp-prompt-card">
        <i class="bi bi-bar-chart-steps"></i>
        <h4>Select a second college to compare</h4>
        <p>You've selected <strong><?php echo html_escape($colleges[0]['name']); ?></strong>. Now choose a second college from the dropdown above to start comparing.</p>
    </div>
    <?php else: ?>
    <div class="cmp-prompt-card">
        <i class="bi bi-buildings"></i>
        <h4>Select two colleges to compare</h4>
        <p>Use the dropdowns above to select two colleges and see a detailed side-by-side comparison with pros, cons, rankings and more.</p>
    </div>
    <?php endif; ?>
</div>
</div>

<style>
.cmp-page { background:#f8fafc;min-height:100vh;padding-bottom:60px }
.cmp-header { background:linear-gradient(135deg,#0f172a,#1e3a5f);padding:40px 0 }
.cmp-title { font-size:1.8rem;font-weight:900;color:#fff;margin-bottom:6px }
.cmp-sub { color:rgba(255,255,255,.55);margin:0;font-size:.9rem }
.cmp-container { padding-top:28px }
/* Selector */
.cmp-selector-card { background:#fff;border-radius:16px;padding:24px;border:1.5px solid #e2e8f0;margin-bottom:24px;box-shadow:0 2px 8px rgba(0,0,0,.05) }
.cmp-sel-grid { display:grid;grid-template-columns:1fr auto 1fr;gap:16px;align-items:end }
.cmp-sel-label { font-size:.75rem;font-weight:800;text-transform:uppercase;letter-spacing:.5px;color:#475569;margin-bottom:8px;display:block }
.cmp-sel-input { width:100%;border:1.5px solid #e2e8f0;border-radius:10px;padding:10px 14px;font-size:.9rem;color:#1e293b;outline:none;transition:.2s;background:#fff;font-family:inherit }
.cmp-sel-input:focus { border-color:#3b82f6;box-shadow:0 0 0 3px rgba(59,130,246,.1) }
.cmp-vs-badge { background:linear-gradient(135deg,#f59e0b,#ef4444);color:#fff;font-size:1rem;font-weight:900;width:48px;height:48px;border-radius:50%;display:flex;align-items:center;justify-content:center;margin-bottom:0;flex-shrink:0;box-shadow:0 4px 12px rgba(245,158,11,.35) }
/* Overview */
.cmp-overview-row { display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:24px }
.cmp-overview-card { border-radius:16px;padding:24px;border:1.5px solid #e2e8f0 }
.cmp-card-a { background:linear-gradient(135deg,#eff6ff,#dbeafe);border-color:#bfdbfe }
.cmp-card-b { background:linear-gradient(135deg,#f0fdf4,#dcfce7);border-color:#bbf7d0 }
.cmp-ov-header { display:flex;justify-content:space-between;align-items:center;margin-bottom:12px }
.cmp-ov-label { font-size:.7rem;font-weight:900;text-transform:uppercase;letter-spacing:1px;color:#64748b }
.cmp-ov-icon { font-size:1.4rem;color:#94a3b8 }
.cmp-ov-name { font-size:1.15rem;font-weight:900;color:#0f172a;margin-bottom:8px;line-height:1.3 }
.cmp-ov-location { font-size:.82rem;color:#64748b;margin-bottom:12px }
.cmp-ov-tags { display:flex;flex-wrap:wrap;gap:6px;margin-bottom:16px }
.cmp-tag { background:rgba(255,255,255,.7);border-radius:20px;padding:4px 10px;font-size:.73rem;font-weight:700;color:#374151;display:inline-flex;align-items:center;gap:4px }
.cmp-verified { background:#dcfce7;color:#16a34a }
.cmp-ov-btn { display:inline-flex;align-items:center;gap:5px;font-size:.8rem;font-weight:700;color:#2563eb;text-decoration:none }
.cmp-ov-btn:hover { text-decoration:underline }
/* Table */
.cmp-table-card { background:#fff;border-radius:16px;border:1.5px solid #e2e8f0;margin-bottom:24px;overflow:hidden;box-shadow:0 2px 8px rgba(0,0,0,.04) }
.cmp-table-hdr { background:#f8fafc;border-bottom:1.5px solid #e2e8f0;padding:14px 20px;font-weight:700;font-size:.88rem;color:#334155 }
.cmp-table { width:100%;border-collapse:collapse }
.cmp-table th { padding:12px 16px;font-size:.75rem;font-weight:800;text-transform:uppercase;letter-spacing:.4px;border-bottom:1.5px solid #e2e8f0 }
.cmp-th-feature { background:#f8fafc;color:#475569;width:22% }
.cmp-th-a { background:#eff6ff;color:#2563eb;width:39% }
.cmp-th-b { background:#f0fdf4;color:#16a34a;width:39% }
.cmp-table td { padding:13px 16px;border-bottom:1px solid #f1f5f9;font-size:.85rem;vertical-align:top }
.cmp-td-feature { background:#f8fafc;font-weight:700;color:#475569;display:flex;align-items:center }
.cmp-td-val { color:#1e293b;position:relative }
.cmp-td-val.cmp-win { background:#f0fdf4;border-left:3px solid #22c55e }
.cmp-win-badge { display:inline-flex;align-items:center;gap:4px;background:#22c55e;color:#fff;border-radius:12px;padding:2px 8px;font-size:.65rem;font-weight:700;margin-bottom:4px }
.cmp-na { color:#cbd5e1;font-style:italic;font-size:.8rem }
.cmp-row:last-child td { border-bottom:none }
/* Pros Cons */
.cmp-proscons-row { display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:24px }
.cmp-pc-card { background:#fff;border-radius:16px;border:1.5px solid #e2e8f0;overflow:hidden }
.cmp-pc-header { padding:16px 20px }
.cmp-pc-a { background:linear-gradient(135deg,#1e3a5f,#2563eb) }
.cmp-pc-b { background:linear-gradient(135deg,#14532d,#16a34a) }
.cmp-pc-header h4 { color:#fff;font-size:.95rem;font-weight:800;margin:0 }
.cmp-pc-body { padding:16px 20px }
.cmp-pc-sec-title { font-size:.73rem;font-weight:800;text-transform:uppercase;letter-spacing:.5px;margin-bottom:8px;display:flex;align-items:center;gap:5px }
.cmp-pros-title { color:#16a34a }
.cmp-cons-title { color:#dc2626 }
.cmp-pc-item { font-size:.83rem;padding:5px 0;display:flex;align-items:flex-start;gap:7px;line-height:1.4 }
.cmp-pro-item { color:#166534 }
.cmp-pro-item i { color:#22c55e;flex-shrink:0;margin-top:2px }
.cmp-con-item { color:#991b1b }
.cmp-con-item i { color:#ef4444;flex-shrink:0;margin-top:2px }
.cmp-na-item { color:#94a3b8;font-style:italic }
/* Verdict */
.cmp-verdict-card { background:#fff;border-radius:16px;border:1.5px solid #e2e8f0;overflow:hidden;margin-bottom:24px }
.cmp-verdict-hdr { background:linear-gradient(135deg,#0f172a,#1e3a5f);padding:14px 20px;font-weight:700;font-size:.88rem;color:#fff;display:flex;align-items:center }
.cmp-verdict-body { padding:24px }
.cmp-verdict-text { color:#334155;font-size:.9rem;line-height:1.7;margin-bottom:20px }
.cmp-score-bar-wrap { margin-bottom:12px }
.cmp-score-label-a,.cmp-score-label-b { font-size:.8rem;color:#475569;margin-bottom:4px }
.cmp-score-label-b { text-align:right }
.cmp-score-bar { display:flex;height:14px;border-radius:20px;overflow:hidden;margin-bottom:4px }
.cmp-score-fill-a { background:linear-gradient(90deg,#2563eb,#3b82f6);transition:width .8s ease }
.cmp-score-fill-b { background:linear-gradient(90deg,#16a34a,#22c55e);transition:width .8s ease }
.cmp-disclaimer { font-size:.75rem;color:#94a3b8;margin:0 }
/* Prompt */
.cmp-prompt-card { background:#fff;border-radius:16px;border:1.5px solid #e2e8f0;padding:56px 24px;text-align:center;color:#94a3b8 }
.cmp-prompt-card i { font-size:3rem;display:block;margin-bottom:14px;opacity:.4 }
.cmp-prompt-card h4 { font-weight:700;color:#475569;margin-bottom:8px }
.cmp-prompt-card p { font-size:.88rem }
@media(max-width:768px) {
    .cmp-sel-grid { grid-template-columns:1fr;gap:12px }
    .cmp-vs-badge { margin:0 auto }
    .cmp-overview-row,.cmp-proscons-row { grid-template-columns:1fr }
    .cmp-table { display:block;overflow-x:auto }
    .cmp-td-feature { display:table-cell }
}
</style>