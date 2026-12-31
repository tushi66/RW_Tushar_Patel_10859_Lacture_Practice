<?php
echo "<br> For Loop even number <br>";


for($a=1; $a<=20; $a++){
    if($a % 2 == 0){

        echo "$a &nbsp; &nbsp;";
    }
}


echo "<br> For Loop odd number <br>";


for($a=1; $a<=20; $a++){
    if($a % 2 !== 0){

        echo "$a &nbsp; &nbsp;";
    }
}


echo "<br> For Loop Multiplication * 5 <br>";


for($a=1; $a<=10; $a++){
    $ans = $a * 5;
    echo "   $ans &nbsp; &nbsp;";

}


echo "<br> For loop sum 1 to 10 <br>";

$sum = 0;

for($a=1; $a<=10; $a++){
    $sum += $a;
    echo "   $sum &nbsp; &nbsp;";

}


echo "<br> For loop square number <br>";

for($a=1; $a<=10; $a++){

    $sqaure = $a ** 2;
    echo "   $sqaure &nbsp; &nbsp;";

}


echo "<br> For loop using division by 3 <br>";

for($a=1; $a<=30; $a++){
    if( $a % 3 == 0){

        echo "   $a &nbsp; &nbsp;";
    }

}


?>