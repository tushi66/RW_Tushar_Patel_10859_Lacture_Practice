<?php

    if(isset($_GET['submit'])){

    $a= !empty($_GET['a']) ? $_GET['a'] : 0;
    $b= !empty($_GET['b']) ? $_GET['b'] : 0;
    
    $ans = ($a * $a) + ( 2* $a * $b) + ( $b * $b );

    echo "The Anser is :- $ans";
    }

?>

<form>

    <table border='1'>

    <tr>
        <td>
            Enter a Value A :- 
        </td>
        <td>
            <input type="text" name="a" />
        </td>
    </tr>
    <tr>
        <td>
            Enter a Value B :- 
        </td>
        <td>
            <input type="text" name="b"/>
        </td>

    </tr>

    <tr>
        <td><input type="submit" name="submit" value="get Value"></td>
    </tr>

    </table>

</form>