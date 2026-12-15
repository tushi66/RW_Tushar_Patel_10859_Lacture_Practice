<?php

if(isset($_POST['GetArea'])){

    $r = $_POST['r'];

    $Area = 3.14 * $r * $r;


    echo "Circle Radius = $r <br>";
    echo "Circle Area = $Area";
}


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<form method="post">

    Enter a Radius : - <input type="text" name="r"> <br>

    <input type="submit" name="GetArea" value="CalculateArea">


</form>
    
</body>
</html>