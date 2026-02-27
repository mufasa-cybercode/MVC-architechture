<?php
//this is where we put all our website configuration 
//define('ROOT','https://www.yourwebsite.com');

if($_SERVER['SERVER_NAME']=='localhost')
    {
        //database configuration 
        define('DBNAME','database');
        define('DBHOST','localhost');
        define('DBUSER','root');
        define('DBPASS','');
        define('DBDRIVER','');

        define('ROOT','http://localhost:8080/MVCWORK/public');

}else{

//database configuration 
        define('DBNAME','database');
        define('DBHOST','localhost');
        define('DBUSER','root');
        define('DBPASS','');
        define('DBDRIVER','');

        define('ROOT','https://www.yourwebsite.com');


}

define('APP_NAME',"My Website");
define('APP_DESC',"Best Website on the planet ");

/**true mesns show errors  */

define('DEBUG',true);