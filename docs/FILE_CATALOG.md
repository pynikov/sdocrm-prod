# Полный каталог файлов SDOCRM 0.2.0

**Файлы: 383. Каталоги: 25.** Каждый файл перечислен один раз; раскройте нужную папку.

[Структура](STRUCTURE.md) · [Машинный реестр](REPOSITORY_INVENTORY.json) · [Документация](INDEX.md)

Учитываются Git-tracked файлы и неигнорируемые новые файлы рабочей копии. .git, секретные подключения, установочное состояние, рабочие данные, архивы выпуска и зависимости исключены правилами Git и явным списком приватных/runtime-путей генератора. Сам генерируемый реестр и его два Markdown-представления учитываются в количествах, но имеют size_bytes/sha256=null, чтобы избежать самоссылочных сумм. SHA-256 остальных файлов считается по точным байтам, без нормализации.

<details>
<summary><strong>Корневые файлы</strong> — 30 файлов</summary>

<table width="100%"><thead><tr><th align="left">Файл</th><th align="left">Назначение</th><th align="left">Тип</th></tr></thead><tbody>
<tr><td><a href="../.editorconfig"><code>.editorconfig</code></a></td><td>Единые кодировка, окончания строк и пробелы.</td><td>TEXT</td></tr>
<tr><td><a href="../.gitattributes"><code>.gitattributes</code></a></td><td>Сохраняет точные байты файлов Git, включая подписанный код, без преобразования окончаний строк.</td><td>TEXT</td></tr>
<tr><td><a href="../.gitignore"><code>.gitignore</code></a></td><td>Исключает подключения, рабочие вложения, логи, резервные копии, установочные состояния и закрытые ключи.</td><td>TEXT</td></tr>
<tr><td><a href="../.htaccess"><code>.htaccess</code></a></td><td>Закрывает служебные каталоги и файлы Apache, сохраняя доступ к рабочим страницам и установщику.</td><td>TEXT</td></tr>
<tr><td><a href="../.user.ini"><code>.user.ini</code></a></td><td>Задаёт локальные параметры PHP для развёртывания на совместимом хостинге.</td><td>INI</td></tr>
<tr><td><a href="../CHANGELOG.md"><code>CHANGELOG.md</code></a></td><td>История изменений продукта по выпускам.</td><td>MD</td></tr>
<tr><td><a href="../INSTALL.html"><code>INSTALL.html</code></a></td><td>Самостоятельная инструкция установки через панель хостинга и браузерный мастер.</td><td>HTML</td></tr>
<tr><td><a href="../LICENSE"><code>LICENSE</code></a></td><td>Условия лицензии исходного кода и распространения продукта.</td><td>TEXT</td></tr>
<tr><td><a href="../NOTICE"><code>NOTICE</code></a></td><td>Уведомление об авторстве WDSR и обязательном сохранении указания автора.</td><td>TEXT</td></tr>
<tr><td><a href="../README.md"><code>README.md</code></a></td><td>Обзор документооборота, основных сценариев, семи журналов, демонстрации и установки.</td><td>MD</td></tr>
<tr><td><a href="../VERSION"><code>VERSION</code></a></td><td>Содержит версию продукта, которую читает сборщик архивов.</td><td>TEXT</td></tr>
<tr><td><a href="../archive.php"><code>archive.php</code></a></td><td>Показывает документы семи архивов и их версии файлов; администратор переносит или возвращает целый год атомарно.</td><td>PHP</td></tr>
<tr><td><a href="../auth.php"><code>auth.php</code></a></td><td>Проверяет актуальную сессию и роли; блокирует отложенные записи при отзыве прав или сессии.</td><td>PHP</td></tr>
<tr><td><a href="../backup_db.php"><code>backup_db.php</code></a></td><td>CLI или защищённый административный POST для SQL-копии подключённой базы.</td><td>PHP</td></tr>
<tr><td><a href="../backup_files.php"><code>backup_files.php</code></a></td><td>CLI или защищённый административный POST для ZIP-копии вложений.</td><td>PHP</td></tr>
<tr><td><a href="../db.php"><code>db.php</code></a></td><td>Подключает защиту, внешнюю конфигурацию PDO, границу демонстрации и настройки организации; направляет свежую установку к мастеру.</td><td>PHP</td></tr>
<tr><td><a href="../download-release.php"><code>download-release.php</code></a></td><td>Выдаёт проверенный по SHA-256 hosting ZIP только в публичной синтетической демонстрации.</td><td>PHP</td></tr>
<tr><td><a href="../footer.php"><code>footer.php</code></a></td><td>Закрывает рабочий контейнер и оболочку страницы, подключает общий футер.</td><td>PHP</td></tr>
<tr><td><a href="../functions.php"><code>functions.php</code></a></td><td>Записывает аудит действий в audit_log и проверяет ссылки документов на удаляемые справочники.</td><td>PHP</td></tr>
<tr><td><a href="../header.php"><code>header.php</code></a></td><td>Формирует общий HTML-каркас, боковую навигацию, контекст организации и подключение общих стилей и сценариев.</td><td>PHP</td></tr>
<tr><td><a href="../help.html"><code>help.html</code></a></td><td>Публичное пользовательское руководство: роли, семь журналов, документы, файлы, задачи, архив и администрирование.</td><td>HTML</td></tr>
<tr><td><a href="../helpers.php"><code>helpers.php</code></a></td><td>Вычисляет контрастный цвет текста для цветного статуса документа.</td><td>PHP</td></tr>
<tr><td><a href="../index.php"><code>index.php</code></a></td><td>Рабочий стол: статистика журналов, внимание к срокам, последние документы, распределение статусов и личный календарь.</td><td>PHP</td></tr>
<tr><td><a href="../install.php"><code>install.php</code></a></td><td>Вход в браузерный мастер свежей установки с ранней проверкой PHP, обязательным авторством и перенаправлением после POST.</td><td>PHP</td></tr>
<tr><td><a href="../login.php"><code>login.php</code></a></td><td>Вход по логину и паролю, ограничение попыток и новый токен сессии; отдельный вход по ролям синтетической демонстрации.</td><td>PHP</td></tr>
<tr><td><a href="../logout.php"><code>logout.php</code></a></td><td>Завершает пользовательскую сессию через защищённый запрос.</td><td>PHP</td></tr>
<tr><td><a href="../robots.txt"><code>robots.txt</code></a></td><td>Правила обхода канонической публичной страницы и закрытых рабочих маршрутов.</td><td>TXT</td></tr>
<tr><td><a href="../script.js"><code>script.js</code></a></td><td>Управляет мобильной навигацией, фокусом, закрытием окон и прокручиваемыми таблицами.</td><td>JS</td></tr>
<tr><td><a href="../sitemap.xml"><code>sitemap.xml</code></a></td><td>Карта единственной публичной страницы для поисковых систем.</td><td>XML</td></tr>
<tr><td><a href="../style.css"><code>style.css</code></a></td><td>Общее адаптивное оформление рабочего стола, журналов, форм, администрирования и печати.</td><td>CSS</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>.github/workflows/</strong> — 2 файла</summary>

<table width="100%"><thead><tr><th align="left">Файл</th><th align="left">Назначение</th><th align="left">Тип</th></tr></thead><tbody>
<tr><td><a href="../.github/workflows/documentation.yml"><code>.github/workflows/documentation.yml</code></a></td><td>Сценарий GitHub Actions «documentation.yml»: ссылки и схемы документации, подпись исходников и локальные PHP/Node-проверки.</td><td>YML</td></tr>
<tr><td><a href="../.github/workflows/publication.yml"><code>.github/workflows/publication.yml</code></a></td><td>Проверка всей доступной истории и публикуемых файлов на секреты.</td><td>YML</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>admin/</strong> — 12 файлов</summary>

<table width="100%"><thead><tr><th align="left">Файл</th><th align="left">Назначение</th><th align="left">Тип</th></tr></thead><tbody>
<tr><td><a href="../admin/audit_log.php"><code>admin/audit_log.php</code></a></td><td>Административный просмотр и фильтрация журнала действий по пользователю, действию и датам.</td><td>PHP</td></tr>
<tr><td><a href="../admin/backup.php"><code>admin/backup.php</code></a></td><td>Создаёт полную SQL+project+uploads ZIP-копию и показывает ссылку скачивания.</td><td>PHP</td></tr>
<tr><td><a href="../admin/counterparties.php"><code>admin/counterparties.php</code></a></td><td>Административный список контрагентов; удаление блокируется при ссылках из документов и архивов.</td><td>PHP</td></tr>
<tr><td><a href="../admin/counterparty_form.php"><code>admin/counterparty_form.php</code></a></td><td>Создание и изменение названия, ИНН и контактов контрагента с проверкой снимка и дубликата.</td><td>PHP</td></tr>
<tr><td><a href="../admin/download.php"><code>admin/download.php</code></a></td><td>Защищённое административное скачивание сохранённой резервной копии без удаления после выдачи.</td><td>PHP</td></tr>
<tr><td><a href="../admin/index.php"><code>admin/index.php</code></a></td><td>Административный обзор пользователей, справочников, настроек, резервного копирования и истории.</td><td>PHP</td></tr>
<tr><td><a href="../admin/responsible_form.php"><code>admin/responsible_form.php</code></a></td><td>Создание и изменение исполнителя, должности, контактов и active/inactive с проверкой снимка.</td><td>PHP</td></tr>
<tr><td><a href="../admin/responsibles.php"><code>admin/responsibles.php</code></a></td><td>Административный список исполнителей с контактами и состоянием; проверяет ссылки перед удалением.</td><td>PHP</td></tr>
<tr><td><a href="../admin/settings.php"><code>admin/settings.php</code></a></td><td>Настройка организации, подписей и порядка меню, названий журналов и постраничного лимита.</td><td>PHP</td></tr>
<tr><td><a href="../admin/statuses.php"><code>admin/statuses.php</code></a></td><td>Управляет названием, цветом и отдельным признаком завершения статуса с защитой устаревшей формы.</td><td>PHP</td></tr>
<tr><td><a href="../admin/user_form.php"><code>admin/user_form.php</code></a></td><td>Создание и изменение учётной записи, роли и пароля; защита от устаревшего изменения.</td><td>PHP</td></tr>
<tr><td><a href="../admin/users.php"><code>admin/users.php</code></a></td><td>Список пользователей и безопасное удаление с сохранением исторических ссылок и защитой последнего администратора.</td><td>PHP</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>api/</strong> — 3 файла</summary>

