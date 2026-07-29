<?php
require_once __DIR__ . '/../config.php';
requireAdmin();

$db = getDb();

// ----- จัดการ action: เปลี่ยนสถานะชำระเงิน / ลบ -----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id     = (int)($_POST['id'] ?? 0);

    if ($action === 'toggle_payment' && $id) {
        $stmt = $db->prepare('SELECT payment_status FROM applicants WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        if ($row) {
            $new = $row['payment_status'] === 'ชำระแล้ว' ? 'ยังไม่ชำระ' : 'ชำระแล้ว';
            $upd = $db->prepare('UPDATE applicants SET payment_status = :s WHERE id = :id');
            $upd->execute(['s' => $new, 'id' => $id]);
            setFlash('success', 'อัปเดตสถานะการชำระเงินเรียบร้อยแล้ว');
        }
    } elseif ($action === 'delete' && $id) {
        $del = $db->prepare('DELETE FROM applicants WHERE id = :id');
        $del->execute(['id' => $id]);
        setFlash('success', 'ลบข้อมูลผู้สมัครเรียบร้อยแล้ว');
    }

    $qs = $_SERVER['QUERY_STRING'] ?? '';
    redirect('/admin/dashboard.php' . ($qs ? '?' . $qs : ''));
}

// ----- ตัวกรอง -----
$q       = trim($_GET['q'] ?? '');
$subjF   = trim($_GET['subject'] ?? '');
$payF    = trim($_GET['pay'] ?? '');

$sql = 'SELECT DISTINCT a.* FROM applicants a';
$joins = [];
$where = [];
$params = [];

if ($subjF !== '') {
    $joins[] = 'JOIN applicant_subjects sf ON sf.applicant_id = a.id AND sf.subject = :subjF';
    $params['subjF'] = $subjF;
}
if ($q !== '') {
    $where[] = '(a.first_name LIKE :q OR a.last_name LIKE :q OR a.id_card LIKE :q OR a.school LIKE :q)';
    $params['q'] = '%' . $q . '%';
}
if ($payF !== '') {
    $where[] = 'a.payment_status = :payF';
    $params['payF'] = $payF;
}

$sql .= $joins ? ' ' . implode(' ', $joins) : '';
$sql .= $where ? ' WHERE ' . implode(' AND ', $where) : '';
$sql .= ' ORDER BY a.submitted_at DESC';

$stmt = $db->prepare($sql);
$stmt->execute($params);
$applicants = $stmt->fetchAll();

// ----- สถิติ -----
$total = (int)$db->query('SELECT COUNT(*) c FROM applicants')->fetch()['c'];
$sci   = (int)$db->query("SELECT COUNT(*) c FROM applicant_subjects WHERE subject='วิทยาศาสตร์'")->fetch()['c'];
$math  = (int)$db->query("SELECT COUNT(*) c FROM applicant_subjects WHERE subject='คณิตศาสตร์'")->fetch()['c'];
$paid  = (int)$db->query("SELECT COUNT(*) c FROM applicants WHERE payment_status='ชำระแล้ว'")->fetch()['c'];

$pageTitle  = 'ผู้สมัครสอบ';
$activePage = '';
$adminActive = 'dashboard';

require __DIR__ . '/../includes/header.php';
require __DIR__ . '/includes/admin_nav.php';
?>

