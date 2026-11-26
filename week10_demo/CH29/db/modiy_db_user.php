<?php
define('DB_NAME', 'week10_abcXXX');

// --------------------- for login -------
// Make sure create_database.php run first

$connection = new \PDO(
    'mysql:dbname=' . DB_NAME . ';host=localhost:3306',
'root',
''
);
$sql = 'CREATE TABLE IF NOT EXISTS user ('
    . 'id integer PRIMARY KEY AUTO_INCREMENT,'
    . 'username text,' . 'password text'    
    . ')';
$stmt4 = $connection->prepare($sql);
$stmt4->execute();

// note: the password is Admin$123
$sql = 'INSERT INTO user (username, password) ';
$sql .= 'VALUES ("admin","$2y$10$YwpAqmsPv3s7Ca8mTpcMd.sFq5Lu2kEvi8D0HBBV5BfdB5n3ix9zO")';
$stmt5 = $connection->prepare($sql);
$stmt5->execute();

