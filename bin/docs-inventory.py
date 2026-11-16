#!/usr/bin/env python3
"""Regenerate the repository file catalog and inventory without touching runtime bytes."""
import argparse, collections, hashlib, html, json, re, subprocess
from table_layout import responsive_tables
from pathlib import Path
ROOT=Path(__file__).resolve().parents[1]
GENERATED={'docs/FILE_CATALOG.md','docs/STRUCTURE.md','docs/REPOSITORY_INVENTORY.json'}
EXCLUDED_PARTS={'.git','__pycache__','node_modules','vendor','.venv','venv','dist','outputs','test-results','storage','uploads','backups','logs'}
PRIVATE_PATHS={'config/database.php','config/install.pointer.json','config/install.lock','config/install-state.json','config/.install.guard','config/.installer-rate.json'}
PURPOSE={
'.gitattributes':'Сохраняет точные байты файлов Git, включая подписанный код, без преобразования окончаний строк.',
'assets/sdocrm-mark.svg':'Локальный знак SDOCRM для шапки и иллюстрации публичного руководства.',
'css/help.css':'Общий адаптивный стиль руководств трёх CRM: шапка, содержание, разделы, поиск и подвал.',
'js/help.js':'Локальный поиск по руководству, раскрытие содержания и подсветка текущего раздела.',
'help.html':'Публичное пользовательское руководство: роли, семь журналов, документы, файлы, задачи, архив и администрирование.',
'robots.txt':'Правила обхода канонической публичной страницы и закрытых рабочих маршрутов.',
'sitemap.xml':'Карта единственной публичной страницы для поисковых систем.',
'docs/PUBLIC_ENTRY.md':'Прямые адреса, единое оформление и безопасная индексация публичного входа.',
'.gitignore':'Исключает подключения, рабочие вложения, логи, резервные копии, установочные состояния и закрытые ключи.',
'.htaccess':'Закрывает служебные каталоги и файлы Apache, сохраняя доступ к рабочим страницам и установщику.',
'.user.ini':'Задаёт локальные параметры PHP для развёртывания на совместимом хостинге.',
'VERSION':'Содержит версию продукта, которую читает сборщик архивов.',
'LICENSE':'Условия лицензии исходного кода и распространения продукта.',
'NOTICE':'Уведомление об авторстве WDSR и обязательном сохранении указания автора.',
'README.md':'Обзор документооборота, основных сценариев, семи журналов, демонстрации и установки.',
'INSTALL.html':'Самостоятельная инструкция установки через панель хостинга и браузерный мастер.',
'auth.php':'Проверяет актуальную сессию и роли; блокирует отложенные записи при отзыве прав или сессии.',
'db.php':'Подключает защиту, внешнюю конфигурацию PDO, границу демонстрации и настройки организации; направляет свежую установку к мастеру.',
'functions.php':'Записывает аудит действий в audit_log и проверяет ссылки документов на удаляемые справочники.',
'helpers.php':'Вычисляет контрастный цвет текста для цветного статуса документа.',
'header.php':'Формирует общий HTML-каркас, боковую навигацию, контекст организации и подключение общих стилей и сценариев.',
'footer.php':'Закрывает рабочий контейнер и оболочку страницы, подключает общий футер.',
'index.php':'Рабочий стол: статистика журналов, внимание к срокам, последние документы, распределение статусов и личный календарь.',
'login.php':'Вход по логину и паролю, ограничение попыток и новый токен сессии; отдельный вход по ролям синтетической демонстрации.',
'logout.php':'Завершает пользовательскую сессию через защищённый запрос.',
'archive.php':'Показывает документы семи архивов и их версии файлов; администратор переносит или возвращает целый год атомарно.',
'install.php':'Вход в браузерный мастер свежей установки с ранней проверкой PHP, обязательным авторством и перенаправлением после POST.',
'download-release.php':'Выдаёт проверенный по SHA-256 hosting ZIP только в публичной синтетической демонстрации.',
'backup_db.php':'CLI или защищённый административный POST для SQL-копии подключённой базы.',
'backup_files.php':'CLI или защищённый административный POST для ZIP-копии вложений.',
'script.js':'Управляет мобильной навигацией, фокусом, закрытием окон и прокручиваемыми таблицами.',
'style.css':'Общее адаптивное оформление рабочего стола, журналов, форм, администрирования и печати.',
'config/.htaccess':'Запрещает HTTP-доступ к файлам настройки Apache.',
'config/database.example.php':'Шаблон PDO и внешней приватной конфигурации; проверяет URL, хранилище, часовой пояс и флаги демонстрации.',
'config/private.example.php':'Образец внешней приватной конфигурации без действующих секретов.',
'bin/install.php':'CLI-инициализация пустой MySQL-базы, собственного администратора и справочников под общей блокировкой установщиков.',
'bin/migrate.php':'CLI-запуск контролируемой добавочной миграции существующей установки.',
'bin/check.php':'CLI-диагностика версии PHP, расширений, схемы, часового пояса и пределов загрузки.',
'bin/seed-demo.php':'Инициализирует отдельную синтетическую публичную демонстрацию и её аккаунты; проверяет допустимую пустую базу.',
'bin/build-release.py':'Детерминированно собирает source и hosting ZIP по разрешённым путям и исключает рабочие данные и секреты.',
'bin/docs-inventory.py':'Пересчитывает полный каталог файлов, каталоги папок и SHA-256 реестр; --check проверяет воспроизводимость документов.',
'migrations/schema.sql':'Пустая MySQL8/InnoDB-схема:25таблиц, индексы и внешние ключи без пользователей и рабочих данных.',
'migrations/universal.php':'Добавляет отсутствующие архивы и признак завершения статуса, однократно заполняет нейтральные настройки существующей установки.',
'api/calendar.php':'JSON CRUD личных задач с фильтром месяца, проверкой владельца и revision-защитой параллельного изменения.',
'api/add_counterparty.php':'Защищённое быстрое добавление контрагента из формы документа с проверкой дубликата имени.',
'api/add_responsible.php':'Защищённое быстрое добавление исполнителя с должностью, контактами и состоянием active/inactive.',
'journals/check_number.php':'Проверяет занятость номера в году в активном журнале и архиве; предлагает следующий числовой номер.',
'journals/download.php':'Выдаёт конкретное вложение активного или архивного документа после проверки родителя и приватного пути.',
'journals/journalsincoming_form.php':'Совместимый старый адрес формы: делегирует incoming_form.php без отдельной логики сохранения.',
'includes/security.php':'Общие CSRF-токены, проверки структуры запроса, JSON/HTML-ошибки и безопасные вспомогательные формы.',
'includes/app_config.php':'Белый список названий организации, программы, журналов и пунктов меню; валидация и построение навигации.',
'includes/settings.php':'Загружает настройки БД один раз за запрос, предоставляет чтение, запись и сброс кеша.',
'includes/document_service.php':'Правила семи журналов: поля, номера, snapshots, атомарные CRUD, версии файлов, блокировка записи и архивирование.',
'includes/document_form.php':'Общая форма создания и редактирования семи журналов, версии вложений и диалог быстрого добавления в справочники.',
'includes/attachment_display.php':'Рендерит доступные версии вложений и сообщает о пропавшем или пустом файле.',
'includes/file_upload_component.php':'HTML-компонент выбора и перетаскивания файлов с едиными лимитами, предпросмотром и сообщениями.',
'includes/date_functions.php':'Строго преобразует календарные ISO/русские даты и форматирует отображение без молчаливой нормализации.',
'includes/deadline_helper.php':'Вычисляет срочность и просрочку по календарной дате и is_completed, объединяет сроки двух входящих журналов.',
'includes/dashboard_insights.php':'Считает открытые входящие без исполнителя, просрочки и ближайшие сроки; формирует ссылки на точный документ.',
'includes/pagination.php':'Строит номера страниц, ссылки с текущими фильтрами и сведения о количестве записей.',
'includes/audit_logger.php':'Класс AuditLogger: запись старых/новых значений в БД и файл, выборка последних событий и фильтры по пользователю/датам.',
'includes/backup_service.php':'Экспорт SQL с согласованным снимком и UTC, полная ZIP-копия и копия вложений; сохраняет завершённые резервные файлы.',
'includes/demo.php':'Проверяет синтетические маркеры и допустимую демонстрационную БД, ограничивает вход и запрещает изменения демонстрации.',
'includes/demo_seed.php':'Создаёт вымышленные документы, архивы, вложения, контрагентов, исполнителей и задачи внутри транзакции вызывающего кода.',
'includes/installer.php':'Состояния браузерной установки: требования, пустая БД, собственный администратор, обзор, публикация и безопасное продолжение.',
'includes/install_storage.php':'Проверяет внешние приватные пути и права, атомарно публикует конфигурацию и читает завершённую установку из JSON.',
'includes/installer_view.php':'Рендерит шесть экранов мастера и состояние блокировки без вывода паролей.',
'includes/attribution.php':'Проверяет RSA-подпись и защищённые байты приложения, выводит обязательное авторство и блокирует неподтверждённую сборку.',
'includes/footer.php':'Выводит нижнюю часть интерфейса, контакты организации и обязательное указание автора.',
'includes/icons.php':'Локальная SVG-библиотека пиктограмм интерфейса через sdoIcon.',
'js/calendar.js':'Календарная сетка и личные задачи: загрузка месяца, диалог, revision, ожидание запросов и обработка конфликтов.',
'js/dashboard.js':'Анимирует статистику с точными значениями при печати и reduced-motion; ограничивает диапазон промежуточного счётчика.',
'js/file-upload.js':'Синхронизирует drag/drop и input.files, лимиты пакета, список и удаление ещё не загруженных файлов.',
'js/date-mask.js':'Совместимый пустой модуль: сохраняет нативный календарный ввод и ISO-отправку дат.',
'js/modal.js':'Класс Modal и вспомогательные модальные окна быстрого добавления; работает с разметкой .modal.',
'js/installer.js':'Фокус ошибок, показ пароля и защита кнопки финальной установки от повторной отправки.',
'js/attribution.js':'Поддерживает обязательное указание автора в браузерном интерфейсе.',
'css/calendar.css':'Оформление месячной сетки, задач и диалога календаря.',
'css/installer.css':'Самостоятельное адаптивное оформление шагов и форм браузерной установки.',
'css/attribution.css':'Оформление обязательной подписи автора в рабочих страницах, входе и установщике.',
'deploy/attribution-prepend.php.example':'Пример серверного auto_prepend_file для ранней проверки авторства до обработки PHP-страницы.',
'resources/.htaccess':'Запрещает прямое HTTP-чтение служебных ресурсов подписи Apache.',
'resources/attribution-public.pem':'Открытый RSA-ключ проверки выпуска; не является закрытым ключом подписи.',
'resources/attribution.json':'Манифест авторства и SHA-256 защищённых файлов приложения.',
'resources/attribution.sig':'RSA-подпись манифеста авторства, проверяемая открытым ключом.',
'admin/index.php':'Административный обзор пользователей, справочников, настроек, резервного копирования и истории.',
'admin/users.php':'Список пользователей и безопасное удаление с сохранением исторических ссылок и защитой последнего администратора.',
'admin/user_form.php':'Создание и изменение учётной записи, роли и пароля; защита от устаревшего изменения.',
'admin/counterparties.php':'Административный список контрагентов; удаление блокируется при ссылках из документов и архивов.',
'admin/counterparty_form.php':'Создание и изменение названия, ИНН и контактов контрагента с проверкой снимка и дубликата.',
'admin/responsibles.php':'Административный список исполнителей с контактами и состоянием; проверяет ссылки перед удалением.',
'admin/responsible_form.php':'Создание и изменение исполнителя, должности, контактов и active/inactive с проверкой снимка.',
'admin/statuses.php':'Управляет названием, цветом и отдельным признаком завершения статуса с защитой устаревшей формы.',
'admin/settings.php':'Настройка организации, подписей и порядка меню, названий журналов и постраничного лимита.',
'admin/audit_log.php':'Административный просмотр и фильтрация журнала действий по пользователю, действию и датам.',
'admin/backup.php':'Собирает базу, исходники и вложения в ZIP и показывает ссылку для скачивания.',
'admin/download.php':'Защищённое административное скачивание сохранённой резервной копии без удаления после выдачи.',
'docs/INDEX.md':'Основная навигация по пользовательской, эксплуатационной и технической документации продукта.',
'docs/README.md':'Короткий переход к основному указателю документации INDEX.md.',
'docs/FILE_CATALOG.md':'Полный сгруппированный каталог назначения каждого файла репозитория.',
'docs/STRUCTURE.md':'Все каталоги с прямыми и рекурсивными количествами файлов и папок.',
'docs/REPOSITORY_INVENTORY.json':'Машинный список файлов, размеров, SHA-256 и каталогов без самоссылочных контрольных сумм.',
'docs/DATA_MODEL.md':'Полная схема25таблиц, поля, SQL-ограничения, связи и правила жизненного цикла документов.',
'docs/SECURITY.md':'Границы безопасности: роли, сессии, приватные файлы, подпись и эксплуатационные обязанности.',
'docs/SUPPLY.md':'Состав репозитория и архивов, исключение секретов и рабочих данных, воспроизводимость поставки.',
'docs/THIRD_PARTY_GRAPHICS.md':'Происхождение оригинальных логотипов технологий, лицензия Devicon и ссылки на сохранённые источники.',
'docs/API.md':'Контракты внутренних JSON и файловых HTTP-маршрутов, аутентификация, CSRF и коды ошибок.',
'docs/ROLES.md':'Матрица observer/editor/admin, личные данные и ограничения публичной демонстрации.',
'docs/HOSTING-README.md':'Краткая инструкция владельцу готового hosting ZIP: подготовка домена, запуск мастера, приватные файлы и обслуживание.',
'docs/INSTALL.md':'Установка на выделенный Linux/PHP/MySQL-домен, требования и безопасное восстановление прерванного мастера.',
'docs/OPERATIONS.md':'Эксплуатация, резервное копирование, восстановление, миграции и параметры хостинга.',
'docs/DEMO.md':'Синтетическая демонстрация: роли, граница read-only, наполнение и отдельная база.',
'docs/ATTRIBUTION.md':'Техническая проверка авторства, подписи и правила изменения защищённых файлов.',
'docs/RELEASE.md':'Постоянная процедура сборки, подписи, проверки и публикации архивов выпуска.',
'docs/RELEASE-0.2.0.md':'Состав и изменения выпуска0.2.0, установка и ограничения.',
'docs/ROADMAP.md':'План развития с разделением реализованного поведения и будущих возможностей.',
'docs/apache.conf.example':'Пример Apache virtual host с закрытием служебных путей.',
'docs/nginx-location.conf.example':'Пример Nginx locations для PHP, загрузок и запрета служебных каталогов.',
'docs/WORKFLOWS.md':'Основные пользовательские сценарии регистрации, исполнения, архивирования и администрирования.',
'docs/TECHNOLOGIES.md':'Технологии и фактические требования приложения, установки и разработки.',
'docs/TESTING.md':'Постоянные команды проверок и границы автоматического покрытия.',
'docs/SCREENSHOTS.md':'Галерея реальных экранов и ссылки на сохранённые снимки интерфейса.',
'docs/UI_MAP.md':'Карта экранов, действий и переходов рабочего интерфейса и установки.',
'CHANGELOG.md':'История изменений продукта по выпускам.',
'SECURITY.md':'Порядок сообщения о проблемах безопасности и поддерживаемые границы продукта.',
'THIRD_PARTY_NOTICES.md':'Использованные сторонние компоненты и их уведомления.',
'RELEASE-MANIFEST.json':'Состав и контрольные суммы исходного выпуска; редакционная документация не пересоздаёт архив выпуска.',
}
JOURNALS={'appeals':'обращений','incoming':'входящих документов','incoming_dtszn':'дополнительных входящих','internal':'внутренних документов','outgoing':'исходящих документов','correspondence':'переписки','orders':'приказов'}
for key,label in JOURNALS.items():
    PURPOSE[f'journals/{key}_list.php']=f'Реестр {label}: поиск и фильтры, пагинация, печать, вложения и защищённое удаление редактором.'
    PURPOSE[f'journals/{key}_form.php']=f'Назначает стабильный ключ {key} общей форме создания и изменения {label}.'
