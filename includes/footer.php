<?php
/**
 * Main Site Footer
 */
$footerCredit = getSetting('footer_credit', '© 2026 Jaymie Margaret Tuble');
?>
  <footer class="wrap footer-bar">
    <span><?= e($footerCredit) ?></span>
    <a class="admin-link" href="admin/index.php">Manage portfolio</a>
  </footer>
  <script src="script.js"></script>
</body>
</html>
