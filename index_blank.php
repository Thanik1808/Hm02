<?php
$error = $_GET['error'] ?? '';
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>คำนวณ BMI | HealthCheck Thai</title>
<!--
  TODO: เชื่อม CSS / Framework ที่ต้องการที่นี่
  เช่น Tailwind, Bootstrap หรือไฟล์ CSS ของตัวเอง
-->
<link rel="preconnect" href="https://fonts.googleapis.com"/>
<link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
<style>
  /* ===== ตั้งค่าพื้นฐาน ===== */
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body {
    font-family: 'Sarabun', sans-serif;
    background-color: #f8fafc;
    color: #1e293b;
    min-height: 100vh;
  }

  /* ===== TODO: เพิ่ม CSS ของคุณด้านล่างนี้ ===== */

</style>
</head>
<body class="">
<!-- ============================================================
     NAV — แถบนำทางด้านบน
     ============================================================ -->
<nav class="">
  <div class="">
    <!-- โลโก้ -->
    <div class="">
      <svg class="" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
      </svg>
      <span class="">HealthCheck Thai</span>
    </div>
  </div>
</nav>

<!-- ============================================================
     HERO — ส่วนหัวหน้า
     ============================================================ -->
<header class="">
  <div class="">
    <h1 class="">โปรแกรมคำนวณดัชนีมวลกาย (BMI)</h1>
    <p class="">กรอกข้อมูลด้านล่างเพื่อคำนวณและบันทึกผล BMI ของคุณ</p>
  </div>
</header>

<!-- ============================================================
     MAIN — เนื้อหาหลัก (2 คอลัมน์: Form | Sidebar)
     ============================================================ -->
<main class="">

  <!-- ===== FORM CARD ===== -->
  <section class="">

    <!-- หัว card -->
    <div class="">
      <div class="">
        <svg class="" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
        </svg>
      </div>
      <h2 class="">กรอกข้อมูลส่วนตัว</h2>
    </div>

    <!-- แสดง error (ถ้ามี) -->
    <?php if ($error): ?>
      <div class="">
        <svg class="" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
        </svg>
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <!-- ฟอร์ม POST ไปยัง result.php -->
    <form method="POST" action="result.php" id="bmiForm" class="">

      <!-- ชื่อ-นามสกุล -->
      <div class="">
        <label class="" for="fullName">
          ชื่อ-นามสกุล <span class="">*</span>
        </label>
        <input
          type="text"
          id="fullName"
          name="fullName"
          required
          placeholder="เช่น นายสมชาย ใจดี"
          class=""
        />
      </div>

      <!-- วันเกิด + อายุ (2 คอลัมน์) -->
      <div class="">

        <!-- วันเกิด -->
        <div class="">
          <label class="" for="dob">
            วันเกิด <span class="">*</span>
          </label>
          <input
            type="date"
            id="dob"
            name="dob"
            required
            max="<?= date('Y-m-d') ?>"
            class=""
          />
        </div>

        <!-- อายุ (แสดงอัตโนมัติผ่าน JS) -->
        <div class="">
          <label class="">อายุ (คำนวณอัตโนมัติ)</label>
          <div id="agePreview" class="">
            — กรอกวันเกิดเพื่อดูอายุ —
          </div>
        </div>

      </div><!-- /วันเกิด + อายุ -->

      <!-- น้ำหนัก + ส่วนสูง (2 คอลัมน์) -->
      <div class="">

        <!-- น้ำหนัก -->
        <div class="">
          <label class="" for="weight">
            น้ำหนัก <span class="">*</span>
          </label>
          <div class=""><!-- wrapper สำหรับ input + unit label -->
            <input
              type="number"
              id="weight"
              name="weight"
              required
              step="0.1"
              min="1"
              max="300"
              placeholder="0.0"
              class=""
            />
            <span class="">กก.</span>
          </div>
        </div>

        <!-- ส่วนสูง -->
        <div class="">
          <label class="" for="height">
            ส่วนสูง <span class="">*</span>
          </label>
          <div class=""><!-- wrapper สำหรับ input + unit label -->
            <input
              type="number"
              id="height"
              name="height"
              required
              min="50"
              max="300"
              placeholder="0"
              class=""
            />
            <span class="">ซม.</span>
          </div>
        </div>

      </div><!-- /น้ำหนัก + ส่วนสูง -->

      <!-- ปุ่ม Clear + Submit (2 คอลัมน์) -->
      <div class="">

        <!-- ปุ่มล้างข้อมูล -->
        <button type="button" id="clearBtn" class="">
          <svg class="" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path d="M6 18L18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
          </svg>
          ล้างข้อมูล
        </button>

        <!-- ปุ่ม Submit -->
        <button type="submit" class="">
          <svg class="" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
          </svg>
          ยืนยันและคำนวณ
        </button>

      </div><!-- /ปุ่ม -->

    </form>

  </section><!-- /FORM CARD -->

  <!-- ===== SIDEBAR ===== -->
  <aside class="">

    <!-- เกณฑ์ BMI -->
    <div class="">
      <h3 class="">
        <svg class="" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
        </svg>
        เกณฑ์ BMI สำหรับคนเอเชีย
      </h3>
      <ul class="">
        <?php
        $ranges = [
          ['ผอมเกินไป',                   '< 18.5'],
          ['น้ำหนักปกติ (สุขภาพดี)',      '18.5 – 22.9'],
          ['น้ำหนักเกินเล็กน้อย (ท้วม)', '23.0 – 24.9'],
          ['อ้วน ระดับ 1',                '25.0 – 29.9'],
          ['อ้วนมาก ระดับ 2',             '≥ 30.0'],
        ];
        foreach ($ranges as [$label, $range]): ?>
        <li class="">
          <span class=""><?= $label ?></span>
          <span class=""><?= $range ?></span>
        </li>
        <?php endforeach; ?>
      </ul>
      <p class="">* ใช้เกณฑ์ WHO สำหรับประชากรเอเชีย</p>
    </div>

    <!-- สูตรคำนวณ -->
    <div class="">
      <h3 class="">📐 สูตรคำนวณ BMI</h3>
      <div class="">
        BMI = น้ำหนัก (กก.) ÷ ส่วนสูง² (ม.)
      </div>
      <p class="">เช่น หนัก 65 กก. สูง 170 ซม. → 65 ÷ 1.70² = <strong>22.5</strong></p>
    </div>

  </aside><!-- /SIDEBAR -->

