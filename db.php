<?php

if($open_connect != 1){
    die(header('Location: login.php'));
}

$hostname = 'localhost';
$username = 'root';
$password = '';
$database = 'realdb';
$post = null;
$socket = null; 
$connect = mysqli_connect($hostname, $username, $password, $database);

if (!$connect) {
    die("การเชื่อมต่อฐานข้อมูลล้มเหลว : " . mysqli_connect_error());
}

    mysqli_set_charset($connect, 'utf8');


?>