<table width="100%"><thead><tr><th align="left">Файл</th><th align="left">Назначение</th><th align="left">Тип</th></tr></thead><tbody>
<tr><td><a href="../api/add_counterparty.php"><code>api/add_counterparty.php</code></a></td><td>Защищённое быстрое добавление контрагента из формы документа с проверкой дубликата имени.</td><td>PHP</td></tr>
<tr><td><a href="../api/add_responsible.php"><code>api/add_responsible.php</code></a></td><td>Защищённое быстрое добавление исполнителя с должностью, контактами и состоянием active/inactive.</td><td>PHP</td></tr>
<tr><td><a href="../api/calendar.php"><code>api/calendar.php</code></a></td><td>JSON CRUD личных задач с фильтром месяца, проверкой владельца и revision-защитой параллельного изменения.</td><td>PHP</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>assets/</strong> — 1 файл</summary>

<table width="100%"><thead><tr><th align="left">Файл</th><th align="left">Назначение</th><th align="left">Тип</th></tr></thead><tbody>
<tr><td><a href="../assets/sdocrm-mark.svg"><code>assets/sdocrm-mark.svg</code></a></td><td>Локальный знак SDOCRM для шапки и иллюстрации публичного руководства.</td><td>SVG</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>bin/</strong> — 6 файлов</summary>

<table width="100%"><thead><tr><th align="left">Файл</th><th align="left">Назначение</th><th align="left">Тип</th></tr></thead><tbody>
<tr><td><a href="../bin/build-release.py"><code>bin/build-release.py</code></a></td><td>Детерминированно собирает source и hosting ZIP по разрешённым путям и исключает рабочие данные и секреты.</td><td>PY</td></tr>
<tr><td><a href="../bin/check.php"><code>bin/check.php</code></a></td><td>CLI-диагностика версии PHP, расширений, схемы, часового пояса и пределов загрузки.</td><td>PHP</td></tr>
<tr><td><a href="../bin/docs-inventory.py"><code>bin/docs-inventory.py</code></a></td><td>Пересчитывает полный каталог файлов, каталоги папок и SHA-256 реестр; --check проверяет воспроизводимость документов.</td><td>PY</td></tr>
<tr><td><a href="../bin/install.php"><code>bin/install.php</code></a></td><td>CLI-инициализация пустой MySQL-базы, собственного администратора и справочников под общей блокировкой установщиков.</td><td>PHP</td></tr>
<tr><td><a href="../bin/migrate.php"><code>bin/migrate.php</code></a></td><td>CLI-запуск контролируемой добавочной миграции существующей установки.</td><td>PHP</td></tr>
<tr><td><a href="../bin/seed-demo.php"><code>bin/seed-demo.php</code></a></td><td>Инициализирует отдельную синтетическую публичную демонстрацию и её аккаунты; проверяет допустимую пустую базу.</td><td>PHP</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>config/</strong> — 3 файла</summary>

<table width="100%"><thead><tr><th align="left">Файл</th><th align="left">Назначение</th><th align="left">Тип</th></tr></thead><tbody>
<tr><td><a href="../config/.htaccess"><code>config/.htaccess</code></a></td><td>Запрещает HTTP-доступ к файлам настройки Apache.</td><td>TEXT</td></tr>
<tr><td><a href="../config/database.example.php"><code>config/database.example.php</code></a></td><td>Шаблон PDO и внешней приватной конфигурации; проверяет URL, хранилище, часовой пояс и флаги демонстрации.</td><td>PHP</td></tr>
<tr><td><a href="../config/private.example.php"><code>config/private.example.php</code></a></td><td>Образец внешней приватной конфигурации без действующих секретов.</td><td>PHP</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>css/</strong> — 4 файла</summary>

<table width="100%"><thead><tr><th align="left">Файл</th><th align="left">Назначение</th><th align="left">Тип</th></tr></thead><tbody>
<tr><td><a href="../css/attribution.css"><code>css/attribution.css</code></a></td><td>Оформление обязательной подписи автора в рабочих страницах, входе и установщике.</td><td>CSS</td></tr>
<tr><td><a href="../css/calendar.css"><code>css/calendar.css</code></a></td><td>Оформление месячной сетки, задач и диалога календаря.</td><td>CSS</td></tr>
<tr><td><a href="../css/help.css"><code>css/help.css</code></a></td><td>Общий адаптивный стиль руководств трёх CRM: шапка, содержание, разделы, поиск и подвал.</td><td>CSS</td></tr>
<tr><td><a href="../css/installer.css"><code>css/installer.css</code></a></td><td>Самостоятельное адаптивное оформление шагов и форм браузерной установки.</td><td>CSS</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>deploy/</strong> — 1 файл</summary>

<table width="100%"><thead><tr><th align="left">Файл</th><th align="left">Назначение</th><th align="left">Тип</th></tr></thead><tbody>
<tr><td><a href="../deploy/attribution-prepend.php.example"><code>deploy/attribution-prepend.php.example</code></a></td><td>Пример серверного auto_prepend_file для ранней проверки авторства до обработки PHP-страницы.</td><td>EXAMPLE</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>docs/</strong> — 25 файлов</summary>

<table width="100%"><thead><tr><th align="left">Файл</th><th align="left">Назначение</th><th align="left">Тип</th></tr></thead><tbody>
<tr><td><a href="../docs/API.md"><code>docs/API.md</code></a></td><td>Контракты внутренних JSON и файловых HTTP-маршрутов, аутентификация, CSRF и коды ошибок.</td><td>MD</td></tr>
<tr><td><a href="../docs/ATTRIBUTION.md"><code>docs/ATTRIBUTION.md</code></a></td><td>Техническая проверка авторства, подписи и правила изменения защищённых файлов.</td><td>MD</td></tr>
<tr><td><a href="../docs/DATA_MODEL.md"><code>docs/DATA_MODEL.md</code></a></td><td>Полная схема25 таблиц, поля, SQL-ограничения, связи и правила жизненного цикла документов.</td><td>MD</td></tr>
<tr><td><a href="../docs/DEMO.md"><code>docs/DEMO.md</code></a></td><td>Синтетическая демонстрация: роли, граница read-only, наполнение и отдельная база.</td><td>MD</td></tr>
<tr><td><a href="../docs/FILE_CATALOG.md"><code>docs/FILE_CATALOG.md</code></a></td><td>Полный сгруппированный каталог назначения каждого файла репозитория.</td><td>MD</td></tr>
<tr><td><a href="../docs/HOSTING-README.md"><code>docs/HOSTING-README.md</code></a></td><td>Краткая инструкция владельцу готового hosting ZIP: подготовка домена, запуск мастера, приватные файлы и обслуживание.</td><td>MD</td></tr>
<tr><td><a href="../docs/INDEX.md"><code>docs/INDEX.md</code></a></td><td>Основная навигация по пользовательской, эксплуатационной и технической документации продукта.</td><td>MD</td></tr>
<tr><td><a href="../docs/INSTALL.md"><code>docs/INSTALL.md</code></a></td><td>Установка на выделенный Linux/PHP/MySQL-домен, требования и безопасное восстановление прерванного мастера.</td><td>MD</td></tr>
<tr><td><a href="../docs/OPERATIONS.md"><code>docs/OPERATIONS.md</code></a></td><td>Эксплуатация, резервное копирование, восстановление, миграции и параметры хостинга.</td><td>MD</td></tr>
<tr><td><a href="../docs/PUBLIC_ENTRY.md"><code>docs/PUBLIC_ENTRY.md</code></a></td><td>Прямые адреса, единое оформление и безопасная индексация публичного входа.</td><td>MD</td></tr>
<tr><td><a href="../docs/README.md"><code>docs/README.md</code></a></td><td>Короткий переход к основному указателю документации INDEX.md.</td><td>MD</td></tr>
<tr><td><a href="../docs/RELEASE-0.2.0.md"><code>docs/RELEASE-0.2.0.md</code></a></td><td>Состав и изменения выпуска0.2.0, установка и ограничения.</td><td>MD</td></tr>
<tr><td><a href="../docs/RELEASE.md"><code>docs/RELEASE.md</code></a></td><td>Постоянная процедура сборки, подписи, проверки и публикации архивов выпуска.</td><td>MD</td></tr>
<tr><td><a href="../docs/REPOSITORY_INVENTORY.json"><code>docs/REPOSITORY_INVENTORY.json</code></a></td><td>Машинный список файлов, размеров, SHA-256 и каталогов без самоссылочных контрольных сумм.</td><td>JSON</td></tr>
<tr><td><a href="../docs/ROADMAP.md"><code>docs/ROADMAP.md</code></a></td><td>План развития с разделением реализованного поведения и будущих возможностей.</td><td>MD</td></tr>
<tr><td><a href="../docs/ROLES.md"><code>docs/ROLES.md</code></a></td><td>Матрица observer/editor/admin, личные данные и ограничения публичной демонстрации.</td><td>MD</td></tr>
<tr><td><a href="../docs/SCREENSHOTS.md"><code>docs/SCREENSHOTS.md</code></a></td><td>Галерея реальных экранов и ссылки на сохранённые снимки интерфейса.</td><td>MD</td></tr>
<tr><td><a href="../docs/SECURITY.md"><code>docs/SECURITY.md</code></a></td><td>Границы безопасности: роли, сессии, приватные файлы, подпись и эксплуатационные обязанности.</td><td>MD</td></tr>
<tr><td><a href="../docs/STRUCTURE.md"><code>docs/STRUCTURE.md</code></a></td><td>Все каталоги с прямыми и рекурсивными количествами файлов и папок.</td><td>MD</td></tr>
<tr><td><a href="../docs/SUPPLY.md"><code>docs/SUPPLY.md</code></a></td><td>Состав репозитория и архивов, исключение секретов и рабочих данных, воспроизводимость поставки.</td><td>MD</td></tr>
<tr><td><a href="../docs/THIRD_PARTY_GRAPHICS.md"><code>docs/THIRD_PARTY_GRAPHICS.md</code></a></td><td>Происхождение оригинальных логотипов технологий, лицензия Devicon и ссылки на сохранённые источники.</td><td>MD</td></tr>
<tr><td><a href="../docs/UI_MAP.md"><code>docs/UI_MAP.md</code></a></td><td>Карта экранов, действий и переходов рабочего интерфейса и установки.</td><td>MD</td></tr>
<tr><td><a href="../docs/USER_GUIDE.md"><code>docs/USER_GUIDE.md</code></a></td><td>Руководство «Работа с документами SDOCRM».</td><td>MD</td></tr>
<tr><td><a href="../docs/apache.conf.example"><code>docs/apache.conf.example</code></a></td><td>Пример Apache virtual host с закрытием служебных путей.</td><td>EXAMPLE</td></tr>
<tr><td><a href="../docs/nginx-location.conf.example"><code>docs/nginx-location.conf.example</code></a></td><td>Пример Nginx locations для PHP, загрузок и запрета служебных каталогов.</td><td>EXAMPLE</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>docs/assets/</strong> — 7 файлов</summary>

