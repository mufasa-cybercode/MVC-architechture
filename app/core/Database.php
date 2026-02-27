<?php


trait Database{



// Method to connect to the database

// <?php


// trait Database{

// private function connect(){
// $string ="mysql:hostname=".DBHOST.";dbname=" .DBNAME;
// $conn = new PDO($string,DBUSER,DBPASS);
// return $conn;
// }

// public function query($query,$data=[])
// {

//      $conn = $this->connect();
//      $stm = $conn->prepare($query);

//      $check = $stm->execute($data);
//     if($check)
//         {
//             $result = $stm->fetchall(PDO::FETCH_OBJ);
//             if(is_array($result) && count($result))
//                 {
//                     return $result;
//                 }
//         }
//                 return false;

// }

// public function get_row($query,$data=[]){
//     $conn=$this->connect();
//     $stm =$conn->prepare($query);

//     $check=$stm->execute($data);

//     if($check)
//         {
//             $result = $stm->fetchall(PDO::FETCH_OBJ);
//             if(is_array($result) && count($result))
//                 {
//                     return $result[0];
//                 }
//         }
//         return false;
// }
// }

// //show($conn);  our database connection is working fine even using the structure below 

private function connect(){
    $string = "mysql:host=" . DBHOST . ";dbname=" . DBNAME . ";charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    $conn = new PDO($string, DBUSER, DBPASS, $options);
    return $conn;
}

public function query($query,$data=[])
{

     $conn = $this->connect();
     $stm = $conn->prepare($query);

     $check = $stm->execute($data);
    if($check)
        {
            $result = $stm->fetchAll(PDO::FETCH_OBJ);
            if(is_array($result) && count($result))
                {
                    return $result;
                }
        }
                return false;

}

public function get_row($query,$data=[]){
    $conn=$this->connect();
    $stm =$conn->prepare($query);

    $check=$stm->execute($data);

    if($check)
        {
            $result = $stm->fetchAll(PDO::FETCH_OBJ);
            if(is_array($result) && count($result))
                {
                    return $result[0];
                }
        }
        return false;
}
}



//show($conn);