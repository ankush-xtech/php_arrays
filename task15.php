<?php 

// Remove Duplicate Values from an Array (Real-World Pattern)

$skills = ["php", "laravel", "php", "mysql", "laravel", "html", "css", "html"];

$noDuplicateSkills = array_unique($skills);

foreach($noDuplicateSkills as $skill){
    echo $skill . " ";
}





?>