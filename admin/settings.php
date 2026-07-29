<?php
require_once __DIR__ . '/../config.php';
requireAdmin();

$db = getDb();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'save_reg') {
        setSetting('reg_open', isset($_POST['reg_open']) ? '1' : '0');
        setSetting('reg_closed_message', trim($_POST['reg_closed_message'] ?? ''));
        setSetting('reg_period_display', trim($_POST['reg_period_display'] ?? ''));
        setFlash('success', 'บันทึกการตั้งค่าการรับสมัครเรียบร้อยแล้ว');

    } elseif ($action === 'save_results') {
        setSetting('results_published', isset($_POST['results_published']) ? '1' : '0');
        setSetting('results_message', trim($_POST['results_message'] ?? ''));
        setFlash('success', 'บันทึกการตั้งค่าการประกาศผลเรียบร้อยแล้ว');

    } elseif ($action === 'save_general') {
        foreach (['org_name','site_name','app_prefix','exam_date_iso','exam_date_display','exam_time_display','exam_venue_display','contact_phone','contact_email','contact_address','bank_info'] as $key) {
            if (isset($_POST[$key])) {
                setSetting($key, trim($_POST[$key]));
            }
        }
        setFlash('success', 'บันทึกข้อมูลทั่วไปเรียบร้อยแล้ว');

    } elseif ($action === 'change_password') {
        $current = $_POST['current_password'] ?? '';
        $new     = $_POST['new_password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        $stmt = $db->prepare('SELECT * FROM admin_users WHERE id = :id');
        $stmt->execute(['id' => $_SESSION['admin_id']]);
        $admin = $stmt->fetch();

        if (!$admin || !password_verify($current, $admin['password_hash'])) {
            setFlash('error', 'รหัสผ่านปัจจุบันไม่ถูกต้อง');
        } elseif (strlen($new) < 6) {
            setFlash('error', 'รหัสผ่านใหม่ต้องมีความยาวอย่างน้อย 6 ตัวอักษร');
        } elseif ($new !== $confirm) {
            setFlash('error', 'ยืนยันรหัสผ่านใหม่ไม่ตรงกัน');
        } else {
            $upd = $db->prepare('UPDATE admin_users SET password_hash = :h WHERE id = :id');
            $upd->execute(['h' => password_hash($new, PASSWORD_DEFAULT), 'id' => $_SESSION['admin_id']]);
            setFlash('success', 'เปลี่ยนรหัสผ่านเรียบร้อยแล้ว');
        }
    }
    redirect('/admin/settings.php');
}

$regOpen    = getSetting('reg_open', '1') === '1';
$resultsPub = getSetting('results_published', '0') === '1';

$pageTitle   = 'ตั้งค่าระบบ';
$activePage  = '';
$adminActive = 'settings';

require __DIR__ . '/../includes/header.php';
require __DIR__ . '/includes/admin_nav.php';
?>

