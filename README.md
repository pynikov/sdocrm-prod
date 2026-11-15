<p align="center"><img src="docs/assets/product-mark.svg" width="112" alt="SDOCRM — знак документа"></p>
<h1 align="center">SDOCRM</h1>
<p align="center"><strong>Документы · Исполнители · Сроки · Архив</strong></p>
<p align="center"><strong>Версия 0.2.0</strong> · Веб-приложение для документооборота организации</p>
<p align="center"><a href="https://sdocrm.wdsr.ru/">🚀 <strong>Открыть демонстрацию</strong></a> · <a href="https://sdocrm.wdsr.ru/download-release.php">📦 <strong>Скачать установщик</strong></a> · <a href="docs/INDEX.md">📖 <strong>Документация</strong></a></p>

<a id="sections"></a>

### Разделы

<table align="center" width="100%">
<tr><td align="center" width="250"><a href="#overview"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/01-mobile.svg"><img src="docs/assets/menu/01.svg" width="160" height="64" alt="📌 Обзор"></picture></a></td><td align="center" width="250"><a href="#demo"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/02-mobile.svg"><img src="docs/assets/menu/02.svg" width="160" height="64" alt="🔑 Демо и доступы"></picture></a></td><td align="center" width="250"><a href="#installation"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/03-mobile.svg"><img src="docs/assets/menu/03.svg" width="160" height="64" alt="🛠️ Установка"></picture></a></td><td align="center" width="250"><a href="#screens"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/04-mobile.svg"><img src="docs/assets/menu/04.svg" width="160" height="64" alt="💻 Основные экраны"></picture></a></td></tr>
<tr><td align="center" width="250"><a href="#architecture"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/05-mobile.svg"><img src="docs/assets/menu/05.svg" width="160" height="64" alt="🧭 Архитектура"></picture></a></td><td align="center" width="250"><a href="#structure"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/06-mobile.svg"><img src="docs/assets/menu/06.svg" width="160" height="64" alt="📂 Структура"></picture></a></td><td align="center" width="250"><a href="#public"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/07-mobile.svg"><img src="docs/assets/menu/07.svg" width="160" height="64" alt="🌐 Публичная часть"></picture></a></td><td align="center" width="250"><a href="#workspaces"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/08-mobile.svg"><img src="docs/assets/menu/08.svg" width="160" height="64" alt="👥 Кабинеты"></picture></a></td></tr>
<tr><td align="center" width="250"><a href="#administration"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/09-mobile.svg"><img src="docs/assets/menu/09.svg" width="160" height="64" alt="🔐 Администрирование"></picture></a></td><td align="center" width="250"><a href="#backend"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/10-mobile.svg"><img src="docs/assets/menu/10.svg" width="160" height="64" alt="🔧 Серверная часть"></picture></a></td><td align="center" width="250"><a href="#technologies"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/11-mobile.svg"><img src="docs/assets/menu/11.svg" width="160" height="64" alt="🧰 Технологии"></picture></a></td><td align="center" width="250"><a href="#database"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/12-mobile.svg"><img src="docs/assets/menu/12.svg" width="160" height="64" alt="💾 База данных"></picture></a></td></tr>
<tr><td align="center" width="250"><a href="#history"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/13-mobile.svg"><img src="docs/assets/menu/13.svg" width="160" height="64" alt="🕘 История"></picture></a></td><td align="center" width="250"><a href="docs/INDEX.md"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/14-mobile.svg"><img src="docs/assets/menu/14.svg" width="160" height="64" alt="📚 Документация"></picture></a></td><td align="center" width="250"><a href="https://sdocrm.wdsr.ru/download-release.php"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/15-mobile.svg"><img src="docs/assets/menu/15.svg" width="160" height="64" alt="📦 Скачать версию"></picture></a></td><td align="center" width="250"><a href="https://sdocrm.wdsr.ru/"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/16-mobile.svg"><img src="docs/assets/menu/16.svg" width="160" height="64" alt="🚀 Открыть демо"></picture></a></td></tr>
</table>

На узком экране широкие таблицы и меню доступны через собственную горизонтальную прокрутку.

---

<a id="overview"></a>

## 📌 Описание приложения

