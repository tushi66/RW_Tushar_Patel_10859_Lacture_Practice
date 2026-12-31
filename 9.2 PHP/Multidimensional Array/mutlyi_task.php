<?php

    $recode = array("fruit" => array("banana"=>80, "mango" => 100 , "Orange" => 500),
                    "veg"=> array("tomoto" =>50, "pototo"=> 80),
                    "juice" => array("apple"=>80, "orange" => 70));

    echo $recode['fruit']['mango'] . "<br>";
    echo $recode['juice']['apple'] . "<br>";

    echo "<br> All reord are heree..... <br>";

    foreach ($recode as $key => $val){
        echo "$key Data <br>";
        foreach( $val as $key1 => $val1){
            echo "<br> $key1 => $val1 <br>";
        }
    }



    // index array of student 5 day attendance

    $student = array(array('p','p','p','a','p'), array('p','p','a','p','a'), array('p','p','p','p','p'), array('a','a','p','p','p'), array('p','a','p','a','p'));

    for($i=0; $i<count($student); $i++){

        $pc = 0;
        $ac = 0;
        for($j=0; $j<count($student[$i]); $j++){
            if($student[$i][$j] == 'p'){
                $pc++;
            }
            if($student[$i][$j] == 'a'){
                $ac++;
            }
        }
        echo "<br>". ($i + 1) ."student Attendance <br>";
        echo "Prensent = $pc <br>";
        echo "Absen t = $ac <br>";

    }

?>