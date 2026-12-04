<?php
require_once __DIR__ . '/config/db.php';
$pageTitle = t('خزنتي وطلبات التصنيع | AURELIA VAULT', 'My Sovereign Vault | AURELIA VAULT');

$cards = $pdo->query("SELECT * FROM custom_cards ORDER BY id DESC LIMIT 25")->fetchAll();
require_once __DIR__ . '/includes/header.php';
?>

<main class="vault-section">
  <div class="container-ultra">
    <div class="section-head-flex">
      <div>
        <span class="kicker"><?= t('سجل التصنيع والشحن', 'BESPOKE MANUFACTURING LEDGER') ?></span>
        <h1><?= t('بطاقاتي المخصصة في الخزنة', 'Commissioned 3D Metal Cards') ?> (<?= count($cards) ?>)</h1>
      </div>
      <a href="studio.php" class="btn btn-gold">+ <?= t('تصميم بطاقة جديدة 3D', 'Design New 3D Card') ?></a>
    </div>

    <div class="vault-panel">
      <div class="table-responsive">
        <table class="vault-table">
          <thead>
            <tr>
              <th><?= t('رقم المرجع', 'Order Ref') ?></th>
              <th><?= t('الاسم المنقوش', 'Engraved Name') ?></th>
              <th><?= t('المؤسسة', 'Organization') ?></th>
              <th><?= t('السبيكة المعدنية', 'Metal Alloy') ?></th>
              <th><?= t('الكمية', 'Qty') ?></th>
              <th><?= t('الإجمالي', 'Total') ?></th>
              <th><?= t('حالة التصنيع', 'Status') ?></th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($cards as $c): ?>
              <tr>
                <td dir="ltr"><strong><?= htmlspecialchars($c['order_ref']) ?></strong></td>
                <td dir="ltr"><strong><?= htmlspecialchars($c['holder_name']) ?></strong></td>
                <td dir="ltr"><?= htmlspecialchars($c['organization_name']) ?></td>
                <td>
                  <span style="display:inline-flex; align-items:center; gap:6px;">
                    <span style="width:14px; height:14px; border-radius:50%; background:<?= htmlspecialchars($c['card_color']) ?>; border:1px solid #e2b857;"></span>
                    <?= htmlspecialchars($c['material_preset']) ?>
                  </span>
                </td>
                <td><?= (int)$c['quantity'] ?></td>
                <td><strong><?= number_format((float)$c['total_price'], 0) ?> <?= t('ر.س', 'SAR') ?></strong></td>
                <td><span class="gold-badge"><?= strtoupper(htmlspecialchars($c['status'])) ?></span></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
