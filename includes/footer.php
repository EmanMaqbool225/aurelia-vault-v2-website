  <footer class="site-footer">
    <div class="container-ultra footer-inner">
      <div class="footer-brand">
        <strong class="crest-title" style="font-size:1.55rem; color:#e2b857;">AURELIA VAULT</strong>
        <p><?= t('دار سويسرية متخصصة في تصميم وتصنيع البطاقات المعدنية الفاخرة وبطاقات الهوية الذكية NFC بتقنية المعاينة ثلاثية الأبعاد.', 'Swiss-engineered bespoke metallic payment cards and NFC executive identity studio with real-time WebGL 3D visualization.') ?></p>
      </div>
      <div class="footer-links">
        <div>
          <h4><?= t('الاستوديو والإصدارات', 'Atelier & Editions') ?></h4>
          <a href="studio.php"><?= t('مصمم البطاقات ثلاثي الأبعاد', '3D Metallic Card Configurator') ?></a>
          <a href="editions.php"><?= t('كتالوج المعادن والذهب عيار 24', '24K Gold & Titanium Editions') ?></a>
          <a href="nfc-identity.php"><?= t('تقنية بطاقات الأعمال الذكية NFC', 'Smart NFC Business Identity') ?></a>
        </div>
        <div>
          <h4><?= t('خزنة الأعضاء', 'Private Client Vault') ?></h4>
          <a href="vault.php"><?= t('متابعة تصنيع بطاقاتي', 'Track Card Engraving & Shipping') ?></a>
          <a href="login.php?demo=1"><?= t('تجربة فورية بحساب Demo', 'One-Click Sovereign Demo') ?></a>
        </div>
      </div>
    </div>
    <div class="container-ultra footer-bottom">
      <p>© 2026 Aurelia Vault Zürich AG. <?= t('جميع الحقوق محفوظة.', 'All rights reserved.') ?></p>
    </div>
  </footer>

  <div class="toast" id="toastNotification" role="status" aria-live="polite"></div>
  <script>
    window.APP_LANG = <?= json_encode($LANG) ?>;
  </script>
  <script src="assets/js/app.js"></script>
</body>
</html>
