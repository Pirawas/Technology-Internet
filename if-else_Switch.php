
<?php
echo "Student ID: 6830202299";
echo "<br>Student Name: Pirawas Pirapongsilp";
echo "<br>Major: Computer Science (Digital Science and Technology)";
echo "<br>Year: Second year";
echo "<br>Kasetsart University";

$year = 2;
$birthYear = 2006;
$currentYear = 2026;
$age = $currentYear - $birthYear;

echo "<br>Age: " . $age . " years old";

if ($age >= 20)
{
    echo "<br>I am an adult";
}
else
{
    echo "<br>I am not an adult";
}

switch ($year)
{
    case 1:
        echo "<br>I am a first year student";
        break;

    case 2:
        echo "<br>I am a second year student";
        break;

    case 3:
        echo "<br>I am a third year student";
        break;

    case 4:
        echo "<br>I am a fourth year student";
        break;

    default:
        echo "<br>Error";
}
?>

