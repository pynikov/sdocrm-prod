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

<p align="center"><a href="docs/assets/workflow.svg"><picture><source media="(max-width:600px)" srcset="docs/assets/mobile/workflow.svg"><img src="docs/assets/workflow.svg" width="1000" alt="Последовательность работы с документом"></picture></a></p><table width="100%"><thead><tr><th width="330" align="left">Напра<wbr>вление</th><th width="670" align="left">Что делает поль<wbr>зова<wbr>тель</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%">Реги<wbr>страция</td><td align="left" valign="top" width="67%">Выби<wbr>рает журнал,<wbr> номер и год,<wbr> запо<wbr>лняет даты,<wbr> соде<wbr>ржание и све<wbr>дения отпра<wbr>вителя. Номер про<wbr>веря<wbr>ется также по архиву.</td></tr>
<tr><td align="left" valign="top" width="33%">Работа с доку<wbr>ментом</td><td align="left" valign="top" width="67%">Ука<wbr>зывает испо<wbr>лнителя,<wbr> срок,<wbr> статус и отметку испо<wbr>лнения в журна<wbr>лах,<wbr> где пре<wbr>дусмо<wbr>трены эти поля.</td></tr>
<tr><td align="left" valign="top" width="33%">Вло<wbr>жения</td><td align="left" valign="top" width="67%">При<wbr>кла<wbr>дывает разре<wbr>шённые файлы и ска<wbr>чивает досту<wbr>пные версии; оди<wbr>наковое имя не заме<wbr>няет прежнюю версию.</td></tr>
<tr><td align="left" valign="top" width="33%">Конт<wbr>роль</td><td align="left" valign="top" width="67%">Видит распре<wbr>деление доку<wbr>ментов,<wbr> про<wbr>сро<wbr>ченные вхо<wbr>дящие,<wbr> бли<wbr>жайшие сроки и личные задачи.</td></tr>
<tr><td align="left" valign="top" width="33%">Порядок</td><td align="left" valign="top" width="67%">Ищет и филь<wbr>трует записи,<wbr> печа<wbr>тает списки,<wbr> про<wbr>сма<wbr>тривает архив и историю дей<wbr>ствий.</td></tr>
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

<table width="100%"><thead><tr><th width="250" align="left">Кабинет</th><th width="250" align="left">Про<wbr>смотр</th><th width="500" align="left">Логин</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%">Адми<wbr>нистра<wbr>тор</td><td align="left" valign="top" width="25%">Журналы,<wbr> формы,<wbr> спра<wbr>вочники и наст<wbr>ройки.</td><td align="left" valign="top" width="50%"><code>demo.<wbr>admin</code></td></tr>
<tr><td align="left" valign="top" width="25%">Реда<wbr>ктор</td><td align="left" valign="top" width="25%">Рабочие журналы и формы,<wbr> без упра<wbr>вления систе<wbr>мой.</td><td align="left" valign="top" width="50%"><code>demo.<wbr>editor</code></td></tr>
<tr><td align="left" valign="top" width="25%">Наблю<wbr>датель</td><td align="left" valign="top" width="25%">Журналы,<wbr> фильтры,<wbr> архив,<wbr> печать и свои задачи.</td><td align="left" valign="top" width="50%"><code>demo.<wbr>obser<wbr>ver</code></td></tr>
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
<tr><td align="left" valign="top" width="33%"><code>admin / journ<wbr>als / api</code></td><td align="left" valign="top" width="67%">Адми<wbr>нистра<wbr>тивные стра<wbr>ницы,<wbr> семь журна<wbr>лов и брау<wbr>зерные обра<wbr>ботчики.</td></tr>
<tr><td align="left" valign="top" width="33%"><code>inclu<wbr>des / config</code></td><td align="left" valign="top" width="67%">Общая логика и примеры подклю<wbr>чения. Реа<wbr>льный конфиг исклю<wbr>чён из Git.</td></tr>
<tr><td align="left" valign="top" width="33%"><code>css / js</code></td><td align="left" valign="top" width="67%">Лока<wbr>льные стили и скрипты инте<wbr>рфейса.</td></tr>
<tr><td align="left" valign="top" width="33%"><code>bin / migra<wbr>tions / resou<wbr>rces</code></td><td align="left" valign="top" width="67%">CLI,<wbr> чистая схема,<wbr> мигра<wbr>ция и публи<wbr>чные данные подписи.</td></tr>
<tr><td align="left" valign="top" width="33%"><code>docs / scree<wbr>nshot<wbr>s</code></td><td align="left" valign="top" width="67%">Доку<wbr>мента<wbr>ция,<wbr> схемы,<wbr> исто<wbr>чники графики и ори<wbr>гиналы экранов.</td></tr>
<tr><td align="left" valign="top" width="33%"><code>tests / .github</code></td><td align="left" valign="top" width="67%">Про<wbr>верки и авто<wbr>мати<wbr>зация разра<wbr>ботки.</td></tr>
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

