<?php
$age = 25;
if ($age >= 0 AND $age <= 12) {
    echo "You are a Child.";
} 
elseif ($age >= 13 AND $age <= 17) {
    echo "You are a Teenager.";
}

elseif( $age >= 18 AND $age <= 59 ) {
    echo "You are Adult.";

}
else {
    echo "You are a Senior Citizen.";
}
 
?>