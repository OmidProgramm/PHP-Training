<?php
session_start();

if(isset($_SESSION["firstname"]) && isset($_SESSION["password"])){
    $userName = $_SESSION["firstname"];
    $password = $_SESSION["password"];

    echo "<h1>Yor Name : $userName Yor Psssword : $password</h1>";
    echo "<h1><a href='./unset.php'>Back To Index</a></h1>";
  
    
}else{
    header("Location:./");
}
