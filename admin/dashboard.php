<?php
require_once __DIR__ . '/../config/db.php';
if (!isset($_SESSION['admin_id'])) { header('Location: login.php'); exit; }

$flashMsg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'update_card_status') {
        $cid = (int)($_POST['card_id'] ?? 0);
        $st  = $_POST['status'] ?? 'in_production';
        if ($cid > 0 && in_array($st, ['in_production', 'engraving', 'dispatched'], true)) {
            $pdo->prepare("UPDATE custom_cards SET status = ? WHERE id = ?")->execute([$st, $cid]);
            $flashMsg = 'تم تحديث حالة تصنيع البطاقة.';
        }
    }
}

$cards = $pdo->query("SELECT * FROM custom_cards ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Aurelia Vault Admin</title>
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&family=IBM+Plex+Sans+Arabic:wght@400;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="../assets/css/style.css" />
</head>
<body>
  <header class="site-header">
    <div class="container-ultra header-inner">
      <div class="brand">
        <span class="brand-crest">A</span>
        <span class="brand-name"><strong class="crest-title">AURELIA ADMIN</strong><small><?= htmlspecialchars($_SESSION['admin_name']) ?></small></span>
      </div>
      <div class="header-actions">
        <a href="../index.php" target="_blank" class="btn btn-outline-platinum btn-sm">Preview Atelier</a>
        <a href="logout.php" class="btn btn-ghost btn-sm">Logout</a>
      </div>
    </div>
  </header>

  <main class="container-ultra" style="padding:2.5rem 1.5rem; display:flex; flex-direction:column; gap:2rem;">
    <?php if ($flashMsg): ?><div class="gold-banner"><?= htmlspecialchars($flashMsg) ?></div><?php endif; ?>

    <section class="vault-panel">
      <h3 style="margin-bottom:1.25rem;">إدارة طلبات تصنيع البطاقات المعدنية (<?= count($cards) ?>)</h3>
      <div class="table-responsive">
        <table class="vault-table">
          <thead>
            <tr><th>المرجع</th><th>الاسم المنقوش</th><th>المؤسسة</th><th>الخامة</th><th>الكمية</th><th>الإجمالي</th><th>تحديث الحالة</th></tr>
          </thead>
          <tbody>
            <?php foreach ($cards as $c): ?>
              <tr>
                <td dir="ltr"><strong><?= htmlspecialchars($c['order_ref']) ?></strong></td>
                <td dir="ltr"><?= htmlspecialchars($c['holder_name']) ?></td>
                <td dir="ltr"><?= htmlspecialchars($c['organization_name']) ?></td>
                <td><?= htmlspecialchars($c['material_preset']) ?></td>
                <td><?= (int)$c['quantity'] ?></td>
                <td><?= number_format((float)$c['total_price'], 0) ?> SAR</td>
                <td>
                  <form method="POST" style="display:flex; gap:0.4rem;">
                    <input type="hidden" name="action" value="update_card_status" />
                    <input type="hidden" name="card_id" value="<?= (int)$c['id'] ?>" />
                    <select name="status" onchange="this.form.submit()" style="padding:0.3rem 0.5rem; font-size:0.82rem;">
                      <option value="in_production" <?= $c['status'] === 'in_production' ? 'selected' : '' ?>>In Production</option>
                      <option value="engraving" <?= $c['status'] === 'engraving' ? 'selected' : '' ?>>Laser Engraving</option>
                      <option value="dispatched" <?= $c['status'] === 'dispatched' ? 'selected' : '' ?>>Dispatched</option>
                    </select>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </section>
  </main>
</body>
</html>
