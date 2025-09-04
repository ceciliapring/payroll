<?php
$age = 21;
$gender = "Female";

if ($gender == "Female") {
    if ($age >= 18) {
        echo "<br>Your age is: " . $age . "\n";
        echo "<br>Gender: " . $gender . "\n";
        echo "<br>You are a female debutant!\n";
    } else {
        echo "<br>Your age is: " . $age . "\n";
        echo "<br>Gender: " . $gender . "\n";
        echo "<br>You are a female, but not yet a debutant.\n";
    }
} else {
    echo "<br>Your age is: " . $age . "\n";
    echo "<br>Gender: " . $gender . "\n";
    echo "<br>You are a male.\n";
}

?> 