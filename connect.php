<?php

$host="localhost";
$user="root";
$pass="";
$db="AVG database";
$conn=mysqli_connect($host,$user,$pass,$db);
if(&conn->connect_error){
    echo "Connection failed: ".$conn->connect_error;
}
?>