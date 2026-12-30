<?php

    $a = 5;
    $b = 8;

    $choice = '*';

    switch($choice){

        case '+' :
            $ans = $a + $b;
            echo "the sum is :- $ans "; 
            break;
        case '-' :
            $ans = $a - $b;
            echo "the subtraction is :- $ans ";           
            break;

        case '*' :
            $ans = $a * $b;
            echo "the subtraction is :- $ans ";
            break;

        case '/' :
            $ans = $a / $b;
            echo "the divided is :- $ans ";
            break;
            
        default:
        echo "Invalide input.....";
    }


?>