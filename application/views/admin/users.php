<div class="container py-4">
    <h2>Manage Users</h2>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Active</th>
                <th>Joined</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($users as $u): ?>
            <tr>
                <td><?= $u['id'] ?></td>
                <td><?= html_escape($u['name']) ?></td>
                <td><?= html_escape($u['email']) ?></td>
                <td><?= ucfirst($u['role']) ?></td>
                <td><?= $u['is_active'] ? 'Yes' : 'No' ?></td>
                <td><?= date('d M Y', strtotime($u['created_at'])) ?></td>
                <td>
                    <a href="<?= base_url('admin/toggle_user/'.$u['id']) ?>" class="btn btn-sm btn-warning">
                        <?= $u['is_active'] ? 'Deactivate' : 'Activate' ?>
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>