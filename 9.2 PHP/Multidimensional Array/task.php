<?php

$data = array(array(10, 20, 30),array(40,50), array(60,70,80,90));

echo $data[2][2]. "<br>";
echo $data[1][0]. "<br>";
echo $data[0][1]. "<br>";


echo "Indexed Mukti array <br>";

for($i=0; $i<count($data); $i++){
    for($j=0; $j<count($data[$i]); $j++){

        echo $data[$i][$j] ."&nbsp; &nbsp";

    }
    echo "<br>";
}

?>