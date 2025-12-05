<?php
$students = [ 
    ['name' => 'Маша', 'age' => 22, 'grades' => [5, 4, 5]],
    ['name' => 'Витя', 'age' => 23, 'grades' => [3, 4, 2]],
    ['name' => 'Олег', 'age' => 21, 'grades' => [4, 5, 5]],
];

$result = [];

foreach ($students as $student) {
    $averageGrade = array_sum($student['grades']) / count($student['grades']);
    if ($averageGrade >= 4) {
        $result[] = $student['name'] . ": " . number_format($averageGrade, 2);
    }
}

echo implode(" ", $result);
?>