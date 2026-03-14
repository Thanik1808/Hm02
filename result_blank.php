<?php
require_once 'db.php';

// ==========================================
// ฟังก์ชันช่วย
// ==========================================
function calculateAge(string $dob): int {
    return (int)(new DateTime($dob))->diff(new DateTime())->y;
}

function classifyBMI(float $bmi): array {
    if ($bmi < 18.5) {
        return [
            'status' => 'น้ำหนักน้อย / ผอมเกินไป',
            'color'  => '#3b82f6',
            'bg'     => '#eff6ff',
            'border' => '#93c5fd',
            'advice' => 'ควรเพิ่มปริมาณอาหารที่มีประโยชน์ เช่น โปรตีนจากเนื้อสัตว์ ไข่ ถั่ว และคาร์โบไฮเดรตเชิงซ้อน พร้อมออกกำลังกายเพื่อเสริมสร้างกล้ามเนื้อ และควรปรึกษาแพทย์หรือนักโภชนาการ',
            'icon'   => '📉',
            'tip'    => 'เน้นอาหารโปรตีนสูง + คาร์บเชิงซ้อน',
        ];
    } elseif ($bmi <= 22.9) {
        return [
            'status' => 'น้ำหนักปกติ (สุขภาพดี)',
            'color'  => '#16a34a',
            'bg'     => '#f0fdf4',
            'border' => '#86efac',
            'advice' => 'ยอดเยี่ยม! รักษาระดับนี้ไว้ด้วยการรับประทานอาหารที่หลากหลายครบ 5 หมู่ ออกกำลังกายสม่ำเสมออย่างน้อย 150 นาทีต่อสัปดาห์ และนอนหลับพักผ่อนให้เพียงพอ 7–8 ชั่วโมงต่อคืน',
            'icon'   => '✅',
            'tip'    => 'รักษาสมดุลด้วยการออกกำลังกายสม่ำเสมอ',
        ];
    } elseif ($bmi <= 24.9) {
        return [
            'status' => 'น้ำหนักเกินเล็กน้อย (ท้วม)',
            'color'  => '#ca8a04',
            'bg'     => '#fefce8',
            'border' => '#fde047',
            'advice' => 'ควรปรับลดอาหารที่มีไขมันและน้ำตาลสูง เพิ่มผักและผลไม้ในมื้ออาหาร และเพิ่มกิจกรรมทางกายอย่างน้อย 30 นาทีต่อวัน เช่น เดินเร็ว ว่ายน้ำ หรือปั่นจักรยาน',
            'icon'   => '⚠️',
            'tip'    => 'ลดน้ำตาล + เพิ่มกิจกรรมทางกาย 30 นาที/วัน',
        ];
    } elseif ($bmi <= 29.9) {
        return [
            'status' => 'อ้วน (ระดับ 1)',
            'color'  => '#ea580c',
            'bg'     => '#fff7ed',
            'border' => '#fdba74',
            'advice' => 'ควรพบแพทย์หรือนักโภชนาการเพื่อวางแผนลดน้ำหนักอย่างปลอดภัย ลดอาหารจานด่วนและเครื่องดื่มหวาน เพิ่มการออกกำลังกายแบบแอโรบิก และติดตามผลอย่างสม่ำเสมอ',
            'icon'   => '🔶',
            'tip'    => 'ปรึกษาแพทย์ + วางแผนลดน้ำหนักอย่างปลอดภัย',
        ];
    } else {
        return [
            'status' => 'อ้วนมาก (ระดับ 2)',
            'color'  => '#dc2626',
            'bg'     => '#fef2f2',
            'border' => '#fca5a5',
            'advice' => 'ภาวะนี้เพิ่มความเสี่ยงต่อโรคเบาหวาน ความดันโลหิตสูง และโรคหัวใจ ควรพบแพทย์โดยเร็วเพื่อรับการประเมินสุขภาพและโปรแกรมลดน้ำหนักที่เหมาะสม',
            'icon'   => '🔴',
            'tip'    => 'ควรพบแพทย์โดยเร็วที่สุด',
        ];
    }
}

function thaiDate(string $date): string {
    $months = ['','ม.ค.','ก.พ.','มี.ค.','เม.ย.','พ.ค.','มิ.ย.','ก.ค.','ส.ค.','ก.ย.','ต.ค.','พ.ย.','ธ.ค.'];
    [$y, $m, $d] = explode('-', $date);
    return (int)$d . ' ' . $months[(int)$m] . ' ' . ((int)$y + 543);
}

// ==========================================
// ตรวจสอบว่ามาจาก POST เท่านั้น
// ==========================================
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$fullname = trim($_POST['fullName'] ?? '');
$dob      = trim($_POST['dob']      ?? '');
$weight   = (float)($_POST['weight'] ?? 0);
$height   = (float)($_POST['height'] ?? 0);