**SDOCRM** — система для регистрации обращений и документов, назначения исполнителей и контроля сроков. Делопроизводители, секретари и руководители хранят сведения и вложения в семи журналах, находят нужные записи, печатают списки и передают документы в архив.

**Рабочий путь:** справочники → регистрация → вложения и версии → исполнение → архив. Каждая компания устанавливает свою копию с отдельной базой и хранилищем. Названия программы, организации, журналов и меню меняются в настройках.

<p align="center"><a href="docs/assets/workflow.svg"><picture><source media="(max-width:600px)" srcset="docs/assets/mobile/workflow.svg"><img src="docs/assets/workflow.svg" width="1000" alt="Последовательность работы с документом"></picture></a></p><table width="100%"><thead><tr><th align="left" width="250">Направление</th><th align="left" width="750">Что делает пользователь</th></tr></thead><tbody>
<tr><td>Регистрация</td><td>Выбирает журнал, номер и год, заполняет даты, содержание и сведения отправителя. Номер проверяется также по архиву.</td></tr>
<tr><td>Работа с документом</td><td>Указывает исполнителя, срок, статус и отметку исполнения в журналах, где предусмотрены эти поля.</td></tr>
<tr><td>Вложения</td><td>Прикладывает разрешённые файлы и скачивает доступные версии; одинаковое имя не заменяет прежнюю версию.</td></tr>
<tr><td>Контроль</td><td>Видит распределение документов, просроченные входящие, ближайшие сроки и личные задачи.</td></tr>
<tr><td>Порядок</td><td>Ищет и фильтрует записи, печатает списки, просматривает архив и историю действий.</td></tr>
</tbody></table>

Схемы семи журналов фиксированы. Переименование меню не создаёт новые поля и не ограничивает доступ по URL. Удаление документов окончательное. Согласование по маршрутам, корзина и детальные права подразделений перечислены отдельно в [плане развития](docs/ROADMAP.md).

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="demo"></a>

## 🔑 Демонстрация и доступы

