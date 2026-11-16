# Модель данных

[Документация](INDEX.md) · [HTTP-интерфейсы](API.md) · [Роли](ROLES.md)

Одна организация работает в отдельной MySQL 8 / InnoDB базе. Исходная [schema.sql](../migrations/schema.sql) создаёт 25 таблиц: семь активных журналов, семь архивов и 11 служебных таблиц. Данные организации, аккаунты и пароли в SQL-схему не включены. Используются utf8mb4 и collation MySQL 8; MariaDB не заявлена поддерживаемой платформой.

## Журналы и стабильные ключи

<table width="100%">
<thead>
<tr>
<th align="left">Ключ маршрута и вложений</th>
<th align="left">Активная таблица</th>
<th align="left">Архив</th>
<th align="left">Главная дата</th>
<th align="left">Особые поля</th>
</tr>
</thead>
<tbody>
<tr>
<td align="left" valign="top">appeals</td>
<td align="left" valign="top">appeals</td>
<td align="left" valign="top">appeals_archive</td>
<td align="left" valign="top">reg_date</td>
<td align="left" valign="top">applicant_info, resolution, execution_note, status_id</td>
</tr>
<tr>
<td align="left" valign="top">incoming</td>
<td align="left" valign="top">incoming</td>
<td align="left" valign="top">incoming_archive</td>
<td align="left" valign="top">reg_date</td>
<td align="left" valign="top">counterparty_id, ext_number, ext_date, responsible_id, due_date, execution_note, status_id</td>
</tr>
<tr>
<td align="left" valign="top">incoming_dtszn</td>
<td align="left" valign="top">incoming_dtszn</td>
<td align="left" valign="top">incoming_dtszn_archive</td>
<td align="left" valign="top">reg_date</td>
<td align="left" valign="top">Те же поля, что incoming; самостоятельная нумерация</td>
</tr>
<tr>
<td align="left" valign="top">internal</td>
<td align="left" valign="top">internal_docs</td>
<td align="left" valign="top">internal_docs_archive</td>
<td align="left" valign="top">reg_date</td>
<td align="left" valign="top">responsible_id, status_id</td>
</tr>
<tr>
<td align="left" valign="top">outgoing</td>
<td align="left" valign="top">outgoing</td>
<td align="left" valign="top">outgoing_archive</td>
<td align="left" valign="top">reg_date</td>
<td align="left" valign="top">counterparty_id</td>
</tr>
<tr>
<td align="left" valign="top">correspondence</td>
<td align="left" valign="top">correspondence</td>
<td align="left" valign="top">correspondence_archive</td>
<td align="left" valign="top">reg_date</td>
<td align="left" valign="top">counterparty_id</td>
</tr>
<tr>
<td align="left" valign="top">orders</td>
<td align="left" valign="top">orders</td>
<td align="left" valign="top">orders_archive</td>
<td align="left" valign="top">order_date</td>
<td align="left" valign="top">subject вместо content</td>
</tr>
</tbody>
</table>


Названия журналов и меню находятся в `settings`, SQL-имена и ключи остаются стабильными. Переименование «Дополнительных входящих» не переименовывает `incoming_dtszn` и не перемещает файлы.

## Целостность и жизненный цикл

- `id` — технический идентификатор. Создание использует native AUTO_INCREMENT и учитывает старшие ID архивов/вложений под общей блокировкой документов; регистрационный номер не заменяет ID.
- `reg_no` и `year` уникальны по правилам приложения внутри своего журнала с учётом архива. Для appeals номер строковый (буквы, цифры, тире), для остальных — положительный INT до 2147483647. Год: 1901–2155. SQL UNIQUE(reg_no,year) есть только у appeals и appeals_archive; для остальных защиту обеспечивает сервисная блокировка и проверка обеих таблиц.
- При изменении номер и год сохраняются неизменными. Формы передают `snapshot` строки и набора вложений; устаревшая форма не перезаписывает более новую запись.
- Перенос года в архив и возврат выполняются одной транзакцией для семи журналов. Сохраняются ID, номера и метаданные. Коллизия ID либо номера/года прерывает весь перенос. Архивирование текущего/будущего года запрещено; автоматического scheduler нет.
- Архивные таблицы повторяют поля и индексы активных, но схема не задаёт им SQL FOREIGN KEY. Удаление справочников проверяет также архивные ссылки на уровне приложения. Веб-запросы не создают недостающие архивы: их готовит CLI-миграция.
- `attachments.journal,record_id` — полиморфная ссылка на один из семи журналов; SQL FOREIGN KEY к документу отсутствует. Существование родителя проверяется сервисом и скачиванием. Вложение не переименовывается при архивировании документа.
- Версии группируются по `group_id`; новое исходное имя начинает группу, повтор имени документа добавляет следующую `version`. `stored_name` — приватное серверное имя; `orig_name` — имя скачивания. Байты находятся вне webroot в `uploads/<journal>/`, а не в BLOB БД.
- Метаданные документа и файлов фиксируются транзакционно. Созданные файлы удаляются при подтверждённом откате; при потере подтверждения COMMIT сохраняются, чтобы не повредить возможно завершённую операцию. Неподтверждённый исход требует проверки перед повторной отправкой.
- Завершённость определяет `statuses.is_completed`, а не имя статуса. Просрочки относятся к due_date двух входящих журналов; личный календарь независим.
- `created_by`, `updated_by`, `uploaded_by` могут стать NULL после удаления пользователя. В audit_log сохраняются имя/детали действия; у audit_log.user_id нет FOREIGN KEY. Календарь, record_locks и saved_filters имеют ON DELETE CASCADE по владельцу.

## Служебные таблицы

