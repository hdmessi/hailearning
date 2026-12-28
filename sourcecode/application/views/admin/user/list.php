<?php
/** @var Model_User[] $rows @var array $permissions @var Domain_Entities_User $_user */
$list = URL::site('admin/user/list');
$query = array('searchtext' => $search, 'size' => $size, 'sort_by' => $sort, 'sort_dir' => $direction);
$return_url = $list . '?' . http_build_query($query + array('page' => $page));
$page_url = function ($number) use ($list, $query) {
    return HTML::chars($list . '?' . http_build_query($query + array('page' => $number)));
};
$columns = array('id' => 'ID', 'username' => 'Tài khoản', 'created' => 'Ngày tạo');
$icon = $admin_ui['icon'];
?>
<div class="page-header admin-page-heading">
    <div class="row align-items-center g-3">
        <div class="col"><h1 class="page-title">Tài khoản quản trị</h1></div>
        <?php if ($permissions['add']): ?>
            <div class="col-auto">
                <a class="btn btn-primary" href="<?= HTML::chars(URL::site('admin/user/add') . '?redirect=' . rawurlencode($return_url)) ?>"><?= $icon('plus') ?> Thêm tài khoản</a>
            </div>
        <?php endif ?>
    </div>
</div>
<section class="card">
    <div class="card-body border-bottom">
        <form method="get" action="<?= HTML::chars($list) ?>" class="row g-3 align-items-end">
            <?= Form::hidden('sort_by', $sort) ?>
            <?= Form::hidden('sort_dir', $direction) ?>
            <div class="col-sm-6 col-lg-5">
                <label class="form-label" for="searchtext">Tìm tài khoản</label>
                <input type="search" class="form-control" name="searchtext" id="searchtext" value="<?= HTML::chars($search) ?>" placeholder="Tên đăng nhập, email hoặc ID">
            </div>
            <div class="col-auto">
                <label class="form-label" for="size">Số dòng</label>
                <?= Form::select('size', array(10 => 10, 25 => 25, 50 => 50, 100 => 100), $size, array('id' => 'size', 'class' => 'form-select')) ?>
            </div>
            <div class="col-auto">
                <button class="btn btn-primary" type="submit">Tìm kiếm</button>
                <a class="btn" href="<?= HTML::chars($list) ?>">Đặt lại</a>
            </div>
        </form>
    </div>
    <?php if ($permissions['deleted'] && $rows): ?>
        <form id="bulk-delete" method="post" action="<?= HTML::chars(URL::site('admin/user/deleted')) ?>" class="card-body border-bottom"
              onsubmit="if (!document.querySelector('[form=bulk-delete]:checked')) { alert('Chọn tài khoản cần xóa.'); return false; } return confirm('Xóa các tài khoản đã chọn?')">
            <?= Form::hidden('csrf', Security::token()) ?>
            <?= Form::hidden('redirect', $return_url) ?>
            <button class="btn btn-sm btn-outline-danger" type="submit">Xóa mục đã chọn</button>
        </form>
    <?php endif ?>
    <div class="table-responsive">
        <table class="table table-vcenter card-table">
            <thead>
                <tr>
                    <?php if ($permissions['deleted'] && $rows): ?><th scope="col"><span class="visually-hidden">Chọn tài khoản</span></th><?php endif ?>
                    <?php foreach ($columns as $column => $label): ?>
                        <?php
                        $sort_query = array_replace($query, array(
                            'sort_by' => $column,
                            'sort_dir' => $sort === $column && $direction === 'asc' ? 'desc' : 'asc',
                        ));
                        ?>
                        <th scope="col" aria-sort="<?= $sort === $column ? ($direction === 'asc' ? 'ascending' : 'descending') : 'none' ?>">
                            <a href="<?= HTML::chars($list . '?' . http_build_query($sort_query)) ?>"><?= $label ?><?= $sort === $column ? ($direction === 'asc' ? ' ↑' : ' ↓') : '' ?></a>
                        </th>
                    <?php endforeach ?>
                    <th scope="col">Quyền hệ thống</th>
                    <th scope="col">Trạng thái</th>
                    <th scope="col" class="text-end">Thao tác</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ((array) $rows as $row):
                $user = $row->get_data();
                $id = (int) $user->getId();
                $active = (bool) $user->getIs_active();
                $super = (bool) $user->getIs_superuser();
                $self = $id === (int) $_user->getId();
                $can_manage = !$super || $_user->getIs_superuser();
                $params = '?' . http_build_query(array('id' => $id, 'redirect' => $return_url));
                $actions = array(
                    'active' => array($active ? 'Khóa' : 'Kích hoạt', 'active', $active ? '0' : '1'),
                    'supper' => array($super ? 'Thu hồi toàn quyền' : 'Cấp toàn quyền', 'super', $super ? '0' : '1'),
                    'deleted' => array('Xóa', null, null),
                );
            ?>
                <tr>
                    <?php if ($permissions['deleted']): ?>
                        <td>
                            <?php if ($can_manage && !$self): ?>
                                <input class="form-check-input" type="checkbox" name="ids[]" value="<?= $id ?>" form="bulk-delete" aria-label="<?= HTML::chars('Chọn ' . $user->getUsername()) ?>">
                            <?php endif ?>
                        </td>
                    <?php endif ?>
                    <td class="text-secondary"><?= $id ?></td>
                    <td>
                        <strong><?= HTML::chars($user->getUsername()) ?></strong>
                        <?php if ($self): ?><span class="badge bg-blue-lt ms-1">Bạn</span><?php endif ?>
                        <div class="text-secondary"><?= HTML::chars($user->getFullname()) ?></div>
                        <div class="text-secondary"><?= HTML::chars($user->getEmail()) ?></div>
                    </td>
                    <td class="text-nowrap"><?= HTML::chars((string) $user->getCreated()) ?></td>
                    <td><?= $super ? 'Toàn quyền' : 'Theo phân quyền' ?></td>
                    <td><span class="badge <?= $active ? 'bg-green-lt' : 'bg-red-lt' ?>"><?= $active ? 'Đang hoạt động' : 'Đã khóa' ?></span></td>
                    <td>
                        <div class="d-flex justify-content-end flex-wrap gap-1">
                            <?php if ($can_manage && $permissions['edit']): ?>
                                <a class="btn btn-sm" href="<?= HTML::chars(URL::site('admin/user/edit') . $params) ?>">Sửa</a>
                            <?php endif ?>
                            <?php if ($can_manage && $permissions['changepassword']): ?>
                                <a class="btn btn-sm" href="<?= HTML::chars(URL::site('admin/user/changepassword') . $params) ?>">Đổi mật khẩu</a>
                            <?php endif ?>
                            <?php foreach ($actions as $action => [$label, $field, $value]): ?>
                                <?php if (!$can_manage || $self || !$permissions[$action] || ($action === 'supper' && !$_user->getIs_superuser())) continue ?>
                                <form method="post" action="<?= HTML::chars(URL::site('admin/user/' . $action)) ?>" onsubmit="return confirm(this.dataset.confirm)" data-confirm="<?= HTML::chars($label . ' tài khoản ' . $user->getUsername() . '?') ?>">
                                    <?= Form::hidden('id', $id) ?>
                                    <?= Form::hidden('csrf', Security::token()) ?>
                                    <?= Form::hidden('redirect', $return_url) ?>
                                    <?php if ($field !== null) echo Form::hidden($field, $value) ?>
                                    <button type="submit" class="btn btn-sm <?= $action === 'deleted' ? 'btn-outline-danger' : '' ?>"><?= $label ?></button>
                                </form>
                            <?php endforeach ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach ?>
            <?php if (!$rows): ?><tr><td colspan="6" class="text-center text-secondary py-5">Không tìm thấy tài khoản.</td></tr><?php endif ?>
            </tbody>
        </table>
    </div>
    <div class="card-footer d-flex align-items-center justify-content-between flex-wrap gap-2">
        <span class="text-secondary"><?= (int) $total ?> tài khoản</span>
        <nav class="d-flex align-items-center gap-2" aria-label="Phân trang">
            <?php if ($page > 1): ?><a class="btn btn-sm" href="<?= $page_url($page - 1) ?>">Trước</a><?php endif ?>
            <span>Trang <?= (int) $page ?> / <?= (int) $pages ?></span>
            <?php if ($page < $pages): ?><a class="btn btn-sm" href="<?= $page_url($page + 1) ?>">Sau</a><?php endif ?>
        </nav>
    </div>
</section>
