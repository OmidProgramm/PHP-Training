<?php
session_start();

$userName = $_POST["firstname"];
$password = $_POST["password"];

if(!empty($userName) && !empty($password)){

    $_SESSION["firstname"] = $userName;
    $_SESSION["password"] = $password;

    header("Location:./admin.php");
}else{
     $_SESSION["wrong"] = "UserName or Password is wrong";
    header("Location:./");
}