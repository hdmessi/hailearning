<?php defined('SYSPATH') or die('No direct script access.');
/** @var Domain_Entities_Contact $contact @var string $return_url */
$e = static function ($value) { return HTML::chars((string) $value); };
$processed = (int) $contact->getProcess() === 1;
?>
<div class="page-header admin-page-heading">
    <h1 class="page-title">Chi tiết liên hệ</h1>
</div>
<form method="post" class="card" action="<?= $e(URL::site('admin/contact/edit')) ?>">
    <?= Form::hidden('csrf', Security::token()), Form::hidden('id', $contact->getId()), Form::hidden('redirect', $return_url) ?>
    <div class="card-header">
        <h2 class="card-title">Liên hệ #<?= (int) $contact->getId() ?></h2>
        <span class="text-secondary ms-auto"><?= $e(Controller_Helper_Format::format_date($contact->getCreated(), 'd/m/Y H:i')) ?></span>
    </div>
    <div class="card-body">
        <dl class="row">
            <dt class="col-sm-3">Họ tên</dt>
            <dd class="col-sm-9 text-break"><?= $e($contact->getFullName()) ?></dd>
            <dt class="col-sm-3">Số điện thoại</dt>
            <dd class="col-sm-9"><?= $e($contact->getPhone()) ?></dd>
            <?php if ($contact->getEmail()): ?>
                <dt class="col-sm-3">Email</dt>
                <dd class="col-sm-9 text-break"><?= $e($contact->getEmail()) ?></dd>
            <?php endif; ?>
            <?php foreach (array(
                'Nguồn' => array('contact' => 'Form tư vấn', 'program' => 'Tư vấn chương trình', 'appointment' => 'Đặt lịch hẹn')[$contact->getSource()] ?? '',
                'Chương trình' => $contact->getProgram(), 'Địa chỉ' => $contact->getAddress(),
                'Ngày hẹn / tư vấn' => Controller_Helper_Format::format_date($contact->getAppointment_Date()),
                'Chủ đề quan tâm' => str_replace("\n", ', ', (string) $contact->getTopics()),
            ) as $label => $value): if ((string) $value === '') continue; ?>
                <dt class="col-sm-3"><?= $label ?></dt>
                <dd class="col-sm-9 text-break"><?= $e($value) ?></dd>
            <?php endforeach; ?>
            <dt class="col-sm-3">Nội dung</dt>
            <dd class="col-sm-9 text-break"><?= nl2br($e($contact->getMessage())) ?></dd>
        </dl>
        <div class="col-sm-6 col-lg-4">
            <label for="process" class="form-label">Trạng thái</label>
            <select class="form-select" id="process" name="process">
                <option value="0"<?= !$processed ? ' selected' : '' ?>>Chưa xử lý</option>
                <option value="1"<?= $processed ? ' selected' : '' ?>>Đã xử lý</option>
            </select>
        </div>
    </div>
    <div class="card-footer d-flex gap-2">
        <a class="btn" href="<?= $e($return_url) ?>">Quay lại danh sách</a>
        <button class="btn btn-primary" type="submit">Lưu trạng thái</button>
    </div>
</form>
