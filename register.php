<?php
require_once __DIR__ . '/config.php';

$pageTitle  = 'สมัครสอบ';
$activePage = 'register';

$regOpen = getSetting('reg_open', '1') === '1';
$errors  = [];
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $regOpen) {
    $prefix        = trim($_POST['prefix'] ?? '');
    $firstName     = trim($_POST['first_name'] ?? '');
    $lastName      = trim($_POST['last_name'] ?? '');
    $idCard        = preg_replace('/\D/', '', $_POST['id_card'] ?? '');
    $birthDate     = trim($_POST['birth_date'] ?? '');
    $grade         = trim($_POST['grade'] ?? '');
    $school        = trim($_POST['school'] ?? '');
    $subjects      = $_POST['subjects'] ?? [];
    $guardianName  = trim($_POST['guardian_name'] ?? '');
    $guardianPhone = trim($_POST['guardian_phone'] ?? '');
    $email         = trim($_POST['email'] ?? '');
    $address       = trim($_POST['address'] ?? '');

    if ($prefix === '' || $firstName === '' || $lastName === '' || $grade === '' || $school === '' || $guardianName === '' || $guardianPhone === '') {
        $errors[] = 'กรุณากรอกข้อมูลที่จำเป็นให้ครบถ้วน';
    }
    if (!preg_match('/^\d{13}$/', $idCard)) {
        $errors[] = 'เลขประจำตัวประชาชนต้องเป็นตัวเลข 13 หลัก';
    }
    if ($birthDate === '' || !strtotime($birthDate)) {
        $errors[] = 'กรุณาระบุวันเดือนปีเกิดให้ถูกต้อง';
    }
    if (empty($subjects) || !is_array($subjects)) {
        $errors[] = 'กรุณาเลือกวิชาที่ต้องการสมัครสอบอย่างน้อย 1 วิชา';
    }
    $allowedSubjects = ['วิทยาศาสตร์', 'คณิตศาสตร์'];
    $subjects = array_values(array_intersect($subjects, $allowedSubjects));

    if (empty($errors)) {
        $db = getDb();
        $check = $db->prepare('SELECT id FROM applicants WHERE id_card = :id_card');
        $check->execute(['id_card' => $idCard]);
        if ($check->fetch()) {
            $errors[] = 'เลขประจำตัวประชาชนนี้เคยสมัครสอบไว้แล้ว กรุณาเข้าสู่ระบบเพื่อตรวจสอบสถานะ';
        }
    }

    if (empty($errors)) {
        $fee = count($subjects) * SUBJECT_FEE;
        $db = getDb();
        try {
            $db->beginTransaction();

            $stmt = $db->prepare(
                'INSERT INTO applicants
                 (id_card, birth_date, prefix, first_name, last_name, grade, school, fee, guardian_name, guardian_phone, email, address)
                 VALUES (:id_card, :birth_date, :prefix, :first_name, :last_name, :grade, :school, :fee, :guardian_name, :guardian_phone, :email, :address)'
            );
            $stmt->execute([
                'id_card'        => $idCard,
                'birth_date'     => $birthDate,
                'prefix'         => $prefix,
                'first_name'     => $firstName,
                'last_name'      => $lastName,
                'grade'          => $grade,
                'school'         => $school,
                'fee'            => $fee,
                'guardian_name'  => $guardianName,
                'guardian_phone' => $guardianPhone,
                'email'          => $email !== '' ? $email : null,
                'address'        => $address !== '' ? $address : null,
            ]);
            $applicantId = (int)$db->lastInsertId();

            $subjStmt = $db->prepare(
                'INSERT INTO applicant_subjects (applicant_id, subject, fee) VALUES (:aid, :subject, :fee)'
            );
            foreach ($subjects as $subj) {
                $subjStmt->execute(['aid' => $applicantId, 'subject' => $subj, 'fee' => SUBJECT_FEE]);
            }

            $db->commit();

            $success = [
                'app_no'   => formatAppNo($applicantId),
                'name'     => $prefix . $firstName . ' ' . $lastName,
                'grade'    => $grade,
                'school'   => $school,
                'subjects' => $subjects,
                'fee'      => $fee,
            ];
        } catch (Exception $ex) {
            $db->rollBack();
            $errors[] = 'เกิดข้อผิดพลาดในการบันทึกข้อมูล กรุณาลองใหม่อีกครั้ง';
        }
    }
}

