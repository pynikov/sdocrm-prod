# Внутренние HTTP-интерфейсы

[Документация](INDEX.md) · [Роли](ROLES.md) · [Модель данных](DATA_MODEL.md)

SDOCRM обслуживает собственный браузерный интерфейс. Перечисленные обработчики не являются версионированным внешним REST API: нет API-ключей, OAuth, вебхуков или обещания совместимости для сторонних клиентов. URL ниже относятся к отдельной установке в корне домена.

## Сессия и защита запросов

После входа браузер использует сессионную cookie. Текущая роль и токен сверяются с `users`; обычная установка заменяет токен при новом входе. Для изменяющих запросов нужен CSRF-токен текущей сессии: заголовок `X-CSRF-Token`, поле `_csrf` либо совместимое `csrf_token`. Токен выдаёт HTML интерфейса (`csrfField()` и meta `csrf-token`); отдельного маршрута получения токена нет.

Общая защита в [includes/security.php](../includes/security.php) действует до обработчиков через [db.php](../db.php). Она запрещает массивы в обычных GET/POST-параметрах и удаление через GET. В публичной демонстрации изменяющие бизнес-запросы запрещены независимо от выбранной роли. Транзакционная повторная проверка актёра не позволяет завершить ожидающую запись после отзыва сессии или понижения роли.

Общие JSON-ошибки имеют вид `{"success":false,"error":"...","message":"..."}`. Календарь использует собственный ответ `{"error":"..."}`. Сообщения предназначены для человека; клиенту следует ориентироваться на HTTP-статус. JSON-ответы не проходят через HTML-оболочку страницы.

<table width="100%">
<thead>
<tr>
<th width="330" align="left">Код</th>
<th width="670" align="left">Зна<wbr>чение</th>
</tr>
</thead>
<tbody>
<tr>
<td align="right" valign="top" width="33%">200</td>
<td align="left" valign="top" width="67%">Чтение или успе<wbr>шное изме<wbr>нение</td>
</tr>
<tr>
<td align="right" valign="top" width="33%">201</td>
<td align="left" valign="top" width="67%">Создана задача или запись спра<wbr>вочника</td>
</tr>
<tr>
<td align="right" valign="top" width="33%">400</td>
<td align="left" valign="top" width="67%">Повре<wbr>ждённый JSON,<wbr> стру<wbr>ктура или неи<wbr>зве<wbr>стный иде<wbr>нти<wbr>фикатор журнала</td>
</tr>
<tr>
<td align="right" valign="top" width="33%">401</td>
<td align="left" valign="top" width="67%">Нет дей<wbr>ству<wbr>ющей сессии для JSON API</td>
</tr>
<tr>
<td align="right" valign="top" width="33%">403</td>
<td align="left" valign="top" width="67%">Недо<wbr>ста<wbr>точная роль,<wbr> неве<wbr>рный CSRF или запрет демо<wbr>нстра<wbr>ции</td>
</tr>
<tr>
<td align="right" valign="top" width="33%">404</td>
<td align="left" valign="top" width="67%">Нет досту<wbr>пной задачи,<wbr> вло<wbr>жения или резе<wbr>рвной копии</td>
</tr>
<tr>
<td align="right" valign="top" width="33%">405</td>
<td align="left" valign="top" width="67%">Непо<wbr>дде<wbr>ржи<wbr>ваемый метод</td>
</tr>
<tr>
<td align="right" valign="top" width="33%">409</td>
<td align="left" valign="top" width="67%">Уста<wbr>ревшая revis<wbr>ion,<wbr> дубли<wbr>кат либо недо<wbr>ступное пустое вло<wbr>жение</td>
</tr>
<tr>
<td align="right" valign="top" width="33%">413</td>
<td align="left" valign="top" width="67%">JSON кале<wbr>ндаря больше65536 байт</td>
</tr>
<tr>
<td align="right" valign="top" width="33%">422</td>
<td align="left" valign="top" width="67%">Ошибка про<wbr>верки входных зна<wbr>чений</td>
</tr>
<tr>
<td align="right" valign="top" width="33%">429</td>
<td align="left" valign="top" width="67%">Огра<wbr>ничение попыток входа в демо<wbr>нстра<wbr>цию</td>
</tr>
<tr>
<td align="right" valign="top" width="33%">500</td>
<td align="left" valign="top" width="67%">Ошибка выпо<wbr>лнения опе<wbr>рации</td>
</tr>
<tr>
<td align="right" valign="top" width="33%">503</td>
<td align="left" valign="top" width="67%">Недо<wbr>ступная БД,<wbr> неза<wbr>вершё<wbr>нная уста<wbr>новка,<wbr> непо<wbr>дтве<wbr>рждё<wbr>нная демо<wbr>нстра<wbr>ция или выпуск</td>
</tr>
</tbody>
</table>


