<?php
// Clone ofijan -> ofijan_studenttest (schema + data) via PDO.
$src = 'ofijan';
$dst = 'ofijan_studenttest';
$pdo = new PDO('mysql:host=127.0.0.1;port=3306;charset=utf8mb4', 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$pdo->exec("DROP DATABASE IF EXISTS `{$dst}`");
$pdo->exec("CREATE DATABASE `{$dst}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

$pdo->exec("USE `{$dst}`");
$pdo->exec("SET FOREIGN_KEY_CHECKS=0");

// get base tables
$tables = $pdo->query("SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA='{$src}' AND TABLE_TYPE='BASE TABLE'")->fetchAll(PDO::FETCH_COLUMN);

foreach ($tables as $t) {
    $create = $pdo->query("SHOW CREATE TABLE `{$src}`.`{$t}`")->fetch(PDO::FETCH_ASSOC);
    $sql = $create['Create Table'];
    // rename table name in CREATE TABLE to dst-qualified? It's unqualified; set current db dst already.
    $sql = preg_replace('/CREATE TABLE `' . preg_quote($t, '/') . '`/', "CREATE TABLE `{$t}`", $sql, 1);
    $pdo->exec($sql);

    // copy rows
    $pdo->exec("INSERT INTO `{$dst}`.`{$t}` SELECT * FROM `{$src}`.`{$t}`");
    echo "copied {$t}\n";
}

$pdo->exec("SET FOREIGN_KEY_CHECKS=1");
echo "DONE\n";
