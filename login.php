<?php
require_once __DIR__ . '/../config.php';

if (!empty($_SESSION['admin_id'])) {
    redirect('/admin/dashboard.php');
}

$pageTitle  = 'เข้าสู่ระบบผู้ดูแล';
$activePage = '';
$error      = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = getDb()->prepare('SELECT * FROM admin_users WHERE username = :u');
    $stmt->execute(['u' => $username]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password_hash'])) {
        $_SESSION['admin_id']       = (int)$admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        redirect('/admin/dashboard.php');
    }
    $error = 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง';
}

require __DIR__ . '/../includes/header.php';
?>

<section class="block">
  <div class="wrap admin-login-shell">
    <div class="section-head" style="text-align:center; margin:0 auto 24px;">
      <div class="kicker">สำหรับเจ้าหน้าที่</div>
      <h2>เข้าสู่ระบบผู้ดูแล</h2>
    </div>
    <div class="card form-card">
      <?php if ($error): ?><div class="error-msg"><?= e($error) ?></div><?php endif; ?>
      <form method="post" action="<?= BASE_URL ?>/admin/login.php">
        <div class="field"><label for="a-user">ชื่อผู้ใช้</label><input type="text" id="a-user" name="username" required></div>
        <div class="field"><label for="a-pass">รหัสผ่าน</label><input type="password" id="a-pass" name="password" required></div>
        <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center;">เข้าสู่ระบบ</button>
      </form>
      <p style="font-size:.75rem; color:var(--ink-light); margin-top:14px;">ค่าเริ่มต้น: username <code>admin</code> / password <code>admin2569</code> — กรุณาเปลี่ยนรหัสผ่านทันทีหลังติดตั้งใช้งานจริง (แก้ไขได้ที่หน้าตั้งค่า หลังเข้าสู่ระบบ)</p>
    </div>
  </div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
