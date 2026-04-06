<?php

//step 1 - setup connection
$hostname = "sql111.infinityfree.com";
$username = "if0_35419117";
$password = "XJT3IHkul2ZXA";

$connect = mysqli_connect($hostname, $username, $password) or die("Could not connect to MySQL");

//step 2 - choose database in phpmyadmin
mysqli_select_db($connect, "if0_35419117_form") or die ("could not select database");



?>