## Личный календарь — `/api/calendar.php`

Исходник: [api/calendar.php](../api/calendar.php). Доступен всем трём вошедшим ролям; видны и изменяются только задачи собственного пользователя. Чужой `id` возвращает404. Сроки задач не связаны автоматически со сроками исполнения документов.

### Чтение месяца

`GET /api/calendar.php?year=2026&month=11`

`year` необязателен,1900–2100, по умолчанию текущий год; `month` необязателен,1–12, по умолчанию текущий месяц. Возвращаются задачи от первого числа включительно до первого числа следующего месяца, отсортированные по `task_date,id`.

```json
{"tasks":[{"id":12,"task_date":"2026-11-08","title":"Подготовить ответ","description":"Проверить приложения","revision":"<непрозрачный токен>"}]}
```

`revision` — HMAC текущих значений и владельца с CSRF-токеном сессии. Его надо сохранять из свежего ответа, а не вычислять самостоятельно. Числовые значения прочитанных строк могут сериализоваться как строки в зависимости от PDO; не полагайтесь на единый числовой тип `id` во всех ответах.

### Создание

`POST`, тело JSON, заголовки `Content-Type: application/json` и `X-CSRF-Token`.

```json
{"task_date":"2026-11-09","title":"Подготовить ответ","description":"Проверить приложения"}
```

`task_date` — существующая ISO-дата1900-01-01…2100-12-31; `title` после trim содержит1–255 символов; `description` необязателен, до10000 символов. Тело не больше65536 байт. Ответ201: `{"success":true,"id":12,"revision":"..."}`.

### Изменение и удаление

`PUT` передаёт `id`, свежую `revision` и все поля задачи (`task_date,title,description`). Частичного PATCH нет. `DELETE` передаёт `{"id":12,"revision":"..."}`. Успешное изменение возвращает200 с `success,id,revision`; удаление — `{"success":true}`.

Для PUT/DELETE задача блокируется `FOR UPDATE`. Если содержимое уже изменено,409 сохраняет актуальную задачу: клиент должен перечитать месяц и предложить пользователю сравнить изменения. Клиент календаря защищает интерфейс от поздних ответов устаревшего запроса месяца.

## Быстрое добавление в справочники

<table width="100%">
<thead>
<tr>
<th align="left" width="190">Маршрут</th>
<th align="left" width="170">Минимальная роль</th>
<th align="left" width="250">Поля формы</th>
<th align="left" width="390">Ответ201</th>
</tr>
</thead>
<tbody>
<tr>
<td align="left" valign="top"><code>POST /api/add_counterparty.php</code></td>
<td align="left" valign="top">editor</td>
<td align="left" valign="top"><code>name</code>1–255 символов; <code>contact_info</code> необязателен, до60000 байт</td>
<td align="left" valign="top"><code>success,id,name,message</code></td>
</tr>
<tr>
<td align="left" valign="top"><code>POST /api/add_responsible.php</code></td>
<td align="left" valign="top">editor</td>
<td align="left" valign="top"><code>name</code>1–100 символов; <code>position</code> до255 символов; <code>contact_info</code> до60000 байт; <code>status</code>: <code>active</code> или <code>inactive</code>, по умолчанию <code>active</code></td>
<td align="left" valign="top"><code>success,id,name,message</code></td>
</tr>
</tbody>
</table>


Тело — обычные поля формы (например `application/x-www-form-urlencoded`), не JSON. Поле CSRF обязательно. Совпадающее имя возвращает409; сравнение подчиняется collation БД. Быстрое добавление контрагента не принимает ИНН: его редактируют через административную форму. Операции записываются в аудит. Полного CRUD справочников через JSON нет.

