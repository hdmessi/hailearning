<?php
defined('SYSPATH') or die('No direct script access.');
/** @var string $heading @var array $fields @var array $data @var string[] $errors @var string $action @var string $folder
 *  @var string $back_url @var string $back_label @var int $id @var string $preview_url */
$e = array('HTML', 'chars');
$json = json_encode(array('fields' => $fields, 'data' => $data), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_THROW_ON_ERROR);
$aside = (bool) array_filter(array_column($fields, 'aside'));
?>
<div class="page-header admin-page-heading"><div class="row align-items-center g-3">
    <div class="col"><a class="content-back" href="<?= $e($back_url) ?>">← <?= $e($back_label) ?></a><h1 class="page-title mt-2"><?= $e($heading) ?></h1></div>
    <?php if ($preview_url !== ''): ?><div class="col-auto"><a class="btn" href="<?= $e($preview_url) ?>" target="_blank" rel="noopener">Xem trên website</a></div><?php endif ?>
</div></div>
<?php if ($errors): ?>
<div class="alert alert-danger" role="alert"><div><strong>Chưa lưu được. Vui lòng kiểm tra:</strong><ul class="mb-0 mt-2"><?php foreach (array_slice($errors, 0, 20) as $error): ?><li><?= $e($error) ?></li><?php endforeach ?></ul></div></div>
<?php endif ?>
<form method="post" action="<?= $e($action) ?>" data-content-form data-dirty="<?= $errors ? 1 : 0 ?>" data-folder="<?= $e($folder) ?>" data-upload-url="<?= $e(URL::site('admin/upload')) ?>" data-editor-url="<?= $e($url_base_theme) ?>/js/tinymce" data-editor-css="<?= $e($url_base_theme) ?>/css/admin-editor.css">
    <input type="hidden" name="csrf" value="<?= $e(Security::token()) ?>"><input type="hidden" name="redirect" value="<?= $e($back_url) ?>">
    <?php if ($id): ?><input type="hidden" name="id" value="<?= (int) $id ?>"><?php endif ?>
    <input type="hidden" name="data" value="">
    <script type="application/json" data-content-source><?= $json ?></script>
    <div class="row g-4"><div class="<?= $aside ? 'col-xl-8' : 'col-12' ?>" data-content-main><noscript>Cần bật JavaScript để soạn nội dung.</noscript></div><?php if ($aside): ?><div class="col-xl-4" data-content-aside></div><?php endif ?></div>
    <div class="content-actions"><span data-content-status role="status"></span><a class="btn" href="<?= $e($back_url) ?>">Hủy</a><button class="btn btn-primary" type="submit">Lưu thay đổi</button></div>
</form>
