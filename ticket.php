<?php
require_once __DIR__ . '/config.php';

$applicant = requireStudent();
if ($applicant['payment_status'] !== 'ชำระแล้ว') {
    redirect('/portal.php');
}
$subjects = getApplicantSubjects($applicant['id']);

$pageTitle  = 'บัตรประจำตัวผู้เข้าสอบ';
$activePage = 'portal';

require __DIR__ . '/includes/header.php';
?>

<div class="ticket-page-actions">
  <button class="btn btn-primary" onclick="window.print()">สั่งพิมพ์บัตร</button>
  <a class="btn btn-outline" href="<?= BASE_URL ?>/portal.php">กลับหน้าบัญชีของฉัน</a>
</div>

<div class="ticket-card">
  <div class="ticket-head">
    <div class="org"><?= e(getSetting('org_name')) ?></div>
    <div class="sub">บัตรประจำตัวผู้เข้าสอบ <?= e(getSetting('site_name')) ?></div>
    <h3><?= e($applicant['prefix'] . $applicant['first_name'] . ' ' . $applicant['last_name']) ?></h3>
  </div>
  <div class="ticket-row"><span>เลขที่สมัคร</span><span><?= e(formatAppNo($applicant['id'])) ?></span></div>
  <div class="ticket-row"><span>ระดับชั้น</span><span><?= e($applicant['grade']) ?></span></div>
  <div class="ticket-row"><span>โรงเรียน</span><span><?= e($applicant['school']) ?></span></div>
  <div class="ticket-row"><span>วิชาที่สอบ</span><span><?= e(implode(', ', array_column($subjects, 'subject'))) ?></span></div>
  <div class="ticket-row"><span>วันสอบ</span><span><?= e(getSetting('exam_date_display')) ?></span></div>
  <div class="ticket-row"><span>เวลา</span><span><?= e(getSetting('exam_time_display')) ?></span></div>
  <div class="ticket-row"><span>ห้องสอบ</span><span><?= e(getSetting('exam_venue_display')) ?></span></div>
  <div class="ticket-code"><?= e(formatAppNo($applicant['id'])) ?> &bull; <?= e($applicant['id_card']) ?></div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
