<?php
/** @var array $admin_ui @var array $events @var array|null $detail */
$e = function ($value) { return HTML::chars((string) $value); };
$url = URL::site('admin/audit/list');
$query = array_filter($filters, function ($value) { return $value !== ''; });
$href = function ($number, $event = null) use ($url, $query, $e) {
    return $e($url . '?' . http_build_query($query + array('page' => $number, 'event' => $event)));
};
$time = function ($event) {
    return (new DateTimeImmutable($event['occurred_at'], new DateTimeZone('UTC')))
        ->setTimezone(new DateTimeZone('Asia/Ho_Chi_Minh'))->format('H:i:s · d/m/Y');
};
$format = function ($value, $field, $module) {
    if ($value === null || $value === '') return '—';
    if ($field === 'Trạng thái' && in_array((string) $value, array('0', '1'), true)) {
        $labels = array(
            'contact' => array('Chưa xử lý', 'Đã xử lý'),
            'user' => array('Đã khóa', 'Đang hoạt động'),
            'comment' => array('Chờ duyệt', 'Đã duyệt'),
        );
        return ($labels[$module] ?? array('Ẩn / bản nháp', 'Đã xuất bản'))[(int) $value];
    }
    $switches = array('Toàn quyền');
    if (in_array($field, $switches, true) && in_array((string) $value, array('0', '1'), true)) {
        return $value ? 'Có' : 'Không';
    }
    return $value;
};
?>
<div class="page-header admin-page-heading">
    <h1 class="page-title">Nhật ký thay đổi</h1>
    <p>Xem ai đã thay đổi dữ liệu, bản ghi nào và vào lúc nào.</p>
</div>

<section class="card mb-3">
    <form action="<?= $e($url) ?>" method="get" class="card-body row g-3 align-items-end">
        <div class="col-sm-6 col-xl">
            <label class="form-label" for="module">Module</label>
            <?= Form::select('module', array('' => 'Tất cả') + $modules, $filters['module'], array('id' => 'module', 'class' => 'form-select')) ?>
        </div>
        <div class="col-sm-6 col-xl">
            <label class="form-label" for="actor">Người thực hiện</label>
            <?= Form::select('actor', array('' => 'Tất cả') + $actors, $filters['actor'], array('id' => 'actor', 'class' => 'form-select')) ?>
        </div>
        <div class="col-sm-6 col-xl">
            <label class="form-label" for="target">Bản ghi</label>
            <input type="search" name="target" id="target" class="form-control" value="<?= $e($filters['target']) ?>" placeholder="Tên hoặc ID">
        </div>
        <?php foreach (array('from' => 'Từ ngày', 'to' => 'Đến ngày') as $field => $label): ?>
            <div class="col-sm-6 col-xl">
                <label class="form-label" for="<?= $field ?>"><?= $label ?></label>
                <input type="date" id="<?= $field ?>" name="<?= $field ?>" class="form-control" value="<?= $e($filters[$field]) ?>">
            </div>
        <?php endforeach ?>
        <div class="col-sm-auto d-flex gap-2">
            <button class="btn btn-primary" type="submit">Lọc</button>
            <a class="btn" href="<?= $e($url) ?>">Đặt lại</a>
        </div>
    </form>
</section>

<?php if ($detail): ?>
    <section class="card mb-3" id="audit-detail" aria-labelledby="audit-detail-title">
        <div class="card-header justify-content-between gap-2">
            <h2 class="card-title" id="audit-detail-title">Chi tiết thay đổi</h2>
            <a class="btn btn-sm" href="<?= $href($page) ?>">Đóng chi tiết</a>
        </div>
        <div class="card-body">
            <p class="mb-1"><strong><?= $e($detail['target']) ?></strong> <span class="text-secondary">#<?= (int) $detail['target_id'] ?></span></p>
            <p class="text-secondary mb-0"><?= $e($modules[$detail['module']]) ?> · <?= $e($actions[$detail['action']][0] ?? $detail['action']) ?> · <?= $e($detail['actor']) ?> · <?= $e($time($detail)) ?></p>
            <?php if ($detail['action'] === 'password'): ?>
                <p class="mb-0 mt-2">Nhật ký ghi nhận việc đổi mật khẩu. Giá trị mật khẩu và mã băm được loại khỏi nhật ký.</p>
            <?php endif ?>
        </div>
        <?php if ($detail['changes']): ?>
            <div class="table-responsive">
                <table class="table card-table">
                    <thead><tr><th scope="col">Trường</th><th scope="col">Trước</th><th scope="col">Sau</th></tr></thead>
                    <tbody>
                        <?php foreach ($detail['changes'] as [$field, $before, $after]): ?>
                            <tr><th scope="row"><?= $e($field) ?></th><td><?= $e($format($before, $field, $detail['module'])) ?></td><td><?= $e($format($after, $field, $detail['module'])) ?></td></tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        <?php endif ?>
    </section>
<?php endif ?>

<section class="card">
    <div class="card-header justify-content-between">
        <h2 class="card-title">Các thay đổi</h2>
        <span class="text-secondary"><?= (int) $total ?> sự kiện</span>
    </div>
    <?php if ($events): ?>
        <div class="table-responsive">
            <table class="table table-vcenter card-table">
                <thead><tr><th scope="col">Thời gian</th><th scope="col">Người thực hiện</th><th scope="col">Bản ghi</th><th scope="col">Thao tác</th><th scope="col" class="text-end">Chi tiết</th></tr></thead>
                <tbody>
                    <?php foreach ($events as $event):
                        [$action_label, $tone] = $actions[$event['action']] ?? array($event['action'], 'secondary');
                    ?>
                        <tr>
                            <td class="text-nowrap"><?= $e($time($event)) ?></td>
                            <td><strong><?= $e($event['actor']) ?></strong><div class="text-secondary">#<?= (int) $event['actor_id'] ?></div></td>
                            <td>
                                <strong><?= $e($event['target']) ?></strong>
                                <div class="text-secondary"><?= $e($modules[$event['module']]) ?> · #<?= (int) $event['target_id'] ?></div>
                            </td>
                            <td><span class="badge bg-<?= $e($tone) ?>-lt"><?= $e($action_label) ?></span></td>
                            <td class="text-end"><a class="btn btn-sm text-nowrap" href="<?= $href($page, $event['id']) ?>#audit-detail" aria-label="<?= $e('Xem chi tiết: ' . $action_label . ' · ' . $event['target']) ?>">Xem</a></td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="empty py-5"><p class="empty-title"><?= $query ? 'Không tìm thấy thay đổi phù hợp' : 'Chưa có thay đổi nào được ghi nhận' ?></p><a class="btn" href="<?= $e($url) ?>">Đặt lại bộ lọc</a></div>
    <?php endif ?>
    <?php if ($pages > 1): ?>
        <nav class="card-footer d-flex align-items-center justify-content-end gap-2" aria-label="Phân trang">
            <?php if ($page > 1): ?><a class="btn btn-sm" href="<?= $href($page - 1) ?>">Trước</a><?php endif ?>
            <span>Trang <?= (int) $page ?> / <?= (int) $pages ?></span>
            <?php if ($page < $pages): ?><a class="btn btn-sm" href="<?= $href($page + 1) ?>">Sau</a><?php endif ?>
        </nav>
    <?php endif ?>
</section>
