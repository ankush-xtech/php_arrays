<?php


// ✅ Task 11: Group Data Using Arrays (Very Important in Real Projects)

// $employees = [
//     ["name" => "Ankush", "department" => "IT"],
//     ["name" => "Rahul", "department" => "HR"],
//     ["name" => "Suman", "department" => "IT"],
//     ["name" => "Amit", "department" => "Finance"],
//     ["name" => "Rohit", "department" => "HR"],
// ];


// $groupedEmployees = [];

// foreach($employees as $employee){
//    $department = $employee['department'];
//    $name = $employee['name'];

//    if(!isset($groupedEmployees[$department])){
//     $groupedEmployees[$department] = [];
//    }


//    $groupedEmployees[$department][] = $name;
// }

// foreach ($groupedEmployees as $department => $names) {

//     echo $department . ":<br>";

//     foreach ($names as $name) {
//         echo "- " . $name . "<br>";
//     }

//     echo "<br>";
// }

$students = [
    ["name" => "Ankush", "class" => "10"],
    ["name" => "Rahul", "class" => "9"],
    ["name" => "Suman", "class" => "10"],
    ["name" => "Amit", "class" => "8"],
    ["name" => "Rohit", "class" => "9"],
];


// Group students by class

$groupedStudents = [];

foreach($students as $student){
    $standard = $student['class'];
    $name = $student['name'];

    if(!isset($groupedStudents[$standard])){
        $groupedStudents[$standard] = [];
    }
    $groupedStudents[$standard][] = $name;
}

foreach($groupedStudents as $standard => $names){
       echo $standard . ":<br>";

    foreach ($names as $name) {
        echo "- " . $name . "<br>";
    }

    echo "<br>";
}
