<?php

session_start();

session_unset(); 

$_SESSION["username"] = null;

header("Location:./");

