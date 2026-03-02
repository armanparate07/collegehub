<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">My Profile</h4>
                </div>
                <div class="card-body">
                    <?php if ($this->session->flashdata('success')): ?>
                        <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
                    <?php endif; ?>
                    <form method="post" action="<?= base_url('profile/update') ?>" enctype="multipart/form-data">
                        <div class="mb-3 text-center">
                            <?php if (!empty($user['profile_pic'])): ?>
                                <img src="<?= base_url('assets/uploads/profiles/' . $user['profile_pic']) ?>" class="rounded-circle" width="100" height="100">
                            <?php else: ?>
                                <i class="bi bi-person-circle" style="font-size: 5rem;"></i>
                            <?php endif; ?>
                            <div class="mt-2">
                                <input type="file" name="profile_pic" class="form-control">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label>Name</label>
                            <input type="text" name="name" class="form-control" value="<?= html_escape($user['name']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" class="form-control" value="<?= html_escape($user['email']) ?>" disabled>
                        </div>
                        <div class="mb-3">
                            <label>Phone</label>
                            <input type="text" name="phone" class="form-control" value="<?= html_escape($user['phone'] ?? '') ?>">
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label>City</label>
                                <input type="text" name="city" class="form-control" value="<?= html_escape($user['city'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label>State</label>
                                <input type="text" name="state" class="form-control" value="<?= html_escape($user['state'] ?? '') ?>">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">Update Profile</button>
                        <a href="<?= base_url() ?>" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>