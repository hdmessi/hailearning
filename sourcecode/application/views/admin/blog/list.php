<?php
/** @var array $a_blog @var int $total @var int $page @var int $pages @var int $size @var array $params @var array $tag_options @var array $tags_by_blog @var array $permissions @var array $admin_ui */
$e = function ($value) { return HTML::chars((string) $value); };
$icon = $admin_ui['icon'];
$list_url = URL::site('admin/blog/list');
$return_url = $list_url . '?' . http_build_query($params);
$page_url = function ($number) use ($list_url, $params) { return $list_url . '?' . http_build_query(array_merge($params, array('page' => $number))); };
?>
<div class="page-header admin-page-heading"><div class="row align-items-center g-3"><div class="col"><div class="page-pretitle">QUẢN LÝ NỘI DUNG</div><h1 class="page-title">Tin tức</h1></div><?php if ($permissions['add']): ?><div class="col-auto"><a class="btn btn-primary" href="<?= $e(URL::site('admin/blog/add')) ?>"><?= $icon('plus') ?> Thêm bài viết</a></div><?php endif; ?></div></div>
<section class="card blog-list" data-blog-list>
    <div class="card-header"><h2 class="card-title">Bài viết</h2><span class="blog-total ms-auto"><?= number_format($total) ?> kết quả</span></div>
    <div class="card-body border-bottom">
        <form class="row g-3 align-items-end" method="get" action="<?= $e($list_url) ?>" data-blog-filter>
            <div class="col-md-4"><label class="form-label" for="searchtext">Tìm bài viết</label><div class="input-icon"><span class="input-icon-addon"><?= $icon('search') ?></span><input class="form-control" type="search" name="searchtext" id="searchtext" maxlength="200" value="<?= $e($params['searchtext']) ?>" placeholder="Tiêu đề hoặc mô tả ngắn…"></div></div>
            <div class="col-md-2"><label class="form-label" for="status-filter">Trạng thái</label><select class="form-select" name="status" id="status-filter"><option value="">Tất cả trạng thái</option><option value="1"<?= $params['status'] === '1' ? ' selected' : '' ?>>Đã xuất bản</option><option value="0"<?= $params['status'] === '0' ? ' selected' : '' ?>>Ẩn</option></select></div>
            <div class="col-md-2">
                <label class="form-label" for="tag-filter">Thẻ</label>
                <select class="form-select" name="tag" id="tag-filter">
                    <option value="">Tất cả thẻ</option>
                    <?php foreach ($tag_options as $tag_id => $name): ?>
                        <option value="<?= $tag_id ?>"<?= $params['tag'] === $tag_id ? ' selected' : '' ?>><?= $e($name) ?></option>
                    <?php endforeach; ?>
                    <?php if ($params['tag'] && !array_key_exists($params['tag'], $tag_options)): ?>
                        <option value="<?= $params['tag'] ?>" selected>Thẻ không còn tồn tại</option>
                    <?php endif; ?>
                </select>
            </div>
            <div class="col-md-2"><label class="form-label" for="page-size">Số dòng</label><select class="form-select" name="size" id="page-size"><?php foreach (array(10,20,50) as $option): ?><option value="<?= $option ?>"<?= $size === $option ? ' selected' : '' ?>><?= $option ?> bài / trang</option><?php endforeach; ?></select></div>
            <div class="col-md-2"><button class="btn btn-primary w-100" type="submit"><?= $icon('search') ?> Tìm kiếm</button></div>
            <?php if ($params['searchtext'] !== '' || $params['status'] !== '' || $params['tag']): ?><div class="col-12"><a class="blog-back" href="<?= $e($list_url) ?>">Đặt lại bộ lọc</a></div><?php endif; ?>
        </form>
    </div>
    <?php if ($permissions['deleted']): ?><div class="blog-selection" data-blog-selection hidden><span><strong data-selected-count>0</strong> bài viết được chọn</span><button class="btn btn-sm btn-outline-danger ms-auto" type="button" data-delete-selected>Xóa bài đã chọn</button><button class="btn btn-sm" type="button" data-clear-selected>Bỏ chọn</button></div><?php endif; ?>
    <div class="table-responsive"><table class="table table-vcenter card-table blog-table"><caption class="visually-hidden">Danh sách bài viết</caption><thead><tr><?php if ($permissions['deleted']): ?><th class="w-1"><input class="form-check-input" type="checkbox" aria-label="Chọn tất cả bài viết trong trang" data-blog-select-all></th><?php endif; ?><th>Bài viết</th><th>Thẻ</th><th>Trạng thái</th><th>Ưu tiên</th><th>Ngày đăng</th><th class="text-end">Thao tác</th></tr></thead><tbody>
    <?php foreach ($a_blog as $model): $blog = $model->get_data(); $id = (int) $blog->getId(); $image = (string) $blog->getImage(); ?>
        <tr data-blog-row data-blog-id="<?= $id ?>"><?php if ($permissions['deleted']): ?><td><input class="form-check-input" type="checkbox" value="<?= $id ?>" aria-label="<?= $e('Chọn ' . $blog->getTitle()) ?>" data-blog-select></td><?php endif; ?>
            <td><div class="blog-title-cell"><?php if ($image): ?><img class="blog-thumb" src="<?= $e($image) ?>" alt="" loading="lazy" data-blog-thumbnail><span class="blog-thumb blog-thumb-fallback" hidden><?= $icon('image') ?></span><?php else: ?><span class="blog-thumb blog-thumb-fallback"><?= $icon('image') ?></span><?php endif; ?><div><span class="blog-row-title"><?= $e($blog->getTitle()) ?></span><p class="blog-row-summary"><?= $e(mb_substr(strip_tags((string) $blog->getShort_Description()), 0, 140)) ?></p><small class="text-secondary">#<?= $id ?></small></div></div></td>
            <td>
                <?php if (empty($tags_by_blog[$id])): ?><span class="text-secondary">—</span>
                <?php else: ?><div class="d-flex flex-wrap gap-1">
                    <?php foreach ($tags_by_blog[$id] as $tag_name): ?><span class="badge bg-teal-lt"><?= $e($tag_name) ?></span><?php endforeach; ?>
                </div><?php endif; ?>
            </td>
            <td><span class="blog-status <?= $blog->getActive() == 1 ? 'is-published' : 'is-hidden' ?>"><span></span><?= $blog->getActive() == 1 ? 'Đã xuất bản' : 'Ẩn' ?></span></td>
            <td><?= (int) $blog->getOrder_No() ?></td><td class="text-nowrap text-secondary"><?= $e(Controller_Helper_Format::format_date($blog->getPublished_At())) ?></td>
            <td><div class="blog-row-actions"><?php if ($blog->getActive() == 1): ?><a class="btn btn-icon btn-ghost-secondary" href="<?= $e('/blog/' . $blog->getAlias()) ?>" target="_blank" rel="noopener" aria-label="<?= $e('Xem ' . $blog->getTitle()) ?>"><?= $icon('external') ?></a><?php endif; ?><?php if ($permissions['edit']): ?><a class="btn btn-icon btn-ghost-secondary" href="<?= $e(URL::site('admin/blog/edit') . '?id=' . $id . '&redirect=' . rawurlencode($return_url)) ?>" aria-label="<?= $e('Sửa ' . $blog->getTitle()) ?>"><?= $icon('edit') ?></a><?php endif; ?><?php if ($permissions['active']): ?><button class="btn btn-icon btn-ghost-secondary" type="button" data-blog-action="active" data-id="<?= $id ?>" data-title="<?= $e($blog->getTitle()) ?>" data-active="<?= $blog->getActive() == 1 ? '1' : '0' ?>" aria-label="<?= $blog->getActive() == 1 ? 'Ẩn bài viết' : 'Xuất bản bài viết' ?>"><?= $icon($blog->getActive() == 1 ? 'eye' : 'upload') ?></button><?php endif; ?><?php if ($permissions['deleted']): ?><button class="btn btn-icon btn-ghost-danger" type="button" data-blog-action="deleted" data-id="<?= $id ?>" data-title="<?= $e($blog->getTitle()) ?>" aria-label="<?= $e('Xóa ' . $blog->getTitle()) ?>"><?= $icon('close') ?></button><?php endif; ?></div></td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$a_blog): ?><tr><td colspan="<?= $permissions['deleted'] ? '7' : '6' ?>"><div class="empty py-5"><div class="empty-icon"><?= $icon('book') ?></div><p class="empty-title">Chưa có bài viết phù hợp</p><p class="empty-subtitle text-secondary">Thử từ khóa khác hoặc đặt lại bộ lọc.</p><div class="empty-action"><a class="btn" href="<?= $e($list_url) ?>">Đặt lại bộ lọc</a></div></div></td></tr><?php endif; ?>
    </tbody></table></div>
    <div class="card-footer d-flex flex-wrap align-items-center justify-content-between gap-3"><span class="text-secondary small" data-blog-result-count>Hiển thị <?= $total ? ($page - 1) * $size + 1 : 0 ?>–<?= min($total, $page * $size) ?> / <?= number_format($total) ?> bài viết</span><nav aria-label="Phân trang bài viết"><ul class="pagination m-0"><?php if ($page > 1): ?><li class="page-item"><a class="page-link" href="<?= $e($page_url($page - 1)) ?>">Trước</a></li><?php endif; ?><?php if ($page > 3): ?><li class="page-item"><a class="page-link" href="<?= $e($page_url(1)) ?>">1</a></li><?php endif; ?><?php for ($number = max(1, $page - 2); $number <= min($pages, $page + 2); $number++): ?><li class="page-item<?= $number === $page ? ' active' : '' ?>"><?php if ($number === $page): ?><span class="page-link" aria-current="page"><?= $number ?></span><?php else: ?><a class="page-link" href="<?= $e($page_url($number)) ?>"><?= $number ?></a><?php endif; ?></li><?php endfor; ?><?php if ($page < $pages - 2): ?><li class="page-item"><a class="page-link" href="<?= $e($page_url($pages)) ?>"><?= $pages ?></a></li><?php endif; ?><?php if ($page < $pages): ?><li class="page-item"><a class="page-link" href="<?= $e($page_url($page + 1)) ?>">Sau</a></li><?php endif; ?></ul></nav></div>
</section>
<div class="modal fade" id="blog-confirm" tabindex="-1" aria-labelledby="blog-confirm-title" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content"><form method="post" action="<?= $e(URL::site('admin/blog/deleted')) ?>" data-blog-confirm-form data-active-url="<?= $e(URL::site('admin/blog/active')) ?>" data-delete-url="<?= $e(URL::site('admin/blog/deleted')) ?>"><input type="hidden" name="csrf" value="<?= $e(Security::token()) ?>"><input type="hidden" name="redirect" value="<?= $e($return_url) ?>"><div data-confirm-ids></div><div class="modal-header"><h2 class="modal-title" id="blog-confirm-title">Xác nhận thao tác</h2><button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Đóng"></button></div><div class="modal-body" data-confirm-description></div><div class="modal-footer"><button class="btn" type="button" data-bs-dismiss="modal">Hủy</button><button class="btn btn-primary" type="submit" data-confirm-submit>Xác nhận</button></div></form></div></div></div>
