<div class="container py-4">
    <div class="row">
        <div class="col-lg-8 mx-auto">

            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                <div>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-1" style="background:none;padding:0">
                            <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>">Home</a></li>
                            <li class="breadcrumb-item active">My Colleges</li>
                        </ol>
                    </nav>
                    <h1 style="font-size:1.4rem;font-weight:800;margin:0">My Submitted Colleges</h1>
                </div>
                <a href="<?php echo base_url('colleges/post'); ?>" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i>Post New
                </a>
            </div>

            <?php if(empty($colleges)): ?>
                <div style="text-align:center;padding:60px 20px;background:var(--bg-white);border-radius:var(--radius);border:1.5px solid var(--border)">
                    <i class="bi bi-building" style="font-size:3rem;color:var(--border);display:block;margin-bottom:16px"></i>
                    <h5 style="font-weight:700;margin-bottom:8px">No colleges posted yet</h5>
                    <p style="color:var(--text-muted);margin-bottom:20px">Share college information and help students make better decisions.</p>
                    <a href="<?php echo base_url('colleges/post'); ?>" class="btn btn-primary px-4">
                        <i class="bi bi-plus-circle me-2"></i>Post Your First College
                    </a>
                </div>
            <?php else: ?>
                <?php foreach($colleges as $c): ?>
                <a href="<?php echo base_url('colleges/detail/'.(int)$c['id']); ?>" class="my-college-item">
                    <div class="my-college-icon"><i class="bi bi-building"></i></div>
                    <div style="flex:1;min-width:0">
                        <div style="font-weight:700;font-size:.95rem;margin-bottom:3px;color:var(--dark)"><?php echo html_escape($c['name']); ?></div>
                        <div style="font-size:.82rem;color:var(--text-muted)">
                            <i class="bi bi-geo-alt-fill" style="color:var(--primary)"></i>
                            <?php echo html_escape($c['city']); ?>, <?php echo html_escape($c['state']); ?>
                            &nbsp;&bull;&nbsp;
                            <?php echo ucfirst(html_escape($c['category'])); ?>
                        </div>
                        <?php if(!empty($c['rating'])): ?>
                        <div style="margin-top:5px">
                            <span class="rating-badge" style="display:inline-flex;font-size:.75rem;padding:3px 9px">
                                <i class="bi bi-star-fill me-1"></i><?php echo $c['rating']; ?>/5
                            </span>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div style="text-align:right;flex-shrink:0">
                        <div style="font-size:.78rem;color:var(--text-muted)"><?php echo date('d M Y', strtotime($c['created_at'])); ?></div>
                        <div class="tag tag-primary mt-1"><i class="bi bi-eye"></i> View</div>
                    </div>
                </a>
                <?php endforeach; ?>

                <?php if(!empty($pagination)): ?>
                    <div class="mt-4"><?php echo $pagination; ?></div>
                <?php endif; ?>
            <?php endif; ?>

        </div>
    </div>
</div>