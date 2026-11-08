<?php
function renderFileUploadComponent($journal, $recordId = null, $existingAttachments = []) {
    global $ALLOWED_FILE_TYPES, $BASE_URL;
    ?>
    <div class="form-group file-upload-component">
        <label for="attachments">Вложения</label>
        <div class="file-upload-area" id="fileUploadArea"><p>Перетащите файлы сюда или выберите их ниже.</p>
        <input type="file" name="attachments[]" id="attachments" multiple accept=".<?= h(implode(',.', $ALLOWED_FILE_TYPES)) ?>" data-max-files="20" data-max-file-size="20971520" data-max-total-size="25165824" aria-describedby="file-help">
        <p id="file-help">Форматы: <?= h(implode(', ', $ALLOWED_FILE_TYPES)) ?>. До 20 файлов, каждый до 20 МБ; общий размер до 24 МБ. Повторная загрузка того же имени добавляет новую версию; прежняя сохраняется.</p></div>
        <p id="file-upload-error" class="form-error" role="alert"></p>
        <div id="filePreview" hidden><h4>Выбранные файлы</h4><ul id="fileList"></ul></div>
        <?php if ($recordId && $existingAttachments): ?><div class="existing-attachments"><h4>Существующие вложения</h4><ul class="attach-list">
        <?php foreach ($existingAttachments as $att): ?><li>
            <a href="<?= h($BASE_URL . '/journals/download.php?id=' . (int)$att['id'] . '&journal=' . urlencode($journal)) ?>" target="_blank" rel="noopener"><?= h($att['orig_name']) ?><?= (int)($att['version'] ?? 1) > 1 ? ' (версия ' . (int)$att['version'] . ')' : '' ?></a>
            <button type="submit" name="delete_attachment" value="<?= (int)$att['id'] ?>" class="btn btn-danger" formnovalidate data-confirm="Удалить вложение?">Удалить</button>
        </li><?php endforeach; ?></ul></div><?php endif; ?>
    </div>
    <script src="<?= h(sdoAssetUrl('js/file-upload.js')) ?>" defer></script>
    <?php
}


