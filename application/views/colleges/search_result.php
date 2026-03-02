<div class="container py-4">

    <!-- Search Header -->
    <div class="search-results-header">
        <div>
            <h1 style="font-size:1.2rem;font-weight:800;margin-bottom:4px">
                Search Results
                <?php if(!empty($keyword)): ?>
                    for <span class="search-keyword-chip"><i class="bi bi-search"></i><?php echo html_escape($keyword); ?></span>
                <?php endif; ?>
            </h1>
            <p style="font-size:.84rem;color:var(--text-muted);margin:0">
                Found <strong><?php echo isset($total_results) ? (int)$total_results : 0; ?></strong> colleges
            </p>
        </div>
        <a href="<?php echo base_url('colleges'); ?>" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Browse All
        </a>
    </div>

    <?php if(!empty($colleges)): ?>
        <?php foreach($colleges as $c): ?>
        <div class="college-list-card">
            <div class="college-logo"><i class="bi bi-building"></i></div>
            <div class="college-list-body">
                <div class="college-list-name">
                    <a href="<?php echo base_url('colleges/detail/'.(int)$c['id']); ?>">
                        <?php echo html_escape($c['name']); ?>
                    </a>
                </div>
                <div class="college-meta">
                    <span class="college-meta-item"><i class="bi bi-geo-alt-fill"></i><?php echo html_escape($c['city']); ?>, <?php echo html_escape($c['state']); ?></span>
                    <span class="college-meta-item"><i class="bi bi-tag-fill"></i><?php echo ucfirst(html_escape($c['category'] ?? 'N/A')); ?></span>
                    <?php if(!empty($c['fees'])): ?><span class="college-meta-item"><i class="bi bi-currency-rupee"></i>₹<?php echo number_format($c['fees']); ?>/yr</span><?php endif; ?>
                </div>
                <div class="college-list-tags">
                    <span class="tag tag-green"><i class="bi bi-patch-check-fill"></i> Verified</span>
                    <?php if(!empty($c['state_rank'])): ?><span class="tag tag-blue"><i class="bi bi-trophy"></i> State #<?php echo $c['state_rank']; ?></span><?php endif; ?>
                    <?php if(!empty($c['national_rank'])): ?><span class="tag tag-orange"><i class="bi bi-award"></i> National #<?php echo $c['national_rank']; ?></span><?php endif; ?>
                    <?php if(!empty($c['created_at'])): ?><span class="tag">Posted <?php echo date('d M Y', strtotime($c['created_at'])); ?></span><?php endif; ?>
                </div>
            </div>
            <div class="college-list-cta">
                <?php if(!empty($c['rating'])): ?>
                    <div class="rating-badge"><i class="bi bi-star-fill"></i> <?php echo $c['rating']; ?></div>
                <?php endif; ?>
                <a href="<?php echo base_url('colleges/detail/'.(int)$c['id']); ?>" class="btn-view-details">View Details</a>
            </div>
        </div>
        <?php endforeach; ?>

        <?php if(!empty($pagination)): ?>
            <div class="mt-4"><?php echo $pagination; ?></div>
        <?php endif; ?>

    <?php else: ?>
        <div class="text-center py-5">
            <i class="bi bi-search" style="font-size:3rem;color:var(--border);display:block;margin-bottom:16px"></i>
            <h5 style="font-weight:700;margin-bottom:8px">No colleges found</h5>
            <p style="color:var(--text-muted);margin-bottom:20px">Try different keywords or browse all colleges</p>
            <a href="<?php echo base_url('colleges'); ?>" class="btn btn-primary px-4">
                <i class="bi bi-building me-2"></i>Browse All Colleges
            </a>
        </div>
    <?php endif; ?>

</div>