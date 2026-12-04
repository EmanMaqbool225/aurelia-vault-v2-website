<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = t('الإصدارات المعدنية الفاخرة | AURELIA VAULT', 'Precious Metal Editions | AURELIA VAULT');
$editions = $pdo->query("SELECT * FROM card_editions ORDER BY id ASC")->fetchAll();
require_once __DIR__ . '/includes/header.php';
?>

<main class="vault-section">
  <div class="container-ultra">
    <div class="section-head-flex">
      <div>
        <span class="kicker"><?= t('مواصفات التصنيع السويسري', 'SWISS METALLURGY') ?></span>
        <h1><?= t('مجموعة البطاقات المعدنية الفاخرة', 'Bespoke Precious Metal Card Editions') ?></h1>
      </div>
      <a href="studio.php" class="btn btn-gold"><?= t('افتح استوديو 3D (30 خامة)', 'Launch 3D Studio (30 Metals)') ?></a>
    </div>

    <div class="editions-grid-4">
      <?php foreach ($editions as $ed):
        $eName = $LANG === 'en' ? $ed['name_en'] : $ed['name_ar'];
        $eMat  = $LANG === 'en' ? $ed['material_en'] : $ed['material_ar'];
        $ePerk = $LANG === 'en' ? $ed['perks_en'] : $ed['perks_ar'];
      ?>
        <article class="edition-card">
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
            <span class="weight-tag" dir="ltr"><?= (int)$ed['weight_grams'] ?>g SOLID</span>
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
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
