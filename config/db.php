<?php
// XAMPP defaults; edit these values for your local MySQL account.
const DB_HOST = '127.0.0.1'; const DB_NAME = 'medilab_db'; const DB_USER = 'root'; const DB_PASS = '';
// Local development can inject the database password without storing it in source control.
$dbPassword = getenv('MEDILAB_DB_PASS'); if ($dbPassword === false) $dbPassword = DB_PASS;
try { $pdo = new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4', DB_USER, $dbPassword, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES=>false]); }
catch (PDOException $e) { http_response_code(500); exit('Database connection failed. Import database.sql and check config/db.php.'); }
