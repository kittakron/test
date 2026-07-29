<?php
require_once __DIR__ . '/config.php';

$pageTitle  = 'หน้าแรก';
$activePage = 'home';

$announcements = getDb()->query('SELECT * FROM announcements ORDER BY created_at DESC LIMIT 6')->fetchAll();

$faqs = [
    ['q' => 'สมัครสอบได้ถึงเมื่อไหร่?', 'a' => 'เปิดรับสมัครตั้งแต่วันที่ 1 – 31 สิงหาคม 2569 ระบบจะปิดรับสมัครอัตโนมัติหลังเที่ยงคืนของวันสุดท้าย'],
    ['q' => 'สมัครได้กี่วิชา?', 'a' => 'สมัครได้ทั้งวิทยาศาสตร์และคณิตศาสตร์ในใบสมัครเดียวกัน ค่าธรรมเนียมวิชาละ 150 บาท'],
    ['q' => 'ถ้ากรอกข้อมูลผิด แก้ไขได้หรือไม่?', 'a' => 'กรุณาติดต่อเจ้าหน้าที่ผ่านเมนู "ติดต่อ" พร้อมแจ้งเลขที่สมัคร เพื่อให้เจ้าหน้าที่แก้ไขข้อมูลให้'],
    ['q' => 'ลืมเลขที่สมัครหรือไม่แน่ใจว่าชำระเงินแล้วหรือยัง ทำอย่างไร?', 'a' => 'ไปที่เมนู "เข้าสู่ระบบ" หรือ "ตรวจสอบสถานะ" แล้วกรอกเลขประจำตัวประชาชนและวันเดือนปีเกิดของนักเรียนที่ใช้ตอนสมัคร'],
];

require __DIR__ . '/includes/header.php';
?>

<div class="hero">
  <div class="wrap hero-grid">
    <div>
      <div class="eyebrow">เปิดรับสมัคร ปีการศึกษา 2569</div>
      <h1>ค้นพบนักวิทย์-นักคิดตัวน้อย<br>ใน<span class="accent"><?= e(getSetting('site_name')) ?></span></h1>
      <p class="lede">การทดสอบวัดความรู้วิทยาศาสตร์และคณิตศาสตร์ สำหรับนักเรียนระดับประถมศึกษาปีที่ 4–6 เปิดโอกาสให้เด็ก ๆ ได้วัดระดับความสามารถ พร้อมใบประกาศนียบัตรสำหรับผู้เข้าสอบทุกคน</p>
      <div class="hero-cta">
        <a class="btn btn-primary" href="<?= BASE_URL ?>/register.php">สมัครสอบตอนนี้</a>
        <a class="btn btn-outline" href="<?= BASE_URL ?>/manual.php">ดูขั้นตอนการสมัคร</a>
      </div>
      <div class="countdown" id="countdown"></div>
    </div>
    <div class="orbit-wrap">
      <svg viewBox="0 0 320 320">
        <circle cx="160" cy="160" r="10" fill="#F5A623"/>
        <g stroke="#1F9C87" stroke-width="1.6" fill="none" opacity="0.55"><ellipse cx="160" cy="160" rx="130" ry="54"/></g>
        <g stroke="#E85C4A" stroke-width="1.6" fill="none" opacity="0.55" transform="rotate(60 160 160)"><ellipse cx="160" cy="160" rx="130" ry="54"/></g>
        <g stroke="#16213E" stroke-width="1.6" fill="none" opacity="0.45" transform="rotate(120 160 160)"><ellipse cx="160" cy="160" rx="130" ry="54"/></g>
        <g><circle r="6" fill="#1F9C87">
          <animateTransform attributeName="transform" type="rotate" from="0 160 160" to="360 160 160" dur="9s" repeatCount="indefinite"/>
          <animateMotion dur="9s" repeatCount="indefinite" path="M30,160 A130,54 0 1,1 290,160 A130,54 0 1,1 30,160"/>
        </circle></g>
        <g transform="rotate(60 160 160)"><circle r="6" fill="#E85C4A">
          <animateMotion dur="7s" repeatCount="indefinite" path="M30,160 A130,54 0 1,1 290,160 A130,54 0 1,1 30,160"/>
        </circle></g>
        <g transform="rotate(120 160 160)"><circle r="6" fill="#16213E">
          <animateMotion dur="12s" repeatCount="indefinite" path="M30,160 A130,54 0 1,1 290,160 A130,54 0 1,1 30,160"/>
        </circle></g>
        <text x="160" y="290" text-anchor="middle" font-family="JetBrains Mono" font-size="12" fill="#5B6B8C">วิทย์ + คณิต = <?= e(getSetting('site_name')) ?></text>
      </svg>
    </div>
  </div>
</div>

