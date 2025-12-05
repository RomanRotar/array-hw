<?php
$numbers = [8, 20, 35, 55, 78, 92, 110, 124];
$uniqueNumbers = array_unique($numbers);
rsort($uniqueNumbers);
if (isset($uniqueNumbers[2])) {
    echo "Третье максимальное число: " . $uniqueNumbers[2];
} else {
    echo "В массиве меньше трех уникальных чисел.";
}
?>