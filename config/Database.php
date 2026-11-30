<?php

function getDatabaseConnection(): PDO
{
    $dsn = 'mysql:host=127.0.0.1;port=3306;dbname=MRestrDB;charset=utf8mb4';
    $username = 'root';
    $password = '1234';

    return new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
}

function getMysqliConnection(): mysqli
{
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    $database = new mysqli('127.0.0.1', 'root', '1234', 'MRestrDB', 3306);
    $database->set_charset('utf8mb4');

    return $database;
}
