<?php 


//  ✅ Task 8: Filter an Array using array_filter() 

// array_filter is a function that is used to filter elements of an array based on a given callback function
// it takes an array and applies a callback to each element in the array 
// if the callback is returned true then element is included in the return array or if it is retun false then that element is exclude from the given array 

// Syntax:
// array_filter( $array,  $callback = null,  $mode = 0): array


// $array: The input array to be filtered.

// $callback: A callable function that will be applied to each element of the array. If no callback is provided, array_filter() will remove all entries that evaluate to false (like null, false, 0, "", etc.).

// $mode: Optional. It controls what the callback receives. The default (0) will pass the value of the array element to the callback. If set to ARRAY_FILTER_USE_KEY, it will pass the key of the element, and with ARRAY_FILTER_USE_BOTH, it will pass both the key and the value

$numbers = [10, 25, 40, 55, 60, 75, 90];


// Filter numbers greater than 50



function check_number($num){
    return $num > 50;
}

$result = array_filter($numbers, 'check_number');


// In PHP, a function name written as a string is a valid callback.


// foreach ($result as $value) {
//     echo $value . " ";
// }

$users = [
    ["name" => "Ankush", "status" => "active"],
    ["name" => "Rahul", "status" => "inactive"],
    ["name" => "Suman", "status" => "active"],
];




// 👉 Filter only active users.
$active_users = array_filter($users ,function($user){
     return  $user['status']=='active';
});

foreach ($active_users as $user) {
    echo $user['name'] . "<br>";
}


