# Документация SDOCRM

[Руководство пользователя](USER_GUIDE.md) — работа с документами SDOCRM.

SDOCRM — устанавливаемый на собственный хостинг документооборот для одной организации: семь журналов, вложения и версии, контроль сроков, личные задачи и архив по годам. Компании используют отдельные установки и базы данных.

[Обзор продукта](../README.md) · [Установка в браузере](../INSTALL.html) · [Версия продукта](../VERSION)

## Для владельца и сотрудников

<table width="100%">
<thead>
<tr>
<th width="330" align="left">Доку&shy;мент</th>
<th width="670" align="left">Соде&shy;ржание</th>
</tr>
</thead>
<tbody>
<tr>
<td align="left" valign="top" width="33%"><a href="HOSTING-README.md">Краткая инстру&shy;кция hosting ZIP</a></td>
<td align="left" valign="top" width="67%">Первые дей&shy;ствия после распа&shy;ковки гото&shy;вого архива</td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><a href="INSTALL.md">Уста&shy;новка</a></td>
<td align="left" valign="top" width="67%">Тре&shy;бования Linux/PHP/MySQL, подго&shy;товка домена, мастер и собс&shy;твенный адми&shy;нистра&shy;тор</td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><a href="ROLES.md">Роли</a></td>
<td align="left" valign="top" width="67%">Какие опе&shy;рации досту&shy;пны наблю&shy;дателю, реда&shy;ктору и адми&shy;нистра&shy;тору; личные задачи и общие доку&shy;менты</td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><a href="DEMO.md">Демо&shy;нстра&shy;ция</a></td>
<td align="left" valign="top" width="67%">Отде&shy;льные синте&shy;тиче&shy;ские данные и огра&shy;ничения публи&shy;чного режима</td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><a href="OPERATIONS.md">Эксплу&shy;атация</a></td>
<td align="left" valign="top" width="67%">Наст&shy;ройки, резе&shy;рвные копии, восста&shy;новле&shy;ние и обслу&shy;живание</td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><a href="ROADMAP.md">План разви&shy;тия</a></td>
<td align="left" valign="top" width="67%">Напра&shy;вления сле&shy;дующих изме&shy;нений, отде&shy;льно от текущих возмо&shy;жностей</td>
</tr>
</tbody>
</table>


Основной путь: настройте организацию и справочники, зарегистрируйте документ в нужном журнале, приложите файлы, назначьте исполнителя и срок там, где эти поля предусмотрены. Проверяйте незавершённые входящие на рабочем столе. Год переносит в архив администратор; резервная копия сохраняет данные отдельно от рабочего хранилища.

## Для разработки и сопровождения

<table width="100%">
<thead>
<tr>
<th width="330" align="left">Доку&shy;мент</th>
<th width="670" align="left">Соде&shy;ржание</th>
</tr>
</thead>
<tbody>
<tr>
<td align="left" valign="top" width="33%"><a href="STRUCTURE.md">Стру&shy;ктура</a></td>
<td align="left" valign="top" width="67%">Каждая папка, её назна&shy;чение и точные прямые/реку&shy;рсивные коли&shy;чества</td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><a href="FILE_CATALOG.md">Каталог файлов</a></td>
<td align="left" valign="top" width="67%">Назна&shy;чение каждого файла, сгру&shy;ппи&shy;рова&shy;нное по раскры&shy;ваемым ката&shy;логам</td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><a href="REPOSITORY_INVENTORY.json">Маши&shy;нный реестр</a></td>
<td align="left" valign="top" width="67%">Пути, типы, размеры, SHA-256 и символы PHP; без само&shy;ссы&shy;лочных сумм</td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><a href="UI_MAP.md">Карта инте&shy;рфейса</a></td>
<td align="left" valign="top" width="67%">Экраны, роли, состо&shy;яния и марш&shy;руты</td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><a href="SCREENSHOTS.md">Реа&shy;льные экраны</a></td>
<td align="left" valign="top" width="67%">Снимки инте&shy;рфейса и уста&shy;новщика из публи&shy;чной синте&shy;тиче&shy;ской демо&shy;нстра&shy;ции</td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><a href="DATA_MODEL.md">Модель данных</a></td>
<td align="left" valign="top" width="67%">Все 25 таблиц, колонки, индексы, связи и инва&shy;рианты жизне&shy;нного цикла</td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><a href="API.md">HTTP-инте&shy;рфейсы</a></td>
<td align="left" valign="top" width="67%">Вну&shy;тренние JSON-марш&shy;руты, формы, ска&shy;чивания, CSRF и конфли&shy;кты</td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><a href="SECURITY.md">Безо&shy;пасн&shy;ость</a></td>
<td align="left" valign="top" width="67%">Границы доступа, хра&shy;нение файлов и секре&shy;тов, порядок безо&shy;пасного сопро&shy;вожде&shy;ния</td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><a href="SUPPLY.md">Состав поста&shy;вки</a></td>
<td align="left" valign="top" width="67%">Что входит в репо&shy;зиторий и архивы, как исклю&shy;чаются рабочие данные</td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><a href="THIRD_PARTY_GRAPHICS.md">Сто&shy;ронняя графика</a></td>
<td align="left" valign="top" width="67%">Прои&shy;схо&shy;ждение и лице&shy;нзии лого&shy;типов техно&shy;логи&shy;ческих схем</td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><a href="ATTRIBUTION.md">Авто&shy;рство и подпись</a></td>
<td align="left" valign="top" width="67%">Про&shy;верка защи&shy;щённых байтов и изме&shy;нение подпи&shy;санных файлов</td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><a href="RELEASE.md">Про&shy;цедура выпуска</a></td>
<td align="left" valign="top" width="67%">Сборка, подпись и состав source/hosting архивов</td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><a href="RELEASE-0.2.0.md">Выпуск 0.2.0</a></td>
<td align="left" valign="top" width="67%">Изме&shy;нения и границы конкре&shy;тного выпуска</td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><a href="nginx-location.conf.example">Nginx</a>, <a href="apache.conf.example">Apache</a></td>
<td align="left" valign="top" width="67%">Примеры огра&shy;ничения слу&shy;жебных ката&shy;логов и PHP-запуска</td>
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
