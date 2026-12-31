<?php
$students = array(
    array("name" => "jay", "age" => 20, "city" => "Surat"),
    array("name" => "riya", "age" => 21, "city" => "Mumbai"),
    array("name" => "prit", "age" => 19, "city" => "Ahmedabad")
);

foreach ($students as $student) {
    echo "Name: " . $student["name"] . "<br>";
    echo "Age: " . $student["age"] . "<br>";
    echo "City: " . $student["city"] . "<br><br>";
}

echo "<br><br> .... Next TAsk .... <br><br>";

$students = array(
    array(80, 75, 90),
    array(85, 88, 70),
    array(92, 80, 95)
);

echo "<h3>Student Marks</h3>";

for ($i = 0; $i < 3; $i++) {
    echo "Student " . ($i + 1) . "<br>";

    for ($j = 0; $j < 3; $j++) {
        echo "Subject " . ($j + 1) . ": " . $students[$i][$j] . "<br>";
    }

    echo "<br>";
}

echo "<br><br> .... Next TAsk .... <br><br>";


$employees = array(
    array("id" => 101, "name" => "jay", "salary" => 25000),
    array("id" => 102, "name" => "riya", "salary" => 30000),
    array("id" => 103, "name" => "prit", "salary" => 28000)
);

foreach ($employees as $employee) {
    echo "ID: " . $employee["id"] . "<br>";
    echo "Name: " . $employee["name"] . "<br>";
    echo "Salary: " . $employee["salary"] . "<br><br>";
}

echo "<br><br> .... Next TAsk .... <br><br>";


$products = array(
    array("name" => "Laptop", "price" => 50000, "quantity" => 2),
    array("name" => "Mobile", "price" => 20000, "quantity" => 3),
    array("name" => "Keyboard", "price" => 1000, "quantity" => 5)
);

foreach ($products as $product) {
    echo "Product Name: " . $product["name"] . "<br>";
    echo "Price: " . $product["price"] . "<br>";
    echo "Quantity: " . $product["quantity"] . "<br><br>";
}


echo "<br><br> .... Next TAsk .... <br><br>";


$cities = array(
    array("city" => "Surat", "day_temp" => 32, "night_temp" => 25),
    array("city" => "Mumbai", "day_temp" => 35, "night_temp" => 27),
    array("city" => "Ahmedabad", "day_temp" => 38, "night_temp" => 26)
);

foreach ($cities as $data) {
    echo "City: " . $data["city"] . "<br>";
    echo "Day Temperature: " . $data["day_temp"] . "°C<br>";
    echo "Night Temperature: " . $data["night_temp"] . "°C<br><br>";
}


echo "<br><br> .... Next TAsk .... <br><br>";

$a = array(
    array(10, 20),
    array(30, 40)
);

$b = array(
    array(5, 10),
    array(15, 20)
);

echo "<h3>Matrix Addition</h3>";

for ($i = 0; $i < 2; $i++) {
    for ($j = 0; $j < 2; $j++) {
        $sum[$i][$j] = $a[$i][$j] + $b[$i][$j];

        echo $sum[$i][$j] . " ";
    }

    echo "<br>";
}

echo "<br><br> .... Next TAsk .... <br><br>";

$attendance = array(
    array("P", "P", "A", "P", "P"),
    array("P", "A", "P", "P", "P"),
    array("A", "P", "P", "A", "P")
);

echo "<h3>Student Attendance Sheet</h3>";

for ($i = 0; $i < 3; $i++) {
    echo "Student " . ($i + 1) . ": ";

    for ($j = 0; $j < 5; $j++) {
        echo "Day " . ($j + 1) . " = " . $attendance[$i][$j] . " ";
    }

    echo "<br><br>";
}

echo "<br><br> .... Next TAsk .... <br><br>";

$matrix = array(
    array(1, 2, 3),
    array(4, 5, 6),
    array(7, 8, 9)
);

echo "<h3>3×3 Matrix</h3>";

for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        echo $matrix[$i][$j] . " ";
    }

    echo "<br>";
}

echo "<br><br> .... Next TAsk .... <br><br>";

$students = array(
    array("name" => "Rahul", "marks" => array(75, 85, 90)),
    array("name" => "Priya", "marks" => array(95, 80, 88)),
    array("name" => "Amit", "marks" => array(70, 92, 89)),
    array("name" => "Neha", "marks" => array(88, 96, 91)),
    array("name" => "Jay", "marks" => array(82, 78, 85))
);

$highest = 0;
$topStudent = "";

foreach ($students as $student) {
    foreach ($student["marks"] as $mark) {

        if ($mark > $highest) {
            $highest = $mark;
            $topStudent = $student["name"];
        }

    }
}

echo "<h2>Highest Marks</h2>";
echo "Student Name: " . $topStudent . "<br>";
echo "Highest Mark: " . $highest;



echo "<br><br> .... Next TAsk .... <br><br>";

$menu = array(
    array("name" => "Pizza", "price" => 250),
    array("name" => "Burger", "price" => 120),
    array("name" => "Pasta", "price" => 180),
    array("name" => "Sandwich", "price" => 100),
    array("name" => "Dosa", "price" => 80)
);

echo "<h2>Restaurant Menu</h2>";

foreach ($menu as $food) {
    echo "Food Name: " . $food["name"] . "<br>";
    echo "Price: Rs. " . $food["price"] . "<br><br>";
}



?>