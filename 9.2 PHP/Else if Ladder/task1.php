<form method="POST">
    <table border="1">
        <tr>
            <td>Enter a Value A:- </td>
            <td><input type="text" name="a"></td>
        </tr>
        <tr>
            <td>Enter a Value B:- </td>
            <td><input type="text" name="b"></td>
        </tr>
        <tr>
            <td>Enter a Your choice :- </td>
            <td><select name="choice">
                <option value="">---select choice----</option>
                <option value="+">Additional</option>
                <option value="-">Subtractiom</option>
                <option value="*">multiplication</option>
                <option value="/">divided</option>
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



$a = !empty($_POST['a']) ? $_POST['a'] : 0;
$b = !empty($_POST['b']) ? $_POST['b'] : 0;
$choice = !empty($_POST['choice']) ? $_POST['choice'] : 0;

 if($choice == '+'){

    $ans = $a + $b;
    echo "Additional = $ans <br>";

}else if($choice == '-'){

    $ans = $a - $b;
    echo "Subtracation = $ans <br>";

 }else if($choice == '*'){

    $ans = $a * $b;
    echo "multiplication = $ans <br>";

 }else if($choice == '/'){

    $ans = $a / $b;
    echo "divided = $ans <br>";

 }else{
    echo "No choice ....";
 }

}


?>