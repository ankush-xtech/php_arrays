<?php 

// $users = [
//     ["name"=>"Ankush" , "age"=>42, "address"=>"Panipat"],
//     ["name"=>"Neelam" , "age"=>32, "address"=>"Delhi"],
// ];

// foreach($users as $index => $user){
//     echo $index . " " ; 
//     echo $user['name'] . " age is  " .  $user['age'] . "and he lived in " .  $user['address'] . '<br>';
// }

$user_profiles =[
    [
    "name"=>"Ankush",
    "age"=>23,
    "designation"=>"SD",
    "skills"=>["php", "laravel", "js"],
    ],
    [
    "name"=>"Neelam",
    "age"=>21,
    "designation"=>"BDA",
    "skills"=>["php", "laravel", "js" , "python" , "Django"],
    ],
    [
    "name"=>"Anjali",
    "age"=>13,
    "designation"=>"Bidder",
    "skills"=>["Upeork", "guru", "pph"],
    ]
];


// foreach($user_profiles as $index => $user_profile){
//     echo $index . "<br>" ;
//     foreach($user_profile as $key =>$value){
//         if(is_array($value)){
//             echo $key; 
//             foreach($value as $data){
//                 echo $data;
//             }
//         }else{
//             echo $key . "=>" . $value . " "; 
//         }
//     }
// }


// i want to edit in skills edit php to python
// foreach ($user_profiles as $index => $user_profile) {

//     echo "<strong>User " . ($index + 1) . "</strong><br>";

//     foreach ($user_profile as $key => $value) {

//         if (is_array($value)) {
//             echo ucfirst($key) . ": ";
//             if($value == "php"){
//                 $value = "python";
//             }
//             echo implode(", ", $value);
//             echo "<br>";
//         } else {
//             echo ucfirst($key) . ": " . $value . "<br>";
//         }
//     }

//     echo "<hr>";
// }

foreach ($user_profiles as $index => $user_profile) {

    echo "<strong>User " . ($index + 1) . "</strong><br>";

    foreach ($user_profile as $key => $value) {

        if (is_array($value)) {

            // Replace php with python
            foreach ($value as $i => $skill) {
                if ($skill === "guru") {
                    $value[$i] = "python";
                }
            }

            echo ucfirst($key) . ": ";
            echo implode(", ", $value) . "<br>";

        } else {
            echo ucfirst($key) . ": " . $value . "<br>";
        }
    }

    echo "<hr>";
}





?>