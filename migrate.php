<?php
$root = __DIR__;
$sqlSchema = file_get_contents($root . '/schema.sql');
$sqlSeed   = file_get_contents($root . '/seed.sql');

$mysqli = @new mysqli('127.0.0.1','root','','',3306);
if ($mysqli->connect_errno) { echo 'Ошибка БД: '.$mysqli->connect_error; exit; }
$mysqli->set_charset('utf8mb4');

if (!$mysqli->multi_query($sqlSchema)) { echo 'Ошибка schema.sql: '.$mysqli->error; exit; }
while ($mysqli->more_results() && $mysqli->next_result()) {}

if (!$mysqli->multi_query($sqlSeed)) { echo 'Ошибка seed.sql: '.$mysqli->error; exit; }
while ($mysqli->more_results() && $mysqli->next_result()) {}

echo '✅ База данных veloshop создана и заполнена демо-данными.';