FOLDERS={'.':'Корневые страницы, запуск приложения, стили и документы продукта.','.github':'Настройки репозитория и автоматических проверок GitHub.','.github/workflows':'Сценарии CI: проверка исходников, документации и тестов.','admin':'Административные страницы пользователей, справочников, настроек, аудита и резервных копий.','api':'Внутренние HTTP JSON-обработчики личного календаря и быстрого добавления в справочники.','bin':'CLI-инструменты установки, миграции, диагностики, наполнения демонстрации, сборки и документации.','config':'Публичные шаблоны настройки и правила запрета доступа; рабочее подключение исключено из Git.','css':'Локальные стили календаря, установщика и обязательной подписи автора.','deploy':'Примеры интеграции проверки подписи в серверный запуск PHP.','docs':'Пользовательские и технические руководства, схемы и каталоги продукта.','includes':'Общие службы данных, безопасности, представления, установки, файлов и резервного копирования.','journals':'Списки и формы семи журналов, проверка номера и скачивание вложений.','js':'Браузерные сценарии календаря, статистики, загрузки, диалогов, установки и авторства.','migrations':'Пустая SQL-схема и контролируемое обновление существующей базы.','resources':'Открытый ключ, подписанный манифест и подпись приложения; закрытый ключ здесь не хранится.','tests':'Автоматические проверки авторства и поведения браузерной статистики.','screenshots':'Сохранённые реальные снимки экранов продукта.','assets':'Изображения и схемы технической документации.','assets/docs':'Векторные схемы устройства и сценариев приложения.','docs/assets':'Иллюстрации и векторные схемы технической документации.','docs/assets/technology-logos':'Оригинальные логотипы Devicon с лицензией и источниками.','docs/assets/wdsr':'Семь SVG-значков социальных профилей разработчика, источники и лицензия CC0.','docs/assets/mobile':'Шесть самостоятельных вертикальных SVG-схем для узкого экрана README.'}

