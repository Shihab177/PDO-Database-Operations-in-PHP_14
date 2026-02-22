<?php

$dsn = 'sqlite:data.db';

try {
    $pdo = new PDO($dsn);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // $sql = "SELECT * FROM users WHERE id < ?";
    $sql = "SELECT * FROM users WHERE id BETWEEN ? AND ?";
    $statement = $pdo->prepare($sql);
    $statement->execute([4,6]);
    $all=$statement->fetchAll(PDO::FETCH_ASSOC);
    print_r($all);
} catch (PDOException $e) {
    echo $e->getMessage();
}