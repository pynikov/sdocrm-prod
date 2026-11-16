<p align="center"><img src="docs/assets/product-mark.svg" width="112" alt="SDOCRM — знак документа"></p>
<h1 align="center">SDOCRM</h1>

<p align="center">Сотрудники организации регистрируют документы в журналах, назначают исполнителей и следят за сроками.</p>

<p align="center">Веб-приложение для документооборота · Версия 0.2.0</p>

<p align="center"><a href="https://sdocrm.wdsr.ru/"><strong>🚀 Открыть</strong></a> · <a href="https://sdocrm.wdsr.ru/download-release.php"><strong>📦 Скачать</strong></a> · <a href="docs/DEMO.md"><strong>🔑 Демонстрация</strong></a> · <a href="docs/INSTALL.md"><strong>🛠️ Установка</strong></a> · <a href="docs/INDEX.md"><strong>📚 Документация</strong></a></p>

<a id="sections"></a>

### Разделы

<table align="center" width="100%">
<tr>
<td align="center" width="25%"><a href="#overview"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/01-mobile.svg"><img src="docs/assets/menu/01.svg" width="160" alt="📌 Обзор"></picture></a></td>
<td align="center" width="25%"><a href="#demo"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/02-mobile.svg"><img src="docs/assets/menu/02.svg" width="160" alt="🔑 Демо"></picture></a></td>
<td align="center" width="25%"><a href="#install"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/03-mobile.svg"><img src="docs/assets/menu/03.svg" width="160" alt="🛠️ Установка"></picture></a></td>
<td align="center" width="25%"><a href="#screens"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/04-mobile.svg"><img src="docs/assets/menu/04.svg" width="160" alt="💻 Экраны"></picture></a></td>
</tr>
<tr>
<td align="center" width="25%"><a href="#architecture"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/05-mobile.svg"><img src="docs/assets/menu/05.svg" width="160" alt="🧭 Архитектура"></picture></a></td>
<td align="center" width="25%"><a href="#structure"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/06-mobile.svg"><img src="docs/assets/menu/06.svg" width="160" alt="📂 Структура"></picture></a></td>
<td align="center" width="25%"><a href="#public"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/07-mobile.svg"><img src="docs/assets/menu/07.svg" width="160" alt="🌐 Публичная часть"></picture></a></td>
<td align="center" width="25%"><a href="#accounts"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/08-mobile.svg"><img src="docs/assets/menu/08.svg" width="160" alt="👥 Кабинеты"></picture></a></td>
</tr>
<tr>
<td align="center" width="25%"><a href="#admin"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/09-mobile.svg"><img src="docs/assets/menu/09.svg" width="160" alt="🔐 Управление"></picture></a></td>
<td align="center" width="25%"><a href="#components"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/10-mobile.svg"><img src="docs/assets/menu/10.svg" width="160" alt="🔧 Компоненты"></picture></a></td>
<td align="center" width="25%"><a href="#stack"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/11-mobile.svg"><img src="docs/assets/menu/11.svg" width="160" alt="🧰 Технологии"></picture></a></td>
<td align="center" width="25%"><a href="#data"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/12-mobile.svg"><img src="docs/assets/menu/12.svg" width="160" alt="💾 Данные"></picture></a></td>
</tr>
<tr>
<td align="center" width="25%"><a href="#history"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/13-mobile.svg"><img src="docs/assets/menu/13.svg" width="160" alt="🕘 История"></picture></a></td>
<td align="center" width="25%"><a href="#docs"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/14-mobile.svg"><img src="docs/assets/menu/14.svg" width="160" alt="📚 Документация"></picture></a></td>
</tr>
</table>

---

<a id="overview"></a>
<a id="-описание-приложения"></a>

## 📌 Обзор

**SDOCRM** — система для регистрации обращений и документов, назначения исполнителей и контроля сроков. Делопроизводители, секретари и руководители хранят сведения и вложения в семи журналах, находят нужные записи, печатают списки и передают документы в архив.

**Рабочий путь:** справочники → регистрация → вложения и версии → исполнение → архив. Каждая компания устанавливает свою копию с отдельной базой и хранилищем. Названия программы, организации, журналов и меню меняются в настройках.

