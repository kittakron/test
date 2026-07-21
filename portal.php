<?php
require_once __DIR__ . '/config.php';

$applicant = requireStudent();
$subjects  = getApplicantSubjects($applicant['id']);
$resultsPublished = getSetting('results_published', '0') === '1';

$pageTitle  = 'บัญชีของฉัน';
$activePage = 'portal';

require __DIR__ . '/includes/header.php';
?>

<section class="block">
  <div class="wrap portal-shell">
    <div class="portal-head">
      <div class="av">🎓</div>
      <div>
        <h3>ยินดีต้อนรับ <?= e($applicant['prefix'] . $applicant['first_name'] . ' ' . $applicant['last_name']) ?></h3>
        <p>เลขที่สมัคร <?= e(formatAppNo($applicant['id'])) ?></p>
      </div>
    </div>

    <div class="card receipt" style="text-align:left;">
      <div style="text-align:center; margin-bottom:18px;"><?= paymentBadge($applicant['payment_status']) ?></div>
      <div class="receipt-detail" style="margin-top:0;">
        <div class="row"><span>ระดับชั้น</span><span><?= e($applicant['grade']) ?></span></div>
        <div class="row"><span>โรงเรียน</span><span><?= e($applicant['school']) ?></span></div>
        <div class="row"><span>วิชาที่สมัคร</span><span><?= e(implode(', ', array_column($subjects, 'subject'))) ?></span></div>
        <div class="row"><span>ค่าธรรมเนียม</span><span><?= (int)$applicant['fee'] ?> บาท</span></div>
        <div class="row"><span>ผู้ปกครอง</span><span><?= e($applicant['guardian_name']) ?> (<?= e($applicant['guardian_phone']) ?>)</span></div>
      </div>
      <div class="receipt-actions">
        <?php if ($applicant['payment_status'] === 'ชำระแล้ว'): ?>
          <a class="btn btn-primary" href="<?= BASE_URL ?>/ticket.php" target="_blank">พิมพ์บัตรประจำตัวผู้เข้าสอบ</a>
        <?php endif; ?>
        <a class="btn btn-outline" href="<?= BASE_URL ?>/logout.php">ออกจากระบบ</a>
      </div>
    </div>

    <?php if ($resultsPublished): ?>
      <div class="card receipt" style="text-align:left; margin-top:18px;">
        <h3 style="text-align:center; margin-bottom:14px;">ผลการสอบ</h3>
        <div class="receipt-detail" style="margin-top:0;">
          <?php foreach ($subjects as $s): ?>
            <div class="row">
              <span><?= e($s['subject']) ?></span>
              <span>
                <?php if ($s['score'] === null): ?>
                  <span class="badge-pill badge-pending">รอประกาศผล</span>
                <?php else: ?>
                  <?= (float)$s['score'] ?> คะแนน &nbsp;
                  <?= $s['passed'] ? '<span class="badge-pill badge-paid">ผ่านเกณฑ์</span>' : '<span class="badge-pill badge-unpaid">ไม่ผ่านเกณฑ์</span>' ?>
                <?php endif; ?>
              </span>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
