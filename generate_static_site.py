#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
สร้างเว็บไซต์เวอร์ชัน static (HTML ล้วน) จากต้นฉบับ PHP+MySQL
เพื่อให้ deploy บน GitHub Pages ได้ (GitHub Pages รองรับเฉพาะไฟล์ static)

หมายเหตุ: หน้าที่ต้องพึ่งฐานข้อมูลจริง (สมัครสอบออนไลน์, เข้าสู่ระบบ, ตรวจสอบสถานะ,
ประกาศผลสอบแบบรายบุคคล, หลังบ้านผู้ดูแลระบบ) จะถูกแทนที่ด้วยหน้าแจ้งเตือนอธิบายว่า
ฟีเจอร์นี้ต้องใช้ระบบฝั่งเซิร์ฟเวอร์ (ดูรายละเอียดใน README)
"""
import os

import shutil
OUT = os.path.join(os.path.dirname(os.path.abspath(__file__)), "dist")

# ---- ค่าคงที่ (เดิมมาจากตาราง settings ใน database.sql) ----
S = {
    "org_name": "ศูนย์พัฒนาอัจฉริยภาพวิทยาศาสตร์-คณิตศาสตร์",
    "site_name": "SciMath Test",
    "reg_open": True,
    "reg_closed_message": "ระบบจะเปิดรับสมัครรอบถัดไปเร็ว ๆ นี้ กรุณาติดตามประกาศ",
    "reg_period_display": "สมัครได้ถึงวันที่ 31 สิงหาคม 2569",
    "exam_date_iso": "2026-09-20T09:00:00+07:00",
    "exam_date_display": "วันอาทิตย์ที่ 20 กันยายน 2569",
    "exam_time_display": "09.00 – 12.00 น.",
    "contact_phone": "053-XXX-XXX ต่อ 000",
    "contact_email": "scimathtest@example.ac.th",
    "contact_address": "ศูนย์พัฒนาอัจฉริยภาพวิทยาศาสตร์-คณิตศาสตร์ (แก้ไขข้อมูลได้ในไฟล์ contact.html)",
    "bank_info": "ธนาคารออมสิน เลขที่บัญชี 020-XXX-XXXX ชื่อบัญชี โครงการ SciMath Test",
}
SUBJECT_FEE = 150

NAV_ITEMS = [
    ("home", "index.html", "หน้าแรก"),
    ("login", "login.html", "เข้าสู่ระบบ"),
    ("register", "register.html", "สมัครสอบ"),
    ("checkstatus", "check-status.html", "ตรวจสอบสถานะ"),
    ("results", "results.html", "ประกาศผลสอบ"),
    ("manual", "manual.html", "คู่มือการใช้งาน"),
    ("contact", "contact.html", "ติดต่อ"),
]


def nav_html(active):
    links = []
    for key, href, label in NAV_ITEMS:
        cls = "tab-btn active" if key == active else "tab-btn"
        links.append(f'<a class="{cls}" href="{href}">{label}</a>')
    return "\n      ".join(links)


def page(title, active, body, extra_script=""):
    reg_open = S["reg_open"]
    status_class = "open" if reg_open else "closed"
    status_text = "เปิดรับสมัครสอบ" if reg_open else "ปิดรับสมัครสอบ"
    status_msg = S["reg_period_display"] if reg_open else S["reg_closed_message"]
    return f"""<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{title} — {S['site_name']}</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Kanit:wght@400;500;600;700&family=Sarabun:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="site">
  <div class="nav-bar">
    <a class="brand" href="index.html">
      <svg class="brand-mark" viewBox="0 0 48 48" fill="none">
        <circle cx="24" cy="24" r="23" fill="none" stroke="#F5A623" stroke-width="0.8" stroke-dasharray="1.4 3"/>
        <circle cx="24" cy="24" r="20" fill="#16213E"/>
        <circle cx="24" cy="24" r="3.6" fill="#F5A623"/>
        <ellipse cx="24" cy="24" rx="16.5" ry="7.2" stroke="#1F9C87" stroke-width="1.5" fill="none"/>
        <ellipse cx="24" cy="24" rx="16.5" ry="7.2" stroke="#F5A623" stroke-width="1.5" fill="none" transform="rotate(60 24 24)"/>
        <ellipse cx="24" cy="24" rx="16.5" ry="7.2" stroke="#E85C4A" stroke-width="1.5" fill="none" transform="rotate(120 24 24)"/>
      </svg>
      <span class="brand-text">
        <span class="name">{S['org_name']}</span>
        <span class="sub">{S['site_name']} — ระบบรับสมัครสอบวัดความรู้ ระดับประถมศึกษา</span>
      </span>
    </a>
    <button class="hamburger" onclick="document.getElementById('navTabs').classList.toggle('open')" aria-label="เปิดเมนู">
      <span></span><span></span><span></span>
    </button>
    <nav class="tabs" id="navTabs">
      {nav_html(active)}
    </nav>
  </div>