<p align="center"><a href="docs/assets/workflow.svg"><picture><source media="(max-width:600px)" srcset="docs/assets/mobile/workflow.svg"><img src="docs/assets/workflow.svg" width="1000" alt="Последовательность работы с документом"></picture></a></p><table width="100%"><thead><tr><th width="330" align="left">Направление</th><th width="670" align="left">Что делает пользователь</th></tr></thead><tbody>
<tr><td align="left" valign="top">Регистрация</td><td align="left" valign="top">Выбирает журнал, номер и год, заполняет даты, содержание и сведения отправителя. Номер проверяется также по архиву.</td></tr>
<tr><td align="left" valign="top">Работа с документом</td><td align="left" valign="top">Указывает исполнителя, срок, статус и отметку исполнения в журналах, где предусмотрены эти поля.</td></tr>
<tr><td align="left" valign="top">Вложения</td><td align="left" valign="top">Прикладывает разрешённые файлы и скачивает доступные версии; одинаковое имя не заменяет прежнюю версию.</td></tr>
<tr><td align="left" valign="top">Контроль</td><td align="left" valign="top">Видит распределение документов, просроченные входящие, ближайшие сроки и личные задачи.</td></tr>
<tr><td align="left" valign="top">Порядок</td><td align="left" valign="top">Ищет и фильтрует записи, печатает списки, просматривает архив и историю действий.</td></tr>
</tbody></table>

Схемы семи журналов фиксированы. Переименование меню не создаёт новые поля и не ограничивает доступ по URL. Удаление документов окончательное. Согласование по маршрутам, корзина и детальные права подразделений перечислены отдельно в [плане развития](docs/ROADMAP.md).

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="demo"></a>
<a id="-демонстрация-и-доступы"></a>

## 🔑 Демонстрация

Выберите роль на странице входа, чтобы посмотреть доступные ей экраны и действия.