<table width="100%"><thead><tr><th width="330" align="left">Стра<wbr>ница</th><th width="670" align="left">Назначение</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>/login.<wbr>php</code></td><td align="left" valign="top" width="67%">Вход; в публи<wbr>чной демо<wbr>нстра<wbr>ции — выбор учебной роли.</td></tr>
<tr><td align="left" valign="top" width="33%"><code>/insta<wbr>ll.<wbr>php</code></td><td align="left" valign="top" width="67%">Мастер новой уста<wbr>новки; повто<wbr>рный запуск заве<wbr>ршённой уста<wbr>новки забло<wbr>кирован.</td></tr>
<tr><td align="left" valign="top" width="33%"><code>/INSTA<wbr>LL.<wbr>html</code></td><td align="left" valign="top" width="67%">Авто<wbr>номная инстру<wbr>кция,<wbr> досту<wbr>пная до наст<wbr>ройки подклю<wbr>чения.</td></tr>
<tr><td align="left" valign="top" width="33%"><code>/downl<wbr>oad-<wbr>relea<wbr>se.<wbr>php</code></td><td align="left" valign="top" width="67%">Выдача про<wbr>вере<wbr>нного ZIP только на публи<wbr>чном демо<wbr>нстра<wbr>ционном развё<wbr>рты<wbr>вании.</td></tr>
</tbody></table>

Корневой адрес ведёт в приложение с проверкой входа, а на новой установке — к мастеру. Публичная корневая страница доступна поисковым системам; рабочие кабинеты и обработчики закрыты от индексации. Это демонстрация кабинетов, без маркетингового сайта, пользовательской регистрации и почтовой формы.

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="accounts"></a>
<a id="workspaces"></a>
<a id="-кабинеты-и-журналы"></a>

## 👥 Кабинеты пользователей

Роль сотрудника определяет, сможет ли он просматривать документы, редактировать записи или управлять установкой.

<table width="100%"><thead><tr><th width="330" align="left">Роль</th><th width="670" align="left">В собс<wbr>твенной рабочей уста<wbr>новке</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%">Адми<wbr>нистра<wbr>тор</td><td align="left" valign="top" width="67%">Доку<wbr>менты,<wbr> годовой перенос в архив,<wbr> поль<wbr>зова<wbr>тели и испо<wbr>лнители,<wbr> спра<wbr>вочники,<wbr> наст<wbr>ройки,<wbr> аудит и копии.</td></tr>
<tr><td align="left" valign="top" width="33%">Реда<wbr>ктор</td><td align="left" valign="top" width="67%">Созда<wbr>ние,<wbr> изме<wbr>нение и уда<wbr>ление доку<wbr>ментов; чтение журна<wbr>лов и архива,<wbr> быстрые спра<wbr>вочники.</td></tr>
<tr><td align="left" valign="top" width="33%">Наблю<wbr>датель</td><td align="left" valign="top" width="67%">Чтение журна<wbr>лов и архива,<wbr> печать и ска<wbr>чивание. Реда<wbr>кто<wbr>рские формы недо<wbr>ступны.</td></tr>
</tbody></table>

Все роли ведут собственные личные задачи; календарь наблюдателя не делает его редактором документов. Видимость пункта меню не заменяет права. Одна установка — одна организация с общими журналами, без изоляции подразделений по строкам.

<details>
<summary><strong>📄 Обращения</strong></summary>

Заявитель, содержание, резолюция, исполнение и статус.

