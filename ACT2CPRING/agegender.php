<?php
$age = 18;
$gender = "male";

echo "Your age is: $age\n <br>";
echo "Gender: $gender\n<br>";

if ($age >= 18 && $gender == "female")
{
    echo "You are a Female debutant!";
} elseif ($age >= 18 && $gender == "male") {
    echo " You are now an adult male!";
}elseif ($age < 18 && $gender == "female") {
    echo "You are a young lady!";
}else
{
    echo "You are a young man!";
}

?>