<table width="100%"><thead><tr><th align="left">Файл</th><th align="left">Назначение</th><th align="left">Тип</th></tr></thead><tbody>
<tr><td><a href="../docs/assets/data-overview.svg"><code>docs/assets/data-overview.svg</code></a></td><td>Векторная схема «Обзор модели данных» для документации.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/product-mark.svg"><code>docs/assets/product-mark.svg</code></a></td><td>Векторная схема «SDOCRM — документы в порядке» для документации.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/product.svg"><code>docs/assets/product.svg</code></a></td><td>Векторная схема «Продукт и рабочие пространства» для документации.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/server.svg"><code>docs/assets/server.svg</code></a></td><td>Векторная схема «Сервер и границы хранения» для документации.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/structure.svg"><code>docs/assets/structure.svg</code></a></td><td>Векторная схема «Устройство репозитория» для документации.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/technologies.svg"><code>docs/assets/technologies.svg</code></a></td><td>Векторная схема «Технологии приложения и разработки» для документации.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/workflow.svg"><code>docs/assets/workflow.svg</code></a></td><td>Векторная схема «Рабочий путь документа» для документации.</td><td>SVG</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>docs/assets/menu/</strong> — 32 файла</summary>

<table width="100%"><thead><tr><th align="left">Файл</th><th align="left">Назначение</th><th align="left">Тип</th></tr></thead><tbody>
<tr><td><a href="../docs/assets/menu/01-mobile.svg"><code>docs/assets/menu/01-mobile.svg</code></a></td><td>Векторная схема «📌 Обзор» для документации.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/01.svg"><code>docs/assets/menu/01.svg</code></a></td><td>Векторная схема «📌 Обзор» для документации.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/02-mobile.svg"><code>docs/assets/menu/02-mobile.svg</code></a></td><td>Векторная схема «🔑 Демо» для документации.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/02.svg"><code>docs/assets/menu/02.svg</code></a></td><td>Векторная схема «🔑 Демо» для документации.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/03-mobile.svg"><code>docs/assets/menu/03-mobile.svg</code></a></td><td>Векторная схема «🛠️ Установка» для документации.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/03.svg"><code>docs/assets/menu/03.svg</code></a></td><td>Векторная схема «🛠️ Установка» для документации.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/04-mobile.svg"><code>docs/assets/menu/04-mobile.svg</code></a></td><td>Векторная схема «💻 Экраны» для документации.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/04.svg"><code>docs/assets/menu/04.svg</code></a></td><td>Векторная схема «💻 Экраны» для документации.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/05-mobile.svg"><code>docs/assets/menu/05-mobile.svg</code></a></td><td>Векторная схема «🧭 Архитектура» для документации.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/05.svg"><code>docs/assets/menu/05.svg</code></a></td><td>Векторная схема «🧭 Архитектура» для документации.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/06-mobile.svg"><code>docs/assets/menu/06-mobile.svg</code></a></td><td>Векторная схема «📂 Структура» для документации.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/06.svg"><code>docs/assets/menu/06.svg</code></a></td><td>Векторная схема «📂 Структура» для документации.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/07-mobile.svg"><code>docs/assets/menu/07-mobile.svg</code></a></td><td>Векторная схема «🌐 Публичная часть» для документации.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/07.svg"><code>docs/assets/menu/07.svg</code></a></td><td>Векторная схема «🌐 Публичная часть» для документации.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/08-mobile.svg"><code>docs/assets/menu/08-mobile.svg</code></a></td><td>Векторная схема «👥 Кабинеты» для документации.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/08.svg"><code>docs/assets/menu/08.svg</code></a></td><td>Векторная схема «👥 Кабинеты» для документации.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/09-mobile.svg"><code>docs/assets/menu/09-mobile.svg</code></a></td><td>Векторная схема «🔐 Управление» для документации.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/09.svg"><code>docs/assets/menu/09.svg</code></a></td><td>Векторная схема «🔐 Управление» для документации.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/10-mobile.svg"><code>docs/assets/menu/10-mobile.svg</code></a></td><td>Векторная схема «🔧 Компоненты» для документации.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/10.svg"><code>docs/assets/menu/10.svg</code></a></td><td>Векторная схема «🔧 Компоненты» для документации.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/11-mobile.svg"><code>docs/assets/menu/11-mobile.svg</code></a></td><td>Векторная схема «🧰 Технологии» для документации.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/11.svg"><code>docs/assets/menu/11.svg</code></a></td><td>Векторная схема «🧰 Технологии» для документации.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/12-mobile.svg"><code>docs/assets/menu/12-mobile.svg</code></a></td><td>Векторная схема «💾 Данные» для документации.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/12.svg"><code>docs/assets/menu/12.svg</code></a></td><td>Векторная схема «💾 Данные» для документации.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/13-mobile.svg"><code>docs/assets/menu/13-mobile.svg</code></a></td><td>Векторная схема «🕘 История» для документации.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/13.svg"><code>docs/assets/menu/13.svg</code></a></td><td>Векторная схема «🕘 История» для документации.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/14-mobile.svg"><code>docs/assets/menu/14-mobile.svg</code></a></td><td>Векторная схема «📚 Документация» для документации.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/14.svg"><code>docs/assets/menu/14.svg</code></a></td><td>Векторная схема «📚 Документация» для документации.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/15-mobile.svg"><code>docs/assets/menu/15-mobile.svg</code></a></td><td>Векторная схема «📦 Скачать версию» для документации.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/15.svg"><code>docs/assets/menu/15.svg</code></a></td><td>Векторная схема «📦 Скачать версию» для документации.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/16-mobile.svg"><code>docs/assets/menu/16-mobile.svg</code></a></td><td>Векторная схема «🚀 Открыть демо» для документации.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/menu/16.svg"><code>docs/assets/menu/16.svg</code></a></td><td>Векторная схема «🚀 Открыть демо» для документации.</td><td>SVG</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>docs/assets/mobile/</strong> — 6 файлов</summary>

<table width="100%"><thead><tr><th align="left">Файл</th><th align="left">Назначение</th><th align="left">Тип</th></tr></thead><tbody>
<tr><td><a href="../docs/assets/mobile/data-overview.svg"><code>docs/assets/mobile/data-overview.svg</code></a></td><td>Вертикальная мобильная SVG-схема: 25 таблиц и связи служебных данных с журналами и архивами. Выбирается через picture/media в README.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/mobile/product.svg"><code>docs/assets/mobile/product.svg</code></a></td><td>Вертикальная мобильная SVG-схема: назначение продукта и семь журналов. Выбирается через picture/media в README.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/mobile/server.svg"><code>docs/assets/mobile/server.svg</code></a></td><td>Вертикальная мобильная SVG-схема: браузер, PHP, MySQL и приватное хранилище. Выбирается через picture/media в README.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/mobile/structure.svg"><code>docs/assets/mobile/structure.svg</code></a></td><td>Вертикальная мобильная SVG-схема: папки и слои исходников. Выбирается через picture/media в README.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/mobile/technologies.svg"><code>docs/assets/mobile/technologies.svg</code></a></td><td>Вертикальная мобильная SVG-схема: технологический стек с локальными оригинальными логотипами Devicon. Выбирается через picture/media в README.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/mobile/workflow.svg"><code>docs/assets/mobile/workflow.svg</code></a></td><td>Вертикальная мобильная SVG-схема: путь документа от справочников до архива. Выбирается через picture/media в README.</td><td>SVG</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>docs/assets/technology-logos/</strong> — 14 файлов</summary>

<table width="100%"><thead><tr><th align="left">Файл</th><th align="left">Назначение</th><th align="left">Тип</th></tr></thead><tbody>
<tr><td><a href="../docs/assets/technology-logos/LICENSE"><code>docs/assets/technology-logos/LICENSE</code></a></td><td>Лицензия MIT проекта Devicon на включённые оригинальные логотипы технологий.</td><td>TEXT</td></tr>
<tr><td><a href="../docs/assets/technology-logos/SOURCE.json"><code>docs/assets/technology-logos/SOURCE.json</code></a></td><td>Происхождение логотипов Devicon: upstream commit, пути, названия, лицензия и контрольные суммы.</td><td>JSON</td></tr>
<tr><td><a href="../docs/assets/technology-logos/apache.svg"><code>docs/assets/technology-logos/apache.svg</code></a></td><td>Оригинальный логотип технологии apache из Devicon для схемы технологического стека.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/technology-logos/css3.svg"><code>docs/assets/technology-logos/css3.svg</code></a></td><td>Оригинальный логотип технологии css3 из Devicon для схемы технологического стека.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/technology-logos/git.svg"><code>docs/assets/technology-logos/git.svg</code></a></td><td>Оригинальный логотип технологии git из Devicon для схемы технологического стека.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/technology-logos/githubactions.svg"><code>docs/assets/technology-logos/githubactions.svg</code></a></td><td>Оригинальный логотип технологии githubactions из Devicon для схемы технологического стека.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/technology-logos/html5.svg"><code>docs/assets/technology-logos/html5.svg</code></a></td><td>Оригинальный логотип технологии html5 из Devicon для схемы технологического стека.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/technology-logos/javascript.svg"><code>docs/assets/technology-logos/javascript.svg</code></a></td><td>Оригинальный логотип технологии javascript из Devicon для схемы технологического стека.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/technology-logos/linux.svg"><code>docs/assets/technology-logos/linux.svg</code></a></td><td>Оригинальный логотип технологии linux из Devicon для схемы технологического стека.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/technology-logos/mysql.svg"><code>docs/assets/technology-logos/mysql.svg</code></a></td><td>Оригинальный логотип технологии mysql из Devicon для схемы технологического стека.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/technology-logos/nginx.svg"><code>docs/assets/technology-logos/nginx.svg</code></a></td><td>Оригинальный логотип технологии nginx из Devicon для схемы технологического стека.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/technology-logos/nodejs.svg"><code>docs/assets/technology-logos/nodejs.svg</code></a></td><td>Оригинальный логотип технологии nodejs из Devicon для схемы технологического стека.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/technology-logos/php.svg"><code>docs/assets/technology-logos/php.svg</code></a></td><td>Оригинальный логотип технологии php из Devicon для схемы технологического стека.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/technology-logos/python.svg"><code>docs/assets/technology-logos/python.svg</code></a></td><td>Оригинальный логотип технологии python из Devicon для схемы технологического стека.</td><td>SVG</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>docs/assets/wdsr/</strong> — 9 файлов</summary>

