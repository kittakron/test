<?php
require_once __DIR__ . '/config.php';

$pageTitle  = 'ตรวจสอบสถานะ';
$activePage = 'checkstatus';

$error = null;
$found = null;
$subjects = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idCard = preg_replace('/\D/', '', $_POST['id_card'] ?? '');
    $bday   = trim($_POST['birth_date'] ?? '');

    $stmt = getDb()->prepare('SELECT * FROM applicants WHERE id_card = :id_card AND birth_date = :bday');
    $stmt->execute(['id_card' => $idCard, 'bday' => $bday]);
    $found = $stmt->fetch();

    if (!$found) {
        $error = 'ไม่พบข้อมูลการสมัครสอบ กรุณาตรวจสอบเลขประจำตัวประชาชนและวันเดือนปีเกิดอีกครั้ง';
    } else {
        $subjects = getApplicantSubjects($found['id']);
    }
}

require __DIR__ . '/includes/header.php';
?>

<section class="block">
  <div class="wrap form-shell">
    <div class="section-head">
      <div class="kicker">ตรวจสอบสถานะ</div>
      <h2>ตรวจสอบสถานะการสมัครสอบ</h2>
      <p>กรอกเลขประจำตัวประชาชนและวันเดือนปีเกิดของนักเรียนที่ใช้ตอนสมัคร เพื่อตรวจสอบสถานะการชำระเงินและสิทธิ์สอบ</p>
    </div>
    <div class="card form-card">
      <?php if ($error): ?><div class="error-msg"><?= e($error) ?></div><?php endif; ?>
      <form method="post" action="<?= BASE_URL ?>/check_status.php">
        <div class="field"><label for="s-idcard">เลขประจำตัวประชาชน</label><input type="text" id="s-idcard" name="id_card" inputmode="numeric" maxlength="13" required></div>
        <div class="field"><label for="s-bday">วันเดือนปีเกิด</label><input type="date" id="s-bday" name="birth_date" required></div>
        <button type="submit" class="btn btn-teal" style="width:100%; justify-content:center;">ตรวจสอบสถานะ</button>
      </form>
    </div>

    <?php if ($found): ?>
      <div class="status-card card receipt" style="text-align:left;">
        <h3 style="text-align:center;"><?= e(formatAppNo($found['id'])) ?></h3>
        <div style="text-align:center; margin:10px 0 20px;"><?= paymentBadge($found['payment_status']) ?></div>
        <div class="receipt-detail" style="margin-top:0;">
          <div class="row"><span>ชื่อผู้สมัคร</span><span><?= e($found['prefix'] . $found['first_name'] . ' ' . $found['last_name']) ?></span></div>
          <div class="row"><span>ระดับชั้น</span><span><?= e($found['grade']) ?></span></div>
          <div class="row"><span>โรงเรียน</span><span><?= e($found['school']) ?></span></div>
          <div class="row"><span>วิชาที่สมัคร</span><span><?= e(implode(', ', array_column($subjects, 'subject'))) ?></span></div>
          <div class="row"><span>ค่าธรรมเนียม</span><span><?= (int)$found['fee'] ?> บาท</span></div>
          <div class="row"><span>ผู้ปกครอง</span><span><?= e($found['guardian_name']) ?> (<?= e($found['guardian_phone']) ?>)</span></div>
        </div>
        <?php if ($found['payment_status'] === 'ชำระแล้ว'): ?>
          <div class="receipt-actions"><a class="btn btn-primary" href="<?= BASE_URL ?>/login.php">เข้าสู่ระบบเพื่อพิมพ์บัตรประจำตัวผู้เข้าสอบ</a></div>
        <?php else: ?>
          <p style="text-align:center; color:var(--ink-light); font-size:.85rem; margin-top:16px;">พิมพ์บัตรประจำตัวผู้เข้าสอบได้หลังยืนยันการชำระเงินแล้ว</p>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
