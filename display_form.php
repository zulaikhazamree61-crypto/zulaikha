<?php

//calling database
include("connectdb.php");

$fname = $_POST["fname"];
$lname = $_POST["lname"];
$password = $_POST["pass"];
$color = $_POST["color"];
$gender = $_POST["gender"];
$state = $_POST["state"];
$info = $_POST["info"];

//step 3 - SQL query (depends)
$insert_command = "INSERT INTO user (firstname, lastname, password, color, gender,
 state, addinfo) VALUES ('".$fname."','".$lname."', '".$password."','".$color."','".$gender."','".$state."','".$info."') ";

//step 4 - execute
$result=mysqli_query($connect, $insert_command);

echo "First Name :".$fname."<br>";
echo "Last Name :";
echo $lname;
echo "<br>";
echo "Password :".$password."<br>";
echo "Color :".$color."<br>";
echo "Gender :".$gender."<br>";
echo "State :".$state."<br>";
echo "Info :".$info."<br>";


?>