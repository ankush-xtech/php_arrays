<?php


// Flatten a Multidimensional Array

$skills = [
    ["php", "laravel"],
    ["mysql", "postgres"],
    ["html", "css", "javascript"]
];

// 👉 Convert this into a single (flat) array => my task is 


$newSkillsArray = [];

foreach($skills as $index => $skill){
     foreach($skill as $data){
       $newSkillsArray[] = $data;
     }
}

foreach($newSkillsArray as $newdata){
    echo $newdata . " ";
}
?>