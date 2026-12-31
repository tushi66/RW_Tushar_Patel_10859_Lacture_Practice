<?php


echo "<br>";
echo "<br>";

for($i=1; $i<=5; $i++){

    for($j=1; $j<=5; $j++){

        echo "*";
    }
    echo "<br>";
}

echo "<br>";
echo "<br>";


for($i=1; $i<=5; $i++){

    for($j=1; $j<=$i; $j++){

        echo "*";
    }
    echo "<br>";
}



echo "<br>";
echo "<br>";

for($i=1; $i<=5; $i++){

    for($j=$i; $j<=5; $j++){

        echo "*";
    }
    echo "<br>";
}


echo "<br>";
echo "<br>";

for($i=1; $i<=5; $i++){

    for($j=1; $j<=$i; $j++){

        echo "$j";
    }
    echo "<br>";
}

echo "<br>";
echo "<br>";

for($i='A'; $i<='E'; $i++){

    for($j='A'; $j<=$i; $j++){

        echo "$j";
    }
    echo "<br>";
}

echo "<br>";
echo "<br>";

for($i=1; $i<=5; $i++){

    for($j=1; $j<=5; $j++){
        echo ($i * $j)." ";
    }
    echo "<br>";
}

echo "<br>";
echo "<br>";

for($i=1; $i<=5; $i++){

    for($j=1; $j<=5; $j++){
                
    if ($i == 1 || $i == 5 || $j == 1 || $j == 5){
            echo "*&nbsp; ";
    }else{
        echo "&nbsp;&nbsp;&nbsp; ";
    }
    }
    echo "<br>";
}


echo "<br>";
echo "<br>";


$num = 1;

for($i=1; $i<5; $i++){

    for($j=1; $j<=$i; $j++){

    echo $num . " ";
        $num++;

    }
    echo "<br>";
}



echo "<br>";
echo "<br>";



for($i = 1; $i <= 5; $i++) {

    for($j = 1; $j <= 5 - $i; $j++) {
        echo "&nbsp;&nbsp; ";
    }

    for($j = 1; $j <= (2 * $i - 1); $j++) {
        echo "* ";
    }

    echo "<br>";
}



echo "<br>";
echo "<br>";

for($i=1; $i<=5; $i++){

    for($j=1; $j<=5; $j++){

        echo "$i";
    }
    echo "<br>";
}

?>