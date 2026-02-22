<?php

$dsn = "sqlite:data.db";
$pgsqlDsn='pgsql:host=127.0.0.1;port=5432;user=postgres;dbname=programmingschool;password=123456';
$mysqlDsn='mysql:host=localhost;dbname=school;charset=utf8';

try {
    $pdo = new PDO($dsn);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sql = "CREATE TABLE IF NOT EXISTS users (
     id INTEGER PRIMARY KEY AUTOINCREMENT,
     name VARCHAR(100),
     email VARCHAR(100) UNIQUE,
     gender VARCHAR(1)
    )";
    $pdo->exec($sql);

    $users=[
        ['name'=>'john doe', 'email'=>'john11@gmail.com','gender'=>'M'],
        ['name'=>'jim doe', 'email'=>'jim22@gmail.com','gender'=>'S'],
        ['name'=>'jane doe', 'email'=>'jane33@gmail.com','gender'=>'F']
        
    ];   
    // $pdo->exec("INSERT INTO users (name,email,gender) VALUES ('rahim','rahim@gmail.com','F')");
    $name = "shihab";
    $email = "shihab66@gmail.com";
    $gender = "M";
     //positional prepared statement
    // $statement = $pdo->prepare("INSERT INTO users (name,email,gender) VALUES (?,?,?)");
    // $statement->execute([$name,$email,$gender]);
     $name2 = "ginu";
    $email2 = "ginu66@gmail.com";
    $gender2 = "F";
    //placeholder prepared statement
    //  $statement = $pdo->prepare("INSERT INTO users (name,email,gender) VALUES (:name,:email,:gender)");
    // $statement->execute([':name'=>$name2,':email'=>$email2,':gender'=>$gender2]);


    //insert all user
    $statement = $pdo->prepare("INSERT INTO users (name,email,gender) VALUES (:name,:email,:gender)");
     foreach($users as $user){
        $statement->execute([':name'=>$user['name'],':email'=>$user['email'],':gender'=>$user['gender']]);
     }

} catch (PDOException $e) {
    echo $e->getMessage();
}
