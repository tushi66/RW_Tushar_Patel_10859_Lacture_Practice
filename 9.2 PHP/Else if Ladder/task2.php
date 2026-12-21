<form method="POST">
    <table border="1">
        <tr>
            <td>Enter a Value L:- </td>
            <td><input type="text" name="l"></td>
        </tr>
        <tr>
            <td>Enter a Value H:- </td>
            <td><input type="text" name="h"></td>
        </tr>
        <tr>
            <td>Enter a Your choice :- </td>
            <td><select name="choice">
                <option value="">---select choice----</option>
                <option value="t">Triangle Araa</option>
                <option value="r">Reactangle Ara</option>

            </select></td>
        </tr>

        <tr>
            <td></td>
            <td>
                <input type="submit" name="submit" value="Cal">
            </td>
        </tr>
    </table>
</form>


<?php

if(!empty($_POST['submit'])){



$l = !empty($_POST['l']) ? $_POST['l'] : 0;
$h = !empty($_POST['h']) ? $_POST['h'] : 0;
$choice = !empty($_POST['choice']) ? $_POST['choice'] : 0;

 if($choice == 't'){

    $ans = ($l + $h ) / 2;
    echo "Traingle Area = $ans <br>";

}else if($choice == 'r'){

    $ans = $l * $h;
    echo "Ractangle area = $ans <br>";

 }else{
    echo "No choice ....";
 }

}


?>