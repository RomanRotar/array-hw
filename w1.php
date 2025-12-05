<?php
$grades = [5, 4, 3, 2, 4, 3, 5];
$total = array_sum($grades);
$count = count($grades);
$average = $count ? $total / $count : 0;
echo "Средняя оценка: " . $average;
?>