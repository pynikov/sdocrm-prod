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

<p align="center"><a href="docs/assets/workflow.svg"><picture><source media="(max-width:600px)" srcset="docs/assets/mobile/workflow.svg"><img src="docs/assets/workflow.svg" width="1000" alt="Последовательность работы с документом"></picture></a></p><table width="100%"><thead><tr><th width="330" align="left">Напра&shy;вление</th><th width="670" align="left">Что делает поль&shy;зова&shy;тель</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%">Реги&shy;страция</td><td align="left" valign="top" width="67%">Выби&shy;рает журнал, номер и год, запо&shy;лняет даты, соде&shy;ржание и све&shy;дения отпра&shy;вителя. Номер про&shy;веря&shy;ется также по архиву.</td></tr>
<tr><td align="left" valign="top" width="33%">Работа с доку&shy;ментом</td><td align="left" valign="top" width="67%">Ука&shy;зывает испо&shy;лнителя, срок, статус и отметку испо&shy;лнения в журна&shy;лах, где пре&shy;дусмо&shy;трены эти поля.</td></tr>
<tr><td align="left" valign="top" width="33%">Вло&shy;жения</td><td align="left" valign="top" width="67%">При&shy;кла&shy;дывает разре&shy;шённые файлы и ска&shy;чивает досту&shy;пные версии; оди&shy;наковое имя не заме&shy;няет прежнюю версию.</td></tr>
<tr><td align="left" valign="top" width="33%">Конт&shy;роль</td><td align="left" valign="top" width="67%">Видит распре&shy;деление доку&shy;ментов, про&shy;сро&shy;ченные вхо&shy;дящие, бли&shy;жайшие сроки и личные задачи.</td></tr>
<tr><td align="left" valign="top" width="33%">Порядок</td><td align="left" valign="top" width="67%">Ищет и филь&shy;трует записи, печа&shy;тает списки, про&shy;сма&shy;тривает архив и историю дей&shy;ствий.</td></tr>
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

<table width="100%"><thead><tr><th width="330" align="left">Кабинет</th><th width="670" align="left">Доступ</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%">Адми&shy;нистра&shy;тор</td><td align="left" valign="top" width="67%">Логин <code>demo.admin</code>. Журналы, формы, спра&shy;вочники и наст&shy;ройки.</td></tr>
<tr><td align="left" valign="top" width="33%">Реда&shy;ктор</td><td align="left" valign="top" width="67%">Логин <code>demo.editor</code>. Рабочие журналы и формы, без упра&shy;вления систе&shy;мой.</td></tr>
<tr><td align="left" valign="top" width="33%">Наблю&shy;датель</td><td align="left" valign="top" width="67%">Логин <code>demo.observer</code>. Журналы, фильтры, архив, печать и свои задачи.</td></tr>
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
<tr><td align="left" valign="top" width="33%"><code>admin / journals / api</code></td><td align="left" valign="top" width="67%">Адми&shy;нистра&shy;тивные стра&shy;ницы, семь журна&shy;лов и брау&shy;зерные обра&shy;ботчики.</td></tr>
<tr><td align="left" valign="top" width="33%"><code>includes / config</code></td><td align="left" valign="top" width="67%">Общая логика и примеры подклю&shy;чения. Реа&shy;льный конфиг исклю&shy;чён из Git.</td></tr>
<tr><td align="left" valign="top" width="33%"><code>css / js</code></td><td align="left" valign="top" width="67%">Лока&shy;льные стили и скрипты инте&shy;рфейса.</td></tr>
<tr><td align="left" valign="top" width="33%"><code>bin / migrations / resources</code></td><td align="left" valign="top" width="67%">CLI, чистая схема, мигра&shy;ция и публи&shy;чные данные подписи.</td></tr>
<tr><td align="left" valign="top" width="33%"><code>docs / screenshots</code></td><td align="left" valign="top" width="67%">Доку&shy;мента&shy;ция, схемы, исто&shy;чники графики и ори&shy;гиналы экранов.</td></tr>
<tr><td align="left" valign="top" width="33%"><code>tests / .github</code></td><td align="left" valign="top" width="67%">Про&shy;верки и авто&shy;мати&shy;зация разра&shy;ботки.</td></tr>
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

