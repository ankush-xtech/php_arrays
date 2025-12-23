<?php


// Array is a data structure that store multiple values in a single variable 


// there are three types of array in php 
// 1. indexed array
// 2. associative array
// 3. Multi dimensional Array 

// what are indexed array : Arrays with a numeric index 
// what are associative array : arrays that values are stored in key value format means bookish  defination -> (Array with named keys)
// What are Multi-dimensional Array: A array contain one or more array is known as multi-dimensional Array


// $names = ["Ankush", "Rahul", "Priya"];             // index array

// $user = [                                       // Associative Array
//     "name" => "Ankush",
//     "age" => 27,
//     "city" => "Noida"
// ];

 
// $person = [                                        // Multi-dimensional Array
//     ["name"=> "Ankush" , "age"=> 35 , "gender"=>"Male"],
//     ["name"=> "Rohan" , "age"=> 25 , "gender"=>"Male"],
//     ["name"=> "Gautam" , "age"=> 15 , "gender"=>"Male"],
//     ["name"=> "Dipti" , "age"=> 18 , "gender"=>"Female"],
// ];



// how to define array in php 

// there are two ways to define array : 
// 1. var_name = arr_name();
// 2. var_name = [];


// | Function         | Purpose                          |
// | ---------------- | -------------------------------- |
// | `count()`        | Count items                      |
// | `array_push()`   | Add values                       |
// | `array_pop()`    | Remove last value                |
// | `array_merge()`  | Merge two arrays                 |
// | `in_array()`     | Check if value exists            |
// | `array_keys()`   | Get all keys                     |
// | `array_values()` | Get all values                   |
// | `sort()`         | Sort indexed array               |
// | `asort()`        | Sort associative array by values |
// | `ksort()`        | Sort associative array by keys   |

// ✅ Basic Level Tasks
// Task 1: Create an indexed array of 5 fruits and print them using foreach

echo "index file ";
$fruits = ["Apple" , "Mango",  "Banana",  "Orange" , "Grapes"];
// foreach($fruits as $index => $fruit){
//     echo $index . ' - ' . $fruit . '<br>';
// }



// Task 2: Add an item to the array and remove one item
// array_push() -> it is an array function and used to add value at the end of an array.
                    // it conain two arguements first it contain the array_name and second arguement contain value that you want to put in array 

array_push($fruits , "Lichi");
array_push($fruits , "Pineapple");
array_push($fruits , "Watermelon");
// foreach($fruits as $key => $fruit){
//     echo $key . " - " .  $fruit . ' ';
// }


// array_pop() -> it is used to remove an array element from the last .
                    // it contain only one parameter that is array
array_pop($fruits);
// foreach($fruits as $key => $fruit){
//     if($fruit=="Mango"){       
//         array_pop($fruits);
//     }
//     echo $key . ' - ' . $fruit . '<br>';
// }

// if you want to insert an element in soecific location then we use array_splice() function 
// array_splice() -> it contain the 4 parameter  -> 1st parameter contain array_name 


array_splice($fruits , 2 ,0 , "Kiwi");
// index 2 → no removal → insert "Kiwi"
// foreach($fruits as $key => $fruit){
//     echo $key . " - " .  $fruit . ' ';
// }



// if you want to remove an specific element from an array then also use the array_splice() function 
// when removing it contain 3 parameters -> First one is array_name and second is index (inclusive) and 3rd one is length 

// for example


array_splice($fruits , 2,3);
// foreach($fruits as $key => $fruit){
//     echo $key . " - " .  $fruit . ' ';
// }

// expected  output is 
// ["Apple" , "Mango", "Grapes" , "Lichi" , "Pineapple"]

// | Task                     | Function         | Example                          |
// | ------------------------ | ---------------- | -------------------------------- |
// | Insert at end            | `array_push()`   | add last                         |
// | Remove last              | `array_pop()`    | remove last                      |
// | Insert at specific index | `array_splice()` | `array_splice($a, 2, 0, "Kiwi")` |
// | Remove at specific index | `array_splice()` | `array_splice($a, 2, 1)`         |
// | Remove by value          | `unset()`        | `unset($a[$key])`                |


