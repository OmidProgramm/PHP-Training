<?php 

    $firstName = "Soleiman";
    $nickName = "Salomon";
    define("ConstVariable","URL");
    $age = 22;
    if($age > 18){
        echo "You are adult...";
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP TUTORIAL</title>
</head>
<body>
    <h3><?php echo $firstName ?> </h3>
    <h3><?php echo $nickName ?> </h3>
    <h3><?php echo ConstVariable ?> </h3>
</body>
</html>