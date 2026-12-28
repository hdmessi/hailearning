<?php
defined('SYSPATH') or die('No direct script access.');
/** @var array $pages @var array $rows @var array $permissions */
$e = array('HTML', 'chars');
?>
<div class="page-header admin-page-heading"><h1 class="page-title">Nội dung trang</h1></div>
<section class="card"><div class="table-responsive"><table class="table table-vcenter card-table">
    <thead><tr><th>Trang</th><th>Cập nhật</th><th class="text-end">Thao tác</th></tr></thead><tbody>
    <?php foreach ($pages as $key => $page): ?>
        <tr>
            <td><strong><?= $e($page['label']) ?></strong><div class="text-secondary"><?= $e($page['description']) ?></div></td>
            <td class="text-nowrap text-secondary"><?= $e(Controller_Helper_Format::format_date($rows[$key]['modified'] ?? null, 'd/m/Y H:i') ?: '—') ?></td>
            <td><div class="d-flex gap-2 justify-content-end"><a class="btn btn-sm" href="<?= $e($page['url']) ?>" target="_blank" rel="noopener">Xem</a><?php if ($permissions['edit']): ?><a class="btn btn-sm btn-primary" href="<?= $e(URL::site('admin/page/edit/' . $key)) ?>">Sửa</a><?php endif ?></div></td>
        </tr>
    <?php endforeach ?>
    </tbody></table></div></section>
