<?php
/* $firstname = $_POST["firstname"];
$lastname = $_POST["lastname"];
$email = $_POST["email"];
$comment = $_POST["comment"]; */
 $flag = true;
$image = $_FILES["image"];
echo "<pre>";
print_r($image);
echo "</pre>"; 
$imageName = $image["name"];

$directory = "./images/data/$imageName";
$fileType = pathinfo($directory, PATHINFO_EXTENSION);

 if($fileType !== "png" && $fileType !== "jpg"){
    $flag = false;
    echo "Wrong extension";
    
 }
 if($image["size"] > 500000){
    $flag = false;
    echo "Wrong size";
 }
 if($flag){
    move_uploaded_file($image["tmp_name"],$directory);
    echo "success";
   
    header("Location:index.php");
 }














?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DATA</title>
    <link rel="stylesheet" href="./style.css">
</head>
<body >
    <a href="index.php">send parmeter</a>
</body>
</html>