<div class="wrap admin-shell">

  <div class="card" style="padding:24px; margin-bottom:24px;">
    <div class="sec-title" style="font-family:'Kanit'; font-weight:600; font-size:1.05rem; margin-bottom:14px;">ตั้งค่าการรับสมัคร</div>
    <form method="post" action="<?= BASE_URL ?>/admin/settings.php">
      <input type="hidden" name="action" value="save_reg">
      <div class="toggle-row">
        <label class="switch">
          <input type="checkbox" name="reg_open" <?= $regOpen?'checked':'' ?>>
          <span class="slider-tog"></span>
        </label>
        <span style="font-family:'Kanit'; font-weight:600;"><?= $regOpen ? 'เปิดรับสมัครอยู่' : 'ปิดรับสมัครอยู่' ?></span>
      </div>
      <div class="field"><label for="reg-period">ข้อความช่วงเวลารับสมัคร (แสดงตอนเปิดรับสมัคร)</label><input type="text" id="reg-period" name="reg_period_display" value="<?= e(getSetting('reg_period_display')) ?>"></div>
      <div class="field"><label for="reg-closed-msg">ข้อความที่แสดงเมื่อปิดรับสมัคร</label><textarea id="reg-closed-msg" name="reg_closed_message" rows="2"><?= e(getSetting('reg_closed_message')) ?></textarea></div>
      <button type="submit" class="btn btn-primary">บันทึกการตั้งค่านี้</button>
    </form>
  </div>

  <div class="card" style="padding:24px; margin-bottom:24px;">
    <div class="sec-title" style="font-family:'Kanit'; font-weight:600; font-size:1.05rem; margin-bottom:14px;">ตั้งค่าการประกาศผลสอบ</div>
    <form method="post" action="<?= BASE_URL ?>/admin/settings.php">
      <input type="hidden" name="action" value="save_results">
      <div class="toggle-row">
        <label class="switch">
          <input type="checkbox" name="results_published" <?= $resultsPub?'checked':'' ?>>
          <span class="slider-tog"></span>
        </label>
        <span style="font-family:'Kanit'; font-weight:600;"><?= $resultsPub ? 'ประกาศผลสอบแล้ว' : 'ยังไม่ประกาศผลสอบ' ?></span>
      </div>
      <div class="field"><label for="results-msg">ข้อความที่แสดงก่อนถึงวันประกาศผล</label><textarea id="results-msg" name="results_message" rows="2"><?= e(getSetting('results_message')) ?></textarea></div>
      <button type="submit" class="btn btn-primary">บันทึกการตั้งค่านี้</button>
    </form>
  </div>

  <div class="card" style="padding:24px; margin-bottom:24px;">
    <div class="sec-title" style="font-family:'Kanit'; font-weight:600; font-size:1.05rem; margin-bottom:14px;">ข้อมูลทั่วไปของเว็บไซต์</div>
    <form method="post" action="<?= BASE_URL ?>/admin/settings.php">
      <input type="hidden" name="action" value="save_general">
      <div class="field-row">
        <div class="field"><label for="g-org">ชื่อหน่วยงาน</label><input type="text" id="g-org" name="org_name" value="<?= e(getSetting('org_name')) ?>"></div>
        <div class="field"><label for="g-site">ชื่อโครงการ/ระบบ</label><input type="text" id="g-site" name="site_name" value="<?= e(getSetting('site_name')) ?>"></div>
      </div>
      <div class="field-row">
        <div class="field"><label for="g-prefix">คำนำหน้าเลขที่สมัคร</label><input type="text" id="g-prefix" name="app_prefix" value="<?= e(getSetting('app_prefix')) ?>"></div>
        <div class="field"><label for="g-examiso">วันเวลาสอบ (ใช้คำนวณนับถอยหลัง, รูปแบบ ISO)</label><input type="text" id="g-examiso" name="exam_date_iso" value="<?= e(getSetting('exam_date_iso')) ?>" placeholder="2026-09-20T09:00:00+07:00"></div>
      </div>
      <div class="field-row">
        <div class="field"><label for="g-examdate">วันสอบ (ข้อความแสดงผล)</label><input type="text" id="g-examdate" name="exam_date_display" value="<?= e(getSetting('exam_date_display')) ?>"></div>
        <div class="field"><label for="g-examtime">เวลาสอบ</label><input type="text" id="g-examtime" name="exam_time_display" value="<?= e(getSetting('exam_time_display')) ?>"></div>
      </div>
      <div class="field"><label for="g-venue">ห้องสอบ/สถานที่</label><input type="text" id="g-venue" name="exam_venue_display" value="<?= e(getSetting('exam_venue_display')) ?>"></div>
      <div class="field-row">
        <div class="field"><label for="g-phone">เบอร์โทรติดต่อ</label><input type="text" id="g-phone" name="contact_phone" value="<?= e(getSetting('contact_phone')) ?>"></div>
        <div class="field"><label for="g-email">อีเมลติดต่อ</label><input type="text" id="g-email" name="contact_email" value="<?= e(getSetting('contact_email')) ?>"></div>
      </div>
      <div class="field"><label for="g-address">ที่อยู่หน่วยงาน</label><input type="text" id="g-address" name="contact_address" value="<?= e(getSetting('contact_address')) ?>"></div>
      <div class="field"><label for="g-bank">ข้อมูลบัญชีสำหรับชำระเงิน</label><input type="text" id="g-bank" name="bank_info" value="<?= e(getSetting('bank_info')) ?>"></div>
      <button type="submit" class="btn btn-primary">บันทึกข้อมูลทั่วไป</button>
    </form>
  </div>

  <div class="card" style="padding:24px;">
    <div class="sec-title" style="font-family:'Kanit'; font-weight:600; font-size:1.05rem; margin-bottom:14px;">เปลี่ยนรหัสผ่านผู้ดูแลระบบ</div>
    <form method="post" action="<?= BASE_URL ?>/admin/settings.php">
      <input type="hidden" name="action" value="change_password">
      <div class="field"><label for="cp-current">รหัสผ่านปัจจุบัน</label><input type="password" id="cp-current" name="current_password" required></div>
      <div class="field-row">
        <div class="field"><label for="cp-new">รหัสผ่านใหม่</label><input type="password" id="cp-new" name="new_password" required></div>
        <div class="field"><label for="cp-confirm">ยืนยันรหัสผ่านใหม่</label><input type="password" id="cp-confirm" name="confirm_password" required></div>
      </div>
      <button type="submit" class="btn btn-outline">เปลี่ยนรหัสผ่าน</button>
    </form>
  </div>

</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
