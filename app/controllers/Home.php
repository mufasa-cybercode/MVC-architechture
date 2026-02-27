
<?php
/**
 *  Home class
 */

class Home{
    use Controller;

public function index()
{

$user=new User;


//update
//$model=new Model;
// $arr['first_name']="john";
// $arr['last_name']="Douglas";
// $arr['birth_date']= "1960-10-22";
// $arr['salary']= "70000";
// $arr['super_id']="102";
// $arr['branch_id']="2";
// $result= $model->update(106, $arr);

    //where
    // $model = new Model;
    // $arr['emp_id']=  103;
    // $arr['first_name'] = "angela";

    //insert
    // $model = new Model;
    // $arr['emp_id']=  109;
    // $arr['first_name'] = "carl";
    // $arr['last_name'] = "spongebob";
    // $arr['birth_date'] = "1958-09-15";
    // $arr['sex'] = "M";
    // $arr['salary'] = "60000";
    // $arr['super_id'] = "102";
    // $arr['branch_id'] = "2";

    //delete
    //$result =$model->delete(109,"emp_id")


    
    
    //$result= $user->findAll(); //this where we put our function (CRUD)
    
    $data['username'] = empty($_SESSION['USER']) ? 'User':$_SESSION['USER']->email;
     $this ->view('home',$data);
     
    //echo "this is the home controller ";
    
}
}


