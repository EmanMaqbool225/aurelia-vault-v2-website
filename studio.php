<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = t('استوديو تصميم البطاقات المعدنية 3D | AURELIA VAULT', '3D Metallic Card Configurator | AURELIA VAULT');

$editionCode = $_GET['edition'] ?? 'AUR-TI-01';
$stmt = $pdo->prepare("SELECT * FROM card_editions WHERE edition_code = ?");
$stmt->execute([$editionCode]);
$selectedEdition = $stmt->fetch();

$initCardColor = $selectedEdition['base_color'] ?? '#14171f';
$initFoilColor = $selectedEdition['accent_color'] ?? '#e2b857';
$initPrice     = $selectedEdition['annual_fee'] ?? 950;
$initPreset    = $selectedEdition['name_en'] ?? 'Obsidian Brushed Titanium';

$holderDefault = $_SESSION['user_name'] ?? 'FAISAL AL-MAKTOUM';
if (strpos($holderDefault, '—') !== false) {
    $parts = explode('—', $holderDefault);
    $holderDefault = strtoupper(trim(end($parts)));
}

// 30 Curated Precious Metal & PVD Alloy Finishes (As requested: 30 base materials!)
$thirtyAlloys = [
    ['name' => '01. Obsidian Brushed Titanium', 'card' => '#14171f', 'foil' => '#e2b857', 'price' => 950],
    ['name' => '02. Sovereign 24K Pure Gold',   'card' => '#c59b27', 'foil' => '#0e1015', 'price' => 1850],
    ['name' => '03. Helvetia Brushed Platinum', 'card' => '#cbd5e1', 'foil' => '#0f172a', 'price' => 1350],
    ['name' => '04. Parisian 18K Rose Gold',    'card' => '#b76e79', 'foil' => '#fff7ed', 'price' => 1150],
    ['name' => '05. Imperial Emerald Steel',    'card' => '#0f3d36', 'foil' => '#e2b857', 'price' => 1200],
    ['name' => '06. Geneva Royal Sapphire',     'card' => '#13274f', 'foil' => '#f8fafc', 'price' => 1250],
    ['name' => '07. Bordeaux Crimson Alloy',    'card' => '#4a1525', 'foil' => '#f3d078', 'price' => 1180],
    ['name' => '08. Antique Venetian Bronze',   'card' => '#5c4033', 'foil' => '#fde68a', 'price' => 1100],
    ['name' => '09. Midnight Carbon Matte',     'card' => '#090a0d', 'foil' => '#38bdf8', 'price' => 1050],
    ['name' => '10. Champagne Satin Gold',      'card' => '#d6be8a', 'foil' => '#1c1917', 'price' => 1400],
    ['name' => '11. Gunmetal Aerospace Grey',   'card' => '#334155', 'foil' => '#e2b857', 'price' => 980],
    ['name' => '12. Arctic Rhodium Silver',     'card' => '#e2e8f0', 'foil' => '#1e293b', 'price' => 1300],
    ['name' => '13. Deep Amethyst Titanium',    'card' => '#2e1065', 'foil' => '#f5d0fe', 'price' => 1220],
    ['name' => '14. Cobalt Blue Anodized',      'card' => '#1d4ed8', 'foil' => '#ffffff', 'price' => 1120],
    ['name' => '15. Desert Sand Brushed Brass', 'card' => '#a88b5c', 'foil' => '#18181b', 'price' => 1080],
    ['name' => '16. Smoked Graphite Steel',     'card' => '#27272a', 'foil' => '#fbbf24', 'price' => 990],
    ['name' => '17. Ruby Velvet PVD',           'card' => '#7f1d1d', 'foil' => '#fde047', 'price' => 1280],
    ['name' => '18. Nordic Pine Titanium',      'card' => '#14532d', 'foil' => '#ecfdf5', 'price' => 1160],
    ['name' => '19. Copper Forge Brushed',      'card' => '#9a3412', 'foil' => '#ffedd5', 'price' => 1090],
    ['name' => '20. Sterling Mirror Chrome',    'card' => '#94a3b8', 'foil' => '#090d16', 'price' => 1320],
    ['name' => '21. Espresso Walnut Metallic',  'card' => '#3e2723', 'foil' => '#d4af37', 'price' => 1140],
    ['name' => '22. Teal Ocean Anodized',       'card' => '#115e59', 'foil' => '#ccfbf1', 'price' => 1170],
    ['name' => '23. Indigo Eclipse Steel',      'card' => '#312e81', 'foil' => '#e0e7ff', 'price' => 1210],
    ['name' => '24. Ivory Pearl Enamel',        'card' => '#f5f0e6', 'foil' => '#78350f', 'price' => 1290],
    ['name' => '25. Slate Storm Titanium',      'card' => '#475569', 'foil' => '#f8fafc', 'price' => 970],
    ['name' => '26. Imperial Plum Gold',        'card' => '#581c87', 'foil' => '#fde68a', 'price' => 1260],
    ['name' => '27. Olive Military Titanium',   'card' => '#365314', 'foil' => '#fef08a', 'price' => 1040],
    ['name' => '28. Burnt Terracotta Metal',    'card' => '#9a3f25', 'foil' => '#fffbeb', 'price' => 1110],
    ['name' => '29. Pure Palladium White',      'card' => '#f1f5f9', 'foil' => '#0f172a', 'price' => 1550],
    ['name' => '30. Black Diamond DLC',         'card' => '#050507', 'foil' => '#d4af37', 'price' => 1950],
];

