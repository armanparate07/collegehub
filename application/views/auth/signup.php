<div class="auth-page-wrapper">
    <div class="auth-bg-shapes">
        <div class="auth-shape auth-s1"></div>
        <div class="auth-shape auth-s2"></div>
    </div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7 col-11">

                <!-- Brand -->
                <div class="auth-brand">
                    <a href="<?php echo base_url(); ?>">
                        <i class="bi bi-mortarboard-fill"></i> College<span>InfoHub</span>
                    </a>
                </div>

                <div class="auth-card">
                    <div class="auth-card-inner">
                        <div class="auth-card-head">
                            <div class="auth-icon-wrap" style="background:linear-gradient(135deg,#f0fdf4,#dcfce7);color:#16a34a">
                                <i class="bi bi-person-plus-fill"></i>
                            </div>
                            <h2 class="auth-title">Create Account</h2>
                            <p class="auth-sub">Join CollegeInfoHub — it's 100% free</p>
                        </div>

                        <?php if($this->session->flashdata('error')): ?>
                        <div class="auth-alert auth-alert-err">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <?php echo $this->session->flashdata('error'); ?>
                        </div>
                        <?php endif; ?>

                        <form action="<?php echo base_url('auth/do_signup'); ?>" method="post" class="auth-form">
                            <div class="auth-field">
                                <label class="auth-label">Full Name</label>
                                <div class="auth-input-wrap">
                                    <i class="bi bi-person-fill auth-field-icon"></i>
                                    <input type="text" name="name" class="auth-input" placeholder="Your full name" required autocomplete="name">
                                </div>
                            </div>
                            <div class="auth-field">
                                <label class="auth-label">Email Address</label>
                                <div class="auth-input-wrap">
                                    <i class="bi bi-envelope-fill auth-field-icon"></i>
                                    <input type="email" name="email" class="auth-input" placeholder="you@example.com" required autocomplete="email">
                                </div>
                            </div>
                            <div class="row g-3">
                                <div class="col-6">
                                    <div class="auth-field">
                                        <label class="auth-label">Password</label>
                                        <div class="auth-input-wrap">
                                            <i class="bi bi-lock-fill auth-field-icon"></i>
                                            <input type="password" name="password" id="signupPwd" class="auth-input" placeholder="Min 6 chars" required autocomplete="new-password">
                                            <button type="button" class="auth-eye" onclick="togglePwd('signupPwd',this)"><i class="bi bi-eye-slash"></i></button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="auth-field">
                                        <label class="auth-label">Confirm</label>
                                        <div class="auth-input-wrap">
                                            <i class="bi bi-shield-lock-fill auth-field-icon"></i>
                                            <input type="password" name="confirm_password" id="confirmPwd" class="auth-input" placeholder="Repeat" required autocomplete="new-password">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="auth-submit-btn" style="background:linear-gradient(135deg,#16a34a,#15803d)">
                                <i class="bi bi-person-check me-2"></i>Create Account
                            </button>
                        </form>

                        <div class="auth-divider"><span>Already have an account?</span></div>

                        <a href="<?php echo base_url('auth/login'); ?>" class="auth-switch-btn">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Sign In Instead
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<?php // ===== STYLES — same as login.php, include once in a shared file or repeat ===== ?>
<style>
.auth-page-wrapper{min-height:100vh;background:linear-gradient(135deg,#0f172a 0%,#1e3a5f 50%,#0f3460 100%);display:flex;align-items:center;padding:40px 0;position:relative;overflow:hidden}
.auth-bg-shapes{position:absolute;inset:0;pointer-events:none;overflow:hidden}
.auth-shape{position:absolute;border-radius:50%;opacity:.06}
.auth-s1{width:500px;height:500px;background:#3b82f6;top:-150px;right:-120px}
.auth-s2{width:350px;height:350px;background:#6366f1;bottom:-100px;left:-80px}
.auth-brand{text-align:center;margin-bottom:24px}
.auth-brand a{color:#fff;text-decoration:none;font-size:1.35rem;font-weight:900;display:inline-flex;align-items:center;gap:8px}
.auth-brand a span{color:#f59e0b}
.auth-brand i{font-size:1.6rem}
.auth-card{background:#fff;border-radius:20px;box-shadow:0 24px 64px rgba(0,0,0,.35);overflow:hidden}
.auth-card-inner{padding:36px 36px 32px}
.auth-card-head{text-align:center;margin-bottom:28px}
.auth-icon-wrap{width:60px;height:60px;background:linear-gradient(135deg,#eff6ff,#dbeafe);border-radius:16px;display:flex;align-items:center;justify-content:center;font-size:1.5rem;color:#2563eb;margin:0 auto 14px}
.auth-title{font-size:1.45rem;font-weight:900;color:#0f172a;margin-bottom:6px}
.auth-sub{font-size:.85rem;color:#64748b;margin:0}
.auth-alert{border-radius:10px;padding:10px 14px;font-size:.83rem;font-weight:600;margin-bottom:20px;display:flex;align-items:center}
.auth-alert-err{background:#fee2e2;color:#dc2626;border:1px solid #fecaca}
.auth-form{display:flex;flex-direction:column;gap:16px;margin-bottom:20px}
.auth-field{display:flex;flex-direction:column;gap:6px}
.auth-label{font-size:.75rem;font-weight:800;text-transform:uppercase;letter-spacing:.4px;color:#475569}
.auth-input-wrap{position:relative;display:flex;align-items:center}
.auth-field-icon{position:absolute;left:14px;color:#94a3b8;font-size:.9rem;pointer-events:none}
.auth-input{width:100%;border:1.5px solid #e2e8f0;border-radius:10px;padding:12px 42px;font-size:.9rem;color:#1e293b;outline:none;transition:.2s;background:#fff;font-family:inherit}
.auth-input:focus{border-color:#3b82f6;box-shadow:0 0 0 3px rgba(59,130,246,.12)}
.auth-eye{position:absolute;right:12px;background:none;border:none;color:#94a3b8;cursor:pointer;padding:4px;font-size:.9rem;display:flex;align-items:center}
.auth-submit-btn{background:linear-gradient(135deg,#2563eb,#1d4ed8);color:#fff;border:none;border-radius:12px;padding:14px;font-weight:800;font-size:.95rem;cursor:pointer;width:100%;display:flex;align-items:center;justify-content:center;transition:.2s}
.auth-submit-btn:hover{transform:translateY(-1px);box-shadow:0 8px 20px rgba(37,99,235,.35)}
.auth-divider{text-align:center;position:relative;margin:18px 0 14px}
.auth-divider::before{content:'';position:absolute;top:50%;left:0;right:0;height:1px;background:#e2e8f0}
.auth-divider span{background:#fff;position:relative;padding:0 12px;font-size:.78rem;color:#94a3b8}
.auth-switch-btn{display:flex;align-items:center;justify-content:center;width:100%;border:1.5px solid #e2e8f0;border-radius:12px;padding:12px;font-size:.88rem;font-weight:700;color:#374151;text-decoration:none;transition:.2s}
.auth-switch-btn:hover{border-color:#3b82f6;color:#2563eb;background:#eff6ff}
@media(max-width:576px){.auth-card-inner{padding:28px 22px}}
</style>
<script>
function togglePwd(id,btn){const input=document.getElementById(id);const isText=input.type==='text';input.type=isText?'password':'text';btn.innerHTML=isText?'<i class="bi bi-eye-slash"></i>':'<i class="bi bi-eye"></i>';}
</script>