[Откройте демонстрацию](https://sdocrm.wdsr.ru/login.php) и выберите роль. Это отдельная учебная база с вымышленными документами. Все три кабинета работают только для чтения; сохранение, загрузка, удаление и архивирование запрещены сервером. SQL-копии публичному администратору недоступны.

**Общий публичный учебный пароль:** `Demo-ReadOnly-2026!`. Он не создаётся в собственных установках.

<details>
<summary><strong>🔑 Все публичные доступы · 3 аккаунта</strong></summary>

<table width="100%"><thead><tr><th width="250" align="left">Кабинет</th><th width="250" align="left">Просмотр</th><th width="500" align="left">Логин</th></tr></thead><tbody>
<tr><td align="left" valign="top">Администратор</td><td align="left" valign="top">Журналы, формы, справочники и настройки.</td><td align="left" valign="top"><code>demo.admin</code></td></tr>
<tr><td align="left" valign="top">Редактор</td><td align="left" valign="top">Рабочие журналы и формы, без управления системой.</td><td align="left" valign="top"><code>demo.editor</code></td></tr>
<tr><td align="left" valign="top">Наблюдатель</td><td align="left" valign="top">Журналы, фильтры, архив, печать и свои задачи.</td><td align="left" valign="top"><code>demo.observer</code></td></tr>
</tbody></table>

</details>

Учебный пример собственной установки содержит 196 текущих документов, 35 архивных и 63 TXT-вложения. Он использует вашего администратора и допускает изменения. Чистая установка создаётся без учебных документов. [Подробнее о демонстрации](docs/DEMO.md).

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="install"></a>
<a id="installation"></a>
<a id="-установка-и-обновление"></a>

## 🛠️ Установка

Для собственной установки подготовьте отдельный сайт с HTTPS и базу данных организации.

1. Распакуйте содержимое `SDOCRM-0.2.0-hosting.zip` в корень отдельного HTTPS-сайта, включая скрытые файлы.
2. Создайте новую пустую MySQL-базу и её пользователя в панели хостинга.
3. Откройте сайт или `/install.php`: мастер проверит окружение, подключение и приватную папку, предложит создать собственного администратора.
4. Выберите чистую установку для работы либо учебное наполнение для знакомства и подтвердите параметры.

Composer, npm, Git и SSH пользователю архива не нужны. Требуются Linux, PHP 8.3+, MySQL 8.0, необходимые PHP-расширения и доступ к приватной папке вне публичного каталога. Мастер отказывается перезаписывать непустую базу. При сбое данные не удаляются автоматически: исходная сессия может повторить публикацию уже подготовленной конфигурации; после частичной ошибки создания таблиц нужны другая пустая база и новая приватная папка.

[Инструкция установки](docs/INSTALL.md) · [Автономная помощь](INSTALL.html) · [Обновление и восстановление](docs/OPERATIONS.md) · [Состав поставки](docs/SUPPLY.md)

Обновление выполняется после согласованной копии базы, кода и вложений с сохранением приватной конфигурации и применением миграции. Обязательная подпись WDSR и правила подписанной сборки описаны в [LICENSE](LICENSE) и [ATTRIBUTION.md](docs/ATTRIBUTION.md). Проверка локальная, без сервера активации.

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="screens"></a>
<a id="-основные-экраны"></a>

## 💻 Основные экраны

Оригинальные снимки Edge от 08.11.2026, версия 0.2.0. Публичные данные вымышлены. Полные [каталог снимков](docs/SCREENSHOTS.md) и [карта экранов и состояний](docs/UI_MAP.md) доступны отдельно.

<details>
<summary><strong>💻 Вход и выбор роли</strong></summary>

Посетитель; три роли публичной демонстрации.

<p align="center"><a href="screenshots/0.2.0/sdocrm-public-demo-login.jpg"><img src="screenshots/0.2.0/sdocrm-public-demo-login.jpg" width="900" alt="Вход и выбор роли"></a></p>
</details>
<details>
<summary><strong>💻 Панель администратора</strong></summary>

Администратор; заполненная учебная панель, изменения отключены.

<p align="center"><a href="screenshots/0.2.0/sdocrm-public-demo-dashboard.jpg"><img src="screenshots/0.2.0/sdocrm-public-demo-dashboard.jpg" width="900" alt="Панель администратора"></a></p>
</details>
<details>
<summary><strong>💻 Мобильный вход</strong></summary>

Посетитель; карточки ролей в одну колонку.

<p align="center"><a href="screenshots/0.2.0/sdocrm-public-demo-mobile.jpg"><img src="screenshots/0.2.0/sdocrm-public-demo-mobile.jpg" width="375" alt="Мобильный вход"></a></p>
</details>
<details>
<summary><strong>💻 Мастер установки</strong></summary>

Первый запуск; приветствие до создания базы.

<p align="center"><a href="screenshots/0.2.0/sdocrm-installer-desktop.jpg"><img src="screenshots/0.2.0/sdocrm-installer-desktop.jpg" width="900" alt="Мастер установки"></a></p>
</details>
<details>
<summary><strong>💻 Мастер на телефоне</strong></summary>

Первый запуск; мобильная компоновка приветствия.

<p align="center"><a href="screenshots/0.2.0/sdocrm-installer-mobile.jpg"><img src="screenshots/0.2.0/sdocrm-installer-mobile.jpg" width="375" alt="Мастер на телефоне"></a></p>
</details>

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="architecture"></a>
<a id="-архитектура"></a>

## 🧭 Архитектура

SDOCRM обслуживает документы одной организации. Журналы и задачи используют общую базу, а вложения хранятся в приватном каталоге.

<p align="center"><a href="docs/assets/product.svg"><picture><source media="(max-width:600px)" srcset="docs/assets/mobile/product.svg"><img src="docs/assets/product.svg" width="1000" alt="Пользователи и модули SDOCRM"></picture></a></p>
<p align="center"><a href="docs/assets/server.svg"><picture><source media="(max-width:600px)" srcset="docs/assets/mobile/server.svg"><img src="docs/assets/server.svg" width="1000" alt="Браузер, веб-сервер, PHP-FPM, MySQL и приватное хранилище"></picture></a></p>
Приложение отдаёт HTML с сервера; JavaScript улучшает навигацию, календарь, загрузки и графики. В схеме Nginx PHP выполняется через FastCGI/PHP-FPM. Apache — отдельный вариант с собственными правилами. Рабочие данные находятся в MySQL и приватных файлах; внешние API и штатный фоновой демон для работы приложения не требуются.

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="structure"></a>
<a id="-структура-репозитория"></a>

## 📂 Структура проекта

Главные точки входа и каталоги показывают, где искать код приложения, конфигурацию и документацию.

<p align="center"><a href="docs/assets/structure.svg"><picture><source media="(max-width:600px)" srcset="docs/assets/mobile/structure.svg"><img src="docs/assets/structure.svg" width="1000" alt="Группы каталогов репозитория SDOCRM"></picture></a></p>
<table width="100%"><thead><tr><th width="330" align="left">Группа</th><th width="670" align="left">Назначение</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>admin / journals / api</code></td><td align="left" valign="top">Административные страницы, семь журналов и браузерные обработчики.</td></tr>
<tr><td align="left" valign="top"><code>includes / config</code></td><td align="left" valign="top">Общая логика и примеры подключения. Реальный конфиг исключён из Git.</td></tr>
<tr><td align="left" valign="top"><code>css / js</code></td><td align="left" valign="top">Локальные стили и скрипты интерфейса.</td></tr>
<tr><td align="left" valign="top"><code>bin / migrations / resources</code></td><td align="left" valign="top">CLI, чистая схема, миграция и публичные данные подписи.</td></tr>
<tr><td align="left" valign="top"><code>docs / screenshots</code></td><td align="left" valign="top">Документация, схемы, источники графики и оригиналы экранов.</td></tr>
<tr><td align="left" valign="top"><code>tests / .github</code></td><td align="left" valign="top">Проверки и автоматизация разработки.</td></tr>
</tbody></table>

<details>
<summary><strong>📂 Полное дерево и назначение файлов</strong></summary>

[Структура и количества](docs/STRUCTURE.md) · [Каталог каждого файла](docs/FILE_CATALOG.md) · [Машинный реестр](docs/REPOSITORY_INVENTORY.json)

Подсчёт включает отслеживаемые файлы, корень учитывается отдельно. Приватные подключения, рабочие базы, вложения, кеши и копии в дерево исходников не входят.
</details>

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="public"></a>
<a id="-публичная-часть"></a>

## 🌐 Публичная часть

До входа пользователю доступны страница авторизации и руководство по работе с документами.

<table width="100%"><thead><tr><th width="330" align="left">Страница</th><th width="670" align="left">Назначение</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>/login.php</code></td><td align="left" valign="top">Вход; в публичной демонстрации — выбор учебной роли.</td></tr>
<tr><td align="left" valign="top"><code>/install.php</code></td><td align="left" valign="top">Мастер новой установки; повторный запуск завершённой установки заблокирован.</td></tr>
<tr><td align="left" valign="top"><code>/INSTALL.html</code></td><td align="left" valign="top">Автономная инструкция, доступная до настройки подключения.</td></tr>
<tr><td align="left" valign="top"><code>/download-release.php</code></td><td align="left" valign="top">Выдача проверенного ZIP только на публичном демонстрационном развёртывании.</td></tr>
</tbody></table>

Корневой адрес ведёт в приложение с проверкой входа, а на новой установке — к мастеру. Публичная корневая страница доступна поисковым системам; рабочие кабинеты и обработчики закрыты от индексации. Это демонстрация кабинетов, без маркетингового сайта, пользовательской регистрации и почтовой формы.

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="accounts"></a>
<a id="workspaces"></a>
<a id="-кабинеты-и-журналы"></a>

## 👥 Кабинеты пользователей

Роль сотрудника определяет, сможет ли он просматривать документы, редактировать записи или управлять установкой.

<table width="100%"><thead><tr><th width="330" align="left">Роль</th><th width="670" align="left">В собственной рабочей установке</th></tr></thead><tbody>
<tr><td align="left" valign="top">Администратор</td><td align="left" valign="top">Документы, годовой перенос в архив, пользователи и исполнители, справочники, настройки, аудит и копии.</td></tr>
<tr><td align="left" valign="top">Редактор</td><td align="left" valign="top">Создание, изменение и удаление документов; чтение журналов и архива, быстрые справочники.</td></tr>
<tr><td align="left" valign="top">Наблюдатель</td><td align="left" valign="top">Чтение журналов и архива, печать и скачивание. Редакторские формы недоступны.</td></tr>
</tbody></table>

Все роли ведут собственные личные задачи; календарь наблюдателя не делает его редактором документов. Видимость пункта меню не заменяет права. Одна установка — одна организация с общими журналами, без изоляции подразделений по строкам.

<details>
<summary><strong>📄 Обращения</strong></summary>

Заявитель, содержание, резолюция, исполнение и статус.

<table width="100%"><thead><tr><th width="330" align="left">Действие</th><th width="670" align="left">Результат</th></tr></thead><tbody>
<tr><td align="left" valign="top">Список и фильтры</td><td align="left" valign="top"><code>/journals/appeals_list.php</code> — записи, поиск, страницы списка и применимые поля фильтра.</td></tr>
<tr><td align="left" valign="top">Создание и правка</td><td align="left" valign="top"><code>/journals/appeals_form.php</code> — форма для администратора и редактора; конфликт старой версии отклоняется.</td></tr>
<tr><td align="left" valign="top">Файлы</td><td align="left" valign="top">Список вложений и версий, защищённое скачивание по принадлежности документу.</td></tr>
<tr><td align="left" valign="top">Печать</td><td align="left" valign="top">Представление списка с учётом фильтров через <code>?print=1</code>.</td></tr>
</tbody></table>

</details>
<details>
<summary><strong>📄 Входящие документы</strong></summary>

Отправитель, внешний номер и дата, исполнитель, срок и статус.

<table width="100%"><thead><tr><th width="330" align="left">Действие</th><th width="670" align="left">Результат</th></tr></thead><tbody>
<tr><td align="left" valign="top">Список и фильтры</td><td align="left" valign="top"><code>/journals/incoming_list.php</code> — записи, поиск, страницы списка и применимые поля фильтра.</td></tr>
<tr><td align="left" valign="top">Создание и правка</td><td align="left" valign="top"><code>/journals/incoming_form.php</code> — форма для администратора и редактора; конфликт старой версии отклоняется.</td></tr>
<tr><td align="left" valign="top">Файлы</td><td align="left" valign="top">Список вложений и версий, защищённое скачивание по принадлежности документу.</td></tr>
<tr><td align="left" valign="top">Печать</td><td align="left" valign="top">Представление списка с учётом фильтров через <code>?print=1</code>.</td></tr>
</tbody></table>

</details>
<details>
<summary><strong>📄 Дополнительные входящие</strong></summary>

Отдельная нумерация и регистрация дополнительных входящих; те же группы контроля исполнения.

<table width="100%"><thead><tr><th width="330" align="left">Действие</th><th width="670" align="left">Результат</th></tr></thead><tbody>
<tr><td align="left" valign="top">Список и фильтры</td><td align="left" valign="top"><code>/journals/incoming_dtszn_list.php</code> — записи, поиск, страницы списка и применимые поля фильтра.</td></tr>
<tr><td align="left" valign="top">Создание и правка</td><td align="left" valign="top"><code>/journals/incoming_dtszn_form.php</code> — форма для администратора и редактора; конфликт старой версии отклоняется.</td></tr>
<tr><td align="left" valign="top">Файлы</td><td align="left" valign="top">Список вложений и версий, защищённое скачивание по принадлежности документу.</td></tr>
<tr><td align="left" valign="top">Печать</td><td align="left" valign="top">Представление списка с учётом фильтров через <code>?print=1</code>.</td></tr>
</tbody></table>

</details>
<details>
<summary><strong>📄 Внутренние документы</strong></summary>

Содержание, исполнитель и статус внутренних документов.

<table width="100%"><thead><tr><th width="330" align="left">Действие</th><th width="670" align="left">Результат</th></tr></thead><tbody>
<tr><td align="left" valign="top">Список и фильтры</td><td align="left" valign="top"><code>/journals/internal_list.php</code> — записи, поиск, страницы списка и применимые поля фильтра.</td></tr>
<tr><td align="left" valign="top">Создание и правка</td><td align="left" valign="top"><code>/journals/internal_form.php</code> — форма для администратора и редактора; конфликт старой версии отклоняется.</td></tr>
<tr><td align="left" valign="top">Файлы</td><td align="left" valign="top">Список вложений и версий, защищённое скачивание по принадлежности документу.</td></tr>
<tr><td align="left" valign="top">Печать</td><td align="left" valign="top">Представление списка с учётом фильтров через <code>?print=1</code>.</td></tr>
</tbody></table>

</details>
<details>
<summary><strong>📄 Исходящие документы</strong></summary>

Адресат, дата регистрации, содержание и вложения исходящего документа.

<table width="100%"><thead><tr><th width="330" align="left">Действие</th><th width="670" align="left">Результат</th></tr></thead><tbody>
<tr><td align="left" valign="top">Список и фильтры</td><td align="left" valign="top"><code>/journals/outgoing_list.php</code> — записи, поиск, страницы списка и применимые поля фильтра.</td></tr>
<tr><td align="left" valign="top">Создание и правка</td><td align="left" valign="top"><code>/journals/outgoing_form.php</code> — форма для администратора и редактора; конфликт старой версии отклоняется.</td></tr>
<tr><td align="left" valign="top">Файлы</td><td align="left" valign="top">Список вложений и версий, защищённое скачивание по принадлежности документу.</td></tr>
<tr><td align="left" valign="top">Печать</td><td align="left" valign="top">Представление списка с учётом фильтров через <code>?print=1</code>.</td></tr>
</tbody></table>

</details>
<details>
<summary><strong>📄 Переписка</strong></summary>

Контрагент и содержание зарегистрированной переписки.

<table width="100%"><thead><tr><th width="330" align="left">Действие</th><th width="670" align="left">Результат</th></tr></thead><tbody>
<tr><td align="left" valign="top">Список и фильтры</td><td align="left" valign="top"><code>/journals/correspondence_list.php</code> — записи, поиск, страницы списка и применимые поля фильтра.</td></tr>
<tr><td align="left" valign="top">Создание и правка</td><td align="left" valign="top"><code>/journals/correspondence_form.php</code> — форма для администратора и редактора; конфликт старой версии отклоняется.</td></tr>
<tr><td align="left" valign="top">Файлы</td><td align="left" valign="top">Список вложений и версий, защищённое скачивание по принадлежности документу.</td></tr>
<tr><td align="left" valign="top">Печать</td><td align="left" valign="top">Представление списка с учётом фильтров через <code>?print=1</code>.</td></tr>
</tbody></table>

</details>
<details>
<summary><strong>📄 Приказы</strong></summary>

Номер, год, дата приказа и тема.

<table width="100%"><thead><tr><th width="330" align="left">Действие</th><th width="670" align="left">Результат</th></tr></thead><tbody>
<tr><td align="left" valign="top">Список и фильтры</td><td align="left" valign="top"><code>/journals/orders_list.php</code> — записи, поиск, страницы списка и применимые поля фильтра.</td></tr>
<tr><td align="left" valign="top">Создание и правка</td><td align="left" valign="top"><code>/journals/orders_form.php</code> — форма для администратора и редактора; конфликт старой версии отклоняется.</td></tr>
<tr><td align="left" valign="top">Файлы</td><td align="left" valign="top">Список вложений и версий, защищённое скачивание по принадлежности документу.</td></tr>
<tr><td align="left" valign="top">Печать</td><td align="left" valign="top">Представление списка с учётом фильтров через <code>?print=1</code>.</td></tr>
</tbody></table>

</details>

Архив объединяет архивные таблицы семи журналов; перенос за выбранный год и обратное восстановление года выполняет администратор. [Матрица ролей](docs/ROLES.md) · [Полная карта страниц](docs/UI_MAP.md).

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="admin"></a>
<a id="administration"></a>
<a id="-администрирование"></a>

## 🔐 Администрирование

Администратор управляет сотрудниками и настройками документооборота организации.

<table width="100%"><thead><tr><th width="330" align="left">Раздел</th><th width="670" align="left">Действия</th></tr></thead><tbody>
<tr><td align="left" valign="top">Пользователи</td><td align="left" valign="top">Создание аккаунтов, назначение ролей, смена пароля администратором, отзыв сессий; защита последнего администратора.</td></tr>
<tr><td align="left" valign="top">Контрагенты</td><td align="left" valign="top">Наименование, ИНН и контакты; поиск, правка и проверка связанных документов перед удалением.</td></tr>
<tr><td align="left" valign="top">Исполнители</td><td align="left" valign="top">ФИО, должность, контакты и активность.</td></tr>
<tr><td align="left" valign="top">Статусы</td><td align="left" valign="top">Название, цвет и признак завершённости, влияющий на расчёт просрочек.</td></tr>
<tr><td align="left" valign="top">Организация</td><td align="left" valign="top">Название программы и компании, журналы, подписи, порядок и видимость меню, размер страницы.</td></tr>
<tr><td align="left" valign="top">Аудит</td><td align="left" valign="top">Просмотр действий и фильтры; история аудита не заменяет восстановление прошлой версии текста документа.</td></tr>
<tr><td align="left" valign="top">Резервные копии</td><td align="left" valign="top">Полный ZIP или отдельные CLI-копии; приватные секреты вне проекта нужно сохранять отдельно.</td></tr>
</tbody></table>

В публичной демонстрации настройки, пользователи, справочники и аудит доступны администратору для просмотра. Раздел резервных копий и любые изменения закрыты. [Безопасность](docs/SECURITY.md) · [Эксплуатация](docs/OPERATIONS.md).

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="components"></a>
<a id="backend"></a>
<a id="-серверная-часть"></a>

## 🔧 Компоненты

Серверные компоненты отвечают за документы, доступ к журналам и операции с вложениями.

<table width="100%"><thead><tr><th width="330" align="left">Компонент</th><th width="670" align="left">Назначение</th></tr></thead><tbody>
<tr><td align="left" valign="top">JSON-обработчики</td><td align="left" valign="top">Личные задачи, быстрое добавление контрагентов и исполнителей, проверка номера.</td></tr>
<tr><td align="left" valign="top">Сохранение документов</td><td align="left" valign="top">Общая валидация, транзакции, защита конкурирующих изменений, работа с вложениями и архивом.</td></tr>
<tr><td align="left" valign="top">Установка и миграция</td><td align="left" valign="top">Веб-мастер или CLI для пустой базы; миграция существующей схемы по отдельной процедуре.</td></tr>
<tr><td align="left" valign="top">Подпись и деморежим</td><td align="left" valign="top">Проверка целостности перед запуском, видимой атрибуции и синтетической базы публичного стенда.</td></tr>
</tbody></table>
<details>
<summary><strong>🔧 Контракты API и служебные команды</strong></summary>

[Все обработчики и методы](docs/API.md) · [Назначение файлов](docs/FILE_CATALOG.md)

Штатных cron/systemd-заданий, очередей SMTP, внешних интеграций и серверных push нет. Внешнее расписание копий настраивает администратор; наличие CLI-команды не означает её автоматический запуск. Часовой пояс задаётся конфигурацией установки.
</details>

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="stack"></a>
<a id="technologies"></a>
<a id="-технологии"></a>

## 🧰 Технологии

PHP и MySQL поддерживают регистрацию документов и контроль сроков. Локальные браузерные ресурсы отображают журналы, задачи и карточки документов.

<p align="center"><picture>
  <source media="(max-width:600px)" srcset="docs/assets/technologies-mobile.svg">
  <img src="docs/assets/technologies.svg" width="1028" alt="Технологии проекта">
</picture></p>

<details>
<summary>Технологии и их применение</summary>

<table width="100%">
<thead><tr><th width="330" align="left">Технология</th><th width="670" align="left">Применение</th></tr></thead>
<tbody>
<tr><td align="left" valign="top">PHP / PDO MySQL</td><td align="left" valign="top">PHP 8.3+; серверные страницы, транзакции, подготовленные запросы.</td></tr>
<tr><td align="left" valign="top">MySQL</td><td align="left" valign="top">8.0, InnoDB, utf8mb4; чистая схема в <code>migrations/schema.sql</code>.</td></tr>
<tr><td align="left" valign="top">PHP-расширения</td><td align="left" valign="top">pdo_mysql, mbstring, zip, fileinfo, openssl, DOM/XML, session, json, filter, hash, ctype; проверяются мастером.</td></tr>
<tr><td align="left" valign="top">HTML / CSS / JavaScript</td><td align="left" valign="top">Локальные формы, стили, SVG и прогрессивное улучшение; без CDN и npm-зависимостей на хостинге.</td></tr>
<tr><td align="left" valign="top">Nginx / Apache / Linux</td><td align="left" valign="top">HTTPS, закрытые служебные пути и приватные файлы; поддерживаемый вариант развёртывания — Linux.</td></tr>
<tr><td align="left" valign="top">Python / Node.js</td><td align="left" valign="top">Инструменты сборки и проверки разработчика; пользователю hosting ZIP не нужны.</td></tr>
<tr><td align="left" valign="top">Git / GitHub Actions</td><td align="left" valign="top">Версии исходников и автоматические проверки документации и целостности.</td></tr>
</tbody></table>

Инструменты сборки используют стандартные библиотеки Python и Node.js. [Источники и лицензии графики](docs/THIRD_PARTY_GRAPHICS.md).

</details>

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="data"></a>
<a id="database"></a>
<a id="-модель-данных"></a>

## 💾 Данные и хранение

SDOCRM хранит реквизиты документов и связи в MySQL, а загруженные файлы — в приватном хранилище организации.

<p align="center"><a href="docs/assets/data-overview.svg"><picture><source media="(max-width:600px)" srcset="docs/assets/mobile/data-overview.svg"><img src="docs/assets/data-overview.svg" width="1000" alt="Обзор активных, служебных и архивных таблиц"></picture></a></p>
Чистая схема содержит <strong>25 таблиц: 11 служебных, 7 активных и 7 архивных</strong>. Вложения связаны с документом парой <code>journal + record_id</code>; эта полиморфная связь не является внешним ключом MySQL. Архивные таблицы сохраняют контекст и ID документа; их связи нельзя выдавать за физические FK.

[Все таблицы, столбцы и ключи](docs/DATA_MODEL.md) · [Чистая SQL-схема](migrations/schema.sql). Обзорная картинка показывает группы данных, полный каталог доступен по ссылке.

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="history"></a>
<a id="-история-изменений"></a>

## 🕘 История изменений

Изменения сгруппированы по выпускам. Для каждого указаны затронутые функции.

<details>
<summary><strong>📦 0.2.0 · 08.11.2026</strong></summary>

Добавлены браузерный мастер чистой и учебной установки, публичные кабинеты только для просмотра, отдельная синтетическая база, обязательная атрибуция и подписанная поставка. Подготовлены самостоятельные hosting/source ZIP.

[Опубликованный релиз](https://github.com/pynikov/sdocrm-prod/releases/tag/v0.2.0) · [Состав версии](docs/RELEASE-0.2.0.md).
</details>
<details>
<summary><strong>📦 0.1.0-preview.3 · 08.11.2026</strong></summary>

Исходная предварительная поставка в первом коммите репозитория: семь журналов, настройки независимой компании, личные задачи, вложения, печать, архив и резервные копии. Отдельного опубликованного GitHub Release для этой поставки нет.

[Первый коммит](https://github.com/pynikov/sdocrm-prod/commit/2e52f057645199dcc03f30e6c8820b071c8a3a27).
</details>

[Журнал продукта](CHANGELOG.md) · [Техническая история коммитов](https://github.com/pynikov/sdocrm-prod/commits/main). Редакция документации не меняет версию программы и опубликованные архивы.



[Публичный вход и индексация](docs/PUBLIC_ENTRY.md)

<!-- wdsr-attribution:start -->

<hr>

<p align="center">
  <strong><a href="https://wdsr.ru/">Создание сайтов WDSR.RU</a></strong><br>
  © 2026 Общество с ограниченной ответственностью «Веб Девелопмент Систем Рус»<br>
  <strong>ИНН</strong> 5043091883 &nbsp;·&nbsp; <strong>КПП</strong> 504301001 &nbsp;·&nbsp; <strong>ОГРН</strong> 1255000092995
</p>

<p align="center">
  Разработчик<br>
  <strong>Пыников Дмитрий Дмитриевич</strong> &nbsp;·&nbsp; <a href="https://t.me/pynikovdd">@pynikovdd</a>
</p>

<p align="center">
  <a href="https://vk.com/pynikovdd"><img src="docs/assets/wdsr/vk.svg" width="112" height="32" alt="ВКонтакте — @pynikovdd"></a>
  <a href="https://dzen.ru/pynikovdd"><img src="docs/assets/wdsr/dzen.svg" width="112" height="32" alt="Дзен — @pynikovdd"></a>
  <a href="https://t.me/pynikovdd"><img src="docs/assets/wdsr/telegram.svg" width="112" height="32" alt="Telegram — @pynikovdd"></a>
  <a href="https://max.ru/pynikovdd"><img src="docs/assets/wdsr/max.svg" width="112" height="32" alt="MAX — @pynikovdd"></a>
  <a href="https://x.com/pynikovdd"><img src="docs/assets/wdsr/x.svg" width="112" height="32" alt="X — @pynikovdd"></a>
  <a href="https://www.youtube.com/@pynikovdd"><img src="docs/assets/wdsr/youtube.svg" width="112" height="32" alt="YouTube — @pynikovdd"></a>
  <a href="https://rutube.ru/u/pynikovdd/"><img src="docs/assets/wdsr/rutube.svg" width="112" height="32" alt="RUTUBE — @pynikovdd"></a>
</p>

<p align="center"><a href="NOTICE">Сведения о правообладателе</a></p>

<!-- wdsr-attribution:end -->

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="docs"></a>

## 📚 Документация

Начните с руководства пользователя для повседневных задач. Остальные инструкции собраны в оглавлении.

[Руководство пользователя](docs/USER_GUIDE.md) · [Оглавление руководств](docs/INDEX.md)

<p align="right"><a href="#sections">↑ К разделам</a></p>
