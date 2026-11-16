# Карта интерфейса SDOCRM 0.2.0

[Обзор продукта](../README.md) · [Реальные экраны](SCREENSHOTS.md) · [Демонстрация](DEMO.md) · [Установка](INSTALL.md)

Карта связывает пользовательские разделы с маршрутами и состояниями интерфейса. Названия организации, программы, журналов и пунктов меню настраиваются; ниже приведены стандартные названия и неизменяемые ключи схем. Отдельная установка обслуживает одну организацию. Роли глобальные: администратор, редактор, наблюдатель. Видимость пункта меню не заменяет проверку прав.

## Рабочее пространство

<table width="100%">
<thead>
<tr>
<th align="left" width="190">Экран</th>
<th align="left" width="170">Маршрут</th>
<th align="left" width="250">Кто открывает</th>
<th align="left" width="390">Основные состояния</th>
</tr>
</thead>
<tbody>
<tr>
<td align="left" valign="top">Вход</td>
<td align="left" valign="top"><code>login.php</code></td>
<td align="left" valign="top">Без входа</td>
<td align="left" valign="top">Обычный вход; ошибка; ограничение попыток; в публичной демонстрации — выбор роли</td>
</tr>
<tr>
<td align="left" valign="top">Главная</td>
<td align="left" valign="top"><code>index.php</code></td>
<td align="left" valign="top">Все три роли</td>
<td align="left" valign="top">Выбранный год; заполненная или пустая статистика; контроль сроков входящих за все годы; последние документы; личный календарь</td>
</tr>
<tr>
<td align="left" valign="top">Архив</td>
<td align="left" valign="top"><code>archive.php</code></td>
<td align="left" valign="top">Все три роли читают; операции — по правам</td>
<td align="left" valign="top">Журнал, год, поиск; пустая выборка; документы и версии вложений</td>
</tr>
<tr>
<td align="left" valign="top">Файл документа</td>
<td align="left" valign="top"><code>journals/download.php</code></td>
<td align="left" valign="top">Авторизованные пользователи по правам</td>
<td align="left" valign="top">Скачивание доступной версии; отказ; отсутствующий или повреждённый файл</td>
</tr>
<tr>
<td align="left" valign="top">Выход / смена роли</td>
<td align="left" valign="top"><code>logout.php</code> (POST)</td>
<td align="left" valign="top">Авторизованные</td>
<td align="left" valign="top">Завершение текущей сессии</td>
</tr>
</tbody>
</table>


Общая оболочка: боковая навигация на широком экране, выдвижное меню на узком, переход к содержимому с клавиатуры, ссылка настроек администратора. Широкие таблицы прокручиваются по горизонтали; печать использует отдельное оформление без рабочей навигации.

## Семь журналов

Каждый журнал имеет список с поиском, фильтрами, пагинацией и печатью, а также форму документа. Списки доступны всем трём ролям; создание и изменение — редактору и администратору. Наблюдатель не получает доступ к редакторской форме.

<table width="100%">
<thead>
<tr>
<th align="left" width="190">Стандартное название</th>
<th align="left" width="170">Ключ</th>
<th align="left" width="250">Список</th>
<th align="left" width="390">Форма</th>
</tr>
</thead>
<tbody>
<tr>
<td align="left" valign="top">Обращения</td>
<td align="left" valign="top"><code>appeals</code></td>
<td align="left" valign="top"><code>journals/appeals_list.php</code></td>
<td align="left" valign="top"><code>journals/appeals_form.php</code></td>
</tr>
<tr>
<td align="left" valign="top">Входящие документы</td>
<td align="left" valign="top"><code>incoming</code></td>
<td align="left" valign="top"><code>journals/incoming_list.php</code></td>
<td align="left" valign="top"><code>journals/incoming_form.php</code></td>
</tr>
<tr>
<td align="left" valign="top">Дополнительные входящие</td>
<td align="left" valign="top"><code>incoming_dtszn</code></td>
<td align="left" valign="top"><code>journals/incoming_dtszn_list.php</code></td>
<td align="left" valign="top"><code>journals/incoming_dtszn_form.php</code></td>
</tr>
<tr>
<td align="left" valign="top">Исходящие документы</td>
<td align="left" valign="top"><code>outgoing</code></td>
<td align="left" valign="top"><code>journals/outgoing_list.php</code></td>
<td align="left" valign="top"><code>journals/outgoing_form.php</code></td>
</tr>
<tr>
<td align="left" valign="top">Внутренние документы</td>
<td align="left" valign="top"><code>internal</code></td>
<td align="left" valign="top"><code>journals/internal_list.php</code></td>
<td align="left" valign="top"><code>journals/internal_form.php</code></td>
</tr>
<tr>
<td align="left" valign="top">Переписка</td>
<td align="left" valign="top"><code>correspondence</code></td>
<td align="left" valign="top"><code>journals/correspondence_list.php</code></td>
<td align="left" valign="top"><code>journals/correspondence_form.php</code></td>
</tr>
<tr>
<td align="left" valign="top">Приказы</td>
<td align="left" valign="top"><code>orders</code></td>
<td align="left" valign="top"><code>journals/orders_list.php</code></td>
<td align="left" valign="top"><code>journals/orders_form.php</code></td>
</tr>
</tbody>
</table>


Общий интерфейс формы реализован в [`includes/document_form.php`](../includes/document_form.php). Поля зависят от журнала: номер и год, даты, содержание, участники, статус, исполнитель и срок там, где они предусмотрены схемой. Вложения поддерживают несколько файлов и версии. Перед сохранением проверяются поля и ограничения загрузки; устаревшая форма не должна перезаписать более новую запись. При ошибке ввода показывается сообщение и сохраняется введённый текст. Удаление требует отдельного подтверждения.

