<?php
require_once __DIR__ . '/../config.php';
requireAdmin();

$db = getDb();

$q     = trim($_GET['q'] ?? '');
$subjF = trim($_GET['subject'] ?? '');
$payF  = trim($_GET['pay'] ?? '');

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

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="scimath_applicants.csv"');

$out = fopen('php://output', 'w');
fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM สำหรับ Excel

fputcsv($out, ['เลขที่สมัคร','คำนำหน้า','ชื่อ','นามสกุล','เลขบัตรประชาชน','วันเกิด','ระดับชั้น','โรงเรียน','วิชาที่สมัคร','ค่าธรรมเนียม','สถานะชำระเงิน','ผู้ปกครอง','เบอร์โทร','อีเมล','จังหวัด','วันที่สมัคร']);

foreach ($applicants as $a) {
    $subjRows = getApplicantSubjects((int)$a['id']);
    fputcsv($out, [
        formatAppNo((int)$a['id']),
        $a['prefix'], $a['first_name'], $a['last_name'],
        $a['id_card'], $a['birth_date'], $a['grade'], $a['school'],
        implode('/', array_column($subjRows, 'subject')),
        $a['fee'], $a['payment_status'],
        $a['guardian_name'], $a['guardian_phone'], $a['email'], $a['address'],
        $a['submitted_at'],
    ]);
}

fclose($out);
exit;
