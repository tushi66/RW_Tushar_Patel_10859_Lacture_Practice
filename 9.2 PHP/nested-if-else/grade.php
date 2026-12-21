<?php

$eng = 95;
$math = 95;
$sci = 90;

$t = $eng +$math + $sci;

echo " Total is := $t <br>";

$per = $t/3;

echo "Percehtage is := $per <br>";

if($per>36){
    if($per>=50){
        if($per>=70){
            if($per>=90){
                 echo " <span style= 'color:green'> Grade A </span>" ;


            }else{
                 echo " <span style= 'color:green'> Grade B </span>" ;

            }

        }else{
             echo " <span style= 'color:green'> Grade C</span>" ;

        }
    }else{
         echo " <span style= 'color:green'> Grade D </span>" ;


    }
    }else{

     echo " <span style= 'color:red'> You ara Failed </span>" ;

    }


?>