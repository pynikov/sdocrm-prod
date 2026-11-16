# Документация SDOCRM

[Руководство пользователя](USER_GUIDE.md) — работа с документами SDOCRM.

SDOCRM — устанавливаемый на собственный хостинг документооборот для одной организации: семь журналов, вложения и версии, контроль сроков, личные задачи и архив по годам. Компании используют отдельные установки и базы данных.

[Обзор продукта](../README.md) · [Установка в браузере](../INSTALL.html) · [Версия продукта](../VERSION)

## Для владельца и сотрудников

<table width="100%">
<thead>
<tr>
<th width="330" align="left">Документ</th>
<th width="670" align="left">Содержание</th>
</tr>
</thead>
<tbody>
<tr>
<td align="left" valign="top"><a href="HOSTING-README.md">Краткая инструкция hosting ZIP</a></td>
<td align="left" valign="top">Первые действия после распаковки готового архива</td>
</tr>
<tr>
<td align="left" valign="top"><a href="INSTALL.md">Установка</a></td>
<td align="left" valign="top">Требования Linux/PHP/MySQL, подготовка домена, мастер и собственный администратор</td>
</tr>
<tr>
<td align="left" valign="top"><a href="ROLES.md">Роли</a></td>
<td align="left" valign="top">Какие операции доступны наблюдателю, редактору и администратору; личные задачи и общие документы</td>
</tr>
<tr>
<td align="left" valign="top"><a href="DEMO.md">Демонстрация</a></td>
<td align="left" valign="top">Отдельные синтетические данные и ограничения публичного режима</td>
</tr>
<tr>
<td align="left" valign="top"><a href="OPERATIONS.md">Эксплуатация</a></td>
<td align="left" valign="top">Настройки, резервные копии, восстановление и обслуживание</td>
</tr>
<tr>
<td align="left" valign="top"><a href="ROADMAP.md">План развития</a></td>
<td align="left" valign="top">Направления следующих изменений, отдельно от текущих возможностей</td>
</tr>
</tbody>
</table>


Основной путь: настройте организацию и справочники, зарегистрируйте документ в нужном журнале, приложите файлы, назначьте исполнителя и срок там, где эти поля предусмотрены. Проверяйте незавершённые входящие на рабочем столе. Год переносит в архив администратор; резервная копия сохраняет данные отдельно от рабочего хранилища.

## Для разработки и сопровождения

<table width="100%">
<thead>
<tr>
<th width="330" align="left">Документ</th>
<th width="670" align="left">Содержание</th>
</tr>
</thead>
<tbody>
<tr>
<td align="left" valign="top"><a href="STRUCTURE.md">Структура</a></td>
<td align="left" valign="top">Каждая папка, её назначение и точные прямые/рекурсивные количества</td>
</tr>
<tr>
<td align="left" valign="top"><a href="FILE_CATALOG.md">Каталог файлов</a></td>
<td align="left" valign="top">Назначение каждого файла, сгруппированное по раскрываемым каталогам</td>
</tr>
<tr>
<td align="left" valign="top"><a href="REPOSITORY_INVENTORY.json">Машинный реестр</a></td>
<td align="left" valign="top">Пути, типы, размеры, SHA-256 и символы PHP; без самоссылочных сумм</td>
</tr>
<tr>
<td align="left" valign="top"><a href="UI_MAP.md">Карта интерфейса</a></td>
<td align="left" valign="top">Экраны, роли, состояния и маршруты</td>
</tr>
<tr>
<td align="left" valign="top"><a href="SCREENSHOTS.md">Реальные экраны</a></td>
<td align="left" valign="top">Снимки интерфейса и установщика из публичной синтетической демонстрации</td>
</tr>
<tr>
<td align="left" valign="top"><a href="DATA_MODEL.md">Модель данных</a></td>
<td align="left" valign="top">Все 25 таблиц, колонки, индексы, связи и инварианты жизненного цикла</td>
</tr>
<tr>
<td align="left" valign="top"><a href="API.md">HTTP-интерфейсы</a></td>
<td align="left" valign="top">Внутренние JSON-маршруты, формы, скачивания, CSRF и конфликты</td>
</tr>
<tr>
<td align="left" valign="top"><a href="SECURITY.md">Безопасность</a></td>
<td align="left" valign="top">Границы доступа, хранение файлов и секретов, порядок безопасного сопровождения</td>
</tr>
<tr>
<td align="left" valign="top"><a href="SUPPLY.md">Состав поставки</a></td>
<td align="left" valign="top">Что входит в репозиторий и архивы, как исключаются рабочие данные</td>
</tr>
<tr>
<td align="left" valign="top"><a href="THIRD_PARTY_GRAPHICS.md">Сторонняя графика</a></td>
<td align="left" valign="top">Происхождение и лицензии логотипов технологических схем</td>
</tr>
<tr>
<td align="left" valign="top"><a href="ATTRIBUTION.md">Авторство и подпись</a></td>
<td align="left" valign="top">Проверка защищённых байтов и изменение подписанных файлов</td>
</tr>
<tr>
<td align="left" valign="top"><a href="RELEASE.md">Процедура выпуска</a></td>
<td align="left" valign="top">Сборка, подпись и состав source/hosting архивов</td>
</tr>
<tr>
<td align="left" valign="top"><a href="RELEASE-0.2.0.md">Выпуск 0.2.0</a></td>
<td align="left" valign="top">Изменения и границы конкретного выпуска</td>
</tr>
<tr>
<td align="left" valign="top"><a href="nginx-location.conf.example">Nginx</a>, <a href="apache.conf.example">Apache</a></td>
<td align="left" valign="top">Примеры ограничения служебных каталогов и PHP-запуска</td>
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
