<?php

namespace CSIS3280;

class UserController extends Controller
{
    private userRepository $userRepository;

    public function __construct()
    {
        parent::__construct();
        $this->userRepository = new UserRepository();
    }

    public function processLogin(Array $data){
        $username = $data['username'];
        $password = $data['password'];

        $user = $this->userRepository->find($username);

        // authenticate
        if($user && $user->verifyPassword($password)){
            if(session_status() === PHP_SESSION_NONE){
                session_start();
            }
            $_SESSION['username'] = $username;
            $location = '/?action=products';
            header("Location: $location");
        }

    }

}