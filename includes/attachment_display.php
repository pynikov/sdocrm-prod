<?php
require_once __DIR__ . '/document_service.php';
/**
 * Универсальный компонент для отображения вложений в списках журналов
 * 
 * @param PDO $pdo - подключение к базе данных
 * @param string $journal - название журнала (appeals, incoming, outgoing, etc.)
 * @param int $recordId - ID записи
 * @return string HTML код для отображения вложений
 */
function renderAttachmentColumn($pdo, $journal, $recordId) {
    // Получение вложений для записи
    $attachStmt = $pdo->prepare("SELECT id, orig_name, stored_name FROM attachments WHERE journal=? AND record_id=? ORDER BY orig_name");
    $attachStmt->execute([$journal, $recordId]);
    $attachments = $attachStmt->fetchAll();
    
    if (empty($attachments)) {
        return "-";
    }
    
    $attachCount = count($attachments);
    $html = "<div class='attachment-dropdown'>";
    $dropdownId = 'attachments-' . preg_replace('/[^a-z_]/', '', $journal) . '-' . (int)$recordId;
    $html .= "<button type='button' class='attachment-btn' onclick='sdoToggleAttachments(this)' aria-controls='$dropdownId' aria-expanded='false' title='Вложений: $attachCount'>📎 $attachCount</button>";
    $html .= "<div class='attachment-list' id='$dropdownId' popover='auto' aria-label='Вложения документа'>";
    
    foreach ($attachments as $att) {
        $fileName = htmlspecialchars($att['orig_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $health = sdoAttachmentHealth($journal, $att['stored_name']);
        $status = htmlspecialchars($health['label'],ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');
        $html .= "<div class='attachment-item'>";
        $url = htmlspecialchars('download.php?' . http_build_query(['id'=>(int)$att['id'],'journal'=>$journal]),ENT_QUOTES,'UTF-8');
        $html .= "<a href='$url' title='Скачать файл'>📄 $fileName</a>";
        $html .= $health['warning'] ? "<strong class='attachment-warning'>$status</strong>" : "<small>$status</small>";
        $html .= "</div>";
    }
    
    $html .= "</div>";
    $html .= "</div>";
    
    return $html;
}

/**
 * Добавляет CSS и JavaScript для работы с вложениями
 * Вызывать один раз в конце страницы
 */
function renderAttachmentAssets() {
    ?>
<script>
function sdoToggleAttachments(button) {
    var dropdown = document.getElementById(button.getAttribute('aria-controls'));
    if (!dropdown) return;
    var nativePopover = typeof dropdown.showPopover === 'function';
    var isVisible = nativePopover ? dropdown.matches(':popover-open') : dropdown.style.display !== 'none';
    sdoCloseAttachmentMenus();
    if (isVisible) return;
    // Native popovers live in the browser top layer and cannot be clipped by table scrolling.
    var rect = button.getBoundingClientRect();
    var width = Math.min(320, window.innerWidth - 24);
    var height = Math.min(300, Math.max(120, window.innerHeight - 40));
    dropdown.style.position = 'fixed';
    dropdown.style.left = Math.max(12, Math.min(rect.left, window.innerWidth - width - 12)) + 'px';
    dropdown.style.top = Math.max(12, Math.min(rect.bottom + 6, window.innerHeight - height - 12)) + 'px';
    dropdown.style.right = 'auto';
    dropdown.style.margin = '0';
    dropdown.style.width = width + 'px';
    dropdown.style.minWidth = '0';
    dropdown.style.maxHeight = height + 'px';
    dropdown.style.overflowY = 'auto';
    if (nativePopover) dropdown.showPopover();
    else { document.body.appendChild(dropdown); dropdown.style.display = 'block'; }
    button.setAttribute('aria-expanded','true');
}
function sdoCloseAttachmentMenus() {
    document.querySelectorAll('.attachment-list').forEach(function(dropdown) {
        if (typeof dropdown.hidePopover === 'function') { if (dropdown.matches(':popover-open')) dropdown.hidePopover(); }
        else dropdown.style.display = 'none';
    });
    document.querySelectorAll('.attachment-btn[aria-controls]').forEach(function(button){button.setAttribute('aria-expanded','false');});
}
document.querySelectorAll('.attachment-list').forEach(function(dropdown){
    if (typeof dropdown.showPopover !== 'function') dropdown.style.display = 'none';
    else dropdown.addEventListener('toggle',function(event){var button=document.querySelector('[aria-controls="'+dropdown.id+'"]');if(button)button.setAttribute('aria-expanded',event.newState==='open'?'true':'false');});
});
document.addEventListener('click', function(e) {
    if (!e.target.closest('.attachment-dropdown') && !e.target.closest('.attachment-list')) sdoCloseAttachmentMenus();
});
document.addEventListener('keydown',function(event){if(event.key==='Escape')sdoCloseAttachmentMenus();});
window.addEventListener('resize',sdoCloseAttachmentMenus);
document.addEventListener('scroll',function(event){if(!(event.target instanceof Element && event.target.closest('.attachment-list')))sdoCloseAttachmentMenus();},true);
</script>
    <?php
}
?>
