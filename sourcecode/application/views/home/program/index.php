<?php defined('SYSPATH') or die('No direct script access.'); ?>
<?= View::factory('home/common/hero', array('hero' => $page['hero'])) ?>
<?= View::factory('home/common/programs', array('program' => $page)) ?>
