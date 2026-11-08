<?php
// Copy outside the web root; point SDO_LOCAL_CONFIG to that private file.
return [
    'url' => 'https://documents.example.org',
    'db_dsn' => 'mysql:host=127.0.0.1;port=3306;dbname=documents;charset=utf8mb4',
    'db_user' => 'documents_app',
    'db_password' => 'CHANGE_ME',
    'storage_dir' => '/var/lib/documents',
    'timezone' => 'Europe/Moscow',
];
