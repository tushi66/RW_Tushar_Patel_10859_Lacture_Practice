


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <form method="POST">
      Enter a LENght:-   <input type="text" name="l" /> <br>
      Enter a Hieght :     <input type="text" name="h"> <br>

      <input type="submit" name="submit" value="Insert" />

    </form>


</body>
</html>

<?php


if(isset($_POST['submit'])){

    $l = $_POST['l'];
    $h = $_POST['h'];

    $area = $l * $h ;

    echo "Length is = $l <br>";
    echo "hieght is = $h <br>";

    echo "Reactangle ARea is $area";

}

?>