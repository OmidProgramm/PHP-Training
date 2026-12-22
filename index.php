<?php
session_start();

setcookie("identity","Omidvari",time()+100,"/");
echo $_COOKIE['identity'];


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
    <?php if(isset($_SESSION["wrong"])): ?>
        <h3 class="wrong"> <?php echo $_SESSION["wrong"]; ?> </h3>
    <?php endif ?>
    <?php if(isset($_SESSION["password"])): ?>
        <h3> <?php header("Location:./admin.php"); ?> </h3>
    <?php endif ?>
 
    <form action="./check.php" method="POST" enctype="multipart/form-data">
        <label for="firstname">Name</label>
        <input type="text" name="firstname" id="firstname" placeholder="Enter your firstname">
        <label for="lastname">Last Name</label>
        <input type="text" name="lastname" id="lastname" placeholder="Enter your lastname">
        <label for="password">Password</label>
        <input type="text" name="password" id="password" placeholder="Enter your password">

        <label for="email">Email</label>
        <input type="text" name="email" id="email" placeholder="example@domain.com">
        <label for="image">Image</label>
        <input type="file" name="image" id="image">
        <label for="comment">Comment</label>
        <textarea name="comment" id="comment"  rows="5"></textarea>

        <input type="submit" value="Submit">
    </form>
    <?php $_SESSION["wrong"] = null; ?>
     
</body>
</html>

