<?php

$a = 100;
$b = 100;
$c = 30;


if($a == $b && $b == $c ){

echo "A, B , C are same ";
} else if($a == $b){

echo "A, B  are same ";
}else if($b == $c ){

echo "B , C are same ";
} else if($a == $c ){

echo "A , C are same ";
}

else if($a > $b && $a > $c){
    
    echo "a is gretter ";

}
else if($b > $a && $b > $c){

    echo "B is gretter ";

}else{
    echo "C is gretter ....";
}

?>