<table width="100%"><thead><tr><th width="330" align="left">Дей<wbr>ствие</th><th width="670" align="left">Резу<wbr>льтат</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%">Список и фильтры</td><td align="left" valign="top" width="67%"><code>/journ<wbr>als/<wbr>appea<wbr>ls_<wbr>list.<wbr>php</code> — записи,<wbr> поиск,<wbr> стра<wbr>ницы списка и при<wbr>менимые поля фильтра.</td></tr>
<tr><td align="left" valign="top" width="33%">Созда<wbr>ние и правка</td><td align="left" valign="top" width="67%"><code>/journ<wbr>als/<wbr>appea<wbr>ls_<wbr>form.<wbr>php</code> — форма для адми<wbr>нистра<wbr>тора и реда<wbr>ктора; конф<wbr>ликт старой версии откло<wbr>няется.</td></tr>
<tr><td align="left" valign="top" width="33%">Файлы</td><td align="left" valign="top" width="67%">Список вло<wbr>жений и версий,<wbr> защи<wbr>щённое ска<wbr>чивание по при<wbr>надле<wbr>жности доку<wbr>менту.</td></tr>
<tr><td align="left" valign="top" width="33%">Печать</td><td align="left" valign="top" width="67%">Пре<wbr>дста<wbr>вление списка с учётом филь<wbr>тров через <code>?print=<wbr>1</code>.</td></tr>
</tbody></table>

</details>
<details>
<summary><strong>📄 Входящие документы</strong></summary>

Отправитель, внешний номер и дата, исполнитель, срок и статус.

<table width="100%"><thead><tr><th width="330" align="left">Дей<wbr>ствие</th><th width="670" align="left">Резу<wbr>льтат</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%">Список и фильтры</td><td align="left" valign="top" width="67%"><code>/journ<wbr>als/<wbr>incom<wbr>ing_<wbr>list.<wbr>php</code> — записи,<wbr> поиск,<wbr> стра<wbr>ницы списка и при<wbr>менимые поля фильтра.</td></tr>
<tr><td align="left" valign="top" width="33%">Созда<wbr>ние и правка</td><td align="left" valign="top" width="67%"><code>/journ<wbr>als/<wbr>incom<wbr>ing_<wbr>form.<wbr>php</code> — форма для адми<wbr>нистра<wbr>тора и реда<wbr>ктора; конф<wbr>ликт старой версии откло<wbr>няется.</td></tr>
<tr><td align="left" valign="top" width="33%">Файлы</td><td align="left" valign="top" width="67%">Список вло<wbr>жений и версий,<wbr> защи<wbr>щённое ска<wbr>чивание по при<wbr>надле<wbr>жности доку<wbr>менту.</td></tr>
<tr><td align="left" valign="top" width="33%">Печать</td><td align="left" valign="top" width="67%">Пре<wbr>дста<wbr>вление списка с учётом филь<wbr>тров через <code>?print=<wbr>1</code>.</td></tr>
</tbody></table>

</details>
<details>
<summary><strong>📄 Дополнительные входящие</strong></summary>

Отдельная нумерация и регистрация дополнительных входящих; те же группы контроля исполнения.

<table width="100%"><thead><tr><th width="330" align="left">Дей<wbr>ствие</th><th width="670" align="left">Резу<wbr>льтат</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%">Список и фильтры</td><td align="left" valign="top" width="67%"><code>/journ<wbr>als/<wbr>incom<wbr>ing_<wbr>dtszn_<wbr>list.<wbr>php</code> — записи,<wbr> поиск,<wbr> стра<wbr>ницы списка и при<wbr>менимые поля фильтра.</td></tr>
<tr><td align="left" valign="top" width="33%">Созда<wbr>ние и правка</td><td align="left" valign="top" width="67%"><code>/journ<wbr>als/<wbr>incom<wbr>ing_<wbr>dtszn_<wbr>form.<wbr>php</code> — форма для адми<wbr>нистра<wbr>тора и реда<wbr>ктора; конф<wbr>ликт старой версии откло<wbr>няется.</td></tr>
<tr><td align="left" valign="top" width="33%">Файлы</td><td align="left" valign="top" width="67%">Список вло<wbr>жений и версий,<wbr> защи<wbr>щённое ска<wbr>чивание по при<wbr>надле<wbr>жности доку<wbr>менту.</td></tr>
<tr><td align="left" valign="top" width="33%">Печать</td><td align="left" valign="top" width="67%">Пре<wbr>дста<wbr>вление списка с учётом филь<wbr>тров через <code>?print=<wbr>1</code>.</td></tr>
</tbody></table>

