<?php

    try {
        $host = getenv('DB_HOST') ?: 'mysql';
        $dbname = getenv('DB_NAME') ?: 'PPE';
        $user = getenv('DB_USER') ?: 'root';
        $pass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : 'root';
        $bdd = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    } catch (PDOException $e) {
        print "Erreur !:" . $e->getMessage();
        die();
    }
?>
