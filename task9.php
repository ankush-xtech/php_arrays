<?php 


// : Transform an Array using array_map()

// array_map() => array_map is used to apply a function to each element  of one or more arrays and return a  new  array with a transformed values.

// Syntax:
// array_map( $callback,  $array, array ...$arrays): array

// Parameters

// $callback – A function that will be applied to each element.
// $array – The array to process.
// $arrays (optional) – Additional arrays (elements are passed to the callback in parallel) 


// Task 9.1: Multiply each number by 2

$numbers = [2, 4, 6, 3];

function multiplyByTwo($num){
    return $num *2;
}
$results = array_map('multiplyByTwo' ,$numbers);

foreach($results as  $result){
    echo $result . " " ;
}


// 🔹 Task 9.2: Convert all names to uppercase

$names = ["ankush", "rahul", "suman"];

function upperCase($name){
    return strtoupper($name);
}

$upperNames = array_map('upperCase' , $names);

foreach($upperNames as  $upperName){
    echo $upperName . " " ;
}
// 🔹 Task 9.3 (Very Practical): Extract only names from users array

$users = [
    ["name" => "Ankush", "status" => "active"],
    ["name" => "Rahul", "status" => "inactive"],
    ["name" => "Suman", "status" => "active"],
];

$names = array_map(function($user){
    return $user['name'];
}, $users);

foreach ($names as $name) {
    echo $name . "<br>";
}







