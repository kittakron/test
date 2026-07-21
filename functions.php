<?php
/**
 * ฟังก์ชันช่วยเหลือที่ใช้ร่วมกันทั้งเว็บไซต์
 */

/** เขียน string ให้ปลอดภัยเมื่อแสดงผลใน HTML */
function e(?string $str): string
{
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

/** เปลี่ยนหน้าแล้วหยุดการทำงาน */
function redirect(string $path): void
{
    header('Location: ' . BASE_URL . $path);
    exit;
}

/** อ่านค่าตั้งค่าจากตาราง settings (มี cache ในรอบ request เดียวกัน) */
function getSetting(string $key, string $default = ''): string
{
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        $stmt = getDb()->query('SELECT setting_key, setting_value FROM settings');
        foreach ($stmt->fetchAll() as $row) {
            $cache[$row['setting_key']] = $row['setting_value'];
        }
    }
    return $cache[$key] ?? $default;
}

/** บันทึกค่าตั้งค่าลงตาราง settings */
function setSetting(string $key, string $value): void
{
    $stmt = getDb()->prepare(
        'INSERT INTO settings (setting_key, setting_value) VALUES (:k, :v)
         ON DUPLICATE KEY UPDATE setting_value = :v2'
    );
    $stmt->execute(['k' => $key, 'v' => $value, 'v2' => $value]);
}

/** สร้างเลขที่สมัครจาก id ของผู้สมัคร เช่น SM69-0001 */
function formatAppNo(int $id): string
{
    return getSetting('app_prefix', 'SM-') . str_pad((string)$id, 4, '0', STR_PAD_LEFT);
}

/** เก็บข้อความแจ้งเตือนไว้แสดงหลัง redirect (flash message) */
function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array
{
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/** ต้องล็อกอินเป็นนักเรียนก่อนจึงจะเข้าหน้านี้ได้ */
function requireStudent(): array
{
    if (empty($_SESSION['student_id'])) {
        redirect('/login.php');
    }
    $stmt = getDb()->prepare('SELECT * FROM applicants WHERE id = :id');
    $stmt->execute(['id' => $_SESSION['student_id']]);
    $applicant = $stmt->fetch();
    if (!$applicant) {
        session_unset();
        redirect('/login.php');
    }
    return $applicant;
}

/** ต้องล็อกอินเป็นแอดมินก่อนจึงจะเข้าหน้านี้ได้ */
function requireAdmin(): void
{
    if (empty($_SESSION['admin_id'])) {
        redirect('/admin/login.php');
    }
}

/** ดึงรายวิชา + คะแนนของผู้สมัครคนหนึ่ง */
function getApplicantSubjects(int $applicantId): array
{
    $stmt = getDb()->prepare('SELECT * FROM applicant_subjects WHERE applicant_id = :id ORDER BY subject');
    $stmt->execute(['id' => $applicantId]);
    return $stmt->fetchAll();
}

/** แปลงวันที่ ค.ศ. เป็นรูปแบบไทยแบบสั้น d/m/Y (พ.ศ.) */
function thaiDate(string $dateStr): string
{
    if (!$dateStr) return '-';
    $ts = strtotime($dateStr);
    if (!$ts) return $dateStr;
    $buddhistYear = (int)date('Y', $ts) + 543;
    return date('d/m/', $ts) . $buddhistYear;
}

/** badge HTML สำหรับสถานะชำระเงิน */
function paymentBadge(string $status): string
{
    if ($status === 'ชำระแล้ว') {
        return '<span class="badge-pill badge-paid">ชำระแล้ว</span>';
    }
    return '<span class="badge-pill badge-unpaid">ยังไม่ชำระ</span>';
}
