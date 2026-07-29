<?php
require_once __DIR__ . '/config.php';

$pageTitle  = 'ประกาศผลสอบ';
$activePage = 'results';

$resultsPublished = getSetting('results_published', '0') === '1';
$error = null;
$found = null;
$subjects = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $resultsPublished) {
    $idCard = preg_replace('/\D/', '', $_POST['id_card'] ?? '');
    $bday   = trim($_POST['birth_date'] ?? '');

    $stmt = getDb()->prepare('SELECT * FROM applicants WHERE id_card = :id_card AND birth_date = :bday');
    $stmt->execute(['id_card' => $idCard, 'bday' => $bday]);
    $found = $stmt->fetch();

    if (!$found) {
        $error = 'ไม่พบข้อมูลผู้สมัครสอบ กรุณาตรวจสอบเลขประจำตัวประชาชนและวันเดือนปีเกิดอีกครั้ง';
    } else {
        $subjects = getApplicantSubjects($found['id']);
    }
}

require __DIR__ . '/includes/header.php';
?>

<section class="block">
  <div class="wrap form-shell">
    <div class="section-head">
      <div class="kicker">ประกาศผลสอบ</div>
      <h2>ตรวจสอบผลการสอบ</h2>
      <p>กรอกเลขประจำตัวประชาชนและวันเดือนปีเกิดของนักเรียนที่ใช้ตอนสมัคร เพื่อดูคะแนนและผลการสอบ</p>
    </div>

    <?php if (!$resultsPublished): ?>
      <div class="card receipt">
        <div class="badge">🕒</div>
        <h3>ยังไม่ประกาศผลสอบ</h3>
        <p style="color:var(--ink-light); font-size:.9rem;"><?= e(getSetting('results_message')) ?></p>
      </div>
    <?php else: ?>
      <div class="card form-card">
        <?php if ($error): ?><div class="error-msg"><?= e($error) ?></div><?php endif; ?>
        <form method="post" action="<?= BASE_URL ?>/results.php">
          <div class="field"><label for="rs-idcard">เลขประจำตัวประชาชน</label><input type="text" id="rs-idcard" name="id_card" inputmode="numeric" maxlength="13" required></div>
          <div class="field"><label for="rs-bday">วันเดือนปีเกิด</label><input type="date" id="rs-bday" name="birth_date" required></div>
          <button type="submit" class="btn btn-teal" style="width:100%; justify-content:center;">ตรวจสอบผลสอบ</button>
        </form>
      </div>

      <?php if ($found): ?>
        <div class="status-card card receipt" style="text-align:left;">
          <h3 style="text-align:center;"><?= e($found['prefix'] . $found['first_name'] . ' ' . $found['last_name']) ?></h3>
          <p style="text-align:center; color:var(--ink-light); font-size:.85rem;">เลขที่สมัคร <?= e(formatAppNo($found['id'])) ?></p>
          <div class="receipt-detail" style="margin-top:14px;">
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
    <?php endif; ?>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