def purpose(path,data):
    if path=='bin/table_layout.py':return 'Ширина столбцов и перенос идентификаторов в справочных таблицах.'
    if path.startswith('screenshots/local-runtime-20261116/'):
        return {'INDEX.md':'Каталог снимков локального интерфейса','manifest.json':'Страницы, роли, размеры и происхождение снимков','expected-pages.json':'Исходный перечень страниц и общих шаблонов'}.get(Path(path).name,'Снимок локального интерфейса: '+Path(path).stem.replace('-',' '))

    additional={'.editorconfig': 'Единые кодировка, окончания строк и пробелы.', '.github/workflows/publication.yml': 'Проверка всей доступной истории и публикуемых файлов на секреты.', 'tools/check_publication.py': 'Проверка Gitleaks с подтверждением публичных хешей вместо исключения каталогов.', 'tools/security_public_values.json': 'Проверенные открытые отпечатки и идентификаторы; данные авторизации отсутствуют.'}
    if path in additional:return additional[path]
    if path in PURPOSE:return PURPOSE[path]
    name=Path(path).name
    if path=='docs/assets/wdsr/LICENSE-CC0.txt':return 'Текст CC0 1.0 для использованных SVG-контуров Simple Icons в социальных значках WDSR.'
    if path=='docs/assets/wdsr/SOURCES.json':return 'Источники социальных значков: commit Simple Icons, CC0, оригинальные векторы и публичные профили разработчика.'
    if path.startswith('docs/assets/wdsr/') and name.endswith('.svg'):
        labels={'vk':'ВКонтакте','telegram':'Telegram','x':'X','youtube':'YouTube','dzen':'Дзен','max':'MAX','rutube':'RUTUBE'}
        return 'SVG-значок ссылки на профиль разработчика @pynikovdd в '+labels[name[:-4]]+' для блока авторства документации.'
    if path=='docs/assets/technology-logos/LICENSE':return 'Лицензия MIT проекта Devicon на включённые оригинальные логотипы технологий.'
    if path=='docs/assets/technology-logos/SOURCE.json':return 'Происхождение логотипов Devicon: upstream commit, пути, названия, лицензия и контрольные суммы.'
    if path.startswith('docs/assets/technology-logos/') and name.endswith('.svg'):return 'Оригинальный логотип технологии '+name[:-4]+' из Devicon для схемы технологического стека.'
    if path=='screenshots/0.2.0/manifest.json':return 'Реестр пяти реальных снимков версии0.2.0: состояния, роли, размеры, происхождение и SHA-256.'
    if path.startswith('.github/workflows/'):return f'Сценарий GitHub Actions «{name}»: ссылки и схемы документации, подпись исходников и локальные PHP/Node-проверки.'
    if path.startswith('tests/'):
        explicit={'documentation.py':'Проверяет локальные ссылки/якоря, HTML-таблицы, SVG, снимки и SHA-256 неизменённых подписанных исходников.', 'attribution.php':'Проверяет RSA-подпись, защищённые файлы и серверную границу обязательного авторства.','attribution-files.py':'В одноразовых копиях проверяет отказ при удалении, изменении, подмене подписи/ключа, symlink и hardlink защищённых файлов.','dashboard.cjs':'Node-тест статистики: печать точных значений, отмена анимации, reduced-motion и отрицательный RAF timestamp.'}
        if name in explicit:return explicit[name]
    if path.startswith('docs/') and name.endswith('.md'):
        heading=re.search(r'^#\s+(.+)',data.decode('utf8','replace'),re.M)
        if heading:return 'Руководство «'+heading.group(1).strip()+'».'
    if path.startswith('docs/assets/mobile/') and name.endswith('.svg'):
        subjects={'product':'назначение продукта и семь журналов','workflow':'путь документа от справочников до архива','server':'браузер, PHP, MySQL и приватное хранилище','data-overview':'25 таблиц и связи служебных данных с журналами и архивами','structure':'папки и слои исходников','technologies':'технологический стек с локальными оригинальными логотипами Devicon'}
        return 'Вертикальная мобильная SVG-схема: '+subjects[name[:-4]]+'. Выбирается через picture/media в README.'
    if name.endswith('.svg'):
        text=data.decode('utf8','replace');label=re.search(r'<title[^>]*>(.*?)</title>',text,re.S)
        return 'Векторная схема «'+(html.unescape(re.sub('<.*?>','',label.group(1))).strip() if label else name[:-4])+'» для документации.'
    if path.startswith('screenshots/') and Path(path).suffix.lower() in {'.png','.jpg','.webp'}:return 'Реальный снимок интерфейса: '+name.rsplit('.',1)[0].replace('-',' ').replace('_',' ')+'.'
    raise ValueError('Add a reviewed, specific purpose for '+path)

