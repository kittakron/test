<?php
require_once __DIR__ . '/../config.php';
requireAdmin();

$db = getDb();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $applicantId = (int)($_POST['applicant_id'] ?? 0);
    $scores      = $_POST['score'] ?? [];   // ['วิทยาศาสตร์' => '85', ...]
    $passed      = $_POST['passed'] ?? [];  // ['วิทยาศาสตร์' => '1', ...]

    if ($applicantId) {
        $upd = $db->prepare(
            'UPDATE applicant_subjects SET score = :score, passed = :passed
             WHERE applicant_id = :aid AND subject = :subject'
        );
        foreach ($scores as $subject => $scoreVal) {
            $scoreVal = ($scoreVal === '' ? null : (float)$scoreVal);
            $passedVal = !empty($passed[$subject]) ? 1 : 0;
            $upd->execute([
                'score'   => $scoreVal,
                'passed'  => $passedVal,
                'aid'     => $applicantId,
                'subject' => $subject,
            ]);
        }
        setFlash('success', 'บันทึกผลสอบเรียบร้อยแล้ว');
    }
    redirect('/admin/results.php');
}

$applicants = $db->query('SELECT * FROM applicants ORDER BY submitted_at DESC')->fetchAll();

$pageTitle   = 'จัดการผลสอบ';
$activePage  = '';
$adminActive = 'results';

require __DIR__ . '/../includes/header.php';
require __DIR__ . '/includes/admin_nav.php';
?>

<div class="wrap admin-shell">
  <div class="card" style="padding:24px; margin-bottom:24px;">
    <div class="sec-title" style="font-family:'Kanit'; font-weight:600; font-size:1.05rem; margin-bottom:14px;">กรอกคะแนนและผลสอบรายบุคคล</div>
    <p style="color:var(--ink-light); font-size:.88rem; margin-bottom:18px;">กรอกคะแนน (0–100) และเลือกผ่าน/ไม่ผ่านของแต่ละวิชา แล้วกดบันทึกในแถวของนักเรียนคนนั้น การเปิดให้ผู้ปกครองเห็นผลสอบ ตั้งค่าได้ที่หน้า "ตั้งค่าระบบ"</p>

    <div class="table-wrap">
      <table>
        <thead>
          <tr><th>เลขที่สมัคร</th><th>ชื่อ-นามสกุล</th><th>วิทยาศาสตร์</th><th>คณิตศาสตร์</th><th></th></tr>
        </thead>
        <tbody>
          <?php if (empty($applicants)): ?>
            <tr><td colspan="5"><div class="empty-state">ยังไม่มีผู้สมัครสอบ</div></td></tr>
          <?php else: foreach ($applicants as $a):
            $subjRows = getApplicantSubjects((int)$a['id']);
            $bySubj = [];
            foreach ($subjRows as $sr) { $bySubj[$sr['subject']] = $sr; }
            $fid = 'resultForm' . (int)$a['id'];
          ?>
            <tr>
              <td class="mono"><?= e(formatAppNo((int)$a['id'])) ?></td>
              <td><?= e($a['prefix'] . $a['first_name'] . ' ' . $a['last_name']) ?></td>
              <?php foreach (['วิทยาศาสตร์','คณิตศาสตร์'] as $subj): ?>
                <td>
                  <?php if (isset($bySubj[$subj])): $cur = $bySubj[$subj]; ?>
                    <input form="<?= $fid ?>" type="number" min="0" max="100" step="0.5" name="score[<?= e($subj) ?>]" value="<?= $cur['score']===null?'':e((string)$cur['score']) ?>" style="width:70px; display:inline-block; padding:6px 8px;">
                    <select form="<?= $fid ?>" name="passed[<?= e($subj) ?>]" style="width:100px; display:inline-block; padding:6px 6px;">
                      <option value="1" <?= $cur['passed']?'selected':'' ?>>ผ่าน</option>
                      <option value="0" <?= !$cur['passed']?'selected':'' ?>>ไม่ผ่าน</option>
                    </select>
                  <?php else: ?>
                    <span style="color:var(--ink-light);">—</span>
                  <?php endif; ?>
                </td>
              <?php endforeach; ?>
              <td>
                <form id="<?= $fid ?>" method="post" action="<?= BASE_URL ?>/admin/results.php" style="display:inline;">
                  <input type="hidden" name="applicant_id" value="<?= (int)$a['id'] ?>">
                </form>
                <button form="<?= $fid ?>" type="submit" class="btn btn-outline" style="padding:6px 12px; font-size:.78rem;">บันทึก</button>
              </td>
            </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
