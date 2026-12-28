<?php /** @var array $admin_ui @var array $brand @var callable $e @var callable $icon */ ?>
<?php
$navigation_config = Kohana::$config->load('admin_navigation');
$sidebar_hidden = $navigation_config->get('sidebar_hidden');
$sidebar_disabled = $navigation_config->get('sidebar_disabled');
?>
<aside class="navbar navbar-vertical navbar-expand-lg admin-sidebar" id="sidebar" aria-label="Điều hướng quản trị">
    <div class="container-fluid">
        <a class="navbar-brand admin-brand" href="<?= $e(URL::site('admin/home/index')) ?>">
            <?php if ($brand['logo']): ?><img src="<?= $e($url_base_theme . '/' . $brand['logo']) ?>" width="42" height="42" alt=""><?php else: ?><span class="admin-brand-seal"><?= $e($brand['initials']) ?></span><?php endif; ?>
            <span><?= $e($brand['name']) ?><small>QUẢN TRỊ NỘI DUNG</small></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#admin-navigation" aria-controls="admin-navigation" aria-expanded="false" aria-label="Mở menu quản trị"><?= $icon('menu') ?></button>
        <div class="collapse navbar-collapse" id="admin-navigation">
            <nav aria-label="Các chức năng quản trị">
                <ul class="navbar-nav">
                    <?php $section = null; foreach ($admin_ui['navigation'] as $item): ?>
                        <?php if (in_array($item['key'], $sidebar_hidden, true)) continue; ?>
                        <?php $disabled = in_array($item['key'], $sidebar_disabled, true); ?>
                        <?php if ($section !== $item['section']): $section = $item['section']; ?><li class="nav-section" role="presentation"><?= $e($section) ?></li><?php endif; ?>
                        <li class="nav-item<?= $admin_ui['active'] === $item['key'] ? ' active' : '' ?>">
                            <a class="nav-link<?= $disabled ? ' disabled' : '' ?>" data-admin-module="<?= $e($item['key']) ?>"<?php if ($disabled): ?> role="link" aria-disabled="true"<?php else: ?> href="<?= $e($item['url']) ?>"<?= $admin_ui['active'] === $item['key'] ? ' aria-current="page"' : '' ?><?php endif; ?>><span class="nav-link-icon"><?= $icon($item['icon']) ?></span><span class="nav-link-title"><?= $e($item['label']) ?></span><?php if (!$disabled && $admin_ui['active'] === $item['key']): ?><span class="admin-active-dot"></span><?php endif; ?></a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </nav>
            <?php if ($admin_ui['create_url']): ?><div class="admin-sidebar-note"><span aria-hidden="true">✦</span><strong>Thêm bài viết</strong><p>Soạn tin tức mới cho website.</p><a href="<?= $e($admin_ui['create_url']) ?>">Soạn bài <?= $icon('arrow') ?></a></div><?php endif; ?>
            <div class="admin-sidebar-account"><span class="avatar avatar-sm">QT</span><div><strong data-private-account><?= $e($admin_ui['username']) ?></strong><small><?= $e($admin_ui['role']) ?></small></div></div>
        </div>
    </div>
</aside>
