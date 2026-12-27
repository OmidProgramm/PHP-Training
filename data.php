<?php

session_start();
if(isset($_SESSION["username"])){

   echo $_SESSION["username"];
}else{
   echo "PLS Set SESSION";
   header("Location:/");
}


