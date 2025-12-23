<?php 


// merge_array() -> this function is used to merge the two arrays


$skills1 = ["php", "javascript", "html"];
$skills2 = ["css", "laravel", "php"];


$final_skiils = array_merge($skills1 , $skills2);
$final_skiils = array_unique($final_skiils); // IMPORTANT
// array_unique($final_skiils);

foreach($final_skiils as $final_skill){
    echo $final_skill . " " ;
}
