# Модель данных

[Документация](INDEX.md) · [HTTP-интерфейсы](API.md) · [Роли](ROLES.md)

Одна организация работает в отдельной MySQL 8 / InnoDB базе. Исходная [schema.sql](../migrations/schema.sql) создаёт 25 таблиц: семь активных журналов, семь архивов и 11 служебных таблиц. Данные организации, аккаунты и пароли в SQL-схему не включены. Используются utf8mb4 и collation MySQL 8; MariaDB не заявлена поддерживаемой платформой.

## Журналы и стабильные ключи

| Ключ маршрута и вложений | Активная таблица | Архив | Главная дата | Особые поля |
|---|---|---|---|---|
|appeals|appeals|appeals_archive|reg_date|applicant_info, resolution, execution_note, status_id|
|incoming|incoming|incoming_archive|reg_date|counterparty_id, ext_number, ext_date, responsible_id, due_date, execution_note, status_id|
|incoming_dtszn|incoming_dtszn|incoming_dtszn_archive|reg_date|Те же поля, что incoming; самостоятельная нумерация|
|internal|internal_docs|internal_docs_archive|reg_date|responsible_id, status_id|
|outgoing|outgoing|outgoing_archive|reg_date|counterparty_id|
|correspondence|correspondence|correspondence_archive|reg_date|counterparty_id|
|orders|orders|orders_archive|order_date|subject вместо content|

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

| Таблица | Назначение |
|---|---|
|users|Логины, bcrypt-хеши, роль, блокировка входа и текущий токен сессии|
|settings|Уникальные ключи настройки организации, меню, журналов и служебных маркеров установки/миграции/демонстрации|
|statuses|Имя, цвет и отдельная семантика завершения документа|
|responsibles|Исполнители с должностью, контактами и active/inactive; не тождественны пользователям|
|counterparties|Имена, контакты и необязательный ИНН участников документооборота|
|login_log|Успехи/ошибки входа, время, логин и IP|
|audit_log|Действие, объект, пользователь, старые/новые значения и контекст запроса|
|calendar_tasks|Личные календарные задачи владельца|
|record_locks|Совместимая таблица блокировок записей; текущая защита конкурирующего сохранения использует snapshots и named lock, а не обещание live-блокировки редактора|
|saved_filters|Личные сохранённые критерии фильтра обращений в JSON-тексте|
|attachments|Метаданные, версии и связь приватного файла с документом|

## Даты и настройки соединения

Пользовательские даты документов — DATE, даты событий — DATETIME либо TIMESTAMP согласно полям ниже. Строгий преобразователь принимает ISO и ДД.ММ.ГГГГ; невозможные даты не нормализуются. Часовой пояс задаёт внешняя конфигурация, PDO получает текущий offset того же пояса. SQL backup экспортирует TIMESTAMP в UTC и объявляет timezone/sql_mode в дампе, затем восстанавливает контекст соединения. `settings` кешируется только в пределах текущего запроса, без общего кеша разных компаний.

## Поля, индексы и SQL-связи

Ниже приведены все колонки из поставляемой схемы. SQL-определение сохраняет тип, NULL, DEFAULT и AUTO_INCREMENT; ограничения приводятся отдельно. Реальная обновлённая БД может содержать прежние дополнительные таблицы, которые не входят в чистую схему и не становятся функциями продукта.

<details>
<summary><strong>users</strong> — 8 полей</summary>

| Поле | SQL-определение |
|---|---|
|`id`|`int NOT NULL AUTO_INCREMENT`|
|`username`|`varchar(50) NOT NULL`|
|`password`|`varchar(255) NOT NULL`|
|`name`|`varchar(100) NOT NULL`|
|`role`|`enum('admin','editor','observer') NOT NULL`|
|`failed_attempts`|`int DEFAULT '0'`|
|`locked_until`|`datetime DEFAULT NULL`|
|`session_token`|`varchar(64) DEFAULT NULL`|

Индексы и ограничения:

```sql
PRIMARY KEY (`id`)
UNIQUE KEY `username` (`username`)
```

InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci.

</details>

<details>
<summary><strong>settings</strong> — 5 полей</summary>

| Поле | SQL-определение |
|---|---|
|`id`|`int NOT NULL AUTO_INCREMENT`|
|`setting_key`|`varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL`|
|`setting_value`|`text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci`|
|`created_at`|`timestamp NULL DEFAULT CURRENT_TIMESTAMP`|
|`updated_at`|`timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP`|

Индексы и ограничения:

```sql
PRIMARY KEY (`id`)
UNIQUE KEY `setting_key` (`setting_key`)
```

InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci.

</details>

<details>
<summary><strong>statuses</strong> — 4 поля</summary>