<table width="100%">
<thead>
<tr>
<th width="330" align="left">Таблица</th>
<th width="670" align="left">Назначение</th>
</tr>
</thead>
<tbody>
<tr>
<td align="left" valign="top" width="33%">users</td>
<td align="left" valign="top" width="67%">Логины,<wbr> bcrypt-хеши,<wbr> роль,<wbr> бло<wbr>кировка входа и текущий токен сессии</td>
</tr>
<tr>
<td align="left" valign="top" width="33%">setti<wbr>ngs</td>
<td align="left" valign="top" width="67%">Уни<wbr>кальные ключи наст<wbr>ройки орга<wbr>низации,<wbr> меню,<wbr> журна<wbr>лов и слу<wbr>жебных марке<wbr>ров уста<wbr>новки/мигра<wbr>ции/демо<wbr>нстра<wbr>ции</td>
</tr>
<tr>
<td align="left" valign="top" width="33%">statu<wbr>ses</td>
<td align="left" valign="top" width="67%">Имя,<wbr> цвет и отде<wbr>льная сема<wbr>нтика заве<wbr>ршения доку<wbr>мента</td>
</tr>
<tr>
<td align="left" valign="top" width="33%">respo<wbr>nsibl<wbr>es</td>
<td align="left" valign="top" width="67%">Испо<wbr>лнители с должно<wbr>стью,<wbr> конта<wbr>ктами и active/<wbr>inact<wbr>ive; не тожде<wbr>ственны поль<wbr>зова<wbr>телям</td>
</tr>
<tr>
<td align="left" valign="top" width="33%">count<wbr>erpar<wbr>ties</td>
<td align="left" valign="top" width="67%">Имена,<wbr> конта<wbr>кты и нео<wbr>бяза<wbr>тельный ИНН уча<wbr>стников доку<wbr>менто<wbr>оборота</td>
</tr>
<tr>
<td align="left" valign="top" width="33%">login_<wbr>log</td>
<td align="left" valign="top" width="67%">Успехи/ошибки входа,<wbr> время,<wbr> логин и IP</td>
</tr>
<tr>
<td align="left" valign="top" width="33%">audit_<wbr>log</td>
<td align="left" valign="top" width="67%">Дей<wbr>ствие,<wbr> объект,<wbr> поль<wbr>зова<wbr>тель,<wbr> старые/новые зна<wbr>чения и конт<wbr>екст запроса</td>
</tr>
<tr>
<td align="left" valign="top" width="33%">calen<wbr>dar_<wbr>tasks</td>
<td align="left" valign="top" width="67%">Личные кале<wbr>ндарные задачи вла<wbr>дельца</td>
</tr>
<tr>
<td align="left" valign="top" width="33%">record_<wbr>locks</td>
<td align="left" valign="top" width="67%">Совме<wbr>стимая таблица бло<wbr>кировок записей; текущая защита конку<wbr>риру<wbr>ющего сохра<wbr>нения испо<wbr>льзует snaps<wbr>hots и named lock,<wbr> а не обе<wbr>щание live-бло<wbr>кировки реда<wbr>ктора</td>
</tr>
<tr>
<td align="left" valign="top" width="33%">saved_<wbr>filters</td>
<td align="left" valign="top" width="67%">Личные сохра<wbr>нённые кри<wbr>терии фильтра обра<wbr>щений в JSON-тексте</td>
</tr>
<tr>
<td align="left" valign="top" width="33%">attac<wbr>hment<wbr>s</td>
<td align="left" valign="top" width="67%">Мета<wbr>данные,<wbr> версии и связь при<wbr>ватного файла с доку<wbr>ментом</td>
</tr>
</tbody>
</table>


## Даты и настройки соединения

Пользовательские даты документов — DATE, даты событий — DATETIME либо TIMESTAMP согласно полям ниже. Строгий преобразователь принимает ISO и ДД.ММ.ГГГГ; невозможные даты не нормализуются. Часовой пояс задаёт внешняя конфигурация, PDO получает текущий offset того же пояса. SQL backup экспортирует TIMESTAMP в UTC и объявляет timezone/sql_mode в дампе, затем восстанавливает контекст соединения. `settings` кешируется только в пределах текущего запроса, без общего кеша разных компаний.

## Поля, индексы и SQL-связи

Ниже приведены все колонки из поставляемой схемы. SQL-определение сохраняет тип, NULL, DEFAULT и AUTO_INCREMENT; ограничения приводятся отдельно. Реальная обновлённая БД может содержать прежние дополнительные таблицы, которые не входят в чистую схему и не становятся функциями продукта.

<details>
<summary><strong>users</strong> — 8 полей</summary>

<table width="100%">
<thead>
<tr>
<th width="330" align="left">Поле</th>
<th width="670" align="left">SQL-опре<wbr>деление</th>
</tr>
</thead>
<tbody>
<tr>
<td align="left" valign="top" width="33%"><code>id</code></td>
<td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_<wbr>INCRE<wbr>MENT</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>usern<wbr>ame</code></td>
<td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>50) NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>passw<wbr>ord</code></td>
<td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>255) NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>name</code></td>
<td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>100) NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>role</code></td>
<td align="left" valign="top" width="67%"><code>enum<wbr>(<wbr>'admin',<wbr>'editor',<wbr>'obser<wbr>ver') NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>failed_<wbr>attem<wbr>pts</code></td>
<td align="left" valign="top" width="67%"><code>int DEFAULT '0'</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>locked_<wbr>until</code></td>
<td align="left" valign="top" width="67%"><code>datet<wbr>ime DEFAULT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>sessi<wbr>on_<wbr>token</code></td>
<td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>64) DEFAULT NULL</code></td>
</tr>
</tbody>
</table>


Индексы и ограничения:

```sql
PRIMARY KEY (`id`)
UNIQUE KEY `username` (`username`)
```

InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci.

</details>

<details>
<summary><strong>settings</strong> — 5 полей</summary>

<table width="100%">
<thead>
<tr>
<th width="330" align="left">Поле</th>
<th width="670" align="left">SQL-опре<wbr>деление</th>
</tr>
</thead>
<tbody>
<tr>
<td align="left" valign="top" width="33%"><code>id</code></td>
<td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_<wbr>INCRE<wbr>MENT</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>setti<wbr>ng_<wbr>key</code></td>
<td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>100) CHARA<wbr>CTER SET utf8mb4 COLLATE utf8m<wbr>b4_<wbr>unico<wbr>de_<wbr>ci NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>setti<wbr>ng_<wbr>value</code></td>
<td align="left" valign="top" width="67%"><code>text CHARA<wbr>CTER SET utf8mb4 COLLATE utf8m<wbr>b4_<wbr>unico<wbr>de_<wbr>ci</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>creat<wbr>ed_<wbr>at</code></td>
<td align="left" valign="top" width="67%"><code>times<wbr>tamp NULL DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>updat<wbr>ed_<wbr>at</code></td>
<td align="left" valign="top" width="67%"><code>times<wbr>tamp NULL DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP ON UPDATE CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td>
</tr>
</tbody>
</table>


Индексы и ограничения:

```sql
PRIMARY KEY (`id`)
UNIQUE KEY `setting_key` (`setting_key`)
```

InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci.

</details>

<details>
<summary><strong>statuses</strong> — 4 поля</summary>

<table width="100%">
<thead>
<tr>
<th width="330" align="left">Поле</th>
<th width="670" align="left">SQL-опре<wbr>деление</th>
</tr>
</thead>
<tbody>
<tr>
<td align="left" valign="top" width="33%"><code>id</code></td>
<td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_<wbr>INCRE<wbr>MENT</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>name</code></td>
<td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>50) NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>color</code></td>
<td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>20) NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>is_<wbr>compl<wbr>eted</code></td>
<td align="left" valign="top" width="67%"><code>tinyint<wbr>(<wbr>1) NOT NULL DEFAULT '0'</code></td>
</tr>
</tbody>
</table>


