<?php
/** @var array $admin_ui @var int|null $new_contacts @var int|null $new_comments */
$e = array('HTML', 'chars');
$icon = $admin_ui['icon'];
$brand = $admin_ui['brand'];
$shortcuts = array_filter($admin_ui['navigation'], static function ($item) { return isset($item['description']); });
$badges = array('contact' => $new_contacts ? $new_contacts . ' chưa xử lý' : '', 'comment' => $new_comments ? $new_comments . ' chờ duyệt' : '');
?>
<div class="page-header admin-page-heading">
    <div class="row align-items-center g-3"><div class="col"><h1 class="page-title">Tổng quan</h1><p><?= $e($brand['story_description']) ?></p></div><div class="col-auto"><span class="admin-today"><?= $icon('clock') ?> Hôm nay, <time datetime="<?= date('Y-m-d') ?>"><?= date('d/m/Y') ?></time></span></div></div>
</div>
<section class="card">
    <div class="card-header"><h2 class="card-title">Quản lý website</h2><div class="ms-auto d-flex gap-2"><?php if ($admin_ui['create_url']): ?><a class="btn btn-primary" href="<?= $e($admin_ui['create_url']) ?>"><?= $icon('plus') ?> Thêm bài viết</a><?php endif ?><a class="btn" href="/" target="_blank" rel="noopener">Xem website <?= $icon('external') ?></a></div></div>
    <div class="card-body"><div class="row g-3">
        <?php foreach ($shortcuts as $item): ?>
        <div class="col-md-6"><a class="module-shortcut" href="<?= $e($item['url']) ?>"><span class="module-icon tone-<?= $e($item['tone']) ?>"><?= $icon($item['icon']) ?></span><div><h3><?= $e($item['label']) ?><?php if (!empty($badges[$item['key']])): ?> <span class="badge bg-yellow-lt"><?= $e($badges[$item['key']]) ?></span><?php endif ?></h3><p><?= $e($item['description']) ?></p></div><?= $icon('arrow', 'module-arrow') ?></a></div>
        <?php endforeach ?>
        <?php if (!$shortcuts): ?><div class="col-12"><div class="empty"><p class="empty-title">Chưa có chức năng được cấp quyền</p><p class="empty-subtitle text-secondary">Liên hệ quản trị viên nếu bạn cần truy cập.</p></div></div><?php endif ?>
    </div></div>
</section>
