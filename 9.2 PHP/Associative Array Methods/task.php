<?php

$student = array(
    "name" => "Rahul",
    "age" => 20,
    "city" => "Surat"
);

foreach ($student as $value) {
    echo $value . "<br>";
}

echo " <br>//////// Next Task /////<br>";

$marks = array(
    "Mathematics" => 85,
    "Science" => 90,
    "English" => 78
);

echo "<br>Mathematics Marks: " . $marks["Mathematics"];

echo " <br>//////// Next Task /////<br>";

$employee = array(
    "Rahul" => 25000,
    "Amit" => 30000,
    "Priya" => 35000
);

foreach ($employee as $name => $salary) {
    echo "<br> Employee: " . $name . " &nbsp; Salary: " . $salary . "<br>";
}


echo " <br>//////// Next Task /////<br>";

$countries = array(
    "India" => "New Delhi",
    "USA" => "Washington DC",
    "Japan" => "Tokyo",
    "France" => "Paris",
    "Australia" => "Canberra"
);

foreach ($countries as $country => $capital) {
    echo $country . " : " . $capital . "<br>";
}


echo " <br>//////// Next Task /////<br>";

$products = array(
    "Laptop" => 50000,
    "Mobile" => 20000,
    "Keyboard" => 1000,
    "Mouse" => 500
);

foreach ($products as $product => $price) {
    echo "<br> Product = " .$product . "<br>";
}


echo " <br>//////// Next Task /////<br>";

$fruits = array(
    "Apple" => 10,
    "Mango" => 15,
    "Banana" => 20
);

echo " <br> Fruit Recordd <br>";

foreach ($fruits as $fruit => $quantity) {
    echo $fruit . " : " . $quantity . "<br>";
}

echo " <br> Updated Fruit Recordd <br>";


$fruits["Mango"] = 500;

foreach ($fruits as $fruit => $quantity) {
    echo $fruit . " : " . $quantity . "<br>";
}

echo " <br>//////// Next Task /////<br>";

$students = array(
    "Rahul" => 75,
    "Amit" => 90,
    "Priya" => 85,
    "Neha" => 95
);

$highest = max($students);

echo "<br>Highest Grade: " . $highest;

echo " <br>//////// Next Task /////<br>";

$mobiles = array(
    "Samsung" => 25000,
    "Apple" => 60000,
    "Vivo" => 18000,
    "Oppo" => 20000
);

$total = count($mobiles);

echo " <br>Total Elements: " . $total;


echo " <br>//////// Next Task /////<br>";

$users = array(
    "Rahul" => "Admin",
    "Amit" => "User",
    "Priya" => "Manager"
);

if (array_key_exists("Rahul", $users)) {
    echo "<br>Key exists in the array.";
} else {
    echo "Key does not exist in the array.";
}






?>