if (!$fullname || !$dob || $weight <= 0 || $height <= 0) {
    header('Location: index.php?error=' . urlencode('กรุณากรอกข้อมูลให้ครบถ้วนและถูกต้อง'));
    exit;
}

// คำนวณ
$age      = calculateAge($dob);
$height_m = $height / 100;
$bmi      = round($weight / ($height_m * $height_m), 2);
$classify = classifyBMI($bmi);

// บันทึกลง DB
try {
    $stmt = $pdo->prepare("
        INSERT INTO bmi_records (fullname, dob, age, weight, height, bmi, status, advice)
        VALUES (:fullname, :dob, :age, :weight, :height, :bmi, :status, :advice)
    ");
    $stmt->execute([
        ':fullname' => $fullname,
        ':dob'      => $dob,
        ':age'      => $age,
        ':weight'   => $weight,
        ':height'   => $height,
        ':bmi'      => $bmi,
        ':status'   => $classify['status'],
        ':advice'   => $classify['advice'],
    ]);
    $record_id = $pdo->lastInsertId();
} catch (PDOException $e) {
    header('Location: index.php?error=' . urlencode('บันทึกข้อมูลไม่สำเร็จ: ' . $e->getMessage()));
    exit;
}

// น้ำหนักเป้าหมาย (BMI 18.5–22.9)
$ideal_min = round(18.5 * $height_m * $height_m, 1);
$ideal_max = round(22.9 * $height_m * $height_m, 1);
$c = $classify;
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>ผลลัพธ์ BMI | HealthCheck Thai</title>
<!--
  TODO: เชื่อม CSS / Framework ที่ต้องการที่นี่
-->
<link rel="preconnect" href="https://fonts.googleapis.com"/>
<link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
<style>
  /* ===== ตั้งค่าพื้นฐาน ===== */
  * { box-sizing: border-box; margin: 0; padding: 0; }
  body {
    font-family: 'Sarabun', sans-serif;
    background-color: <?= $c['bg'] ?>;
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
    <div class="">
      <svg class="" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
      </svg>
      <span class="">HealthCheck Thai</span>
    </div>
    <!-- รหัสบันทึก -->
    <span class="">รหัสบันทึก #<?= $record_id ?></span>
  </div>
</nav>

<!-- ============================================================
     PAGE HEADER — หัวหน้าผลลัพธ์
     ============================================================ -->
<header class="">
  <div class="">
    <p class="">ผลการประเมิน</p>
    <h1 class="">ดัชนีมวลกาย (BMI) ของคุณ</h1>
  </div>
</header>

<!-- ============================================================
     MAIN — เนื้อหาหลัก
     ============================================================ -->
<main class="">

  <!-- ===== BMI HERO CARD ===== -->
  <div class=""
       style="border-color:<?= $c['border'] ?>; background: white;">
    <!-- แถบสีด้านบน card (ใช้ inline style เพราะสีมาจาก PHP) -->
    <div style="height:6px; background:<?= $c['color'] ?>; border-radius: 12px 12px 0 0;"></div>

    <div class="">
      <!-- วงกลม BMI -->
      <div class=""
           style="background:<?= $c['bg'] ?>; border: 4px solid <?= $c['border'] ?>;">
        <p class="">ค่า BMI</p>
        <div class="" style="color:<?= $c['color'] ?>"><?= number_format($bmi, 1) ?></div>
      </div>

      <!-- สถานะ + ข้อมูลสรุป -->
      <div class="">
        <div class="">
          <p class="">สถานะ</p>
          <p class="" style="color:<?= $c['color'] ?>"><?= $c['icon'] ?> <?= htmlspecialchars($c['status']) ?></p>
        </div>

        <!-- น้ำหนักเป้าหมาย vs ปัจจุบัน -->
        <div class="">
          <div class="">
            <p class="">น้ำหนักเป้าหมาย</p>
            <p class=""><?= $ideal_min ?> – <?= $ideal_max ?> <span class="">กก.</span></p>
          </div>
          <div class="">
            <p class="">น้ำหนักปัจจุบัน</p>
            <p class=""><?= $weight ?> <span class="">กก.</span></p>
          </div>
        </div>

        <!-- ข้อความสรุปผลเบื้องต้น -->
        <?php if ($bmi >= 18.5 && $bmi <= 22.9): ?>
          <p class="">✓ น้ำหนักของคุณอยู่ในเกณฑ์เป้าหมายแล้ว!</p>
        <?php elseif ($bmi < 18.5): ?>
          <p class="" style="color:<?= $c['color'] ?>">
            ควรเพิ่มน้ำหนักอีกประมาณ <?= round($ideal_min - $weight, 1) ?> กก.
          </p>
        <?php else: ?>
          <p class="" style="color:<?= $c['color'] ?>">
            ควรลดน้ำหนักประมาณ <?= round($weight - $ideal_max, 1) ?> กก.
          </p>
        <?php endif; ?>
      </div>
    </div>
  </div><!-- /BMI HERO CARD -->

  <!-- ===== ข้อมูลผู้ใช้ ===== -->
  <div class="">
    <h2 class="">
      <svg class="" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
      </svg>
      ข้อมูลผู้รับการประเมิน
    </h2>
    <!-- กริด 4 ช่อง: ชื่อ | วันเกิด | อายุ | ส่วนสูง -->
    <div class="">
      <div class="">
        <p class="">ชื่อ-นามสกุล</p>
        <p class=""><?= htmlspecialchars($fullname) ?></p>
      </div>
      <div class="">
        <p class="">วันเกิด</p>
        <p class=""><?= thaiDate($dob) ?></p>
      </div>
      <div class="">
        <p class="">อายุ</p>
        <p class=""><?= $age ?> ปี</p>
      </div>
      <div class="">
        <p class="">ส่วนสูง</p>
        <p class=""><?= $height ?> <span class="">ซม.</span></p>
      </div>
    </div>
  </div><!-- /ข้อมูลผู้ใช้ -->

  <!-- ===== คำแนะนำ ===== -->
  <div class="" style="background:<?= $c['bg'] ?>; border-color:<?= $c['border'] ?>;">
    <h2 class="" style="color:<?= $c['color'] ?>">
      <svg class="" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
      </svg>
      คำแนะนำสำหรับคุณ
    </h2>
    <div class="" style="border-color:<?= $c['border'] ?>;">
      <p class="" style="color:<?= $c['color'] ?>">💡 <?= $c['tip'] ?></p>
      <p class=""><?= htmlspecialchars($c['advice']) ?></p>
    </div>
    <p class="">* ค่า BMI เป็นเพียงเครื่องมือประเมินเบื้องต้น ควรปรึกษาแพทย์เพื่อการวินิจฉัยที่ถูกต้อง</p>
  </div><!-- /คำแนะนำ -->

  <!-- ===== เกณฑ์อ้างอิง BMI ===== -->
  <div class="">
    <h2 class="">เกณฑ์อ้างอิง BMI</h2>
    <ul class="">
      <?php
      $ranges = [
        ['ผอมเกินไป',                   '< 18.5',      '#3b82f6','#eff6ff','#bfdbfe'],
        ['น้ำหนักปกติ (สุขภาพดี)',      '18.5 – 22.9', '#16a34a','#f0fdf4','#86efac'],
        ['น้ำหนักเกินเล็กน้อย (ท้วม)', '23.0 – 24.9', '#ca8a04','#fefce8','#fde047'],
        ['อ้วน ระดับ 1',                '25.0 – 29.9', '#ea580c','#fff7ed','#fdba74'],
        ['อ้วนมาก ระดับ 2',             '≥ 30.0',      '#dc2626','#fef2f2','#fca5a5'],
      ];
      foreach ($ranges as [$label, $range, $rcolor, $rbg, $rborder]):
        // ตรวจว่าแถวนี้ตรงกับผลของผู้ใช้หรือไม่
        $active = false;
        if ($label === 'ผอมเกินไป'                   && $bmi < 18.5)               $active = true;
        if ($label === 'น้ำหนักปกติ (สุขภาพดี)'      && $bmi >= 18.5 && $bmi <= 22.9) $active = true;
        if ($label === 'น้ำหนักเกินเล็กน้อย (ท้วม)'  && $bmi >= 23.0 && $bmi <= 24.9) $active = true;
        if ($label === 'อ้วน ระดับ 1'                && $bmi >= 25.0 && $bmi <= 29.9) $active = true;
        if ($label === 'อ้วนมาก ระดับ 2'             && $bmi >= 30.0)               $active = true;
      ?>
      <!--
        แถวที่ $active = true คือแถวที่ผู้ใช้อยู่
        TODO: ใส่ class เพื่อไฮไลท์แถวที่ active
      -->
      <li class="<?= $active ? '' : '' ?>"
          style="background:<?= $rbg ?>; border-left: 4px solid <?= $rcolor ?>;">
        <span class="" style="color:<?= $rcolor ?>">
          <?php if ($active): ?><span class="">◀ คุณอยู่ที่นี่</span><?php endif; ?>
          <?= $label ?>
        </span>
        <span class="" style="color:<?= $rcolor ?>"><?= $range ?></span>
      </li>
      <?php endforeach; ?>
    </ul>
  </div><!-- /เกณฑ์อ้างอิง -->

  <!-- ===== ปุ่มกลับหน้าหลัก ===== -->
  <div class="">
    <a href="index.php" class="">
      <svg class="" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path d="M10 19l-7-7m0 0l7-7m-7 7h18" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
      </svg>
      กลับหน้าหลัก
    </a>
  </div>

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

</body>
</html>
