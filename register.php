<?php

include 'connect.php';
if($_SERVER['REQUEST_METHOD']=="POST"){
    $teamName=$_POST['teamName'];
    $leaderName=$_POST['leaderName'];
    $phone=$_POST['phone'];
    $p2=$_POST['p2'];
    $p3=$_POST['p3'];
    $p4=$_POST['p4'];

    $sql="INSERT INTO `tournament` (`teamName`, `leaderName`, `phone`, `p2`, `p3`, `p4`) VALUES ('$teamName', '$leaderName', '$phone', '$p2', '$p3', '$p4')";
    $result=mysqli_query($conn,$sql);
    if($result){
        echo "Team registered successfully";
    }
    else{
        echo "Error: ".mysqli_error($conn);
    }
}
?>