## Личный календарь

Календарь встроен в главную; данные обслуживает `api/calendar.php`. Задачи принадлежат текущему пользователю. Интерфейс включает выбор дня и месяца, список задач дня, диалог создания/изменения и удаление с подтверждением. Во время сохранения повторная отправка блокируется. Конфликт версии сохраняет черновик; сетевой сбой не вызывает автоматического повторного изменения. В публичной демонстрации доступны учебные задачи своей роли, изменения отключены.

## Администрирование

Все маршруты этого раздела доступны только администратору.

<table width="100%">
<thead>
<tr>
<th width="250" align="left">Раздел</th>
<th width="250" align="left">Маршруты</th>
<th width="500" align="left">Содержание</th>
</tr>
</thead>
<tbody>
<tr>
<td align="left" valign="top">Обзор</td>
<td align="left" valign="top"><code>admin/index.php</code></td>
<td align="left" valign="top">Переходы к управлению системой</td>
</tr>
<tr>
<td align="left" valign="top">Пользователи</td>
<td align="left" valign="top"><code>admin/users.php</code>, <code>admin/user_form.php</code></td>
<td align="left" valign="top">Учётные записи, роли и состояние доступа</td>
</tr>
<tr>
<td align="left" valign="top">Контрагенты</td>
<td align="left" valign="top"><code>admin/counterparties.php</code>, <code>admin/counterparty_form.php</code></td>
<td align="left" valign="top">Список и карточка контрагента</td>
</tr>
<tr>
<td align="left" valign="top">Исполнители</td>
<td align="left" valign="top"><code>admin/responsibles.php</code>, <code>admin/responsible_form.php</code></td>
<td align="left" valign="top">Список и карточка исполнителя</td>
</tr>
<tr>
<td align="left" valign="top">Статусы</td>
<td align="left" valign="top"><code>admin/statuses.php</code></td>
<td align="left" valign="top">Названия, цвета и признак завершения; защита от устаревшего изменения</td>
</tr>
<tr>
<td align="left" valign="top">Настройки</td>
<td align="left" valign="top"><code>admin/settings.php</code></td>
<td align="left" valign="top">Организация, подписи журналов, меню, контакты и размер страницы</td>
</tr>
<tr>
<td align="left" valign="top">Журнал действий</td>
<td align="left" valign="top"><code>admin/audit_log.php</code></td>
<td align="left" valign="top">Фильтры событий и раскрываемые подробности</td>
</tr>
<tr>
<td align="left" valign="top">Резервные копии</td>
<td align="left" valign="top"><code>admin/backup.php</code>, <code>admin/download.php</code></td>
<td align="left" valign="top">Создание и получение копий по административным правам</td>
</tr>
</tbody>
</table>


В публичной демонстрации административные страницы доступны администратору для предварительного просмотра, кроме раздела резервных копий: его открытие и скачивание запрещены. Сервер запрещает изменения; обычные роли не повышаются до администратора. [Подробности режимов](DEMO.md).

## Установщик

Маршрут `install.php` использует [`includes/installer_view.php`](../includes/installer_view.php) и отдельный движок установки. Поддерживается отдельный HTTPS-сайт в корне домена.

<table width="100%">
<thead>
<tr>
<th width="330" align="left">Шаг</th>
<th width="670" align="left">Состояние интерфейса</th>
</tr>
</thead>
<tbody>
<tr>
<td align="left" valign="top"><code>welcome</code></td>
<td align="left" valign="top">Приветствие и подготовка доступа к хостингу</td>
</tr>
<tr>
<td align="left" valign="top"><code>requirements</code></td>
<td align="left" valign="top">Основные проверки; ошибки и предупреждения; успешные технические проверки в раскрываемом блоке</td>
</tr>
<tr>
<td align="left" valign="top"><code>database</code></td>
<td align="left" valign="top">Доступ к пустой базе; дополнительные параметры хранилища и часового пояса</td>
</tr>
<tr>
<td align="left" valign="top"><code>administrator</code></td>
<td align="left" valign="top">Организация, администратор и необязательный учебный пример</td>
</tr>
<tr>
<td align="left" valign="top"><code>review</code></td>
<td align="left" valign="top">Сводка без паролей и явное подтверждение установки</td>
</tr>
<tr>
<td align="left" valign="top"><code>complete</code></td>
<td align="left" valign="top">Результат и переход ко входу</td>
</tr>
</tbody>
</table>


Дополнительные состояния: ошибки заполнения, недоступная база, неготовый хостинг, заблокированный повторный запуск. Пароли не возвращаются в HTML-сводку. [Инструкция хостинга](INSTALL.md).

## Визуальный каталог и границы покрытия

В [`SCREENSHOTS.md`](SCREENSHOTS.md) опубликованы пять фактических снимков версии 0.2.0 от 08.11.2026: вход на широком и узком экранах, заполненная главная администратора публичной демонстрации, приветствие установщика на широком и узком экранах. Это синтетические данные либо состояние до установки.

Следующие состояния описаны в карте, но **не представлены отдельными изображениями этого каталога**: списки и формы всех семи журналов; архив и печать; административные разделы; кабинеты редактора и наблюдателя после входа; открытый мобильный drawer; диалог календаря; загрузка и версии вложений; пустые выборки; ошибки валидации и доступа; конфликт изменения; остальные шаги установщика. Наличие снимка не является результатом функционального или автоматизированного теста.

Для новых снимков используют только отдельный синтетический стенд. В кадр не включают действительные документы, частные контакты, пароли, cookies и токены. Оригинал связывают с ролью, состоянием, датой и версией; контрольная сумма хранится в [манифесте](../screenshots/0.2.0/manifest.json).

[К обзору продукта](../README.md)
