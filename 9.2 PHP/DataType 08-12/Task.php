<?php


if(isset($_GET['submit'])){

    $a = !empty($_GET['a']) ? $_GET['a'] : 0;
    $b = !empty($_GET['b']) ? $_GET['b'] : 0;

    $ans = ($a * $a) + (2*$a * $b ) + ($b*$b);
    
    echo " Total answers is $ans <br>";


?>


<form >

    <table border='1'>
    <tr>
    <td> Enter a value a:-</td>
    <td> <input type="text" name="a"/></td>
    </tr>

     <tr>
    <td> Enter a value B:-</td>
    <td> <input type="text" name="b"/></td>
    </tr>

     <tr>
    <td></td>
    <td> <input type="submit" name="submit"/></td>
    </tr>
    </table>

</form>