## Проверка номера — `/journals/check_number.php`

`POST` обычной формы, любая действующая роль, CSRF обязателен.

<table width="100%">
<thead>
<tr>
<th width="330" align="left">Поле</th>
<th width="670" align="left">Зна<wbr>чение</th>
</tr>
</thead>
<tbody>
<tr>
<td align="left" valign="top" width="33%"><code>journal</code></td>
<td align="left" valign="top" width="67%"><code>appeals</code>,<wbr> <code>incom<wbr>ing</code>,<wbr> <code>incom<wbr>ing_<wbr>dtszn</code>,<wbr> <code>inter<wbr>nal</code>,<wbr> <code>outgo<wbr>ing</code>,<wbr> <code>corre<wbr>spond<wbr>ence</code>,<wbr> <code>orders</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>year</code></td>
<td align="left" valign="top" width="67%">1901–2155</td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>reg_no</code></td>
<td align="left" valign="top" width="67%">Нео<wbr>бяза<wbr>тельная строка до50 симво<wbr>лов</td>
</tr>
</tbody>
</table>


Ответ: `{"exists":false,"suggested_next":23}`. Поиск учитывает активную таблицу и соответствующий архив. Для предложения следующего номера учитываются только полностью цифровые номера; при достижении2147483647 возвращается `null`. Проверка предварительная: фактическое сохранение повторяет проверку под блокировкой, чтобы параллельные клиенты не создали одинаковый номер/год. `internal` — ключ маршрута; SQL-таблица называется `internal_docs`.

## Вложения — `/journals/download.php`

`GET` или `HEAD`, любая вошедшая роль. Параметры: положительный `id` вложения и стабильный `journal` из списка выше. Проверяется принадлежность вложения журналу, существование родительского документа в активной таблице или архиве и разрешённый приватный путь файла.

Успех возвращает `application/octet-stream`, `Content-Disposition: attachment`, UTF-8 имя исходного файла, `Content-Length` и `Cache-Control: private, no-store`. HEAD не передаёт содержимое, но проходит те же проверки и аудит скачивания. Пустой файл возвращает409 с предложением повторно загрузить оригинал; отсутствующий —404. URL не содержит путь приватного хранилища.

Загрузка файлов выполняется multipart-формой конкретного журнала, а не самостоятельным upload API. Лимиты:20 файлов,20 МиБ каждый,24 МиБ суммарно; PHP `max_file_uploads` рекомендуют30, чтобы приложение обнаруживало превышение пакета. Повтор исходного имени добавляет версию, прежняя остаётся доступной.

## Резервная копия — `/admin/download.php`

`GET` или `HEAD`, только admin. Параметр `file` — разрешённое basename резервной копии (`documents_backup_…zip`, `db_backup_…sql`, `files_backup_…zip`; поддерживаются и прежние допустимые имена). Произвольный путь не принимается. Файл выдаётся вложением и остаётся на сервере после скачивания; действие регистрируется в аудите. Создание копии выполняет POST административной HTML-формы, не JSON API.

## Публичный архив программы — `/download-release.php`

`GET` или `HEAD`, только на установке с подтверждённым `SDO_PUBLIC_DEMO`. Пользовательская установка возвращает404. Указанный оператором ZIP находится вне webroot, имеет допустимое имя версии и проверяется по настроенному SHA-256 перед выдачей. Ответ — `application/zip`, имя hosting-архива и `X-Release-SHA256`; путь сервера и секреты не раскрываются. При нарушении целостности —503.

## Остальные HTML-маршруты

Списки `journals/*_list.php` принимают GET-фильтры, пагинацию и `print`; формы `journals/*_form.php` — multipart POST с CSRF и `snapshot`. Они возвращают HTML/перенаправления, а не стабильный JSON-контракт. Удаление документа — POST `delete` в соответствующий список; удаление версии — POST `delete_attachment` в форму. Архивирование/восстановление года — POST `archive.php`, admin. Установщик имеет собственную сессию и CSRF; его внутренние действия не предназначены для внешней интеграции.
