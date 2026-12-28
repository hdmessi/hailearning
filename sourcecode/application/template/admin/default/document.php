<?php
/**
 * Shared document for migrated admin pages; supplied by use_tabler_layout().
 * @var array $admin_ui
 * @var string|View $content
 * @var string $url_base_theme
 * @var string $title
 * @var string[] $array_css
 * @var string[] $array_script
 */
$brand = $admin_ui['brand'];
$icon = $admin_ui['icon'];
$e = function ($value) { return HTML::chars((string) $value); };
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title><?= $e($title) ?></title>
    <?php if ($brand['logo']): ?><link rel="icon" href="<?= $e($url_base_theme . '/' . $brand['logo']) ?>" type="image/svg+xml"><?php endif; ?>
    <?php foreach ($array_css as $style):
        $style_file = '/css/' . $style . '.css';
        $style_path = DOCROOT . 'media/themes/admin/default' . $style_file;
        $style_url = $url_base_theme . $style_file;
        if (is_file($style_path)) $style_url .= '?v=' . filemtime($style_path);
    ?>
        <link rel="stylesheet" href="<?= $e($style_url) ?>">
    <?php endforeach; ?>
</head>
<body class="admin-live">
    <a class="admin-skip" href="#main-content">Đến nội dung chính</a>
    <div class="page">
        <?php include __DIR__ . '/leftmenu.php'; ?>
        <div class="page-wrapper">
            <?php include __DIR__ . '/header.php'; ?>
            <main class="page-body" id="main-content" tabindex="-1">
                <div class="container-xl">
                    <?= View::factory('admin/common/message_tabler')->render() ?>
                    <?= $content ?>
                </div>
            </main>
            <?php include __DIR__ . '/footer.php'; ?>
        </div>
    </div>
    <?php foreach ($array_script as $script):
        $script_url = $url_base_theme . '/css/' . $script . '.js';
        $script_path = DOCROOT . 'media/themes/admin/default/css/' . $script . '.js';
        if (is_file($script_path)) $script_url .= '?v=' . filemtime($script_path);
    ?>
        <script src="<?= $e($script_url) ?>" defer></script>
    <?php endforeach; ?>
</body>
</html>
