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
    <?php if($age > 18): ?>
        <h3><?php echo $nickName ?> </h3>
    <?php endif ?>

    <h3><?php echo $firstName ?> </h3>
    <?php switch($age):
        case $age < 30: ?>
            <h3><?php echo $age ?> </h3>
            <h3><?php break?> </h3>
        <?php case $age < 40: ?>
            <h3><?php echo $age ?> </h3>
            <h3><?php break?> </h3>
        <?php case $age < 50: ?>
            <h3><?php echo $age ?> </h3>
            <h3><?php break?> </h3>
        <?php default: ?>
            <h3><?php echo "No allowed" ?> </h3>
            <h3><?php break?> </h3>
    <?php endswitch ?>
    <h3><?php echo ConstVariable ?> </h3>
</body>
</html>