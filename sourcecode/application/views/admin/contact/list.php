<?php defined('SYSPATH') or die('No direct script access.');
/** @var array $contacts @var array $params @var int $page @var int $pages @var int $total @var array $permissions */
$list_url = URL::site('admin/contact/list');
$page_url = static function ($number) use ($list_url, $params) {
    return $list_url . '?' . http_build_query($params + array('page' => $number));
};
$return_url = $page_url($page);
$e = static function ($value) { return HTML::chars((string) $value); };
?>
<div class="page-header admin-page-heading">
    <h1 class="page-title">Liên hệ &amp; đặt lịch</h1>
</div>
<section class="card">
    <div class="card-header">
        <h2 class="card-title">Danh sách liên hệ</h2>
        <span class="text-secondary ms-auto"><?= $total ?> kết quả</span>
    </div>
    <div class="card-body border-bottom">
        <form method="get" action="<?= $e($list_url) ?>" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label" for="searchtext">Tìm liên hệ</label>
                <input class="form-control" type="search" name="searchtext" id="searchtext" value="<?= $e($params['searchtext']) ?>" placeholder="Họ tên, điện thoại, email hoặc nội dung">
            </div>
            <div class="col-sm-6 col-md-2">
                <label class="form-label" for="from_date">Từ ngày</label>
                <input class="form-control" type="date" name="from_date" id="from_date" value="<?= $e($params['from_date']) ?>">
            </div>
            <div class="col-sm-6 col-md-2">
                <label class="form-label" for="to_date">Đến ngày</label>
                <input class="form-control" type="date" name="to_date" id="to_date" value="<?= $e($params['to_date']) ?>">
            </div>
            <div class="col-sm-6 col-md-2">
                <label class="form-label" for="size">Số dòng</label>
                <select class="form-select" name="size" id="size">
                    <?php foreach (array(10, 25, 50, 100) as $size): ?>
                        <option value="<?= $size ?>"<?= $size === $params['size'] ? ' selected' : '' ?>><?= $size ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-sm-6 col-md-2">
                <button class="btn btn-primary w-100" type="submit">Tìm kiếm</button>
            </div>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-vcenter card-table">
            <thead>
                <tr>
                    <th>Người gửi</th><th>Số điện thoại</th><th>Nội dung</th>
                    <th>Trạng thái</th><th>Ngày gửi</th><th class="text-end">Thao tác</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($contacts as $model): ?>
                <?php
                $contact = $model->get_data();
                if (!$contact) continue;
                $id = (int) $contact->getId();
                $processed = (int) $contact->getProcess() === 1;
                $message = (string) $contact->getMessage();
                ?>
                <tr>
                    <td class="text-break">
                        <strong><?= $e($contact->getFullName()) ?></strong>
                        <?php if ($contact->getEmail()): ?><div class="text-secondary"><?= $e($contact->getEmail()) ?></div><?php endif; ?>
                        <small class="text-secondary">#<?= $id ?></small>
                        <?php if ($contact->getSource() === 'appointment'): ?><span class="badge bg-azure-lt">Đặt lịch hẹn<?= $contact->getAppointment_Date() ? ' ' . $e(Controller_Helper_Format::format_date($contact->getAppointment_Date())) : '' ?></span><?php endif; ?>
                        <?php if ($contact->getProgram()): ?><div class="text-secondary"><?= $e($contact->getProgram()) ?></div><?php endif; ?>
                    </td>
                    <td><?= $e($contact->getPhone()) ?></td>
                    <td class="text-break"><?= $e($permissions['edit'] ? mb_strimwidth($message, 0, 110, '…', 'UTF-8') : $message) ?></td>
                    <td><span class="badge <?= $processed ? 'bg-green-lt' : 'bg-yellow-lt' ?>"><?= $processed ? 'Đã xử lý' : 'Chưa xử lý' ?></span></td>
                    <td class="text-nowrap"><?= $e(Controller_Helper_Format::format_date($contact->getCreated())) ?></td>
                    <td>
                        <div class="d-flex flex-wrap gap-2 justify-content-end">
                            <?php if ($permissions['edit']): ?>
                                <a class="btn btn-sm" href="<?= $e(URL::site('admin/contact/edit') . '?' . http_build_query(array('id' => $id, 'redirect' => $return_url))) ?>">Chi tiết</a>
                            <?php endif; ?>
                            <?php if ($permissions['active'] && $permissions['process']): ?>
                                <form method="post" action="<?= $e(URL::site('admin/contact/active')) ?>">
                                    <?= Form::hidden('csrf', Security::token()), Form::hidden('id', $id), Form::hidden('redirect', $return_url), Form::hidden('process', $processed ? '0' : '1') ?>
                                    <button type="submit" class="btn btn-sm"><?= $processed ? 'Mở lại' : 'Đánh dấu đã xử lý' ?></button>
                                </form>
                            <?php endif; ?>
                            <?php if ($permissions['deleted']): ?>
                                <form method="post" action="<?= $e(URL::site('admin/contact/deleted')) ?>" onsubmit="return confirm('Xóa liên hệ này?')">
                                    <?= Form::hidden('csrf', Security::token()), Form::hidden('id', $id), Form::hidden('redirect', $return_url) ?>
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Xóa</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$contacts): ?>
                <tr><td colspan="6"><div class="empty py-5"><p class="empty-title">Chưa có liên hệ phù hợp</p><a class="btn" href="<?= $e($list_url) ?>">Đặt lại bộ lọc</a></div></td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="card-footer d-flex flex-wrap gap-3 justify-content-between align-items-center">
        <span class="text-secondary">Trang <?= $page ?> / <?= $pages ?></span>
        <nav class="d-flex gap-2" aria-label="Phân trang liên hệ">
            <?php if ($page > 1): ?><a class="btn" href="<?= $e($page_url($page - 1)) ?>">← Trước</a><?php endif; ?>
            <?php if ($page < $pages): ?><a class="btn" href="<?= $e($page_url($page + 1)) ?>">Sau →</a><?php endif; ?>
        </nav>
    </div>
</section>
