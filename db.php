<?php
$host = "localhost";
$db = "moviedb";
$charset = "utf8mb4";
$port = '3306';
$type = 'mysql';

$dsn = "$type:host=$host;dbname=$db;port=$port;charset=$charset";


$username = "root";
$password = "";

// sets up options for PDO
$options = [
  PDO::ATTR_ERRMODE             => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE  => PDO::FETCH_ASSOC,
  PDO::ATTR_EMULATE_PREPARES    => false,
];

// connect to the database, or at least try to
try{
    $pdo = new PDO($dsn, $username, $password, $options);
    //echo 'Successfully Connected!';				//comment out once echo successfully
}catch(PDOException $e){
    echo "Connect failed: ".$e->getMessage();
}
?>