</details>
<details>
<summary><strong>📄 Внутренние документы</strong></summary>

Содержание, исполнитель и статус внутренних документов.

<table width="100%"><thead><tr><th width="330" align="left">Дей<wbr>ствие</th><th width="670" align="left">Резу<wbr>льтат</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%">Список и фильтры</td><td align="left" valign="top" width="67%"><code>/journ<wbr>als/<wbr>inter<wbr>nal_<wbr>list.<wbr>php</code> — записи,<wbr> поиск,<wbr> стра<wbr>ницы списка и при<wbr>менимые поля фильтра.</td></tr>
<tr><td align="left" valign="top" width="33%">Созда<wbr>ние и правка</td><td align="left" valign="top" width="67%"><code>/journ<wbr>als/<wbr>inter<wbr>nal_<wbr>form.<wbr>php</code> — форма для адми<wbr>нистра<wbr>тора и реда<wbr>ктора; конф<wbr>ликт старой версии откло<wbr>няется.</td></tr>
<tr><td align="left" valign="top" width="33%">Файлы</td><td align="left" valign="top" width="67%">Список вло<wbr>жений и версий,<wbr> защи<wbr>щённое ска<wbr>чивание по при<wbr>надле<wbr>жности доку<wbr>менту.</td></tr>
<tr><td align="left" valign="top" width="33%">Печать</td><td align="left" valign="top" width="67%">Пре<wbr>дста<wbr>вление списка с учётом филь<wbr>тров через <code>?print=<wbr>1</code>.</td></tr>
</tbody></table>

</details>
<details>
<summary><strong>📄 Исходящие документы</strong></summary>

Адресат, дата регистрации, содержание и вложения исходящего документа.

<table width="100%"><thead><tr><th width="330" align="left">Дей<wbr>ствие</th><th width="670" align="left">Резу<wbr>льтат</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%">Список и фильтры</td><td align="left" valign="top" width="67%"><code>/journ<wbr>als/<wbr>outgo<wbr>ing_<wbr>list.<wbr>php</code> — записи,<wbr> поиск,<wbr> стра<wbr>ницы списка и при<wbr>менимые поля фильтра.</td></tr>
<tr><td align="left" valign="top" width="33%">Созда<wbr>ние и правка</td><td align="left" valign="top" width="67%"><code>/journ<wbr>als/<wbr>outgo<wbr>ing_<wbr>form.<wbr>php</code> — форма для адми<wbr>нистра<wbr>тора и реда<wbr>ктора; конф<wbr>ликт старой версии откло<wbr>няется.</td></tr>
<tr><td align="left" valign="top" width="33%">Файлы</td><td align="left" valign="top" width="67%">Список вло<wbr>жений и версий,<wbr> защи<wbr>щённое ска<wbr>чивание по при<wbr>надле<wbr>жности доку<wbr>менту.</td></tr>
<tr><td align="left" valign="top" width="33%">Печать</td><td align="left" valign="top" width="67%">Пре<wbr>дста<wbr>вление списка с учётом филь<wbr>тров через <code>?print=<wbr>1</code>.</td></tr>
</tbody></table>

</details>
<details>
<summary><strong>📄 Переписка</strong></summary>

Контрагент и содержание зарегистрированной переписки.

