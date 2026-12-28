<?php /** @var array $brand @var callable $e */ ?>
<footer class="admin-footer"><div class="container-xl"><span>© <?= date('Y') ?> <?= $e($brand['name']) ?></span><span><?= $e($brand['footer']) ?></span><a href="<?= $e(URL::site('')) ?>">Xem website <span aria-hidden="true">↗</span></a></div></footer>
