<?php

function getConnection(): PDO
{
    $host = '127.0.0.1';
    $dbname = 'sesiones_db';
    $user = 'root';
    $pass = '';

    $dsn = "mysql:host=$host;port=3306;dbname=$dbname;charset=utf8mb4";

    return new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}
