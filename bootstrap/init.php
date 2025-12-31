<?php

require 'constants.php';
require 'config.php';

try {
    $pdo = new PDO("mysql:host=$database_config->host;dbname=$database_config->dbname;charset=$database_config->charset",
    $database_config->user,
    $database_config->password,[
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (PDOException $e) {
    echo 'Connection Failed' . $e->getMessage();
    die();
}