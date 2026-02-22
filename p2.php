<?php

$dsn = 'sqlite:data.db';

try {
    $pdo = new PDO($dsn);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $sql = "SELECT * FROM users";
    $result=$pdo->query($sql);
    // $row=$result->fetch(PDO::FETCH_ASSOC);
    // print_r($row);
    // while( $row=$result->fetch(PDO::FETCH_ASSOC)){
    //    print_r($row);
    // }

    $all=$result->fetchAll(PDO::FETCH_ASSOC);
    print_r($all);
} catch (PDOException $e) {
    echo $e->getMessage();
}
