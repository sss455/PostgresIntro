<?php
function db_connect()
{
    return new PDO(
        'pgsql:host=localhost port=5432 dbname=simplesns',
        'postgres',
        '************',
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
}

function h($string)
{
    return htmlspecialchars($string, ENT_QUOTES);
}

function not_found($message)
{
    header($_SERVER['SERVER_PROTOCOL'] . ' 404 Not Found');
    echo h($message);
    exit;
}
