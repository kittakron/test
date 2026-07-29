<?php
/**
 * ส่วนหัวที่ใช้ร่วมกันทุกหน้า
 * ตัวแปรที่ควรตั้งก่อน include ไฟล์นี้:
 *   $pageTitle  (string)  ชื่อหน้าที่จะแสดงใน <title>
 *   $activePage (string)  key ของเมนูที่ต้อง highlight เช่น 'home','register','login','checkstatus','results','manual','contact'
 */
$pageTitle  = $pageTitle  ?? 'SciMath Test';
$activePage = $activePage ?? '';
$orgName    = getSetting('org_name', 'ศูนย์พัฒนาอัจฉริยภาพวิทยาศาสตร์-คณิตศาสตร์');
$siteName   = getSetting('site_name', 'SciMath Test');
$regOpen    = getSetting('reg_open', '1') === '1';
$flash      = getFlash();
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> — <?= e($siteName) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Kanit:wght@400;500;600;700&family=Sarabun:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>

<header class="site">
  <div class="nav-bar">
    <a class="brand" href="<?= BASE_URL ?>/index.php">
      <svg class="brand-mark" viewBox="0 0 48 48" fill="none">
        <circle cx="24" cy="24" r="23" fill="none" stroke="#F5A623" stroke-width="0.8" stroke-dasharray="1.4 3"/>
        <circle cx="24" cy="24" r="20" fill="#16213E"/>
        <circle cx="24" cy="24" r="3.6" fill="#F5A623"/>
        <ellipse cx="24" cy="24" rx="16.5" ry="7.2" stroke="#1F9C87" stroke-width="1.5" fill="none"/>
        <ellipse cx="24" cy="24" rx="16.5" ry="7.2" stroke="#F5A623" stroke-width="1.5" fill="none" transform="rotate(60 24 24)"/>
        <ellipse cx="24" cy="24" rx="16.5" ry="7.2" stroke="#E85C4A" stroke-width="1.5" fill="none" transform="rotate(120 24 24)"/>
      </svg>
      <span class="brand-text">
        <span class="name"><?= e($orgName) ?></span>
        <span class="sub"><?= e($siteName) ?> — ระบบรับสมัครสอบวัดความรู้ ระดับประถมศึกษา</span>
      </span>
    </a>
    <button class="hamburger" onclick="document.getElementById('navTabs').classList.toggle('open')" aria-label="เปิดเมนู">
      <span></span><span></span><span></span>
    </button>
    <nav class="tabs" id="navTabs">
      <a class="tab-btn <?= $activePage==='home'?'active':'' ?>" href="<?= BASE_URL ?>/index.php">หน้าแรก</a>
      <?php if (!empty($_SESSION['student_id'])): ?>
        <a class="tab-btn <?= $activePage==='portal'?'active':'' ?>" href="<?= BASE_URL ?>/portal.php">บัญชีของฉัน</a>
      <?php else: ?>
        <a class="tab-btn <?= $activePage==='login'?'active':'' ?>" href="<?= BASE_URL ?>/login.php">เข้าสู่ระบบ</a>
      <?php endif; ?>
      <a class="tab-btn <?= $activePage==='register'?'active':'' ?>" href="<?= BASE_URL ?>/register.php">สมัครสอบ</a>
      <a class="tab-btn <?= $activePage==='checkstatus'?'active':'' ?>" href="<?= BASE_URL ?>/check_status.php">ตรวจสอบสถานะ</a>
      <a class="tab-btn <?= $activePage==='results'?'active':'' ?>" href="<?= BASE_URL ?>/results.php">ประกาศผลสอบ</a>
      <a class="tab-btn <?= $activePage==='manual'?'active':'' ?>" href="<?= BASE_URL ?>/manual.php">คู่มือการใช้งาน</a>
      <a class="tab-btn <?= $activePage==='contact'?'active':'' ?>" href="<?= BASE_URL ?>/contact.php">ติดต่อ</a>
      <a class="tab-btn admin-link" href="<?= BASE_URL ?>/admin/<?= !empty($_SESSION['admin_id']) ? 'dashboard.php' : 'login.php' ?>">สำหรับเจ้าหน้าที่</a>
    </nav>
  </div>
</header>

<div class="status-banner <?= $regOpen ? 'open' : 'closed' ?>">
  <span class="dot"></span><?= $regOpen ? 'เปิดรับสมัครสอบ' : 'ปิดรับสมัครสอบ' ?>
  <span class="msg"><?= $regOpen ? e(getSetting('reg_period_display')) : e(getSetting('reg_closed_message')) ?></span>
</div>

<?php if ($flash): ?>
  <div class="wrap" style="padding-top:16px;">
    <div class="<?= $flash['type']==='error' ? 'error-msg show' : 'success-msg show' ?>"><?= e($flash['message']) ?></div>
  </div>
<?php endif; ?>

<main>
