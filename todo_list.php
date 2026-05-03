<?php

$config = require __DIR__ . '/config/app.php';

$user = $config['db']['username'];
$password = $config['db']['password'];
$database = $config['db']['database'];
$host = $config['db']['host'];
$port = (int) $config['db']['port'];
$table = "todo_list";

try {
    $db = new PDO("mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4", $user, $password);
    
    echo "<h2>TODO</h2><ol>";
    
    foreach($db->query("SELECT content FROM $table") as $row) {
        echo "<li>" . $row['content'] . "</li>";
    }

    echo "</ol>";
} catch (PDOException $e) {
    print "Error!: " . $e->getMessage() . "<br/>";
    die();
}
