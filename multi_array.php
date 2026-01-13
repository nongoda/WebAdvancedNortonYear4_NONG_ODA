<?php
$users = [
    ['name' => 'John', 'age' => 25, 'city'=> 'New York'],
    ['name' => 'Lyda', 'age' => 21, 'city'=> 'Phnom Penh'],
    ['name' => 'Nita', 'age' => 23, 'city'=> 'Tokyo'],
    ['name' => 'Rendy', 'age' => 25, 'city'=> 'Seoul']
];

$students = [
    'John' => ['age' => 25, 'gender' => 'Male', 'major' => 'Computer', 'score' => 80.5],
    'Lyda' => ['age' => 21, 'gender' => 'Female', 'major' => 'Computer', 'score' => 80.5],
    'Nita' => ['age' => 23, 'gender' => 'Male', 'major' => 'Computer', 'score' => 80.5],
    'Rendy' => ['age' => 21, 'gender' => 'Male', 'major' => 'Computer', 'score' => 80.5]
];
foreach($students as $student => $info){
    echo'';
}

// ===================================================================================================================

$cars = [
    'Toyota' => ['model' => 'Camry', 'year' => 2022, 'color' => 'White'],
    'Honda'  => ['model' => 'Civic', 'year' => 2021, 'color' => 'Black'],
    'BMW'    => ['model' => 'X5', 'year' => 2023, 'color' => 'Blue'],
    'Tesla'  => ['model' => 'Model 3', 'year' => 2024, 'color' => 'Red']
];
echo '<h3>Car Information</h3>';
$range = 1;
foreach($cars as $car => $info) {
    echo $range.'. '.$car;
    echo '<ul><li>'.$info['model'].'</li><li>'.$info['year'].'</li><li>'.$info['color'].'</li></ul>';
    $range += 1;
}