| Поле | SQL-определение |
|---|---|
|`id`|`int NOT NULL AUTO_INCREMENT`|
|`name`|`varchar(50) NOT NULL`|
|`color`|`varchar(20) NOT NULL`|
|`is_completed`|`tinyint(1) NOT NULL DEFAULT '0'`|

Индексы и ограничения:

```sql
PRIMARY KEY (`id`)
UNIQUE KEY `name` (`name`)
```

InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci.

</details>

<details>
<summary><strong>responsibles</strong> — 5 полей</summary>

| Поле | SQL-определение |
|---|---|
|`id`|`int NOT NULL AUTO_INCREMENT`|
|`name`|`varchar(100) NOT NULL`|
|`position`|`varchar(255) DEFAULT NULL`|
|`contact_info`|`text`|
|`status`|`enum('active','inactive') DEFAULT 'active'`|

Индексы и ограничения:

```sql
PRIMARY KEY (`id`)
UNIQUE KEY `name` (`name`)
```

InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci.

</details>

<details>
<summary><strong>counterparties</strong> — 5 полей</summary>

| Поле | SQL-определение |
|---|---|
|`id`|`int NOT NULL AUTO_INCREMENT`|
|`name`|`varchar(255) NOT NULL`|
|`contact_info`|`text`|
|`inn`|`varchar(16) DEFAULT NULL`|
|`created_at`|`timestamp NULL DEFAULT CURRENT_TIMESTAMP`|

Индексы и ограничения:

```sql
PRIMARY KEY (`id`)
UNIQUE KEY `name` (`name`)
```

InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci.

</details>

<details>
<summary><strong>login_log</strong> — 6 полей</summary>

| Поле | SQL-определение |
|---|---|
|`id`|`int NOT NULL AUTO_INCREMENT`|
|`user_id`|`int DEFAULT NULL`|
|`username`|`varchar(50) DEFAULT NULL`|
|`login_time`|`datetime NOT NULL`|
|`success`|`tinyint(1) NOT NULL`|
|`ip_address`|`varchar(45) NOT NULL`|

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

| Поле | SQL-определение |
|---|---|
|`id`|`int NOT NULL AUTO_INCREMENT`|
|`user_id`|`int DEFAULT NULL`|
|`username`|`varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL`|
|`action`|`varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL`|
|`table_name`|`varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL`|
|`record_id`|`int DEFAULT NULL`|
|`old_values`|`text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci`|
|`new_values`|`text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci`|
|`ip_address`|`varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL`|
|`user_agent`|`text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci`|
|`created_at`|`timestamp NULL DEFAULT CURRENT_TIMESTAMP`|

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

| Поле | SQL-определение |
|---|---|
|`id`|`int NOT NULL AUTO_INCREMENT`|
|`user_id`|`int NOT NULL`|
|`task_date`|`date NOT NULL`|
|`title`|`varchar(255) NOT NULL`|
|`description`|`text`|
|`created_at`|`timestamp NULL DEFAULT CURRENT_TIMESTAMP`|
|`updated_at`|`timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP`|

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

| Поле | SQL-определение |
|---|---|
|`id`|`int NOT NULL AUTO_INCREMENT`|
|`journal`|`varchar(20) NOT NULL`|
|`record_id`|`int NOT NULL`|
|`user_id`|`int NOT NULL`|
|`lock_time`|`datetime NOT NULL`|
|`lock_expires`|`datetime NOT NULL`|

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

| Поле | SQL-определение |
|---|---|
|`id`|`int NOT NULL AUTO_INCREMENT`|
|`user_id`|`int NOT NULL`|
|`journal`|`varchar(50) NOT NULL`|
|`name`|`varchar(255) NOT NULL`|
|`criteria`|`text`|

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

| Поле | SQL-определение |
|---|---|
|`id`|`int NOT NULL AUTO_INCREMENT`|
|`journal`|`varchar(20) NOT NULL`|
|`record_id`|`int NOT NULL`|
|`group_id`|`int DEFAULT NULL`|
|`orig_name`|`varchar(255) NOT NULL`|
|`stored_name`|`varchar(255) NOT NULL`|
|`version`|`int NOT NULL`|
|`uploaded_by`|`int DEFAULT NULL`|
|`uploaded_at`|`datetime NOT NULL`|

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

