<?php
defined('SYSPATH') or die('No direct script access.');
/** @var array $rows @var int $total @var int $page @var int $pages @var array $params @var array $permissions */
$e = array('HTML', 'chars');
$list_url = URL::site('admin/comment/list');
$page_url = static function ($number) use ($list_url, $params) { return $list_url . '?' . http_build_query($params + array('page' => $number)); };
$action = static function ($name, $id, $label, $class = '', $confirm = '') use ($e, $page_url, $page) { ?>
<form method="post" action="<?= $e(URL::site('admin/comment/' . $name)) ?>"<?= $confirm ? ' onsubmit="return confirm(\'' . $confirm . '\')"' : '' ?>><?= Form::hidden('csrf', Security::token()), Form::hidden('id', $id), Form::hidden('redirect', $page_url($page)) ?><button class="btn btn-sm <?= $class ?>" type="submit"><?= $label ?></button></form>
<?php };
?>
<div class="page-header admin-page-heading"><h1 class="page-title">Bình luận</h1></div>
<section class="card">
    <div class="card-header"><h2 class="card-title">Danh sách bình luận</h2><span class="text-secondary ms-auto"><?= $total ?> kết quả</span></div>
    <div class="card-body border-bottom"><form method="get" action="<?= $e($list_url) ?>" class="row g-3 align-items-end">
        <div class="col-md-6"><label class="form-label" for="searchtext">Tìm bình luận</label><input class="form-control" type="search" id="searchtext" name="searchtext" maxlength="200" value="<?= $e($params['searchtext']) ?>" placeholder="Tên, email, điện thoại hoặc nội dung"></div>
        <div class="col-md-4"><label class="form-label" for="status">Trạng thái</label><select class="form-select" id="status" name="status"><option value="">Tất cả</option><option value="0"<?= $params['status'] === '0' ? ' selected' : '' ?>>Chờ duyệt</option><option value="1"<?= $params['status'] === '1' ? ' selected' : '' ?>>Đã duyệt</option></select></div>
        <div class="col-md-2"><button class="btn btn-primary w-100" type="submit">Tìm kiếm</button></div>
    </form></div>
    <div class="table-responsive"><table class="table table-vcenter card-table">
        <thead><tr><th>Người gửi</th><th>Bình luận</th><th>Trạng thái</th><th>Ngày gửi</th><th class="text-end">Thao tác</th></tr></thead><tbody>
        <?php foreach ($rows as $comment): $id = (int) $comment['id']; $active = $comment['active'] == 1; ?>
        <tr>
            <td class="text-break"><strong><?= $e($comment['fullname']) ?></strong><?php foreach (array('email', 'phone', 'address') as $key): if ($comment[$key] !== ''): ?><div class="text-secondary"><?= $e($comment[$key]) ?></div><?php endif; endforeach ?></td>
            <td class="text-break"><?= Site::lines($comment['content']) ?><div class="mt-1"><a href="<?= $e('/blog/' . $comment['blog_alias']) ?>" target="_blank" rel="noopener"><?= $e($comment['blog_title']) ?></a></div></td>
            <td><span class="badge <?= $active ? 'bg-green-lt' : 'bg-yellow-lt' ?>"><?= $active ? 'Đã duyệt' : 'Chờ duyệt' ?></span></td>
            <td class="text-nowrap"><?= $e(Controller_Helper_Format::format_date($comment['created'], 'd/m/Y H:i')) ?></td>
            <td><div class="d-flex flex-wrap gap-2 justify-content-end"><?php
                if ($permissions['active']) $action('active', $id, $active ? 'Ẩn' : 'Duyệt', $active ? '' : 'btn-primary');
                if ($permissions['deleted']) $action('deleted', $id, 'Xóa', 'btn-outline-danger', 'Xóa bình luận này?'); ?></div></td>
        </tr>
        <?php endforeach ?>
        <?php if (!$rows): ?><tr><td colspan="5"><div class="empty py-5"><p class="empty-title">Chưa có bình luận phù hợp</p></div></td></tr><?php endif ?>
        </tbody></table></div>
    <div class="card-footer d-flex justify-content-between align-items-center"><span class="text-secondary">Trang <?= $page ?> / <?= $pages ?></span><nav class="d-flex gap-2" aria-label="Phân trang bình luận"><?php if ($page > 1): ?><a class="btn" href="<?= $e($page_url($page - 1)) ?>">← Trước</a><?php endif ?><?php if ($page < $pages): ?><a class="btn" href="<?= $e($page_url($page + 1)) ?>">Sau →</a><?php endif ?></nav></div>
</section>
