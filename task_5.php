<?php

// Task 5: Sort an array of numbers in ascending and descending order


$numbers = [55, 12, 98, 43, 7, 65, 21];


sort($numbers);
echo "Ascending: " ; 
foreach($numbers as $number){
    echo $number . " " ;
}
echo "<br>";

rsort($numbers);
echo "Descending: " ; 
foreach($numbers as $number){
    echo $number . " " ;
}


$scores = [
    "ankush"=>35,
    "rahul"=>56,
    "sumit"=>43,
];
echo "<br>";
asort($scores);
echo "Sorted Scores Asc: " ; 
foreach($scores as $key => $score){
    echo $key . " " . $score ;
}

$scores = [
    "ankush"=>35,
    "rahul"=>56,
    "sumit"=>43,
];
echo "<br>";
arsort($scores);
echo "Sorted Scores Desc: " ; 
foreach($scores as $key => $score){
    echo $key . " " . $score ;
}


// sort() -> this function is used to sort the values in ascendng order 35 43 56 
// rsort() -> this function is used to sort the values in descending order  56  43 35

// asort() -> when we have associative array then we use asort() function and it sort the value is ascending order
// arsort() -> when we have associative array then we use arsort() function and it sort the value is descending order
