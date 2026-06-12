<?php

$host = "db";
$db   = "school_db";
$user = "root";
$pass = "geheim123";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8mb4",
        $user,
        $pass
    );

   echo "<h1>Hallo Docker!</h1>";

} catch (PDOException $e) {

    echo "<h1>❌ Connectie mislukt!</h1>";
    echo "<p>" . $e->getMessage() . "</p>";
}
?>