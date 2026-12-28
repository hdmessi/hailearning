<?php
defined('SYSPATH') or die('No direct script access.');
/** @var int $page @var int $pages @var string $base */
if ($pages < 2) return;
$link = static function ($number) use ($base) { return HTML::chars($number > 1 ? $base . '/page/' . $number : $base); };
$from = max(1, $page - 3);
$to = min($pages, $page + 3);
?>
<div class="row g-4 mt-4"><div class="col-12"><nav aria-label="Blog pagination" class="mt-4"><ul class="pagination justify-content-center hai-pagination">
<?php if ($page > 1): ?><li class="page-item"><a class="page-link" aria-label="Previous page" href="<?= $link($page - 1) ?>"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i></a></li><?php endif ?>
<?php for ($number = $from; $number <= $to; $number++): ?>
<li class="page-item <?= $number === $page ? 'active' : '' ?>"><?php if ($number === $page): ?><span class="page-link"><?= $number ?></span><?php else: ?><a class="page-link" href="<?= $link($number) ?>"><?= $number ?></a><?php endif ?></li>
<?php endfor ?>
<?php if ($page < $pages): ?><li class="page-item"><a class="page-link" aria-label="Next page" href="<?= $link($page + 1) ?>"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a></li><?php endif ?>
</ul></nav></div></div>
