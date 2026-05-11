<?php 

$employees = ["Ayush", "Bikash", "Crish", "David" , "Ellon", "Franky", "Gunther", "Henry", "Irish", "John"];

$searchName = "Ayush";

$found = false;

foreach ($employees as $employee){
    if($employee == $searchName){
        $found = true;
        break;
    }
}

if($found){
    echo '"Employee Found"';
}else{
    echo '"Employee Not Found"';
}

?>