require __DIR__ . '/includes/header.php';
?>

<section class="block">
  <div class="wrap form-shell">
    <div class="section-head">
      <div class="kicker">ใบสมัครสอบ</div>
      <h2>สมัครสอบ <?= e(getSetting('site_name')) ?></h2>
      <p>กรุณากรอกข้อมูลให้ถูกต้องครบถ้วน ระบบจะใช้เลขประจำตัวประชาชนและวันเดือนปีเกิดในการเข้าสู่ระบบเพื่อตรวจสอบสถานะ</p>
    </div>

    <?php if (!$regOpen): ?>
      <div class="card form-card" style="text-align:center;">
        <h3 style="margin-bottom:10px;">ขณะนี้ปิดรับสมัครสอบแล้ว</h3>
        <p style="color:var(--ink-light);"><?= e(getSetting('reg_closed_message')) ?></p>
        <a class="btn btn-teal" style="margin-top:16px;" href="<?= BASE_URL ?>/login.php">ตรวจสอบสถานะ / พิมพ์บัตรประจำตัวผู้เข้าสอบ</a>
      </div>

    <?php elseif ($success): ?>
      <div class="card receipt">
        <div class="badge">✅</div>
        <h3>สมัครสอบสำเร็จ</h3>
        <p style="color:var(--ink-light); font-size:.9rem;">กรุณาบันทึกเลขที่สมัครไว้เพื่อใช้ตรวจสอบสถานะ</p>
        <div class="appno"><?= e($success['app_no']) ?></div>
        <div class="receipt-detail">
          <div class="row"><span>ชื่อผู้สมัคร</span><span><?= e($success['name']) ?></span></div>
          <div class="row"><span>ระดับชั้น</span><span><?= e($success['grade']) ?></span></div>
          <div class="row"><span>โรงเรียน</span><span><?= e($success['school']) ?></span></div>
          <div class="row"><span>วิชาที่สมัคร</span><span><?= e(implode(', ', $success['subjects'])) ?></span></div>
          <div class="row"><span>ค่าธรรมเนียม</span><span><?= (int)$success['fee'] ?> บาท</span></div>
          <div class="row"><span>สถานะการชำระเงิน</span><span><span class="badge-pill badge-unpaid">ยังไม่ชำระ</span></span></div>
        </div>
        <div class="receipt-actions">
          <button class="btn btn-outline" onclick="window.print()">พิมพ์ใบสมัคร</button>
          <a class="btn btn-primary" href="<?= BASE_URL ?>/index.php">กลับหน้าแรก</a>
        </div>
      </div>

    <?php else: ?>
      <div class="card form-card">
        <?php if ($errors): ?>
          <div class="error-msg"><?= e(implode(' / ', $errors)) ?></div>
        <?php endif; ?>

        <form method="post" action="<?= BASE_URL ?>/register.php">
          <fieldset>
            <legend>ข้อมูลนักเรียนผู้สมัคร</legend>
            <div class="field-row">
              <div class="field">
                <label for="f-prefix">คำนำหน้าชื่อ</label>
                <select id="f-prefix" name="prefix" required>
                  <option value="">เลือก</option>
                  <option <?= (($_POST['prefix'] ?? '')==='เด็กชาย')?'selected':'' ?>>เด็กชาย</option>
                  <option <?= (($_POST['prefix'] ?? '')==='เด็กหญิง')?'selected':'' ?>>เด็กหญิง</option>
                </select>
              </div>
              <div class="field">
                <label for="f-grade">ระดับชั้นที่กำลังศึกษา</label>
                <select id="f-grade" name="grade" required>
                  <option value="">เลือก</option>
                  <?php foreach (['ประถมศึกษาปีที่ 4','ประถมศึกษาปีที่ 5','ประถมศึกษาปีที่ 6'] as $g): ?>
                    <option <?= (($_POST['grade'] ?? '')===$g)?'selected':'' ?>><?= $g ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
            <div class="field-row">
              <div class="field"><label for="f-first">ชื่อจริง</label><input type="text" id="f-first" name="first_name" value="<?= e($_POST['first_name'] ?? '') ?>" required></div>
              <div class="field"><label for="f-last">นามสกุล</label><input type="text" id="f-last" name="last_name" value="<?= e($_POST['last_name'] ?? '') ?>" required></div>
            </div>
            <div class="field-row">
              <div class="field">
                <label for="f-idcard">เลขประจำตัวประชาชน (13 หลัก)</label>
                <input type="text" id="f-idcard" name="id_card" inputmode="numeric" maxlength="13" value="<?= e($_POST['id_card'] ?? '') ?>" placeholder="เช่น 1100200345671" required>
                <div class="hint">ใช้เป็นชื่อผู้ใช้งานเข้าสู่ระบบ</div>
              </div>
              <div class="field">
                <label for="f-bday">วันเดือนปีเกิด</label>
                <input type="date" id="f-bday" name="birth_date" value="<?= e($_POST['birth_date'] ?? '') ?>" required>
                <div class="hint">ใช้เป็นรหัสผ่านเข้าสู่ระบบ</div>
              </div>
            </div>
            <div class="field"><label for="f-school">โรงเรียนที่กำลังศึกษาอยู่</label><input type="text" id="f-school" name="school" value="<?= e($_POST['school'] ?? '') ?>" required></div>
          </fieldset>

          <fieldset>
            <legend>วิชาที่สมัครสอบ</legend>
            <?php $selSubj = $_POST['subjects'] ?? []; ?>
            <label class="check-row">
              <input type="checkbox" class="subj-check" name="subjects[]" value="วิทยาศาสตร์" data-fee="<?= (int)SUBJECT_FEE ?>" <?= in_array('วิทยาศาสตร์',$selSubj)?'checked':'' ?>>
              <span class="ct"><span class="t">วิทยาศาสตร์</span><br><span class="d">สิ่งมีชีวิต วัสดุ แรงและพลังงาน โลกและอวกาศ</span></span>
              <span class="fee-tag"><?= (int)SUBJECT_FEE ?> ฿</span>
            </label>
            <label class="check-row">
              <input type="checkbox" class="subj-check" name="subjects[]" value="คณิตศาสตร์" data-fee="<?= (int)SUBJECT_FEE ?>" <?= in_array('คณิตศาสตร์',$selSubj)?'checked':'' ?>>
              <span class="ct"><span class="t">คณิตศาสตร์</span><br><span class="d">จำนวน เรขาคณิต การวัด สถิติ การแก้โจทย์ปัญหา</span></span>
              <span class="fee-tag"><?= (int)SUBJECT_FEE ?> ฿</span>
            </label>
            <div class="fee-total"><span class="lab">ค่าธรรมเนียมรวม</span><span class="amt" id="feeTotalDisplay">0 ฿</span></div>
          </fieldset>

          <fieldset>
            <legend>ข้อมูลผู้ปกครอง</legend>
            <div class="field-row">
              <div class="field"><label for="f-guardian">ชื่อ-นามสกุลผู้ปกครอง</label><input type="text" id="f-guardian" name="guardian_name" value="<?= e($_POST['guardian_name'] ?? '') ?>" required></div>
              <div class="field"><label for="f-phone">เบอร์โทรศัพท์ผู้ปกครอง</label><input type="tel" id="f-phone" name="guardian_phone" value="<?= e($_POST['guardian_phone'] ?? '') ?>" placeholder="08X-XXX-XXXX" required></div>
            </div>
            <div class="field-row">
              <div class="field"><label for="f-email">อีเมล (ถ้ามี)</label><input type="email" id="f-email" name="email" value="<?= e($_POST['email'] ?? '') ?>"></div>
              <div class="field"><label for="f-address">จังหวัด</label><input type="text" id="f-address" name="address" value="<?= e($_POST['address'] ?? '') ?>"></div>
            </div>
          </fieldset>

          <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center;">ยืนยันการสมัครสอบ</button>
        </form>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
<script>
document.querySelectorAll('.subj-check:checked').forEach(function(){});
(function(){
  var checks = document.querySelectorAll('.subj-check:checked');
  var total = 0;
  checks.forEach(function(c){ total += Number(c.dataset.fee); });
  var el = document.getElementById('feeTotalDisplay');
  if (el) el.textContent = total + ' ฿';
})();
</script>
