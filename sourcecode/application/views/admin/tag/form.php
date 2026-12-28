<?php
/** @var Domain_Entities_Tag $tag @var bool $editing @var array $errors @var array $params @var string $return_url */
$e = function ($value) { return HTML::chars((string) $value); };
$heading = $editing ? 'Sửa thẻ' : 'Thêm thẻ';
?>
<div class="page-header admin-page-heading">
    <div><a href="<?= $e($return_url) ?>">← Về danh sách thẻ</a><h1 class="page-title mt-2"><?= $heading ?></h1></div>
</div>
<?php if ($errors): ?>
    <div class="alert alert-danger" role="alert"><ul class="mb-0">
        <?php foreach ($errors as $error): ?><li><?= $e($error) ?></li><?php endforeach; ?>
    </ul></div>
<?php endif; ?>
<form class="card" method="post" action="<?= $e(URL::site('admin/tag/' . ($editing ? 'edit' : 'add'))) ?>" data-tag-editor>
    <input type="hidden" name="csrf" value="<?= $e(Security::token()) ?>">
    <?php if ($editing): ?><input type="hidden" name="id" value="<?= (int) $tag->getId() ?>"><?php endif; ?>
    <?php foreach ($params as $key => $value): ?><input type="hidden" name="<?= $e($key) ?>" value="<?= $e($value) ?>"><?php endforeach; ?>
    <div class="card-body">
        <div class="mb-3">
            <label class="form-label required" for="tag-name">Tên thẻ</label>
            <input class="form-control" id="tag-name" name="name" maxlength="100" value="<?= $e($tag->getName()) ?>" required>
        </div>
        <div>
            <label class="form-label required" for="tag-alias">Đường dẫn</label>
            <input class="form-control" id="tag-alias" name="alias" maxlength="100" value="<?= $e($tag->getAlias()) ?>" required>
        </div>
    </div>
    <div class="card-footer d-flex justify-content-end gap-2">
        <a class="btn" href="<?= $e($return_url) ?>">Hủy</a>
        <button class="btn btn-primary" type="submit">Lưu thẻ</button>
    </div>
</form>
