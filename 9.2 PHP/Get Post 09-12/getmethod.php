<?php


if(isset($_POST['submit'])){

    echo $_POST['FirstName'];
    echo $_POST['phone'];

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

    <form method="POST">
      Enter your name:-   <input type="text" name="FirstName" /> <br>
      Enter a Phone :     <input type="text" name="phone"> 

      <input type="submit" name="submit" value="Insert" />

    </form>


</body>
</html>