<table width="100%"><thead><tr><th width="330" align="left">Дей<wbr>ствие</th><th width="670" align="left">Резу<wbr>льтат</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%">Список и фильтры</td><td align="left" valign="top" width="67%"><code>/journ<wbr>als/<wbr>corre<wbr>spond<wbr>ence_<wbr>list.<wbr>php</code> — записи,<wbr> поиск,<wbr> стра<wbr>ницы списка и при<wbr>менимые поля фильтра.</td></tr>
<tr><td align="left" valign="top" width="33%">Созда<wbr>ние и правка</td><td align="left" valign="top" width="67%"><code>/journ<wbr>als/<wbr>corre<wbr>spond<wbr>ence_<wbr>form.<wbr>php</code> — форма для адми<wbr>нистра<wbr>тора и реда<wbr>ктора; конф<wbr>ликт старой версии откло<wbr>няется.</td></tr>
<tr><td align="left" valign="top" width="33%">Файлы</td><td align="left" valign="top" width="67%">Список вло<wbr>жений и версий,<wbr> защи<wbr>щённое ска<wbr>чивание по при<wbr>надле<wbr>жности доку<wbr>менту.</td></tr>
<tr><td align="left" valign="top" width="33%">Печать</td><td align="left" valign="top" width="67%">Пре<wbr>дста<wbr>вление списка с учётом филь<wbr>тров через <code>?print=<wbr>1</code>.</td></tr>
</tbody></table>

</details>
<details>
<summary><strong>📄 Приказы</strong></summary>

Номер, год, дата приказа и тема.

<table width="100%"><thead><tr><th width="330" align="left">Дей<wbr>ствие</th><th width="670" align="left">Резу<wbr>льтат</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%">Список и фильтры</td><td align="left" valign="top" width="67%"><code>/journ<wbr>als/<wbr>orders_<wbr>list.<wbr>php</code> — записи,<wbr> поиск,<wbr> стра<wbr>ницы списка и при<wbr>менимые поля фильтра.</td></tr>
<tr><td align="left" valign="top" width="33%">Созда<wbr>ние и правка</td><td align="left" valign="top" width="67%"><code>/journ<wbr>als/<wbr>orders_<wbr>form.<wbr>php</code> — форма для адми<wbr>нистра<wbr>тора и реда<wbr>ктора; конф<wbr>ликт старой версии откло<wbr>няется.</td></tr>
<tr><td align="left" valign="top" width="33%">Файлы</td><td align="left" valign="top" width="67%">Список вло<wbr>жений и версий,<wbr> защи<wbr>щённое ска<wbr>чивание по при<wbr>надле<wbr>жности доку<wbr>менту.</td></tr>
<tr><td align="left" valign="top" width="33%">Печать</td><td align="left" valign="top" width="67%">Пре<wbr>дста<wbr>вление списка с учётом филь<wbr>тров через <code>?print=<wbr>1</code>.</td></tr>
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

