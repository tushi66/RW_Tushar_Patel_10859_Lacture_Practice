<?php

    if(isset($_GET['submit'])){

    $l= !empty($_GET['l']) ? $_GET['l'] : 0;
    $h= !empty($_GET['h']) ? $_GET['h'] : 0;
    
    $ans = ($l * $h )/ 2 ;

    echo "The triangle area is :- $ans";
    }

?>

<form>

    <table border='1'>

    <tr>
        <td>
            Enter a Value l :- 
        </td>
        <td>
            <input type="text" name="l" />
        </td>
    </tr>
    <tr>
        <td>
            Enter a Value h :- 
        </td>
        <td>
            <input type="text" name="h"/>
        </td>

    </tr>

    <tr>
        <td><input type="submit" name="submit" value="get Value"></td>
    </tr>

    </table>

</form>