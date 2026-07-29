<?php
/** ต้องตั้งตัวแปร $adminActive ก่อน include: 'dashboard' | 'settings' | 'announcements' | 'results' */
$adminActive = $adminActive ?? '';
?>
<div class="wrap admin-shell">
  <div class="section-head" style="display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:12px;">
    <div>
      <div class="kicker">แผงควบคุมผู้ดูแลระบบ</div>
      <h2>สวัสดี, <?= e($_SESSION['admin_username'] ?? 'เจ้าหน้าที่') ?></h2>
    </div>
    <a class="btn btn-outline" href="<?= BASE_URL ?>/admin/logout.php">ออกจากระบบ</a>
  </div>
  <div class="admin-nav">
    <a href="<?= BASE_URL ?>/admin/dashboard.php" class="<?= $adminActive==='dashboard'?'active':'' ?>">ผู้สมัครสอบ</a>
    <a href="<?= BASE_URL ?>/admin/results.php" class="<?= $adminActive==='results'?'active':'' ?>">จัดการผลสอบ</a>
    <a href="<?= BASE_URL ?>/admin/announcements.php" class="<?= $adminActive==='announcements'?'active':'' ?>">ประกาศ/ข่าว</a>
    <a href="<?= BASE_URL ?>/admin/settings.php" class="<?= $adminActive==='settings'?'active':'' ?>">ตั้งค่าระบบ</a>
  </div>
</div>
