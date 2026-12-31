<?php


$data = [10, 20, 30,'Tushar' , 40,50 ];
echo "<pre>"; 
print_r($data);

var_dump($data); 

echo "$data[0] <br>";
echo "$data[2] <br>";
echo "$data[3] <br>";
echo "$data[4] <br>";
echo "$data[5] <br>";

echo count($data);

echo "<br> ALl Array data is below <br>";

for($i=0; $i<count($data); $i++){

    echo $data[$i];
    echo "<br>";
}


echo gettype($data[3]);


$subject = array(89, 87, 98, 78 ,75);

$max=0;

for($i=0; $i<count($subject); $i++){

    if($subject[$i]> $max){
        $max = $subject[$i];
    }

}

echo " <br>Maximum number i araay is $max <br>";





?>