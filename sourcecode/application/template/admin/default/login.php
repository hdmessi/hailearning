<?php
/**
 * Standalone login document; Controller_Admin_Auth supplies brand/content.
 * @var array $brand
 * @var string|View $content
 * @var string $url_base_theme
 * @var string[] $array_css
 * @var string[] $array_script
 */
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>Đăng nhập quản trị · <?= HTML::chars($brand['name']) ?></title>
    <?php if ($brand['logo']): ?>
        <link rel="icon" href="<?= HTML::chars($url_base_theme . '/' . $brand['logo']) ?>" type="image/svg+xml">
    <?php endif; ?>
    <?php foreach ($array_css as $style):
        $style_file = '/css/' . $style . '.css';
        $style_path = DOCROOT . 'media/themes/admin/default' . $style_file;
        $style_url = $url_base_theme . $style_file;
        if (is_file($style_path)) $style_url .= '?v=' . filemtime($style_path);
    ?>
        <link rel="stylesheet" href="<?= HTML::chars($style_url) ?>">
    <?php endforeach; ?>
</head>
<body class="admin-login">
    <a class="login-skip" href="#login-heading">Đến form đăng nhập</a>
    <main class="login-layout">
        <section class="login-story" aria-labelledby="login-story-heading">
            <a class="login-brand" href="<?= HTML::chars(URL::site('')) ?>">
                <?php if ($brand['logo']): ?>
                    <img src="<?= HTML::chars($url_base_theme . '/' . $brand['logo']) ?>" width="48" height="48" alt="">
                <?php else: ?>
                    <span class="login-brand-seal"><?= HTML::chars($brand['initials']) ?></span>
                <?php endif; ?>
                <span><?= HTML::chars($brand['name']) ?></span>
            </a>
            <div class="login-story-copy">
                <span class="login-eyebrow">QUẢN TRỊ NỘI DUNG</span>
                <h2 id="login-story-heading"><?= HTML::chars($brand['story_heading']) ?></h2>
                <p><?= HTML::chars($brand['story_description']) ?></p>
                <div class="login-ornament" aria-hidden="true">✦</div>
            </div>
            <footer class="login-story-footer"><?= HTML::chars($brand['footer']) ?></footer>
        </section>
        <section class="login-form-panel" aria-labelledby="login-heading">
            <div class="login-form-inner">
                <?= $content ?>
                <footer class="login-form-footer">© <?= date('Y') ?> <?= HTML::chars($brand['name']) ?><br><?= HTML::chars($brand['tagline']) ?></footer>
            </div>
        </section>
    </main>
    <?php foreach ($array_script as $script):
        $script_file = '/css/' . $script . '.js';
        $script_path = DOCROOT . 'media/themes/admin/default' . $script_file;
        $script_url = $url_base_theme . $script_file;
        if (is_file($script_path)) $script_url .= '?v=' . filemtime($script_path);
    ?>
        <script src="<?= HTML::chars($script_url) ?>" defer></script>
    <?php endforeach; ?>
</body>
</html>