<table width="100%"><thead><tr><th width="330" align="left">Стра&shy;ница</th><th width="670" align="left">Назначение</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>/login.php</code></td><td align="left" valign="top" width="67%">Вход; в публи&shy;чной демо&shy;нстра&shy;ции — выбор учебной роли.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="install.php" title="/install.php">install</a></td><td align="left" valign="top" width="67%">Мастер новой уста&shy;новки; повто&shy;рный запуск заве&shy;ршённой уста&shy;новки забло&shy;кирован.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="INSTALL.html" title="/INSTALL.html">INSTALL</a></td><td align="left" valign="top" width="67%">Авто&shy;номная инстру&shy;кция, досту&shy;пная до наст&shy;ройки подклю&shy;чения.</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="download-release.php" title="/download-release.php">downl…se</a></td><td align="left" valign="top" width="67%">Выдача про&shy;вере&shy;нного ZIP только на публи&shy;чном демо&shy;нстра&shy;ционном развё&shy;рты&shy;вании.</td></tr>
</tbody></table>

Корневой адрес ведёт в приложение с проверкой входа, а на новой установке — к мастеру. Публичная корневая страница доступна поисковым системам; рабочие кабинеты и обработчики закрыты от индексации. Это демонстрация кабинетов, без маркетингового сайта, пользовательской регистрации и почтовой формы.

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="accounts"></a>
<a id="workspaces"></a>
<a id="-кабинеты-и-журналы"></a>

## 👥 Кабинеты пользователей

Роль сотрудника определяет, сможет ли он просматривать документы, редактировать записи или управлять установкой.

<table width="100%"><thead><tr><th width="330" align="left">Роль</th><th width="670" align="left">В собс&shy;твенной рабочей уста&shy;новке</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%">Адми&shy;нистра&shy;тор</td><td align="left" valign="top" width="67%">Доку&shy;менты, годовой перенос в архив, поль&shy;зова&shy;тели и испо&shy;лнители, спра&shy;вочники, наст&shy;ройки, аудит и копии.</td></tr>
<tr><td align="left" valign="top" width="33%">Реда&shy;ктор</td><td align="left" valign="top" width="67%">Созда&shy;ние, изме&shy;нение и уда&shy;ление доку&shy;ментов; чтение журна&shy;лов и архива, быстрые спра&shy;вочники.</td></tr>
<tr><td align="left" valign="top" width="33%">Наблю&shy;датель</td><td align="left" valign="top" width="67%">Чтение журна&shy;лов и архива, печать и ска&shy;чивание. Реда&shy;кто&shy;рские формы недо&shy;ступны.</td></tr>
</tbody></table>

Все роли ведут собственные личные задачи; календарь наблюдателя не делает его редактором документов. Видимость пункта меню не заменяет права. Одна установка — одна организация с общими журналами, без изоляции подразделений по строкам.

<details>
<summary><strong>📄 Обращения</strong></summary>

Заявитель, содержание, резолюция, исполнение и статус.

<table width="100%"><thead><tr><th width="330" align="left">Дей&shy;ствие</th><th width="670" align="left">Резу&shy;льтат</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%">Список и фильтры</td><td align="left" valign="top" width="67%"><a href="journals/appeals_list.php" title="/journals/appeals_list.php">appea…st</a> — записи, поиск, стра&shy;ницы списка и при&shy;менимые поля фильтра.</td></tr>
<tr><td align="left" valign="top" width="33%">Созда&shy;ние и правка</td><td align="left" valign="top" width="67%"><a href="journals/appeals_form.php" title="/journals/appeals_form.php">appea…rm</a> — форма для адми&shy;нистра&shy;тора и реда&shy;ктора; конф&shy;ликт старой версии откло&shy;няется.</td></tr>
<tr><td align="left" valign="top" width="33%">Файлы</td><td align="left" valign="top" width="67%">Список вло&shy;жений и версий, защи&shy;щённое ска&shy;чивание по при&shy;надле&shy;жности доку&shy;менту.</td></tr>
<tr><td align="left" valign="top" width="33%">Печать</td><td align="left" valign="top" width="67%">Пре&shy;дста&shy;вление списка с учётом филь&shy;тров через <code>?print=1</code>.</td></tr>
</tbody></table>

</details>
<details>
<summary><strong>📄 Входящие документы</strong></summary>

Отправитель, внешний номер и дата, исполнитель, срок и статус.

