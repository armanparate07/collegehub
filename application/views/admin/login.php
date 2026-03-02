<div class="auth-page-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7">
                <div class="card auth-card">
                    <div class="auth-card-header" style="background:linear-gradient(135deg,#1a1a2e 0%,#0f3460 100%)">
                        <i class="bi bi-speedometer2" style="font-size:2.5rem;margin-bottom:10px;display:block"></i>
                        <h2>Admin Portal</h2>
                        <p>Sign in with admin credentials</p>
                    </div>
                    <div class="card-body auth-card-body">

                        <form action="<?php echo base_url('admin/do-login'); ?>" method="post">

                            <div class="mb-3">
                                <label class="form-label"><i class="bi bi-envelope-fill"></i> Admin Email</label>
                                <input type="email" name="email" class="form-control form-control-lg"
                                       placeholder="admin@collegehub.com" required>
                            </div>

                            <div class="mb-4">
                                <label class="form-label"><i class="bi bi-lock-fill"></i> Password</label>
                                <input type="password" name="password" class="form-control form-control-lg"
                                       placeholder="Enter admin password" required>
                            </div>

                            <div class="d-grid mb-3">
                                <button type="submit" class="btn btn-lg"
                                        style="background:linear-gradient(135deg,#1a1a2e,#0f3460);color:#fff;font-weight:700">
                                    <i class="bi bi-box-arrow-in-right me-2"></i>Access Admin Panel
                                </button>
                            </div>

                            <div class="text-center">
                                <a href="<?php echo base_url('auth/login'); ?>" style="color:var(--text-muted);font-size:.85rem">
                                    <i class="bi bi-arrow-left"></i> Back to main login
                                </a>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>