<table width="100%"><thead><tr><th width="330" align="left">Раздел</th><th width="670" align="left">Дей<wbr>ствия</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%">Поль<wbr>зова<wbr>тели</td><td align="left" valign="top" width="67%">Созда<wbr>ние акка<wbr>унтов,<wbr> назна<wbr>чение ролей,<wbr> смена пароля адми<wbr>нистра<wbr>тором,<wbr> отзыв сессий; защита после<wbr>днего адми<wbr>нистра<wbr>тора.</td></tr>
<tr><td align="left" valign="top" width="33%">Контра<wbr>генты</td><td align="left" valign="top" width="67%">Наи<wbr>мено<wbr>вание,<wbr> ИНН и конта<wbr>кты; поиск,<wbr> правка и про<wbr>верка свя<wbr>занных доку<wbr>ментов перед уда<wbr>лением.</td></tr>
<tr><td align="left" valign="top" width="33%">Испо<wbr>лнители</td><td align="left" valign="top" width="67%">ФИО,<wbr> долж<wbr>ность,<wbr> конта<wbr>кты и акти<wbr>вность.</td></tr>
<tr><td align="left" valign="top" width="33%">Статусы</td><td align="left" valign="top" width="67%">Назва<wbr>ние,<wbr> цвет и признак заве<wbr>ршё<wbr>нности,<wbr> влия<wbr>ющий на расчёт про<wbr>срочек.</td></tr>
<tr><td align="left" valign="top" width="33%">Орга<wbr>низация</td><td align="left" valign="top" width="67%">Назва<wbr>ние про<wbr>граммы и компа<wbr>нии,<wbr> журналы,<wbr> подписи,<wbr> порядок и види<wbr>мость меню,<wbr> размер стра<wbr>ницы.</td></tr>
<tr><td align="left" valign="top" width="33%">Аудит</td><td align="left" valign="top" width="67%">Про<wbr>смотр дей<wbr>ствий и фильтры; история аудита не заме<wbr>няет восста<wbr>новле<wbr>ние прошлой версии текста доку<wbr>мента.</td></tr>
<tr><td align="left" valign="top" width="33%">Резе<wbr>рвные копии</td><td align="left" valign="top" width="67%">Полный ZIP или отде<wbr>льные CLI-копии; при<wbr>ватные секреты вне проекта нужно сохра<wbr>нять отде<wbr>льно.</td></tr>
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
<tr><td align="left" valign="top" width="33%">JSON-обра<wbr>ботчики</td><td align="left" valign="top" width="67%">Личные задачи,<wbr> быстрое доба<wbr>вление контра<wbr>гентов и испо<wbr>лни<wbr>телей,<wbr> про<wbr>верка номера.</td></tr>
<tr><td align="left" valign="top" width="33%">Сохра<wbr>нение доку<wbr>ментов</td><td align="left" valign="top" width="67%">Общая вали<wbr>дация,<wbr> тра<wbr>нзакции,<wbr> защита конку<wbr>риру<wbr>ющих изме<wbr>нений,<wbr> работа с вло<wbr>жениями и архивом.</td></tr>
<tr><td align="left" valign="top" width="33%">Уста<wbr>новка и мигра<wbr>ция</td><td align="left" valign="top" width="67%">Веб-мастер или CLI для пустой базы; мигра<wbr>ция суще<wbr>ству<wbr>ющей схемы по отде<wbr>льной про<wbr>цедуре.</td></tr>
<tr><td align="left" valign="top" width="33%">Подпись и демо<wbr>режим</td><td align="left" valign="top" width="67%">Про<wbr>верка цело<wbr>стности перед запу<wbr>ском,<wbr> видимой атри<wbr>буции и синте<wbr>тиче<wbr>ской базы публи<wbr>чного стенда.</td></tr>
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
<tr><td align="left" valign="top" width="33%">PHP / PDO MySQL</td><td align="left" valign="top" width="67%">PHP 8.3+<wbr>; серве<wbr>рные стра<wbr>ницы,<wbr> тра<wbr>нзакции,<wbr> подго<wbr>товле<wbr>нные запросы.</td></tr>
<tr><td align="left" valign="top" width="33%">MySQL</td><td align="left" valign="top" width="67%">8.0,<wbr> InnoDB,<wbr> utf8mb4; чистая схема в <code>migra<wbr>tions<wbr>/<wbr>schema.<wbr>sql</code>.</td></tr>
<tr><td align="left" valign="top" width="33%">Модули PHP</td><td align="left" valign="top" width="67%">pdo_<wbr>mysql,<wbr> mbstr<wbr>ing,<wbr> zip,<wbr> filei<wbr>nfo,<wbr> openssl,<wbr> DOM/<wbr>XML,<wbr> session,<wbr> json,<wbr> filter,<wbr> hash,<wbr> ctype; про<wbr>веря<wbr>ются масте<wbr>ром.</td></tr>
<tr><td align="left" valign="top" width="33%">HTML / CSS / Java<wbr>Script</td><td align="left" valign="top" width="67%">Лока<wbr>льные формы,<wbr> стили,<wbr> SVG и про<wbr>гре<wbr>ссивное улу<wbr>чшение; без CDN и npm-зави<wbr>симо<wbr>стей на хости<wbr>нге.</td></tr>
<tr><td align="left" valign="top" width="33%">Nginx / Apache / Linux</td><td align="left" valign="top" width="67%">HTTPS,<wbr> закры<wbr>тые слу<wbr>жебные пути и при<wbr>ватные файлы; подде<wbr>ржи<wbr>ваемый вариант развё<wbr>рты<wbr>вания — Linux.</td></tr>
<tr><td align="left" valign="top" width="33%">Python / Node.<wbr>js</td><td align="left" valign="top" width="67%">Инстру<wbr>менты сборки и про<wbr>верки разра<wbr>ботчика; поль<wbr>зова<wbr>телю hosting ZIP не нужны.</td></tr>
<tr><td align="left" valign="top" width="33%">Git / GitHub Actions</td><td align="left" valign="top" width="67%">Версии исхо<wbr>дников и авто<wbr>мати<wbr>ческие про<wbr>верки доку<wbr>мента<wbr>ции и цело<wbr>стности.</td></tr>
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
