<?php /** @var array $admin_ui @var array $brand @var callable $e @var callable $icon */ ?>
<header class="navbar admin-topbar">
    <div class="container-xl">
        <div class="admin-breadcrumb"><span>Không gian quản trị</span><?= $icon('chevron') ?><strong><?= $e($admin_ui['heading']) ?></strong></div>
        <div class="d-flex align-items-center gap-3">
            <a class="admin-public-link" href="<?= $e(URL::site('')) ?>"><?= $icon('external') ?><span>Xem website</span></a>
            <span class="admin-header-divider"></span>
            <div class="dropdown">
                <button class="btn btn-ghost-secondary admin-profile" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Menu tài khoản">
                    <span class="avatar avatar-sm">QT</span><span data-private-account><?= $e($admin_ui['username']) ?></span><?= $icon('chevron', 'profile-chevron') ?>
                </button>
                <div class="dropdown-menu dropdown-menu-end">
                    <div class="dropdown-header"><?= $e($admin_ui['role']) ?></div>
                    <a class="dropdown-item" href="<?= $e(URL::site('')) ?>"><?= $icon('external') ?> Xem website</a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item text-danger" href="<?= $e(URL::site('admin/auth/login') . '?logout=1') ?>" data-admin-logout><?= $icon('logout') ?> Đăng xuất</a>
                </div>
            </div>
        </div>
    </div>
</header>
