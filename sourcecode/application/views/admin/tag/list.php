<?php
/** @var array $tags @var array $params @var array $permissions @var int $total @var int $pages @var array $admin_ui */
$e = function ($value) { return HTML::chars((string) $value); };
$icon = $admin_ui['icon'];
$list_url = URL::site('admin/tag/list');
$page = $params['page'];
$size = $params['size'];
$page_url = function ($number) use ($list_url, $params) {
    return $list_url . '?' . http_build_query(array_replace($params, array('page' => $number)));
};
$can_delete = $permissions['deleted'];
?>
<div class="page-header admin-page-heading">
    <div class="row align-items-center g-2">
        <div class="col"><h1 class="page-title">Thẻ nội dung</h1></div>
        <?php if ($permissions['add']): ?>
            <div class="col-auto"><a class="btn btn-primary" href="<?= $e(URL::site('admin/tag/add') . '?' . http_build_query($params)) ?>"><?= $icon('plus') ?> Thêm thẻ</a></div>
        <?php endif; ?>
    </div>
</div>
<section class="card">
    <div class="card-body border-bottom">
        <form class="row g-2 align-items-end" method="get" action="<?= $e($list_url) ?>">
            <div class="col-sm-6">
                <label class="form-label" for="tag-search">Tìm thẻ</label>
                <input class="form-control" id="tag-search" name="q" type="search" maxlength="100" value="<?= $e($params['q']) ?>" placeholder="Tên hoặc đường dẫn">
            </div>
            <div class="col-auto">
                <label class="form-label" for="tag-page-size">Số dòng</label>
                <select class="form-select" id="tag-page-size" name="size">
                    <?php foreach (array(10, 20, 50) as $option): ?><option value="<?= $option ?>"<?= $option === $size ? ' selected' : '' ?>><?= $option ?> thẻ / trang</option><?php endforeach; ?>
                </select>
            </div>
            <div class="col-auto"><button class="btn btn-primary" type="submit"><?= $icon('search') ?> Tìm kiếm</button></div>
            <?php if ($params['q'] !== ''): ?><div class="col-auto"><a class="btn" href="<?= $e($list_url) ?>">Xóa bộ lọc</a></div><?php endif; ?>
        </form>
    </div>
    <?php if ($can_delete): ?>
    <form method="post" action="<?= $e(URL::site('admin/tag/deleted')) ?>" data-tag-delete>
        <input type="hidden" name="csrf" value="<?= $e(Security::token()) ?>">
        <?php foreach ($params as $key => $value): ?><input type="hidden" name="<?= $e($key) ?>" value="<?= $e($value) ?>"><?php endforeach; ?>
        <?php if ($tags): ?><div class="px-3 py-2 border-bottom"><button class="btn btn-sm btn-outline-primary" type="submit" data-tag-delete-selected disabled>Xóa thẻ đã chọn</button></div><?php endif; ?>
    <?php endif; ?>
    <div class="table-responsive">
        <table class="table table-vcenter card-table">
            <caption class="visually-hidden">Danh sách thẻ nội dung</caption>
            <thead><tr>
                <?php if ($can_delete): ?><th class="w-1"><input class="form-check-input" type="checkbox" data-tag-select-all aria-label="Chọn tất cả thẻ trong trang"></th><?php endif; ?>
                <th>ID</th><th>Tên thẻ</th><th>Đường dẫn</th><th>Ngày tạo</th>
                <?php if ($permissions['edit'] || $can_delete): ?><th class="text-end">Thao tác</th><?php endif; ?>
            </tr></thead>
            <tbody>
            <?php foreach ($tags as $model): $tag = $model->get_data(); $id = (int) $tag->getId(); ?>
                <tr data-tag-id="<?= $id ?>">
                    <?php if ($can_delete): ?><td><input class="form-check-input" type="checkbox" name="id[]" value="<?= $id ?>" aria-label="<?= $e('Chọn ' . $tag->getName()) ?>"></td><?php endif; ?>
                    <td class="text-secondary"><?= $id ?></td>
                    <td class="fw-semibold text-break"><?= $e($tag->getName()) ?></td>
                    <td class="text-secondary text-break"><?= $e($tag->getAlias()) ?></td>
                    <td class="text-nowrap text-secondary"><?= $e(Controller_Helper_Format::format_date($tag->getCreated())) ?></td>
                    <?php if ($permissions['edit'] || $can_delete): ?>
                    <td class="text-end text-nowrap">
                        <?php if ($permissions['edit']): ?><a class="btn btn-icon btn-ghost-secondary" href="<?= $e(URL::site('admin/tag/edit') . '?' . http_build_query(array('id' => $id) + $params)) ?>" aria-label="<?= $e('Sửa ' . $tag->getName()) ?>"><?= $icon('edit') ?></a><?php endif; ?>
                        <?php if ($can_delete): ?><button class="btn btn-icon btn-ghost-danger" type="submit" name="single_id" value="<?= $id ?>" aria-label="<?= $e('Xóa ' . $tag->getName()) ?>"><?= $icon('close') ?></button><?php endif; ?>
                    </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
            <?php if (!$tags): ?><tr><td colspan="<?= 4 + (int) $can_delete + (int) ($permissions['edit'] || $can_delete) ?>"><div class="empty py-5"><p class="empty-title">Không có thẻ phù hợp</p></div></td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if ($can_delete): ?></form><?php endif; ?>
    <div class="card-footer d-flex flex-wrap align-items-center justify-content-between gap-2">
        <span class="text-secondary">Hiển thị <?= $total ? ($page - 1) * $size + 1 : 0 ?>–<?= min($total, $page * $size) ?> / <?= number_format($total) ?> thẻ</span>
        <?php if ($pages > 1): ?>
            <nav aria-label="Phân trang thẻ"><ul class="pagination m-0">
                <?php if ($page > 1): ?><li class="page-item"><a class="page-link" href="<?= $e($page_url($page - 1)) ?>" rel="prev">Trước</a></li><?php endif; ?>
                <li class="page-item active"><span class="page-link" aria-current="page"><?= $page ?> / <?= $pages ?></span></li>
                <?php if ($page < $pages): ?><li class="page-item"><a class="page-link" href="<?= $e($page_url($page + 1)) ?>" rel="next">Sau</a></li><?php endif; ?>
            </ul></nav>
        <?php endif; ?>
    </div>
</section>