<table width="100%"><thead><tr><th align="left">Файл</th><th align="left">Назначение</th><th align="left">Тип</th></tr></thead><tbody>
<tr><td><a href="../docs/assets/wdsr/LICENSE-CC0.txt"><code>docs/assets/wdsr/LICENSE-CC0.txt</code></a></td><td>Текст CC0 1.0 для использованных SVG-контуров Simple Icons в социальных значках WDSR.</td><td>TXT</td></tr>
<tr><td><a href="../docs/assets/wdsr/SOURCES.json"><code>docs/assets/wdsr/SOURCES.json</code></a></td><td>Источники социальных значков: commit Simple Icons, CC0, оригинальные векторы и публичные профили разработчика.</td><td>JSON</td></tr>
<tr><td><a href="../docs/assets/wdsr/dzen.svg"><code>docs/assets/wdsr/dzen.svg</code></a></td><td>SVG-значок ссылки на профиль разработчика @pynikovdd в Дзен для блока авторства документации.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/wdsr/max.svg"><code>docs/assets/wdsr/max.svg</code></a></td><td>SVG-значок ссылки на профиль разработчика @pynikovdd в MAX для блока авторства документации.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/wdsr/rutube.svg"><code>docs/assets/wdsr/rutube.svg</code></a></td><td>SVG-значок ссылки на профиль разработчика @pynikovdd в RUTUBE для блока авторства документации.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/wdsr/telegram.svg"><code>docs/assets/wdsr/telegram.svg</code></a></td><td>SVG-значок ссылки на профиль разработчика @pynikovdd в Telegram для блока авторства документации.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/wdsr/vk.svg"><code>docs/assets/wdsr/vk.svg</code></a></td><td>SVG-значок ссылки на профиль разработчика @pynikovdd в ВКонтакте для блока авторства документации.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/wdsr/x.svg"><code>docs/assets/wdsr/x.svg</code></a></td><td>SVG-значок ссылки на профиль разработчика @pynikovdd в X для блока авторства документации.</td><td>SVG</td></tr>
<tr><td><a href="../docs/assets/wdsr/youtube.svg"><code>docs/assets/wdsr/youtube.svg</code></a></td><td>SVG-значок ссылки на профиль разработчика @pynikovdd в YouTube для блока авторства документации.</td><td>SVG</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>includes/</strong> — 21 файл</summary>

<table width="100%"><thead><tr><th align="left">Файл</th><th align="left">Назначение</th><th align="left">Тип</th></tr></thead><tbody>
<tr><td><a href="../includes/app_config.php"><code>includes/app_config.php</code></a></td><td>Белый список названий организации, программы, журналов и пунктов меню; валидация и построение навигации.</td><td>PHP</td></tr>
<tr><td><a href="../includes/attachment_display.php"><code>includes/attachment_display.php</code></a></td><td>Рендерит доступные версии вложений и сообщает о пропавшем или пустом файле.</td><td>PHP</td></tr>
<tr><td><a href="../includes/attribution.php"><code>includes/attribution.php</code></a></td><td>Проверяет RSA-подпись и защищённые байты приложения, выводит обязательное авторство и блокирует неподтверждённую сборку.</td><td>PHP</td></tr>
<tr><td><a href="../includes/audit_logger.php"><code>includes/audit_logger.php</code></a></td><td>Класс AuditLogger: запись старых/новых значений в БД и файл, выборка последних событий и фильтры по пользователю/датам.</td><td>PHP</td></tr>
<tr><td><a href="../includes/backup_service.php"><code>includes/backup_service.php</code></a></td><td>Экспорт SQL с согласованным снимком и UTC, полная ZIP-копия и копия вложений; сохраняет завершённые резервные файлы.</td><td>PHP</td></tr>
<tr><td><a href="../includes/dashboard_insights.php"><code>includes/dashboard_insights.php</code></a></td><td>Считает открытые входящие без исполнителя, просрочки и ближайшие сроки; формирует ссылки на точный документ.</td><td>PHP</td></tr>
<tr><td><a href="../includes/date_functions.php"><code>includes/date_functions.php</code></a></td><td>Строго преобразует календарные ISO/русские даты и форматирует отображение без молчаливой нормализации.</td><td>PHP</td></tr>
<tr><td><a href="../includes/deadline_helper.php"><code>includes/deadline_helper.php</code></a></td><td>Вычисляет срочность и просрочку по календарной дате и is_completed, объединяет сроки двух входящих журналов.</td><td>PHP</td></tr>
<tr><td><a href="../includes/demo.php"><code>includes/demo.php</code></a></td><td>Проверяет синтетические маркеры и допустимую демонстрационную БД, ограничивает вход и запрещает изменения демонстрации.</td><td>PHP</td></tr>
<tr><td><a href="../includes/demo_seed.php"><code>includes/demo_seed.php</code></a></td><td>Создаёт вымышленные документы, архивы, вложения, контрагентов, исполнителей и задачи внутри транзакции вызывающего кода.</td><td>PHP</td></tr>
<tr><td><a href="../includes/document_form.php"><code>includes/document_form.php</code></a></td><td>Общая форма создания и редактирования семи журналов, версии вложений и диалог быстрого добавления в справочники.</td><td>PHP</td></tr>
<tr><td><a href="../includes/document_service.php"><code>includes/document_service.php</code></a></td><td>Правила семи журналов: поля, номера, snapshots, атомарные CRUD, версии файлов, блокировка записи и архивирование.</td><td>PHP</td></tr>
<tr><td><a href="../includes/file_upload_component.php"><code>includes/file_upload_component.php</code></a></td><td>HTML-компонент выбора и перетаскивания файлов с едиными лимитами, предпросмотром и сообщениями.</td><td>PHP</td></tr>
<tr><td><a href="../includes/footer.php"><code>includes/footer.php</code></a></td><td>Выводит нижнюю часть интерфейса, контакты организации и обязательное указание автора.</td><td>PHP</td></tr>
<tr><td><a href="../includes/icons.php"><code>includes/icons.php</code></a></td><td>Локальная SVG-библиотека пиктограмм интерфейса через sdoIcon.</td><td>PHP</td></tr>
<tr><td><a href="../includes/install_storage.php"><code>includes/install_storage.php</code></a></td><td>Проверяет внешние приватные пути и права, атомарно публикует конфигурацию и читает завершённую установку из JSON.</td><td>PHP</td></tr>
<tr><td><a href="../includes/installer.php"><code>includes/installer.php</code></a></td><td>Состояния браузерной установки: требования, пустая БД, собственный администратор, обзор, публикация и безопасное продолжение.</td><td>PHP</td></tr>
<tr><td><a href="../includes/installer_view.php"><code>includes/installer_view.php</code></a></td><td>Рендерит шесть экранов мастера и состояние блокировки без вывода паролей.</td><td>PHP</td></tr>
<tr><td><a href="../includes/pagination.php"><code>includes/pagination.php</code></a></td><td>Строит номера страниц, ссылки с текущими фильтрами и сведения о количестве записей.</td><td>PHP</td></tr>
<tr><td><a href="../includes/security.php"><code>includes/security.php</code></a></td><td>Общие CSRF-токены, проверки структуры запроса, JSON/HTML-ошибки и безопасные вспомогательные формы.</td><td>PHP</td></tr>
<tr><td><a href="../includes/settings.php"><code>includes/settings.php</code></a></td><td>Загружает настройки БД один раз за запрос, предоставляет чтение, запись и сброс кеша.</td><td>PHP</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>journals/</strong> — 17 файлов</summary>

<table width="100%"><thead><tr><th align="left">Файл</th><th align="left">Назначение</th><th align="left">Тип</th></tr></thead><tbody>
<tr><td><a href="../journals/appeals_form.php"><code>journals/appeals_form.php</code></a></td><td>Назначает стабильный ключ appeals общей форме создания и изменения обращений.</td><td>PHP</td></tr>
<tr><td><a href="../journals/appeals_list.php"><code>journals/appeals_list.php</code></a></td><td>Реестр обращений: поиск и фильтры, пагинация, печать, вложения и защищённое удаление редактором.</td><td>PHP</td></tr>
<tr><td><a href="../journals/check_number.php"><code>journals/check_number.php</code></a></td><td>Проверяет занятость номера в году в активном журнале и архиве; предлагает следующий числовой номер.</td><td>PHP</td></tr>
<tr><td><a href="../journals/correspondence_form.php"><code>journals/correspondence_form.php</code></a></td><td>Назначает стабильный ключ correspondence общей форме создания и изменения переписки.</td><td>PHP</td></tr>
<tr><td><a href="../journals/correspondence_list.php"><code>journals/correspondence_list.php</code></a></td><td>Реестр переписки: поиск и фильтры, пагинация, печать, вложения и защищённое удаление редактором.</td><td>PHP</td></tr>
<tr><td><a href="../journals/download.php"><code>journals/download.php</code></a></td><td>Выдаёт конкретное вложение активного или архивного документа после проверки родителя и приватного пути.</td><td>PHP</td></tr>
<tr><td><a href="../journals/incoming_dtszn_form.php"><code>journals/incoming_dtszn_form.php</code></a></td><td>Назначает стабильный ключ incoming_dtszn общей форме создания и изменения дополнительных входящих.</td><td>PHP</td></tr>
<tr><td><a href="../journals/incoming_dtszn_list.php"><code>journals/incoming_dtszn_list.php</code></a></td><td>Реестр дополнительных входящих: поиск и фильтры, пагинация, печать, вложения и защищённое удаление редактором.</td><td>PHP</td></tr>
<tr><td><a href="../journals/incoming_form.php"><code>journals/incoming_form.php</code></a></td><td>Назначает стабильный ключ incoming общей форме создания и изменения входящих документов.</td><td>PHP</td></tr>
<tr><td><a href="../journals/incoming_list.php"><code>journals/incoming_list.php</code></a></td><td>Реестр входящих документов: поиск и фильтры, пагинация, печать, вложения и защищённое удаление редактором.</td><td>PHP</td></tr>
<tr><td><a href="../journals/internal_form.php"><code>journals/internal_form.php</code></a></td><td>Назначает стабильный ключ internal общей форме создания и изменения внутренних документов.</td><td>PHP</td></tr>
<tr><td><a href="../journals/internal_list.php"><code>journals/internal_list.php</code></a></td><td>Реестр внутренних документов: поиск и фильтры, пагинация, печать, вложения и защищённое удаление редактором.</td><td>PHP</td></tr>
<tr><td><a href="../journals/journalsincoming_form.php"><code>journals/journalsincoming_form.php</code></a></td><td>Совместимый старый адрес формы: делегирует incoming_form.php без отдельной логики сохранения.</td><td>PHP</td></tr>
<tr><td><a href="../journals/orders_form.php"><code>journals/orders_form.php</code></a></td><td>Назначает стабильный ключ orders общей форме создания и изменения приказов.</td><td>PHP</td></tr>
<tr><td><a href="../journals/orders_list.php"><code>journals/orders_list.php</code></a></td><td>Реестр приказов: поиск и фильтры, пагинация, печать, вложения и защищённое удаление редактором.</td><td>PHP</td></tr>
<tr><td><a href="../journals/outgoing_form.php"><code>journals/outgoing_form.php</code></a></td><td>Назначает стабильный ключ outgoing общей форме создания и изменения исходящих документов.</td><td>PHP</td></tr>
<tr><td><a href="../journals/outgoing_list.php"><code>journals/outgoing_list.php</code></a></td><td>Реестр исходящих документов: поиск и фильтры, пагинация, печать, вложения и защищённое удаление редактором.</td><td>PHP</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>js/</strong> — 8 файлов</summary>