<?php if ($announcements): ?>
<section class="block">
  <div class="wrap">
    <div class="section-head">
      <div class="kicker">ข่าวสาร</div>
      <h2>ประกาศ / ข่าวประชาสัมพันธ์</h2>
    </div>
    <div class="announce-grid">
      <?php foreach ($announcements as $a): ?>
        <div class="card announce-card">
          <div class="a-icon">📢</div>
          <div>
            <h4><?= e($a['title']) ?></h4>
            <div class="a-date"><?= thaiDate($a['created_at']) ?></div>
            <?php if ($a['description']): ?><p><?= e($a['description']) ?></p><?php endif; ?>
            <?php if ($a['link']): ?><a class="a-link" href="<?= e($a['link']) ?>" target="_blank" rel="noopener">คลิกดูรายละเอียด →</a><?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="block">
  <div class="wrap">
    <div class="section-head">
      <div class="kicker">วิชาที่เปิดสอบ</div>
      <h2>เลือกสอบได้ทั้งสองวิชา หรือวิชาใดวิชาหนึ่ง</h2>
      <p>ข้อสอบออกแบบให้เหมาะกับระดับชั้นประถมศึกษาปีที่ 4–6 เน้นการคิดวิเคราะห์และการประยุกต์ใช้ความรู้ ไม่ใช่การท่องจำ</p>
    </div>
    <div class="subject-grid">
      <div class="card subject-card">
        <svg class="icon" viewBox="0 0 44 44" fill="none"><circle cx="22" cy="22" r="21" fill="#1F9C87" opacity=".12"/><path d="M17 10h10M19 10v7l-6 12a3 3 0 0 0 2.7 4.3h12.6A3 3 0 0 0 31 29l-6-12v-7" stroke="#1F9C87" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        <h3>วิทยาศาสตร์</h3>
        <p>ครอบคลุมสิ่งมีชีวิต วัสดุและสาร แรงและพลังงาน โลกและอวกาศ ตามมาตรฐานหลักสูตรระดับประถมศึกษา</p>
        <div class="fee"><?= (int)SUBJECT_FEE ?> <span>บาท</span></div>
      </div>
      <div class="card subject-card">
        <svg class="icon" viewBox="0 0 44 44" fill="none"><circle cx="22" cy="22" r="21" fill="#E85C4A" opacity=".12"/><path d="M13 13h18M13 31h18M17 13l10 18M27 13 17 31" stroke="#E85C4A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        <h3>คณิตศาสตร์</h3>
        <p>ครอบคลุมจำนวนและการดำเนินการ เรขาคณิต การวัด สถิติเบื้องต้น และการแก้โจทย์ปัญหา</p>
        <div class="fee"><?= (int)SUBJECT_FEE ?> <span>บาท</span></div>
      </div>
    </div>
  </div>
</section>

<section class="block" style="background:var(--paper-dim);">
  <div class="wrap">
    <div class="section-head">
      <div class="kicker">กำหนดการ</div>
      <h2>ไทม์ไลน์การรับสมัครสอบ</h2>
    </div>
    <div class="timeline">
      <div class="tl-item" data-n="1"><div class="date"><?= e(getSetting('reg_period_display')) ?></div><h4>เปิดรับสมัครออนไลน์</h4><p>กรอกใบสมัครและชำระค่าธรรมเนียมผ่านระบบ</p></div>
      <div class="tl-item" data-n="2"><div class="date">10 กันยายน 2569</div><h4>ประกาศรายชื่อผู้มีสิทธิ์สอบ</h4><p>ตรวจสอบสิทธิ์และห้องสอบผ่านเมนู "เข้าสู่ระบบ"</p></div>
      <div class="tl-item" data-n="3"><div class="date"><?= e(getSetting('exam_date_display')) ?></div><h4>วันสอบ</h4><p>เวลา <?= e(getSetting('exam_time_display')) ?> ณ สนามสอบที่กำหนด</p></div>
      <div class="tl-item" data-n="4"><div class="date">15 ตุลาคม 2569</div><h4>ประกาศผลสอบ</h4><p>ประกาศผลผ่านเมนู "ประกาศผลสอบ"</p></div>
    </div>
  </div>
</section>

<section class="block">
  <div class="wrap">
    <div class="section-head">
      <div class="kicker">ขั้นตอนการสมัคร</div>
      <h2>สมัครสอบให้เสร็จใน 4 ขั้นตอน</h2>
    </div>
    <div class="steps-grid">
      <div class="card step-card"><div class="step-n">STEP 01</div><h4>กรอกใบสมัคร</h4><p>กรอกข้อมูลนักเรียนและเลือกวิชาที่ต้องการสอบ</p></div>
      <div class="card step-card"><div class="step-n">STEP 02</div><h4>รับเลขที่สมัคร</h4><p>ระบบออกเลขที่สมัครและใบแจ้งชำระเงินให้ทันที</p></div>
      <div class="card step-card"><div class="step-n">STEP 03</div><h4>ชำระค่าธรรมเนียม</h4><p>โอนเงินตามช่องทางที่แจ้ง แล้วรอเจ้าหน้าที่ตรวจสอบ</p></div>
      <div class="card step-card"><div class="step-n">STEP 04</div><h4>ตรวจสอบสิทธิ์สอบ</h4><p>เข้าเมนู "เข้าสู่ระบบ" ด้วยเลขบัตรและวันเกิด</p></div>
    </div>
  </div>
</section>

<section class="block" style="background:var(--paper-dim);">
  <div class="wrap">
    <div class="section-head">
      <div class="kicker">คำถามที่พบบ่อย</div>
      <h2>ข้อสงสัยที่ผู้ปกครองมักถาม</h2>
    </div>
    <?php foreach ($faqs as $i => $f): ?>
      <div class="faq-item">
        <div class="faq-q"><span><?= e($f['q']) ?></span><span class="faq-plus">+</span></div>
        <div class="faq-a"><?= e($f['a']) ?></div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
<script>initCountdown(<?= json_encode(getSetting('exam_date_iso')) ?>);</script>
