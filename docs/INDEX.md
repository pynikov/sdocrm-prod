# Документация SDOCRM

[Руководство пользователя](USER_GUIDE.md) — работа с документами SDOCRM.

SDOCRM — устанавливаемый на собственный хостинг документооборот для одной организации: семь журналов, вложения и версии, контроль сроков, личные задачи и архив по годам. Компании используют отдельные установки и базы данных.

[Обзор продукта](../README.md) · [Установка в браузере](../INSTALL.html) · [Версия продукта](../VERSION)

## Для владельца и сотрудников

<table width="100%">
<thead>
<tr>
<th width="330" align="left">Доку<wbr>мент</th>
<th width="670" align="left">Соде<wbr>ржание</th>
</tr>
</thead>
<tbody>
<tr>
<td align="left" valign="top" width="33%"><a href="HOSTING-README.md">Краткая инстру<wbr>кция hosting ZIP</a></td>
<td align="left" valign="top" width="67%">Первые дей<wbr>ствия после распа<wbr>ковки гото<wbr>вого архива</td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><a href="INSTALL.md">Уста<wbr>новка</a></td>
<td align="left" valign="top" width="67%">Тре<wbr>бования Linux/<wbr>PHP/<wbr>My<wbr>SQL,<wbr> подго<wbr>товка домена,<wbr> мастер и собс<wbr>твенный адми<wbr>нистра<wbr>тор</td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><a href="ROLES.md">Роли</a></td>
<td align="left" valign="top" width="67%">Какие опе<wbr>рации досту<wbr>пны наблю<wbr>дателю,<wbr> реда<wbr>ктору и адми<wbr>нистра<wbr>тору; личные задачи и общие доку<wbr>менты</td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><a href="DEMO.md">Демо<wbr>нстра<wbr>ция</a></td>
<td align="left" valign="top" width="67%">Отде<wbr>льные синте<wbr>тиче<wbr>ские данные и огра<wbr>ничения публи<wbr>чного режима</td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><a href="OPERATIONS.md">Эксплу<wbr>атация</a></td>
<td align="left" valign="top" width="67%">Наст<wbr>ройки,<wbr> резе<wbr>рвные копии,<wbr> восста<wbr>новле<wbr>ние и обслу<wbr>живание</td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><a href="ROADMAP.md">План разви<wbr>тия</a></td>
<td align="left" valign="top" width="67%">Напра<wbr>вления сле<wbr>дующих изме<wbr>нений,<wbr> отде<wbr>льно от текущих возмо<wbr>жностей</td>
</tr>
</tbody>
</table>


Основной путь: настройте организацию и справочники, зарегистрируйте документ в нужном журнале, приложите файлы, назначьте исполнителя и срок там, где эти поля предусмотрены. Проверяйте незавершённые входящие на рабочем столе. Год переносит в архив администратор; резервная копия сохраняет данные отдельно от рабочего хранилища.

## Для разработки и сопровождения

