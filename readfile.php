<?php

$data = fopen("./data.txt","a") or die();
fwrite($data,"\nThis is Test");
$data = fopen("./data.txt","r") or die();
echo fread($data,filesize("./data.txt"));

fclose($data);
date_default_timezone_set("Asia/Tehran");

$time = date("H-i-s");
echo $time;