| Поле | SQL-определение |
|---|---|
|`id`|`int NOT NULL AUTO_INCREMENT`|
|`reg_no`|`varchar(50) NOT NULL`|
|`year`|`year NOT NULL`|
|`reg_date`|`date NOT NULL`|
|`applicant_info`|`text NOT NULL`|
|`content`|`text NOT NULL`|
|`resolution`|`text`|
|`execution_note`|`text`|
|`status_id`|`int DEFAULT NULL`|
|`created_at`|`datetime DEFAULT CURRENT_TIMESTAMP`|
|`updated_at`|`datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP`|
|`created_by`|`int DEFAULT NULL`|
|`updated_by`|`int DEFAULT NULL`|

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

| Поле | SQL-определение |
|---|---|
|`id`|`int NOT NULL AUTO_INCREMENT`|
|`reg_no`|`int NOT NULL`|
|`year`|`year NOT NULL`|
|`reg_date`|`date NOT NULL`|
|`counterparty_id`|`int NOT NULL`|
|`ext_number`|`varchar(100) DEFAULT ''`|
|`ext_date`|`date DEFAULT NULL`|
|`content`|`text NOT NULL`|
|`responsible_id`|`int DEFAULT NULL`|
|`due_date`|`date DEFAULT NULL`|
|`execution_note`|`text`|
|`status_id`|`int DEFAULT NULL`|
|`created_at`|`datetime DEFAULT CURRENT_TIMESTAMP`|
|`updated_at`|`datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP`|
|`created_by`|`int DEFAULT NULL`|
|`updated_by`|`int DEFAULT NULL`|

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

| Поле | SQL-определение |
|---|---|
|`id`|`int NOT NULL AUTO_INCREMENT`|
|`reg_no`|`int NOT NULL`|
|`year`|`year NOT NULL`|
|`reg_date`|`date NOT NULL`|
|`counterparty_id`|`int NOT NULL`|
|`ext_number`|`varchar(100) DEFAULT ''`|
|`ext_date`|`date DEFAULT NULL`|
|`content`|`text NOT NULL`|
|`responsible_id`|`int DEFAULT NULL`|
|`due_date`|`date DEFAULT NULL`|
|`execution_note`|`text`|
|`status_id`|`int DEFAULT NULL`|
|`created_at`|`datetime DEFAULT CURRENT_TIMESTAMP`|
|`updated_at`|`datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP`|
|`created_by`|`int DEFAULT NULL`|
|`updated_by`|`int DEFAULT NULL`|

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

| Поле | SQL-определение |
|---|---|
|`id`|`int NOT NULL AUTO_INCREMENT`|
|`reg_no`|`int NOT NULL`|
|`year`|`year NOT NULL`|
|`reg_date`|`date NOT NULL`|
|`content`|`text NOT NULL`|
|`responsible_id`|`int DEFAULT NULL`|
|`status_id`|`int DEFAULT NULL`|
|`created_at`|`datetime DEFAULT CURRENT_TIMESTAMP`|
|`updated_at`|`datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP`|
|`created_by`|`int DEFAULT NULL`|
|`updated_by`|`int DEFAULT NULL`|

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

| Поле | SQL-определение |
|---|---|
|`id`|`int NOT NULL AUTO_INCREMENT`|
|`reg_no`|`int NOT NULL`|
|`year`|`year NOT NULL`|
|`reg_date`|`date NOT NULL`|
|`counterparty_id`|`int NOT NULL`|
|`content`|`text NOT NULL`|
|`created_at`|`datetime DEFAULT CURRENT_TIMESTAMP`|
|`updated_at`|`datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP`|
|`created_by`|`int DEFAULT NULL`|
|`updated_by`|`int DEFAULT NULL`|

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

| Поле | SQL-определение |
|---|---|
|`id`|`int NOT NULL AUTO_INCREMENT`|
|`reg_no`|`int NOT NULL`|
|`year`|`year NOT NULL`|
|`reg_date`|`date NOT NULL`|
|`counterparty_id`|`int NOT NULL`|
|`content`|`text NOT NULL`|
|`created_at`|`datetime DEFAULT CURRENT_TIMESTAMP`|
|`updated_at`|`datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP`|
|`created_by`|`int DEFAULT NULL`|
|`updated_by`|`int DEFAULT NULL`|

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

| Поле | SQL-определение |
|---|---|
|`id`|`int NOT NULL AUTO_INCREMENT`|
|`reg_no`|`int NOT NULL`|
|`year`|`year NOT NULL`|
|`order_date`|`date NOT NULL`|
|`subject`|`text NOT NULL`|
|`created_at`|`datetime DEFAULT CURRENT_TIMESTAMP`|
|`updated_at`|`datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP`|
|`created_by`|`int DEFAULT NULL`|
|`updated_by`|`int DEFAULT NULL`|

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