</header>

<div class="status-banner {status_class}">
  <span class="dot"></span>{status_text}
  <span class="msg">{status_msg}</span>
</div>

<main>
{body}
</main>

<footer class="site">
  <div class="wrap">
    <div>
      <h5>{S['site_name']}</h5>
      <p>การทดสอบวัดความรู้วิทยาศาสตร์-คณิตศาสตร์ ระดับประถมศึกษา จัดขึ้นเพื่อเปิดโอกาสให้นักเรียนได้ประเมินความสามารถของตนเอง และเตรียมความพร้อมสู่การศึกษาต่อในระดับมัธยมศึกษา</p>
    </div>
    <div>
      <h5>เมนูลัด</h5>
      <ul>
        <li><a href="register.html">สมัครสอบ</a></li>
        <li><a href="check-status.html">ตรวจสอบสถานะ</a></li>
        <li><a href="results.html">ประกาศผลสอบ</a></li>
        <li><a href="manual.html">คู่มือการใช้งาน</a></li>
      </ul>
    </div>
    <div>
      <h5>ติดต่อ</h5>
      <ul>
        <li>โทร. {S['contact_phone']}</li>
        <li>{S['contact_email']}</li>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">© 2569 {S['org_name']} — เว็บไซต์เวอร์ชัน static สำหรับ GitHub Pages</div>
</footer>

<script src="assets/js/main.js"></script>
{extra_script}
</body>
</html>
"""


def notice_block(kicker, heading, message):
    return f"""
<section class="block">
  <div class="wrap" style="max-width:760px;">
    <div class="section-head">
      <div class="kicker">{kicker}</div>
      <h2>{heading}</h2>
    </div>
    <div class="card" style="padding:24px 28px;">
      <p>{message}</p>
      <p>ฟีเจอร์นี้ในต้นฉบับทำงานร่วมกับฐานข้อมูล MySQL ผ่าน PHP ซึ่ง GitHub Pages ไม่รองรับ
      (โฮสต์ไฟล์ static เท่านั้น) หากต้องการให้ฟีเจอร์นี้ใช้งานได้จริง กรุณานำโค้ดต้นฉบับ (โฟลเดอร์ scimath-php)
      ไปติดตั้งบนโฮสต์ที่รองรับ PHP + MySQL เช่น InfinityFree, Render, Railway หรือ VPS ของคุณเอง —
      ดูวิธีตั้งค่าฐานข้อมูลได้ในไฟล์ <code>database.sql</code> และ <code>README.md</code></p>
      <div class="hero-cta" style="margin-top:20px;">
        <a class="btn btn-primary" href="contact.html">ติดต่อเจ้าหน้าที่</a>
        <a class="btn btn-outline" href="manual.html">ดูคู่มือการใช้งาน</a>
      </div>
    </div>
  </div>
