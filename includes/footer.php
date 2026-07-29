</main>

<footer class="site">
  <div class="wrap">
    <div>
      <h5><?= e(getSetting('site_name', 'SciMath Test')) ?></h5>
      <p>การทดสอบวัดความรู้วิทยาศาสตร์-คณิตศาสตร์ ระดับประถมศึกษา จัดขึ้นเพื่อเปิดโอกาสให้นักเรียนได้ประเมินความสามารถของตนเอง และเตรียมความพร้อมสู่การศึกษาต่อในระดับมัธยมศึกษา</p>
    </div>
    <div>
      <h5>เมนูลัด</h5>
      <ul>
        <li><a href="<?= BASE_URL ?>/register.php">สมัครสอบ</a></li>
        <li><a href="<?= BASE_URL ?>/check_status.php">ตรวจสอบสถานะ</a></li>
        <li><a href="<?= BASE_URL ?>/results.php">ประกาศผลสอบ</a></li>
        <li><a href="<?= BASE_URL ?>/manual.php">คู่มือการใช้งาน</a></li>
      </ul>
    </div>
    <div>
      <h5>ติดต่อ</h5>
      <ul>
        <li>โทร. <?= e(getSetting('contact_phone')) ?></li>
        <li><?= e(getSetting('contact_email')) ?></li>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">© <?= date('Y') + 543 ?> <?= e(getSetting('org_name')) ?> — ระบบสาธิตสำหรับการใช้งานภายใน</div>
</footer>

<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body>
</html>
