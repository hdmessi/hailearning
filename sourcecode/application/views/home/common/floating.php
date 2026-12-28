<?php
defined('SYSPATH') or die('No direct script access.');
$e = array('HTML', 'chars');
$floating = $general['floating'];
if (!$floating['enabled'] || !$floating['actions']) return;
?>
<div class="floating-contact-widget" aria-label="Liên hệ nhanh"><div id="floating-contact-panel" class="floating-contact-widget__panel" aria-hidden="true"><div class="floating-contact-widget__header"><div class="floating-contact-widget__brand"><?php if ($floating['image'] !== ''): ?><img alt="<?= $e($floating['image_alt']) ?>" loading="lazy" width="52" height="52" decoding="async" src="<?= $e($floating['image']) ?>" style="color:transparent"><?php endif ?></div><p class="floating-contact-widget__title"><?= $e($floating['title']) ?></p></div><div class="floating-contact-widget__actions">
<?php foreach ($floating['actions'] as $action): ?>
    <a class="floating-contact-action floating-contact-action--<?= $e($action['platform']) ?>" <?= Site::href($action['href']) ?>><span class="floating-contact-action__icon" aria-hidden="true"><?php if ($action['image'] !== ''): ?><img alt="" loading="lazy" width="26" height="26" decoding="async" class="floating-contact-action__icon-image" src="<?= $e($action['image']) ?>" style="color:transparent"><?php endif ?></span><span class="floating-contact-action__content"><span class="floating-contact-action__title"><?= $e($action['label']) ?></span><span class="floating-contact-action__subtitle"><?= $e($action['subtitle']) ?></span></span></a>
<?php endforeach ?>
</div></div><button type="button" class="floating-contact-widget__trigger" aria-expanded="false" aria-controls="floating-contact-panel" aria-label="Mở liên hệ nhanh"><span class="floating-contact-widget__trigger-ring"><span class="floating-contact-widget__trigger-inner"><img alt="" loading="lazy" width="26" height="26" decoding="async" class="floating-contact-widget__trigger-image floating-contact-widget__trigger-image--slideshow" src="<?= $e($floating['image'] ?: '/assets/img/favicon.png') ?>" style="color:transparent"></span></span><span class="floating-contact-widget__trigger-dot" aria-hidden="true"></span></button></div>
