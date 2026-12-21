
<form method="POST">

    <table>
        <tr>
            <td>Enter a Value X:- </td>
            <td><input type="text" name="x"></td>
        </tr>
        <tr>
            <td>Enter a Valuet Y :- </td>
            <td><input type="text" name="y"></td>
        </tr>

        <tr>
            <td><input type="submit" name="submit" value="Find value"></td>
        </tr>
    </table>

</form>


<?php

if(!empty($_POST['submit'])){

    $x= !empty( $_POST['x']) ? $_POST['x'] : 0;
    
    $y= !empty( $_POST['y']) ? $_POST['y'] : 0;
    
    if($x > $y){
        echo "X is Grateer than Y <br>";
        }
        
        if($x < $y){
            
            echo "Y is Grater than X<br>";
            
        }else {
        echo "X and Y are Equal";
    }
            
}
?>