require_once __DIR__ . '/includes/header.php';
?>

<main class="studio-workspace">
  <div class="container-ultra">
    <div class="studio-header-bar">
      <div>
        <span class="kicker"><?= t('محرك WebGL PBR الواقعي • 30 سبيكة معدنية', 'REAL-TIME METALLIC PBR ENGINE • 30 ALLOYS') ?></span>
        <h1><?= t('استوديو تصميم ونقش البطاقات المعدنية 3D', '3D Bespoke Card & Engraving Atelier') ?></h1>
      </div>
      <div class="studio-price-box">
        <span><?= t('تكلفة الإصدار والتخصيص:', 'Configuration Total:') ?></span>
        <strong id="cardTotalCostDisplay"><?= number_format((float)$initPrice, 0) ?> <?= t('ر.س', 'SAR') ?></strong>
      </div>
    </div>

    <div class="card-studio-grid">
      <!-- Customization Controls Panel -->
      <aside class="studio-controls-card">
        <form id="customCardForm">
          <div class="ctrl-block">
            <h4>1. <?= t('النقش بالليزر والبيانات الشخصية', 'Laser Engraving & Identity') ?></h4>
            <div class="form-group">
              <label><?= t('اسم حامل البطاقة (ينقش مباشرة على المجسم 3D)', 'Cardholder Name (Live 3D Engraving)') ?></label>
              <input type="text" id="inpHolderName" name="holder_name" dir="ltr" value="<?= htmlspecialchars($holderDefault) ?>" maxlength="26" required />
            </div>
            <div class="form-row-2">
              <div class="form-group">
                <label><?= t('اسم المؤسسة / البنك', 'Organization / Brand') ?></label>
                <input type="text" id="inpOrgName" name="organization_name" dir="ltr" value="AURELIA PRIVATE" maxlength="22" />
              </div>
              <div class="form-group">
                <label><?= t('فئة العضوية', 'Tier Label') ?></label>
                <input type="text" id="inpCardTitle" name="card_title" dir="ltr" value="SOVEREIGN MEMBER" maxlength="22" />
              </div>
            </div>
          </div>

          <div class="ctrl-block">
            <h4>2. <?= t('اختر من 30 خامة معدنية أساسية (30 Base Alloys)', 'Select from 30 Precious Metal Finishes') ?></h4>
            <div class="alloy-scroll-grid" id="thirtyAlloysGrid">
              <?php foreach ($thirtyAlloys as $idx => $al): ?>
                <button type="button"
                        class="swatch-btn <?= $idx === 0 ? 'active' : '' ?>"
                        data-preset="<?= htmlspecialchars($al['name']) ?>"
                        data-card="<?= htmlspecialchars($al['card']) ?>"
                        data-foil="<?= htmlspecialchars($al['foil']) ?>"
                        data-price="<?= (int)$al['price'] ?>">
                  <span class="swatch-dot" style="background:<?= htmlspecialchars($al['card']) ?>; border-color:<?= htmlspecialchars($al['foil']) ?>;"></span>
                  <span><?= htmlspecialchars($al['name']) ?></span>
                </button>
              <?php endforeach; ?>
            </div>

            <input type="hidden" id="inpMaterialPreset" name="material_preset" value="<?= htmlspecialchars($initPreset) ?>" />
            <input type="hidden" id="inpBasePrice" value="<?= (float)$initPrice ?>" />

            <div class="form-row-2" style="margin-top:0.95rem;">
              <div class="form-group">
                <label><?= t('تخصيص لون المعدن يدوياً', 'Custom Metal Color') ?></label>
                <input type="color" id="inpCardColor" name="card_color" value="<?= htmlspecialchars($initCardColor) ?>" style="height:40px; padding:3px;" />
              </div>
              <div class="form-group">
                <label><?= t('تخصيص لون الليزر يدوياً', 'Custom Laser Foil') ?></label>
                <input type="color" id="inpFoilColor" name="foil_color" value="<?= htmlspecialchars($initFoilColor) ?>" style="height:40px; padding:3px;" />
              </div>
            </div>

            <div class="form-row-2">
              <div class="form-group">
                <label><?= t('تشطيب شريحة EMV', 'EMV Chip Finish') ?></label>
                <select id="inpChipFinish" name="chip_finish">
                  <option value="gold" selected><?= t('ذهبي لامع (24K Gold)', '24K Gold Chip') ?></option>
                  <option value="silver"><?= t('بلاتيني فضي (Platinum)', 'Platinum Silver Chip') ?></option>
                </select>
              </div>
              <div class="form-group">
                <label><?= t('الكمية المطلوبة', 'Quantity') ?></label>
                <input type="number" id="inpQuantity" name="quantity" value="1" min="1" max="50" />
              </div>
            </div>
          </div>

          <button type="submit" class="btn btn-gold btn-block btn-lg">
            <?= t('اعتماد التصميم وإرسال الطلب للخزنة', 'Commission & Save 3D Card') ?>
          </button>
        </form>
      </aside>

      <!-- Real-Time Three.js 3D Metallic Card Stage -->
      <div class="card-webgl-stage">
        <div class="stage-top-tools">
          <button type="button" id="flipCardBtn" class="btn btn-glass btn-sm">
            <?= t('قلب البطاقة (الوجه / الخلف)', 'Flip Card (Front / Back)') ?>
          </button>
          <button type="button" id="toggleAutoSpinBtn" class="btn btn-glass btn-sm">
            <?= t('تدوير تلقائي: مفعّل', 'Auto-Showcase: ON') ?>
          </button>
        </div>

        <div id="card3dMount"></div>

        <div class="stage-bottom-caption">
          <?= t('اسحب لتدوير البطاقة 360° • عجلة الماوس للتقريب • يتحدث النقش المعدني لحظياً أثناء الكتابة', 'Drag to Orbit 360° • Scroll to Zoom • Live Metallic Canvas Engraving') ?>
        </div>
      </div>
    </div>
  </div>
</main>

<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/controls/OrbitControls.js"></script>
<script src="assets/js/card3d.js"></script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
