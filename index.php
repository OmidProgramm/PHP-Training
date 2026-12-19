<?php
session_start();
$_SESSION["username"] = "Name One";




 



?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INDEX</title>
    <link rel="stylesheet" href="./style.css">
</head>
<body >
 
    <form action="./data.php" method="POST" enctype="multipart/form-data">
        <label for="firstname">Name</label>
        <input type="text" name="firstname" id="firstname" placeholder="Enter your firstname">
        <label for="lastname">Last Name</label>
        <input type="text" name="lastname" id="lastname" placeholder="Enter your lastname">

        <label for="email">Email</label>
        <input type="text" name="email" id="email" placeholder="example@domain.com">
        <label for="image">Image</label>
        <input type="file" name="image" id="image">
        <label for="comment">Comment</label>
        <textarea name="comment" id="comment"  rows="5"></textarea>

        <input type="submit" value="Submit">
    </form>
</body>
</html>

