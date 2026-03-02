<div class="container py-5">
    <h2 class="mb-4">My Wishlist</h2>
    <?php if (empty($wishlist)): ?>
        <div class="alert alert-info">You have no colleges in your wishlist.</div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($wishlist as $item): ?>
            <div class="col-md-4 mb-3">
                <div class="card h-100">
                    <?php if ($item['image']): ?>
                        <img src="<?= base_url('assets/uploads/colleges/' . $item['image']) ?>" class="card-img-top" alt="<?= html_escape($item['name']) ?>">
                    <?php else: ?>
                        <div class="card-img-top bg-light text-center py-5"><i class="bi bi-building fs-1"></i></div>
                    <?php endif; ?>
                    <div class="card-body">
                        <h5 class="card-title"><?= html_escape($item['name']) ?></h5>
                        <p class="card-text"><?= html_escape($item['city']) ?>, <?= html_escape($item['state']) ?></p>
                        <p class="card-text">Rating: <?= $item['rating'] ?> / 5</p>
                        <a href="<?= base_url('colleges/detail/' . $item['id']) ?>" class="btn btn-primary">View</a>
                        <a href="<?= base_url('wishlist/remove/' . $item['id']) ?>" class="btn btn-danger" onclick="return confirm('Remove from wishlist?')">Remove</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>