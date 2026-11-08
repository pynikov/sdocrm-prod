<?php // Close the content and workspace opened by header.php. ?>
</div>
</div>
<div class="app-footer-wrap"><?php require __DIR__.'/includes/footer.php'; ?></div>
<?php require_once __DIR__.'/includes/attribution.php'; echo sdo_attribution_html(!empty($isPrint)?'print':'footer'); ?>
</body></html>