<table width="100%"><thead><tr><th align="left">Файл</th><th align="left">Назначение</th><th align="left">Тип</th></tr></thead><tbody>
<tr><td><a href="../js/attribution.js"><code>js/attribution.js</code></a></td><td>Поддерживает обязательное указание автора в браузерном интерфейсе.</td><td>JS</td></tr>
<tr><td><a href="../js/calendar.js"><code>js/calendar.js</code></a></td><td>Календарная сетка и личные задачи: загрузка месяца, диалог, revision, ожидание запросов и обработка конфликтов.</td><td>JS</td></tr>
<tr><td><a href="../js/dashboard.js"><code>js/dashboard.js</code></a></td><td>Анимирует статистику с точными значениями при печати и reduced-motion; ограничивает диапазон промежуточного счётчика.</td><td>JS</td></tr>
<tr><td><a href="../js/date-mask.js"><code>js/date-mask.js</code></a></td><td>Совместимый пустой модуль: сохраняет нативный календарный ввод и ISO-отправку дат.</td><td>JS</td></tr>
<tr><td><a href="../js/file-upload.js"><code>js/file-upload.js</code></a></td><td>Синхронизирует drag/drop и input.files, лимиты пакета, список и удаление ещё не загруженных файлов.</td><td>JS</td></tr>
<tr><td><a href="../js/help.js"><code>js/help.js</code></a></td><td>Локальный поиск по руководству, раскрытие содержания и подсветка текущего раздела.</td><td>JS</td></tr>
<tr><td><a href="../js/installer.js"><code>js/installer.js</code></a></td><td>Фокус ошибок, показ пароля и защита кнопки финальной установки от повторной отправки.</td><td>JS</td></tr>
<tr><td><a href="../js/modal.js"><code>js/modal.js</code></a></td><td>Класс Modal и вспомогательные модальные окна быстрого добавления; работает с разметкой .modal.</td><td>JS</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>migrations/</strong> — 2 файла</summary>

<table width="100%"><thead><tr><th align="left">Файл</th><th align="left">Назначение</th><th align="left">Тип</th></tr></thead><tbody>
<tr><td><a href="../migrations/schema.sql"><code>migrations/schema.sql</code></a></td><td>Пустая MySQL8/InnoDB-схема:25 таблиц, индексы и внешние ключи без пользователей и рабочих данных.</td><td>SQL</td></tr>
<tr><td><a href="../migrations/universal.php"><code>migrations/universal.php</code></a></td><td>Добавляет отсутствующие архивы и признак завершения статуса, однократно заполняет нейтральные настройки существующей установки.</td><td>PHP</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>resources/</strong> — 4 файла</summary>

<table width="100%"><thead><tr><th align="left">Файл</th><th align="left">Назначение</th><th align="left">Тип</th></tr></thead><tbody>
<tr><td><a href="../resources/.htaccess"><code>resources/.htaccess</code></a></td><td>Запрещает прямое HTTP-чтение служебных ресурсов подписи Apache.</td><td>TEXT</td></tr>
<tr><td><a href="../resources/attribution-public.pem"><code>resources/attribution-public.pem</code></a></td><td>Открытый RSA-ключ проверки выпуска; не является закрытым ключом подписи.</td><td>PEM</td></tr>
<tr><td><a href="../resources/attribution.json"><code>resources/attribution.json</code></a></td><td>Манифест авторства и SHA-256 защищённых файлов приложения.</td><td>JSON</td></tr>
<tr><td><a href="../resources/attribution.sig"><code>resources/attribution.sig</code></a></td><td>RSA-подпись манифеста авторства, проверяемая открытым ключом.</td><td>SIG</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>screenshots/0.2.0/</strong> — 6 файлов</summary>

<table width="100%"><thead><tr><th align="left">Файл</th><th align="left">Назначение</th><th align="left">Тип</th></tr></thead><tbody>
<tr><td><a href="../screenshots/0.2.0/manifest.json"><code>screenshots/0.2.0/manifest.json</code></a></td><td>Реестр пяти реальных снимков версии0.2.0: состояния, роли, размеры, происхождение и SHA-256.</td><td>JSON</td></tr>
<tr><td><a href="../screenshots/0.2.0/sdocrm-installer-desktop.jpg"><code>screenshots/0.2.0/sdocrm-installer-desktop.jpg</code></a></td><td>Реальный снимок интерфейса: sdocrm installer desktop.</td><td>JPG</td></tr>
<tr><td><a href="../screenshots/0.2.0/sdocrm-installer-mobile.jpg"><code>screenshots/0.2.0/sdocrm-installer-mobile.jpg</code></a></td><td>Реальный снимок интерфейса: sdocrm installer mobile.</td><td>JPG</td></tr>
<tr><td><a href="../screenshots/0.2.0/sdocrm-public-demo-dashboard.jpg"><code>screenshots/0.2.0/sdocrm-public-demo-dashboard.jpg</code></a></td><td>Реальный снимок интерфейса: sdocrm public demo dashboard.</td><td>JPG</td></tr>
<tr><td><a href="../screenshots/0.2.0/sdocrm-public-demo-login.jpg"><code>screenshots/0.2.0/sdocrm-public-demo-login.jpg</code></a></td><td>Реальный снимок интерфейса: sdocrm public demo login.</td><td>JPG</td></tr>
<tr><td><a href="../screenshots/0.2.0/sdocrm-public-demo-mobile.jpg"><code>screenshots/0.2.0/sdocrm-public-demo-mobile.jpg</code></a></td><td>Реальный снимок интерфейса: sdocrm public demo mobile.</td><td>JPG</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>screenshots/local-runtime-20261116/</strong> — 164 файла</summary>