Индексы и ограничения:

```sql
PRIMARY KEY (`id`)
UNIQUE KEY `name` (`name`)
```

InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci.

</details>

<details>
<summary><strong>responsibles</strong> — 5 полей</summary>

<table width="100%">
<thead>
<tr>
<th width="330" align="left">Поле</th>
<th width="670" align="left">SQL-опре<wbr>деление</th>
</tr>
</thead>
<tbody>
<tr>
<td align="left" valign="top" width="33%"><code>id</code></td>
<td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_<wbr>INCRE<wbr>MENT</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>name</code></td>
<td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>100) NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>posit<wbr>ion</code></td>
<td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>255) DEFAULT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>conta<wbr>ct_<wbr>info</code></td>
<td align="left" valign="top" width="67%"><code>text</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>status</code></td>
<td align="left" valign="top" width="67%"><code>enum<wbr>(<wbr>'active',<wbr>'inact<wbr>ive') DEFAULT 'active'</code></td>
</tr>
</tbody>
</table>


Индексы и ограничения:

```sql
PRIMARY KEY (`id`)
UNIQUE KEY `name` (`name`)
```

InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci.

</details>

<details>
<summary><strong>counterparties</strong> — 5 полей</summary>

<table width="100%">
<thead>
<tr>
<th width="330" align="left">Поле</th>
<th width="670" align="left">SQL-опре<wbr>деление</th>
</tr>
</thead>
<tbody>
<tr>
<td align="left" valign="top" width="33%"><code>id</code></td>
<td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_<wbr>INCRE<wbr>MENT</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>name</code></td>
<td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>255) NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>conta<wbr>ct_<wbr>info</code></td>
<td align="left" valign="top" width="67%"><code>text</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>inn</code></td>
<td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>16) DEFAULT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>creat<wbr>ed_<wbr>at</code></td>
<td align="left" valign="top" width="67%"><code>times<wbr>tamp NULL DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td>
</tr>
</tbody>
</table>


Индексы и ограничения:

```sql
PRIMARY KEY (`id`)
UNIQUE KEY `name` (`name`)
```

InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci.

</details>

<details>
<summary><strong>login_log</strong> — 6 полей</summary>

<table width="100%">
<thead>
<tr>
<th width="330" align="left">Поле</th>
<th width="670" align="left">SQL-опре<wbr>деление</th>
</tr>
</thead>
<tbody>
<tr>
<td align="left" valign="top" width="33%"><code>id</code></td>
<td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_<wbr>INCRE<wbr>MENT</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>user_<wbr>id</code></td>
<td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>usern<wbr>ame</code></td>
<td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>50) DEFAULT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>login_<wbr>time</code></td>
<td align="left" valign="top" width="67%"><code>datet<wbr>ime NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>success</code></td>
<td align="left" valign="top" width="67%"><code>tinyint<wbr>(<wbr>1) NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>ip_<wbr>address</code></td>
<td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>45) NOT NULL</code></td>
</tr>
</tbody>
</table>


Индексы и ограничения:

```sql
PRIMARY KEY (`id`)
KEY `user_id` (`user_id`)
CONSTRAINT `login_log_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
```

InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci.

</details>

<details>
<summary><strong>audit_log</strong> — 11 полей</summary>

<table width="100%">
<thead>
<tr>
<th width="330" align="left">Поле</th>
<th width="670" align="left">SQL-опре<wbr>деление</th>
</tr>
</thead>
<tbody>
<tr>
<td align="left" valign="top" width="33%"><code>id</code></td>
<td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_<wbr>INCRE<wbr>MENT</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>user_<wbr>id</code></td>
<td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>usern<wbr>ame</code></td>
<td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>100) CHARA<wbr>CTER SET utf8mb4 COLLATE utf8m<wbr>b4_<wbr>unico<wbr>de_<wbr>ci DEFAULT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>action</code></td>
<td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>255) CHARA<wbr>CTER SET utf8mb4 COLLATE utf8m<wbr>b4_<wbr>unico<wbr>de_<wbr>ci NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>table_<wbr>name</code></td>
<td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>100) CHARA<wbr>CTER SET utf8mb4 COLLATE utf8m<wbr>b4_<wbr>unico<wbr>de_<wbr>ci DEFAULT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>record_<wbr>id</code></td>
<td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>old_<wbr>values</code></td>
<td align="left" valign="top" width="67%"><code>text CHARA<wbr>CTER SET utf8mb4 COLLATE utf8m<wbr>b4_<wbr>unico<wbr>de_<wbr>ci</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>new_<wbr>values</code></td>
<td align="left" valign="top" width="67%"><code>text CHARA<wbr>CTER SET utf8mb4 COLLATE utf8m<wbr>b4_<wbr>unico<wbr>de_<wbr>ci</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>ip_<wbr>address</code></td>
<td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>45) CHARA<wbr>CTER SET utf8mb4 COLLATE utf8m<wbr>b4_<wbr>unico<wbr>de_<wbr>ci DEFAULT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>user_<wbr>agent</code></td>
<td align="left" valign="top" width="67%"><code>text CHARA<wbr>CTER SET utf8mb4 COLLATE utf8m<wbr>b4_<wbr>unico<wbr>de_<wbr>ci</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>creat<wbr>ed_<wbr>at</code></td>
<td align="left" valign="top" width="67%"><code>times<wbr>tamp NULL DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td>
</tr>
</tbody>
</table>


Индексы и ограничения:

```sql
PRIMARY KEY (`id`)
KEY `idx_created_at` (`created_at`)
KEY `idx_user_id` (`user_id`)
KEY `idx_action` (`action`)
KEY `idx_table_name` (`table_name`)
```

InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci.

</details>

<details>
<summary><strong>calendar_tasks</strong> — 7 полей</summary>

<table width="100%">
<thead>
<tr>
<th width="330" align="left">Поле</th>
<th width="670" align="left">SQL-опре<wbr>деление</th>
</tr>
</thead>
<tbody>
<tr>
<td align="left" valign="top" width="33%"><code>id</code></td>
<td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_<wbr>INCRE<wbr>MENT</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>user_<wbr>id</code></td>
<td align="left" valign="top" width="67%"><code>int NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>task_<wbr>date</code></td>
<td align="left" valign="top" width="67%"><code>date NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>title</code></td>
<td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>255) NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>descr<wbr>iptio<wbr>n</code></td>
<td align="left" valign="top" width="67%"><code>text</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>creat<wbr>ed_<wbr>at</code></td>
<td align="left" valign="top" width="67%"><code>times<wbr>tamp NULL DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>updat<wbr>ed_<wbr>at</code></td>
<td align="left" valign="top" width="67%"><code>times<wbr>tamp NULL DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP ON UPDATE CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td>
</tr>
</tbody>
</table>


Индексы и ограничения:

```sql
PRIMARY KEY (`id`)
KEY `idx_user_date` (`user_id`,`task_date`)
CONSTRAINT `calendar_tasks_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
```

InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci.

</details>

<details>
<summary><strong>record_locks</strong> — 6 полей</summary>

<table width="100%">
<thead>
<tr>
<th width="330" align="left">Поле</th>
<th width="670" align="left">SQL-опре<wbr>деление</th>
</tr>
</thead>
<tbody>
<tr>
<td align="left" valign="top" width="33%"><code>id</code></td>
<td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_<wbr>INCRE<wbr>MENT</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>journal</code></td>
<td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>20) NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>record_<wbr>id</code></td>
<td align="left" valign="top" width="67%"><code>int NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>user_<wbr>id</code></td>
<td align="left" valign="top" width="67%"><code>int NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>lock_<wbr>time</code></td>
<td align="left" valign="top" width="67%"><code>datet<wbr>ime NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>lock_<wbr>expires</code></td>
<td align="left" valign="top" width="67%"><code>datet<wbr>ime NOT NULL</code></td>
</tr>
</tbody>
</table>


Индексы и ограничения:

```sql
PRIMARY KEY (`id`)
UNIQUE KEY `unique_lock` (`journal`,`record_id`)
KEY `user_id` (`user_id`)
CONSTRAINT `record_locks_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
```

InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci.

</details>

<details>
<summary><strong>saved_filters</strong> — 5 полей</summary>

<table width="100%">
<thead>
<tr>
<th width="330" align="left">Поле</th>
<th width="670" align="left">SQL-опре<wbr>деление</th>
</tr>
</thead>
<tbody>
<tr>
<td align="left" valign="top" width="33%"><code>id</code></td>
<td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_<wbr>INCRE<wbr>MENT</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>user_<wbr>id</code></td>
<td align="left" valign="top" width="67%"><code>int NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>journal</code></td>
<td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>50) NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>name</code></td>
<td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>255) NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>crite<wbr>ria</code></td>
<td align="left" valign="top" width="67%"><code>text</code></td>
</tr>
</tbody>
</table>


Индексы и ограничения:

```sql
PRIMARY KEY (`id`)
KEY `user_id` (`user_id`)
CONSTRAINT `saved_filters_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
```

InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci.

</details>

<details>
<summary><strong>attachments</strong> — 9 полей</summary>

<table width="100%">
<thead>
<tr>
<th width="330" align="left">Поле</th>
<th width="670" align="left">SQL-опре<wbr>деление</th>
</tr>
</thead>
<tbody>
<tr>
<td align="left" valign="top" width="33%"><code>id</code></td>
<td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_<wbr>INCRE<wbr>MENT</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>journal</code></td>
<td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>20) NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>record_<wbr>id</code></td>
<td align="left" valign="top" width="67%"><code>int NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>group_<wbr>id</code></td>
<td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>orig_<wbr>name</code></td>
<td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>255) NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>stored_<wbr>name</code></td>
<td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>255) NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>version</code></td>
<td align="left" valign="top" width="67%"><code>int NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>uploa<wbr>ded_<wbr>by</code></td>
<td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>uploa<wbr>ded_<wbr>at</code></td>
<td align="left" valign="top" width="67%"><code>datet<wbr>ime NOT NULL</code></td>
</tr>
</tbody>
</table>


Индексы и ограничения:

```sql
PRIMARY KEY (`id`)
KEY `uploaded_by` (`uploaded_by`)
KEY `idx_record` (`journal`,`record_id`)
KEY `idx_group` (`group_id`)
CONSTRAINT `attachments_ibfk_1` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
```

InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci.

</details>

<details>
<summary><strong>appeals</strong> — 13 полей</summary>

<table width="100%">
<thead>
<tr>
<th width="330" align="left">Поле</th>
<th width="670" align="left">SQL-опре<wbr>деление</th>
</tr>
</thead>
<tbody>
<tr>
<td align="left" valign="top" width="33%"><code>id</code></td>
<td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_<wbr>INCRE<wbr>MENT</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>reg_no</code></td>
<td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>50) NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>year</code></td>
<td align="left" valign="top" width="67%"><code>year NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>reg_<wbr>date</code></td>
<td align="left" valign="top" width="67%"><code>date NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>appli<wbr>cant_<wbr>info</code></td>
<td align="left" valign="top" width="67%"><code>text NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>content</code></td>
<td align="left" valign="top" width="67%"><code>text NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>resol<wbr>ution</code></td>
<td align="left" valign="top" width="67%"><code>text</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>execu<wbr>tion_<wbr>note</code></td>
<td align="left" valign="top" width="67%"><code>text</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>status_<wbr>id</code></td>
<td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>creat<wbr>ed_<wbr>at</code></td>
<td align="left" valign="top" width="67%"><code>datet<wbr>ime DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>updat<wbr>ed_<wbr>at</code></td>
<td align="left" valign="top" width="67%"><code>datet<wbr>ime DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP ON UPDATE CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>creat<wbr>ed_<wbr>by</code></td>
<td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>updat<wbr>ed_<wbr>by</code></td>
<td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td>
</tr>
</tbody>
</table>


Индексы и ограничения:

```sql
PRIMARY KEY (`id`)
UNIQUE KEY `unique_reg_no_year` (`reg_no`,`year`)
KEY `status_id` (`status_id`)
KEY `created_by` (`created_by`)
KEY `updated_by` (`updated_by`)
KEY `year` (`year`,`reg_no`)
FULLTEXT KEY `ft_appeals` (`applicant_info`,`content`,`resolution`,`execution_note`)
CONSTRAINT `appeals_ibfk_1` FOREIGN KEY (`status_id`) REFERENCES `statuses` (`id`) ON UPDATE CASCADE
CONSTRAINT `appeals_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
CONSTRAINT `appeals_ibfk_3` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
```

InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci.

</details>

<details>
<summary><strong>incoming</strong> — 16 полей</summary>

<table width="100%">
<thead>
<tr>
<th width="330" align="left">Поле</th>
<th width="670" align="left">SQL-опре<wbr>деление</th>
</tr>
</thead>
<tbody>
<tr>
<td align="left" valign="top" width="33%"><code>id</code></td>
<td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_<wbr>INCRE<wbr>MENT</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>reg_no</code></td>
<td align="left" valign="top" width="67%"><code>int NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>year</code></td>
<td align="left" valign="top" width="67%"><code>year NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>reg_<wbr>date</code></td>
<td align="left" valign="top" width="67%"><code>date NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>count<wbr>erpar<wbr>ty_<wbr>id</code></td>
<td align="left" valign="top" width="67%"><code>int NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>ext_<wbr>number</code></td>
<td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>100) DEFAULT ''</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>ext_<wbr>date</code></td>
<td align="left" valign="top" width="67%"><code>date DEFAULT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>content</code></td>
<td align="left" valign="top" width="67%"><code>text NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>respo<wbr>nsibl<wbr>e_<wbr>id</code></td>
<td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>due_<wbr>date</code></td>
<td align="left" valign="top" width="67%"><code>date DEFAULT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>execu<wbr>tion_<wbr>note</code></td>
<td align="left" valign="top" width="67%"><code>text</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>status_<wbr>id</code></td>
<td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>creat<wbr>ed_<wbr>at</code></td>
<td align="left" valign="top" width="67%"><code>datet<wbr>ime DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>updat<wbr>ed_<wbr>at</code></td>
<td align="left" valign="top" width="67%"><code>datet<wbr>ime DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP ON UPDATE CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>creat<wbr>ed_<wbr>by</code></td>
<td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>updat<wbr>ed_<wbr>by</code></td>
<td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td>
</tr>
</tbody>
</table>


Индексы и ограничения:

```sql
PRIMARY KEY (`id`)
KEY `counterparty_id` (`counterparty_id`)
KEY `responsible_id` (`responsible_id`)
KEY `status_id` (`status_id`)
KEY `created_by` (`created_by`)
KEY `updated_by` (`updated_by`)
KEY `year` (`year`,`reg_no`)
FULLTEXT KEY `ft_incoming` (`content`,`execution_note`)
CONSTRAINT `incoming_ibfk_1` FOREIGN KEY (`counterparty_id`) REFERENCES `counterparties` (`id`) ON UPDATE CASCADE
CONSTRAINT `incoming_ibfk_2` FOREIGN KEY (`responsible_id`) REFERENCES `responsibles` (`id`) ON UPDATE CASCADE
CONSTRAINT `incoming_ibfk_3` FOREIGN KEY (`status_id`) REFERENCES `statuses` (`id`) ON UPDATE CASCADE
CONSTRAINT `incoming_ibfk_4` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
CONSTRAINT `incoming_ibfk_5` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
```

InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci.

</details>

<details>
<summary><strong>incoming_dtszn</strong> — 16 полей</summary>

<table width="100%">
<thead>
<tr>
<th width="330" align="left">Поле</th>
<th width="670" align="left">SQL-опре<wbr>деление</th>
</tr>
</thead>
<tbody>
<tr>
<td align="left" valign="top" width="33%"><code>id</code></td>
<td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_<wbr>INCRE<wbr>MENT</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>reg_no</code></td>
<td align="left" valign="top" width="67%"><code>int NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>year</code></td>
<td align="left" valign="top" width="67%"><code>year NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>reg_<wbr>date</code></td>
<td align="left" valign="top" width="67%"><code>date NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>count<wbr>erpar<wbr>ty_<wbr>id</code></td>
<td align="left" valign="top" width="67%"><code>int NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>ext_<wbr>number</code></td>
<td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>100) DEFAULT ''</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>ext_<wbr>date</code></td>
<td align="left" valign="top" width="67%"><code>date DEFAULT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>content</code></td>
<td align="left" valign="top" width="67%"><code>text NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>respo<wbr>nsibl<wbr>e_<wbr>id</code></td>
<td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>due_<wbr>date</code></td>
<td align="left" valign="top" width="67%"><code>date DEFAULT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>execu<wbr>tion_<wbr>note</code></td>
<td align="left" valign="top" width="67%"><code>text</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>status_<wbr>id</code></td>
<td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>creat<wbr>ed_<wbr>at</code></td>
<td align="left" valign="top" width="67%"><code>datet<wbr>ime DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>updat<wbr>ed_<wbr>at</code></td>
<td align="left" valign="top" width="67%"><code>datet<wbr>ime DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP ON UPDATE CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>creat<wbr>ed_<wbr>by</code></td>
<td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>updat<wbr>ed_<wbr>by</code></td>
<td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td>
</tr>
</tbody>
</table>


Индексы и ограничения:

```sql
PRIMARY KEY (`id`)
KEY `counterparty_id` (`counterparty_id`)
KEY `responsible_id` (`responsible_id`)
KEY `status_id` (`status_id`)
KEY `created_by` (`created_by`)
KEY `updated_by` (`updated_by`)
KEY `year` (`year`,`reg_no`)
FULLTEXT KEY `ft_incoming_dtszn` (`content`,`execution_note`)
CONSTRAINT `incoming_dtszn_ibfk_1` FOREIGN KEY (`counterparty_id`) REFERENCES `counterparties` (`id`) ON UPDATE CASCADE
CONSTRAINT `incoming_dtszn_ibfk_2` FOREIGN KEY (`responsible_id`) REFERENCES `responsibles` (`id`) ON UPDATE CASCADE
CONSTRAINT `incoming_dtszn_ibfk_3` FOREIGN KEY (`status_id`) REFERENCES `statuses` (`id`) ON UPDATE CASCADE
CONSTRAINT `incoming_dtszn_ibfk_4` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
CONSTRAINT `incoming_dtszn_ibfk_5` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
```

InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci.

</details>

<details>
<summary><strong>internal_docs</strong> — 11 полей</summary>

<table width="100%">
<thead>
<tr>
<th width="330" align="left">Поле</th>
<th width="670" align="left">SQL-опре<wbr>деление</th>
</tr>
</thead>
<tbody>
<tr>
<td align="left" valign="top" width="33%"><code>id</code></td>
<td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_<wbr>INCRE<wbr>MENT</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>reg_no</code></td>
<td align="left" valign="top" width="67%"><code>int NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>year</code></td>
<td align="left" valign="top" width="67%"><code>year NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>reg_<wbr>date</code></td>
<td align="left" valign="top" width="67%"><code>date NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>content</code></td>
<td align="left" valign="top" width="67%"><code>text NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>respo<wbr>nsibl<wbr>e_<wbr>id</code></td>
<td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>status_<wbr>id</code></td>
<td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>creat<wbr>ed_<wbr>at</code></td>
<td align="left" valign="top" width="67%"><code>datet<wbr>ime DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>updat<wbr>ed_<wbr>at</code></td>
<td align="left" valign="top" width="67%"><code>datet<wbr>ime DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP ON UPDATE CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>creat<wbr>ed_<wbr>by</code></td>
<td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>updat<wbr>ed_<wbr>by</code></td>
<td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td>
</tr>
</tbody>
</table>


Индексы и ограничения:

```sql
PRIMARY KEY (`id`)
KEY `responsible_id` (`responsible_id`)
KEY `status_id` (`status_id`)
KEY `created_by` (`created_by`)
KEY `updated_by` (`updated_by`)
KEY `year` (`year`,`reg_no`)
FULLTEXT KEY `ft_internal` (`content`)
CONSTRAINT `internal_docs_ibfk_1` FOREIGN KEY (`responsible_id`) REFERENCES `responsibles` (`id`) ON UPDATE CASCADE
CONSTRAINT `internal_docs_ibfk_2` FOREIGN KEY (`status_id`) REFERENCES `statuses` (`id`) ON UPDATE CASCADE
CONSTRAINT `internal_docs_ibfk_3` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
CONSTRAINT `internal_docs_ibfk_4` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
```

InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci.

</details>

<details>
<summary><strong>outgoing</strong> — 10 полей</summary>

<table width="100%">
<thead>
<tr>
<th width="330" align="left">Поле</th>
<th width="670" align="left">SQL-опре<wbr>деление</th>
</tr>
</thead>
<tbody>
<tr>
<td align="left" valign="top" width="33%"><code>id</code></td>
<td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_<wbr>INCRE<wbr>MENT</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>reg_no</code></td>
<td align="left" valign="top" width="67%"><code>int NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>year</code></td>
<td align="left" valign="top" width="67%"><code>year NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>reg_<wbr>date</code></td>
<td align="left" valign="top" width="67%"><code>date NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>count<wbr>erpar<wbr>ty_<wbr>id</code></td>
<td align="left" valign="top" width="67%"><code>int NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>content</code></td>
<td align="left" valign="top" width="67%"><code>text NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>creat<wbr>ed_<wbr>at</code></td>
<td align="left" valign="top" width="67%"><code>datet<wbr>ime DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>updat<wbr>ed_<wbr>at</code></td>
<td align="left" valign="top" width="67%"><code>datet<wbr>ime DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP ON UPDATE CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>creat<wbr>ed_<wbr>by</code></td>
<td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>updat<wbr>ed_<wbr>by</code></td>
<td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td>
</tr>
</tbody>
</table>


Индексы и ограничения:

```sql
PRIMARY KEY (`id`)
KEY `counterparty_id` (`counterparty_id`)
KEY `created_by` (`created_by`)
KEY `updated_by` (`updated_by`)
KEY `year` (`year`,`reg_no`)
FULLTEXT KEY `ft_outgoing` (`content`)
CONSTRAINT `outgoing_ibfk_1` FOREIGN KEY (`counterparty_id`) REFERENCES `counterparties` (`id`) ON UPDATE CASCADE
CONSTRAINT `outgoing_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
CONSTRAINT `outgoing_ibfk_3` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
```

InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci.

</details>

<details>
<summary><strong>correspondence</strong> — 10 полей</summary>

<table width="100%">
<thead>
<tr>
<th width="330" align="left">Поле</th>
<th width="670" align="left">SQL-опре<wbr>деление</th>
</tr>
</thead>
<tbody>
<tr>
<td align="left" valign="top" width="33%"><code>id</code></td>
<td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_<wbr>INCRE<wbr>MENT</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>reg_no</code></td>
<td align="left" valign="top" width="67%"><code>int NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>year</code></td>
<td align="left" valign="top" width="67%"><code>year NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>reg_<wbr>date</code></td>
<td align="left" valign="top" width="67%"><code>date NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>count<wbr>erpar<wbr>ty_<wbr>id</code></td>
<td align="left" valign="top" width="67%"><code>int NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>content</code></td>
<td align="left" valign="top" width="67%"><code>text NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>creat<wbr>ed_<wbr>at</code></td>
<td align="left" valign="top" width="67%"><code>datet<wbr>ime DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>updat<wbr>ed_<wbr>at</code></td>
<td align="left" valign="top" width="67%"><code>datet<wbr>ime DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP ON UPDATE CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>creat<wbr>ed_<wbr>by</code></td>
<td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>updat<wbr>ed_<wbr>by</code></td>
<td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td>
</tr>
</tbody>
</table>


Индексы и ограничения:

```sql
PRIMARY KEY (`id`)
KEY `counterparty_id` (`counterparty_id`)
KEY `created_by` (`created_by`)
KEY `updated_by` (`updated_by`)
KEY `year` (`year`,`reg_no`)
FULLTEXT KEY `ft_correspondence` (`content`)
CONSTRAINT `correspondence_ibfk_1` FOREIGN KEY (`counterparty_id`) REFERENCES `counterparties` (`id`) ON UPDATE CASCADE
CONSTRAINT `correspondence_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
CONSTRAINT `correspondence_ibfk_3` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
```

InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci.

</details>

<details>
<summary><strong>orders</strong> — 9 полей</summary>

<table width="100%">
<thead>
<tr>
<th width="330" align="left">Поле</th>
<th width="670" align="left">SQL-опре<wbr>деление</th>
</tr>
</thead>
<tbody>
<tr>
<td align="left" valign="top" width="33%"><code>id</code></td>
<td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_<wbr>INCRE<wbr>MENT</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>reg_no</code></td>
<td align="left" valign="top" width="67%"><code>int NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>year</code></td>
<td align="left" valign="top" width="67%"><code>year NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>order_<wbr>date</code></td>
<td align="left" valign="top" width="67%"><code>date NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>subject</code></td>
<td align="left" valign="top" width="67%"><code>text NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>creat<wbr>ed_<wbr>at</code></td>
<td align="left" valign="top" width="67%"><code>datet<wbr>ime DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>updat<wbr>ed_<wbr>at</code></td>
<td align="left" valign="top" width="67%"><code>datet<wbr>ime DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP ON UPDATE CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>creat<wbr>ed_<wbr>by</code></td>
<td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>updat<wbr>ed_<wbr>by</code></td>
<td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td>
</tr>
</tbody>
</table>


Индексы и ограничения:

```sql
PRIMARY KEY (`id`)
KEY `created_by` (`created_by`)
KEY `updated_by` (`updated_by`)
KEY `year` (`year`,`reg_no`)
FULLTEXT KEY `ft_orders` (`subject`)
CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
```

InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci.

</details>

<details>
<summary><strong>appeals_archive</strong> — 13 полей</summary>

<table width="100%">
<thead>
<tr>
<th width="330" align="left">Поле</th>
<th width="670" align="left">SQL-опре<wbr>деление</th>
</tr>
</thead>
<tbody>
<tr>
<td align="left" valign="top" width="33%"><code>id</code></td>
<td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_<wbr>INCRE<wbr>MENT</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>reg_no</code></td>
<td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>50) NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>year</code></td>
<td align="left" valign="top" width="67%"><code>year NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>reg_<wbr>date</code></td>
<td align="left" valign="top" width="67%"><code>date NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>appli<wbr>cant_<wbr>info</code></td>
<td align="left" valign="top" width="67%"><code>text NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>content</code></td>
<td align="left" valign="top" width="67%"><code>text NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>resol<wbr>ution</code></td>
<td align="left" valign="top" width="67%"><code>text</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>execu<wbr>tion_<wbr>note</code></td>
<td align="left" valign="top" width="67%"><code>text</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>status_<wbr>id</code></td>
<td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>creat<wbr>ed_<wbr>at</code></td>
<td align="left" valign="top" width="67%"><code>datet<wbr>ime DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>updat<wbr>ed_<wbr>at</code></td>
<td align="left" valign="top" width="67%"><code>datet<wbr>ime DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP ON UPDATE CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>creat<wbr>ed_<wbr>by</code></td>
<td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>updat<wbr>ed_<wbr>by</code></td>
<td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td>
</tr>
</tbody>
</table>


Индексы и ограничения:

```sql
PRIMARY KEY (`id`)
UNIQUE KEY `unique_reg_no_year` (`reg_no`,`year`)
KEY `status_id` (`status_id`)
KEY `created_by` (`created_by`)
KEY `updated_by` (`updated_by`)
KEY `year` (`year`,`reg_no`)
FULLTEXT KEY `ft_appeals` (`applicant_info`,`content`,`resolution`,`execution_note`)
```

InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci.

</details>

<details>
<summary><strong>incoming_archive</strong> — 16 полей</summary>

<table width="100%">
<thead>
<tr>
<th width="330" align="left">Поле</th>
<th width="670" align="left">SQL-опре<wbr>деление</th>
</tr>
</thead>
<tbody>
<tr>
<td align="left" valign="top" width="33%"><code>id</code></td>
<td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_<wbr>INCRE<wbr>MENT</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>reg_no</code></td>
<td align="left" valign="top" width="67%"><code>int NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>year</code></td>
<td align="left" valign="top" width="67%"><code>year NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>reg_<wbr>date</code></td>
<td align="left" valign="top" width="67%"><code>date NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>count<wbr>erpar<wbr>ty_<wbr>id</code></td>
<td align="left" valign="top" width="67%"><code>int NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>ext_<wbr>number</code></td>
<td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>100) DEFAULT ''</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>ext_<wbr>date</code></td>
<td align="left" valign="top" width="67%"><code>date DEFAULT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>content</code></td>
<td align="left" valign="top" width="67%"><code>text NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>respo<wbr>nsibl<wbr>e_<wbr>id</code></td>
<td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>due_<wbr>date</code></td>
<td align="left" valign="top" width="67%"><code>date DEFAULT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>execu<wbr>tion_<wbr>note</code></td>
<td align="left" valign="top" width="67%"><code>text</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>status_<wbr>id</code></td>
<td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>creat<wbr>ed_<wbr>at</code></td>
<td align="left" valign="top" width="67%"><code>datet<wbr>ime DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>updat<wbr>ed_<wbr>at</code></td>
<td align="left" valign="top" width="67%"><code>datet<wbr>ime DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP ON UPDATE CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>creat<wbr>ed_<wbr>by</code></td>
<td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>updat<wbr>ed_<wbr>by</code></td>
<td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td>
</tr>
</tbody>
</table>


Индексы и ограничения:

```sql
PRIMARY KEY (`id`)
KEY `counterparty_id` (`counterparty_id`)
KEY `responsible_id` (`responsible_id`)
KEY `status_id` (`status_id`)
KEY `created_by` (`created_by`)
KEY `updated_by` (`updated_by`)
KEY `year` (`year`,`reg_no`)
FULLTEXT KEY `ft_incoming` (`content`,`execution_note`)
```

InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci.

</details>

<details>
<summary><strong>incoming_dtszn_archive</strong> — 16 полей</summary>

<table width="100%">
<thead>
<tr>
<th width="330" align="left">Поле</th>
<th width="670" align="left">SQL-опре<wbr>деление</th>
</tr>
</thead>
<tbody>
<tr>
<td align="left" valign="top" width="33%"><code>id</code></td>
<td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_<wbr>INCRE<wbr>MENT</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>reg_no</code></td>
<td align="left" valign="top" width="67%"><code>int NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>year</code></td>
<td align="left" valign="top" width="67%"><code>year NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>reg_<wbr>date</code></td>
<td align="left" valign="top" width="67%"><code>date NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>count<wbr>erpar<wbr>ty_<wbr>id</code></td>
<td align="left" valign="top" width="67%"><code>int NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>ext_<wbr>number</code></td>
<td align="left" valign="top" width="67%"><code>varchar<wbr>(<wbr>100) DEFAULT ''</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>ext_<wbr>date</code></td>
<td align="left" valign="top" width="67%"><code>date DEFAULT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>content</code></td>
<td align="left" valign="top" width="67%"><code>text NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>respo<wbr>nsibl<wbr>e_<wbr>id</code></td>
<td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>due_<wbr>date</code></td>
<td align="left" valign="top" width="67%"><code>date DEFAULT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>execu<wbr>tion_<wbr>note</code></td>
<td align="left" valign="top" width="67%"><code>text</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>status_<wbr>id</code></td>
<td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>creat<wbr>ed_<wbr>at</code></td>
<td align="left" valign="top" width="67%"><code>datet<wbr>ime DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>updat<wbr>ed_<wbr>at</code></td>
<td align="left" valign="top" width="67%"><code>datet<wbr>ime DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP ON UPDATE CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>creat<wbr>ed_<wbr>by</code></td>
<td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>updat<wbr>ed_<wbr>by</code></td>
<td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td>
</tr>
</tbody>
</table>


Индексы и ограничения:

```sql
PRIMARY KEY (`id`)
KEY `counterparty_id` (`counterparty_id`)
KEY `responsible_id` (`responsible_id`)
KEY `status_id` (`status_id`)
KEY `created_by` (`created_by`)
KEY `updated_by` (`updated_by`)
KEY `year` (`year`,`reg_no`)
FULLTEXT KEY `ft_incoming_dtszn` (`content`,`execution_note`)
```

InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci.

</details>

<details>
<summary><strong>internal_docs_archive</strong> — 11 полей</summary>

<table width="100%">
<thead>
<tr>
<th width="330" align="left">Поле</th>
<th width="670" align="left">SQL-опре<wbr>деление</th>
</tr>
</thead>
<tbody>
<tr>
<td align="left" valign="top" width="33%"><code>id</code></td>
<td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_<wbr>INCRE<wbr>MENT</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>reg_no</code></td>
<td align="left" valign="top" width="67%"><code>int NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>year</code></td>
<td align="left" valign="top" width="67%"><code>year NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>reg_<wbr>date</code></td>
<td align="left" valign="top" width="67%"><code>date NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>content</code></td>
<td align="left" valign="top" width="67%"><code>text NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>respo<wbr>nsibl<wbr>e_<wbr>id</code></td>
<td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>status_<wbr>id</code></td>
<td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>creat<wbr>ed_<wbr>at</code></td>
<td align="left" valign="top" width="67%"><code>datet<wbr>ime DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>updat<wbr>ed_<wbr>at</code></td>
<td align="left" valign="top" width="67%"><code>datet<wbr>ime DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP ON UPDATE CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>creat<wbr>ed_<wbr>by</code></td>
<td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>updat<wbr>ed_<wbr>by</code></td>
<td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td>
</tr>
</tbody>
</table>


Индексы и ограничения:

```sql
PRIMARY KEY (`id`)
KEY `responsible_id` (`responsible_id`)
KEY `status_id` (`status_id`)
KEY `created_by` (`created_by`)
KEY `updated_by` (`updated_by`)
KEY `year` (`year`,`reg_no`)
FULLTEXT KEY `ft_internal` (`content`)
```

InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci.

</details>

<details>
<summary><strong>outgoing_archive</strong> — 10 полей</summary>

<table width="100%">
<thead>
<tr>
<th width="330" align="left">Поле</th>
<th width="670" align="left">SQL-опре<wbr>деление</th>
</tr>
</thead>
<tbody>
<tr>
<td align="left" valign="top" width="33%"><code>id</code></td>
<td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_<wbr>INCRE<wbr>MENT</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>reg_no</code></td>
<td align="left" valign="top" width="67%"><code>int NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>year</code></td>
<td align="left" valign="top" width="67%"><code>year NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>reg_<wbr>date</code></td>
<td align="left" valign="top" width="67%"><code>date NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>count<wbr>erpar<wbr>ty_<wbr>id</code></td>
<td align="left" valign="top" width="67%"><code>int NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>content</code></td>
<td align="left" valign="top" width="67%"><code>text NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>creat<wbr>ed_<wbr>at</code></td>
<td align="left" valign="top" width="67%"><code>datet<wbr>ime DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>updat<wbr>ed_<wbr>at</code></td>
<td align="left" valign="top" width="67%"><code>datet<wbr>ime DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP ON UPDATE CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>creat<wbr>ed_<wbr>by</code></td>
<td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>updat<wbr>ed_<wbr>by</code></td>
<td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td>
</tr>
</tbody>
</table>


Индексы и ограничения:

```sql
PRIMARY KEY (`id`)
KEY `counterparty_id` (`counterparty_id`)
KEY `created_by` (`created_by`)
KEY `updated_by` (`updated_by`)
KEY `year` (`year`,`reg_no`)
FULLTEXT KEY `ft_outgoing` (`content`)
```

InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci.

</details>

<details>
<summary><strong>correspondence_archive</strong> — 10 полей</summary>

<table width="100%">
<thead>
<tr>
<th width="330" align="left">Поле</th>
<th width="670" align="left">SQL-опре<wbr>деление</th>
</tr>
</thead>
<tbody>
<tr>
<td align="left" valign="top" width="33%"><code>id</code></td>
<td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_<wbr>INCRE<wbr>MENT</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>reg_no</code></td>
<td align="left" valign="top" width="67%"><code>int NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>year</code></td>
<td align="left" valign="top" width="67%"><code>year NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>reg_<wbr>date</code></td>
<td align="left" valign="top" width="67%"><code>date NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>count<wbr>erpar<wbr>ty_<wbr>id</code></td>
<td align="left" valign="top" width="67%"><code>int NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>content</code></td>
<td align="left" valign="top" width="67%"><code>text NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>creat<wbr>ed_<wbr>at</code></td>
<td align="left" valign="top" width="67%"><code>datet<wbr>ime DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>updat<wbr>ed_<wbr>at</code></td>
<td align="left" valign="top" width="67%"><code>datet<wbr>ime DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP ON UPDATE CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>creat<wbr>ed_<wbr>by</code></td>
<td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>updat<wbr>ed_<wbr>by</code></td>
<td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td>
</tr>
</tbody>
</table>


Индексы и ограничения:

```sql
PRIMARY KEY (`id`)
KEY `counterparty_id` (`counterparty_id`)
KEY `created_by` (`created_by`)
KEY `updated_by` (`updated_by`)
KEY `year` (`year`,`reg_no`)
FULLTEXT KEY `ft_correspondence` (`content`)
```

InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci.

</details>

<details>
<summary><strong>orders_archive</strong> — 9 полей</summary>

<table width="100%">
<thead>
<tr>
<th width="330" align="left">Поле</th>
<th width="670" align="left">SQL-опре<wbr>деление</th>
</tr>
</thead>
<tbody>
<tr>
<td align="left" valign="top" width="33%"><code>id</code></td>
<td align="left" valign="top" width="67%"><code>int NOT NULL AUTO_<wbr>INCRE<wbr>MENT</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>reg_no</code></td>
<td align="left" valign="top" width="67%"><code>int NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>year</code></td>
<td align="left" valign="top" width="67%"><code>year NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>order_<wbr>date</code></td>
<td align="left" valign="top" width="67%"><code>date NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>subject</code></td>
<td align="left" valign="top" width="67%"><code>text NOT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>creat<wbr>ed_<wbr>at</code></td>
<td align="left" valign="top" width="67%"><code>datet<wbr>ime DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>updat<wbr>ed_<wbr>at</code></td>
<td align="left" valign="top" width="67%"><code>datet<wbr>ime DEFAULT CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP ON UPDATE CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>creat<wbr>ed_<wbr>by</code></td>
<td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td>
</tr>
<tr>
<td align="left" valign="top" width="33%"><code>updat<wbr>ed_<wbr>by</code></td>
<td align="left" valign="top" width="67%"><code>int DEFAULT NULL</code></td>
</tr>
</tbody>
</table>


Индексы и ограничения:

```sql
PRIMARY KEY (`id`)
KEY `created_by` (`created_by`)
KEY `updated_by` (`updated_by`)
KEY `year` (`year`,`reg_no`)
FULLTEXT KEY `ft_orders` (`subject`)
```

InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci.

</details>

## Изменение схемы и восстановление

Свежая установка применяет `migrations/schema.sql` только к пустой выделенной базе. Существующую установку обновляют через `php bin/migrate.php` в обслуживании после резервной копии. Миграция добавляет недостающие архивы и is_completed; это не импорт рабочих документов из произвольной системы. Восстановление SQL и uploads выполняет оператор по [OPERATIONS.md](OPERATIONS.md), встроенной кнопки импорта SQL нет. Внешняя приватная конфигурация и секреты за пределами проекта не включаются в полную резервную копию и переносятся отдельно.
