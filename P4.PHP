<?php

$dsn = 'sqlite:country.db';

try {
    $pdo = new PDO($dsn);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // $file= fopen("data.csv","r");
    // $row = fgetcsv($file);
    // print_r($row);
    // $row = fgetcsv($file);
    // print_r($row);

    $pdo->exec("CREATE TABLE IF NOT EXISTS countries(
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name VARCHAR(100) UNIQUE,
    capital  VARCHAR(100),
    population  INTEGER)");
    // $pdo->exec("DELETE FROM countries");
    $statement = $pdo->prepare("INSERT INTO countries (name,capital,population) VALUES (?,?,?)");
    $file= fopen("data.csv","r");
    $row = fgetcsv($file);
    $pdo->beginTransaction();
    while(($row = fgetcsv($file)) !==false){
       $statement->execute([$row[0],$row[1],$row[2]]);
    }
    $pdo->commit();
} catch (PDOException $e) {
    $pdo->rollBack();
    echo $e->getMessage();
}
