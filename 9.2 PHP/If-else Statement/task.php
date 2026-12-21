<?php

if(!empty($_POST['submit'])){

    $age = !empty($_POST['age']) ? $_POST['age'] : 0;

    if($age>=18){

    echo "<h1>You are eligable for Voting.....</h1>";

    }else{
  
    echo "<h1> You are not eligable voting.....</h1>";

    }
}

?>


<form method="POST">

    <table>
        <tr>
            <td>Enter a your Age:- </td>
            <td><input type="text" name="age"></td>
        </tr>


        <tr>
            <td><input type="submit" name="submit" value="Eligable for Voting"></td>
        </tr>
    </table>

</form>