| Поле | SQL-определение |
|---|---|
|`id`|`int NOT NULL AUTO_INCREMENT`|
|`reg_no`|`varchar(50) NOT NULL`|
|`year`|`year NOT NULL`|
|`reg_date`|`date NOT NULL`|
|`applicant_info`|`text NOT NULL`|
|`content`|`text NOT NULL`|
|`resolution`|`text`|
|`execution_note`|`text`|
|`status_id`|`int DEFAULT NULL`|
|`created_at`|`datetime DEFAULT CURRENT_TIMESTAMP`|
|`updated_at`|`datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP`|
|`created_by`|`int DEFAULT NULL`|
|`updated_by`|`int DEFAULT NULL`|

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

| Поле | SQL-определение |
|---|---|
|`id`|`int NOT NULL AUTO_INCREMENT`|
|`reg_no`|`int NOT NULL`|
|`year`|`year NOT NULL`|
|`reg_date`|`date NOT NULL`|
|`counterparty_id`|`int NOT NULL`|
|`ext_number`|`varchar(100) DEFAULT ''`|
|`ext_date`|`date DEFAULT NULL`|
|`content`|`text NOT NULL`|
|`responsible_id`|`int DEFAULT NULL`|
|`due_date`|`date DEFAULT NULL`|
|`execution_note`|`text`|
|`status_id`|`int DEFAULT NULL`|
|`created_at`|`datetime DEFAULT CURRENT_TIMESTAMP`|
|`updated_at`|`datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP`|
|`created_by`|`int DEFAULT NULL`|
|`updated_by`|`int DEFAULT NULL`|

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

| Поле | SQL-определение |
|---|---|
|`id`|`int NOT NULL AUTO_INCREMENT`|
|`reg_no`|`int NOT NULL`|
|`year`|`year NOT NULL`|
|`reg_date`|`date NOT NULL`|
|`counterparty_id`|`int NOT NULL`|
|`ext_number`|`varchar(100) DEFAULT ''`|
|`ext_date`|`date DEFAULT NULL`|
|`content`|`text NOT NULL`|
|`responsible_id`|`int DEFAULT NULL`|
|`due_date`|`date DEFAULT NULL`|
|`execution_note`|`text`|
|`status_id`|`int DEFAULT NULL`|
|`created_at`|`datetime DEFAULT CURRENT_TIMESTAMP`|
|`updated_at`|`datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP`|
|`created_by`|`int DEFAULT NULL`|
|`updated_by`|`int DEFAULT NULL`|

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

| Поле | SQL-определение |
|---|---|
|`id`|`int NOT NULL AUTO_INCREMENT`|
|`reg_no`|`int NOT NULL`|
|`year`|`year NOT NULL`|
|`reg_date`|`date NOT NULL`|
|`content`|`text NOT NULL`|
|`responsible_id`|`int DEFAULT NULL`|
|`status_id`|`int DEFAULT NULL`|
|`created_at`|`datetime DEFAULT CURRENT_TIMESTAMP`|
|`updated_at`|`datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP`|
|`created_by`|`int DEFAULT NULL`|
|`updated_by`|`int DEFAULT NULL`|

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

| Поле | SQL-определение |
|---|---|
|`id`|`int NOT NULL AUTO_INCREMENT`|
|`reg_no`|`int NOT NULL`|
|`year`|`year NOT NULL`|
|`reg_date`|`date NOT NULL`|
|`counterparty_id`|`int NOT NULL`|
|`content`|`text NOT NULL`|
|`created_at`|`datetime DEFAULT CURRENT_TIMESTAMP`|
|`updated_at`|`datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP`|
|`created_by`|`int DEFAULT NULL`|
|`updated_by`|`int DEFAULT NULL`|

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

| Поле | SQL-определение |
|---|---|
|`id`|`int NOT NULL AUTO_INCREMENT`|
|`reg_no`|`int NOT NULL`|
|`year`|`year NOT NULL`|
|`reg_date`|`date NOT NULL`|
|`counterparty_id`|`int NOT NULL`|
|`content`|`text NOT NULL`|
|`created_at`|`datetime DEFAULT CURRENT_TIMESTAMP`|
|`updated_at`|`datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP`|
|`created_by`|`int DEFAULT NULL`|
|`updated_by`|`int DEFAULT NULL`|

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

| Поле | SQL-определение |
|---|---|
|`id`|`int NOT NULL AUTO_INCREMENT`|
|`reg_no`|`int NOT NULL`|
|`year`|`year NOT NULL`|
|`order_date`|`date NOT NULL`|
|`subject`|`text NOT NULL`|
|`created_at`|`datetime DEFAULT CURRENT_TIMESTAMP`|
|`updated_at`|`datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP`|
|`created_by`|`int DEFAULT NULL`|
|`updated_by`|`int DEFAULT NULL`|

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