<table width="100%"><thead><tr><th width="330" align="left">Дей&shy;ствие</th><th width="670" align="left">Резу&shy;льтат</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%">Список и фильтры</td><td align="left" valign="top" width="67%"><a href="journals/incoming_list.php" title="/journals/incoming_list.php">incom…st</a> — записи, поиск, стра&shy;ницы списка и при&shy;менимые поля фильтра.</td></tr>
<tr><td align="left" valign="top" width="33%">Созда&shy;ние и правка</td><td align="left" valign="top" width="67%"><a href="journals/incoming_form.php" title="/journals/incoming_form.php">incom…rm</a> — форма для адми&shy;нистра&shy;тора и реда&shy;ктора; конф&shy;ликт старой версии откло&shy;няется.</td></tr>
<tr><td align="left" valign="top" width="33%">Файлы</td><td align="left" valign="top" width="67%">Список вло&shy;жений и версий, защи&shy;щённое ска&shy;чивание по при&shy;надле&shy;жности доку&shy;менту.</td></tr>
<tr><td align="left" valign="top" width="33%">Печать</td><td align="left" valign="top" width="67%">Пре&shy;дста&shy;вление списка с учётом филь&shy;тров через <code>?print=1</code>.</td></tr>
</tbody></table>

</details>
<details>
<summary><strong>📄 Дополнительные входящие</strong></summary>

Отдельная нумерация и регистрация дополнительных входящих; те же группы контроля исполнения.

<table width="100%"><thead><tr><th width="330" align="left">Дей&shy;ствие</th><th width="670" align="left">Резу&shy;льтат</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%">Список и фильтры</td><td align="left" valign="top" width="67%"><a href="journals/incoming_dtszn_list.php" title="/journals/incoming_dtszn_list.php">incom…st</a> — записи, поиск, стра&shy;ницы списка и при&shy;менимые поля фильтра.</td></tr>
<tr><td align="left" valign="top" width="33%">Созда&shy;ние и правка</td><td align="left" valign="top" width="67%"><a href="journals/incoming_dtszn_form.php" title="/journals/incoming_dtszn_form.php">incom…rm</a> — форма для адми&shy;нистра&shy;тора и реда&shy;ктора; конф&shy;ликт старой версии откло&shy;няется.</td></tr>
<tr><td align="left" valign="top" width="33%">Файлы</td><td align="left" valign="top" width="67%">Список вло&shy;жений и версий, защи&shy;щённое ска&shy;чивание по при&shy;надле&shy;жности доку&shy;менту.</td></tr>
<tr><td align="left" valign="top" width="33%">Печать</td><td align="left" valign="top" width="67%">Пре&shy;дста&shy;вление списка с учётом филь&shy;тров через <code>?print=1</code>.</td></tr>
</tbody></table>

</details>
<details>
<summary><strong>📄 Внутренние документы</strong></summary>

Содержание, исполнитель и статус внутренних документов.

<table width="100%"><thead><tr><th width="330" align="left">Дей&shy;ствие</th><th width="670" align="left">Резу&shy;льтат</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%">Список и фильтры</td><td align="left" valign="top" width="67%"><a href="journals/internal_list.php" title="/journals/internal_list.php">inter…st</a> — записи, поиск, стра&shy;ницы списка и при&shy;менимые поля фильтра.</td></tr>
<tr><td align="left" valign="top" width="33%">Созда&shy;ние и правка</td><td align="left" valign="top" width="67%"><a href="journals/internal_form.php" title="/journals/internal_form.php">inter…rm</a> — форма для адми&shy;нистра&shy;тора и реда&shy;ктора; конф&shy;ликт старой версии откло&shy;няется.</td></tr>
<tr><td align="left" valign="top" width="33%">Файлы</td><td align="left" valign="top" width="67%">Список вло&shy;жений и версий, защи&shy;щённое ска&shy;чивание по при&shy;надле&shy;жности доку&shy;менту.</td></tr>
<tr><td align="left" valign="top" width="33%">Печать</td><td align="left" valign="top" width="67%">Пре&shy;дста&shy;вление списка с учётом филь&shy;тров через <code>?print=1</code>.</td></tr>
</tbody></table>

</details>
<details>
<summary><strong>📄 Исходящие документы</strong></summary>

Адресат, дата регистрации, содержание и вложения исходящего документа.

