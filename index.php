<?php
$localhost = "localhost";
$root = "root";
$password = "";
$database = "php";

try {
    $conn = mysqli_connect($localhost, $root, $password, $database);
   
    $query = mysqli_query($conn, "SELECT * FROM posts WHERE publish=0");
    
} catch (Exception $e) { 
    echo $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./style.css">
    <title>Document</title>
</head>
<body>
    
    <table>
        <thead>
            <tr>
            <th>ID</th>
            <th>TITLE</th>
            <th>IMAGE</th>
            <th>DESCRIPTION</th>
            <th>PUBLISH</th>
        </tr>
        </thead>
        <tbody>
            <?php foreach($query as $item): ?>
                <tr>
                    <td><?= $item['id'] ?></td>
                    <td><?= $item['title'] ?></td>
                    <td><?= $item['image'] ?></td>
                    <td><?= $item['description'] ?></td>
                    <td><?= $item['publish'] ?></td>
                   
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>

</body>
</html>