</section>
"""


os.makedirs(OUT, exist_ok=True)
src_assets = os.path.join(os.path.dirname(os.path.abspath(__file__)), "scimath-php", "assets")
dst_assets = os.path.join(OUT, "assets")
if os.path.isdir(dst_assets):
    shutil.rmtree(dst_assets)
shutil.copytree(src_assets, dst_assets)

# ---------------- index.html ----------------
faqs = [
    ("สมัครสอบได้ถึงเมื่อไหร่?",
     "เปิดรับสมัครตั้งแต่วันที่ 1 – 31 สิงหาคม 2569 ระบบจะปิดรับสมัครอัตโนมัติหลังเที่ยงคืนของวันสุดท้าย"),
    ("สมัครได้กี่วิชา?",
     f"สมัครได้ทั้งวิทยาศาสตร์และคณิตศาสตร์ในใบสมัครเดียวกัน ค่าธรรมเนียมวิชาละ {SUBJECT_FEE} บาท"),
    ("ถ้ากรอกข้อมูลผิด แก้ไขได้หรือไม่?",
     'กรุณาติดต่อเจ้าหน้าที่ผ่านเมนู "ติดต่อ" พร้อมแจ้งเลขที่สมัคร เพื่อให้เจ้าหน้าที่แก้ไขข้อมูลให้'),
    ("ลืมเลขที่สมัครหรือไม่แน่ใจว่าชำระเงินแล้วหรือยัง ทำอย่างไร?",
     'ไปที่เมนู "เข้าสู่ระบบ" หรือ "ตรวจสอบสถานะ" แล้วกรอกเลขประจำตัวประชาชนและวันเดือนปีเกิดของนักเรียนที่ใช้ตอนสมัคร'),
]
faq_html = "\n".join(f"""
      <div class="faq-item">
        <div class="faq-q"><span>{q}</span><span class="faq-plus">+</span></div>
        <div class="faq-a">{a}</div>
      </div>""" for q, a in faqs)

announcements = [
    ("เปิดรับสมัครสอบ ปีการศึกษา 2569", "เปิดรับสมัครตั้งแต่วันนี้ – 31 สิงหาคม 2569 ผ่านเมนู \"สมัครสอบ\""),
    ("เตรียมความพร้อมก่อนสอบ", "ดาวน์โหลดแนวข้อสอบตัวอย่างและอ่านคู่มือการใช้งานได้ที่เมนู \"คู่มือการใช้งาน\""),
]
announce_html = "\n".join(f"""
        <div class="card announce-card">
          <div class="a-icon">📢</div>
          <div>
            <h4>{t}</h4>
            <div class="a-date">{S['reg_period_display']}</div>
            <p>{d}</p>
          </div>
        </div>""" for t, d in announcements)

index_body = f"""
<div class="hero">
  <div class="wrap hero-grid">
    <div>
      <div class="eyebrow">เปิดรับสมัคร ปีการศึกษา 2569</div>
      <h1>ค้นพบนักวิทย์-นักคิดตัวน้อย<br>ใน<span class="accent">{S['site_name']}</span></h1>
      <p class="lede">การทดสอบวัดความรู้วิทยาศาสตร์และคณิตศาสตร์ สำหรับนักเรียนระดับประถมศึกษาปีที่ 4–6 เปิดโอกาสให้เด็ก ๆ ได้วัดระดับความสามารถ พร้อมใบประกาศนียบัตรสำหรับผู้เข้าสอบทุกคน</p>
      <div class="hero-cta">
        <a class="btn btn-primary" href="register.html">สมัครสอบตอนนี้</a>
        <a class="btn btn-outline" href="manual.html">ดูขั้นตอนการสมัคร</a>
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
        <text x="160" y="290" text-anchor="middle" font-family="JetBrains Mono" font-size="12" fill="#5B6B8C">วิทย์ + คณิต = {S['site_name']}</text>
      </svg>
    </div>
  </div>
</div>

<section class="block">
  <div class="wrap">
    <div class="section-head">
      <div class="kicker">ข่าวสาร</div>
      <h2>ประกาศ / ข่าวประชาสัมพันธ์</h2>
    </div>
    <div class="announce-grid">{announce_html}
    </div>
  </div>
