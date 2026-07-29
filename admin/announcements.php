<?php
require_once __DIR__ . '/../config.php';
requireAdmin();

$db = getDb();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $title = trim($_POST['title'] ?? '');
        $desc  = trim($_POST['description'] ?? '');
        $link  = trim($_POST['link'] ?? '');
        if ($title !== '') {
            $stmt = $db->prepare('INSERT INTO announcements (title, description, link) VALUES (:t, :d, :l)');
            $stmt->execute([
                't' => $title,
                'd' => $desc !== '' ? $desc : null,
                'l' => $link !== '' ? $link : null,
            ]);
            setFlash('success', 'เพิ่มประกาศเรียบร้อยแล้ว');
        } else {
            setFlash('error', 'กรุณากรอกหัวข้อประกาศ');
        }
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id) {
            $stmt = $db->prepare('DELETE FROM announcements WHERE id = :id');
            $stmt->execute(['id' => $id]);
            setFlash('success', 'ลบประกาศเรียบร้อยแล้ว');
        }
    }
    redirect('/admin/announcements.php');
}

$announcements = $db->query('SELECT * FROM announcements ORDER BY created_at DESC')->fetchAll();

$pageTitle   = 'ประกาศ/ข่าว';
$activePage  = '';
$adminActive = 'announcements';

require __DIR__ . '/../includes/header.php';
require __DIR__ . '/includes/admin_nav.php';
?>

<div class="wrap admin-shell">
  <div class="card" style="padding:24px;">
    <div class="sec-title" style="font-family:'Kanit'; font-weight:600; font-size:1.05rem; margin-bottom:14px;">เพิ่มประกาศใหม่</div>
    <form method="post" action="<?= BASE_URL ?>/admin/announcements.php">
      <input type="hidden" name="action" value="add">
      <div class="field-row">
        <div class="field"><label for="ann-title">หัวข้อประกาศ</label><input type="text" id="ann-title" name="title" placeholder="เช่น ระเบียบการสอบ 2569" required></div>
        <div class="field"><label for="ann-link">ลิงก์เอกสาร (ถ้ามี)</label><input type="text" id="ann-link" name="link" placeholder="https://..."></div>
      </div>
      <div class="field"><label for="ann-desc">รายละเอียดสั้น ๆ</label><textarea id="ann-desc" name="description" rows="2"></textarea></div>
      <button type="submit" class="btn btn-teal">เพิ่มประกาศ</button>
    </form>

    <div style="margin-top:26px;">
      <?php if (empty($announcements)): ?>
        <p style="color:var(--ink-light); font-size:.85rem;">ยังไม่มีประกาศ</p>
      <?php else: foreach ($announcements as $a): ?>
        <div class="ann-list-item">
          <div>
            <div class="t"><?= e($a['title']) ?></div>
            <div class="d"><?= thaiDate($a['created_at']) ?><?= $a['link'] ? ' • มีลิงก์แนบ' : '' ?></div>
          </div>
          <form method="post" action="<?= BASE_URL ?>/admin/announcements.php" onsubmit="return confirm('ยืนยันการลบประกาศนี้หรือไม่?');">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" value="<?= (int)$a['id'] ?>">
            <button type="submit" class="btn btn-danger">ลบ</button>
          </form>
        </div>
      <?php endforeach; endif; ?>
    </div>
  </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
