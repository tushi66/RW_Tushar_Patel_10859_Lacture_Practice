<?php

$user = array("name" => "Tushar", "age" => 29 , "dob"=> 1997);

echo " <br> Name = ".$user['name'] ."<br>";
echo " <br>  Age = ".$user['age']." <br>";
echo " <br> DOB = ". $user['dob']." <br>";

echo "<br> .... ALl Recrod Here .... <br>";


foreach($user as $k=>$v){
    echo "$k =>$v <br>";
}

$record = array("cname" =>"honda", 1975, 'founder' => "BMW", 250, 5000);

echo "<pre>";
print_r($record);

echo "<br> .... ALl Recrod Here .... <br>";


foreach($record as $k=>$v){
    echo "$k =>$v <br>";
}

$fruit = array("apple" => 40, "orange" => 50, "mango" => 80);
echo "<br> .... ALl Recrod Here .... <br>";


foreach($fruit as $key => $value){
    echo " $key => $value <br>";
}

echo "<br> .... Updatedd Recrod Here .... <br>";


$fruit['orange'] = 500;

foreach($fruit as $key => $value){
    echo " $key => $value <br>";
}


?>