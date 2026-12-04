<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = t('AURELIA VAULT | استوديو تصميم البطاقات المعدنية والهوية الذكية 3D', 'AURELIA VAULT | Bespoke 3D Metal Card & Identity Atelier');

$editions = $pdo->query("SELECT * FROM card_editions ORDER BY id ASC LIMIT 8")->fetchAll();
require_once __DIR__ . '/includes/header.php';
?>

<!-- REAL LIVE 3D HERO STAGE (Floating Rotating 3D Metallic Card Cluster — Zero Stock Photos, Zero Arrows!) -->
<section class="hero-3d-showcase">
  <div class="container-ultra hero-3d-grid">
    <div class="hero-editorial-col">
      <span class="crest-eyebrow">ZÜRICH • GENEVA • DUBAI • RIYADH</span>
      <h1><?= t('صمّم بطاقتك المعدنية الفاخرة وبطاقة الأعمال الذكية بتقنية 3D', 'Bespoke Metallic Cards & Smart NFC Identity in Real-Time 3D') ?></h1>
      <p><?= t('عاين انعكاسات الذهب عيار 24، التيتانيوم المصقول، والبلاتين السويسري مباشرة في المتصفح. انقش اسمك وشعار مؤسستك بدقة الليزر واطلب إصدارك الخاص.', 'Inspect solid brushed titanium, 24K gold-plated, and platinum cards in interactive WebGL 3D. Customize from 30+ metallic alloys and commission your bespoke edition.') ?></p>

      <div class="hero-cta-row">
        <a href="studio.php" class="btn btn-gold btn-lg">
          <?= t('افتح استوديو التخصيص 3D (30 خامة)', 'Launch 3D Studio (30 Metals)') ?>
        </a>
        <a href="login.php?demo=1" class="btn btn-glass btn-lg">
          <?= t('دخول فوري بحساب Demo', 'Launch Demo Vault') ?>
        </a>
      </div>

      <!-- Quick Hero Material Preview Switcher -->
      <div class="hero-metal-pills">
        <span><?= t('معاينة فورية للمعدن:', 'Live Hero Alloy:') ?></span>
        <button type="button" class="hero-alloy-btn active" data-card="#14171f" data-foil="#e2b857">Obsidian Titanium</button>
        <button type="button" class="hero-alloy-btn" data-card="#c59b27" data-foil="#0e1015">24K Sovereign Gold</button>
        <button type="button" class="hero-alloy-btn" data-card="#cbd5e1" data-foil="#0f172a">Helvetia Platinum</button>
        <button type="button" class="hero-alloy-btn" data-card="#0f3d36" data-foil="#e2b857">Imperial Emerald</button>
      </div>
    </div>

    <!-- Interactive Live 3D Card Viewport -->
    <div class="hero-3d-viewport-box">
      <div id="hero3dCardCanvas"></div>
      <div class="hero-3d-badge">
        <?= t('مجسم ثلاثي الأبعاد حي • اسحب للتدوير 360°', 'LIVE INTERACTIVE 3D MESH • DRAG TO ORBIT 360°') ?>
      </div>
    </div>
  </div>
</section>

<!-- Engineering Specs Band -->
<section class="craft-band">
  <div class="container-ultra">
    <div class="craft-grid-4">
      <div class="craft-stat">
        <span><?= t('خامات معدنية أساسية', 'CURATED METAL ALLOYS') ?></span>
        <strong>30+ Finishes</strong>
      </div>
      <div class="craft-stat">
        <span><?= t('وزن البطاقة المعدنية', 'SOLID METAL WEIGHT') ?></span>
        <strong>24g – 28g</strong>
      </div>
      <div class="craft-stat">
        <span><?= t('تشفير شريحة NFC', 'CRYPTOGRAPHIC NFC') ?></span>
        <strong>AES-256</strong>
      </div>
      <div class="craft-stat">
        <span><?= t('شحن دولي مؤمّن', 'INSURED COURIER') ?></span>
        <strong>48 Hours</strong>
      </div>
    </div>
  </div>
</section>

<!-- 8 Luxury Metal Editions with Realistic 3D-Rendered Card Visuals -->
<section class="vault-section">
  <div class="container-ultra">
    <div class="section-head-flex">
      <div>
        <span class="kicker"><?= t('مجموعة السبائك النفيسة', 'PRECIOUS METAL COLLECTION') ?></span>
        <h2><?= t('اختر الإصدار المعدني وابدأ النقش ثلاثي الأبعاد', 'Select a Metallic Edition to Customize in 3D') ?></h2>
      </div>
      <a href="editions.php" class="btn btn-outline-platinum"><?= t('استعرض جميع الإصدارات', 'View Full Editions') ?></a>
    </div>

    <div class="editions-grid-4">
      <?php foreach ($editions as $ed):
        $eName = $LANG === 'en' ? $ed['name_en'] : $ed['name_ar'];
        $eMat  = $LANG === 'en' ? $ed['material_en'] : $ed['material_ar'];
        $ePerk = $LANG === 'en' ? $ed['perks_en'] : $ed['perks_ar'];
      ?>
        <article class="edition-card">
          <!-- Realistic 3D-Perspective Brushed Metal Card Visual (Matches Site Identity 100%) -->
          <div class="edition-3d-stage">
            <div class="mini-3d-card" style="background: linear-gradient(135deg, <?= htmlspecialchars($ed['base_color']) ?> 0%, #090b10 140%); border-color: <?= htmlspecialchars($ed['accent_color']) ?>; color: <?= htmlspecialchars($ed['accent_color']) ?>;">
              <div class="mc-top">
                <span class="mc-brand">AURELIA</span>
                <span class="mc-chip"></span>
              </div>
              <div class="mc-bottom">
                <span class="mc-code" dir="ltr"><?= htmlspecialchars($ed['edition_code']) ?></span>
                <span class="mc-seal">A</span>
              </div>
            </div>
            <span class="weight-tag" dir="ltr"><?= (int)$ed['weight_grams'] ?>g METAL</span>
          </div>

          <div class="edition-body">
            <small class="mat-label"><?= htmlspecialchars($eMat) ?></small>
            <h3><?= htmlspecialchars($eName) ?></h3>
            <p><?= htmlspecialchars($ePerk) ?></p>
            <div class="edition-footer">
              <strong><?= number_format((float)$ed['annual_fee'], 0) ?> <?= t('ر.س', 'SAR') ?></strong>
              <a href="studio.php?edition=<?= urlencode($ed['edition_code']) ?>" class="btn btn-gold btn-sm">
                <?= t('خصّص في 3D', 'Customize 3D') ?>
              </a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/controls/OrbitControls.js"></script>
<script src="assets/js/hero3d.js"></script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
