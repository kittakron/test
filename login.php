<?php
require_once __DIR__ . '/config.php';

if (!empty($_SESSION['student_id'])) {
    redirect('/portal.php');
}

$pageTitle  = 'เข้าสู่ระบบ';
$activePage = 'login';
$error      = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idCard = preg_replace('/\D/', '', $_POST['id_card'] ?? '');
    $bday   = trim($_POST['birth_date'] ?? '');

    if (!preg_match('/^\d{13}$/', $idCard)) {
        $error = 'เลขประจำตัวประชาชนต้องเป็นตัวเลข 13 หลัก';
    } else {
        $stmt = getDb()->prepare('SELECT id FROM applicants WHERE id_card = :id_card AND birth_date = :bday');
        $stmt->execute(['id_card' => $idCard, 'bday' => $bday]);
        $row = $stmt->fetch();

        if ($row) {
            $_SESSION['student_id'] = (int)$row['id'];
            redirect('/portal.php');
        }
        $error = 'ไม่พบข้อมูลผู้สมัครสอบ กรุณาตรวจสอบเลขบัตรและวันเกิดอีกครั้ง หรือสมัครสอบก่อนเข้าสู่ระบบ';
    }
}

require __DIR__ . '/includes/header.php';
?>

<section class="block">
  <div class="wrap login-shell">
    <svg class="login-emblem" viewBox="0 0 96 96" fill="none">
      <circle cx="48" cy="48" r="46" fill="none" stroke="#F5A623" stroke-width="1.4" stroke-dasharray="2 5"/>
      <circle cx="48" cy="48" r="40" fill="#16213E"/>
      <circle cx="48" cy="48" r="7" fill="#F5A623"/>
      <ellipse cx="48" cy="48" rx="32" ry="14" stroke="#1F9C87" stroke-width="2" fill="none"/>
      <ellipse cx="48" cy="48" rx="32" ry="14" stroke="#F5A623" stroke-width="2" fill="none" transform="rotate(60 48 48)"/>
      <ellipse cx="48" cy="48" rx="32" ry="14" stroke="#E85C4A" stroke-width="2" fill="none" transform="rotate(120 48 48)"/>
    </svg>
    <div class="login-title">
      <h2>เข้าสู่ระบบผู้สมัครสอบ</h2>
      <div class="sub"><?= e(getSetting('org_name')) ?></div>
      <p style="font-size:.84rem; color:var(--ink-light); margin-top:10px;">ตรวจสอบสถานะการสมัคร พิมพ์บัตรประจำตัวผู้เข้าสอบ และดูประกาศผลสอบได้ในที่เดียว</p>
    </div>

    <div class="card login-card">
      <?php if ($error): ?><div class="error-msg"><?= e($error) ?></div><?php endif; ?>
      <form method="post" action="<?= BASE_URL ?>/login.php">
        <div class="field">
          <label for="l-idcard">เลขบัตรประจำตัวประชาชนของนักเรียน</label>
          <input type="text" id="l-idcard" name="id_card" inputmode="numeric" maxlength="13" placeholder="กรอกเลข 13 หลัก" required>
        </div>
        <div class="field">
          <label for="l-bday">วัน / เดือน / ปีเกิดของนักเรียน</label>
          <input type="date" id="l-bday" name="birth_date" required>
          <div class="hint">ใช้ข้อมูลชุดเดียวกับตอนสมัครสอบ</div>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center;">เข้าสู่ระบบ</button>
      </form>
      <p style="text-align:center; font-size:.82rem; color:var(--ink-light); margin-top:16px;">ยังไม่เคยสมัครสอบ? <a href="<?= BASE_URL ?>/register.php" style="color:var(--teal-deep); font-weight:600;">สมัครสอบที่นี่</a></p>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
