<?php
$messages = Controller_Helper_Message::get_instance();
$groups = array('danger' => $messages->get_error(), 'success' => $messages->get_success(), 'warning' => $messages->get_warning());
$messages->reset();
foreach ($groups as $type => $items):
    if (empty($items)) continue;
    foreach ($items as $message):
?>
    <div class="alert alert-<?= $type ?> alert-dismissible" role="<?= $type === 'danger' ? 'alert' : 'status' ?>">
        <div><?= HTML::chars((string) $message) ?></div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng thông báo"></button>
    </div>
<?php endforeach; endforeach; ?>
