<div class="container py-5">
    <h2 class="mb-4">Entrance Exams</h2>
    <div class="row">
        <?php foreach ($exams as $exam): ?>
        <div class="col-md-4 mb-3">
            <div class="card h-100">
                <?php if (isset($exam['image']) && !empty($exam['image'])): ?>
                    <img src="<?= base_url('assets/uploads/exams/' . $exam['image']) ?>" class="card-img-top" alt="<?= html_escape($exam['name']) ?>">
                <?php else: ?>
                    <div class="card-img-top bg-light text-center py-5">
                        <i class="bi bi-file-earmark-text" style="font-size: 3rem;"></i>
                    </div>
                <?php endif; ?>
                <div class="card-body">
                    <h5 class="card-title"><?= html_escape($exam['name']) ?></h5>
                    <p class="card-text"><?= substr(strip_tags($exam['overview'] ?? ''), 0, 100) ?>...</p>
                    <a href="<?= base_url('exams/' . ($exam['slug'] ?? '#')) ?>" class="btn btn-primary">View Details</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>