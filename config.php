<?php
/**
 * ไฟล์ตั้งค่าหลัก — แก้ไขค่าการเชื่อมต่อฐานข้อมูลให้ตรงกับเซิร์ฟเวอร์ของคุณ
 */

// ----- การเชื่อมต่อฐานข้อมูล -----
define('DB_HOST', '	sql306.infinityfree.com');
define('DB_NAME', 'if0_42448366_test');
define('DB_USER', '	if0_42448366');
define('DB_PASS', 'tampkittakhon05');
define('DB_CHARSET', 'utf8mb4');

// ----- ที่อยู่เว็บไซต์ -----
// ตัวอย่าง: ถ้าเว็บอยู่ที่ https://example.com/scimath ให้ใส่ '/scimath'
// ถ้าอยู่ที่ root ของโดเมนเลย ให้ใส่ '' (string ว่าง)
define('BASE_URL', '');

// ----- ค่าธรรมเนียมต่อวิชา (บาท) -----
define('SUBJECT_FEE', 150);

// ----- เขตเวลา -----
date_default_timezone_set('Asia/Bangkok');

// ----- เริ่ม session สำหรับทุกหน้า -----
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
