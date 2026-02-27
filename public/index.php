<?php

session_start();

require "../app/core/init.php";
if(DEBUG)
    {
        ini_set('display_errors',1);
    }else{
        ini_set('display_errors',0);
    }

$app =new App; //instaciate a class in order to use it .
$app->loadController(); //call of the function controller 