<?php
//add any functions in MVC here

function show($stuff){

echo "<pre>";
print_r($stuff);
echo "</pre>";

}



function asc($str){
    return htmlspecialchars($str);
}

function redirect($PATH){
    header("location:".ROOT."/".$PATH);
    die();
}