<?php
declare(strict_types=1);
require_once __DIR__ . '/fonctions.php';
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/Logger.php';


ini_set('displays_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

try {
    $pdo = Database::getInstance()->getConnection();
} catch (PDOException $e) {
    $message_erreur = $e->__tostring();
    Logger::getInstance()->log($message_erreur);
    echo("Operation non réussie");
}

?>
<!DOCTYPE html>
<html>
    <h1>TEST PDO</h1>
<ul>
<?php
try {
 $utilisateurs = $pdo->query('SELECT id, username FROM users ORDER BY username')->fetchAll();
 foreach ($utilisateurs as $u) {
    echo('<li>'.h($u['username']) . '</li>');
 }
} catch (PDOException $e) {
    error_log($e);
    echo("Operation non réussie");
}
?>
</ul>

</html>