[Откройте демонстрацию](https://sdocrm.wdsr.ru/login.php) и выберите роль. Это отдельная учебная база с вымышленными документами. Все три кабинета работают только для чтения; сохранение, загрузка, удаление и архивирование запрещены сервером. SQL-копии публичному администратору недоступны.

**Общий публичный учебный пароль:** `Demo-ReadOnly-2026!`. Он не создаётся в собственных установках.

<details>
<summary><strong>🔑 Все публичные доступы · 3 аккаунта</strong></summary>

<table width="100%"><thead><tr><th align="left" width="230">Кабинет</th><th align="left" width="520">Просмотр</th><th align="left" width="250">Логин</th></tr></thead><tbody>
<tr><td>Администратор</td><td>Журналы, формы, справочники и настройки.</td><td><code>demo.admin</code></td></tr>
<tr><td>Редактор</td><td>Рабочие журналы и формы, без управления системой.</td><td><code>demo.editor</code></td></tr>
<tr><td>Наблюдатель</td><td>Журналы, фильтры, архив, печать и свои задачи.</td><td><code>demo.observer</code></td></tr>
</tbody></table>

</details>

Учебный пример собственной установки содержит 196 текущих документов, 35 архивных и 63 TXT-вложения. Он использует вашего администратора и допускает изменения. Чистая установка создаётся без учебных документов. [Подробнее о демонстрации](docs/DEMO.md).

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="installation"></a>

## 🛠️ Установка и обновление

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

## 🧭 Архитектура

<p align="center"><a href="docs/assets/product.svg"><picture><source media="(max-width:600px)" srcset="docs/assets/mobile/product.svg"><img src="docs/assets/product.svg" width="1000" alt="Пользователи и модули SDOCRM"></picture></a></p>
<p align="center"><a href="docs/assets/server.svg"><picture><source media="(max-width:600px)" srcset="docs/assets/mobile/server.svg"><img src="docs/assets/server.svg" width="1000" alt="Браузер, веб-сервер, PHP-FPM, MySQL и приватное хранилище"></picture></a></p>
Приложение отдаёт HTML с сервера; JavaScript улучшает навигацию, календарь, загрузки и графики. В схеме Nginx PHP выполняется через FastCGI/PHP-FPM. Apache — отдельный вариант с собственными правилами. Рабочие данные находятся в MySQL и приватных файлах; внешние API и штатный фоновой демон для работы приложения не требуются.

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="structure"></a>

## 📂 Структура репозитория

<p align="center"><a href="docs/assets/structure.svg"><picture><source media="(max-width:600px)" srcset="docs/assets/mobile/structure.svg"><img src="docs/assets/structure.svg" width="1000" alt="Группы каталогов репозитория SDOCRM"></picture></a></p>
<table width="100%"><thead><tr><th align="left" width="250">Группа</th><th align="left" width="750">Назначение</th></tr></thead><tbody>
<tr><td><code>admin / journals / api</code></td><td>Административные страницы, семь журналов и браузерные обработчики.</td></tr>
<tr><td><code>includes / config</code></td><td>Общая логика и примеры подключения. Реальный конфиг исключён из Git.</td></tr>
<tr><td><code>css / js</code></td><td>Локальные стили и скрипты интерфейса.</td></tr>
<tr><td><code>bin / migrations / resources</code></td><td>CLI, чистая схема, миграция и публичные данные подписи.</td></tr>
<tr><td><code>docs / screenshots</code></td><td>Документация, схемы, источники графики и оригиналы экранов.</td></tr>
<tr><td><code>tests / .github</code></td><td>Проверки и автоматизация разработки.</td></tr>
</tbody></table>

<details>
<summary><strong>📂 Полное дерево и назначение файлов</strong></summary>

[Структура и количества](docs/STRUCTURE.md) · [Каталог каждого файла](docs/FILE_CATALOG.md) · [Машинный реестр](docs/REPOSITORY_INVENTORY.json)

Подсчёт включает отслеживаемые файлы, корень учитывается отдельно. Приватные подключения, рабочие базы, вложения, кеши и копии в дерево исходников не входят.
</details>


<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="public"></a>

## 🌐 Публичная часть

<table width="100%"><thead><tr><th align="left" width="250">Страница</th><th align="left" width="750">Назначение</th></tr></thead><tbody>
<tr><td><code>/login.php</code></td><td>Вход; в публичной демонстрации — выбор учебной роли.</td></tr>
<tr><td><code>/install.php</code></td><td>Мастер новой установки; повторный запуск завершённой установки заблокирован.</td></tr>
<tr><td><code>/INSTALL.html</code></td><td>Автономная инструкция, доступная до настройки подключения.</td></tr>
<tr><td><code>/download-release.php</code></td><td>Выдача проверенного ZIP только на публичном демонстрационном развёртывании.</td></tr>
</tbody></table>

Корневой адрес ведёт в приложение с проверкой входа, а на новой установке — к мастеру. Публичная корневая страница доступна поисковым системам; рабочие кабинеты и обработчики закрыты от индексации. Это демонстрация кабинетов, без маркетингового сайта, пользовательской регистрации и почтовой формы.

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="workspaces"></a>

## 👥 Кабинеты и журналы

<table width="100%"><thead><tr><th align="left" width="250">Роль</th><th align="left" width="750">В собственной рабочей установке</th></tr></thead><tbody>
<tr><td>Администратор</td><td>Документы, годовой перенос в архив, пользователи и исполнители, справочники, настройки, аудит и копии.</td></tr>
<tr><td>Редактор</td><td>Создание, изменение и удаление документов; чтение журналов и архива, быстрые справочники.</td></tr>
<tr><td>Наблюдатель</td><td>Чтение журналов и архива, печать и скачивание. Редакторские формы недоступны.</td></tr>
</tbody></table>

Все роли ведут собственные личные задачи; календарь наблюдателя не делает его редактором документов. Видимость пункта меню не заменяет права. Одна установка — одна организация с общими журналами, без изоляции подразделений по строкам.

<details>
<summary><strong>📄 Обращения</strong></summary>

Заявитель, содержание, резолюция, исполнение и статус.

<table width="100%"><thead><tr><th align="left" width="250">Действие</th><th align="left" width="750">Результат</th></tr></thead><tbody>
<tr><td>Список и фильтры</td><td><code>/journals/appeals_list.php</code> — записи, поиск, страницы списка и применимые поля фильтра.</td></tr>
<tr><td>Создание и правка</td><td><code>/journals/appeals_form.php</code> — форма для администратора и редактора; конфликт старой версии отклоняется.</td></tr>
<tr><td>Файлы</td><td>Список вложений и версий, защищённое скачивание по принадлежности документу.</td></tr>
<tr><td>Печать</td><td>Представление списка с учётом фильтров через <code>?print=1</code>.</td></tr>
</tbody></table>

</details>
<details>
<summary><strong>📄 Входящие документы</strong></summary>

Отправитель, внешний номер и дата, исполнитель, срок и статус.

<table width="100%"><thead><tr><th align="left" width="250">Действие</th><th align="left" width="750">Результат</th></tr></thead><tbody>
<tr><td>Список и фильтры</td><td><code>/journals/incoming_list.php</code> — записи, поиск, страницы списка и применимые поля фильтра.</td></tr>
<tr><td>Создание и правка</td><td><code>/journals/incoming_form.php</code> — форма для администратора и редактора; конфликт старой версии отклоняется.</td></tr>
<tr><td>Файлы</td><td>Список вложений и версий, защищённое скачивание по принадлежности документу.</td></tr>
<tr><td>Печать</td><td>Представление списка с учётом фильтров через <code>?print=1</code>.</td></tr>
</tbody></table>

</details>
<details>
<summary><strong>📄 Дополнительные входящие</strong></summary>

Отдельная нумерация и регистрация дополнительных входящих; те же группы контроля исполнения.

<table width="100%"><thead><tr><th align="left" width="250">Действие</th><th align="left" width="750">Результат</th></tr></thead><tbody>
<tr><td>Список и фильтры</td><td><code>/journals/incoming_dtszn_list.php</code> — записи, поиск, страницы списка и применимые поля фильтра.</td></tr>
<tr><td>Создание и правка</td><td><code>/journals/incoming_dtszn_form.php</code> — форма для администратора и редактора; конфликт старой версии отклоняется.</td></tr>
<tr><td>Файлы</td><td>Список вложений и версий, защищённое скачивание по принадлежности документу.</td></tr>
<tr><td>Печать</td><td>Представление списка с учётом фильтров через <code>?print=1</code>.</td></tr>
</tbody></table>

</details>
<details>
<summary><strong>📄 Внутренние документы</strong></summary>

Содержание, исполнитель и статус внутренних документов.

<table width="100%"><thead><tr><th align="left" width="250">Действие</th><th align="left" width="750">Результат</th></tr></thead><tbody>
<tr><td>Список и фильтры</td><td><code>/journals/internal_list.php</code> — записи, поиск, страницы списка и применимые поля фильтра.</td></tr>
<tr><td>Создание и правка</td><td><code>/journals/internal_form.php</code> — форма для администратора и редактора; конфликт старой версии отклоняется.</td></tr>
<tr><td>Файлы</td><td>Список вложений и версий, защищённое скачивание по принадлежности документу.</td></tr>
<tr><td>Печать</td><td>Представление списка с учётом фильтров через <code>?print=1</code>.</td></tr>
</tbody></table>

</details>
<details>
<summary><strong>📄 Исходящие документы</strong></summary>

Адресат, дата регистрации, содержание и вложения исходящего документа.

<table width="100%"><thead><tr><th align="left" width="250">Действие</th><th align="left" width="750">Результат</th></tr></thead><tbody>
<tr><td>Список и фильтры</td><td><code>/journals/outgoing_list.php</code> — записи, поиск, страницы списка и применимые поля фильтра.</td></tr>
<tr><td>Создание и правка</td><td><code>/journals/outgoing_form.php</code> — форма для администратора и редактора; конфликт старой версии отклоняется.</td></tr>
<tr><td>Файлы</td><td>Список вложений и версий, защищённое скачивание по принадлежности документу.</td></tr>
<tr><td>Печать</td><td>Представление списка с учётом фильтров через <code>?print=1</code>.</td></tr>
</tbody></table>

</details>
<details>
<summary><strong>📄 Переписка</strong></summary>

Контрагент и содержание зарегистрированной переписки.

<table width="100%"><thead><tr><th align="left" width="250">Действие</th><th align="left" width="750">Результат</th></tr></thead><tbody>
<tr><td>Список и фильтры</td><td><code>/journals/correspondence_list.php</code> — записи, поиск, страницы списка и применимые поля фильтра.</td></tr>
<tr><td>Создание и правка</td><td><code>/journals/correspondence_form.php</code> — форма для администратора и редактора; конфликт старой версии отклоняется.</td></tr>
<tr><td>Файлы</td><td>Список вложений и версий, защищённое скачивание по принадлежности документу.</td></tr>
<tr><td>Печать</td><td>Представление списка с учётом фильтров через <code>?print=1</code>.</td></tr>
</tbody></table>

</details>
<details>
<summary><strong>📄 Приказы</strong></summary>

Номер, год, дата приказа и тема.

<table width="100%"><thead><tr><th align="left" width="250">Действие</th><th align="left" width="750">Результат</th></tr></thead><tbody>
<tr><td>Список и фильтры</td><td><code>/journals/orders_list.php</code> — записи, поиск, страницы списка и применимые поля фильтра.</td></tr>
<tr><td>Создание и правка</td><td><code>/journals/orders_form.php</code> — форма для администратора и редактора; конфликт старой версии отклоняется.</td></tr>
<tr><td>Файлы</td><td>Список вложений и версий, защищённое скачивание по принадлежности документу.</td></tr>
<tr><td>Печать</td><td>Представление списка с учётом фильтров через <code>?print=1</code>.</td></tr>
</tbody></table>

</details>

Архив объединяет архивные таблицы семи журналов; перенос за выбранный год и обратное восстановление года выполняет администратор. [Матрица ролей](docs/ROLES.md) · [Полная карта страниц](docs/UI_MAP.md).

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="administration"></a>

## 🔐 Администрирование

<table width="100%"><thead><tr><th align="left" width="250">Раздел</th><th align="left" width="750">Действия</th></tr></thead><tbody>
<tr><td>Пользователи</td><td>Создание аккаунтов, назначение ролей, смена пароля администратором, отзыв сессий; защита последнего администратора.</td></tr>
<tr><td>Контрагенты</td><td>Наименование, ИНН и контакты; поиск, правка и проверка связанных документов перед удалением.</td></tr>
<tr><td>Исполнители</td><td>ФИО, должность, контакты и активность.</td></tr>
<tr><td>Статусы</td><td>Название, цвет и признак завершённости, влияющий на расчёт просрочек.</td></tr>
<tr><td>Организация</td><td>Название программы и компании, журналы, подписи, порядок и видимость меню, размер страницы.</td></tr>
<tr><td>Аудит</td><td>Просмотр действий и фильтры; история аудита не заменяет восстановление прошлой версии текста документа.</td></tr>
<tr><td>Резервные копии</td><td>Полный ZIP или отдельные CLI-копии; приватные секреты вне проекта нужно сохранять отдельно.</td></tr>
</tbody></table>

В публичной демонстрации настройки, пользователи, справочники и аудит доступны администратору для просмотра. Раздел резервных копий и любые изменения закрыты. [Безопасность](docs/SECURITY.md) · [Эксплуатация](docs/OPERATIONS.md).

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="backend"></a>

## 🔧 Серверная часть

<table width="100%"><thead><tr><th align="left" width="250">Компонент</th><th align="left" width="750">Назначение</th></tr></thead><tbody>
<tr><td>JSON-обработчики</td><td>Личные задачи, быстрое добавление контрагентов и исполнителей, проверка номера.</td></tr>
<tr><td>Сохранение документов</td><td>Общая валидация, транзакции, защита конкурирующих изменений, работа с вложениями и архивом.</td></tr>
<tr><td>Установка и миграция</td><td>Веб-мастер или CLI для пустой базы; миграция существующей схемы по отдельной процедуре.</td></tr>
<tr><td>Подпись и деморежим</td><td>Проверка целостности перед запуском, видимой атрибуции и синтетической базы публичного стенда.</td></tr>
</tbody></table>
<details>
<summary><strong>🔧 Контракты API и служебные команды</strong></summary>

[Все обработчики и методы](docs/API.md) · [Назначение файлов](docs/FILE_CATALOG.md)

Штатных cron/systemd-заданий, очередей SMTP, внешних интеграций и серверных push нет. Внешнее расписание копий настраивает администратор; наличие CLI-команды не означает её автоматический запуск. Часовой пояс задаётся конфигурацией установки.
</details>


<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="technologies"></a>

## 🧰 Технологии

<p align="center"><a href="docs/assets/technologies.svg"><picture><source media="(max-width:600px)" srcset="docs/assets/mobile/technologies.svg"><img src="docs/assets/technologies.svg" width="1000" alt="12 локальных логотипов технологий приложения и разработки"></picture></a></p><table width="100%"><thead><tr><th align="left" width="250">Компонент</th><th align="left" width="750">Требование и применение</th></tr></thead><tbody>
<tr><td>PHP / PDO MySQL</td><td>PHP 8.3+; серверные страницы, транзакции, подготовленные запросы.</td></tr>
<tr><td>MySQL</td><td>8.0, InnoDB, utf8mb4; чистая схема в <code>migrations/schema.sql</code>.</td></tr>
<tr><td>PHP-расширения</td><td>pdo_mysql, mbstring, zip, fileinfo, openssl, DOM/XML, session, json, filter, hash, ctype; проверяются мастером.</td></tr>
<tr><td>HTML / CSS / JavaScript</td><td>Локальные формы, стили, SVG и прогрессивное улучшение; без CDN и npm-зависимостей на хостинге.</td></tr>
<tr><td>Nginx / Apache / Linux</td><td>HTTPS, закрытые служебные пути и приватные файлы; поддерживаемый вариант развёртывания — Linux.</td></tr>
<tr><td>Python / Node.js</td><td>Инструменты сборки и проверки разработчика; пользователю hosting ZIP не нужны.</td></tr>
<tr><td>Git / GitHub Actions</td><td>Версии исходников и автоматические проверки документации и целостности.</td></tr>
</tbody></table>

PHP framework и Composer-зависимости отсутствуют. У текущих инструментов проверки нет npm/Python-зависимостей из registry; используется стандартная библиотека. Панель логотипов не заменяет таблицу требований. [Источники и лицензия графики](docs/THIRD_PARTY_GRAPHICS.md).

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="database"></a>

## 💾 Модель данных

<p align="center"><a href="docs/assets/data-overview.svg"><picture><source media="(max-width:600px)" srcset="docs/assets/mobile/data-overview.svg"><img src="docs/assets/data-overview.svg" width="1000" alt="Обзор активных, служебных и архивных таблиц"></picture></a></p>
Чистая схема содержит <strong>25 таблиц: 11 служебных, 7 активных и 7 архивных</strong>. Вложения связаны с документом парой <code>journal + record_id</code>; эта полиморфная связь не является внешним ключом MySQL. Архивные таблицы сохраняют контекст и ID документа; их связи нельзя выдавать за физические FK.

[Все таблицы, столбцы и ключи](docs/DATA_MODEL.md) · [Чистая SQL-схема](migrations/schema.sql). Обзорная картинка показывает группы данных, полный каталог доступен по ссылке.

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="history"></a>

## 🕘 История изменений

<details>
<summary><strong>📦 0.2.0 · 08.11.2026</strong></summary>

Добавлены браузерный мастер чистой и учебной установки, публичные кабинеты только для просмотра, отдельная синтетическая база, обязательная атрибуция и подписанная поставка. Подготовлены самостоятельные hosting/source ZIP.

[Опубликованный релиз](https://github.com/pynikov/sdocrm-prod/releases/tag/v0.2.0) · [Состав версии](docs/RELEASE-0.2.0.md).
</details>
<details>
<summary><strong>📦 0.1.0-preview.3 · 08.11.2026</strong></summary>

Исходная предварительная поставка в первом коммите репозитория: семь журналов, настройки независимой компании, личные задачи, вложения, печать, архив и резервные копии. Отдельного опубликованного GitHub Release для этой поставки нет.

[Первый коммит](https://github.com/pynikov/sdocrm-prod/commit/b5cc55d7c437f3d5b3cc13d5ffe475e5b9b2f0d2).
</details>

[Журнал продукта](CHANGELOG.md) · [Техническая история коммитов](https://github.com/pynikov/sdocrm-prod/commits/main). Редакция документации не меняет версию программы и опубликованные архивы.

<p align="right"><a href="#sections">↑ К разделам</a></p>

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
