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
<th width="250" align="left">Марш&shy;руты</th>
<th width="500" align="left">Соде&shy;ржание</th>
</tr>
</thead>
<tbody>
<tr>
<td align="left" valign="top" width="25%">Обзор</td>
<td align="left" valign="top" width="25%"><a href="../admin/index.php" title="admin/index.php">index</a></td>
<td align="left" valign="top" width="50%">Пере&shy;ходы к упра&shy;влению систе&shy;мой</td>
</tr>
<tr>
<td align="left" valign="top" width="25%">Поль&shy;зова&shy;тели</td>
<td align="left" valign="top" width="25%"><a href="../admin/users.php" title="admin/users.php">users</a>, <a href="../admin/user_form.php" title="admin/user_form.php">user_form</a></td>
<td align="left" valign="top" width="50%">Учётные записи, роли и состо&shy;яние доступа</td>
</tr>
<tr>
<td align="left" valign="top" width="25%">Контра&shy;генты</td>
<td align="left" valign="top" width="25%"><a href="../admin/counterparties.php" title="admin/counterparties.php">count…es</a>, <a href="../admin/counterparty_form.php" title="admin/counterparty_form.php">count…rm</a></td>
<td align="left" valign="top" width="50%">Список и карто&shy;чка контра&shy;гента</td>
</tr>
<tr>
<td align="left" valign="top" width="25%">Испо&shy;лнители</td>
<td align="left" valign="top" width="25%"><a href="../admin/responsibles.php" title="admin/responsibles.php">respo…es</a>, <a href="../admin/responsible_form.php" title="admin/responsible_form.php">respo…rm</a></td>
<td align="left" valign="top" width="50%">Список и карто&shy;чка испо&shy;лнителя</td>
</tr>
<tr>
<td align="left" valign="top" width="25%">Статусы</td>
<td align="left" valign="top" width="25%"><a href="../admin/statuses.php" title="admin/statuses.php">statuses</a></td>
<td align="left" valign="top" width="50%">Назва&shy;ния, цвета и признак заве&shy;ршения; защита от уста&shy;ревшего изме&shy;нения</td>
</tr>
<tr>
<td align="left" valign="top" width="25%">Наст&shy;ройки</td>
<td align="left" valign="top" width="25%"><a href="../admin/settings.php" title="admin/settings.php">settings</a></td>
<td align="left" valign="top" width="50%">Орга&shy;низация, подписи журна&shy;лов, меню, конта&shy;кты и размер стра&shy;ницы</td>
</tr>
<tr>
<td align="left" valign="top" width="25%">Журнал дей&shy;ствий</td>
<td align="left" valign="top" width="25%"><a href="../admin/audit_log.php" title="admin/audit_log.php">audit_log</a></td>
<td align="left" valign="top" width="50%">Фильтры событий и раскры&shy;ваемые подро&shy;бности</td>
</tr>
<tr>
<td align="left" valign="top" width="25%">Резе&shy;рвные копии</td>
<td align="left" valign="top" width="25%"><a href="../admin/backup.php" title="admin/backup.php">backup</a>, <a href="../admin/download.php" title="admin/download.php">download</a></td>
<td align="left" valign="top" width="50%">Созда&shy;ние и полу&shy;чение копий по адми&shy;нистра&shy;тивным правам</td>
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
<th width="670" align="left">Состо&shy;яние инте&shy;рфейса</th>
</tr>
</thead>
<tbody>
<tr>
<td align="left" valign="top" width="33%"><code>welcome</code></td>
<td align="left" valign="top" width="67%">При&shy;ветс&shy;твие и подго&shy;товка доступа к хости&shy;нгу</td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>requirements</code></td>
<td align="left" valign="top" width="67%">Осно&shy;вные про&shy;верки; ошибки и пре&shy;дупре&shy;ждения; успе&shy;шные техни&shy;ческие про&shy;верки в раскры&shy;ваемом блоке</td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>database</code></td>
<td align="left" valign="top" width="67%">Доступ к пустой базе; допо&shy;лни&shy;тельные пара&shy;метры хра&shy;нилища и часо&shy;вого пояса</td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>administrator</code></td>
<td align="left" valign="top" width="67%">Орга&shy;низация, адми&shy;нистра&shy;тор и нео&shy;бяза&shy;тельный учебный пример</td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>review</code></td>
<td align="left" valign="top" width="67%">Сводка без паролей и явное подтве&shy;рждение уста&shy;новки</td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>complete</code></td>
<td align="left" valign="top" width="67%">Резу&shy;льтат и переход ко входу</td>
</tr>
</tbody>
</table>


Дополнительные состояния: ошибки заполнения, недоступная база, неготовый хостинг, заблокированный повторный запуск. Пароли не возвращаются в HTML-сводку. [Инструкция хостинга](INSTALL.md).

## Визуальный каталог и границы покрытия

В [`SCREENSHOTS.md`](SCREENSHOTS.md) опубликованы пять фактических снимков версии 0.2.0 от 08.11.2026: вход на широком и узком экранах, заполненная главная администратора публичной демонстрации, приветствие установщика на широком и узком экранах. Это синтетические данные либо состояние до установки.

Следующие состояния описаны в карте, но **не представлены отдельными изображениями этого каталога**: списки и формы всех семи журналов; архив и печать; административные разделы; кабинеты редактора и наблюдателя после входа; открытый мобильный drawer; диалог календаря; загрузка и версии вложений; пустые выборки; ошибки валидации и доступа; конфликт изменения; остальные шаги установщика. Наличие снимка не является результатом функционального или автоматизированного теста.

Для новых снимков используют только отдельный синтетический стенд. В кадр не включают действительные документы, частные контакты, пароли, cookies и токены. Оригинал связывают с ролью, состоянием, датой и версией; контрольная сумма хранится в [манифесте](../screenshots/0.2.0/manifest.json).

[К обзору продукта](../README.md)