<table width="100%"><thead><tr><th width="330" align="left">Дей&shy;ствие</th><th width="670" align="left">Резу&shy;льтат</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%">Список и фильтры</td><td align="left" valign="top" width="67%"><a href="journals/outgoing_list.php" title="/journals/outgoing_list.php">outgo…st</a> — записи, поиск, стра&shy;ницы списка и при&shy;менимые поля фильтра.</td></tr>
<tr><td align="left" valign="top" width="33%">Созда&shy;ние и правка</td><td align="left" valign="top" width="67%"><a href="journals/outgoing_form.php" title="/journals/outgoing_form.php">outgo…rm</a> — форма для адми&shy;нистра&shy;тора и реда&shy;ктора; конф&shy;ликт старой версии откло&shy;няется.</td></tr>
<tr><td align="left" valign="top" width="33%">Файлы</td><td align="left" valign="top" width="67%">Список вло&shy;жений и версий, защи&shy;щённое ска&shy;чивание по при&shy;надле&shy;жности доку&shy;менту.</td></tr>
<tr><td align="left" valign="top" width="33%">Печать</td><td align="left" valign="top" width="67%">Пре&shy;дста&shy;вление списка с учётом филь&shy;тров через <code>?print=1</code>.</td></tr>
</tbody></table>

</details>
<details>
<summary><strong>📄 Переписка</strong></summary>

Контрагент и содержание зарегистрированной переписки.

<table width="100%"><thead><tr><th width="330" align="left">Дей&shy;ствие</th><th width="670" align="left">Резу&shy;льтат</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%">Список и фильтры</td><td align="left" valign="top" width="67%"><a href="journals/correspondence_list.php" title="/journals/correspondence_list.php">corre…st</a> — записи, поиск, стра&shy;ницы списка и при&shy;менимые поля фильтра.</td></tr>
<tr><td align="left" valign="top" width="33%">Созда&shy;ние и правка</td><td align="left" valign="top" width="67%"><a href="journals/correspondence_form.php" title="/journals/correspondence_form.php">corre…rm</a> — форма для адми&shy;нистра&shy;тора и реда&shy;ктора; конф&shy;ликт старой версии откло&shy;няется.</td></tr>
<tr><td align="left" valign="top" width="33%">Файлы</td><td align="left" valign="top" width="67%">Список вло&shy;жений и версий, защи&shy;щённое ска&shy;чивание по при&shy;надле&shy;жности доку&shy;менту.</td></tr>
<tr><td align="left" valign="top" width="33%">Печать</td><td align="left" valign="top" width="67%">Пре&shy;дста&shy;вление списка с учётом филь&shy;тров через <code>?print=1</code>.</td></tr>
</tbody></table>

</details>
<details>
<summary><strong>📄 Приказы</strong></summary>

Номер, год, дата приказа и тема.

<table width="100%"><thead><tr><th width="330" align="left">Дей&shy;ствие</th><th width="670" align="left">Резу&shy;льтат</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%">Список и фильтры</td><td align="left" valign="top" width="67%"><a href="journals/orders_list.php" title="/journals/orders_list.php">order…st</a> — записи, поиск, стра&shy;ницы списка и при&shy;менимые поля фильтра.</td></tr>
<tr><td align="left" valign="top" width="33%">Созда&shy;ние и правка</td><td align="left" valign="top" width="67%"><a href="journals/orders_form.php" title="/journals/orders_form.php">order…rm</a> — форма для адми&shy;нистра&shy;тора и реда&shy;ктора; конф&shy;ликт старой версии откло&shy;няется.</td></tr>
<tr><td align="left" valign="top" width="33%">Файлы</td><td align="left" valign="top" width="67%">Список вло&shy;жений и версий, защи&shy;щённое ска&shy;чивание по при&shy;надле&shy;жности доку&shy;менту.</td></tr>
<tr><td align="left" valign="top" width="33%">Печать</td><td align="left" valign="top" width="67%">Пре&shy;дста&shy;вление списка с учётом филь&shy;тров через <code>?print=1</code>.</td></tr>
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

