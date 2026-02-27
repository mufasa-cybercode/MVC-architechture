<?php
class login {
    use Controller;

public function index(){
    $data = [];
    if($_SERVER['REQUEST_METHOD'] == "POST") {
        $user = new User();
        $arr['email'] = isset($_POST['email']) ? $_POST['email'] : '';
        $row = $user->first($arr);

        if ($row) {
            if (isset($_POST['password']) && $row->password === $_POST['password']) {
                $_SESSION['USER'] = $row;
                redirect('home');
            }
        }

        // generic error for failed login
        $data['errors'] = ['Invalid email or password'];
    }

    $this->view('login', $data);
               //echo"this is the products controller "
}
}