</section>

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
        <div class="fee">{SUBJECT_FEE} <span>บาท</span></div>
      </div>
      <div class="card subject-card">
        <svg class="icon" viewBox="0 0 44 44" fill="none"><circle cx="22" cy="22" r="21" fill="#E85C4A" opacity=".12"/><path d="M13 13h18M13 31h18M17 13l10 18M27 13 17 31" stroke="#E85C4A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        <h3>คณิตศาสตร์</h3>
        <p>ครอบคลุมจำนวนและการดำเนินการ เรขาคณิต การวัด สถิติเบื้องต้น และการแก้โจทย์ปัญหา</p>
        <div class="fee">{SUBJECT_FEE} <span>บาท</span></div>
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
      <div class="tl-item" data-n="1"><div class="date">{S['reg_period_display']}</div><h4>เปิดรับสมัครออนไลน์</h4><p>กรอกใบสมัครและชำระค่าธรรมเนียมผ่านระบบ</p></div>
      <div class="tl-item" data-n="2"><div class="date">10 กันยายน 2569</div><h4>ประกาศรายชื่อผู้มีสิทธิ์สอบ</h4><p>ตรวจสอบสิทธิ์และห้องสอบผ่านเมนู "เข้าสู่ระบบ"</p></div>
      <div class="tl-item" data-n="3"><div class="date">{S['exam_date_display']}</div><h4>วันสอบ</h4><p>เวลา {S['exam_time_display']} ณ สนามสอบที่กำหนด</p></div>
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
    </div>{faq_html}
  </div>
</section>
"""
extra = f'<script>initCountdown("{S["exam_date_iso"]}");</script>'
with open(f"{OUT}/index.html", "w", encoding="utf-8") as f:
    f.write(page("หน้าแรก", "home", index_body, extra))

# ---------------- manual.html ----------------
manual_items = [
    ("01", "การสมัครสอบ",
     'ไปที่เมนู "สมัครสอบ" กรอกข้อมูลนักเรียนและผู้ปกครองให้ครบถ้วน เลือกวิชาที่ต้องการสอบได้มากกว่า 1 วิชา แล้วกดยืนยันการสมัคร ระบบจะออกเลขที่สมัครให้ทันที กรุณาจดหรือบันทึกภาพหน้าจอเก็บไว้'),
    ("02", "การชำระค่าธรรมเนียม",
     'โอนเงินตามยอดที่ระบบแจ้งไปยังบัญชีที่ระบุในหน้า "ติดต่อ" จากนั้นแจ้งเจ้าหน้าที่พร้อมแนบหลักฐาน เจ้าหน้าที่จะอัปเดตสถานะการชำระเงินในระบบภายใน 1–2 วันทำการ'),
    ("03", "การเข้าสู่ระบบและพิมพ์บัตรประจำตัวผู้เข้าสอบ",
     'ไปที่เมนู "เข้าสู่ระบบ" กรอกเลขประจำตัวประชาชนและวันเดือนปีเกิดของนักเรียน ระบบจะแสดงสถานะการชำระเงิน วิชาที่สมัคร และเมื่อชำระเงินแล้วสามารถพิมพ์บัตรประจำตัวผู้เข้าสอบได้ทันที'),
    ("04", "การตรวจสอบผลสอบ",
     'หลังวันประกาศผล ไปที่เมนู "ประกาศผลสอบ" หรือเข้าสู่ระบบเพื่อดูคะแนนและผลสอบของนักเรียนแยกตามวิชา'),
    ("05", "วันเข้าสอบ",
     'นำบัตรประจำตัวผู้เข้าสอบหรือบัตรประชาชน มาแสดงตัวก่อนเข้าห้องสอบอย่างน้อย 30 นาที ตามวันเวลาที่ประกาศ'),
]
manual_html = "\n".join(f"""
      <div class="manual-item">
        <h4><span class="n">{n}</span> {t}</h4>
        <p>{d}</p>
      </div>""" for n, t, d in manual_items)
manual_body = f"""
<section class="block">
  <div class="wrap" style="max-width:760px;">
    <div class="section-head">
      <div class="kicker">คู่มือการใช้งาน</div>
      <h2>วิธีใช้งานระบบรับสมัครสอบ</h2>
    </div>
    <div class="card" style="padding:8px 28px;">{manual_html}
    </div>
  </div>
