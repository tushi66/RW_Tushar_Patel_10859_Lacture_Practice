<?php

$a = 1;

while($a<=10){

echo "$a &nbsp;&nbsp; ";
$a++;
}


echo "<br>Do while Loop <br>";

$b = 1;

do{
    echo " $b &nbsp; &nbsp; ";
    $b++;
}while( $b <= 15 );


echo "<br> For Loop <br>";


for($a=1; $a<=10; $a++){
    echo "$a &nbsp; &nbsp;";
}


echo "<br> For Loop <br>";


for($a=5; $a<=100; $a=$a+5){
    echo "$a &nbsp; &nbsp;";
}

?>