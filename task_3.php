<?php 


// Task 3: Create an associative array for a user profile

$user_profile = [
    "name" => "Ankush",
    "age" => 27,
    "city" => "Panipat",
    "skills" =>[
        "php", "laravel" , "codeigniter"
    ],
    "gender" => "Male"
];


// foreach($user_profile as $key => $data){

//     if(is_array($data)){
//         echo $key . ":<br>"; 
        
//         foreach($data as $value){
//             echo "- " . $value . "<br>";
//         }
//     } 
//     else {
//         echo $key . ": " . $data . "<br>";
//     }
// }


// 1. Using print_r()
// 2. Using var_dump()


// ✅ Task 4: Check if a value exists in an array using in_array()
// 🎯 Now Task 4: Use in_array()

// Write code to check:

// 1️⃣ Does "laravel" exist in $user_profile["skills"]?
// 2️⃣ Does "react" exist?




// in_array() -> this function is used to check a element exist in array 


$checking_value = ["laravel", "react", "php", "js"];

$skills = $user_profile["skills"];  
// print_r($skills);

foreach($checking_value as $check){
    if (in_array($check, $skills)) {
        echo $check . " exists<br>";
    } else {
        echo $check . " does NOT exist<br>";
    }
}



