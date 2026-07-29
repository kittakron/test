-- =====================================================================
-- SciMath Test — ระบบรับสมัครสอบวัดความรู้วิทยาศาสตร์-คณิตศาสตร์
-- ฐานข้อมูล MySQL
--
-- วิธีใช้: นำเข้าไฟล์นี้ทั้งไฟล์ผ่าน phpMyAdmin หรือคำสั่ง
--   mysql -u root -p < database.sql
-- =====================================================================

-- หมายเหตุ: ไม่มีคำสั่ง CREATE DATABASE / USE ในไฟล์นี้
-- เนื่องจากโฮสติ้งแบบ shared/free ส่วนใหญ่ไม่อนุญาตให้สร้างฐานข้อมูลผ่าน SQL
-- กรุณาสร้างฐานข้อมูลผ่านหน้าควบคุมโฮสติ้งก่อน แล้วเลือกฐานข้อมูลนั้นใน phpMyAdmin
-- ก่อนทำการ Import ไฟล์นี้

-- ---------------------------------------------------------------------
-- ตารางผู้สมัครสอบ
-- ---------------------------------------------------------------------
CREATE TABLE applicants (
  id                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_card           CHAR(13)      NOT NULL UNIQUE,
  birth_date        DATE          NOT NULL,
  prefix            VARCHAR(20)   NOT NULL,
  first_name        VARCHAR(100)  NOT NULL,
  last_name         VARCHAR(100)  NOT NULL,
  grade             VARCHAR(50)   NOT NULL,
  school            VARCHAR(200)  NOT NULL,
  fee               INT UNSIGNED  NOT NULL DEFAULT 0,
  guardian_name     VARCHAR(200)  NOT NULL,
  guardian_phone    VARCHAR(30)   NOT NULL,
  email             VARCHAR(150)  NULL,
  address           VARCHAR(200)  NULL,
  payment_status    ENUM('ยังไม่ชำระ','ชำระแล้ว') NOT NULL DEFAULT 'ยังไม่ชำระ',
  submitted_at      DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- วิชาที่สมัครสอบ + คะแนน/ผลสอบ ต่อผู้สมัคร 1 คน สมัครได้หลายวิชา
-- ---------------------------------------------------------------------
CREATE TABLE applicant_subjects (
  id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  applicant_id    INT UNSIGNED NOT NULL,
  subject         VARCHAR(50)  NOT NULL,
  fee             INT UNSIGNED NOT NULL DEFAULT 150,
  score           DECIMAL(5,2) NULL,
  passed          TINYINT(1)   NULL,
  FOREIGN KEY (applicant_id) REFERENCES applicants(id) ON DELETE CASCADE,
  UNIQUE KEY uniq_applicant_subject (applicant_id, subject)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- ประกาศ / ข่าวประชาสัมพันธ์
-- ---------------------------------------------------------------------
CREATE TABLE announcements (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title       VARCHAR(255) NOT NULL,
  description TEXT NULL,
  link        VARCHAR(255) NULL,
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- ผู้ดูแลระบบ
-- ---------------------------------------------------------------------
CREATE TABLE admin_users (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username      VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ผู้ใช้เริ่มต้น: username = admin, password = admin2569
-- **กรุณาเปลี่ยนรหัสผ่านทันทีหลังติดตั้งใช้งานจริง** (แก้ไขได้ในหน้า admin/settings.php หรือ UPDATE ตารางนี้โดยตรง)
INSERT INTO admin_users (username, password_hash) VALUES
  ('admin', '$2y$10$ZXkQvO1BN/HQZFQtWsQETudhGptiZ8lJBJtNxl3aiSADh.UDTuFr2');

-- ---------------------------------------------------------------------
-- ตั้งค่าระบบ (key-value)
-- ---------------------------------------------------------------------
CREATE TABLE settings (
  setting_key   VARCHAR(50) PRIMARY KEY,
  setting_value TEXT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO settings (setting_key, setting_value) VALUES
  ('org_name',              'ศูนย์พัฒนาอัจฉริยภาพวิทยาศาสตร์-คณิตศาสตร์'),
  ('site_name',             'SciMath Test'),
  ('app_prefix',            'SM69-'),
  ('reg_open',              '1'),
  ('reg_closed_message',    'ระบบจะเปิดรับสมัครรอบถัดไปเร็ว ๆ นี้ กรุณาติดตามประกาศ'),
  ('reg_period_display',    'สมัครได้ถึงวันที่ 31 สิงหาคม 2569'),
  ('results_published',     '0'),
  ('results_message',       'ผลสอบจะประกาศให้ทราบเร็ว ๆ นี้ กรุณากลับมาตรวจสอบอีกครั้ง'),
  ('exam_date_iso',         '2026-09-20T09:00:00+07:00'),
  ('exam_date_display',     'วันอาทิตย์ที่ 20 กันยายน 2569'),
  ('exam_time_display',     '09.00 – 12.00 น.'),
  ('exam_venue_display',    'จะประกาศห้องสอบภายหลังผ่านเมนู "เข้าสู่ระบบ"'),
  ('contact_phone',         '053-XXX-XXX ต่อ 000'),
  ('contact_email',         'scimathtest@example.ac.th'),
  ('contact_address',       'ศูนย์พัฒนาอัจฉริยภาพวิทยาศาสตร์-คณิตศาสตร์ (แก้ไขที่อยู่ได้ในหน้า admin/settings.php)'),
  ('bank_info',             'ธนาคารออมสิน เลขที่บัญชี 020-XXX-XXXX ชื่อบัญชี โครงการ SciMath Test');