def collect():
    raw=subprocess.check_output(['git','ls-files','--cached','--others','--exclude-standard','-z'],cwd=ROOT).decode('utf8')
    paths=sorted(set(filter(None,raw.split('\0')))|GENERATED)
    records=[]
    for path in paths:
        if path in PRIVATE_PATHS or any(part in EXCLUDED_PARTS for part in Path(path).parts) or Path(path).suffix=='.pyc':continue
        full=ROOT/path
        if full.is_symlink():raise ValueError('Symlink not supported in inventory: '+path)
        if not full.is_file() and path not in GENERATED:continue
        data=full.read_bytes() if full.exists() else b''
        functions=re.findall(r'^\s*(?:public\s+|private\s+|protected\s+|static\s+)*function\s+([A-Za-z_]\w*)\s*\(',data.decode('utf8','replace'),re.M) if full.suffix=='.php' else []
        records.append({'path':path,'type':full.suffix.lstrip('.').upper() or 'TEXT','purpose':re.sub(r'([0-9])([А-Яа-яЁё])',r'\1 \2',purpose(path,data)),'size_bytes':None if path in GENERATED else len(data),'sha256':None if path in GENERATED else hashlib.sha256(data).hexdigest(),'symbols':functions})
    dirs={'.'}
    for row in records:
        dirs.update(str(p).replace('\\','/') for p in Path(row['path']).parents if str(p)!='.')
    folders=[]
    for path in sorted(dirs):
        prefix='' if path=='.' else path+'/'
        descendants=[r for r in records if r['path'].startswith(prefix)]
        immediate=[r for r in descendants if '/' not in r['path'][len(prefix):]]
        children=[d for d in dirs if d!='.' and str(Path(d).parent).replace('\\','/')==path]
        description=FOLDERS.get(path)
        if path=='tools':description='Инструменты контроля оформления и безопасной публикации.'
        if not description:
            if path.startswith('screenshots/'):description='Снимки экранов: '+path.removeprefix('screenshots/')+'.'
            elif path.startswith(('assets/','docs/assets/')):description='Иллюстрации документации: '+Path(path).name+'.'
            else:raise ValueError('Add a specific directory purpose for '+path)
        folders.append({'path':path,'purpose':description,'direct_files':len(immediate),'direct_directories':len(children),'recursive_files':len(descendants),'recursive_directories':sum(1 for d in dirs if d!=path and d.startswith(prefix)) if prefix else len(dirs)-1})
    return records,folders

