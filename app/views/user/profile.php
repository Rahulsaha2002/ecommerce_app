<?php
$pageTitle = 'My Profile';
$pageCss = ['/ecommerce_app/public/css/pages/profile.css'];
$activeNav = 'dashboard';
require_once ROOT_PATH . '/app/views/layouts/user_header.php';
?>

<div class="container user-page-section profile-page">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="profile-page__card card border-0">
                <div class="card-body p-4 p-lg-5">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
                        <div>
                            <h1 class="display-6 fw-bold mb-1">My Profile</h1>
                            <p class="text-secondary mb-0">Personal account details for your user area.</p>
                        </div>
                        <a class="btn btn-outline-secondary" href="/ecommerce_app/public/user/dashboard">Back to Dashboard</a>
                    </div>

                    <div class="row g-4">
                        <div class="col-12 col-md-6">
                            <span class="profile-page__label">Name</span>
                            <div class="fs-5 fw-semibold mt-2"><?= htmlspecialchars($user['name'] ?? ($_SESSION['user_name'] ?? 'User')) ?></div>
                        </div>
                        <div class="col-12 col-md-6">
                            <span class="profile-page__label">Email</span>
                            <div class="fs-5 fw-semibold mt-2"><?= htmlspecialchars($user['email'] ?? 'Not available') ?></div>
                        </div>
                        <div class="col-12 col-md-6">
                            <span class="profile-page__label">Role</span>
                            <div class="fs-5 fw-semibold mt-2 text-capitalize"><?= htmlspecialchars($user['role'] ?? 'user') ?></div>
                        </div>
                        <div class="col-12 col-md-6">
                            <span class="profile-page__label">Theme</span>
                            <div class="fs-5 fw-semibold mt-2">Saved in local storage</div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2 mt-4">
                        <a class="btn btn-primary" href="/ecommerce_app/public/user/orders">My Orders</a>
                        <a class="btn btn-outline-danger" href="/ecommerce_app/public/logout">Logout</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once ROOT_PATH . '/app/views/layouts/user_footer.php'; ?>