</main>

<!-- ============================================================
     FOOTER
     ============================================================ -->
<footer class="">
  <div class="">
    <p class="">© <?= date('Y') ?> ระบบบริหารจัดการสุขภาพดิจิทัล. สงวนลิขสิทธิ์.</p>
    <div class="">
      <a href="#" class="">นโยบายความเป็นส่วนตัว</a>
      <a href="#" class="">ข้อกำหนดการใช้งาน</a>
    </div>
  </div>
</footer>

<!-- ============================================================
     JavaScript
     ============================================================ -->
<script>
  // ===== แสดงอายุ preview เมื่อเลือกวันเกิด =====
  document.getElementById('dob').addEventListener('change', function () {
    const dob   = new Date(this.value);
    const today = new Date();
    const el    = document.getElementById('agePreview');

    if (!this.value || dob > today) {
      el.textContent = '— กรอกวันเกิดเพื่อดูอายุ —';
      // TODO: reset class ของ agePreview กลับเป็นค่าเริ่มต้น
      return;
    }

    let years  = today.getFullYear() - dob.getFullYear();
    let months = today.getMonth()    - dob.getMonth();
    let days   = today.getDate()     - dob.getDate();
    if (days   < 0) months--;
    if (months < 0) { years--; months += 12; }

    el.textContent = years + ' ปี ' + Math.abs(months) + ' เดือน';
    // TODO: เปลี่ยน class ของ agePreview เมื่อมีข้อมูล
  });

  // ===== ล้างข้อมูลใน Form =====
  document.getElementById('clearBtn').addEventListener('click', function () {
    document.getElementById('bmiForm').reset();
    const el = document.getElementById('agePreview');
    el.textContent = '— กรอกวันเกิดเพื่อดูอายุ —';
    // TODO: reset class ของ agePreview
  });
</script>

</body>
</html>