<div class="wrap admin-shell">
  <div class="stat-grid">
    <div class="card stat-card"><div class="lab">ผู้สมัครทั้งหมด</div><div class="val"><?= $total ?></div></div>
    <div class="card stat-card"><div class="lab">สมัครวิทยาศาสตร์</div><div class="val"><?= $sci ?></div></div>
    <div class="card stat-card"><div class="lab">สมัครคณิตศาสตร์</div><div class="val"><?= $math ?></div></div>
    <div class="card stat-card"><div class="lab">ชำระเงินแล้ว</div><div class="val"><?= $paid ?></div></div>
  </div>

  <form method="get" action="<?= BASE_URL ?>/admin/dashboard.php" class="admin-toolbar">
    <div class="left">
      <input type="text" name="q" value="<?= e($q) ?>" placeholder="ค้นหาชื่อ / เลขบัตร / โรงเรียน">
      <select name="subject" onchange="this.form.submit()">
        <option value="">ทุกวิชา</option>
        <option value="วิทยาศาสตร์" <?= $subjF==='วิทยาศาสตร์'?'selected':'' ?>>วิทยาศาสตร์</option>
        <option value="คณิตศาสตร์" <?= $subjF==='คณิตศาสตร์'?'selected':'' ?>>คณิตศาสตร์</option>
      </select>
      <select name="pay" onchange="this.form.submit()">
        <option value="">ทุกสถานะ</option>
        <option value="ชำระแล้ว" <?= $payF==='ชำระแล้ว'?'selected':'' ?>>ชำระแล้ว</option>
        <option value="ยังไม่ชำระ" <?= $payF==='ยังไม่ชำระ'?'selected':'' ?>>ยังไม่ชำระ</option>
      </select>
      <button type="submit" class="btn btn-outline">ค้นหา</button>
    </div>
    <a class="btn btn-teal" href="<?= BASE_URL ?>/admin/export_csv.php?<?= http_build_query(['q'=>$q,'subject'=>$subjF,'pay'=>$payF]) ?>">ดาวน์โหลด CSV</a>
  </form>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>เลขที่สมัคร</th><th>ชื่อ-นามสกุล</th><th>ระดับชั้น</th><th>โรงเรียน</th>
          <th>วิชาที่สมัคร</th><th>ค่าธรรมเนียม</th><th>สถานะชำระเงิน</th><th>ผู้ปกครอง/เบอร์โทร</th><th>สมัครเมื่อ</th><th></th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($applicants)): ?>
          <tr><td colspan="10"><div class="empty-state">ยังไม่มีผู้สมัครสอบที่ตรงกับเงื่อนไข</div></td></tr>
        <?php else: foreach ($applicants as $a):
          $subjRows = getApplicantSubjects((int)$a['id']);
        ?>
          <tr>
            <td class="mono"><?= e(formatAppNo((int)$a['id'])) ?></td>
            <td><?= e($a['prefix'] . $a['first_name'] . ' ' . $a['last_name']) ?></td>
            <td><?= e($a['grade']) ?></td>
            <td><?= e($a['school']) ?></td>
            <td><?= e(implode(', ', array_column($subjRows, 'subject'))) ?></td>
            <td class="mono"><?= (int)$a['fee'] ?> ฿</td>
            <td><?= paymentBadge($a['payment_status']) ?></td>
            <td><?= e($a['guardian_name']) ?><br><span style="color:var(--ink-light)"><?= e($a['guardian_phone']) ?></span></td>
            <td><?= thaiDate($a['submitted_at']) ?></td>
            <td>
              <form method="post" style="display:inline;" action="<?= BASE_URL ?>/admin/dashboard.php?<?= e($_SERVER['QUERY_STRING'] ?? '') ?>">
                <input type="hidden" name="action" value="toggle_payment">
                <input type="hidden" name="id" value="<?= (int)$a['id'] ?>">
                <button type="submit" class="btn btn-outline" style="padding:6px 10px; font-size:.78rem;"><?= $a['payment_status']==='ชำระแล้ว' ? 'ยกเลิกชำระ' : 'ยืนยันชำระ' ?></button>
              </form>
              <form method="post" style="display:inline;" action="<?= BASE_URL ?>/admin/dashboard.php?<?= e($_SERVER['QUERY_STRING'] ?? '') ?>" onsubmit="return confirm('ยืนยันการลบข้อมูลผู้สมัครนี้หรือไม่?');">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= (int)$a['id'] ?>">
                <button type="submit" class="btn btn-danger">ลบ</button>
              </form>
            </td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
