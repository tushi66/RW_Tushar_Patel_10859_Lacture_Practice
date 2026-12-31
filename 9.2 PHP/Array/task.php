<?php

$students = array("Rahul", "Amit", "Priya", "Neha", "Raj");

for($i = 0; $i < 5; $i++)
{
    echo $students[$i] . "<br> <br>";
}

echo"<br>";

$num = array(10, 20, 30, 40, 50);

echo "First Element: " . $num[0] . "<br>";
echo "Last Element: " . $num[4] . "<br><br>";

$subjects = array("PHP", "HTML", "CSS", "Java", "Python");

for($i = 0; $i < count($subjects); $i++)
{
    echo $subjects[$i] . "<br>";
}

echo"<br><br>";

$marks = array(45, 60, 75, 80, 90, 55);

for($i = 0; $i < count($marks); $i++)
{
    if($marks[$i] % 2 == 0)
    {
        echo "The Even number Mark: - " . $marks[$i] . "<br>";
    }
}

echo"<br><br>";


$city = array("Surat", "Mumbai", "Delhi", "Pune", "Rajkot");

$total = count($city);

echo "Total Cities: " . $total;


echo"<br><br>";

$num = array(10, 20, 30, 40, 50);

for($i = 4; $i >= 0; $i--)
{
    echo $num[$i] . "<br>";
}

echo"<br><br>";


$num = array(25, 70, 45, 90, 60);

$max = $num[0];

for($i = 0; $i < count($num); $i++)
{
    if($num[$i] > $max)
    {
        $max = $num[$i];
    }
}

echo "Highest Number: " . $max;


?>