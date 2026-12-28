<?php
defined('SYSPATH') or die('No direct script access.');
/** @var array $programs @var array $categories @var array $statuses @var array $params @var array $permissions */
$e = array('HTML', 'chars');
$list_url = URL::site('admin/program/list');
$return_url = $list_url . '?' . http_build_query($params);
$action = static function ($name, $id, $label, $class = '', $confirm = '') use ($e, $return_url) { ?>
<form method="post" action="<?= $e(URL::site('admin/program/' . $name)) ?>"<?= $confirm ? ' onsubmit="return confirm(\'' . $confirm . '\')"' : '' ?>><?= Form::hidden('csrf', Security::token()), Form::hidden('id', $id), Form::hidden('redirect', $return_url) ?><button class="btn btn-sm <?= $class ?>" type="submit"><?= $label ?></button></form>
<?php };
?>
<div class="page-header admin-page-heading"><div class="row align-items-center g-3"><div class="col"><h1 class="page-title">Chương trình học</h1></div><?php if ($permissions['add']): ?><div class="col-auto"><a class="btn btn-primary" href="<?= $e(URL::site('admin/program/add')) ?>">Thêm chương trình</a></div><?php endif ?></div></div>
<section class="card">
    <div class="card-body border-bottom"><form method="get" action="<?= $e($list_url) ?>" class="row g-3 align-items-end">
        <div class="col-md-6"><label class="form-label" for="searchtext">Tìm chương trình</label><input class="form-control" type="search" id="searchtext" name="searchtext" maxlength="200" value="<?= $e($params['searchtext']) ?>" placeholder="Tên chương trình hoặc trường"></div>
        <div class="col-md-4"><label class="form-label" for="category">Bậc học</label><select class="form-select" id="category" name="category"><option value="">Tất cả</option><?php foreach ($categories as $slug => $label): ?><option value="<?= $e($slug) ?>"<?= $params['category'] === $slug ? ' selected' : '' ?>><?= $e($label) ?></option><?php endforeach ?></select></div>
        <div class="col-md-2"><button class="btn btn-primary w-100" type="submit">Tìm kiếm</button></div>
    </form></div>
    <div class="table-responsive"><table class="table table-vcenter card-table">
        <thead><tr><th>Chương trình</th><th>Bậc học</th><th>Tuyển sinh</th><th>Website</th><th>Thứ tự</th><th class="text-end">Thao tác</th></tr></thead><tbody>
        <?php foreach ($programs as $program): $id = (int) $program['id']; $active = $program['active'] == 1; ?>
        <tr>
            <td class="text-break"><strong><?= $e($program['title']) ?></strong><div class="text-secondary"><?= $e($program['university']) ?></div></td>
            <td><?= $e($categories[$program['category']] ?? $program['category']) ?></td>
            <td><?= $e($statuses[$program['status']] ?? $program['status']) ?></td>
            <td><span class="badge <?= $active ? 'bg-green-lt' : 'bg-secondary-lt' ?>"><?= $active ? 'Đang hiện' : 'Ẩn' ?></span></td>
            <td><?= (int) $program['order_no'] ?></td>
            <td><div class="d-flex flex-wrap gap-2 justify-content-end"><?php
                if ($permissions['edit']): ?><a class="btn btn-sm" href="<?= $e(URL::site('admin/program/edit') . '?' . http_build_query(array('id' => $id, 'redirect' => $return_url))) ?>">Sửa</a><?php endif;
                if ($permissions['active']) $action('active', $id, $active ? 'Ẩn' : 'Hiện');
                if ($permissions['deleted']) $action('deleted', $id, 'Xóa', 'btn-outline-danger', 'Xóa chương trình này?'); ?></div></td>
        </tr>
        <?php endforeach ?>
        <?php if (!$programs): ?><tr><td colspan="6"><div class="empty py-5"><p class="empty-title">Chưa có chương trình phù hợp</p></div></td></tr><?php endif ?>
        </tbody></table></div>
</section>
