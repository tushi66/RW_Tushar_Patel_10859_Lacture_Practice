<?php

    if(isset($_GET['submit'])){

    $r= !empty($_GET['r']) ? $_GET['r'] : 0;
    
    $ans = 2 * 3.14 * $r * $r;

    echo "The Anser is :- $ans";
    }

?>

<form>

    <table border='1'>

    <tr>
        <td>
            Enter a Value of r circle area :- 
        </td>
        <td>
            <input type="text" name="r" />
        </td>
    </tr>


    <tr>
        <td><input type="submit" name="submit" value="get area"></td>
    </tr>

    </table>

</form>