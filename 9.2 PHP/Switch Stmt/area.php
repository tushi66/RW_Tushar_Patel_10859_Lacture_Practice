<?php

    $l = 5;
    $h = 8;
    $r = 9;
    $base = 4;

    $choice = 'C';

    switch($choice){

        case 'R' :
            $Rectangle = $l * $h;
            echo "the Rectangle is :- $Rectangle "; 
            break;
        case 'T' :
            $Triangle  = 0.5 * $base * $h ;
            echo "the Triangle  is :- $Triangle  ";           
            break;

        case 'C' :
            $area = pi() * ( $r ** 2 );
            echo "the ARea is :- $area ";
            break;
            
        default:
        echo "Invalide input.....";
    }

?>