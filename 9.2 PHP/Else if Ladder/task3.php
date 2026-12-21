<form method="POST">
    <table border="1">
        <tr>
            <td>Enter a Value depotie:- </td>
            <td><input type="text" name="d"></td>
        </tr>
        <tr>
            <td>Enter a Value withdrawle:- </td>
            <td><input type="text" name="w"></td>
        </tr>
        <tr>
            <td>Enter a Your choice :- </td>

            <td><select name="choice">
                <option value="">---select choice----</option>
                <option value="d"> Diposite</option>
                <option value="w"> Withrawle</option>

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



$dep = !empty($_POST['d']) ? $_POST['d'] : 0;
$with = !empty($_POST['w']) ? $_POST['w'] : 0;
$choice = !empty($_POST['choice']) ? $_POST['choice'] : 0;
$balance = 10000;


 if($choice == 'd'){

    $balance = $balance + $dep;
    echo "bank bakance is = $balance <br>";

}else if($choice == 'w'){

    $balance = $balance - $with;
    echo "Bank balance is = $balance <br>";

 }else{

    echo " Noo avaialabe.....";
    
 }

}


?>