<table width="100%"><thead><tr><th align="left">Файл</th><th align="left">Назначение</th><th align="left">Тип</th></tr></thead><tbody>
<tr><td><a href="../screenshots/local-runtime-20261116/INDEX.md"><code>screenshots/local-runtime-20261116/INDEX.md</code></a></td><td>Каталог снимков локального интерфейса</td><td>MD</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/admin-admin-audit-log-php-1280.png"><code>screenshots/local-runtime-20261116/admin-admin-audit-log-php-1280.png</code></a></td><td>Снимок локального интерфейса: admin admin audit log php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/admin-admin-audit-log-php-390.png"><code>screenshots/local-runtime-20261116/admin-admin-audit-log-php-390.png</code></a></td><td>Снимок локального интерфейса: admin admin audit log php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/admin-admin-counterparties-php-1280.png"><code>screenshots/local-runtime-20261116/admin-admin-counterparties-php-1280.png</code></a></td><td>Снимок локального интерфейса: admin admin counterparties php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/admin-admin-counterparties-php-390.png"><code>screenshots/local-runtime-20261116/admin-admin-counterparties-php-390.png</code></a></td><td>Снимок локального интерфейса: admin admin counterparties php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/admin-admin-counterparty-form-php-1280.png"><code>screenshots/local-runtime-20261116/admin-admin-counterparty-form-php-1280.png</code></a></td><td>Снимок локального интерфейса: admin admin counterparty form php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/admin-admin-counterparty-form-php-390.png"><code>screenshots/local-runtime-20261116/admin-admin-counterparty-form-php-390.png</code></a></td><td>Снимок локального интерфейса: admin admin counterparty form php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/admin-admin-index-php-1280.png"><code>screenshots/local-runtime-20261116/admin-admin-index-php-1280.png</code></a></td><td>Снимок локального интерфейса: admin admin index php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/admin-admin-index-php-390.png"><code>screenshots/local-runtime-20261116/admin-admin-index-php-390.png</code></a></td><td>Снимок локального интерфейса: admin admin index php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/admin-admin-responsible-form-php-1280.png"><code>screenshots/local-runtime-20261116/admin-admin-responsible-form-php-1280.png</code></a></td><td>Снимок локального интерфейса: admin admin responsible form php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/admin-admin-responsible-form-php-390.png"><code>screenshots/local-runtime-20261116/admin-admin-responsible-form-php-390.png</code></a></td><td>Снимок локального интерфейса: admin admin responsible form php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/admin-admin-responsibles-php-1280.png"><code>screenshots/local-runtime-20261116/admin-admin-responsibles-php-1280.png</code></a></td><td>Снимок локального интерфейса: admin admin responsibles php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/admin-admin-responsibles-php-390.png"><code>screenshots/local-runtime-20261116/admin-admin-responsibles-php-390.png</code></a></td><td>Снимок локального интерфейса: admin admin responsibles php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/admin-admin-settings-php-1280.png"><code>screenshots/local-runtime-20261116/admin-admin-settings-php-1280.png</code></a></td><td>Снимок локального интерфейса: admin admin settings php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/admin-admin-settings-php-390.png"><code>screenshots/local-runtime-20261116/admin-admin-settings-php-390.png</code></a></td><td>Снимок локального интерфейса: admin admin settings php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/admin-admin-statuses-php-1280.png"><code>screenshots/local-runtime-20261116/admin-admin-statuses-php-1280.png</code></a></td><td>Снимок локального интерфейса: admin admin statuses php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/admin-admin-statuses-php-390.png"><code>screenshots/local-runtime-20261116/admin-admin-statuses-php-390.png</code></a></td><td>Снимок локального интерфейса: admin admin statuses php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/admin-admin-user-form-php-1280.png"><code>screenshots/local-runtime-20261116/admin-admin-user-form-php-1280.png</code></a></td><td>Снимок локального интерфейса: admin admin user form php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/admin-admin-user-form-php-390.png"><code>screenshots/local-runtime-20261116/admin-admin-user-form-php-390.png</code></a></td><td>Снимок локального интерфейса: admin admin user form php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/admin-admin-users-php-1280.png"><code>screenshots/local-runtime-20261116/admin-admin-users-php-1280.png</code></a></td><td>Снимок локального интерфейса: admin admin users php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/admin-admin-users-php-390.png"><code>screenshots/local-runtime-20261116/admin-admin-users-php-390.png</code></a></td><td>Снимок локального интерфейса: admin admin users php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/admin-archive-php-1280.png"><code>screenshots/local-runtime-20261116/admin-archive-php-1280.png</code></a></td><td>Снимок локального интерфейса: admin archive php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/admin-archive-php-390.png"><code>screenshots/local-runtime-20261116/admin-archive-php-390.png</code></a></td><td>Снимок локального интерфейса: admin archive php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/admin-index-php-1280.png"><code>screenshots/local-runtime-20261116/admin-index-php-1280.png</code></a></td><td>Снимок локального интерфейса: admin index php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/admin-index-php-390.png"><code>screenshots/local-runtime-20261116/admin-index-php-390.png</code></a></td><td>Снимок локального интерфейса: admin index php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/admin-journals-appeals-form-php-1280.png"><code>screenshots/local-runtime-20261116/admin-journals-appeals-form-php-1280.png</code></a></td><td>Снимок локального интерфейса: admin journals appeals form php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/admin-journals-appeals-form-php-390.png"><code>screenshots/local-runtime-20261116/admin-journals-appeals-form-php-390.png</code></a></td><td>Снимок локального интерфейса: admin journals appeals form php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/admin-journals-appeals-list-php-1280.png"><code>screenshots/local-runtime-20261116/admin-journals-appeals-list-php-1280.png</code></a></td><td>Снимок локального интерфейса: admin journals appeals list php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/admin-journals-appeals-list-php-390.png"><code>screenshots/local-runtime-20261116/admin-journals-appeals-list-php-390.png</code></a></td><td>Снимок локального интерфейса: admin journals appeals list php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/admin-journals-correspondence-form-php-1280.png"><code>screenshots/local-runtime-20261116/admin-journals-correspondence-form-php-1280.png</code></a></td><td>Снимок локального интерфейса: admin journals correspondence form php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/admin-journals-correspondence-form-php-390.png"><code>screenshots/local-runtime-20261116/admin-journals-correspondence-form-php-390.png</code></a></td><td>Снимок локального интерфейса: admin journals correspondence form php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/admin-journals-correspondence-list-php-1280.png"><code>screenshots/local-runtime-20261116/admin-journals-correspondence-list-php-1280.png</code></a></td><td>Снимок локального интерфейса: admin journals correspondence list php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/admin-journals-correspondence-list-php-390.png"><code>screenshots/local-runtime-20261116/admin-journals-correspondence-list-php-390.png</code></a></td><td>Снимок локального интерфейса: admin journals correspondence list php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/admin-journals-incoming-dtszn-form-php-1280.png"><code>screenshots/local-runtime-20261116/admin-journals-incoming-dtszn-form-php-1280.png</code></a></td><td>Снимок локального интерфейса: admin journals incoming dtszn form php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/admin-journals-incoming-dtszn-form-php-390.png"><code>screenshots/local-runtime-20261116/admin-journals-incoming-dtszn-form-php-390.png</code></a></td><td>Снимок локального интерфейса: admin journals incoming dtszn form php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/admin-journals-incoming-dtszn-list-php-1280.png"><code>screenshots/local-runtime-20261116/admin-journals-incoming-dtszn-list-php-1280.png</code></a></td><td>Снимок локального интерфейса: admin journals incoming dtszn list php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/admin-journals-incoming-dtszn-list-php-390.png"><code>screenshots/local-runtime-20261116/admin-journals-incoming-dtszn-list-php-390.png</code></a></td><td>Снимок локального интерфейса: admin journals incoming dtszn list php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/admin-journals-incoming-form-php-1280.png"><code>screenshots/local-runtime-20261116/admin-journals-incoming-form-php-1280.png</code></a></td><td>Снимок локального интерфейса: admin journals incoming form php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/admin-journals-incoming-form-php-390.png"><code>screenshots/local-runtime-20261116/admin-journals-incoming-form-php-390.png</code></a></td><td>Снимок локального интерфейса: admin journals incoming form php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/admin-journals-incoming-list-php-1280.png"><code>screenshots/local-runtime-20261116/admin-journals-incoming-list-php-1280.png</code></a></td><td>Снимок локального интерфейса: admin journals incoming list php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/admin-journals-incoming-list-php-390.png"><code>screenshots/local-runtime-20261116/admin-journals-incoming-list-php-390.png</code></a></td><td>Снимок локального интерфейса: admin journals incoming list php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/admin-journals-internal-form-php-1280.png"><code>screenshots/local-runtime-20261116/admin-journals-internal-form-php-1280.png</code></a></td><td>Снимок локального интерфейса: admin journals internal form php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/admin-journals-internal-form-php-390.png"><code>screenshots/local-runtime-20261116/admin-journals-internal-form-php-390.png</code></a></td><td>Снимок локального интерфейса: admin journals internal form php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/admin-journals-internal-list-php-1280.png"><code>screenshots/local-runtime-20261116/admin-journals-internal-list-php-1280.png</code></a></td><td>Снимок локального интерфейса: admin journals internal list php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/admin-journals-internal-list-php-390.png"><code>screenshots/local-runtime-20261116/admin-journals-internal-list-php-390.png</code></a></td><td>Снимок локального интерфейса: admin journals internal list php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/admin-journals-orders-form-php-1280.png"><code>screenshots/local-runtime-20261116/admin-journals-orders-form-php-1280.png</code></a></td><td>Снимок локального интерфейса: admin journals orders form php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/admin-journals-orders-form-php-390.png"><code>screenshots/local-runtime-20261116/admin-journals-orders-form-php-390.png</code></a></td><td>Снимок локального интерфейса: admin journals orders form php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/admin-journals-orders-list-php-1280.png"><code>screenshots/local-runtime-20261116/admin-journals-orders-list-php-1280.png</code></a></td><td>Снимок локального интерфейса: admin journals orders list php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/admin-journals-orders-list-php-390.png"><code>screenshots/local-runtime-20261116/admin-journals-orders-list-php-390.png</code></a></td><td>Снимок локального интерфейса: admin journals orders list php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/admin-journals-outgoing-form-php-1280.png"><code>screenshots/local-runtime-20261116/admin-journals-outgoing-form-php-1280.png</code></a></td><td>Снимок локального интерфейса: admin journals outgoing form php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/admin-journals-outgoing-form-php-390.png"><code>screenshots/local-runtime-20261116/admin-journals-outgoing-form-php-390.png</code></a></td><td>Снимок локального интерфейса: admin journals outgoing form php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/admin-journals-outgoing-list-php-1280.png"><code>screenshots/local-runtime-20261116/admin-journals-outgoing-list-php-1280.png</code></a></td><td>Снимок локального интерфейса: admin journals outgoing list php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/admin-journals-outgoing-list-php-390.png"><code>screenshots/local-runtime-20261116/admin-journals-outgoing-list-php-390.png</code></a></td><td>Снимок локального интерфейса: admin journals outgoing list php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/admin-login-php-1280.png"><code>screenshots/local-runtime-20261116/admin-login-php-1280.png</code></a></td><td>Снимок локального интерфейса: admin login php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/admin-login-php-390.png"><code>screenshots/local-runtime-20261116/admin-login-php-390.png</code></a></td><td>Снимок локального интерфейса: admin login php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/editor-admin-audit-log-php-1280.png"><code>screenshots/local-runtime-20261116/editor-admin-audit-log-php-1280.png</code></a></td><td>Снимок локального интерфейса: editor admin audit log php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/editor-admin-audit-log-php-390.png"><code>screenshots/local-runtime-20261116/editor-admin-audit-log-php-390.png</code></a></td><td>Снимок локального интерфейса: editor admin audit log php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/editor-admin-counterparties-php-1280.png"><code>screenshots/local-runtime-20261116/editor-admin-counterparties-php-1280.png</code></a></td><td>Снимок локального интерфейса: editor admin counterparties php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/editor-admin-counterparties-php-390.png"><code>screenshots/local-runtime-20261116/editor-admin-counterparties-php-390.png</code></a></td><td>Снимок локального интерфейса: editor admin counterparties php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/editor-admin-counterparty-form-php-1280.png"><code>screenshots/local-runtime-20261116/editor-admin-counterparty-form-php-1280.png</code></a></td><td>Снимок локального интерфейса: editor admin counterparty form php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/editor-admin-counterparty-form-php-390.png"><code>screenshots/local-runtime-20261116/editor-admin-counterparty-form-php-390.png</code></a></td><td>Снимок локального интерфейса: editor admin counterparty form php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/editor-admin-index-php-1280.png"><code>screenshots/local-runtime-20261116/editor-admin-index-php-1280.png</code></a></td><td>Снимок локального интерфейса: editor admin index php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/editor-admin-index-php-390.png"><code>screenshots/local-runtime-20261116/editor-admin-index-php-390.png</code></a></td><td>Снимок локального интерфейса: editor admin index php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/editor-admin-responsible-form-php-1280.png"><code>screenshots/local-runtime-20261116/editor-admin-responsible-form-php-1280.png</code></a></td><td>Снимок локального интерфейса: editor admin responsible form php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/editor-admin-responsible-form-php-390.png"><code>screenshots/local-runtime-20261116/editor-admin-responsible-form-php-390.png</code></a></td><td>Снимок локального интерфейса: editor admin responsible form php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/editor-admin-responsibles-php-1280.png"><code>screenshots/local-runtime-20261116/editor-admin-responsibles-php-1280.png</code></a></td><td>Снимок локального интерфейса: editor admin responsibles php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/editor-admin-responsibles-php-390.png"><code>screenshots/local-runtime-20261116/editor-admin-responsibles-php-390.png</code></a></td><td>Снимок локального интерфейса: editor admin responsibles php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/editor-admin-settings-php-1280.png"><code>screenshots/local-runtime-20261116/editor-admin-settings-php-1280.png</code></a></td><td>Снимок локального интерфейса: editor admin settings php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/editor-admin-settings-php-390.png"><code>screenshots/local-runtime-20261116/editor-admin-settings-php-390.png</code></a></td><td>Снимок локального интерфейса: editor admin settings php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/editor-admin-statuses-php-1280.png"><code>screenshots/local-runtime-20261116/editor-admin-statuses-php-1280.png</code></a></td><td>Снимок локального интерфейса: editor admin statuses php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/editor-admin-statuses-php-390.png"><code>screenshots/local-runtime-20261116/editor-admin-statuses-php-390.png</code></a></td><td>Снимок локального интерфейса: editor admin statuses php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/editor-admin-user-form-php-1280.png"><code>screenshots/local-runtime-20261116/editor-admin-user-form-php-1280.png</code></a></td><td>Снимок локального интерфейса: editor admin user form php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/editor-admin-user-form-php-390.png"><code>screenshots/local-runtime-20261116/editor-admin-user-form-php-390.png</code></a></td><td>Снимок локального интерфейса: editor admin user form php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/editor-admin-users-php-1280.png"><code>screenshots/local-runtime-20261116/editor-admin-users-php-1280.png</code></a></td><td>Снимок локального интерфейса: editor admin users php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/editor-admin-users-php-390.png"><code>screenshots/local-runtime-20261116/editor-admin-users-php-390.png</code></a></td><td>Снимок локального интерфейса: editor admin users php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/editor-archive-php-1280.png"><code>screenshots/local-runtime-20261116/editor-archive-php-1280.png</code></a></td><td>Снимок локального интерфейса: editor archive php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/editor-archive-php-390.png"><code>screenshots/local-runtime-20261116/editor-archive-php-390.png</code></a></td><td>Снимок локального интерфейса: editor archive php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/editor-index-php-1280.png"><code>screenshots/local-runtime-20261116/editor-index-php-1280.png</code></a></td><td>Снимок локального интерфейса: editor index php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/editor-index-php-390.png"><code>screenshots/local-runtime-20261116/editor-index-php-390.png</code></a></td><td>Снимок локального интерфейса: editor index php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/editor-journals-appeals-form-php-1280.png"><code>screenshots/local-runtime-20261116/editor-journals-appeals-form-php-1280.png</code></a></td><td>Снимок локального интерфейса: editor journals appeals form php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/editor-journals-appeals-form-php-390.png"><code>screenshots/local-runtime-20261116/editor-journals-appeals-form-php-390.png</code></a></td><td>Снимок локального интерфейса: editor journals appeals form php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/editor-journals-appeals-list-php-1280.png"><code>screenshots/local-runtime-20261116/editor-journals-appeals-list-php-1280.png</code></a></td><td>Снимок локального интерфейса: editor journals appeals list php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/editor-journals-appeals-list-php-390.png"><code>screenshots/local-runtime-20261116/editor-journals-appeals-list-php-390.png</code></a></td><td>Снимок локального интерфейса: editor journals appeals list php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/editor-journals-correspondence-form-php-1280.png"><code>screenshots/local-runtime-20261116/editor-journals-correspondence-form-php-1280.png</code></a></td><td>Снимок локального интерфейса: editor journals correspondence form php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/editor-journals-correspondence-form-php-390.png"><code>screenshots/local-runtime-20261116/editor-journals-correspondence-form-php-390.png</code></a></td><td>Снимок локального интерфейса: editor journals correspondence form php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/editor-journals-correspondence-list-php-1280.png"><code>screenshots/local-runtime-20261116/editor-journals-correspondence-list-php-1280.png</code></a></td><td>Снимок локального интерфейса: editor journals correspondence list php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/editor-journals-correspondence-list-php-390.png"><code>screenshots/local-runtime-20261116/editor-journals-correspondence-list-php-390.png</code></a></td><td>Снимок локального интерфейса: editor journals correspondence list php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/editor-journals-incoming-dtszn-form-php-1280.png"><code>screenshots/local-runtime-20261116/editor-journals-incoming-dtszn-form-php-1280.png</code></a></td><td>Снимок локального интерфейса: editor journals incoming dtszn form php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/editor-journals-incoming-dtszn-form-php-390.png"><code>screenshots/local-runtime-20261116/editor-journals-incoming-dtszn-form-php-390.png</code></a></td><td>Снимок локального интерфейса: editor journals incoming dtszn form php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/editor-journals-incoming-dtszn-list-php-1280.png"><code>screenshots/local-runtime-20261116/editor-journals-incoming-dtszn-list-php-1280.png</code></a></td><td>Снимок локального интерфейса: editor journals incoming dtszn list php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/editor-journals-incoming-dtszn-list-php-390.png"><code>screenshots/local-runtime-20261116/editor-journals-incoming-dtszn-list-php-390.png</code></a></td><td>Снимок локального интерфейса: editor journals incoming dtszn list php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/editor-journals-incoming-form-php-1280.png"><code>screenshots/local-runtime-20261116/editor-journals-incoming-form-php-1280.png</code></a></td><td>Снимок локального интерфейса: editor journals incoming form php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/editor-journals-incoming-form-php-390.png"><code>screenshots/local-runtime-20261116/editor-journals-incoming-form-php-390.png</code></a></td><td>Снимок локального интерфейса: editor journals incoming form php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/editor-journals-incoming-list-php-1280.png"><code>screenshots/local-runtime-20261116/editor-journals-incoming-list-php-1280.png</code></a></td><td>Снимок локального интерфейса: editor journals incoming list php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/editor-journals-incoming-list-php-390.png"><code>screenshots/local-runtime-20261116/editor-journals-incoming-list-php-390.png</code></a></td><td>Снимок локального интерфейса: editor journals incoming list php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/editor-journals-internal-form-php-1280.png"><code>screenshots/local-runtime-20261116/editor-journals-internal-form-php-1280.png</code></a></td><td>Снимок локального интерфейса: editor journals internal form php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/editor-journals-internal-form-php-390.png"><code>screenshots/local-runtime-20261116/editor-journals-internal-form-php-390.png</code></a></td><td>Снимок локального интерфейса: editor journals internal form php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/editor-journals-internal-list-php-1280.png"><code>screenshots/local-runtime-20261116/editor-journals-internal-list-php-1280.png</code></a></td><td>Снимок локального интерфейса: editor journals internal list php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/editor-journals-internal-list-php-390.png"><code>screenshots/local-runtime-20261116/editor-journals-internal-list-php-390.png</code></a></td><td>Снимок локального интерфейса: editor journals internal list php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/editor-journals-orders-form-php-1280.png"><code>screenshots/local-runtime-20261116/editor-journals-orders-form-php-1280.png</code></a></td><td>Снимок локального интерфейса: editor journals orders form php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/editor-journals-orders-form-php-390.png"><code>screenshots/local-runtime-20261116/editor-journals-orders-form-php-390.png</code></a></td><td>Снимок локального интерфейса: editor journals orders form php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/editor-journals-orders-list-php-1280.png"><code>screenshots/local-runtime-20261116/editor-journals-orders-list-php-1280.png</code></a></td><td>Снимок локального интерфейса: editor journals orders list php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/editor-journals-orders-list-php-390.png"><code>screenshots/local-runtime-20261116/editor-journals-orders-list-php-390.png</code></a></td><td>Снимок локального интерфейса: editor journals orders list php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/editor-journals-outgoing-form-php-1280.png"><code>screenshots/local-runtime-20261116/editor-journals-outgoing-form-php-1280.png</code></a></td><td>Снимок локального интерфейса: editor journals outgoing form php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/editor-journals-outgoing-form-php-390.png"><code>screenshots/local-runtime-20261116/editor-journals-outgoing-form-php-390.png</code></a></td><td>Снимок локального интерфейса: editor journals outgoing form php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/editor-journals-outgoing-list-php-1280.png"><code>screenshots/local-runtime-20261116/editor-journals-outgoing-list-php-1280.png</code></a></td><td>Снимок локального интерфейса: editor journals outgoing list php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/editor-journals-outgoing-list-php-390.png"><code>screenshots/local-runtime-20261116/editor-journals-outgoing-list-php-390.png</code></a></td><td>Снимок локального интерфейса: editor journals outgoing list php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/editor-login-php-1280.png"><code>screenshots/local-runtime-20261116/editor-login-php-1280.png</code></a></td><td>Снимок локального интерфейса: editor login php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/editor-login-php-390.png"><code>screenshots/local-runtime-20261116/editor-login-php-390.png</code></a></td><td>Снимок локального интерфейса: editor login php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/manifest.json"><code>screenshots/local-runtime-20261116/manifest.json</code></a></td><td>Страницы, роли, размеры и происхождение снимков</td><td>JSON</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/observer-admin-audit-log-php-1280.png"><code>screenshots/local-runtime-20261116/observer-admin-audit-log-php-1280.png</code></a></td><td>Снимок локального интерфейса: observer admin audit log php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/observer-admin-audit-log-php-390.png"><code>screenshots/local-runtime-20261116/observer-admin-audit-log-php-390.png</code></a></td><td>Снимок локального интерфейса: observer admin audit log php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/observer-admin-counterparties-php-1280.png"><code>screenshots/local-runtime-20261116/observer-admin-counterparties-php-1280.png</code></a></td><td>Снимок локального интерфейса: observer admin counterparties php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/observer-admin-counterparties-php-390.png"><code>screenshots/local-runtime-20261116/observer-admin-counterparties-php-390.png</code></a></td><td>Снимок локального интерфейса: observer admin counterparties php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/observer-admin-counterparty-form-php-1280.png"><code>screenshots/local-runtime-20261116/observer-admin-counterparty-form-php-1280.png</code></a></td><td>Снимок локального интерфейса: observer admin counterparty form php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/observer-admin-counterparty-form-php-390.png"><code>screenshots/local-runtime-20261116/observer-admin-counterparty-form-php-390.png</code></a></td><td>Снимок локального интерфейса: observer admin counterparty form php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/observer-admin-index-php-1280.png"><code>screenshots/local-runtime-20261116/observer-admin-index-php-1280.png</code></a></td><td>Снимок локального интерфейса: observer admin index php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/observer-admin-index-php-390.png"><code>screenshots/local-runtime-20261116/observer-admin-index-php-390.png</code></a></td><td>Снимок локального интерфейса: observer admin index php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/observer-admin-responsible-form-php-1280.png"><code>screenshots/local-runtime-20261116/observer-admin-responsible-form-php-1280.png</code></a></td><td>Снимок локального интерфейса: observer admin responsible form php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/observer-admin-responsible-form-php-390.png"><code>screenshots/local-runtime-20261116/observer-admin-responsible-form-php-390.png</code></a></td><td>Снимок локального интерфейса: observer admin responsible form php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/observer-admin-responsibles-php-1280.png"><code>screenshots/local-runtime-20261116/observer-admin-responsibles-php-1280.png</code></a></td><td>Снимок локального интерфейса: observer admin responsibles php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/observer-admin-responsibles-php-390.png"><code>screenshots/local-runtime-20261116/observer-admin-responsibles-php-390.png</code></a></td><td>Снимок локального интерфейса: observer admin responsibles php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/observer-admin-settings-php-1280.png"><code>screenshots/local-runtime-20261116/observer-admin-settings-php-1280.png</code></a></td><td>Снимок локального интерфейса: observer admin settings php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/observer-admin-settings-php-390.png"><code>screenshots/local-runtime-20261116/observer-admin-settings-php-390.png</code></a></td><td>Снимок локального интерфейса: observer admin settings php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/observer-admin-statuses-php-1280.png"><code>screenshots/local-runtime-20261116/observer-admin-statuses-php-1280.png</code></a></td><td>Снимок локального интерфейса: observer admin statuses php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/observer-admin-statuses-php-390.png"><code>screenshots/local-runtime-20261116/observer-admin-statuses-php-390.png</code></a></td><td>Снимок локального интерфейса: observer admin statuses php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/observer-admin-user-form-php-1280.png"><code>screenshots/local-runtime-20261116/observer-admin-user-form-php-1280.png</code></a></td><td>Снимок локального интерфейса: observer admin user form php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/observer-admin-user-form-php-390.png"><code>screenshots/local-runtime-20261116/observer-admin-user-form-php-390.png</code></a></td><td>Снимок локального интерфейса: observer admin user form php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/observer-admin-users-php-1280.png"><code>screenshots/local-runtime-20261116/observer-admin-users-php-1280.png</code></a></td><td>Снимок локального интерфейса: observer admin users php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/observer-admin-users-php-390.png"><code>screenshots/local-runtime-20261116/observer-admin-users-php-390.png</code></a></td><td>Снимок локального интерфейса: observer admin users php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/observer-archive-php-1280.png"><code>screenshots/local-runtime-20261116/observer-archive-php-1280.png</code></a></td><td>Снимок локального интерфейса: observer archive php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/observer-archive-php-390.png"><code>screenshots/local-runtime-20261116/observer-archive-php-390.png</code></a></td><td>Снимок локального интерфейса: observer archive php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/observer-index-php-1280.png"><code>screenshots/local-runtime-20261116/observer-index-php-1280.png</code></a></td><td>Снимок локального интерфейса: observer index php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/observer-index-php-390.png"><code>screenshots/local-runtime-20261116/observer-index-php-390.png</code></a></td><td>Снимок локального интерфейса: observer index php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/observer-journals-appeals-form-php-1280.png"><code>screenshots/local-runtime-20261116/observer-journals-appeals-form-php-1280.png</code></a></td><td>Снимок локального интерфейса: observer journals appeals form php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/observer-journals-appeals-form-php-390.png"><code>screenshots/local-runtime-20261116/observer-journals-appeals-form-php-390.png</code></a></td><td>Снимок локального интерфейса: observer journals appeals form php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/observer-journals-appeals-list-php-1280.png"><code>screenshots/local-runtime-20261116/observer-journals-appeals-list-php-1280.png</code></a></td><td>Снимок локального интерфейса: observer journals appeals list php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/observer-journals-appeals-list-php-390.png"><code>screenshots/local-runtime-20261116/observer-journals-appeals-list-php-390.png</code></a></td><td>Снимок локального интерфейса: observer journals appeals list php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/observer-journals-correspondence-form-php-1280.png"><code>screenshots/local-runtime-20261116/observer-journals-correspondence-form-php-1280.png</code></a></td><td>Снимок локального интерфейса: observer journals correspondence form php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/observer-journals-correspondence-form-php-390.png"><code>screenshots/local-runtime-20261116/observer-journals-correspondence-form-php-390.png</code></a></td><td>Снимок локального интерфейса: observer journals correspondence form php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/observer-journals-correspondence-list-php-1280.png"><code>screenshots/local-runtime-20261116/observer-journals-correspondence-list-php-1280.png</code></a></td><td>Снимок локального интерфейса: observer journals correspondence list php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/observer-journals-correspondence-list-php-390.png"><code>screenshots/local-runtime-20261116/observer-journals-correspondence-list-php-390.png</code></a></td><td>Снимок локального интерфейса: observer journals correspondence list php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/observer-journals-incoming-dtszn-form-php-1280.png"><code>screenshots/local-runtime-20261116/observer-journals-incoming-dtszn-form-php-1280.png</code></a></td><td>Снимок локального интерфейса: observer journals incoming dtszn form php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/observer-journals-incoming-dtszn-form-php-390.png"><code>screenshots/local-runtime-20261116/observer-journals-incoming-dtszn-form-php-390.png</code></a></td><td>Снимок локального интерфейса: observer journals incoming dtszn form php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/observer-journals-incoming-dtszn-list-php-1280.png"><code>screenshots/local-runtime-20261116/observer-journals-incoming-dtszn-list-php-1280.png</code></a></td><td>Снимок локального интерфейса: observer journals incoming dtszn list php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/observer-journals-incoming-dtszn-list-php-390.png"><code>screenshots/local-runtime-20261116/observer-journals-incoming-dtszn-list-php-390.png</code></a></td><td>Снимок локального интерфейса: observer journals incoming dtszn list php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/observer-journals-incoming-form-php-1280.png"><code>screenshots/local-runtime-20261116/observer-journals-incoming-form-php-1280.png</code></a></td><td>Снимок локального интерфейса: observer journals incoming form php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/observer-journals-incoming-form-php-390.png"><code>screenshots/local-runtime-20261116/observer-journals-incoming-form-php-390.png</code></a></td><td>Снимок локального интерфейса: observer journals incoming form php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/observer-journals-incoming-list-php-1280.png"><code>screenshots/local-runtime-20261116/observer-journals-incoming-list-php-1280.png</code></a></td><td>Снимок локального интерфейса: observer journals incoming list php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/observer-journals-incoming-list-php-390.png"><code>screenshots/local-runtime-20261116/observer-journals-incoming-list-php-390.png</code></a></td><td>Снимок локального интерфейса: observer journals incoming list php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/observer-journals-internal-form-php-1280.png"><code>screenshots/local-runtime-20261116/observer-journals-internal-form-php-1280.png</code></a></td><td>Снимок локального интерфейса: observer journals internal form php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/observer-journals-internal-form-php-390.png"><code>screenshots/local-runtime-20261116/observer-journals-internal-form-php-390.png</code></a></td><td>Снимок локального интерфейса: observer journals internal form php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/observer-journals-internal-list-php-1280.png"><code>screenshots/local-runtime-20261116/observer-journals-internal-list-php-1280.png</code></a></td><td>Снимок локального интерфейса: observer journals internal list php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/observer-journals-internal-list-php-390.png"><code>screenshots/local-runtime-20261116/observer-journals-internal-list-php-390.png</code></a></td><td>Снимок локального интерфейса: observer journals internal list php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/observer-journals-orders-form-php-1280.png"><code>screenshots/local-runtime-20261116/observer-journals-orders-form-php-1280.png</code></a></td><td>Снимок локального интерфейса: observer journals orders form php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/observer-journals-orders-form-php-390.png"><code>screenshots/local-runtime-20261116/observer-journals-orders-form-php-390.png</code></a></td><td>Снимок локального интерфейса: observer journals orders form php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/observer-journals-orders-list-php-1280.png"><code>screenshots/local-runtime-20261116/observer-journals-orders-list-php-1280.png</code></a></td><td>Снимок локального интерфейса: observer journals orders list php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/observer-journals-orders-list-php-390.png"><code>screenshots/local-runtime-20261116/observer-journals-orders-list-php-390.png</code></a></td><td>Снимок локального интерфейса: observer journals orders list php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/observer-journals-outgoing-form-php-1280.png"><code>screenshots/local-runtime-20261116/observer-journals-outgoing-form-php-1280.png</code></a></td><td>Снимок локального интерфейса: observer journals outgoing form php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/observer-journals-outgoing-form-php-390.png"><code>screenshots/local-runtime-20261116/observer-journals-outgoing-form-php-390.png</code></a></td><td>Снимок локального интерфейса: observer journals outgoing form php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/observer-journals-outgoing-list-php-1280.png"><code>screenshots/local-runtime-20261116/observer-journals-outgoing-list-php-1280.png</code></a></td><td>Снимок локального интерфейса: observer journals outgoing list php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/observer-journals-outgoing-list-php-390.png"><code>screenshots/local-runtime-20261116/observer-journals-outgoing-list-php-390.png</code></a></td><td>Снимок локального интерфейса: observer journals outgoing list php 390</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/observer-login-php-1280.png"><code>screenshots/local-runtime-20261116/observer-login-php-1280.png</code></a></td><td>Снимок локального интерфейса: observer login php 1280</td><td>PNG</td></tr>
<tr><td><a href="../screenshots/local-runtime-20261116/observer-login-php-390.png"><code>screenshots/local-runtime-20261116/observer-login-php-390.png</code></a></td><td>Снимок локального интерфейса: observer login php 390</td><td>PNG</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>tests/</strong> — 4 файла</summary>

