<footer class="app-footer">
<div><p><?= h(appSetting('organization_name')) ?> · <?= h(appSetting('app_name')) ?></p><?php if(appSetting('organization_contacts')!==''): ?><p class="footer-contacts"><?= nl2br(h(appSetting('organization_contacts'))) ?></p><?php endif; ?></div>
<?php if(appSetting('footer_text')!==''): ?><p><?= nl2br(h(appSetting('footer_text'))) ?></p><?php else: ?><p><?= date('Y') ?></p><?php endif; ?>
</footer>