</section>
"""
with open(f"{OUT}/manual.html", "w", encoding="utf-8") as f:
    f.write(page("คู่มือการใช้งาน", "manual", manual_body))

# ---------------- contact.html ----------------
contact_body = f"""
<section class="block">
  <div class="wrap" style="max-width:820px;">
    <div class="section-head">
      <div class="kicker">ติดต่อเรา</div>
      <h2>ข้อมูลการติดต่อและช่องทางการชำระเงิน</h2>
    </div>
    <div class="contact-grid">
      <div class="card contact-item">
        <div class="ic">📍</div>
        <div><h5>หน่วยงานที่จัดสอบ</h5><p>{S['org_name']}<br>{S['contact_address']}</p></div>
      </div>
      <div class="card contact-item">
        <div class="ic">📞</div>
        <div><h5>โทรศัพท์</h5><p>{S['contact_phone']}<br>จันทร์–ศุกร์ 08.30–16.30 น.</p></div>
      </div>
      <div class="card contact-item">
        <div class="ic">✉️</div>
        <div><h5>อีเมล</h5><p>{S['contact_email']}</p></div>
      </div>
      <div class="card contact-item">
        <div class="ic">🏦</div>
        <div><h5>ช่องทางชำระเงิน</h5><p>{S['bank_info']}</p></div>
      </div>
    </div>
  </div>
</section>
"""
with open(f"{OUT}/contact.html", "w", encoding="utf-8") as f:
    f.write(page("ติดต่อเรา", "contact", contact_body))

# ---------------- register / login / check-status / results (static notice pages) ----------------
with open(f"{OUT}/register.html", "w", encoding="utf-8") as f:
    f.write(page("สมัครสอบ", "register", notice_block(
        "สมัครสอบ", "การสมัครสอบออนไลน์",
        'ในเว็บไซต์ต้นฉบับ หน้านี้เป็นแบบฟอร์มสมัครสอบที่บันทึกข้อมูลลงฐานข้อมูลและออกเลขที่สมัครให้ทันที')))

with open(f"{OUT}/login.html", "w", encoding="utf-8") as f:
    f.write(page("เข้าสู่ระบบ", "login", notice_block(
        "เข้าสู่ระบบ", "ตรวจสอบสถานะและพิมพ์บัตรประจำตัวผู้เข้าสอบ",
        'ในเว็บไซต์ต้นฉบับ หน้านี้ให้ผู้สมัครกรอกเลขประจำตัวประชาชนและวันเดือนปีเกิด เพื่อตรวจสอบสถานะการชำระเงินและพิมพ์บัตรประจำตัวผู้เข้าสอบ')))

with open(f"{OUT}/check-status.html", "w", encoding="utf-8") as f:
    f.write(page("ตรวจสอบสถานะ", "checkstatus", notice_block(
        "ตรวจสอบสถานะ", "ตรวจสอบสถานะการสมัครและการชำระเงิน",
        'ในเว็บไซต์ต้นฉบับ หน้านี้ให้ตรวจสอบสถานะการสมัครและการชำระเงินแบบเรียลไทม์จากฐานข้อมูล')))

with open(f"{OUT}/results.html", "w", encoding="utf-8") as f:
    f.write(page("ประกาศผลสอบ", "results", notice_block(
        "ประกาศผลสอบ", "ผลสอบวิทยาศาสตร์-คณิตศาสตร์",
        S["reg_period_display"] and "ผลสอบจะประกาศให้ทราบเร็ว ๆ นี้ กรุณากลับมาตรวจสอบอีกครั้ง")))

print("Static site generated at", OUT)
