<?php
/** @var array|null $a_error @var array|null $a_success */
?>
<a class="login-back" href="<?= HTML::chars(URL::site('')) ?>"><span aria-hidden="true">←</span> Về trang chủ</a>
<h1 id="login-heading" tabindex="-1">Đăng nhập quản trị</h1>
<p class="login-intro">Đăng nhập bằng tài khoản được cấp để quản lý nội dung website.</p>

<?php if (!empty($a_error)): ?>
    <div class="alert alert-danger login-alert" id="login-errors" role="alert">
        <?php foreach ($a_error as $message): ?>
            <p><?= HTML::chars((string) $message) ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?php if (!empty($a_success)): ?>
    <div class="alert alert-success login-alert" role="status">
        <?php foreach ($a_success as $message): ?>
            <p><?= HTML::chars((string) $message) ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form id="loginform" method="post" action="<?= HTML::chars(URL::site('admin/auth/logined')) ?>"<?= !empty($a_error) ? ' aria-describedby="login-errors"' : '' ?>>
    <input type="hidden" name="csrf" value="<?= HTML::chars($csrf) ?>">
    <div class="mb-4">
        <label class="form-label" for="username">Tên đăng nhập</label>
        <input class="form-control form-control-lg" type="text" id="username" name="username" autocomplete="username" autocapitalize="none" spellcheck="false" placeholder="Tên tài khoản" required>
    </div>
    <div class="mb-4">
        <label class="form-label" for="password">Mật khẩu</label>
        <div class="input-group input-group-flat">
            <input class="form-control form-control-lg" type="password" id="password" name="password" autocomplete="current-password" placeholder="Nhập mật khẩu" required>
            <span class="input-group-text">
                <button class="login-password-toggle" type="button" data-login-password-toggle aria-label="Hiện mật khẩu" aria-pressed="false" aria-controls="password">
                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/><path class="login-eye-slash" d="m3 3 18 18"/></svg>
                </button>
            </span>
        </div>
    </div>
    <button class="btn btn-primary btn-lg w-100 login-submit" type="submit"><span data-login-submit-label>Đăng nhập</span><span aria-hidden="true">→</span></button>
    <p class="login-progress" role="status" aria-live="polite" data-login-progress></p>
</form>
