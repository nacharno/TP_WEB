<?php
declare(strict_types=1);
require_once __DIR__ . '/fonctions.php';
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/Logger.php';

$a = Database::getInstance();
$b = Database::getInstance();

if ($a === $b) {
    print("getInstance marche");
} else {
    print("getInstance ne marche pas");
}
print(var_dump($a));
print(var_dump($b));
try {
    $c = new Database();
} catch (PDOException $e) {
    Logger::getInstance()->log($e);
    print($e);
}

try {
    $d = $a->__clone();
} catch (PDOException $e) {
    Logger::getInstance()->log($e);
    print($e);
}

try {
    unserialize(serialize(Logger::getInstance()));
} catch (PDOException $e) {
    Logger::getInstance()->log($e);
    print($e);
}