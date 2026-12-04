<?php
if (!isset($pdo)) {
    require_once __DIR__ . '/../config/db.php';
}
$currentPage = basename($_SERVER['PHP_SELF']);
$isLoggedIn = isset($_SESSION['user_id']);
$userName = $_SESSION['user_name'] ?? '';

$toggleLang = $LANG === 'ar' ? 'en' : 'ar';
$toggleLabel = $LANG === 'ar' ? 'English' : 'العربية';
$queryParams = $_GET;
$queryParams['lang'] = $toggleLang;
$langSwitchUrl = $currentPage . '?' . http_build_query($queryParams);
?>
<!DOCTYPE html>
<html lang="<?= $LANG ?>" dir="<?= $DIR ?>">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($pageTitle ?? 'AURELIA VAULT — 3D Bespoke Metal Card & Identity Atelier') ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="assets/css/style.css" />
</head>
<body>
  <header class="site-header">
    <div class="container-ultra header-inner">
      <a href="index.php" class="brand">
        <span class="brand-crest">A</span>
        <span class="brand-name">
          <strong class="crest-title">AURELIA VAULT</strong>
          <small><?= t('دار البطاقات المعدنية والهوية الذكية 3D', 'Zurich Bespoke 3D Metal Atelier') ?></small>
        </span>
      </a>

      <nav class="main-nav" id="mainNav">
        <a href="index.php" class="<?= $currentPage === 'index.php' ? 'active' : '' ?>"><?= t('الواجهة الرئيسية 3D', '3D Showcase') ?></a>
        <a href="studio.php" class="<?= $currentPage === 'studio.php' ? 'active' : '' ?>"><?= t('استوديو التخصيص 3D', '3D Card Studio') ?></a>
        <a href="editions.php" class="<?= $currentPage === 'editions.php' ? 'active' : '' ?>"><?= t('الإصدارات المعدنية', 'Metal Editions') ?></a>
        <a href="nfc-identity.php" class="<?= $currentPage === 'nfc-identity.php' ? 'active' : '' ?>"><?= t('تقنية NFC الذكية', 'Smart NFC') ?></a>
        <a href="vault.php" class="<?= $currentPage === 'vault.php' ? 'active' : '' ?>"><?= t('خزنتي وطلباتي', 'My Vault') ?></a>
      </nav>

      <div class="header-actions">
        <a href="<?= htmlspecialchars($langSwitchUrl) ?>" class="lang-toggle">
          <span><?= $toggleLabel ?></span>
        </a>

        <?php if ($isLoggedIn): ?>
          <a href="vault.php" class="sovereign-pill">
            <span class="gold-spark"></span>
            <span><?= htmlspecialchars(mb_substr($userName, 0, 18)) ?></span>
          </a>
          <a href="api/auth.php?action=logout" class="btn btn-outline-platinum btn-sm"><?= t('خروج', 'Sign Out') ?></a>
        <?php else: ?>
          <a href="login.php?demo=1" class="btn btn-gold-outline btn-sm"><?= t('دخول تجريبي Demo', 'Demo Vault') ?></a>
          <a href="login.php" class="btn btn-gold btn-sm"><?= t('بوابة الأعضاء', 'Client Portal') ?></a>
        <?php endif; ?>

        <button class="mobile-menu-toggle" id="mobileMenuBtn" aria-label="Menu">
          <span></span><span></span><span></span>
        </button>
      </div>
    </div>
  </header>
