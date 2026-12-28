<?php /** @var Domain_Entities_User $user @var string $return_url @var string $error */ ?>
<div class="page-header admin-page-heading">
    <a href="<?= HTML::chars($return_url) ?>" class="text-secondary">Tài khoản quản trị</a>
    <h1 class="page-title">Đổi mật khẩu</h1>
</div>
<form class="card" method="post" action="<?= HTML::chars(URL::site('admin/user/changepassword')) ?>">
    <?= Form::hidden('id', $user->getId()) ?>
    <?= Form::hidden('csrf', Security::token()) ?>
    <?= Form::hidden('redirect', $return_url) ?>
    <div class="card-header"><h2 class="card-title"><?= HTML::chars($user->getUsername()) ?></h2></div>
    <div class="card-body">
        <?php if ($error): ?><div class="alert alert-danger" role="alert"><?= HTML::chars($error) ?></div><?php endif ?>
        <div class="row g-3"><?= View::factory('admin/user/password_fields') ?></div>
    </div>
    <div class="card-footer d-flex gap-2">
        <button class="btn btn-primary" type="submit">Đổi mật khẩu</button>
        <a class="btn" href="<?= HTML::chars($return_url) ?>">Hủy</a>
    </div>
</form>
