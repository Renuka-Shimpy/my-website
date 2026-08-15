<?php
$colors = array("Red", "Green", "Blue"); // indexed array
echo "Indexed Array:<br>";
for($i=0; $i<count($colors); $i++){
    echo $colors[$i]."<br>";
}

echo "<br>";

$marks = array("Math"=>85, "English"=>78, "Science"=>90); // associative array
echo "Associative Array:<br>";
foreach($marks as $subject=>$score){
    echo $subject." = ".$score."<br>";
}
?>
