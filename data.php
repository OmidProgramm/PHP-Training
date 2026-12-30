<?php

session_start();
if(isset($_SESSION["username"])){

   echo $_SESSION["username"];
}else{
   echo "PLS Set SESSION";
   header("Location:/");
}

$data =[true, false, "test"];
foreach($data as $key => $value){
   echo $key." => ".$value;
}

