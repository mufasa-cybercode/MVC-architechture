<?php
class signup {
    use Controller;

 
public function index(){
       $data=[];
       if($_SERVER['REQUEST_METHOD'] == "POST") {
        $user=new User();
        if($user->validate($_POST)){
            $user->insert($_POST);
            redirect('home');
        }
        
        $data['errors'] = $user->errors;
   
    }
        //echo"this is the products controller ";
        $this-> view('signup', $data);
       
}
}