<table width="100%"><thead><tr><th align="left">Файл</th><th align="left">Назначение</th><th align="left">Тип</th></tr></thead><tbody>
<tr><td><a href="../tests/attribution-files.py"><code>tests/attribution-files.py</code></a></td><td>В одноразовых копиях проверяет отказ при удалении, изменении, подмене подписи/ключа, symlink и hardlink защищённых файлов.</td><td>PY</td></tr>
<tr><td><a href="../tests/attribution.php"><code>tests/attribution.php</code></a></td><td>Проверяет RSA-подпись, защищённые файлы и серверную границу обязательного авторства.</td><td>PHP</td></tr>
<tr><td><a href="../tests/dashboard.cjs"><code>tests/dashboard.cjs</code></a></td><td>Node-тест статистики: печать точных значений, отмена анимации, reduced-motion и отрицательный RAF timestamp.</td><td>CJS</td></tr>
<tr><td><a href="../tests/documentation.py"><code>tests/documentation.py</code></a></td><td>Проверяет локальные ссылки/якоря, HTML-таблицы, SVG, снимки и SHA-256 неизменённых подписанных исходников.</td><td>PY</td></tr>
</tbody></table>

</details>

<details>
<summary><strong>tools/</strong> — 2 файла</summary>

<table width="100%"><thead><tr><th align="left">Файл</th><th align="left">Назначение</th><th align="left">Тип</th></tr></thead><tbody>
<tr><td><a href="../tools/check_publication.py"><code>tools/check_publication.py</code></a></td><td>Проверка Gitleaks с подтверждением публичных хешей вместо исключения каталогов.</td><td>PY</td></tr>
<tr><td><a href="../tools/security_public_values.json"><code>tools/security_public_values.json</code></a></td><td>Проверенные открытые отпечатки и идентификаторы; данные авторизации отсутствуют.</td><td>JSON</td></tr>
</tbody></table>

</details>

