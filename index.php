<?php









?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INDEX</title>
    <link rel="stylesheet" href="./data.css">
</head>
<body >
 
    <form action="./data.php" method="post">
        <label for="name">Name</label>
        <input type="text" name="name" id="name" placeholder="Enter your name">
        <label for="lastname">Last Name</label>
        <input type="text" name="lastname" id="lastname" placeholder="Enter your lastname">

        <label for="email">Email</label>
        <input type="text" name="email" id="email" placeholder="example@domain.com">

        <input type="submit" value="Submit">
    </form>
</body>
</html>