def plural_files(count):
    if count%100 in {11,12,13,14}:return 'файлов'
    return 'файл' if count%10==1 else ('файла' if count%10 in {2,3,4} else 'файлов')

def table(headers,rows,widths=None):
    import html
    if len(headers)==2:
        widths=[330,670]
    elif len(headers)==3:
        widths=[250,250,500]
    else:
        widths=widths or [None]*len(headers)
    if headers in (['Файл','Назначение'],['Каталог','Назначение']):
        headers=['Путь','Назначение']
    cells=[]
    for label,width in zip(headers,widths):
        size=f' width="{width}"' if width else ''
        cells.append(f'<th{size} align="left">{html.escape(label)}</th>')
    lines=['<table width="100%"><thead><tr>'+''.join(cells)+'</tr></thead><tbody>']
    for row in rows:
        cells=[]
        for value in row:
            alignment='right' if value.strip().isdecimal() else 'left'
            cells.append(f'<td align="{alignment}" valign="top">{value}</td>')
        lines.append('<tr>'+''.join(cells)+'</tr>')
    lines.append('</tbody></table>')
    return '\n'.join(lines)+'\n'

def outputs():
    records,folders=collect();version=(ROOT/'VERSION').read_text().strip();types=dict(sorted(collections.Counter(r['type'] for r in records).items()))
    policy='Учитываются Git-tracked файлы и неигнорируемые новые файлы рабочей копии. .git, секретные подключения, установочное состояние, рабочие данные, архивы выпуска и зависимости исключены правилами Git и явным списком приватных/runtime-путей генератора. Сам генерируемый реестр и его два Markdown-представления учитываются в количествах, но имеют size_bytes/sha256=null, чтобы избежать самоссылочных сумм. SHA-256 остальных файлов считается по точным байтам, без нормализации.'
    inv={'format_version':1,'product':'SDOCRM','product_version':version,'scope':policy,'digest_exclusions':sorted(GENERATED),'counts':{'files':len(records),'directories_excluding_root':len(folders)-1,'types':types},'directories':folders,'files':records}
    catalog=f'# Полный каталог файлов SDOCRM {version}\n\n**Файлы: {len(records)}. Каталоги: {len(folders)-1}.** Каждый файл перечислен один раз; раскройте нужную папку.\n\n[Структура](STRUCTURE.md) · [Машинный реестр](REPOSITORY_INVENTORY.json) · [Документация](INDEX.md)\n\n{policy}\n\n'
    for folder in folders:
        path=folder['path'];rows=[r for r in records if str(Path(r['path']).parent).replace('\\','/')==path]
        if not rows:continue
        label='Корневые файлы' if path=='.' else path+'/'
        catalog+=f'<details>\n<summary><strong>{html.escape(label)}</strong> — {len(rows)} {plural_files(len(rows))}</summary>\n\n'+table(['Файл','Назначение','Тип'],[[f'<a href="../{html.escape(r["path"],quote=True)}"><code>{html.escape(r["path"])}</code></a>',html.escape(r['purpose']),r['type']] for r in rows])+'\n</details>\n\n'
    structure=f'# Структура SDOCRM {version}\n\n**Файлы: {len(records)} · Каталоги без корня: {len(folders)-1} · Строк с корнем: {len(folders)}.**\n\nПрямые количества относятся только к содержимому указанного каталога; рекурсивные включают всё его поддерево. Пустые неотслеживаемые папки не учитываются.\n\n[Все файлы](FILE_CATALOG.md) · [JSON-реестр](REPOSITORY_INVENTORY.json) · [Документация](INDEX.md)\n\n'+table(['Каталог','Назначение','Файлы напрямую','Папки напрямую','Файлы рекурсивно','Папки рекурсивно'],[[f'<code>{html.escape(d["path"])}</code>',html.escape(d['purpose']),str(d['direct_files']),str(d['direct_directories']),str(d['recursive_files']),str(d['recursive_directories'])] for d in folders])+f'\n{policy}\n\nПересчёт: `python bin/docs-inventory.py`; проверка без записи: `python bin/docs-inventory.py --check`. Это каталог текущего репозитория, а не манифест ранее опубликованного ZIP. Состав поставки определяется [процедурой выпуска](RELEASE.md).\n'
    return {'docs/FILE_CATALOG.md':catalog,'docs/STRUCTURE.md':structure,'docs/REPOSITORY_INVENTORY.json':json.dumps(inv,ensure_ascii=False,indent=2)+'\n'}
def main():
    parser=argparse.ArgumentParser(description=__doc__);parser.add_argument('--check',action='store_true');args=parser.parse_args();result=outputs();bad=[]
    for path,value in result.items():
        if path.endswith('.md'):value=responsive_tables(value, ROOT/path)
        wanted=value.encode('utf8');full=ROOT/path
        if args.check:
            if not full.exists() or full.read_bytes()!=wanted:bad.append(path)
        else:full.parent.mkdir(parents=True,exist_ok=True);full.write_bytes(wanted)
    if bad:raise SystemExit('Regenerate stale documentation: '+', '.join(bad))
    print('Documentation inventory '+('current' if args.check else 'generated')+': '+str(len(json.loads(result['docs/REPOSITORY_INVENTORY.json'])['files']))+' files')
if __name__=='__main__':main()
