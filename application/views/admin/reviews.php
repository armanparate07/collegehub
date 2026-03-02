<div class="container py-4">
    <h2>Pending Reviews</h2>
    <?php if (empty($reviews)): ?>
        <div class="alert alert-info">No pending reviews.</div>
    <?php else: ?>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>College</th>
                    <th>User</th>
                    <th>Rating</th>
                    <th>Review</th>
                    <th>Submitted</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($reviews as $r): ?>
                <tr>
                    <td><?= html_escape($r['college_name']) ?></td>
                    <td><?= html_escape($r['name']) ?></td>
                    <td><?= $r['rating'] ?>/5</td>
                    <td><?= substr(html_escape($r['review']), 0, 100) ?>...</td>
                    <td><?= date('d M Y', strtotime($r['created_at'])) ?></td>
                    <td>
                        <a href="<?= base_url('admin/approve_review/'.$r['id']) ?>" class="btn btn-sm btn-success">Approve</a>
                        <a href="<?= base_url('admin/delete_review/'.$r['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>