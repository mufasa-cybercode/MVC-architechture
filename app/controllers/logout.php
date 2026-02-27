<?php
/**
 *  logout class
 */

class logout{
    use Controller;

public function index()
{

if(!empty($_SESSION['USER']))
    unset($_SESSION['USER']);

 // $data['username'] = empty($_SESSION['USER']) ? 'User':$_SESSION['USER']->email;
  redirect('home');

}
}