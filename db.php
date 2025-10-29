<?php
// db.php — подключение к MySQL (XAMPP: root / без пароля)
$DB_HOST = getenv('DB_HOST') ?: '127.0.0.1';
$DB_NAME = getenv('DB_NAME') ?: 'veloshop';
$DB_USER = getenv('DB_USER') ?: 'root';
$DB_PASS = getenv('DB_PASS') ?: '';
$DB_PORT = getenv('DB_PORT') ?: '3306';

$mysqli = @new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME, (int)$DB_PORT);
if ($mysqli->connect_errno) {
  http_response_code(500);
  echo "<h1>Ошибка БД</h1><p>Не удалось подключиться к MySQL: " . htmlspecialchars($mysqli->connect_error) . "</p>";
  exit;
}
$mysqli->set_charset('utf8mb4');
?>