<table width="100%"><thead><tr><th width="330" align="left">Раздел</th><th width="670" align="left">Дей&shy;ствия</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%">Поль&shy;зова&shy;тели</td><td align="left" valign="top" width="67%">Созда&shy;ние акка&shy;унтов, назна&shy;чение ролей, смена пароля адми&shy;нистра&shy;тором, отзыв сессий; защита после&shy;днего адми&shy;нистра&shy;тора.</td></tr>
<tr><td align="left" valign="top" width="33%">Контра&shy;генты</td><td align="left" valign="top" width="67%">Наи&shy;мено&shy;вание, ИНН и конта&shy;кты; поиск, правка и про&shy;верка свя&shy;занных доку&shy;ментов перед уда&shy;лением.</td></tr>
<tr><td align="left" valign="top" width="33%">Испо&shy;лнители</td><td align="left" valign="top" width="67%">ФИО, долж&shy;ность, конта&shy;кты и акти&shy;вность.</td></tr>
<tr><td align="left" valign="top" width="33%">Статусы</td><td align="left" valign="top" width="67%">Назва&shy;ние, цвет и признак заве&shy;ршё&shy;нности, влия&shy;ющий на расчёт про&shy;срочек.</td></tr>
<tr><td align="left" valign="top" width="33%">Орга&shy;низация</td><td align="left" valign="top" width="67%">Назва&shy;ние про&shy;граммы и компа&shy;нии, журналы, подписи, порядок и види&shy;мость меню, размер стра&shy;ницы.</td></tr>
<tr><td align="left" valign="top" width="33%">Аудит</td><td align="left" valign="top" width="67%">Про&shy;смотр дей&shy;ствий и фильтры; история аудита не заме&shy;няет восста&shy;новле&shy;ние прошлой версии текста доку&shy;мента.</td></tr>
<tr><td align="left" valign="top" width="33%">Резе&shy;рвные копии</td><td align="left" valign="top" width="67%">Полный ZIP или отде&shy;льные CLI-копии; при&shy;ватные секреты вне проекта нужно сохра&shy;нять отде&shy;льно.</td></tr>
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
<tr><td align="left" valign="top" width="33%">JSON-обра&shy;ботчики</td><td align="left" valign="top" width="67%">Личные задачи, быстрое доба&shy;вление контра&shy;гентов и испо&shy;лни&shy;телей, про&shy;верка номера.</td></tr>
<tr><td align="left" valign="top" width="33%">Сохра&shy;нение доку&shy;ментов</td><td align="left" valign="top" width="67%">Общая вали&shy;дация, тра&shy;нзакции, защита конку&shy;риру&shy;ющих изме&shy;нений, работа с вло&shy;жениями и архивом.</td></tr>
<tr><td align="left" valign="top" width="33%">Уста&shy;новка и мигра&shy;ция</td><td align="left" valign="top" width="67%">Веб-мастер или CLI для пустой базы; мигра&shy;ция суще&shy;ству&shy;ющей схемы по отде&shy;льной про&shy;цедуре.</td></tr>
<tr><td align="left" valign="top" width="33%">Подпись и демо&shy;режим</td><td align="left" valign="top" width="67%">Про&shy;верка цело&shy;стности перед запу&shy;ском, видимой атри&shy;буции и синте&shy;тиче&shy;ской базы публи&shy;чного стенда.</td></tr>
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
<summary>Технология / Применение</summary>

<table width="100%">
<thead><tr><th width="330" align="left">Технология</th><th width="670" align="left">Применение</th></tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%">PHP / PDO MySQL</td><td align="left" valign="top" width="67%">PHP 8.3+; серве&shy;рные стра&shy;ницы, тра&shy;нзакции, подго&shy;товле&shy;нные запросы.</td></tr>
<tr><td align="left" valign="top" width="33%">MySQL</td><td align="left" valign="top" width="67%">8.0, InnoDB, utf8mb4; чистая схема в <a href="migrations/schema.sql" title="migrations/schema.sql">schema</a>.</td></tr>
<tr><td align="left" valign="top" width="33%">Модули PHP</td><td align="left" valign="top" width="67%">pdo_mysql, mbstring, zip, fileinfo, openssl, DOM/XML, session, json, filter, hash, ctype; про&shy;веря&shy;ются масте&shy;ром.</td></tr>
<tr><td align="left" valign="top" width="33%">HTML / CSS / JavaScript</td><td align="left" valign="top" width="67%">Лока&shy;льные формы, стили, SVG и про&shy;гре&shy;ссивное улу&shy;чшение; без CDN и npm-зави&shy;симо&shy;стей на хости&shy;нге.</td></tr>
<tr><td align="left" valign="top" width="33%">Nginx / Apache / Linux</td><td align="left" valign="top" width="67%">HTTPS, закры&shy;тые слу&shy;жебные пути и при&shy;ватные файлы; подде&shy;ржи&shy;ваемый вариант развё&shy;рты&shy;вания — Linux.</td></tr>
<tr><td align="left" valign="top" width="33%">Python / Node.js</td><td align="left" valign="top" width="67%">Инстру&shy;менты сборки и про&shy;верки разра&shy;ботчика; поль&shy;зова&shy;телю hosting ZIP не нужны.</td></tr>
<tr><td align="left" valign="top" width="33%">Git / GitHub Actions</td><td align="left" valign="top" width="67%">Версии исхо&shy;дников и авто&shy;мати&shy;ческие про&shy;верки доку&shy;мента&shy;ции и цело&shy;стности.</td></tr>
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
