<?php 
const PASSMARK = 40;
const UNITTITLE= null;

$requiredMarkS = ["CAT1","CAT2","Assignment"];
$weights = [
    "{$requiredMarkS[0]}"=> 15,
    "{$requiredMarkS[1]}"=> 15,
    "{$requiredMarkS[2]}"=> 10,
];
foreach ($requiredMarkS as $mark){
echo $mark." ".$weights[$mark]."<br>";
}
?>