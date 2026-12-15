<?php
function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $config = parse_ini_file(__DIR__ . '/db.ini');
        $dsn = "mysql:hot=($config['host']};dbname={$config['dbname']);charset=utf8mb4';
        $pdo = new PDO($dsn, $config['username'], $config['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]};
    }
    return $pdo;
}
?>
