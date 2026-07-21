<?php
require_once __DIR__ . '/config.php';

$pageTitle  = 'ติดต่อเรา';
$activePage = 'contact';

require __DIR__ . '/includes/header.php';
?>

<section class="block">
  <div class="wrap" style="max-width:820px;">
    <div class="section-head">
      <div class="kicker">ติดต่อเรา</div>
      <h2>ข้อมูลการติดต่อและช่องทางการชำระเงิน</h2>
    </div>
    <div class="contact-grid">
      <div class="card contact-item">
        <div class="ic">📍</div>
        <div><h5>หน่วยงานที่จัดสอบ</h5><p><?= e(getSetting('org_name')) ?><br><?= e(getSetting('contact_address')) ?></p></div>
      </div>
      <div class="card contact-item">
        <div class="ic">📞</div>
        <div><h5>โทรศัพท์</h5><p><?= e(getSetting('contact_phone')) ?><br>จันทร์–ศุกร์ 08.30–16.30 น.</p></div>
      </div>
      <div class="card contact-item">
        <div class="ic">✉️</div>
        <div><h5>อีเมล</h5><p><?= e(getSetting('contact_email')) ?></p></div>
      </div>
      <div class="card contact-item">
        <div class="ic">🏦</div>
        <div><h5>ช่องทางชำระเงิน</h5><p><?= e(getSetting('bank_info')) ?></p></div>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
