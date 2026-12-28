<?php
/** @var Domain_Entities_User $user @var bool $editing @var bool $superuser @var string $return_url */
$id = (int) $user->getId();
$action = URL::site('admin/user/' . ($editing ? 'edit' : 'add')) . ($editing ? '?id=' . $id : '');
$fields = array(
    'username' => array('Tên đăng nhập', $user->getUsername(), 'text', 50, true),
    'email' => array('Email', $user->getEmail(), 'email', 50, true),
    'fullname' => array('Họ và tên', $user->getFullname(), 'text', 250, !$editing),
    'role' => array('Chức vụ', $user->getRole(), 'text', 250, false),
);
?>
<div class="page-header admin-page-heading">
    <div class="row align-items-center g-3">
        <div class="col">
            <a href="<?= HTML::chars($return_url) ?>" class="text-secondary">Tài khoản quản trị</a>
            <h1 class="page-title"><?= HTML::chars($heading) ?></h1>
        </div>
        <?php if ($editing && $can_password): ?>
            <div class="col-auto"><a class="btn" href="<?= HTML::chars(URL::site('admin/user/changepassword') . '?' . http_build_query(array('id' => $id, 'redirect' => $return_url))) ?>">Đổi mật khẩu</a></div>
        <?php endif ?>
    </div>
</div>
<?php if ($error): ?><div class="alert alert-danger" role="alert"><?= HTML::chars($error) ?></div><?php endif ?>
<form method="post" action="<?= HTML::chars($action) ?>" enctype="multipart/form-data">
    <?= Form::hidden('csrf', Security::token()) ?>
    <?= Form::hidden('redirect', $return_url) ?>
    <div class="row row-cards">
        <div class="<?= $superuser ? 'col-lg-8' : 'col-12' ?>">
            <section class="card">
                <div class="card-header"><h2 class="card-title">Thông tin tài khoản</h2></div>
                <div class="card-body row g-3">
                    <?php foreach ($fields as $name => [$label, $value, $type, $length, $required]): ?>
                        <div class="col-md-6">
                            <label class="form-label<?= $required ? ' required' : '' ?>" for="<?= $name ?>"><?= $label ?></label>
                            <input class="form-control" id="<?= $name ?>" name="<?= $name ?>" type="<?= $type ?>" maxlength="<?= $length ?>" value="<?= HTML::chars((string) $value) ?>"<?= $required ? ' required' : '' ?>>
                        </div>
                    <?php endforeach ?>
                    <?php if (!$editing) echo View::factory('admin/user/password_fields') ?>
                    <div class="col-12">
                        <label class="form-label" for="description">Ghi chú</label>
                        <?= Form::textarea('description', $user->getDescription(), array('id' => 'description', 'rows' => 4, 'class' => 'form-control')) ?>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label" for="avatar_file">Ảnh đại diện</label>
                        <?php if ($avatar_url): ?><img class="avatar avatar-lg mb-2" src="<?= HTML::chars($avatar_url) ?>" alt="Ảnh đại diện hiện tại"><?php endif ?>
                        <input class="form-control" type="file" id="avatar_file" name="avatar_file" accept="image/jpeg,image/png" aria-describedby="avatar-help">
                        <div class="form-hint" id="avatar-help">JPG hoặc PNG, tối đa 1 MB.</div>
                    </div>
                    <div class="col-12">
                        <label class="form-check form-switch mb-0">
                            <?= Form::checkbox('is_active', '1', (bool) $user->getIs_active(), array('class' => 'form-check-input') + ($self ? array('disabled' => 'disabled') : array())) ?>
                            <span class="form-check-label">Đang hoạt động</span>
                        </label>
                    </div>
                </div>
            </section>
        </div>
        <?php if ($superuser): ?>
            <div class="col-lg-4">
                <section class="card">
                    <div class="card-header"><h2 class="card-title">Phân quyền</h2></div>
                    <div class="card-body">
                        <label class="form-check form-switch mb-3">
                            <?= Form::checkbox('is_superuser', '1', (bool) $user->getIs_superuser(), array('class' => 'form-check-input') + ($self ? array('disabled' => 'disabled') : array())) ?>
                            <span class="form-check-label">Toàn quyền quản trị hệ thống</span>
                        </label>
                        <fieldset class="mb-3">
                            <legend class="form-label">Nhóm tài khoản</legend>
                            <?php foreach ((array) $groups as $row): $group = $row->get_data(); ?>
                                <label class="form-check">
                                    <?= Form::checkbox('group_id[]', $group->getId(), in_array((int) $group->getId(), $group_ids, true), array('class' => 'form-check-input')) ?>
                                    <span class="form-check-label"><?= HTML::chars($group->getName()) ?></span>
                                </label>
                            <?php endforeach ?>
                        </fieldset>
                        <fieldset>
                            <legend class="form-label">Quyền riêng</legend>
                            <?php foreach ((array) $permission_controllers as $row):
                                $module = $row->get_data();
                                $permissions = $module->get_Permission()->query_all();
                                if (!$permissions) continue;
                            ?>
                                <details class="mb-2">
                                    <summary><?= HTML::chars($module->getDescription()) ?></summary>
                                    <div class="mt-2 ps-3">
                                        <?php foreach ($permissions as $permission_row): $permission = $permission_row->get_data(); ?>
                                            <label class="form-check">
                                                <?= Form::checkbox('permission_id[]', $permission->getId(), in_array((int) $permission->getId(), $permission_ids, true), array('class' => 'form-check-input')) ?>
                                                <span class="form-check-label"><?= HTML::chars($permission->getDescription()) ?></span>
                                            </label>
                                        <?php endforeach ?>
                                    </div>
                                </details>
                            <?php endforeach ?>
                        </fieldset>
                    </div>
                </section>
            </div>
        <?php endif ?>
        <div class="col-12 d-flex flex-wrap gap-2">
            <button type="submit" class="btn btn-primary" name="step" value="save"><?= $editing ? 'Lưu thay đổi' : 'Tạo tài khoản' ?></button>
            <a class="btn" href="<?= HTML::chars($return_url) ?>">Hủy</a>
        </div>
    </div>
</form>