<table width="100%">
<thead>
<tr>
<th width="330" align="left">Доку<wbr>мент</th>
<th width="670" align="left">Соде<wbr>ржание</th>
</tr>
</thead>
<tbody>
<tr>
<td align="left" valign="top" width="33%"><a href="STRUCTURE.md">Стру<wbr>ктура</a></td>
<td align="left" valign="top" width="67%">Каждая папка,<wbr> её назна<wbr>чение и точные прямые/реку<wbr>рсивные коли<wbr>чества</td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><a href="FILE_CATALOG.md">Каталог файлов</a></td>
<td align="left" valign="top" width="67%">Назна<wbr>чение каждого файла,<wbr> сгру<wbr>ппи<wbr>рова<wbr>нное по раскры<wbr>ваемым ката<wbr>логам</td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><a href="REPOSITORY_INVENTORY.json">Маши<wbr>нный реестр</a></td>
<td align="left" valign="top" width="67%">Пути,<wbr> типы,<wbr> размеры,<wbr> SHA-<wbr>256 и символы PHP; без само<wbr>ссы<wbr>лочных сумм</td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><a href="UI_MAP.md">Карта инте<wbr>рфейса</a></td>
<td align="left" valign="top" width="67%">Экраны,<wbr> роли,<wbr> состо<wbr>яния и марш<wbr>руты</td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><a href="SCREENSHOTS.md">Реа<wbr>льные экраны</a></td>
<td align="left" valign="top" width="67%">Снимки инте<wbr>рфейса и уста<wbr>новщика из публи<wbr>чной синте<wbr>тиче<wbr>ской демо<wbr>нстра<wbr>ции</td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><a href="DATA_MODEL.md">Модель данных</a></td>
<td align="left" valign="top" width="67%">Все 25 таблиц,<wbr> колонки,<wbr> индексы,<wbr> связи и инва<wbr>рианты жизне<wbr>нного цикла</td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><a href="API.md">HTTP-инте<wbr>рфейсы</a></td>
<td align="left" valign="top" width="67%">Вну<wbr>тренние JSON-марш<wbr>руты,<wbr> формы,<wbr> ска<wbr>чивания,<wbr> CSRF и конфли<wbr>кты</td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><a href="SECURITY.md">Безо<wbr>пасн<wbr>ость</a></td>
<td align="left" valign="top" width="67%">Границы доступа,<wbr> хра<wbr>нение файлов и секре<wbr>тов,<wbr> порядок безо<wbr>пасного сопро<wbr>вожде<wbr>ния</td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><a href="SUPPLY.md">Состав поста<wbr>вки</a></td>
<td align="left" valign="top" width="67%">Что входит в репо<wbr>зиторий и архивы,<wbr> как исклю<wbr>чаются рабочие данные</td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><a href="THIRD_PARTY_GRAPHICS.md">Сто<wbr>ронняя графика</a></td>
<td align="left" valign="top" width="67%">Прои<wbr>схо<wbr>ждение и лице<wbr>нзии лого<wbr>типов техно<wbr>логи<wbr>ческих схем</td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><a href="ATTRIBUTION.md">Авто<wbr>рство и подпись</a></td>
<td align="left" valign="top" width="67%">Про<wbr>верка защи<wbr>щённых байтов и изме<wbr>нение подпи<wbr>санных файлов</td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><a href="RELEASE.md">Про<wbr>цедура выпуска</a></td>
<td align="left" valign="top" width="67%">Сборка,<wbr> подпись и состав source/<wbr>hosting архивов</td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><a href="RELEASE-0.2.0.md">Выпуск 0.2.0</a></td>
<td align="left" valign="top" width="67%">Изме<wbr>нения и границы конкре<wbr>тного выпуска</td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><a href="nginx-location.conf.example">Nginx</a>,<wbr> <a href="apache.conf.example">Apache</a></td>
<td align="left" valign="top" width="67%">Примеры огра<wbr>ничения слу<wbr>жебных ката<wbr>логов и PHP-запуска</td>
</tr>
</tbody>
</table>


## Навигация по исходникам

- [journals/](../journals/) — семь списков и обёртки единой формы; ключ `internal` соответствует SQL-таблице `internal_docs`.
- [includes/document_service.php](../includes/document_service.php) — поля журналов, проверки, транзакции, номера, snapshots, вложения и перенос года.
- [api/](../api/) — личный календарь и быстрое добавление контрагента/исполнителя.
- [admin/](../admin/) — пользователи, справочники, настройки, аудит и резервные копии.
- [includes/installer.php](../includes/installer.php), [includes/install_storage.php](../includes/install_storage.php) — состояния мастера и приватные файлы установки.
- [migrations/](../migrations/) — чистая схема и контролируемое обновление существующей установки.

Технические каталоги описывают текущий репозиторий. Они не переопределяют состав уже опубликованного ZIP и не заменяют подпись авторства. Конфигурация с паролями, базы, вложения, логи, резервные копии и закрытый ключ в репозитории не хранятся.

[Публичная страница: оформление и индексация](PUBLIC_ENTRY.md)
