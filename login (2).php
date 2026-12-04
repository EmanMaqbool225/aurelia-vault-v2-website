<?php
require_once __DIR__ . '/config/db.php';

if (isset($_GET['demo']) && $_GET['demo'] == '1') {
    $stmt = $pdo->prepare("SELECT id, full_name, membership_tier FROM users WHERE email = ?");
    $stmt->execute(['client@aurelia.swiss']);
    $u = $stmt->fetch();
    if ($u) {
        $_SESSION['user_id'] = (int)$u['id'];
        $_SESSION['user_name'] = $u['full_name'];
        $_SESSION['membership_tier'] = $u['membership_tier'];
        header('Location: studio.php');
        exit;
    }
}

$pageTitle = t('بوابة الأعضاء | AURELIA VAULT', 'Private Client Portal | AURELIA VAULT');
require_once __DIR__ . '/includes/header.php';
?>

<main class="vault-section" style="display:grid; place-items:center;">
  <div class="vault-panel" style="width:100%; max-width:450px;">
    <div style="text-align:center; margin-bottom:1.5rem;">
      <span class="kicker">SOVEREIGN ACCESS</span>
      <h2><?= t('بوابة أعضاء Aurelia Vault', 'Aurelia Private Client Portal') ?></h2>
      <p><?= t('ادخل بضغطة واحدة عبر حساب عضو Sovereign تجريبي جاهز', 'Launch immediately with our pre-configured Sovereign Demo Account') ?></p>
      <a href="login.php?demo=1" class="btn btn-gold btn-block btn-lg" style="margin-top:0.75rem;">
        <?= t('دخول فوري بحساب Demo', 'One-Click Sovereign Demo Login') ?>
      </a>
    </div>

    <div class="divider-line"><span><?= t('أو عبر البريد الإلكتروني', 'or sign in with email') ?></span></div>

    <form id="userLoginForm">
      <div class="form-group">
        <label><?= t('البريد الإلكتروني', 'Private Email') ?></label>
        <input type="email" name="email" dir="ltr" value="client@aurelia.swiss" required />
      </div>
      <div class="form-group">
        <label><?= t('كلمة المرور', 'Passcode') ?></label>
        <input type="password" name="password" dir="ltr" value="demo1234" required />
      </div>
      <button type="submit" class="btn btn-outline-platinum btn-block btn-lg"><?= t('تسجيل الدخول', 'Enter Vault') ?></button>
    </form>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
