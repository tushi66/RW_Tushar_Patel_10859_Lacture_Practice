<?php

$unit = 2000;

if($unit>200){
    if($unit>350){
        if($unit>700){
            if($unit > 1000){

                $price = 9; 

            }else{
                $price = 8;
            }

        }else{
            $price = 7.15;
        }

    }else{
        $price = 6.25;
    }

}else{
        $price = 5;
}

echo "Price per Unit : $price<br>";


$total = $unit * $price;

echo "Total Price is : $total<br>";

$tax = ($total*20) / 100;

echo "Total tax is :- $tax <br>";

$payable = $tax +  $total;

echo "Payable Amout = $payable";

?>