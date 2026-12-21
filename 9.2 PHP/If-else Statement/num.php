<?php

if(!empty($_POST['submit'])){

    $num = !empty($_POST['num']) ? $_POST['num'] : 0;

    if($num >=0){

    echo "<h1>Number is Positive.....</h1>";

    }else{
  
    echo "<h1>Number is Negative.....</h1>";

    }
}

?>


<form method="POST">

    <table>
        <tr>
            <td>Enter a Number:- </td>
            <td><input type="text" name="num"></td>
        </tr>


        <tr>
            <td><input type="submit" name="submit" value="Eligable for Voting"></td>
        </tr>
    </table>

</form>

