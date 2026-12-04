<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = t('تقنية بطاقات NFC الذكية | AURELIA VAULT', 'Smart NFC Executive Identity | AURELIA VAULT');
require_once __DIR__ . '/includes/header.php';
?>

<main class="vault-section">
  <div class="container-ultra">
    <div class="section-head-flex">
      <div>
        <span class="kicker"><?= t('الهوية الرقمية المدمجة', 'DUAL-INTERFACE NFC & EMV') ?></span>
        <h1><?= t('بطاقة واحدة تجمع الفخامة المعدنية والاتصال الذكي', 'Seamless Tap-to-Share Identity & Encrypted Payment') ?></h1>
      </div>
    </div>

    <div class="editions-grid-3">
      <div class="vault-panel">
        <span class="kicker">01 • EMV SECURITY</span>
        <h3><?= t('شريحة أمان مصرفية معتمدة', 'Certified Cryptographic EMV Chip') ?></h3>
        <p><?= t('تدعم كافة نقاط البيع العالمية بتقنية الدفع اللاتلامسي Dual-Interface مع حماية كاملة ضد النسخ.', 'Engineered for global contactless payment terminals with hardware-level cryptographic protection.') ?></p>
      </div>
      <div class="vault-panel">
        <span class="kicker">02 • SMART NFC PROFILE</span>
        <h3><?= t('مشاركة الملف التنفيذي بلمسة هاتف', 'Instant Executive vCard & Link Tap') ?></h3>
        <p><?= t('بمجرد تقريب البطاقة من أي هاتف ذكي، يفتح ملفك التعريفي، روابط شركتك، أو بوابة الدفع الخاصة بك.', 'Tap your metal card against any iPhone or Android device to share your verified executive profile instantly.') ?></p>
      </div>
      <div class="vault-panel">
        <span class="kicker">03 • LASER PRECISION</span>
        <h3><?= t('نقش ليزر دائم لا يبهت', 'Permanent Micro-Laser Engraving') ?></h3>
        <p><?= t('نستخدم أشعة الليزر فائقة الدقة لحفر الاسم والشعار ورمز QR على سطح المعدن بعمق 0.01 ملم.', 'Precision fiber-laser etching carves your name, crest, and QR code directly into solid metal.') ?></p>
      </div>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
